<?php

namespace App\Exceptions;

use App\Models\AcademicYear;
use Exception;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Dilempar saat ada percobaan mengubah, menghapus, atau menambah dokumen pada
 * pendaftar dari tahun ajaran yang sudah dikunci. Penjagaan dipasang di lapisan
 * model (Registrant, RegistrantDocument), bukan di tampilan Filament, supaya aksi
 * massal, tinker, atau fitur yang ditambahkan kemudian tidak bisa menembusnya.
 *
 * Lihat docs/superpowers/specs/2026-08-11-kesiapan-spmb-multi-tahun-design.md §1.3.
 */
class TahunAjaranTerkunciException extends Exception
{
    public function __construct(AcademicYear $tahun)
    {
        parent::__construct(
            "Tahun ajaran {$tahun->name} sudah dikunci. Buka kuncinya dulu di halaman Tahun Ajaran untuk mengubah data ini."
        );
    }

    public function render(Request $request): Response
    {
        // Di panel admin, exception ini biasanya tidak sempat muncul karena tombol
        // Ubah/Hapus sudah disembunyikan untuk tahun terkunci (lihat RegistrantResource).
        // render() ini jaring pengaman kalau tetap tertembus — lewat tinker, seeder,
        // atau URL Edit yang diketik langsung.
        if ($request->is('admin/*')) {
            Notification::make()
                ->danger()
                ->title('Tahun ajaran terkunci')
                ->body($this->getMessage())
                ->send();

            return redirect()->back();
        }

        return redirect()
            ->route('spmb.index')
            ->with('error', $this->getMessage());
    }
}
