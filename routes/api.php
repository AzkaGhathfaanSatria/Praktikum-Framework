<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HarvestController;

// Rute Autentikasi
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rute Terproteksi (Hanya bisa diakses jika punya token)
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('harvests', HarvestController::class);
});

// Rute publik (untuk daftar dan login)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rute yang butuh token (protected)
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('harvests', PanenController::class);
});