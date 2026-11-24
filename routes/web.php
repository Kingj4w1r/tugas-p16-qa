<?php

use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\ServisBengkelController;
use Illuminate\Support\Facades\Route;

// ============================================================
// Home — arahkan ke halaman login perpustakaan
// ============================================================
Route::get('/', function () {
    return redirect('/perpus/login');
});

// ============================================================
// TUGAS P14 — Autentikasi & Role-Based Access E-Perpustakaan
// ============================================================
Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        Route::get('/kelola-buku', function () {
            return "<h1>Halaman Kelola Koleksi Buku</h1>
                    <p>Halo Pustakawan! Anda memiliki akses penuh mengelola katalog dan stok buku.</p>
                    <a href='/perpus/dashboard'>&laquo; Kembali ke Dashboard</a>";
        })->middleware('role:pustakawan');

        Route::get('/pinjam-buku', function () {
            return "<h1>Halaman Peminjaman Buku</h1>
                    <p>Halo Anggota! Silakan pilih buku yang ingin Anda pinjam semester ini.</p>
                    <a href='/perpus/dashboard'>&laquo; Kembali ke Dashboard</a>";
        })->middleware('role:anggota');
    });

    // ============================================================
    // TUGAS P15 — Halaman Web Konsumen RESTful API Katalog Buku
    // ============================================================
    Route::get('/katalog-api', function () {
        return view('perpus_katalog_api');
    });
});

// ============================================================
// TUGAS P16 — Debugging & QA Bengkel Motor
// ============================================================
Route::prefix('bengkel')->group(function () {
    Route::get('/', [ServisBengkelController::class, 'index']);
    Route::get('/tagihan/{kode}', [ServisBengkelController::class, 'hitungTagihan']);
});
