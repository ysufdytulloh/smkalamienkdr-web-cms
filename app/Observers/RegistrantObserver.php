<?php

namespace App\Observers;

use App\Models\Registrant;

/**
 * Mencatat setiap perubahan status pendaftar — bukan setiap perubahan kolom apa pun.
 * Sengaja sempit: sengketa yang benar-benar mungkin terjadi hanya satu jenis, orang tua
 * menanyakan kenapa anaknya ditolak dan kapan keputusan itu dibuat. Lihat spesifikasi §2.2.
 *
 * Dipasang lewat Registrant::observe() di AppServiceProvider::boot(), terpisah dari
 * penjagaan kunci tahun di Registrant::booted() (Tahap 1) — dua tanggung jawab yang
 * berbeda, sengaja tidak digabung supaya masing-masing tetap mudah dibaca sendiri.
 */
class RegistrantObserver
{
    public function updated(Registrant $registrant): void
    {
        if (! $registrant->wasChanged('status')) {
            return;
        }

        $registrant->statusLogs()->create([
            'user_id' => auth('web')->id(),
            'dari' => $registrant->getOriginal('status'),
            'ke' => $registrant->status,
            'created_at' => now(),
        ]);
    }
}
