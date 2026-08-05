<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SpmbController;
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

// ── Kontak ───────────────────────────────────────────────────
Route::get('/kontak', [ContactController::class, 'show'])->name('kontak.show');
Route::post('/kontak', [ContactController::class, 'store'])->name('kontak.store');

// ── SPMB ─────────────────────────────────────────────────────
Route::prefix('spmb')->name('spmb.')->group(function () {
    Route::get('/',             [SpmbController::class, 'index'])  ->name('index');
    Route::get('/daftar',       [SpmbController::class, 'create']) ->name('create');
    Route::post('/daftar',      [SpmbController::class, 'store'])  ->name('store');
    Route::get('/sukses/{kode}',[SpmbController::class, 'success'])->name('success');
    Route::get('/cek',          [SpmbController::class, 'check'])  ->name('check');
    Route::post('/cek',         [SpmbController::class, 'doCheck'])->name('do-check');
    Route::get('/kartu/{kode}', [SpmbController::class, 'card'])   ->name('kartu');
});
