<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\BerkasPendaftarController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\ExtracurricularController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PrivacyPolicyController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SpmbController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// ── Beranda ──────────────────────────────────────────────────
Route::get('/', HomeController::class)->name('home');

// ── Profil Sekolah ───────────────────────────────────────────
Route::get('/profil/{slug}', PageController::class)->name('profil.show');

// ── Program / Jurusan ────────────────────────────────────────
Route::get('/program', [ProgramController::class, 'index'])->name('program.index');
Route::get('/program/{slug}', [ProgramController::class, 'show'])->name('program.show');

// ── Berita & Artikel ─────────────────────────────────────────
Route::get('/berita', [PostController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('berita.show');

// ── Galeri ───────────────────────────────────────────────────
Route::get('/galeri', GalleryController::class)->name('galeri.index');

// ── Kebijakan Privasi ────────────────────────────────────────
Route::get('/kebijakan-privasi', PrivacyPolicyController::class)->name('kebijakan-privasi');

// ── Kontak ───────────────────────────────────────────────────
Route::get('/kontak', [ContactController::class, 'show'])->name('kontak.show');
// Prefix 'kontak-kirim:' WAJIB ada: ThrottleRequests tanpa prefix mengunci hanya
// berdasarkan domain+IP (lihat ThrottleRequests::resolveRequestSignature), jadi dua
// formulir berbeda yang sama-sama pakai throttle:N,60 polos akan berbagi satu kuota
// yang sama alih-alih dihitung sendiri-sendiri.
Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware(['throttle:5,60,kontak-kirim:', 'cegah.bot'])
    ->name('kontak.store');

// ── Guru, Fasilitas, Ekstrakurikuler, Prestasi, Alumni, Agenda, Pengumuman, Unduhan ──
Route::get('/guru', [TeacherController::class, 'index'])->name('teachers.index');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
Route::get('/ekstrakurikuler', [ExtracurricularController::class, 'index'])->name('extracurriculars.index');
Route::get('/prestasi', [AchievementController::class, 'index'])->name('achievements.index');
Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
Route::get('/agenda', [AgendaController::class, 'index'])->name('agendas.index');
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/unduhan', [DownloadController::class, 'index'])->name('downloads.index');
Route::get('/unduhan/{download}/unduh', [DownloadController::class, 'download'])->name('downloads.download');

// ── SPMB ─────────────────────────────────────────────────────
Route::prefix('spmb')->name('spmb.')->group(function () {
    Route::get('/', [SpmbController::class, 'index'])->name('index');
    Route::get('/daftar', [SpmbController::class, 'create'])->name('create');
    // Lihat catatan di rute kontak.store soal prefix throttle wajib berbeda per rute.
    Route::post('/daftar', [SpmbController::class, 'store'])
        ->middleware(['throttle:30,60,spmb-daftar:', 'cegah.bot'])
        ->name('store');
    Route::get('/sukses/{kode}', [SpmbController::class, 'success'])->name('success');
    Route::get('/cek', [SpmbController::class, 'check'])->name('check');
    Route::post('/cek', [SpmbController::class, 'doCheck'])->name('do-check');
    Route::get('/kartu/{kode}', [SpmbController::class, 'card'])->name('kartu');
    Route::get('/kartu/{kode}/pdf', [SpmbController::class, 'cardPdf'])->name('kartu.pdf');
});

// ── Berkas pendaftar SPMB (privat) ──────────────────────────────
// Pemeriksaan login ada di dalam controller sendiri, bukan lewat middleware —
// lihat penjelasan di BerkasPendaftarController. Batch 4 menambah pemeriksaan
// is_admin lewat User::canAccessPanel() supaya sejalan dengan gerbang panel Filament.
Route::get('/admin/berkas-pendaftar/{document}', BerkasPendaftarController::class)
    ->name('admin.berkas-pendaftar');
