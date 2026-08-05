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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 10);
            $table->string('slug')->unique();
            $table->unsignedInteger('quota')->default(36);
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('cover_image')->nullable();
            $table->longText('description')->nullable();
            $table->text('short_desc')->nullable();
            $table->text('prospek_kerja')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
