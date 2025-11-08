<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Auth API routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('api.auth.register');
    Route::post('/login', [AuthController::class, 'login'])->name('api.auth.login');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.auth.logout')->middleware('auth');
    Route::get('/me', [AuthController::class, 'me'])->name('api.auth.me')->middleware('auth');
});

