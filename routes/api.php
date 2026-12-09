<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KlubController;
use App\Http\Controllers\Api\PemainController;
use App\Http\Controllers\Api\PelatihController;
use App\Http\Controllers\Api\AuthController;

// Route autentikasi tanpa token
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route yang membutuhkan token JWT
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);

    // CRUD Klub
    Route::apiResource('klub', KlubController::class);

    // CRUD Pemain
    Route::apiResource('pemain', PemainController::class);

    // CRUD Pelatih
    Route::apiResource('pelatih', PelatihController::class);
});
