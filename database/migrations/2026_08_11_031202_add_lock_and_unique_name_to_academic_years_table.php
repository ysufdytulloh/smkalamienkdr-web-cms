<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_years', function (Blueprint $table) {
            // Terisi berarti tahun ajaran ini terkunci — seluruh pendaftarnya jadi
            // hanya-baca. Timestamp, bukan boolean, supaya sekalian tercatat kapan
            // angkatan ditutup.
            $table->timestamp('locked_at')->nullable()->after('spmb_open');

            // "2026/2027" dulu bisa dibuat dua kali dan pendaftar tersebar ke dua
            // tahun yang kelihatan sama di layar.
            $table->unique('name');
        });
    }

    public function down(): void
    {
        Schema::table('academic_years', function (Blueprint $table) {
            $table->dropUnique(['name']);
            $table->dropColumn('locked_at');
        });
    }
};
