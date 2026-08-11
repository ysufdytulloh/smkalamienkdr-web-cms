<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

/**
 * Filament menerjemahkan judul bawaan "Dashboard" jadi "Dasbor" karena locale
 * aplikasi di-set ke 'id' (lihat config/app.php). Terjemahan itu dipakai lagi
 * di tempat lain (form, tombol, dst) dan sengaja dibiarkan — tapi khusus label
 * ini pemilik sistem minta tetap "Dashboard", jadi di-override di sini saja.
 */
class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dashboard';

    protected static ?string $navigationLabel = 'Dashboard';

    /**
     * Grid dasbor Filament bawaan 2 kolom. Widget kartu statistik, grafik, dan
     * tabel di sini semua sudah columnSpan 'full' jadi seharusnya sudah selebar
     * grid — tapi selebar grid 2 kolom beda dengan selebar 1 kolom pada layar
     * yang tidak terlalu lebar. Dipaksa 1 kolom di level grid supaya tidak
     * gantung ke asumsi 'full' menutup semua kasus.
     */
    public function getColumns(): int|string|array
    {
        return 1;
    }
}
