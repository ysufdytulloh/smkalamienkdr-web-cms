<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menghapus pendaftar dulu hanya menyembunyikan, tidak memusnahkan — sekaligus
        // menonaktifkan efek cascadeOnDelete pada registrant_documents yang selama ini
        // ikut memusnahkan berkas begitu induknya dihapus.
        Schema::table('registrants', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('registrant_documents', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('registrants', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('registrant_documents', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
