<?php

namespace Tests\Feature;

use App\Http\Middleware\CegahBot;
use App\Models\AcademicYear;
use App\Models\ContactMessage;
use App\Models\Program;
use App\Models\Registrant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * Batch 5 — throttle dan honeypot pada formulir publik. Lihat spesifikasi §1.6.
 */
class RemFormulirPublikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Batas throttle tersimpan di cache per IP, bukan di database — RefreshDatabase
        // tidak menyentuhnya. Kunci cache yang dipakai ThrottleRequests dibentuk dari
        // sha1(prefix + domain + IP), bukan sesuatu yang praktis ditebak balik, jadi
        // yang paling aman adalah membersihkan seluruh cache, bukan satu kunci saja.
        Cache::flush();
    }

    private function payloadSpmb(int $programId, array $override = []): array
    {
        return array_merge([
            'program_id' => $programId,
            'nama_lengkap' => 'Budi Santoso',
            'tempat_lahir' => 'Kediri',
            'tanggal_lahir' => '2010-05-15',
            'jenis_kelamin' => 'L',
            'asal_sekolah' => 'SMP Negeri 1 Kediri',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 1, Kediri',
            'nama_ibu' => 'Siti Aminah',
            'nama_ayah' => 'Joko Widodo',
            'no_hp_ortu' => '081234567891',
            'alamat_ortu' => 'Jl. Merdeka No. 1, Kediri',
            'setuju_privasi' => '1',
            CegahBot::FIELD_WAKTU => encrypt(now()->subSeconds(10)->timestamp),
        ], $override);
    }

    public function test_kiriman_ke_31_formulir_spmb_dalam_satu_jam_kena_batas(): void
    {
        AcademicYear::factory()->create(['spmb_open' => true]);
        $program = Program::factory()->create();

        for ($i = 1; $i <= 30; $i++) {
            $this->post(route('spmb.store'), $this->payloadSpmb($program->id));
        }

        $response = $this->post(route('spmb.store'), $this->payloadSpmb($program->id));

        $response->assertStatus(429);
    }

    public function test_kiriman_ke_6_formulir_kontak_dalam_satu_jam_kena_batas(): void
    {
        $payload = [
            'name' => 'Budi',
            'message' => 'Halo, saya ingin bertanya.',
            CegahBot::FIELD_WAKTU => encrypt(now()->subSeconds(10)->timestamp),
        ];

        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('kontak.store'), $payload);
        }

        $response = $this->post(route('kontak.store'), $payload);

        $response->assertStatus(429);
    }

    public function test_isian_jebakan_terisi_menolak_kiriman_spmb(): void
    {
        AcademicYear::factory()->create(['spmb_open' => true]);
        $program = Program::factory()->create();

        $payload = $this->payloadSpmb($program->id, [
            CegahBot::FIELD_JEBAKAN => 'http://spam.contoh',
        ]);

        $this->post(route('spmb.store'), $payload);

        $this->assertSame(0, Registrant::count());
    }

    public function test_kiriman_terlalu_cepat_ditolak(): void
    {
        AcademicYear::factory()->create(['spmb_open' => true]);
        $program = Program::factory()->create();

        $payload = $this->payloadSpmb($program->id, [
            CegahBot::FIELD_WAKTU => encrypt(now()->timestamp),
        ]);

        $this->post(route('spmb.store'), $payload);

        $this->assertSame(0, Registrant::count());
    }

    public function test_kiriman_wajar_tetap_lolos(): void
    {
        AcademicYear::factory()->create(['spmb_open' => true]);
        $program = Program::factory()->create();

        $response = $this->post(route('spmb.store'), $this->payloadSpmb($program->id));

        $response->assertRedirect();
        $this->assertSame(1, Registrant::count());
    }

    public function test_kiriman_kontak_wajar_tetap_lolos(): void
    {
        $payload = [
            'name' => 'Budi',
            'message' => 'Halo, saya ingin bertanya.',
            CegahBot::FIELD_WAKTU => encrypt(now()->subSeconds(10)->timestamp),
        ];

        $response = $this->post(route('kontak.store'), $payload);

        $response->assertRedirect();
        $this->assertSame(1, ContactMessage::count());
    }
}
