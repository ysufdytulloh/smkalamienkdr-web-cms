<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/**
 * Satu-satunya jalan membuat atau memulihkan akun panel admin. Tidak ada halaman
 * registrasi di web — dan memang tidak boleh ada — jadi perintah ini juga jadi
 * jalan pemulihan kalau panitia lupa sandi. Lihat spesifikasi §1.5.
 *
 * Dirancang untuk dijalankan lewat Terminal cPanel, atau lewat Cron Job sekali jalan
 * kalau Terminal tidak tersedia (jalankan sekali lalu hapus cronnya).
 */
class CreateOrResetAdmin extends Command
{
    protected $signature = 'spmb:admin {email} {--nama=} {--sandi=}';

    protected $description = 'Membuat akun panel admin baru, atau mengganti sandi akun yang sudah ada';

    public function handle(): int
    {
        $email = $this->argument('email');

        $validasiEmail = Validator::make(['email' => $email], ['email' => 'required|email']);
        if ($validasiEmail->fails()) {
            $this->error($validasiEmail->errors()->first('email'));

            return self::FAILURE;
        }

        $sandi = $this->option('sandi');
        $sandiDibangkitkan = false;

        if ($sandi) {
            $validasiSandi = Validator::make(['sandi' => $sandi], ['sandi' => ['required', Password::min(8)]]);
            if ($validasiSandi->fails()) {
                $this->error($validasiSandi->errors()->first('sandi'));

                return self::FAILURE;
            }
        } else {
            // Tanpa --sandi, bangkitkan sandi acak dan cetak sekali — ini juga
            // dipakai sebagai jalan pemulihan kalau panitia lupa sandi lama.
            $sandi = Str::password(12);
            $sandiDibangkitkan = true;
        }

        $user = User::where('email', $email)->first();
        $baru = $user === null;

        if ($baru) {
            $user = new User([
                'email' => $email,
                'name' => $this->option('nama') ?: 'Panitia SPMB',
            ]);
        } elseif ($this->option('nama')) {
            $user->name = $this->option('nama');
        }

        $user->password = Hash::make($sandi);
        $user->is_admin = true;

        if ($baru) {
            $user->email_verified_at = now();
        }

        $user->save();

        $this->info($baru
            ? "Akun admin baru dibuat: {$user->email}"
            : "Sandi akun {$user->email} sudah diganti dan is_admin dipastikan menyala.");

        if ($sandiDibangkitkan) {
            $this->newLine();
            $this->warn('Sandi berikut hanya ditampilkan sekali — catat sekarang:');
            $this->line("  {$sandi}");
        }

        return self::SUCCESS;
    }
}
