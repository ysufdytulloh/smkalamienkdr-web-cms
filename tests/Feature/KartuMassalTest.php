<?php

namespace Tests\Feature;

use App\Filament\Pages\CetakDokumen;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Tahap 2 Batch 6 — kartu peserta massal per jurusan, QR sebagai SVG sebaris (bukan
 * PNG base64) supaya tidak menghabiskan memori dompdf saat mencetak banyak sekaligus.
 * Lihat spesifikasi §2.1.
 */
class KartuMassalTest extends TestCase
{
    use RefreshDatabase;

    public function test_aksi_kartu_massal_menghasilkan_pdf_untuk_jurusan_terpilih(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create(['is_active' => true]);
        $tkj = Program::factory()->create(['name' => 'Teknik Komputer dan Jaringan']);
        Registrant::factory()->create(['academic_year_id' => $tahun->id, 'program_id' => $tkj->id]);

        Livewire::test(CetakDokumen::class)
            ->set('selectedYearId', $tahun->id)
            ->mountAction('kartuMassal')
            ->setActionData(['program_id' => $tkj->id])
            ->callMountedAction()
            ->assertFileDownloaded();
    }

    public function test_aksi_kartu_massal_menerima_pilihan_belum_memilih_jurusan(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create(['is_active' => true]);
        Registrant::factory()->create(['academic_year_id' => $tahun->id, 'program_id' => null]);

        Livewire::test(CetakDokumen::class)
            ->set('selectedYearId', $tahun->id)
            ->mountAction('kartuMassal')
            ->setActionData(['program_id' => 'kosong'])
            ->callMountedAction()
            ->assertFileDownloaded();
    }

    public function test_qr_dirender_sebagai_svg_bukan_gambar_base64(): void
    {
        $tahun = AcademicYear::factory()->create();
        $program = Program::factory()->create();
        $registrant = Registrant::factory()->create(['academic_year_id' => $tahun->id, 'program_id' => $program->id]);

        $html = view('spmb.cetak.kartu-massal', [
            'tahun' => $tahun,
            'pendaftar' => collect([$registrant]),
        ])->render();

        $this->assertStringContainsString('<svg', $html);
        $this->assertStringNotContainsString('data:image/png;base64', $html);
    }
}
