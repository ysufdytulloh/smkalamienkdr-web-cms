<?php

namespace App\Console\Commands;

use App\Models\AcademicYear;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Menggantikan rangkaian klik yang rawan terlupa saat tahun ajaran berganti. Lihat
 * spesifikasi §2.4.
 */
class BukaTahunAjaranBaru extends Command
{
    protected $signature = 'spmb:tahun-baru {nama : Contoh: 2027/2028} {--salin-gelombang : Salin gelombang tahun aktif saat ini sebagai rancangan awal}';

    protected $description = 'Mengunci tahun ajaran aktif dan membuka tahun ajaran baru';

    public function handle(): int
    {
        $nama = $this->argument('nama');

        if (AcademicYear::where('name', $nama)->exists()) {
            $this->error("Tahun ajaran \"{$nama}\" sudah ada.");

            return self::FAILURE;
        }

        $aktifSaatIni = AcademicYear::where('is_active', true)->first();
        $salinGelombang = (bool) $this->option('salin-gelombang');

        $this->info($aktifSaatIni
            ? "Tahun aktif saat ini: {$aktifSaatIni->name} — akan dikunci."
            : 'Tidak ada tahun ajaran aktif saat ini.');
        $this->info("Tahun baru: {$nama} — akan diaktifkan, pendaftaran TIDAK otomatis dibuka.");
        $this->info($salinGelombang
            ? 'Gelombang tahun aktif saat ini akan disalin sebagai rancangan awal.'
            : 'Gelombang tidak disalin — tahun baru dimulai tanpa gelombang.');

        if (! $this->confirm('Lanjutkan?')) {
            $this->comment('Dibatalkan. Tidak ada data yang diubah.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($aktifSaatIni, $nama, $salinGelombang): void {
            $aktifSaatIni?->update(['locked_at' => now()]);

            $tahunBaru = AcademicYear::create([
                'name' => $nama,
                ...$this->tebakTanggal($nama),
                'is_active' => true,
                'spmb_open' => false,
                'kuota_total' => $aktifSaatIni?->kuota_total ?? 108,
            ]);

            if ($salinGelombang && $aktifSaatIni) {
                foreach ($aktifSaatIni->registrationWaves as $gelombang) {
                    $tahunBaru->registrationWaves()->create([
                        'name' => $gelombang->name,
                        'start_date' => $gelombang->start_date,
                        'end_date' => $gelombang->end_date,
                        'quota' => $gelombang->quota,
                        'is_active' => $gelombang->is_active,
                    ]);
                }
            }
        });

        $this->newLine();
        $this->info("Tahun ajaran {$nama} aktif. Nyalakan pendaftaran secara sadar dari panel setelah gelombang dan kuota diperiksa.");

        return self::SUCCESS;
    }

    /**
     * "2027/2028" → 1 Juli 2027 s.d. 30 Juni 2028. Duplikasi kecil dari
     * PulihkanCadanganSpmb::tahunBawaan() — sengaja tidak disatukan, dua tempat
     * pakainya punya kebutuhan sedikit berbeda (jaring pengaman pemulihan vs jalur
     * utama pembukaan tahun) dan menyatukannya cuma menambah abstraksi untuk
     * belasan baris kode.
     */
    private function tebakTanggal(string $nama): array
    {
        [$awal, $akhir] = array_pad(explode('/', $nama, 2), 2, null);
        $tahunAwal = is_numeric($awal) ? (int) $awal : (int) now()->format('Y');
        $tahunAkhir = is_numeric($akhir) ? (int) $akhir : $tahunAwal + 1;

        return [
            'start_date' => "{$tahunAwal}-07-01",
            'end_date' => "{$tahunAkhir}-06-30",
        ];
    }
}
