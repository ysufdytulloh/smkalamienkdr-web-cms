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
 * Tahap 2 Batch 2 — daftar pendaftar menyaring tahun aktif secara bawaan. Lihat
 * spesifikasi §2.3.
 */
class DaftarPendaftarFilterTahunTest extends TestCase
{
    use RefreshDatabase;

    public function test_tanpa_mengubah_filter_hanya_menampilkan_tahun_aktif(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $program = Program::factory()->create();

        $tahunAktif = AcademicYear::factory()->create(['name' => '2026/2027', 'is_active' => true]);
        $tahunLama = AcademicYear::factory()->create(['name' => '2025/2026', 'is_active' => false]);

        $pendaftarAktif = Registrant::factory()->create([
            'academic_year_id' => $tahunAktif->id,
            'program_id' => $program->id,
        ]);
        $pendaftarLama = Registrant::factory()->create([
            'academic_year_id' => $tahunLama->id,
            'program_id' => $program->id,
        ]);

        Livewire::test(ListRegistrants::class)
            ->assertCanSeeTableRecords([$pendaftarAktif])
            ->assertCanNotSeeTableRecords([$pendaftarLama]);
    }

    public function test_mengubah_filter_ke_semua_menampilkan_semua_tahun(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $program = Program::factory()->create();

        $tahunAktif = AcademicYear::factory()->create(['name' => '2026/2027', 'is_active' => true]);
        $tahunLama = AcademicYear::factory()->create(['name' => '2025/2026', 'is_active' => false]);

        $pendaftarAktif = Registrant::factory()->create([
            'academic_year_id' => $tahunAktif->id,
            'program_id' => $program->id,
        ]);
        $pendaftarLama = Registrant::factory()->create([
            'academic_year_id' => $tahunLama->id,
            'program_id' => $program->id,
        ]);

        Livewire::test(ListRegistrants::class)
            ->filterTable('academic_year_id', '')
            ->assertCanSeeTableRecords([$pendaftarAktif, $pendaftarLama]);
    }
}
