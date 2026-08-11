<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Alumni;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\Teacher;
use Artesaos\SEOTools\Facades\JsonLd;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\SEOMeta;

class HomeController extends Controller
{
    public function __invoke()
    {
        // Beranda memakai nama sekolah saja. Argumen kedua false mematikan penambahan
        // judul situs otomatis, supaya tab tidak berbunyi "SMK Al-Amien Kediri | SMK Al-Amien Kediri".
        // Halaman lain cukup mengirim nama halaman: separator " | " dan nama situs
        // ditempelkan sendiri oleh seotools (config/seotools.php).
        SEOMeta::setTitle('SMK Al-Amien Kediri', false);
        SEOMeta::setDescription('Kompetensi keahlian dengan kelas industri, sertifikasi kompetensi, dan bimbingan sampai terserap kerja. Daftar SPMB online sekarang.');
        OpenGraph::setTitle('SMK Al-Amien Kediri');
        OpenGraph::setDescription('Kompetensi keahlian dengan kelas industri, sertifikasi kompetensi, dan bimbingan sampai terserap kerja.');

        JsonLd::setType('EducationalOrganization');
        JsonLd::setTitle('SMK Al-Amien Kediri');
        JsonLd::setDescription('Sekolah menengah kejuruan dengan kompetensi keahlian, kelas industri, dan bimbingan sampai terserap kerja.');
        JsonLd::addValue('address', [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Kediri',
            'addressRegion' => 'Jawa Timur',
            'streetAddress' => SiteSetting::get('address', 'Kediri, Jawa Timur'),
        ]);

        $programs = Program::where('is_active', true)
            ->orderBy('order')
            ->get();

        $posts = Post::where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->limit(3)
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

        $partners = Partner::where('is_active', true)
            ->orderBy('order')
            ->get();

        $alumni = Alumni::where('is_active', true)
            ->with('program')
            ->orderByDesc('is_featured')
            ->orderByDesc('graduation_year')
            ->limit(8)
            ->get();

        $activeYear = AcademicYear::where('is_active', true)->first();

        // Semua angka di bawah dihitung langsung dari database — bukan diketik manual,
        // jadi tidak pernah karangan dan otomatis benar begitu admin mengubah data.
        $stats = [
            'jurusan' => $programs->count(),
            'guru' => Teacher::where('is_active', true)->count(),
            'prestasi' => Achievement::where('is_active', true)->count(),
        ];

        return view('home', compact(
            'programs', 'posts', 'agendas',
            'achievements', 'partners', 'alumni', 'activeYear', 'stats'
        ));
    }
}
