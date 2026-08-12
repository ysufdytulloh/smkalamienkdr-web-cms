<?php

namespace App\Filament\Pages;

use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\RegistrationWave;
use App\Models\SiteSetting;
use App\Services\CetakSpmb;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Empat cetakan panitia SPMB (§2.1) — kecuali formulir per siswa, yang jadi aksi baris
 * di RegistrantResource sendiri (lihat Batch 7) karena konteksnya per-pendaftar, bukan
 * per-tahun seperti tiga cetakan di halaman ini.
 *
 * Tidak ada CRUD gelombang di panel (lihat catatan cakupan di rencana Tahap 2 Batch 0)
 * — pemilih gelombang di sini hanya membaca gelombang yang sudah ada.
 */
class CetakDokumen extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-printer';

    protected static ?string $navigationGroup = 'Manajemen SPMB';

    protected static ?string $navigationLabel = 'Cetak Dokumen';

    protected static ?string $title = 'Cetak Dokumen SPMB';

    protected static ?int $navigationSort = 5;

    protected static string $view = 'filament.pages.cetak-dokumen';

    public ?int $selectedYearId = null;

    public function mount(): void
    {
        $active = AcademicYear::where('is_active', true)->first();
        $this->selectedYearId = $active?->id ?? AcademicYear::orderByDesc('name')->value('id');
    }

    public function getAcademicYears(): Collection
    {
        return AcademicYear::orderByDesc('name')->get();
    }

    private function tahunTerpilih(): AcademicYear
    {
        return AcademicYear::findOrFail($this->selectedYearId);
    }

    /**
     * dompdf mengembalikan Illuminate\Http\Response biasa dari ->download(), tapi
     * Livewire/Filament hanya menangkap unduhan file lewat StreamedResponse atau
     * BinaryFileResponse (lihat Livewire\Features\SupportFileDownloads) — response
     * biasa dari dalam aksi Filament dicoba di-json_encode sebagai bagian payload
     * AJAX biasa dan gagal ("Malformed UTF-8"). Dibungkus di sini supaya semua aksi
     * unduh PDF di halaman ini konsisten.
     */
    private function unduhPdf(\Barryvdh\DomPDF\PDF $pdf, string $namaBerkas): StreamedResponse
    {
        return response()->streamDownload(
            fn () => print ($pdf->output()),
            $namaBerkas,
            ['Content-Type' => 'application/pdf'],
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('daftarHadir')
                ->label('Cetak daftar hadir seleksi')
                ->icon('heroicon-o-clipboard-document-list')
                ->color('gray')
                ->disabled(fn () => ! $this->selectedYearId)
                ->form([
                    Select::make('registration_wave_id')
                        ->label('Gelombang')
                        ->options(fn () => RegistrationWave::where('academic_year_id', $this->selectedYearId)
                            ->pluck('name', 'id'))
                        ->required()
                        ->placeholder('Pilih gelombang'),
                ])
                ->action(function (array $data) {
                    $gelombang = RegistrationWave::findOrFail($data['registration_wave_id']);
                    $pendaftar = (new CetakSpmb)->daftarHadir($gelombang);

                    $pdf = Pdf::loadView('spmb.cetak.daftar-hadir', [
                        'gelombang' => $gelombang,
                        'tahun' => $gelombang->academicYear,
                        'pendaftar' => $pendaftar,
                        'namaSekolah' => SiteSetting::get('nama_sekolah', 'SMK Al-Amien Kediri'),
                        'alamatSekolah' => SiteSetting::get('address'),
                    ])->setPaper('a4', 'portrait');

                    return $this->unduhPdf($pdf, 'daftar-hadir-'.Str::slug($gelombang->name).'.pdf');
                }),

            Action::make('pengumumanKelulusan')
                ->label('Cetak pengumuman kelulusan')
                ->icon('heroicon-o-megaphone')
                ->color('primary')
                ->disabled(fn () => ! $this->selectedYearId)
                ->form([
                    TextInput::make('nomor_surat')
                        ->label('Nomor surat')
                        ->required()
                        ->placeholder('114/SMK-AAM/PENG/I/2026'),
                ])
                ->action(function (array $data) {
                    $tahun = $this->tahunTerpilih();
                    $perJurusan = (new CetakSpmb)->pengumumanKelulusan($tahun);

                    $pdf = Pdf::loadView('spmb.cetak.pengumuman-kelulusan', [
                        'tahun' => $tahun,
                        'perJurusan' => $perJurusan,
                        'nomorSurat' => $data['nomor_surat'],
                        'namaSekolah' => SiteSetting::get('nama_sekolah', 'SMK Al-Amien Kediri'),
                        'alamatSekolah' => SiteSetting::get('address'),
                    ])->setPaper('a4', 'portrait');

                    return $this->unduhPdf($pdf, 'pengumuman-kelulusan-'.Str::slug($tahun->name).'.pdf');
                }),

            Action::make('kartuMassal')
                ->label('Cetak kartu peserta massal')
                ->icon('heroicon-o-identification')
                ->color('gray')
                ->disabled(fn () => ! $this->selectedYearId)
                ->form([
                    Select::make('program_id')
                        ->label('Jurusan')
                        ->options(fn () => Program::orderBy('order')->pluck('name', 'id')
                            ->prepend('Belum memilih jurusan', 'kosong'))
                        ->required()
                        ->placeholder('Pilih jurusan'),
                ])
                ->action(function (array $data) {
                    $tahun = $this->tahunTerpilih();
                    $programId = $data['program_id'] === 'kosong' ? null : (int) $data['program_id'];
                    $pendaftar = (new CetakSpmb)->kartuMassal($tahun, $programId);
                    $namaJurusan = $programId
                        ? Program::find($programId)?->name
                        : CetakSpmb::TANPA_JURUSAN;

                    $pdf = Pdf::loadView('spmb.cetak.kartu-massal', [
                        'tahun' => $tahun,
                        'pendaftar' => $pendaftar,
                    ])->setPaper('a4', 'portrait');

                    return $this->unduhPdf($pdf, 'kartu-'.Str::slug($namaJurusan).'.pdf');
                }),
        ];
    }
}
