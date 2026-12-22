<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::view('/ganti-password', 'auth.ganti-password')->name('password.ganti');
    Route::post('/ganti-password', [AuthController::class, 'gantiPassword']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('ganti.password')->group(function () {
        Route::view('/dashboard', 'dashboard')->name('dashboard');
        // contoh: Route::middleware('role:admin')->group(...);
    });
});
