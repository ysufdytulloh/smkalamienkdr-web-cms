<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\SEOMeta;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::where('is_active', true)
            ->orderBy('order')
            ->get();

        // setTitle() menambahkan nama situs di belakang secara otomatis, jangan diulang manual.
        SEOMeta::setTitle('Jurusan');
        SEOMeta::setDescription('Tiga kompetensi keahlian dengan kurikulum berbasis industri di SMK Al-Amien Kediri.');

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

        SEOMeta::setTitle($program->name);
        SEOMeta::setDescription($program->short_desc ?: Str::limit(strip_tags($program->description ?? ''), 160));
        OpenGraph::setTitle($program->name);
        OpenGraph::setDescription($program->short_desc ?: '');
        if ($program->cover_image) {
            OpenGraph::addImage(asset('storage/'.$program->cover_image));
        }

        return view('programs.show', compact('program', 'otherPrograms'));
    }
}
