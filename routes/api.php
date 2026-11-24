<?php

use App\Http\Controllers\Api\BukuApiController;
use Illuminate\Support\Facades\Route;

// RESTful API Katalog Buku E-Perpustakaan (Tugas P15)
// Endpoint: GET/POST /api/buku | GET/PUT/DELETE /api/buku/{id}
Route::apiResource('buku', BukuApiController::class);
