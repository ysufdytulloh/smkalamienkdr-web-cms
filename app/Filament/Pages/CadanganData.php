<?php

namespace App\Filament\Pages;

use App\Models\AcademicYear;
use App\Services\CadanganSpmb;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

/**
 * Tombol cadangan manual per tahun ajaran — syarat wajib sebelum sistem SPMB dipakai
 * (lihat spesifikasi §1.7). Bukan cadangan seluruh situs, khusus data SPMB.
 */
class CadanganData extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-archive-box-arrow-down';

    protected static ?string $navigationGroup = 'Manajemen SPMB';

    protected static ?string $navigationLabel = 'Cadangan Data';

    protected static ?string $title = 'Cadangan Data SPMB';

    protected static ?int $navigationSort = 4;

    protected static string $view = 'filament.pages.cadangan-data';

    public ?int $selectedYearId = null;

    public function mount(): void
    {
        (new CadanganSpmb)->bersihkanBerkasLama();

        $active = AcademicYear::where('is_active', true)->first();
        $this->selectedYearId = $active?->id ?? AcademicYear::orderByDesc('name')->value('id');
    }

    public function getAcademicYears(): Collection
    {
        return AcademicYear::orderByDesc('name')->get();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('ringkas')
                ->label('Unduh cadangan ringkas')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->disabled(fn () => ! $this->selectedYearId)
                ->action(fn () => $this->unduh(lengkap: false)),

            Action::make('lengkap')
                ->label('Unduh cadangan lengkap')
                ->icon('heroicon-o-archive-box-arrow-down')
                ->color('primary')
                ->disabled(fn () => ! $this->selectedYearId)
                ->requiresConfirmation()
                ->modalDescription('Cadangan lengkap menyertakan seluruh berkas unggahan tahun ini dan bisa berukuran ratusan megabita. Sesuaikan dengan gelombang pendaftaran, tidak perlu dijalankan tiap hari.')
                ->action(fn () => $this->unduh(lengkap: true)),
        ];
    }

    private function unduh(bool $lengkap)
    {
        $tahun = AcademicYear::findOrFail($this->selectedYearId);
        $layanan = new CadanganSpmb;

        $path = $lengkap ? $layanan->lengkap($tahun) : $layanan->ringkas($tahun);

        return response()->download($path)->deleteFileAfterSend(true);
    }
}
