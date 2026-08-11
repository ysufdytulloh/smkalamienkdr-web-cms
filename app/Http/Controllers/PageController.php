<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Artesaos\SEOTools\Facades\SEOMeta;

class PageController extends Controller
{
    public function __invoke($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        // Daftar samping diambil dari tabel pages, bukan ditulis di kode. Sebelumnya
        // empat halaman ini dipatok manual, sehingga halaman profil baru yang dibuat
        // admin lewat CMS tidak pernah muncul di navigasi — dan slug yang tidak sinkron
        // menghasilkan tautan 404.
        $profileNav = Page::profilNav();

        // setTitle() menambahkan nama situs di belakang secara otomatis (config/seotools.php)
        // — jangan diulang manual di sini, nanti nama sekolahnya dobel.
        SEOMeta::setTitle($page->meta_title ?: $page->title);
        SEOMeta::setDescription($page->meta_description ?: '');

        return view('profil.show', compact('page', 'profileNav'));
    }
}
