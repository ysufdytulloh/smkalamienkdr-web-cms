<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrant_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registrant_id')->constrained()->cascadeOnDelete();
            // Nullable: tindakan otomatis sistem (mis. lewat perintah artisan) tidak
            // punya pengguna panel yang login.
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('dari')->nullable();
            $table->string('ke');
            $table->text('catatan')->nullable();
            // Sengaja hanya created_at, tanpa updated_at — baris log tidak pernah
            // diubah setelah tercatat.
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrant_status_logs');
    }
};
