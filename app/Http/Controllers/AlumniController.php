<?php

namespace App\Http\Controllers;

use App\Models\Alumni;

class AlumniController extends Controller
{
    public function index()
    {
        $this->seo(
            'Alumni',
            'Jejak lulusan SMK Al-Amien Kediri di dunia kerja dan perguruan tinggi.',
        );

        $alumni = Alumni::where('is_active', true)
            ->with('program')
            ->orderByDesc('is_featured')
            ->orderByDesc('graduation_year')
            ->paginate(12)
            ->withQueryString();

        return view('alumni.index', compact('alumni'));
    }
}
