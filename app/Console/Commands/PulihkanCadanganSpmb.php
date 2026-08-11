<?php

namespace App\Console\Commands;

use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

/**
 * Memulihkan cadangan yang dibuat App\Services\CadanganSpmb. Cadangan yang tidak
 * bisa dipulihkan bukan cadangan — perintah ini yang membuktikan janji itu.
 * Lihat spesifikasi §1.7.
 */
class PulihkanCadanganSpmb extends Command
{
    protected $signature = 'spmb:pulihkan-cadangan {zip : Path berkas cadangan .zip} {--timpa : Timpa pendaftar yang kodenya sudah ada}';

    protected $description = 'Memulihkan data (dan berkas, bila ada) dari cadangan SPMB';

    public function handle(): int
    {
        $path = $this->argument('zip');

        if (! is_file($path)) {
            $this->error("Berkas tidak ditemukan: {$path}");

            return self::FAILURE;
        }

        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            $this->error('Berkas bukan zip yang sah atau rusak.');

            return self::FAILURE;
        }

        $json = $zip->getFromName('pendaftar.json');
        if ($json === false) {
            $this->error('Cadangan ini tidak memuat pendaftar.json — sepertinya bukan cadangan SPMB.');

            return self::FAILURE;
        }

        $data = json_decode($json, true);
        if (! is_array($data) || ! isset($data['pendaftar'])) {
            $this->error('pendaftar.json rusak atau tidak bisa dibaca.');

            return self::FAILURE;
        }

        $timpa = (bool) $this->option('timpa');
        $kodeYangAda = Registrant::withTrashed()
            ->whereIn('registration_code', collect($data['pendaftar'])->pluck('registration_code'))
            ->pluck('registration_code')
            ->all();

        $masuk = $dilewati = $ditimpa = 0;
        foreach ($data['pendaftar'] as $item) {
            $sudahAda = in_array($item['registration_code'], $kodeYangAda, true);
            if (! $sudahAda) {
                $masuk++;
            } elseif ($timpa) {
                $ditimpa++;
            } else {
                $dilewati++;
            }
        }

        $this->info("Tahun ajaran   : {$data['tahun_ajaran']}");
        $this->info('Total di cadangan: '.count($data['pendaftar']));
        $this->line("  Akan dimasukkan : {$masuk}");
        $this->line("  Akan dilewati   : {$dilewati}".($timpa ? '' : ' (kode sudah ada, tanpa --timpa)'));
        $this->line("  Akan ditimpa    : {$ditimpa}");

        if (! $this->confirm('Lanjutkan memulihkan cadangan ini?')) {
            $this->comment('Dibatalkan. Tidak ada data yang diubah.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($data, $timpa, $zip): void {
            $tahun = AcademicYear::firstOrCreate(
                ['name' => $data['tahun_ajaran']],
                $this->tahunBawaan($data['tahun_ajaran']),
            );

            foreach ($data['pendaftar'] as $item) {
                $existing = Registrant::withTrashed()
                    ->where('registration_code', $item['registration_code'])
                    ->first();

                if ($existing && ! $timpa) {
                    continue;
                }

                $programId = isset($item['jurusan_kode'])
                    ? Program::where('code', $item['jurusan_kode'])->value('id')
                    : null;

                $atribut = collect($item)
                    ->except(['jurusan_kode', 'documents'])
                    ->all();
                $atribut['academic_year_id'] = $tahun->id;
                $atribut['program_id'] = $programId;

                if ($existing) {
                    if ($existing->trashed()) {
                        $existing->restore();
                    }
                    $existing->update($atribut);
                    $registrant = $existing;
                } else {
                    $registrant = Registrant::create($atribut);
                }

                foreach ($item['documents'] ?? [] as $dok) {
                    $registrant->documents()->firstOrCreate(
                        ['type' => $dok['type'], 'file_path' => $dok['file_path']],
                        ['original_name' => $dok['original_name'] ?? null],
                    );

                    $this->pulihkanBerkas($zip, $registrant->registration_code, $dok['file_path']);
                }
            }
        });

        $zip->close();

        $this->newLine();
        $this->info('Pemulihan selesai.');

        return self::SUCCESS;
    }

    /**
     * Isi bawaan tahun ajaran kalau cadangan dipulihkan ke basis data yang belum
     * mengenal tahun tersebut sama sekali. Sengaja tidak menyalakan is_active atau
     * spmb_open — pemulihan tidak boleh diam-diam membuka pendaftaran.
     */
    private function tahunBawaan(string $nama): array
    {
        [$awal, $akhir] = array_pad(explode('/', $nama, 2), 2, null);
        $tahunAwal = is_numeric($awal) ? (int) $awal : (int) now()->format('Y');
        $tahunAkhir = is_numeric($akhir) ? (int) $akhir : $tahunAwal + 1;

        return [
            'start_date' => "{$tahunAwal}-07-01",
            'end_date' => "{$tahunAkhir}-06-30",
            'is_active' => false,
            'spmb_open' => false,
            'kuota_total' => 108,
        ];
    }

    private function pulihkanBerkas(ZipArchive $zip, string $kode, string $filePath): void
    {
        $namaDiZip = 'berkas/'.$kode.'/'.basename($filePath);
        $isi = $zip->getFromName($namaDiZip);

        // Cadangan ringkas tidak menyertakan berkas — ini bukan galat, hanya
        // berarti dokumennya perlu disusulkan manual.
        if ($isi === false) {
            return;
        }

        Storage::disk('spmb')->put($filePath, $isi);
    }
}
