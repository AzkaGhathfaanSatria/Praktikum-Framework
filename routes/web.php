<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanenController;
use App\Http\Controllers\AuthController;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('harvests', PanenController::class);
});

Route::get('/data-panen', [PanenController::class, 'index']);

// Tambahkan kode ini di routes/api.php
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);