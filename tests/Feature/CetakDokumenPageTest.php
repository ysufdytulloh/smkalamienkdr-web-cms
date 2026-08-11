<?php

namespace Tests\Feature;

use App\Filament\Pages\CetakDokumen;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\RegistrationWave;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Tahap 2 Batch 5 — cetak daftar hadir seleksi dan pengumuman kelulusan. Lihat
 * spesifikasi §2.1.
 */
class CetakDokumenPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_aksi_daftar_hadir_menghasilkan_pdf(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create(['is_active' => true]);
        $gelombang = RegistrationWave::factory()->create(['academic_year_id' => $tahun->id]);
        $program = Program::factory()->create();
        Registrant::factory()->create([
            'academic_year_id' => $tahun->id,
            'program_id' => $program->id,
            'registration_wave_id' => $gelombang->id,
        ]);

        Livewire::test(CetakDokumen::class)
            ->set('selectedYearId', $tahun->id)
            ->mountAction('daftarHadir')
            ->setActionData(['registration_wave_id' => $gelombang->id])
            ->callMountedAction()
            ->assertFileDownloaded();
    }

    public function test_aksi_pengumuman_kelulusan_menghasilkan_pdf(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create(['is_active' => true]);
        $program = Program::factory()->create();
        Registrant::factory()->create([
            'academic_year_id' => $tahun->id,
            'program_id' => $program->id,
            'status' => 'accepted',
        ]);

        Livewire::test(CetakDokumen::class)
            ->set('selectedYearId', $tahun->id)
            ->mountAction('pengumumanKelulusan')
            ->setActionData(['nomor_surat' => '421.3/001/SMKA/2026'])
            ->callMountedAction()
            ->assertFileDownloaded();
    }

    public function test_aksi_pengumuman_kelulusan_menolak_tanpa_nomor_surat(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create(['is_active' => true]);

        Livewire::test(CetakDokumen::class)
            ->set('selectedYearId', $tahun->id)
            ->mountAction('pengumumanKelulusan')
            ->setActionData(['nomor_surat' => ''])
            ->callMountedAction()
            ->assertHasActionErrors(['nomor_surat']);
    }
}
