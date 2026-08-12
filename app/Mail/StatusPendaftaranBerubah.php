<?php

namespace App\Mail;

use App\Models\Registrant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Satu Mailable buat tiga status (verified/accepted/rejected), bukan tiga class
 * terpisah — isinya cuma beda blok teks per status, subjek dan strukturnya sama,
 * jadi cukup satu view dengan percabangan @if(status). Lihat
 * App\Observers\RegistrantObserver untuk titik picu pengiriman.
 *
 * Sengaja TIDAK implements ShouldQueue: QUEUE_CONNECTION di proyek ini "sync"
 * (tidak ada worker queue berjalan terus-menerus, apalagi di hosting bersama
 * yang direncanakan), jadi dikirim langsung saat status disimpan. Kalau nanti
 * pindah ke queue database/redis dengan worker aktif, baru relevan ditambah.
 */
class StatusPendaftaranBerubah extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Registrant $registrant) {}

    public function envelope(): Envelope
    {
        $subjek = match ($this->registrant->status) {
            'verified' => 'Berkas Pendaftaran Anda Sudah Terverifikasi',
            'accepted' => 'Selamat, Anda Dinyatakan Diterima',
            'rejected' => 'Informasi Hasil Seleksi Pendaftaran',
            default => 'Update Status Pendaftaran SPMB',
        };

        return new Envelope(
            subject: $subjek.' ('.$this->registrant->registration_code.')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.status-pendaftaran',
        );
    }
}
