<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    public function __invoke($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        $profileNav = [
            ['title' => 'Sejarah Sekolah',        'slug' => 'sejarah'],
            ['title' => 'Visi & Misi',             'slug' => 'visi-misi'],
            ['title' => 'Sambutan Kepala Sekolah', 'slug' => 'sambutan'],
            ['title' => 'Struktur Organisasi',     'slug' => 'struktur-organisasi'],
            ['title' => 'Akreditasi',              'slug' => 'akreditasi'],
        ];

        return view('profil.show', compact('page', 'profileNav'));
    }
}
