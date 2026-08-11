<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Batch 4 — satu-satunya jalan membuat/memulihkan akun panel admin, karena tidak
 * ada halaman registrasi di web. Lihat spesifikasi §1.5.
 */
class SpmbAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_membuat_akun_baru_dengan_is_admin_menyala(): void
    {
        $this->artisan('spmb:admin', ['email' => 'panitia@smkalamien.test', '--nama' => 'Panitia SPMB', '--sandi' => 'rahasia-123'])
            ->assertSuccessful();

        $user = User::where('email', 'panitia@smkalamien.test')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->is_admin);
        $this->assertSame('Panitia SPMB', $user->name);
        $this->assertTrue(Hash::check('rahasia-123', $user->password));
    }

    public function test_akun_yang_sudah_ada_diganti_sandinya_tanpa_menggandakan_baris(): void
    {
        $user = User::factory()->create([
            'email' => 'panitia@smkalamien.test',
            'is_admin' => false,
        ]);

        $this->artisan('spmb:admin', ['email' => 'panitia@smkalamien.test', '--sandi' => 'sandi-baru-123'])
            ->assertSuccessful();

        $this->assertSame(1, User::where('email', 'panitia@smkalamien.test')->count());

        $user = $user->fresh();
        $this->assertTrue($user->is_admin, 'is_admin harus dipastikan menyala meski akun sudah ada.');
        $this->assertTrue(Hash::check('sandi-baru-123', $user->password));
    }

    public function test_tanpa_opsi_sandi_membangkitkan_sandi_acak_dan_mencetaknya(): void
    {
        $this->artisan('spmb:admin', ['email' => 'panitia2@smkalamien.test'])
            ->expectsOutputToContain('Sandi berikut hanya ditampilkan sekali')
            ->assertSuccessful();

        $user = User::where('email', 'panitia2@smkalamien.test')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->is_admin);
    }

    public function test_email_tidak_valid_ditolak(): void
    {
        $this->artisan('spmb:admin', ['email' => 'bukan-email'])
            ->assertFailed();

        $this->assertSame(0, User::count());
    }
}
