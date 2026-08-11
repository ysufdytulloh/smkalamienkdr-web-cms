<?php

namespace Tests\Feature;

use App\Filament\Resources\RegistrantResource\Pages\ListRegistrants;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Tahap 2 Batch 7 — cetak formulir pendaftaran per siswa, aksi baris di tabel
 * pendaftar. Lihat spesifikasi §2.1.
 */
class CetakFormulirPendaftarTest extends TestCase
{
    use RefreshDatabase;

    public function test_aksi_cetak_formulir_menghasilkan_pdf(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $registrant = Registrant::factory()->create([
            'academic_year_id' => AcademicYear::factory()->create()->id,
            'program_id' => Program::factory()->create()->id,
        ]);

        Livewire::test(ListRegistrants::class)
            ->callTableAction('cetakFormulir', $registrant)
            ->assertFileDownloaded();
    }

    public function test_aksi_cetak_formulir_tetap_tampil_untuk_pendaftar_tahun_terkunci(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create(['locked_at' => now()]);
        $registrant = Registrant::factory()->create([
            'academic_year_id' => $tahun->id,
            'program_id' => Program::factory()->create()->id,
        ]);

        Livewire::test(ListRegistrants::class)
            ->assertTableActionVisible('cetakFormulir', $registrant);
    }
}
