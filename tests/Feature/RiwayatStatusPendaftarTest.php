<?php

namespace Tests\Feature;

use App\Filament\Resources\RegistrantResource\Pages\EditRegistrant;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\RegistrantStatusLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Tahap 2 Batch 1 — jejak audit perubahan status pendaftar. Lihat spesifikasi §2.2.
 */
class RiwayatStatusPendaftarTest extends TestCase
{
    use RefreshDatabase;

    private function pendaftar(): Registrant
    {
        return Registrant::factory()->create([
            'academic_year_id' => AcademicYear::factory()->create()->id,
            'program_id' => Program::factory()->create()->id,
            'status' => 'pending',
        ]);
    }

    public function test_mengubah_status_menghasilkan_satu_log(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $registrant = $this->pendaftar();
        $registrant->update(['status' => 'verified']);

        $this->assertSame(1, $registrant->statusLogs()->count());
        $log = $registrant->statusLogs()->first();
        $this->assertSame('pending', $log->dari);
        $this->assertSame('verified', $log->ke);
        $this->assertSame($admin->id, $log->user_id);
    }

    public function test_mengubah_kolom_lain_tidak_menghasilkan_log(): void
    {
        $registrant = $this->pendaftar();
        $registrant->update(['catatan_admin' => 'Catatan uji, bukan perubahan status.']);

        $this->assertSame(0, $registrant->statusLogs()->count());
    }

    public function test_membuat_pendaftar_baru_tidak_menghasilkan_log(): void
    {
        $registrant = $this->pendaftar();

        $this->assertSame(0, $registrant->statusLogs()->count());
        $this->assertSame(0, RegistrantStatusLog::count());
    }

    public function test_menghapus_pendaftar_ikut_menghapus_log_via_cascade(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $registrant = $this->pendaftar();
        $registrant->update(['status' => 'verified']);
        $registrant->update(['status' => 'accepted']);

        $this->assertSame(2, RegistrantStatusLog::where('registrant_id', $registrant->id)->count());

        $registrant->forceDelete();

        $this->assertSame(0, RegistrantStatusLog::where('registrant_id', $registrant->id)->count());
    }

    public function test_log_tanpa_pengguna_login_mencatat_user_id_kosong(): void
    {
        $registrant = $this->pendaftar();
        $registrant->update(['status' => 'verified']);

        $log = $registrant->statusLogs()->first();
        $this->assertNull($log->user_id);
    }

    public function test_halaman_ubah_pendaftar_menampilkan_riwayat_status(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $registrant = $this->pendaftar();
        $registrant->update(['status' => 'verified']);

        Livewire::test(EditRegistrant::class, ['record' => $registrant->getRouteKey()])
            ->assertOk()
            ->assertSee('Riwayat Perubahan Status')
            ->assertSee('Menunggu Verifikasi → Terverifikasi');
    }
}
