<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenghuniController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', BerandaController::class)->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/verifikasi', [AuthController::class, 'showOtp'])->name('otp.form');
    Route::post('/verifikasi', [AuthController::class, 'verifikasiOtp'])->middleware('throttle:10,1')->name('otp.proses');
});

Route::middleware(['auth', \App\Http\Middleware\SatuSesi::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin & Penghuni (tampilan menyesuaikan peran)
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');

    // Khusus Admin/Pemilik Kost
    Route::middleware('role:admin')->group(function () {
        Route::resource('kamar', KamarController::class)->except(['show']);
        Route::resource('penghuni', PenghuniController::class)->except(['show']);
        Route::resource('pembayaran', PembayaranController::class)->except(['index', 'show']);
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    });
});
