<?php

namespace Tests\Feature;

use App\Mail\StatusPendaftaranBerubah;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Email otomatis ke pendaftar setiap status berubah (verified/accepted/rejected).
 * Dipicu dari App\Observers\RegistrantObserver, sama titik picu dengan jejak audit
 * (lihat RiwayatStatusPendaftarTest) — sengaja dua observer method berbeda dalam
 * satu class, bukan digabung satu method besar, supaya masing-masing tanggung
 * jawab (catat log vs kirim email) tetap mudah dibaca terpisah.
 */
class NotifikasiEmailStatusPendaftarTest extends TestCase
{
    use RefreshDatabase;

    private function pendaftar(array $override = []): Registrant
    {
        return Registrant::factory()->create(array_merge([
            'academic_year_id' => AcademicYear::factory()->create()->id,
            'program_id' => Program::factory()->create()->id,
            'status' => 'pending',
            'email' => 'ortu-siswa@contoh.test',
        ], $override));
    }

    public function test_status_berubah_ke_verified_mengirim_email(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->admin()->create());

        $registrant = $this->pendaftar();
        $registrant->update(['status' => 'verified']);

        Mail::assertSent(StatusPendaftaranBerubah::class, fn ($mail) => $mail->hasTo($registrant->email)
            && $mail->registrant->is($registrant));
    }

    public function test_status_berubah_ke_accepted_mengirim_email(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->admin()->create());

        $registrant = $this->pendaftar(['status' => 'verified']);
        $registrant->update(['status' => 'accepted']);

        Mail::assertSent(StatusPendaftaranBerubah::class, fn ($mail) => $mail->hasTo($registrant->email));
    }

    public function test_status_berubah_ke_rejected_mengirim_email(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->admin()->create());

        $registrant = $this->pendaftar(['status' => 'verified']);
        $registrant->update(['status' => 'rejected', 'alasan_ditolak' => 'Kuota jurusan penuh.']);

        Mail::assertSent(StatusPendaftaranBerubah::class, fn ($mail) => $mail->hasTo($registrant->email));
    }

    public function test_kolom_lain_berubah_tidak_mengirim_email(): void
    {
        Mail::fake();

        $registrant = $this->pendaftar();
        $registrant->update(['catatan_admin' => 'Catatan uji, bukan perubahan status.']);

        Mail::assertNotSent(StatusPendaftaranBerubah::class);
    }

    public function test_pendaftar_tanpa_email_tidak_mengirim_apa_pun(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->admin()->create());

        $registrant = $this->pendaftar(['email' => null]);
        $registrant->update(['status' => 'verified']);

        Mail::assertNothingSent();
    }

    public function test_membuat_pendaftar_baru_tidak_mengirim_email(): void
    {
        Mail::fake();

        $this->pendaftar();

        Mail::assertNothingSent();
    }

    public function test_email_terkirim_mencatat_waktu_di_email_sent_at(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->admin()->create());

        $registrant = $this->pendaftar();
        $registrant->update(['status' => 'verified']);

        $this->assertNotNull($registrant->fresh()->email_sent_at);
    }
}
