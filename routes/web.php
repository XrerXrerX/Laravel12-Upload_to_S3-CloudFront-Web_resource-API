<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\ImageController;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Upload routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Image routes
    Route::get('/images', [ImageController::class, 'index'])->name('images.index');
    Route::get('/images/{image}', [ImageController::class, 'show'])->name('images.show');
    Route::post('/images', [ImageController::class, 'store'])->name('images.store');
    Route::delete('/images/{image}', [ImageController::class, 'destroy'])->name('images.destroy');
});

// Route register sudah ditangani di routes/auth.php

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
