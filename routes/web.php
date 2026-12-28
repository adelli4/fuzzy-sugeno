<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FuzzyController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:login')->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/hitung', [DashboardController::class, 'hitungSemua'])->name('dashboard.hitung');

    Route::get('/impor', [PelangganController::class, 'formImpor'])->name('pelanggan.impor-form');
    Route::post('/impor', [PelangganController::class, 'impor'])->name('pelanggan.impor');
    Route::resource('pelanggan', PelangganController::class);

    Route::resource('transaksi', TransaksiController::class)->only(['index', 'store']);
    Route::get('/hitung-fuzzy', [FuzzyController::class, 'create'])->name('fuzzy.index');
    Route::post('/hitung-fuzzy/preview', [FuzzyController::class, 'preview'])->name('fuzzy.preview');
    Route::post('/hitung-fuzzy', [FuzzyController::class, 'store'])->name('fuzzy.calculate');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/laporan/ekspor', [LaporanController::class, 'export'])->name('laporan.export');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
});
