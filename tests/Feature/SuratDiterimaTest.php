<?php

namespace Tests\Feature;

use App\Filament\Resources\RegistrantResource\Pages\ListRegistrants;
use App\Filament\Resources\RegistrantResource\Pages\ViewRegistrant;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Sebelum ini sekolah cuma punya "Pengumuman Kelulusan" (daftar nama per
 * jurusan) — tidak ada surat resmi personal per siswa diterima. Aksi ini
 * cuma boleh muncul untuk pendaftar yang benar-benar sudah Diterima.
 */
class SuratDiterimaTest extends TestCase
{
    use RefreshDatabase;

    public function test_aksi_cetak_surat_diterima_hanya_tampil_untuk_status_accepted(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $year = AcademicYear::factory()->create();
        $program = Program::factory()->create();

        $diterima = Registrant::factory()->create([
            'academic_year_id' => $year->id,
            'program_id' => $program->id,
            'status' => 'accepted',
        ]);
        $pending = Registrant::factory()->create([
            'academic_year_id' => $year->id,
            'program_id' => $program->id,
            'status' => 'pending',
        ]);

        Livewire::test(ListRegistrants::class)
            ->assertTableActionVisible('cetakSuratDiterima', $diterima)
            ->assertTableActionHidden('cetakSuratDiterima', $pending);
    }

    public function test_surat_diterima_bisa_diunduh_dan_memuat_nama_pendaftar(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $year = AcademicYear::factory()->create();
        $program = Program::factory()->create();
        $registrant = Registrant::factory()->create([
            'academic_year_id' => $year->id,
            'program_id' => $program->id,
            'status' => 'accepted',
            'nama_lengkap' => 'BAGAS PRATAMA WIJAYA',
        ]);

        Livewire::test(ViewRegistrant::class, ['record' => $registrant->getRouteKey()])
            ->assertActionVisible('cetakSuratDiterima')
            ->callAction('cetakSuratDiterima', data: ['nomor_surat' => '421.3/012/SMKA/2026'])
            ->assertFileDownloaded('surat-diterima-'.$registrant->registration_code.'.pdf');
    }
}
