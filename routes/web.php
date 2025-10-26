<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CameraController;

// Halaman utama = daftar kamera
Route::get('/', [CameraController::class, 'index'])->name('cameras.index');

// Tambah kamera baru
Route::post('/cameras', [CameraController::class, 'store'])->name('cameras.store');

// Fullscreen tampilan kamera
Route::get('/cameras/{id}/fullscreen', [CameraController::class, 'fullscreen'])->name('cameras.fullscreen');

// Hapus kamera
Route::delete('/cameras/{id}', [CameraController::class, 'destroy'])->name('cameras.destroy');

