<?php

use App\Http\Controllers\AturanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\HitungController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/hitung')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'create'])->name('login');
    Route::post('/masuk', [AuthController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/daftar', [PendaftaranController::class, 'create'])->name('daftar');
    Route::post('/daftar', [PendaftaranController::class, 'store'])
        ->middleware('throttle:daftar')
        ->name('daftar.store');

    Route::get('/auth/google', [GoogleController::class, 'redirect'])
        ->middleware('throttle:oauth')
        ->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
        ->middleware('throttle:oauth')
        ->name('google.callback');
});

Route::post('/keluar', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/akun', [ProfilController::class, 'edit'])->name('akun.edit');
    Route::patch('/akun', [ProfilController::class, 'update'])->name('akun.update');

    Route::get('/hitung', [HitungController::class, 'index'])->name('hitung.index');
    Route::post('/hitung', [HitungController::class, 'store'])->name('hitung.proses');
    Route::get('/hitung/{riwayat}', [HitungController::class, 'hasil'])->name('hitung.hasil');

    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::delete('/riwayat/{riwayat}', [RiwayatController::class, 'destroy'])
        ->can('delete', 'riwayat')
        ->name('riwayat.destroy');

    Route::get('/aturan', [AturanController::class, 'index'])->name('aturan.index');
});
