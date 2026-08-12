<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DownloadController extends Controller
{
    public function index()
    {
        $this->seo(
            'Unduhan',
            'Berkas dan formulir SMK Al-Amien Kediri yang dapat diunduh, dari brosur sampai kelengkapan pendaftaran.',
        );

        $downloads = Download::where('is_active', true)
            ->orderBy('category')
            ->orderBy('title')
            ->get()
            ->groupBy(fn (Download $download) => $download->category ?? 'Lainnya');

        return view('downloads.index', compact('downloads'));
    }

    // Hitung unduhan lalu paksa unduh sebagai attachment — supaya download_count
    // berguna, bukan kolom mati. Sebelumnya pakai redirect() ke URL storage,
    // tapi browser buka gambar/PDF langsung di tab baru (Content-Disposition:
    // inline bawaan), bukan benar-benar mengunduh. Sekarang pakai
    // Storage::download() yang mengirim Content-Disposition: attachment,
    // dengan nama berkas hasil unduhan mengikuti judul + ekstensi asli.
    public function download(Download $download)
    {
        abort_unless($download->is_active, 404);

        $download->increment('download_count');

        $namaUnduhan = Str::slug($download->title).'.'.pathinfo($download->file, PATHINFO_EXTENSION);

        return Storage::disk('public')->download($download->file, $namaUnduhan);
    }
}
