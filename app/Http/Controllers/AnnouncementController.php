<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $this->seo(
            'Pengumuman',
            'Pengumuman resmi SMK Al-Amien Kediri untuk siswa, wali murid, dan calon pendaftar.',
        );

        $announcements = Announcement::where('is_published', true)
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('announcements.index', compact('announcements'));
    }
}
