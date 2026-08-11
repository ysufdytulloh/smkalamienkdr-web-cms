<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Menjaga agar isi situs benar-benar berasal dari CMS, bukan ditulis di kode.
 * Kalau suatu saat ada yang mematok daftar halaman lagi, test ini yang gagal.
 */
class CmsDrivenContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_profil_baru_dari_cms_muncul_di_navbar_dan_daftar_samping(): void
    {
        Page::factory()->create(['title' => 'Sejarah Sekolah', 'slug' => 'sejarah', 'is_published' => true]);
        $baru = Page::factory()->create([
            'title' => 'Akreditasi Sekolah',
            'slug' => 'akreditasi-sekolah',
            'is_published' => true,
        ]);

        // Navbar (dipakai di seluruh halaman) ikut memuat halaman baru.
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Akreditasi Sekolah')
            ->assertSee(route('profil.show', 'akreditasi-sekolah'));

        // Daftar samping di halaman profil juga.
        $this->get(route('profil.show', 'sejarah'))
            ->assertOk()
            ->assertSee('Akreditasi Sekolah');

        // Halaman barunya sendiri bisa dibuka.
        $this->get(route('profil.show', $baru->slug))->assertOk();
    }

    public function test_halaman_profil_yang_disembunyikan_admin_hilang_dari_navigasi(): void
    {
        Page::factory()->create(['title' => 'Sejarah Sekolah', 'slug' => 'sejarah', 'is_published' => true]);
        Page::factory()->create(['title' => 'Draf Internal', 'slug' => 'draf-internal', 'is_published' => false]);

        $this->get(route('profil.show', 'sejarah'))
            ->assertOk()
            ->assertDontSee('Draf Internal');
    }
}
