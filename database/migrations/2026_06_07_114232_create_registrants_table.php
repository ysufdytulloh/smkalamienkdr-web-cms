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
        Schema::create('registrants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('registration_code')->unique();

            // Data Diri Siswa
            $table->string('nama_lengkap');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('nik', 16)->nullable();
            $table->string('no_kk', 16)->nullable();
            $table->text('alamat')->nullable();
            $table->string('anak_ke', 2)->nullable();
            $table->string('no_akta')->nullable();
            $table->string('asal_sekolah');
            $table->string('tahun_lulus', 4)->nullable();
            $table->string('nisn', 10)->nullable();
            $table->string('no_hp');
            $table->string('email')->nullable();
            $table->text('prestasi')->nullable();

            // Data Orang Tua
            $table->string('nama_ibu');
            $table->string('nik_ibu', 16)->nullable();
            $table->enum('pendidikan_ibu', ['SD','SMP','SMA','D3','S1','S2','S3'])->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('nama_ayah');
            $table->string('nik_ayah', 16)->nullable();
            $table->enum('pendidikan_ayah', ['SD','SMP','SMA','D3','S1','S2','S3'])->nullable();
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('no_hp_ortu');
            $table->enum('penghasilan_ortu', ['<500rb','500rb-1jt','1jt-3jt','>3jt'])->nullable();
            $table->text('alamat_ortu')->nullable();

            // Status & Verifikasi
            $table->enum('status', ['pending','verified','accepted','rejected'])->default('pending');
            $table->decimal('nilai_seleksi', 5, 2)->nullable();
            $table->unsignedInteger('peringkat')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->text('alasan_ditolak')->nullable();

            // Log Sistem
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('wa_sent_at')->nullable();
            $table->timestamp('email_sent_at')->nullable();
            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();

            $table->index('academic_year_id');
            $table->index('program_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrants');
    }
};
