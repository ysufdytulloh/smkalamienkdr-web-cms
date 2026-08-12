<?php

namespace App\Observers;

use App\Mail\StatusPendaftaranBerubah;
use App\Models\Registrant;
use Illuminate\Support\Facades\Mail;

/**
 * Mencatat setiap perubahan status pendaftar, bukan setiap perubahan kolom apa pun.
 * Sengaja sempit: sengketa yang benar-benar mungkin terjadi hanya satu jenis, orang tua
 * menanyakan kenapa anaknya ditolak dan kapan keputusan itu dibuat. Lihat spesifikasi §2.2.
 *
 * Dipasang lewat Registrant::observe() di AppServiceProvider::boot(), terpisah dari
 * penjagaan kunci tahun di Registrant::booted() (Tahap 1), dua tanggung jawab yang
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

        $this->kirimEmailStatus($registrant);
    }

    /**
     * Cuma verified/accepted/rejected yang punya isi email di
     * resources/views/mail/status-pendaftaran.blade.php — status pending tidak
     * pernah jadi tujuan transisi (cuma nilai awal saat dibuat), jadi sengaja
     * tidak dicek di sini juga, biar konsisten sama percabangan di view.
     * Tanpa email tersimpan (kolom nullable), lewati saja tanpa error, jangan
     * sampai gagal kirim menggagalkan penyimpanan status yang sudah berhasil.
     */
    private function kirimEmailStatus(Registrant $registrant): void
    {
        if (! $registrant->email) {
            return;
        }

        if (! in_array($registrant->status, ['verified', 'accepted', 'rejected'], true)) {
            return;
        }

        Mail::to($registrant->email)->send(new StatusPendaftaranBerubah($registrant));

        $registrant->timestamps = false;
        $registrant->forceFill(['email_sent_at' => now()])->saveQuietly();
    }
}
