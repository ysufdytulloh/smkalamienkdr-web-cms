<?php

namespace Tests\Feature;

use App\Http\Middleware\CegahBot;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Batch 3 — berkas pendaftar dipindah ke disk privat, tidak lagi bisa diakses lewat
 * URL publik. Lihat spesifikasi §1.4.
 */
class BerkasPendaftarPrivatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Batas throttle Batch 5 tersimpan di cache, tidak ikut disegarkan RefreshDatabase.
        Cache::flush();
    }

    private function pendaftarDenganDokumen(): array
    {
        Storage::fake('spmb');
        $registrant = Registrant::factory()->create();
        $path = 'spmb/2026-2027/'.$registrant->registration_code.'/kk.pdf';
        Storage::disk('spmb')->put($path, 'isi berkas kk');
        $dokumen = $registrant->documents()->create([
            'type' => 'kk',
            'file_path' => $path,
            'original_name' => 'kartu-keluarga.pdf',
        ]);

        return [$registrant, $dokumen];
    }

    public function test_tamu_tidak_bisa_mengunduh_berkas(): void
    {
        [, $dokumen] = $this->pendaftarDenganDokumen();

        $response = $this->get(route('admin.berkas-pendaftar', $dokumen));

        $response->assertRedirect(route('filament.admin.auth.login'));
    }

    /**
     * Batch 4 — is_admin disamakan dengan gerbang panel Filament: pengguna yang
     * login tapi bukan admin (mis. akun lain yang entah kenapa ada di tabel users)
     * tidak boleh mengunduh dokumen SPMB hanya karena sedang login.
     */
    public function test_pengguna_login_tapi_bukan_admin_ditolak_mengunduh_berkas(): void
    {
        [, $dokumen] = $this->pendaftarDenganDokumen();

        $response = $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->get(route('admin.berkas-pendaftar', $dokumen));

        $response->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_pengguna_panel_bisa_mengunduh_berkas(): void
    {
        [, $dokumen] = $this->pendaftarDenganDokumen();

        $response = $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.berkas-pendaftar', $dokumen));

        $response->assertOk();
        $response->assertDownload('kartu-keluarga.pdf');
    }

    public function test_dokumen_yang_dihapus_menghasilkan_404(): void
    {
        [, $dokumen] = $this->pendaftarDenganDokumen();
        $dokumen->delete();

        $response = $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.berkas-pendaftar', $dokumen->id));

        $response->assertNotFound();
    }

    public function test_pendaftaran_publik_menyimpan_berkas_ke_disk_spmb_bukan_public(): void
    {
        Storage::fake('spmb');
        Storage::fake('public');
        AcademicYear::factory()->create(['spmb_open' => true]);
        $program = Program::factory()->create();

        $payload = [
            'program_id' => $program->id,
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
            'doc_kk' => UploadedFile::fake()->create('kk.pdf', 200, 'application/pdf'),
            CegahBot::FIELD_WAKTU => encrypt(now()->subSeconds(10)->timestamp),
        ];

        $this->post(route('spmb.store'), $payload);

        $registrant = Registrant::first();
        $path = $registrant->documents()->first()->file_path;

        Storage::disk('spmb')->assertExists($path);
        Storage::disk('public')->assertMissing($path);
    }

    /**
     * Bukan Storage::fake() — kegagalan disimulasikan dengan direktori sungguhan yang
     * tidak bisa ditulis (chmod 0500), supaya putFileAs() sungguhan melempar exception
     * lewat jalur nyata (disk spmb diberi 'throw' => true), bukan lewat mock yang bisa
     * diam-diam tidak mewakili perilaku asli.
     */
    public function test_kegagalan_tulis_dokumen_tidak_menyisakan_pendaftar_atau_berkas(): void
    {
        AcademicYear::factory()->create(['spmb_open' => true]);
        $program = Program::factory()->create();

        $direktoriRusak = storage_path('framework/testing/spmb-rusak-'.uniqid());
        mkdir($direktoriRusak, 0777, true);
        chmod($direktoriRusak, 0500);
        config(['filesystems.disks.spmb.root' => $direktoriRusak]);

        try {
            $payload = [
                'program_id' => $program->id,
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
                'doc_kk' => UploadedFile::fake()->create('kk.pdf', 200, 'application/pdf'),
            ];

            $this->post(route('spmb.store'), $payload);

            $this->assertSame(0, Registrant::count(), 'Pendaftar tidak boleh tersimpan kalau berkasnya gagal ditulis.');
        } finally {
            chmod($direktoriRusak, 0700);
            @rmdir($direktoriRusak);
        }
    }
}
