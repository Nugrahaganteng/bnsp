<?php

use App\Http\Controllers\BeasiswaController;
use Illuminate\Support\Facades\Route;

// Rute Halaman Utama / Pilihan Beasiswa
Route::get('/', [BeasiswaController::class, 'pilihan'])->name('beasiswa.pilihan');

// Rute Form Pendaftaran
Route::get('/daftar', [BeasiswaController::class, 'daftar'])->name('beasiswa.daftar');
Route::post('/daftar', [BeasiswaController::class, 'store'])->name('beasiswa.store');

// Rute Halaman Hasil Pendaftaran
Route::get('/hasil', [BeasiswaController::class, 'hasil'])->name('beasiswa.hasil');

// Rute untuk mengunduh berkas secara langsung
Route::get('/download-berkas/{filename}', [BeasiswaController::class, 'downloadBerkas'])
    ->name('beasiswa.download');