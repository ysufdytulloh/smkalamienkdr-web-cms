<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Rem sederhana untuk formulir publik (SPMB dan kontak), tanpa captcha — lihat
 * spesifikasi §1.6. Dua lapis:
 *
 * 1. Isian jebakan (honeypot): kolom tersembunyi yang manusia tidak akan pernah
 *    mengisinya, tapi pengisian otomatis bot seringkali mengisi semua kolom.
 * 2. Waktu minimal: waktu formulir dirender dikirim terenkripsi lewat
 *    x-honeypot (lihat resources/views/components/honeypot.blade.php), lalu
 *    dibandingkan di sini. Dienkripsi, bukan sekadar timestamp polos, supaya nilainya
 *    tidak bisa dipalsukan dari sisi peramban. Kiriman dalam hitungan detik menandakan
 *    skrip, bukan orang yang mengisi empat langkah formulir.
 */
class CegahBot
{
    /** Nama kolom jebakan — dibiarkan terlihat seperti kolom situs web yang wajar. */
    public const FIELD_JEBAKAN = 'alamat_situs_web';

    /** Nama kolom yang membawa waktu render terenkripsi. */
    public const FIELD_WAKTU = '_waktu_render';

    /** Kiriman lebih cepat dari ini (detik) dianggap bukan manusia. */
    public const MINIMAL_DETIK = 5;

    public function handle(Request $request, Closure $next): Response
    {
        if (filled($request->input(self::FIELD_JEBAKAN))) {
            Log::warning('CegahBot: isian jebakan terisi, kiriman ditolak.', [
                'rute' => $request->path(),
                'ip' => $request->ip(),
            ]);

            return $this->tolak($request);
        }

        $waktuRender = $this->waktuRender($request);

        if ($waktuRender === null || now()->timestamp - $waktuRender < self::MINIMAL_DETIK) {
            Log::warning('CegahBot: kiriman terlalu cepat atau penanda waktu tidak sah, ditolak.', [
                'rute' => $request->path(),
                'ip' => $request->ip(),
            ]);

            return $this->tolak($request);
        }

        return $next($request);
    }

    private function waktuRender(Request $request): ?int
    {
        // Dipasangkan dengan encrypt() (bukan Crypt::encryptString()) di
        // resources/views/components/honeypot.blade.php — decrypt() ikut
        // meng-unserialize nilainya, cocok dengan tipe int yang dikirim encrypt().
        try {
            return (int) decrypt((string) $request->input(self::FIELD_WAKTU));
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Galat validasi biasa, bukan pura-pura berhasil: pengisian otomatis peramban
     * bisa saja mengisi kolom tersembunyi, jadi pendaftaran orang sungguhan tidak
     * boleh hilang diam-diam kalau ternyata ini positif keliru.
     */
    private function tolak(Request $request): RedirectResponse
    {
        return redirect()
            ->back()
            ->withInput($request->except([self::FIELD_JEBAKAN, self::FIELD_WAKTU]))
            ->with('error', 'Pengiriman tidak dapat diproses. Silakan periksa kembali formulir dan coba lagi.');
    }
}
