<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function __invoke()
    {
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
