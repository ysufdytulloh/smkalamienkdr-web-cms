<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\RegistrationWave;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tahap 2 Batch 3 — perintah buka tahun ajaran baru. Lihat spesifikasi §2.4.
 */
class TahunAjaranBaruCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_mengunci_tahun_lama_dan_mengaktifkan_tahun_baru(): void
    {
        $lama = AcademicYear::factory()->create([
            'name' => '2026/2027',
            'is_active' => true,
            'spmb_open' => true,
        ]);

        $this->artisan('spmb:tahun-baru', ['nama' => '2027/2028'])
            ->expectsConfirmation('Lanjutkan?', 'yes')
            ->assertSuccessful();

        $lama->refresh();
        $this->assertNotNull($lama->locked_at, 'Tahun lama harus terkunci.');
        $this->assertFalse($lama->is_active);

        $baru = AcademicYear::where('name', '2027/2028')->first();
        $this->assertNotNull($baru);
        $this->assertTrue($baru->is_active);
        $this->assertFalse($baru->spmb_open, 'Pendaftaran tidak boleh diam-diam terbuka.');
        $this->assertNull($baru->locked_at);
        $this->assertSame('2027-07-01', $baru->start_date->format('Y-m-d'));
        $this->assertSame('2028-06-30', $baru->end_date->format('Y-m-d'));
    }

    public function test_menolak_nama_tahun_yang_sudah_ada(): void
    {
        AcademicYear::factory()->create(['name' => '2026/2027']);

        $this->artisan('spmb:tahun-baru', ['nama' => '2026/2027'])
            ->assertFailed();

        $this->assertSame(1, AcademicYear::where('name', '2026/2027')->count());
    }

    public function test_salin_gelombang_menyalin_gelombang_tahun_lama(): void
    {
        $lama = AcademicYear::factory()->create(['name' => '2026/2027', 'is_active' => true]);
        RegistrationWave::factory()->create(['academic_year_id' => $lama->id, 'name' => 'Gelombang 1']);
        RegistrationWave::factory()->create(['academic_year_id' => $lama->id, 'name' => 'Gelombang 2']);

        $this->artisan('spmb:tahun-baru', ['nama' => '2027/2028', '--salin-gelombang' => true])
            ->expectsConfirmation('Lanjutkan?', 'yes')
            ->assertSuccessful();

        $baru = AcademicYear::where('name', '2027/2028')->first();
        $this->assertSame(2, $baru->registrationWaves()->count());
    }

    public function test_tanpa_opsi_salin_gelombang_tidak_menyalin(): void
    {
        $lama = AcademicYear::factory()->create(['name' => '2026/2027', 'is_active' => true]);
        RegistrationWave::factory()->create(['academic_year_id' => $lama->id]);

        $this->artisan('spmb:tahun-baru', ['nama' => '2027/2028'])
            ->expectsConfirmation('Lanjutkan?', 'yes')
            ->assertSuccessful();

        $baru = AcademicYear::where('name', '2027/2028')->first();
        $this->assertSame(0, $baru->registrationWaves()->count());
    }

    public function test_menolak_konfirmasi_tidak_mengubah_apa_pun(): void
    {
        $lama = AcademicYear::factory()->create(['name' => '2026/2027', 'is_active' => true]);

        $this->artisan('spmb:tahun-baru', ['nama' => '2027/2028'])
            ->expectsConfirmation('Lanjutkan?', 'no')
            ->assertSuccessful();

        $this->assertNull($lama->fresh()->locked_at);
        $this->assertSame(0, AcademicYear::where('name', '2027/2028')->count());
    }
}
