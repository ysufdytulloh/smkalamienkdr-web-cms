<?php

namespace App\Console\Commands;

use App\Models\Page;
use App\Models\Post;
use App\Models\Program;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';

    protected $description = 'Buat public/sitemap.xml dari halaman statis dan konten dinamis (jurusan, berita, profil)';

    public function handle(): void
    {
        $sitemap = Sitemap::create();
        $count = 0;

        $staticRoutes = [
            'home', 'program.index', 'berita.index', 'galeri.index', 'kontak.show',
            'teachers.index', 'facilities.index', 'extracurriculars.index',
            'achievements.index', 'alumni.index', 'agendas.index',
            'announcements.index', 'downloads.index',
            'spmb.index', 'spmb.check',
        ];

        foreach ($staticRoutes as $name) {
            $sitemap->add(Url::create(route($name))->setPriority(0.8));
            $count++;
        }

        Program::where('is_active', true)->get()->each(function (Program $program) use ($sitemap, &$count) {
            $sitemap->add(Url::create(route('program.show', $program->slug))->setPriority(0.7));
            $count++;
        });

        Post::where('is_published', true)->whereNotNull('published_at')->get()->each(function (Post $post) use ($sitemap, &$count) {
            $sitemap->add(
                Url::create(route('berita.show', $post->slug))
                    ->setLastModificationDate($post->updated_at)
                    ->setPriority(0.6)
            );
            $count++;
        });

        Page::where('is_published', true)->get()->each(function (Page $page) use ($sitemap, &$count) {
            $sitemap->add(Url::create(route('profil.show', $page->slug))->setPriority(0.5));
            $count++;
        });

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info("Sitemap dibuat: public/sitemap.xml ({$count} URL)");
    }
}
