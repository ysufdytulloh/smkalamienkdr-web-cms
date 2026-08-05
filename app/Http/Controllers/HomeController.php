<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\AcademicYear;
use App\Models\Agenda;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\Slider;
use App\Models\Teacher;

class HomeController extends Controller
{
    public function __invoke()
    {
        $sliders = Slider::where('is_active', true)
            ->orderBy('order')
            ->get();

        $programs = Program::where('is_active', true)
            ->orderBy('order')
            ->get();

        $posts = Post::where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->limit(6)
            ->get();

        $agendas = Agenda::where('is_active', true)
            ->where('start_date', '>=', now())
            ->orderBy('start_date')
            ->limit(4)
            ->get();

        $achievements = Achievement::where('is_active', true)
            ->orderByDesc('year')
            ->limit(6)
            ->get();

        $teachers = Teacher::where('is_active', true)
            ->orderBy('order')
            ->limit(8)
            ->get();

        $partners = Partner::where('is_active', true)
            ->orderBy('order')
            ->get();

        $activeYear = AcademicYear::where('is_active', true)->first();

        $stats = [
            'siswa'    => 300, // nanti bisa dari DB
            'guru'     => Teacher::where('is_active', true)->count(),
            'jurusan'  => Program::where('is_active', true)->count(),
            'prestasi' => Achievement::where('is_active', true)->count(),
        ];

        return view('home', compact(
            'sliders', 'programs', 'posts', 'agendas',
            'achievements', 'teachers', 'partners',
            'activeYear', 'stats'
        ));
    }
}
