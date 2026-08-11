<?php

namespace App\Services;

use App\Exports\RegistrantsDapodikExport;
use App\Models\AcademicYear;
use App\Models\Registrant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use ZipArchive;

/**
 * Cadangan data SPMB per tahun ajaran, diunduh manual dari panel. Lihat spesifikasi
 * §1.7. Bukan cadangan seluruh situs — hanya data dan berkas pendaftar tahun yang
 * dipilih, karena itu yang paling tidak tergantikan dan paling sering disentuh manusia.
 *
 * Dua mode:
 * - ringkas(): data saja (xlsx + json), ringan, aman dijalankan tiap minggu.
 * - lengkap(): data + seluruh berkas unggahan, dipakai sekali di akhir tiap gelombang.
 */
class CadanganSpmb
{
    /** Berkas sementara yang lebih tua dari ini (menit) disapu bersih. */
    private const UMUR_MAKSIMAL_MENIT = 60;

    public function ringkas(AcademicYear $tahun): string
    {
        return $this->buat($tahun, lengkap: false);
    }

    public function lengkap(AcademicYear $tahun): string
    {
        return $this->buat($tahun, lengkap: true);
    }

    private function buat(AcademicYear $tahun, bool $lengkap): string
    {
        $this->bersihkanBerkasLama();

        $registrants = Registrant::with(['program', 'documents'])
            ->where('academic_year_id', $tahun->id)
            ->orderBy('nama_lengkap')
            ->get();

        $path = $this->pathTujuan($tahun, $lengkap);

        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        // xlsx untuk dibaca manusia — dipakai ulang dari halaman Laporan & Export
        // supaya format Dapodik-nya tidak dua kali ditulis di dua tempat berbeda.
        $zip->addFromString(
            'pendaftar.xlsx',
            Excel::raw(new RegistrantsDapodikExport($tahun->id), ExcelFormat::XLSX),
        );

        // json di samping xlsx karena Excel merusak data: NIK 16 digit berubah jadi
        // notasi ilmiah, nomor HP kehilangan nol di depan, tanggal berubah format.
        // json juga yang dibaca ulang oleh spmb:pulihkan-cadangan.
        $zip->addFromString('pendaftar.json', $this->keJson($tahun, $registrants));

        $zip->addFromString('INFO.txt', $this->keInfoText($tahun, $registrants->count(), $lengkap));

        if ($lengkap) {
            $this->sertakanBerkas($zip, $registrants);
        }

        $zip->close();

        return $path;
    }

    private function pathTujuan(AcademicYear $tahun, bool $lengkap): string
    {
        $slugTahun = Str::slug($tahun->name);
        $jenis = $lengkap ? 'lengkap' : 'ringkas';
        $stempel = now()->format('Ymd-His');

        $dir = storage_path('app/tmp');
        if (! is_dir($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        return "{$dir}/cadangan-{$slugTahun}-{$jenis}-{$stempel}.zip";
    }

    /**
     * @param  Collection<int, Registrant>  $registrants
     */
    private function keJson(AcademicYear $tahun, $registrants): string
    {
        $data = [
            'tahun_ajaran' => $tahun->name,
            'dibuat_pada' => now()->toIso8601String(),
            'jumlah_pendaftar' => $registrants->count(),
            'pendaftar' => $registrants->map(function (Registrant $r) {
                return [
                    // academic_year_id, program_id, dan registration_wave_id sengaja
                    // dibuang: ketiganya ID lokal yang bisa berbeda di lingkungan lain.
                    // Saat dipulihkan, academic_year_id dicari ulang lewat 'tahun_ajaran'
                    // dan program_id lewat 'jurusan_kode' di bawah; wave dibiarkan kosong
                    // (bukan bagian dari yang dijamin cadangan ini).
                    ...$r->only(array_diff($r->getFillable(), ['academic_year_id', 'program_id', 'registration_wave_id'])),
                    'jurusan_kode' => $r->program?->code,
                    'documents' => $r->documents->map(fn ($d) => [
                        'type' => $d->type,
                        'file_path' => $d->file_path,
                        'original_name' => $d->original_name,
                    ])->all(),
                ];
            })->all(),
        ];

        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function keInfoText(AcademicYear $tahun, int $jumlah, bool $lengkap): string
    {
        $jenis = $lengkap ? 'Lengkap (data + berkas unggahan)' : 'Ringkas (data saja)';

        return implode(PHP_EOL, [
            'Cadangan Data SPMB — SMK Al-Amien Kediri',
            '=========================================',
            "Tahun ajaran   : {$tahun->name}",
            'Jenis cadangan : '.$jenis,
            'Dibuat pada    : '.now()->translatedFormat('d F Y H:i').' WIB',
            "Jumlah pendaftar: {$jumlah}",
            '',
            'Untuk memulihkan cadangan ini, jalankan:',
            '  php artisan spmb:pulihkan-cadangan <nama-berkas.zip>',
            '',
            'Cadangan ini hanya berisi data SPMB tahun ajaran di atas — bukan',
            'cadangan seluruh situs (berita, galeri, pengaturan, dsb).',
        ]);
    }

    /**
     * @param  Collection<int, Registrant>  $registrants
     */
    private function sertakanBerkas(ZipArchive $zip, $registrants): void
    {
        foreach ($registrants as $registrant) {
            foreach ($registrant->documents as $dokumen) {
                if (! Storage::disk('spmb')->exists($dokumen->file_path)) {
                    continue;
                }

                $namaDiZip = 'berkas/'.$registrant->registration_code.'/'.basename($dokumen->file_path);
                $zip->addFile(Storage::disk('spmb')->path($dokumen->file_path), $namaDiZip);

                // JPG dan PDF sudah terkompresi sendiri — memaksa kompresi ulang cuma
                // membebani CPU shared hosting tanpa mengecilkan ukurannya lebih jauh.
                $zip->setCompressionName($namaDiZip, ZipArchive::CM_STORE);
            }
        }
    }

    /**
     * Sisa zip yang gagal terkirim (mis. permintaan terputus) dibersihkan di sini,
     * dipanggil tiap kali halaman Cadangan Data dibuka — bukan lewat cron, supaya
     * tidak butuh penjadwalan tambahan di shared hosting.
     */
    public function bersihkanBerkasLama(): void
    {
        $dir = storage_path('app/tmp');

        if (! is_dir($dir)) {
            return;
        }

        $batas = now()->subMinutes(self::UMUR_MAKSIMAL_MENIT)->getTimestamp();

        foreach (File::files($dir) as $berkas) {
            if ($berkas->getMTime() < $batas) {
                @unlink($berkas->getPathname());
            }
        }
    }
}
