<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Bug nyata ditemukan saat audit kesiapan publik: config/app.php terpasang locale
 * 'en' bawaan Laravel, bukan 'id'. Setiap translatedFormat() di situs (tanggal
 * berita, agenda, kartu peserta, formulir cetak) sejak awal menampilkan nama bulan
 * berbahasa Inggris ("11 August 2026"), bukan Indonesia ("11 Agustus 2026").
 */
class LokalIndonesiaTest extends TestCase
{
    use RefreshDatabase;

    public function test_locale_aplikasi_indonesia(): void
    {
        $this->assertSame('id', config('app.locale'));
        $this->assertSame('id', app()->getLocale());
    }

    public function test_tanggal_translatedformat_berbahasa_indonesia(): void
    {
        $tanggal = Carbon::create(2026, 8, 11)->translatedFormat('d F Y');

        $this->assertSame('11 Agustus 2026', $tanggal);
    }

    public function test_halaman_kebijakan_privasi_menampilkan_tanggal_indonesia(): void
    {
        $this->get('/kebijakan-privasi')
            ->assertOk()
            ->assertSee('Agustus')
            ->assertDontSee('August');
    }
}
