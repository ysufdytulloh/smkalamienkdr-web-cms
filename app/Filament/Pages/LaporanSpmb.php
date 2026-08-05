<?php

namespace App\Filament\Pages;

use App\Exports\RegistrantsDapodikExport;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Filament\Widgets\SpmbStatsOverview;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Maatwebsite\Excel\Facades\Excel;

class LaporanSpmb extends Page
{
    protected static ?string $navigationIcon   = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup  = 'Manajemen SPMB';
    protected static ?string $navigationLabel  = 'Laporan & Export';
    protected static ?string $title            = 'Laporan & Export Data SPMB';
    protected static ?int    $navigationSort   = 3;

    protected static string $view = 'filament.pages.laporan-spmb';

    public ?int $selectedYearId = null;

    public function mount(): void
    {
        $active = AcademicYear::where('is_active', true)->first();
        $this->selectedYearId = $active?->id;
    }

    // ─── Widget di-render langsung di blade via @livewire ─────────────
    // Hapus getHeaderWidgets() agar tidak masuk grid constraint Filament.
    // Widget dipanggil manual di laporan-spmb.blade.php sehingga full width.

    public function updatedSelectedYearId(): void
    {
        // 🌟 PERBAIKAN: Jika $this->selectedYearId kosong / "" (pilihan Semua Tahun),
        // paksa ubah menjadi null agar tipe data ?int di properti Widget tidak merusak render Livewire.
        $this->dispatch('updateWidgetData', selectedYearId: $this->selectedYearId ?: null);
    }

    public function getAcademicYears(): \Illuminate\Support\Collection
    {
        return AcademicYear::orderByDesc('name')->get();
    }

    public function getStats(): array
    {
        $query = Registrant::query();

        if ($this->selectedYearId) {
            $query->where('academic_year_id', $this->selectedYearId);
        }

        $total    = (clone $query)->count();
        $pending  = (clone $query)->where('status', 'pending')->count();
        $verified = (clone $query)->where('status', 'verified')->count();
        $accepted = (clone $query)->where('status', 'accepted')->count();
        $rejected = (clone $query)->where('status', 'rejected')->count();

        $perProgram = Program::withCount(['registrants' => function ($q) {
            if ($this->selectedYearId) {
                $q->where('academic_year_id', $this->selectedYearId);
            }
        }])->orderBy('order')->get();

        $perGender = [
            'L' => (clone $query)->where('jenis_kelamin', 'L')->count(),
            'P' => (clone $query)->where('jenis_kelamin', 'P')->count(),
        ];

        return compact('total', 'pending', 'verified', 'accepted', 'rejected', 'perProgram', 'perGender');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Export Excel (Dapodik)')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('primary')
                ->action(function () {
                    $yearId = $this->selectedYearId;
                    $year   = $yearId
                        ? AcademicYear::find($yearId)?->name
                        : 'semua';

                    return Excel::download(
                        new RegistrantsDapodikExport($yearId),
                        'dapodik-spmb-' . str_replace('/', '-', $year) . '-' . date('Ymd') . '.xlsx'
                    );
                }),
        ];
    }
}
