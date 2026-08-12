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
 * Tahap 2 Batch 6 — kartu peserta massal per jurusan. Lihat spesifikasi §2.1.
 *
 * QR sebelumnya dicoba format SVG sebaris (biar hemat memori dompdf saat
 * mencetak banyak sekaligus), tapi ternyata tidak ikut tervisualisasikan
 * saat PDF-nya benar-benar dirender (ketauan pas dites visual, bukan cuma
 * baca kode) — dibalik ke PNG base64 (2026-08-12), sama seperti kartu
 * peserta tunggal (card-pdf.blade.php) yang sudah kebukti render benar.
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

    public function test_qr_dirender_sebagai_gambar_base64_bukan_svg(): void
    {
        $tahun = AcademicYear::factory()->create();
        $program = Program::factory()->create();
        $registrant = Registrant::factory()->create(['academic_year_id' => $tahun->id, 'program_id' => $program->id]);

        $html = view('spmb.cetak.kartu-massal', [
            'tahun' => $tahun,
            'pendaftar' => collect([$registrant]),
        ])->render();

        $this->assertStringContainsString('data:image/png;base64', $html);
        $this->assertStringNotContainsString('<svg', $html);
    }
}
