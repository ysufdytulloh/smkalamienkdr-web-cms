<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Services\CadanganSpmb;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Batch 6 — pemulihan cadangan. Cadangan yang tidak bisa dipulihkan bukan cadangan.
 * Lihat spesifikasi §1.7.
 */
class PulihkanCadanganTest extends TestCase
{
    use RefreshDatabase;

    private function buatCadangan(): string
    {
        Storage::fake('spmb');
        $tahun = AcademicYear::factory()->create(['name' => '2026/2027']);
        $program = Program::factory()->create(['code' => 'TKJ']);
        $registrant = Registrant::factory()->create([
            'academic_year_id' => $tahun->id,
            'program_id' => $program->id,
            'nama_lengkap' => 'Budi Santoso',
        ]);
        $path = 'spmb/2026-2027/'.$registrant->registration_code.'/kk.pdf';
        Storage::disk('spmb')->put($path, 'isi kk asli');
        $registrant->documents()->create(['type' => 'kk', 'file_path' => $path, 'original_name' => 'kk.pdf']);

        return (new CadanganSpmb)->lengkap($tahun);
    }

    public function test_pemulihan_mengembalikan_pendaftar_beserta_berkasnya(): void
    {
        $zip = $this->buatCadangan();

        // Basis data kosong sepenuhnya — mensimulasikan pemulihan ke lingkungan baru.
        Registrant::query()->forceDelete();
        Program::query()->delete();
        AcademicYear::query()->delete();

        $this->artisan('spmb:pulihkan-cadangan', ['zip' => $zip])
            ->expectsConfirmation('Lanjutkan memulihkan cadangan ini?', 'yes')
            ->assertSuccessful();

        $tahun = AcademicYear::where('name', '2026/2027')->first();
        $this->assertNotNull($tahun, 'Tahun ajaran harus dibuat ulang dari cadangan.');

        $registrant = Registrant::where('nama_lengkap', 'BUDI SANTOSO')->first();
        $this->assertNotNull($registrant);
        $this->assertSame($tahun->id, $registrant->academic_year_id);
        $this->assertSame(1, $registrant->documents()->count());

        $dokumen = $registrant->documents()->first();
        Storage::disk('spmb')->assertExists($dokumen->file_path);
        $this->assertSame('isi kk asli', Storage::disk('spmb')->get($dokumen->file_path));

        @unlink($zip);
    }

    public function test_pemulihan_melewati_kode_yang_sudah_ada_tanpa_timpa(): void
    {
        $zip = $this->buatCadangan();
        $registrantLama = Registrant::first();
        $kode = $registrantLama->registration_code;

        $registrantLama->update(['nama_lengkap' => 'NAMA SEBELUM PULIH']);

        $this->artisan('spmb:pulihkan-cadangan', ['zip' => $zip])
            ->expectsConfirmation('Lanjutkan memulihkan cadangan ini?', 'yes')
            ->assertSuccessful();

        $this->assertSame(1, Registrant::where('registration_code', $kode)->count());
        $this->assertSame('NAMA SEBELUM PULIH', Registrant::where('registration_code', $kode)->first()->nama_lengkap);

        @unlink($zip);
    }

    public function test_pemulihan_menimpa_baris_yang_sudah_ada_dengan_opsi_timpa(): void
    {
        $zip = $this->buatCadangan();
        $registrantLama = Registrant::first();
        $kode = $registrantLama->registration_code;

        $registrantLama->update(['nama_lengkap' => 'NAMA SEBELUM PULIH']);

        $this->artisan('spmb:pulihkan-cadangan', ['zip' => $zip, '--timpa' => true])
            ->expectsConfirmation('Lanjutkan memulihkan cadangan ini?', 'yes')
            ->assertSuccessful();

        $this->assertSame(1, Registrant::where('registration_code', $kode)->count());
        $this->assertSame('BUDI SANTOSO', Registrant::where('registration_code', $kode)->first()->nama_lengkap);

        @unlink($zip);
    }

    public function test_berkas_zip_yang_tidak_ada_ditolak(): void
    {
        $this->artisan('spmb:pulihkan-cadangan', ['zip' => '/tmp/tidak-ada.zip'])
            ->assertFailed();
    }
}
