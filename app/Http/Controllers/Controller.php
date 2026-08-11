<?php

namespace App\Http\Controllers;

use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\SEOMeta;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Judul dan deskripsi halaman untuk tab peramban, hasil pencarian, dan pratinjau
     * tautan. Nama situs beserta pemisah " | " ditempelkan otomatis oleh seotools
     * (config/seotools.php), jadi kirim nama halamannya saja — tanpa "SMK Al-Amien".
     */
    protected function seo(string $judul, ?string $deskripsi = null): void
    {
        SEOMeta::setTitle($judul);
        OpenGraph::setTitle($judul.' | SMK Al-Amien Kediri');

        if ($deskripsi !== null) {
            SEOMeta::setDescription($deskripsi);
            OpenGraph::setDescription($deskripsi);
        }
    }
}
