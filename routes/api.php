<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ImageApiController;
use App\Http\Controllers\Api\AuthApiController;

// Public routes (tanpa autentikasi)
Route::post('/login', [AuthApiController::class, 'login']);
Route::post('/register', [AuthApiController::class, 'register']);

// Public API routes (tanpa autentikasi)
Route::get('/public/images', function () {
    // Contoh: menampilkan gambar publik (jika ada)
    return response()->json(['message' => 'Public images endpoint']);
});

// Protected routes (memerlukan autentikasi)
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::post('/logout-all', [AuthApiController::class, 'logoutAll']);
    Route::get('/me', [AuthApiController::class, 'me']);
    Route::post('/refresh', [AuthApiController::class, 'refresh']);
    
    // User info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Image routes
    Route::get('/images', [ImageApiController::class, 'index']);
    Route::get('/images/stats', [ImageApiController::class, 'stats']);
    Route::get('/images/{image}', [ImageApiController::class, 'show']);
    Route::post('/images', [ImageApiController::class, 'store']);
    Route::put('/images/{image}', [ImageApiController::class, 'update']);
    Route::delete('/images/{image}', [ImageApiController::class, 'destroy']);
});
