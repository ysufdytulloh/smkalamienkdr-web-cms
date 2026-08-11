<?php

namespace Tests\Unit;

use App\Exceptions\TahunAjaranTerkunciException;
use App\Models\AcademicYear;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Batch 1 — kunci tahun (locked_at) dan nama tahun ajaran yang tidak boleh dobel.
 * Lihat docs/superpowers/specs/2026-08-11-kesiapan-spmb-multi-tahun-design.md §1.1.
 */
class AcademicYearSkemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_dua_tahun_ajaran_bernama_sama_ditolak_database(): void
    {
        AcademicYear::factory()->create(['name' => '2026/2027']);

        $this->expectException(QueryException::class);
        AcademicYear::factory()->create(['name' => '2026/2027']);
    }

    public function test_tahun_ajaran_baru_belum_terkunci(): void
    {
        $tahun = AcademicYear::factory()->create();

        $this->assertNull($tahun->locked_at);
        $this->assertFalse($tahun->terkunci());
    }

    public function test_locked_at_terisi_membuat_terkunci_bernilai_benar(): void
    {
        $tahun = AcademicYear::factory()->create(['locked_at' => now()]);

        $this->assertTrue($tahun->terkunci());
    }

    public function test_menandai_tahun_baru_aktif_menonaktifkan_tahun_lama(): void
    {
        $lama = AcademicYear::factory()->create(['name' => '2025/2026', 'is_active' => true]);
        $baru = AcademicYear::factory()->create(['name' => '2026/2027', 'is_active' => true]);

        $this->assertFalse($lama->fresh()->is_active);
        $this->assertTrue($baru->fresh()->is_active);
    }

    /**
     * academic_year_id di registrants memakai cascadeOnDelete tingkat database.
     * Tanpa penjagaan ini, menghapus tahun yang terkunci akan memusnahkan seluruh
     * pendaftarnya secara permanen lewat cascade — tidak lewat event Eloquent, jadi
     * soft delete pada Registrant sama sekali tidak melindungi dari jalur ini.
     */
    public function test_menghapus_tahun_ajaran_terkunci_ditolak(): void
    {
        $tahun = AcademicYear::factory()->create(['locked_at' => now()]);

        $this->expectException(TahunAjaranTerkunciException::class);
        $tahun->delete();
    }

    public function test_menghapus_tahun_ajaran_yang_tidak_terkunci_tetap_bisa(): void
    {
        $tahun = AcademicYear::factory()->create();

        $tahun->delete();

        $this->assertDatabaseMissing('academic_years', ['id' => $tahun->id]);
    }
}
