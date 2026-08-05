<?php

namespace App\Http\Controllers;

use App\Models\Program;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('programs.index', compact('programs'));
    }

    public function show(string $slug)
    {
        $program = Program::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $otherPrograms = Program::where('is_active', true)
            ->where('id', '!=', $program->id)
            ->orderBy('order')
            ->get();

        return view('programs.show', compact('program', 'otherPrograms'));
    }
}
