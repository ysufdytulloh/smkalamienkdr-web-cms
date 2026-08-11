<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Sebelum ini situs cuma punya halaman 429 kustom — 404/403/500 masih halaman
 * bawaan Laravel polos ("Not Found" tanpa navbar/footer/tautan kembali). Untuk
 * pengunjung publik yang salah ketik URL atau menekan tautan lawas, itu terlihat
 * seperti situsnya rusak.
 */
class HalamanGalatTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_tidak_ditemukan_memakai_bingkai_situs(): void
    {
        $response = $this->get('/halaman-yang-sungguh-tidak-ada');

        $response->assertStatus(404);
        $response->assertSee('Halaman Tidak Ditemukan');
        $response->assertSee(route('home'));
        // Bukan halaman bawaan Laravel — itu tidak memuat navbar situs.
        $response->assertSee('Beranda', escape: false);
    }

    public function test_halaman_akses_ditolak_memakai_bingkai_situs(): void
    {
        Route::get('/uji-403-sekali-pakai', fn () => abort(403));

        $response = $this->get('/uji-403-sekali-pakai');

        $response->assertStatus(403);
        $response->assertSee('Akses Ditolak');
    }

    public function test_halaman_kesalahan_server_memakai_bingkai_situs_dan_tidak_membocorkan_detail(): void
    {
        Route::get('/uji-500-sekali-pakai', fn () => abort(500));

        $response = $this->get('/uji-500-sekali-pakai');

        $response->assertStatus(500);
        $response->assertSee('Terjadi Kesalahan');
        $response->assertDontSee('Exception');
        $response->assertDontSee('stack trace', escape: false);
    }
}
