<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::with('category')
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->when($request->filled('kategori'), fn ($q) =>
                $q->whereHas('category', fn ($q) =>
                    $q->where('slug', $request->query('kategori'))
                )
            )
            ->latest('published_at')
            ->paginate(9);

        $categories = PostCategory::withCount(['posts' => fn ($q) =>
            $q->where('is_published', true)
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

        return view('posts.show', compact('post', 'relatedPosts'));
    }
}
