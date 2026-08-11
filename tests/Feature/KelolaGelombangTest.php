<?php

namespace Tests\Feature;

use App\Filament\Resources\AcademicYearResource\RelationManagers\RegistrationWavesRelationManager;
use App\Models\AcademicYear;
use App\Models\RegistrationWave;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Celah yang dicatat di rencana Tahap 2: sebelumnya tidak ada cara mengelola
 * gelombang pendaftaran dari panel sama sekali, hanya lewat tinker/seeder.
 */
class KelolaGelombangTest extends TestCase
{
    use RefreshDatabase;

    public function test_panitia_bisa_membuat_gelombang_baru(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create();

        Livewire::test(RegistrationWavesRelationManager::class, ['ownerRecord' => $tahun, 'pageClass' => ''])
            ->callTableAction('create', data: [
                'name' => 'Gelombang 1',
                'start_date' => '2026-01-01',
                'end_date' => '2026-03-31',
                'quota' => 36,
                'is_active' => true,
            ]);

        $this->assertSame(1, $tahun->registrationWaves()->count());
        $this->assertSame('Gelombang 1', $tahun->registrationWaves()->first()->name);
    }

    public function test_gelombang_tahun_terkunci_tidak_bisa_diubah_atau_dihapus(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create(['locked_at' => now()]);
        $gelombang = RegistrationWave::factory()->create(['academic_year_id' => $tahun->id]);

        Livewire::test(RegistrationWavesRelationManager::class, ['ownerRecord' => $tahun, 'pageClass' => ''])
            ->assertTableActionHidden('edit', $gelombang)
            ->assertTableActionHidden('delete', $gelombang);
    }

    public function test_tombol_tambah_gelombang_tersembunyi_untuk_tahun_terkunci(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create(['locked_at' => now()]);

        Livewire::test(RegistrationWavesRelationManager::class, ['ownerRecord' => $tahun, 'pageClass' => ''])
            ->assertTableActionHidden('create');
    }
}
