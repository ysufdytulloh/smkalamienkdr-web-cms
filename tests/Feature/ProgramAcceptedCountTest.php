<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Program::acceptedCount() dulu tidak ada sama sekali — kolom `quota` cuma
 * angka informasi, tidak ada yang membandingkan ke jumlah yang benar-benar
 * diterima. Lihat catatan di app/Models/Program.php.
 */
class ProgramAcceptedCountTest extends TestCase
{
    use RefreshDatabase;

    private function buatPendaftar(Program $program, AcademicYear $tahun, string $status): Registrant
    {
        return Registrant::create([
            'academic_year_id' => $tahun->id,
            'program_id' => $program->id,
            'registration_code' => Registrant::generateCode($tahun->id),
            'nama_lengkap' => 'SISWA '.$status.' '.uniqid(),
            'tempat_lahir' => 'KEDIRI',
            'tanggal_lahir' => '2010-01-01',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Contoh',
            'asal_sekolah' => 'SMP 1',
            'no_hp' => '6281200000000',
            'nama_ibu' => 'IBU',
            'nama_ayah' => 'AYAH',
            'no_hp_ortu' => '6281300000000',
            'alamat_ortu' => 'Jl. Contoh',
            'status' => $status,
        ]);
    }

    public function test_hanya_menghitung_status_accepted_pada_tahun_ajaran_yang_diminta(): void
    {
        $program = Program::factory()->create(['quota' => 5]);
        $tahunIni = AcademicYear::factory()->create(['name' => '2026/2027', 'is_active' => true]);
        $tahunLalu = AcademicYear::factory()->create(['name' => '2025/2026', 'is_active' => false]);

        $this->buatPendaftar($program, $tahunIni, 'accepted');
        $this->buatPendaftar($program, $tahunIni, 'accepted');
        $this->buatPendaftar($program, $tahunIni, 'pending'); // belum diterima, tidak dihitung
        $this->buatPendaftar($program, $tahunLalu, 'accepted'); // tahun lain, tidak dihitung

        $this->assertSame(2, $program->acceptedCount($tahunIni->id));
    }

    public function test_mengembalikan_nol_kalau_tahun_ajaran_null(): void
    {
        $program = Program::factory()->create();

        $this->assertSame(0, $program->acceptedCount(null));
    }
}
