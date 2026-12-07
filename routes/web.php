<?php

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\ServisBengkelController;
use Illuminate\Support\Facades\Route;

// Home → login perpustakaan
Route::get('/', fn () => redirect('/perpus/login'));

// ── P14: Auth E-Perpustakaan ──────────────────────────────────────────────────
Route::prefix('perpus')->group(function () {

    // Publik (tanpa login)
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    // Butuh login
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        // Khusus PUSTAKAWAN
        Route::middleware('role:pustakawan')->group(function () {
            // P14 — kelola buku
            Route::get('/kelola-buku', fn () => view('perpus_kelola_buku'));
            // P15 — katalog API (CRUD lewat API, hanya pustakawan)
            Route::get('/katalog-api', fn () => view('perpus_katalog_api'));
            // P17 — laporan buku
            Route::get('/laporan',       [LaporanController::class, 'index']);
            Route::get('/laporan/pdf',   [LaporanController::class, 'exportPdf']);
            Route::get('/laporan/excel', [LaporanController::class, 'exportExcel']);
        });

        // Khusus ANGGOTA
        Route::middleware('role:anggota')->group(function () {
            // P14 — pinjam buku
            Route::get('/pinjam-buku', fn () => view('perpus_pinjam_buku'));
        });
    });
});

// ── P16: Bengkel QA (konteks terpisah, tidak terhubung ke perpustakaan) ───────
Route::prefix('bengkel')->group(function () {
    Route::get('/', [ServisBengkelController::class, 'index']);
    Route::get('/tagihan/{kode}', [ServisBengkelController::class, 'hitungTagihan']);
});
