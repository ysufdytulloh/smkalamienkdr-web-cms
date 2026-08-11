<?php

namespace Tests\Unit;

use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\RegistrantDocument;
use App\Models\RegistrationWave;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Batch 1 — soft delete, NIK/NISN unik per tahun ajaran, dan kolom registration_wave_id.
 * Lihat docs/superpowers/specs/2026-08-11-kesiapan-spmb-multi-tahun-design.md §1.1.
 */
class RegistrantSkemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_nik_sama_pada_tahun_ajaran_sama_ditolak(): void
    {
        $tahun = AcademicYear::factory()->create();
        $program = Program::factory()->create();

        Registrant::factory()->create([
            'academic_year_id' => $tahun->id,
            'program_id' => $program->id,
            'nik' => '3571010101100001',
        ]);

        $this->expectException(QueryException::class);
        Registrant::factory()->create([
            'academic_year_id' => $tahun->id,
            'program_id' => $program->id,
            'nik' => '3571010101100001',
        ]);
    }

    public function test_nik_sama_pada_tahun_ajaran_berbeda_diterima(): void
    {
        $tahunA = AcademicYear::factory()->create(['name' => '2025/2026']);
        $tahunB = AcademicYear::factory()->create(['name' => '2026/2027']);
        $program = Program::factory()->create();

        Registrant::factory()->create([
            'academic_year_id' => $tahunA->id,
            'program_id' => $program->id,
            'nik' => '3571010101100002',
        ]);
        $keduaTahun = Registrant::factory()->create([
            'academic_year_id' => $tahunB->id,
            'program_id' => $program->id,
            'nik' => '3571010101100002',
        ]);

        $this->assertNotNull($keduaTahun->id);
    }

    public function test_dua_pendaftar_nik_kosong_pada_tahun_sama_tetap_bisa_disimpan(): void
    {
        $tahun = AcademicYear::factory()->create();
        $program = Program::factory()->create();

        Registrant::factory()->create([
            'academic_year_id' => $tahun->id, 'program_id' => $program->id, 'nik' => null,
        ]);
        $kedua = Registrant::factory()->create([
            'academic_year_id' => $tahun->id, 'program_id' => $program->id, 'nik' => null,
        ]);

        $this->assertNotNull($kedua->id);
    }

    public function test_menghapus_pendaftar_menyisakan_baris_dan_dokumennya(): void
    {
        $registrant = Registrant::factory()->create();
        $dokumen = $registrant->documents()->create([
            'type' => 'kk',
            'file_path' => 'spmb/2026-2027/'.$registrant->registration_code.'/kk.pdf',
        ]);

        $registrant->delete();

        $this->assertSoftDeleted($registrant);
        $this->assertNotNull(RegistrantDocument::withTrashed()->find($dokumen->id));

        $registrant->restore();
        $this->assertNull($registrant->fresh()->deleted_at);
    }

    public function test_registration_wave_id_dapat_diisi_dan_relasi_terbaca(): void
    {
        $tahun = AcademicYear::factory()->create();
        $gelombang = RegistrationWave::factory()->create(['academic_year_id' => $tahun->id]);

        $registrant = Registrant::factory()->create([
            'academic_year_id' => $tahun->id,
            'registration_wave_id' => $gelombang->id,
        ]);

        $this->assertTrue($registrant->wave->is($gelombang));
    }
}
