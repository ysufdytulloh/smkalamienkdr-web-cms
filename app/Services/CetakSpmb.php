<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Registrant;
use App\Models\RegistrationWave;
use Illuminate\Support\Collection;

/**
 * Data murni untuk empat cetakan Tahap 2 (§2.1). Sengaja dipisah dari perender PDF-nya
 * (App\Filament\Pages\CetakDokumen) supaya pengelompokan dan penyaringannya bisa diuji
 * langsung tanpa merender PDF sungguhan di setiap test.
 */
class CetakSpmb
{
    /** Label kelompok untuk pendaftar yang belum memilih jurusan. */
    public const TANPA_JURUSAN = 'Belum memilih jurusan';

    public function daftarHadir(RegistrationWave $gelombang): Collection
    {
        return Registrant::with('program')
            ->where('registration_wave_id', $gelombang->id)
            ->orderBy('nama_lengkap')
            ->get();
    }

    /**
     * @return Collection<string, Collection<int, Registrant>>
     */
    public function pengumumanKelulusan(AcademicYear $tahun): Collection
    {
        return Registrant::with('program')
            ->where('academic_year_id', $tahun->id)
            ->where('status', 'accepted')
            ->orderBy('nama_lengkap')
            ->get()
            ->groupBy(fn (Registrant $r) => $r->program?->name ?? self::TANPA_JURUSAN);
    }

    public function kartuMassal(AcademicYear $tahun, ?int $programId): Collection
    {
        return Registrant::with('program')
            ->where('academic_year_id', $tahun->id)
            ->when(
                $programId !== null,
                fn ($q) => $q->where('program_id', $programId),
                fn ($q) => $q->whereNull('program_id'),
            )
            ->orderBy('nama_lengkap')
            ->get();
    }
}
