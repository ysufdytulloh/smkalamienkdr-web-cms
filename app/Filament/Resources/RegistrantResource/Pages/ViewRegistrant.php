<?php

namespace App\Filament\Resources\RegistrantResource\Pages;

use App\Filament\Resources\BaseViewRecord;
use App\Filament\Resources\RegistrantResource;
use App\Models\Registrant;
use App\Models\SiteSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

/**
 * Sebelum ini aksi verifikasi (Tandai Terverifikasi/Diterima) cuma ada di menu
 * ⋮ pada baris tabel Data Pendaftar — panitia yang sedang melihat detail satu
 * pendaftar (halaman ini) tidak punya cara memverifikasi dari sini, harus
 * kembali ke daftar dulu. Tombol yang sama, plus Tolak Pendaftaran yang
 * sebelumnya tidak ada sama sekali, dipasang di header halaman ini juga.
 */
class ViewRegistrant extends BaseViewRecord
{
    protected static string $resource = RegistrantResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var Registrant $record */
        $record = $this->record;

        return RegistrantResource::isiBerkasKeForm($record, $data);
    }

    /**
     * Alur status tidak jelas kalau cuma dilihat dari tombol saja — keterangan
     * ini menjelaskan urutan tahapnya dan posisi pendaftar saat ini di alur itu.
     */
    public function getSubheading(): ?string
    {
        /** @var Registrant $record */
        $record = $this->record;
        $label = Registrant::statusOptions()[$record->status] ?? $record->status;

        return "Status saat ini: {$label}. Alur: Menunggu Verifikasi → Terverifikasi → Diterima. Bisa Ditolak dari tahap Menunggu Verifikasi maupun Terverifikasi.";
    }

    protected function getHeaderActions(): array
    {
        /** @var Registrant $record */
        $record = $this->record;
        $terkunci = $record->academicYear?->terkunci() ?? false;

        return [
            ...parent::getHeaderActions(),

            // Sebelumnya tidak ada jalan langsung ke form Ubah dari halaman lihat
            // ini — harus balik ke daftar dulu, buka menu ⋮, baru pilih Ubah.
            EditAction::make()
                ->visible(fn () => ! $terkunci),

            Action::make('verify')
                ->label('Tandai Terverifikasi')
                ->icon('heroicon-o-check-circle')
                ->color('info')
                ->visible(fn () => $record->status === 'pending' && ! $terkunci)
                ->requiresConfirmation()
                ->modalDescription('Menandai berkas pendaftar ini sudah dicek dan dinyatakan lengkap/valid. Tahap selanjutnya: Diterima atau Ditolak.')
                ->action(fn () => $record->update([
                    'status' => 'verified',
                    'verified_at' => now(),
                ])),

            Action::make('accept')
                ->label('Tandai Diterima')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->visible(fn () => $record->status === 'verified' && ! $terkunci)
                ->requiresConfirmation()
                // Bukan penghalang keras, cuma peringatan — sama seperti di tabel
                // Data Pendaftar, lihat RegistrantResource::table().
                ->modalDescription(function () use ($record) {
                    $diterima = $record->program?->acceptedCount($record->academic_year_id) ?? 0;
                    $kuota = $record->program?->quota;

                    if ($kuota && $diterima >= $kuota) {
                        return "Perhatian: jurusan {$record->program->name} sudah menerima {$diterima} dari kuota {$kuota} siswa tahun ini.";
                    }

                    return 'Menandai pendaftar ini resmi diterima sebagai siswa baru. Tahap ini biasanya tidak bisa dibatalkan lagi lewat tombol — hubungi developer kalau perlu ubah manual.';
                })
                ->action(fn () => $record->update([
                    'status' => 'accepted',
                    'accepted_at' => now(),
                ])),

            // Sama seperti aksi cetakSuratDiterima di RegistrantResource::table() —
            // dipasang di sini juga supaya bisa langsung dicetak begitu status
            // baru saja ditandai Diterima, tanpa balik ke daftar dulu.
            Action::make('cetakSuratDiterima')
                ->label('Cetak Surat Diterima')
                ->icon('heroicon-o-academic-cap')
                ->color('success')
                ->visible(fn () => $record->status === 'accepted')
                ->form([
                    TextInput::make('nomor_surat')
                        ->label('Nomor Surat')
                        ->required()
                        ->placeholder('114/SMK-AAM/SKD/I/2026'),
                ])
                ->action(function (array $data) use ($record) {
                    $pdf = Pdf::loadView('spmb.cetak.surat-diterima', [
                        'p' => $record,
                        'nomorSurat' => $data['nomor_surat'],
                        'namaSekolah' => SiteSetting::get('nama_sekolah', 'SMK Al-Amien Kediri'),
                        'alamatSekolah' => SiteSetting::get('address'),
                    ])->setPaper('a4', 'portrait');

                    return response()->streamDownload(
                        fn () => print ($pdf->output()),
                        'surat-diterima-'.$record->registration_code.'.pdf',
                        ['Content-Type' => 'application/pdf'],
                    );
                }),

            Action::make('reject')
                ->label('Tolak Pendaftaran')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn () => in_array($record->status, ['pending', 'verified'], true) && ! $terkunci)
                ->form([
                    Textarea::make('alasan_ditolak')
                        ->label('Alasan Ditolak')
                        ->required()
                        ->rows(3)
                        ->placeholder('Contoh: Berkas Kartu Keluarga tidak terbaca, silakan unggah ulang.'),
                ])
                ->requiresConfirmation()
                ->modalDescription('Menolak pendaftaran calon siswa ini. Alasan yang diisi akan tersimpan dan bisa dicetak/dilihat kembali oleh pendaftar.')
                ->action(fn (array $data) => $record->update([
                    'status' => 'rejected',
                    'rejected_at' => now(),
                    'alasan_ditolak' => $data['alasan_ditolak'],
                ])),
        ];
    }
}
