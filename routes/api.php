<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HarvestController;
use App\Http\Controllers\PanenController;

// Rute publik
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rute terproteksi Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('harvests', HarvestController::class);
    Route::apiResource('panens', PanenController::class); // sesuaikan nama endpoint sub-klaster kamu
});