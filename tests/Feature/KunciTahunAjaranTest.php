<?php

namespace Tests\Feature;

use App\Exceptions\TahunAjaranTerkunciException;
use App\Http\Middleware\CegahBot;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Batch 2 — penjagaan kunci tahun dipasang di lapisan model, bukan di tampilan
 * Filament, supaya aksi massal, tinker, atau fitur yang ditambahkan kemudian tidak
 * bisa menembusnya. Lihat spesifikasi §1.3.
 */
class KunciTahunAjaranTest extends TestCase
{
    use RefreshDatabase;

    private function pendaftarTerkunci(): Registrant
    {
        $tahun = AcademicYear::factory()->create(['locked_at' => now()]);
        $program = Program::factory()->create();

        return Registrant::factory()->create([
            'academic_year_id' => $tahun->id,
            'program_id' => $program->id,
        ]);
    }

    public function test_mengubah_pendaftar_dari_tahun_terkunci_ditolak(): void
    {
        $registrant = $this->pendaftarTerkunci();

        $this->expectException(TahunAjaranTerkunciException::class);
        $registrant->update(['nama_lengkap' => 'NAMA BARU']);
    }

    public function test_menghapus_pendaftar_dari_tahun_terkunci_ditolak(): void
    {
        $registrant = $this->pendaftarTerkunci();

        $this->expectException(TahunAjaranTerkunciException::class);
        $registrant->delete();
    }

    public function test_menambah_dokumen_ke_pendaftar_tahun_terkunci_ditolak(): void
    {
        $registrant = $this->pendaftarTerkunci();

        $this->expectException(TahunAjaranTerkunciException::class);
        $registrant->documents()->create([
            'type' => 'kk',
            'file_path' => 'spmb/x/x/kk.pdf',
        ]);
    }

    public function test_pendaftaran_publik_ke_tahun_terkunci_ditolak(): void
    {
        AcademicYear::factory()->create(['spmb_open' => true, 'locked_at' => now()]);
        $program = Program::factory()->create();

        $response = $this->post(route('spmb.store'), [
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
            CegahBot::FIELD_WAKTU => encrypt(now()->subSeconds(10)->timestamp),
        ]);

        $response->assertRedirect(route('spmb.index'));
        $response->assertSessionHas('error');
        $this->assertSame(0, Registrant::count());
    }

    public function test_setelah_kunci_dibuka_pendaftar_bisa_diubah_dan_dihapus_lagi(): void
    {
        $registrant = $this->pendaftarTerkunci();
        $registrant->academicYear->update(['locked_at' => null]);

        $registrant->update(['nama_lengkap' => 'NAMA BARU']);
        $this->assertSame('NAMA BARU', $registrant->fresh()->nama_lengkap);

        $registrant->delete();
        $this->assertSoftDeleted($registrant);
    }
}
