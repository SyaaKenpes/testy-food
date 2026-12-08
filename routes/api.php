<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\TentangApiController;
use App\Http\Controllers\Api\CardMakananApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Endpoint Publik (Hanya untuk Login)
Route::post('/login', [AuthApiController::class, 'login']);

// Endpoint Privat Khusus Admin (Wajib Login / Membawa Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    
    // CRUD Tentang Kami (Khusus Admin)
    Route::get('/tentang', [TentangApiController::class, 'index']);
    Route::put('/tentang/{id}', [TentangApiController::class, 'update']);
    Route::patch('/tentang/{id}', [TentangApiController::class, 'update']);

    // CRUD 4 Card Makanan (Khusus Admin)
    Route::get('/card-makanan', [CardMakananApiController::class, 'index']);
    Route::post('/card-makanan', [CardMakananApiController::class, 'store']);
    Route::get('/card-makanan/{id}', [CardMakananApiController::class, 'show']);
    Route::post('/card-makanan/{id}', [CardMakananApiController::class, 'update']);
    Route::put('/card-makanan/{id}', [CardMakananApiController::class, 'update']);
    Route::delete('/card-makanan/{id}', [CardMakananApiController::class, 'destroy']);

    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    });
});