<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\RegistrationWave;
use App\Services\CetakSpmb;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tahap 2 Batch 4 — fondasi data untuk empat cetakan. Diuji sebagai data murni,
 * bukan lewat rendering PDF, supaya pengelompokan/penyaringannya benar-benar teruji.
 * Lihat spesifikasi §2.1.
 */
class CetakSpmbServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_daftar_hadir_hanya_mengembalikan_pendaftar_gelombang_yang_diminta(): void
    {
        $tahun = AcademicYear::factory()->create();
        $program = Program::factory()->create();
        $gelombang1 = RegistrationWave::factory()->create(['academic_year_id' => $tahun->id]);
        $gelombang2 = RegistrationWave::factory()->create(['academic_year_id' => $tahun->id]);

        $diGelombang1 = Registrant::factory()->create([
            'academic_year_id' => $tahun->id, 'program_id' => $program->id,
            'registration_wave_id' => $gelombang1->id, 'nama_lengkap' => 'Zaki',
        ]);
        Registrant::factory()->create([
            'academic_year_id' => $tahun->id, 'program_id' => $program->id,
            'registration_wave_id' => $gelombang1->id, 'nama_lengkap' => 'Adit',
        ]);
        Registrant::factory()->create([
            'academic_year_id' => $tahun->id, 'program_id' => $program->id,
            'registration_wave_id' => $gelombang2->id,
        ]);

        $hasil = (new CetakSpmb)->daftarHadir($gelombang1);

        $this->assertCount(2, $hasil);
        $this->assertSame('ADIT', $hasil->first()->nama_lengkap, 'Harus terurut nama.');
        $this->assertTrue($hasil->contains($diGelombang1));
    }

    public function test_pengumuman_kelulusan_hanya_status_accepted_dikelompokkan_per_jurusan(): void
    {
        $tahun = AcademicYear::factory()->create();
        $tkj = Program::factory()->create(['name' => 'Teknik Komputer dan Jaringan']);

        Registrant::factory()->create([
            'academic_year_id' => $tahun->id, 'program_id' => $tkj->id, 'status' => 'accepted',
        ]);
        Registrant::factory()->create([
            'academic_year_id' => $tahun->id, 'program_id' => $tkj->id, 'status' => 'pending',
        ]);
        Registrant::factory()->create([
            'academic_year_id' => $tahun->id, 'program_id' => null, 'status' => 'accepted',
        ]);

        $hasil = (new CetakSpmb)->pengumumanKelulusan($tahun);

        $this->assertCount(1, $hasil->get('Teknik Komputer dan Jaringan'));
        $this->assertCount(1, $hasil->get('Belum memilih jurusan'));
        $totalAccepted = $hasil->flatten()->count();
        $this->assertSame(2, $totalAccepted, 'Yang pending tidak boleh ikut.');
    }

    public function test_kartu_massal_program_id_null_hanya_ambil_yang_belum_memilih_jurusan(): void
    {
        $tahun = AcademicYear::factory()->create();
        $tkj = Program::factory()->create();

        Registrant::factory()->create(['academic_year_id' => $tahun->id, 'program_id' => $tkj->id]);
        $tanpaJurusan = Registrant::factory()->create(['academic_year_id' => $tahun->id, 'program_id' => null]);

        $hasil = (new CetakSpmb)->kartuMassal($tahun, null);

        $this->assertCount(1, $hasil);
        $this->assertTrue($hasil->first()->is($tanpaJurusan));
    }

    public function test_kartu_massal_program_id_terisi_hanya_ambil_jurusan_itu(): void
    {
        $tahun = AcademicYear::factory()->create();
        $tkj = Program::factory()->create(['name' => 'Teknik Komputer dan Jaringan']);
        $tkr = Program::factory()->create(['name' => 'Teknik Kendaraan Ringan']);

        $diTkj = Registrant::factory()->create(['academic_year_id' => $tahun->id, 'program_id' => $tkj->id]);
        Registrant::factory()->create(['academic_year_id' => $tahun->id, 'program_id' => $tkr->id]);

        $hasil = (new CetakSpmb)->kartuMassal($tahun, $tkj->id);

        $this->assertCount(1, $hasil);
        $this->assertTrue($hasil->first()->is($diTkj));
    }
}
