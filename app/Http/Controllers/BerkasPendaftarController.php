<?php

namespace App\Http\Controllers;

use App\Models\RegistrantDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Satu-satunya jalan mengunduh dokumen SPMB (KK, akta, KTP orang tua, dsb). Dokumen
 * tersimpan di disk privat `spmb` yang tidak punya URL publik sama sekali. Lihat
 * spesifikasi §1.4.
 *
 * Pemeriksaan login ditangani manual di sini, bukan lewat middleware `auth` bawaan:
 * middleware itu mengalihkan tamu ke rute bernama `login`, yang tidak ada di proyek
 * ini — hanya `filament.admin.auth.login` milik panel. Dibiarkan lewat middleware
 * bawaan, tamu yang belum masuk akan menabrak RouteNotFoundException (500), bukan
 * dialihkan dengan rapi ke halaman masuk panel.
 *
 * Syarat is_admin disamakan dengan gerbang panel Filament (User::canAccessPanel())
 * supaya konsisten: siapa yang boleh masuk panel adalah persis siapa yang boleh
 * mengunduh dokumen SPMB, bukan "siapa saja yang kebetulan sedang login".
 */
class BerkasPendaftarController extends Controller
{
    public function __invoke(RegistrantDocument $document): StreamedResponse|RedirectResponse
    {
        if (! (auth()->user()?->is_admin)) {
            return redirect()->route('filament.admin.auth.login');
        }

        // Binding rute implisit sudah mengecualikan dokumen yang di-soft-delete
        // (query bawaan model SoftDeletes), jadi dokumen yang dihapus otomatis 404
        // di sini tanpa pemeriksaan tambahan.
        abort_unless(Storage::disk('spmb')->exists($document->file_path), 404);

        return Storage::disk('spmb')->download(
            $document->file_path,
            $document->original_name ?: basename($document->file_path),
        );
    }
}
