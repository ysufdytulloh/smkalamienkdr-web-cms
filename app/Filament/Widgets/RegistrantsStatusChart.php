<?php

namespace App\Filament\Widgets;

use App\Models\AcademicYear;
use App\Models\Registrant;
use Filament\Widgets\ChartWidget;

/**
 * Dasbor sebelum ini cuma berisi lima kartu angka lalu kosong sampai bawah —
 * grafik ini mengisi ruang itu dengan sebaran status pendaftar tahun aktif,
 * jadi panitia langsung lihat progres verifikasi tanpa buka Data Pendaftar.
 */
class RegistrantsStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Sebaran Status Pendaftar';

    protected static ?string $maxHeight = '260px';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $tahunAktif = AcademicYear::where('is_active', true)->first();

        $query = Registrant::query();
        if ($tahunAktif) {
            $query->where('academic_year_id', $tahunAktif->id);
        }

        $counts = $query->selectRaw("
            COUNT(CASE WHEN status = 'pending'  THEN 1 END) as pending,
            COUNT(CASE WHEN status = 'verified' THEN 1 END) as verified,
            COUNT(CASE WHEN status = 'accepted' THEN 1 END) as accepted,
            COUNT(CASE WHEN status = 'rejected' THEN 1 END) as rejected
        ")->first();

        return [
            'datasets' => [
                [
                    'data' => [
                        $counts->pending ?? 0,
                        $counts->verified ?? 0,
                        $counts->accepted ?? 0,
                        $counts->rejected ?? 0,
                    ],
                    'backgroundColor' => ['#f59e0b', '#0ea5e9', '#22c55e', '#ef4444'],
                ],
            ],
            'labels' => ['Menunggu Verifikasi', 'Terverifikasi', 'Diterima', 'Ditolak'],
        ];
    }
}
