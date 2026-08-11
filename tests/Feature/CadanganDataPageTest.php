<?php

namespace Tests\Feature;

use App\Filament\Pages\CadanganData;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Batch 6 — halaman panel untuk mengunduh cadangan. Lihat spesifikasi §1.7.
 */
class CadanganDataPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_tahun_aktif_terpilih_secara_bawaan(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        AcademicYear::factory()->create(['name' => '2025/2026', 'is_active' => false]);
        $aktif = AcademicYear::factory()->create(['name' => '2026/2027', 'is_active' => true]);

        Livewire::test(CadanganData::class)
            ->assertSet('selectedYearId', $aktif->id);
    }

    public function test_tombol_ringkas_menghasilkan_unduhan_zip(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create(['is_active' => true]);
        $program = Program::factory()->create();
        Registrant::factory()->create(['academic_year_id' => $tahun->id, 'program_id' => $program->id]);

        Livewire::test(CadanganData::class)
            ->set('selectedYearId', $tahun->id)
            ->callAction('ringkas')
            ->assertFileDownloaded();
    }

    public function test_tombol_lengkap_meminta_konfirmasi(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create(['is_active' => true]);

        Livewire::test(CadanganData::class)
            ->set('selectedYearId', $tahun->id)
            ->mountAction('lengkap')
            ->assertActionMounted('lengkap');
    }
}
