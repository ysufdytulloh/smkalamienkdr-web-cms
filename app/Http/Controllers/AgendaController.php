<?php

namespace App\Http\Controllers;

use App\Models\Agenda;

class AgendaController extends Controller
{
    public function index()
    {
        $this->seo(
            'Agenda Kegiatan',
            'Jadwal kegiatan SMK Al-Amien Kediri yang akan datang dan yang sudah berlangsung.',
        );

        $upcoming = Agenda::where('is_active', true)
            ->where('start_date', '>=', now())
            ->orderBy('start_date')
            ->get();

        $past = Agenda::where('is_active', true)
            ->where('start_date', '<', now())
            ->orderByDesc('start_date')
            ->limit(10)
            ->get();

        return view('agendas.index', compact('upcoming', 'past'));
    }
}
