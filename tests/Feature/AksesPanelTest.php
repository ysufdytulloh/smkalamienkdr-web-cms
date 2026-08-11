<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Batch 4 — panel dikunci lewat User::canAccessPanel(). Sengaja diuji lewat rute HTTP
 * sungguhan (bukan Livewire::test(), yang memasang komponen langsung tanpa melewati
 * middleware Authenticate milik Filament), supaya penjagaan yang benar-benar teruji
 * adalah yang dipakai pengunjung sungguhan. Lihat spesifikasi §1.5.
 */
class AksesPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_bukan_admin_ditolak_masuk_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get('/admin');

        $response->assertForbidden();
    }

    public function test_pengguna_admin_bisa_masuk_panel(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->actingAs($user)->get('/admin');

        $response->assertOk();
    }

    public function test_tamu_dialihkan_ke_halaman_masuk(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('filament.admin.auth.login'));
    }
}
