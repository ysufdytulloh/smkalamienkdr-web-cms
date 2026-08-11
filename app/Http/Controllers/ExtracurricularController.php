<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $this->seo(
            'Ekstrakurikuler',
            'Kegiatan pengembangan minat dan bakat siswa SMK Al-Amien Kediri di luar jam pelajaran.',
        );

        $extracurriculars = Extracurricular::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('extracurriculars.index', compact('extracurriculars'));
    }
}
