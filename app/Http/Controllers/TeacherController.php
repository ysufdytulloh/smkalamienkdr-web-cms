<?php

namespace App\Http\Controllers;

use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $this->seo(
            'Guru dan Tenaga Kependidikan',
            'Daftar guru dan tenaga kependidikan SMK Al-Amien Kediri beserta bidang yang diampu.',
        );

        $teachers = Teacher::where('is_active', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get()
            ->groupBy('position');

        return view('teachers.index', compact('teachers'));
    }
}
