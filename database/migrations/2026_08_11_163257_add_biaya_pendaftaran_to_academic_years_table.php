<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('academic_years', function (Blueprint $table) {
            // Sebelumnya sistem sama sekali tidak punya fitur biaya pendaftaran —
            // nonaktif secara default (wajib_bayar=false) supaya tahun ajaran yang
            // sudah ada sekarang tidak tiba-tiba minta bukti bayar. Sekolah yang
            // memungut biaya tinggal menyalakannya per tahun ajaran.
            $table->boolean('wajib_bayar')->default(false)->after('kuota_total');
            $table->unsignedInteger('biaya_pendaftaran')->nullable()->after('wajib_bayar');
            $table->text('info_rekening')->nullable()->after('biaya_pendaftaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('academic_years', function (Blueprint $table) {
            $table->dropColumn(['wajib_bayar', 'biaya_pendaftaran', 'info_rekening']);
        });
    }
};
