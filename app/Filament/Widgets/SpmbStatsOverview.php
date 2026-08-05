<?php

namespace App\Filament\Widgets;

use App\Models\Registrant;
use Filament\Widgets\Widget;

class SpmbStatsOverview extends Widget
{
    // 🌟 KUNCI UTAMA: Jadikan property ini public agar bisa menerima data reactive dari page utama
    public ?int $selectedYearId = null;

    protected static string $view = 'filament.widgets.spmb-stats-overview';

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    public function getStatsData(): array
    {
        $query = Registrant::query();

        // Query akan otomatis jalan untuk ID TA mana pun yang dipilih (aktif/tidak aktif/semua)
        if ($this->selectedYearId) {
            $query->where('academic_year_id', $this->selectedYearId);
        }

        $row = $query->selectRaw("
            COUNT(*) as total,
            COUNT(CASE WHEN status = 'pending'  THEN 1 END) as pending,
            COUNT(CASE WHEN status = 'verified' THEN 1 END) as verified,
            COUNT(CASE WHEN status = 'accepted' THEN 1 END) as accepted,
            COUNT(CASE WHEN status = 'rejected' THEN 1 END) as rejected
        ")->first();

        return [
            ['label' => 'Total Pendaftar',     'value' => $row->total    ?? 0, 'description' => 'Semua calon siswa terpantau', 'icon' => 'heroicon-o-users',       'color' => 'primary'],
            ['label' => 'Menunggu Verifikasi', 'value' => $row->pending  ?? 0, 'description' => 'Perlu pengecekan berkas',     'icon' => 'heroicon-o-clock',        'color' => 'warning'],
            ['label' => 'Terverifikasi',       'value' => $row->verified ?? 0, 'description' => 'Berkas dinyatakan aman',      'icon' => 'heroicon-o-check-badge',  'color' => 'info'],
            ['label' => 'Diterima',            'value' => $row->accepted ?? 0, 'description' => 'Resmi menjadi siswa baru',    'icon' => 'heroicon-o-academic-cap', 'color' => 'success'],
            ['label' => 'Ditolak',             'value' => $row->rejected ?? 0, 'description' => 'Berkas tidak valid',          'icon' => 'heroicon-o-x-circle',     'color' => 'danger'],
        ];
    }
}
