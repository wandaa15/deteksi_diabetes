<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DetectionController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [DetectionController::class, 'index'])->name('home');

// Auth routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (requires login)
Route::middleware('auth')->group(function () {
    Route::get('/deteksi', [DetectionController::class, 'showForm'])->name('deteksi.form');
    Route::post('/deteksi', [DetectionController::class, 'process'])->name('deteksi.proses');
    Route::get('/deteksi/hasil/{id}', [DetectionController::class, 'showResult'])->name('deteksi.hasil');
    Route::get('/riwayat', [DetectionController::class, 'history'])->name('deteksi.riwayat');
});
