<?php

namespace App\Http\Controllers;

use App\Models\Achievement;

class AchievementController extends Controller
{
    public function index()
    {
        $this->seo(
            'Prestasi Siswa',
            'Capaian siswa SMK Al-Amien Kediri di ajang akademik maupun non-akademik.',
        );

        $achievements = Achievement::where('is_active', true)
            ->orderByDesc('year')
            ->get()
            ->groupBy('year');

        return view('achievements.index', compact('achievements'));
    }
}
