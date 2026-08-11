<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function __invoke()
    {
        $this->seo(
            'Galeri Kegiatan',
            'Dokumentasi kegiatan belajar, praktik di bengkel dan laboratorium, serta acara SMK Al-Amien Kediri.',
        );

        $galleries = Gallery::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->groupBy('category');

        $categories = Gallery::where('is_active', true)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('gallery.index', compact('galleries', 'categories'));
    }
}
