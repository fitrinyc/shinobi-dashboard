<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CameraController;

Route::get('/', [CameraController::class, 'index'])->name('cameras.index');
Route::get('/cameras', [CameraController::class, 'index']);
Route::post('/cameras', [CameraController::class, 'store'])->name('cameras.store');
Route::get('/cameras/{id}/fullscreen', [CameraController::class, 'fullscreen'])->name('cameras.fullscreen');
Route::post('/camera/store', [CameraController::class, 'store'])->name('camera.store');

