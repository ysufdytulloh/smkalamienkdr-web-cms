<?php

namespace App\Http\Controllers;

use App\Models\Facility;

class FacilityController extends Controller
{
    public function index()
    {
        $this->seo(
            'Fasilitas Sekolah',
            'Laboratorium, bengkel praktik, dan sarana penunjang belajar di SMK Al-Amien Kediri.',
        );

        $facilities = Facility::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('facilities.index', compact('facilities'));
    }
}
