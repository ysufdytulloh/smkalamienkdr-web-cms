<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrants', function (Blueprint $table) {
            // Digabung dengan tahun ajaran, bukan unik global: anak yang gagal tahun
            // ini tetap boleh mendaftar lagi tahun depan. MySQL dan SQLite membolehkan
            // banyak baris NULL dalam indeks unik, jadi pendaftar yang belum punya
            // NISN tidak saling menabrak.
            $table->unique(['academic_year_id', 'nik']);
            $table->unique(['academic_year_id', 'nisn']);
        });
    }

    public function down(): void
    {
        Schema::table('registrants', function (Blueprint $table) {
            $table->dropUnique(['academic_year_id', 'nik']);
            $table->dropUnique(['academic_year_id', 'nisn']);
        });
    }
};
