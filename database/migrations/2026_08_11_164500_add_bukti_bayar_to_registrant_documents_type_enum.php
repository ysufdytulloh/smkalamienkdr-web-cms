<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * doctrine/dbal ->change() tidak bisa ubah daftar nilai enum di SQLite (CHECK
     * constraint-nya ikut ke-drop tanpa terganti). Jadi tabel ini dibuat ulang
     * manual: salin isi ke tabel sementara, drop yang lama, buat lagi dengan
     * enum yang sudah menyertakan 'bukti_bayar', lalu kembalikan isinya.
     */
    public function up(): void
    {
        Schema::rename('registrant_documents', 'registrant_documents_old');

        Schema::create('registrant_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registrant_id')->constrained('registrants')->cascadeOnDelete();
            $table->enum('type', ['akta', 'kk', 'ktp_ortu', 'foto', 'skl', 'dtks', 'bukti_bayar']);
            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        DB::statement('INSERT INTO registrant_documents (id, registrant_id, type, file_path, original_name, created_at, updated_at, deleted_at)
            SELECT id, registrant_id, type, file_path, original_name, created_at, updated_at, deleted_at FROM registrant_documents_old');

        Schema::dropIfExists('registrant_documents_old');
    }

    public function down(): void
    {
        Schema::rename('registrant_documents', 'registrant_documents_new');

        Schema::create('registrant_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registrant_id')->constrained('registrants')->cascadeOnDelete();
            $table->enum('type', ['akta', 'kk', 'ktp_ortu', 'foto', 'skl', 'dtks']);
            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        DB::statement("INSERT INTO registrant_documents (id, registrant_id, type, file_path, original_name, created_at, updated_at, deleted_at)
            SELECT id, registrant_id, type, file_path, original_name, created_at, updated_at, deleted_at FROM registrant_documents_new WHERE type != 'bukti_bayar'");

        Schema::dropIfExists('registrant_documents_new');
    }
};
