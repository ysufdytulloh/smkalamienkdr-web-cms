<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Support\Facades\Storage;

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

    // Hitung unduhan lalu alihkan ke berkas asli — supaya download_count berguna, bukan kolom mati.
    public function download(Download $download)
    {
        abort_unless($download->is_active, 404);

        $download->increment('download_count');

        return redirect(Storage::disk('public')->url($download->file));
    }
}
