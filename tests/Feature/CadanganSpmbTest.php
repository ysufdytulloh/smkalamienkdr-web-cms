<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Services\CadanganSpmb;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

/**
 * Batch 6 — cadangan data SPMB per tahun ajaran. Lihat spesifikasi §1.7.
 */
class CadanganSpmbTest extends TestCase
{
    use RefreshDatabase;

    private function bukaZip(string $path): ZipArchive
    {
        $zip = new ZipArchive;
        $zip->open($path);

        return $zip;
    }

    /**
     * count(N)->create() untuk Registrant sengaja dihindari di sini — semua
     * definition() diresolusi sebelum baris pertama tersimpan, sehingga
     * Registrant::generateCode() menghitung baris yang sama berulang dan
     * menghasilkan registration_code kembar. Dibuat satu-satu lewat perulangan.
     */
    private function buatPendaftar(int $jumlah, int $academicYearId, ?int $programId = null): void
    {
        $programId ??= Program::factory()->create()->id;

        for ($i = 0; $i < $jumlah; $i++) {
            Registrant::factory()->create([
                'academic_year_id' => $academicYearId,
                'program_id' => $programId,
            ]);
        }
    }

    public function test_cadangan_ringkas_berisi_tiga_berkas_yang_dijanjikan(): void
    {
        $tahun = AcademicYear::factory()->create(['name' => '2026/2027']);
        $this->buatPendaftar(3, $tahun->id);

        $path = (new CadanganSpmb)->ringkas($tahun);
        $zip = $this->bukaZip($path);

        $this->assertSame(3, $zip->numFiles);
        $this->assertNotFalse($zip->locateName('pendaftar.xlsx'));
        $this->assertNotFalse($zip->locateName('pendaftar.json'));
        $this->assertNotFalse($zip->locateName('INFO.txt'));

        @unlink($path);
    }

    public function test_info_txt_memuat_nama_tahun_dan_jumlah_pendaftar_yang_benar(): void
    {
        $tahun = AcademicYear::factory()->create(['name' => '2026/2027']);
        $this->buatPendaftar(5, $tahun->id);

        $path = (new CadanganSpmb)->ringkas($tahun);
        $zip = $this->bukaZip($path);
        $info = $zip->getFromName('INFO.txt');

        $this->assertStringContainsString('2026/2027', $info);
        $this->assertStringContainsString('5', $info);

        @unlink($path);
    }

    public function test_pendaftar_json_memuat_data_lengkap_tanpa_id_lokal(): void
    {
        $tahun = AcademicYear::factory()->create(['name' => '2026/2027']);
        $program = Program::factory()->create(['code' => 'TKJ']);
        Registrant::factory()->create([
            'academic_year_id' => $tahun->id,
            'program_id' => $program->id,
            'nama_lengkap' => 'Budi Santoso',
        ]);

        $path = (new CadanganSpmb)->ringkas($tahun);
        $zip = $this->bukaZip($path);
        $data = json_decode($zip->getFromName('pendaftar.json'), true);

        $this->assertSame('2026/2027', $data['tahun_ajaran']);
        $this->assertSame(1, $data['jumlah_pendaftar']);
        $this->assertSame('BUDI SANTOSO', $data['pendaftar'][0]['nama_lengkap']);
        $this->assertSame('TKJ', $data['pendaftar'][0]['jurusan_kode']);
        $this->assertArrayNotHasKey('academic_year_id', $data['pendaftar'][0]);
        $this->assertArrayNotHasKey('program_id', $data['pendaftar'][0]);

        @unlink($path);
    }

    public function test_cadangan_lengkap_menyertakan_berkas_unggahan(): void
    {
        Storage::fake('spmb');
        $tahun = AcademicYear::factory()->create(['name' => '2026/2027']);
        $registrant = Registrant::factory()->create(['academic_year_id' => $tahun->id]);
        $isiAsli = 'isi berkas kartu keluarga';
        $path = 'spmb/2026-2027/'.$registrant->registration_code.'/kk.pdf';
        Storage::disk('spmb')->put($path, $isiAsli);
        $registrant->documents()->create(['type' => 'kk', 'file_path' => $path, 'original_name' => 'kk.pdf']);

        $zipPath = (new CadanganSpmb)->lengkap($tahun);
        $zip = $this->bukaZip($zipPath);
        $namaDiZip = 'berkas/'.$registrant->registration_code.'/kk.pdf';

        $this->assertNotFalse($zip->locateName($namaDiZip));
        $this->assertSame($isiAsli, $zip->getFromName($namaDiZip));

        @unlink($zipPath);
    }

    public function test_cadangan_ringkas_tidak_menyertakan_berkas(): void
    {
        Storage::fake('spmb');
        $tahun = AcademicYear::factory()->create(['name' => '2026/2027']);
        $registrant = Registrant::factory()->create(['academic_year_id' => $tahun->id]);
        $path = 'spmb/2026-2027/'.$registrant->registration_code.'/kk.pdf';
        Storage::disk('spmb')->put($path, 'isi');
        $registrant->documents()->create(['type' => 'kk', 'file_path' => $path]);

        $zipPath = (new CadanganSpmb)->ringkas($tahun);
        $zip = $this->bukaZip($zipPath);

        $this->assertSame(3, $zip->numFiles, 'Cadangan ringkas hanya berisi xlsx, json, INFO.txt — tanpa folder berkas/.');

        @unlink($zipPath);
    }

    public function test_bersihkan_berkas_lama_menyapu_zip_lawas_saja(): void
    {
        $dir = storage_path('app/tmp');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $lama = $dir.'/cadangan-lawas-uji.zip';
        $baru = $dir.'/cadangan-baru-uji.zip';
        file_put_contents($lama, 'x');
        file_put_contents($baru, 'x');
        touch($lama, now()->subHours(2)->getTimestamp());
        touch($baru, now()->getTimestamp());

        (new CadanganSpmb)->bersihkanBerkasLama();

        $this->assertFileDoesNotExist($lama);
        $this->assertFileExists($baru);

        @unlink($baru);
    }
}
