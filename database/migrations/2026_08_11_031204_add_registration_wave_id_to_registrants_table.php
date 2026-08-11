<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrants', function (Blueprint $table) {
            // Direkam saat pendaftaran masuk, berdasarkan gelombang yang rentang
            // tanggalnya sedang berjalan — bukan dihitung ulang dari tanggal setiap
            // kali ditampilkan. Kalau panitia memperpanjang tanggal gelombang nanti,
            // pengelompokan pendaftar lama tidak ikut bergeser.
            $table->foreignId('registration_wave_id')
                ->nullable()
                ->after('program_id')
                ->constrained('registration_waves')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('registrants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('registration_wave_id');
        });
    }
};
