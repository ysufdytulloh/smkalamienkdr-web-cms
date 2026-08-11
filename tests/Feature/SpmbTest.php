<?php

namespace Tests\Feature;

use App\Filament\Resources\RegistrantResource;
use App\Http\Controllers\SpmbController;
use App\Http\Middleware\CegahBot;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SpmbTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Batas throttle Batch 5 tersimpan di cache, bukan di database — RefreshDatabase
        // tidak menyentuhnya, dan test-test di berkas ini mengirim POST berkali-kali.
        Cache::flush();
    }

    private function validPayload(int $programId): array
    {
        return [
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
            // Wajib ada, dibaca App\Http\Middleware\CegahBot (Batch 5) sebelum
            // permintaan sampai ke controller sama sekali.
            CegahBot::FIELD_WAKTU => encrypt(now()->subSeconds(10)->timestamp),
        ];
    }

    public function test_registration_succeeds_when_spmb_open(): void
    {
        $year = AcademicYear::factory()->create(['spmb_open' => true]);
        $program = Program::factory()->create();

        $response = $this->post(route('spmb.store'), $this->validPayload($program->id));

        $registrant = Registrant::first();

        $this->assertNotNull($registrant, 'Pendaftar seharusnya tersimpan.');
        $this->assertSame('BUDI SANTOSO', $registrant->nama_lengkap, 'Model meng-uppercase nama_lengkap lewat mutator — ini perilaku yang disengaja.');
        $this->assertSame($year->id, $registrant->academic_year_id);
        $this->assertNotEmpty($registrant->registration_code);
        $response->assertRedirect(route('spmb.success', $registrant->registration_code));
    }

    public function test_registration_stores_uploaded_documents(): void
    {
        Storage::fake('spmb');
        AcademicYear::factory()->create(['spmb_open' => true]);
        $program = Program::factory()->create();

        $payload = $this->validPayload($program->id);
        $payload['doc_kk'] = UploadedFile::fake()->create('kk.pdf', 200, 'application/pdf');

        $this->post(route('spmb.store'), $payload);

        $registrant = Registrant::first();

        $this->assertSame(1, $registrant->documents()->count());
        Storage::disk('spmb')->assertExists($registrant->documents()->first()->file_path);
    }

    public function test_public_form_accepts_every_field_the_admin_panel_has(): void
    {
        Storage::fake('spmb');
        AcademicYear::factory()->create(['spmb_open' => true]);
        $program = Program::factory()->create();

        // Field yang dulu tervalidasi tapi tidak punya input di formulir publik.
        $payload = $this->validPayload($program->id) + [
            'anak_ke' => 2,
            'no_akta' => '3271-LT-01022010-0007',
            'nik_ibu' => '3571014405800001',
            'nik_ayah' => '3571010101750002',
            'doc_dtks' => UploadedFile::fake()->create('kip.pdf', 50, 'application/pdf'),
        ];

        $this->post(route('spmb.store'), $payload)->assertSessionHasNoErrors();

        $registrant = Registrant::first();

        // Kolom anak_ke bertipe string(2) di migrasi, jadi nilainya kembali sebagai string.
        $this->assertSame('2', $registrant->anak_ke);
        $this->assertSame('3271-LT-01022010-0007', $registrant->no_akta);
        $this->assertSame('3571014405800001', $registrant->nik_ibu);
        $this->assertSame('3571010101750002', $registrant->nik_ayah);
        $this->assertSame(1, $registrant->documents()->where('type', 'dtks')->count());
    }

    /**
     * Panel admin menulis berkas lewat relasi documents, bukan kolom doc_* —
     * kolom itu tidak ada di tabel registrants, jadi dulu unggahan petugas hilang diam-diam.
     */
    public function test_admin_document_helper_writes_to_documents_relation(): void
    {
        Storage::fake('spmb');
        $year = AcademicYear::factory()->create();
        $program = Program::factory()->create();
        $registrant = Registrant::factory()->create([
            'academic_year_id' => $year->id,
            'program_id' => $program->id,
        ]);

        RegistrantResource::simpanBerkasDariForm($registrant, [
            'doc_kk' => 'spmb/2026-2027/SMKA-01-0001/kk.pdf',
            'doc_dtks' => ['spmb/2026-2027/SMKA-01-0001/kip-a.pdf', 'spmb/2026-2027/SMKA-01-0001/kip-b.pdf'],
        ]);

        $this->assertSame(1, $registrant->documents()->where('type', 'kk')->count());
        $this->assertSame(2, $registrant->documents()->where('type', 'dtks')->count());

        // Form dimuat kembali: field tunggal berisi string, field ganda berisi array.
        $data = RegistrantResource::isiBerkasKeForm($registrant->fresh(), []);
        $this->assertSame('spmb/2026-2027/SMKA-01-0001/kk.pdf', $data['doc_kk']);
        $this->assertCount(2, $data['doc_dtks']);
        $this->assertNull($data['doc_akta']);

        // Melepas satu berkas KIP menghapus barisnya, tidak menyisakan data yatim.
        RegistrantResource::simpanBerkasDariForm($registrant->fresh(), [
            'doc_dtks' => ['spmb/2026-2027/SMKA-01-0001/kip-a.pdf'],
        ]);
        $this->assertSame(1, $registrant->documents()->where('type', 'dtks')->count());
        $this->assertSame(1, $registrant->documents()->where('type', 'kk')->count());
    }

    public function test_admin_and_public_use_the_same_document_type_map(): void
    {
        $publik = (new \ReflectionClass(SpmbController::class))
            ->getConstant('DOC_TYPES');

        $this->assertSame($publik, RegistrantResource::DOC_TYPES);
        $this->assertSame(
            array_values(RegistrantResource::DOC_TYPES),
            ['akta', 'kk', 'ktp_ortu', 'foto', 'skl', 'dtks'],
        );
    }

    public function test_registration_blocked_when_spmb_closed(): void
    {
        AcademicYear::factory()->create(['spmb_open' => false]);
        $program = Program::factory()->create();

        $response = $this->post(route('spmb.store'), $this->validPayload($program->id));

        $response->assertRedirect(route('spmb.index'));
        $response->assertSessionHas('error');
        $this->assertSame(0, Registrant::count(), 'Tidak boleh ada pendaftar tersimpan saat SPMB ditutup.');
    }

    public function test_create_form_redirects_when_spmb_closed(): void
    {
        AcademicYear::factory()->create(['spmb_open' => false]);

        $this->get(route('spmb.create'))
            ->assertRedirect(route('spmb.index'))
            ->assertSessionHas('error');
    }

    public function test_store_rejects_missing_required_fields(): void
    {
        AcademicYear::factory()->create(['spmb_open' => true]);

        // Kosong kecuali kolom honeypot: yang diuji di sini validasi field wajib,
        // bukan CegahBot — tanpa kolom waktu render, CegahBot menolak lebih dulu
        // sebelum validasi field sempat berjalan sama sekali.
        $response = $this->post(route('spmb.store'), [
            CegahBot::FIELD_WAKTU => encrypt(now()->subSeconds(10)->timestamp),
        ]);

        $response->assertSessionHasErrors(['program_id', 'nama_lengkap', 'nama_ibu', 'nama_ayah']);
        $this->assertSame(0, Registrant::count());
    }

    public function test_check_status_finds_existing_registration(): void
    {
        $year = AcademicYear::factory()->create();
        $program = Program::factory()->create();
        $registrant = Registrant::factory()->create([
            'academic_year_id' => $year->id,
            'program_id' => $program->id,
        ]);

        $response = $this->post(route('spmb.do-check'), ['kode' => $registrant->registration_code]);

        $response->assertOk();
        $response->assertSee($registrant->registration_code);
    }

    public function test_check_status_reports_not_found_for_unknown_code(): void
    {
        $response = $this->post(route('spmb.do-check'), ['kode' => 'SMKA-00-9999']);

        $response->assertOk();
        $response->assertSee('Kode tidak ditemukan');
    }

    public function test_card_pdf_downloads_for_existing_registration(): void
    {
        $year = AcademicYear::factory()->create();
        $program = Program::factory()->create();
        $registrant = Registrant::factory()->create([
            'academic_year_id' => $year->id,
            'program_id' => $program->id,
        ]);

        $response = $this->get(route('spmb.kartu.pdf', $registrant->registration_code));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }
}
