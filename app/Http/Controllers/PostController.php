<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\SEOMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $this->seo(
            'Berita dan Kegiatan',
            'Kabar terbaru seputar kegiatan belajar, prestasi, dan acara di SMK Al-Amien Kediri.',
        );

        $posts = Post::with('category')
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas('category', fn ($q) => $q->where('slug', $request->query('kategori'))
            )
            )
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString(); // supaya filter ?kategori= tidak hilang saat pindah halaman

        $categories = PostCategory::withCount(['posts' => fn ($q) => $q->where('is_published', true),
        ])->get();

        return view('posts.index', compact('posts', 'categories'));
    }

    public function show(string $slug)
    {
        $post = Post::with('category')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Increment views
        $post->increment('views');

        $relatedPosts = Post::where('post_category_id', $post->post_category_id)
            ->where('id', '!=', $post->id)
            ->where('is_published', true)
            ->latest('published_at')
            ->limit(3)
            ->get();

        SEOMeta::setTitle($post->meta_title ?: $post->title);
        SEOMeta::setDescription($post->meta_description ?: $post->excerpt ?: Str::limit(strip_tags($post->content), 160));
        OpenGraph::setTitle($post->title);
        OpenGraph::setDescription($post->excerpt ?: Str::limit(strip_tags($post->content), 160));
        OpenGraph::setType('article');
        if ($post->thumbnail) {
            OpenGraph::addImage(asset('storage/'.$post->thumbnail));
        }

        return view('posts.show', compact('post', 'relatedPosts'));
    }
}
