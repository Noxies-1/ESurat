<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JenisSuratController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::get('/verifikasi/{token}', [SuratController::class, 'verifikasi'])->middleware('throttle:30,1')->name('verifikasi');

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

        Route::middleware('role:warga')->group(function () {
            Route::get('/surat', [PengajuanController::class, 'index'])->name('surat.index');
            Route::get('/surat/ajukan/{jenis}', [PengajuanController::class, 'create'])->name('surat.create');
            Route::post('/surat/ajukan/{jenis}', [PengajuanController::class, 'store'])->name('surat.store');
        });
        Route::middleware('role:rt_rw,operator,sekdes,kades')->group(function () {
            Route::get('/antrean', [PengajuanController::class, 'antrean'])->name('antrean');
            Route::post('/antrean/{id}', [PengajuanController::class, 'proses'])->name('antrean.proses');
        });
        Route::get('/surat/{pengajuan}/pdf', [SuratController::class, 'pdf'])->name('surat.pdf');
        Route::get('/lampiran/{lampiran}', [PengajuanController::class, 'lampiran'])->name('lampiran');

        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::resource('penduduk', PendudukController::class)
                ->only(['index', 'create', 'store', 'edit', 'update'])
                ->parameters(['penduduk' => 'penduduk']);
            Route::get('/jenis-surat', [JenisSuratController::class, 'index'])->name('jenis.index');
            Route::post('/jenis-surat/{jenis}', [JenisSuratController::class, 'update'])->name('jenis.update');
            Route::get('/akun', [UserController::class, 'index'])->name('akun.index');
            Route::post('/akun', [UserController::class, 'store'])->name('akun.store');
            Route::post('/akun/{user}/reset', [UserController::class, 'reset'])->name('akun.reset');
            Route::post('/akun/{user}/status', [UserController::class, 'status'])->name('akun.status');
        });
    });
});
