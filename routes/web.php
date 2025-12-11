<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminKostController;
use Illuminate\Support\Facades\Route;

// 1. HALAMAN DEPAN (Splash Screen / Welcome)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// 2. DASHBOARD / HALAMAN UTAMA (Wajib Login)
// Menggunakan HomeController tapi diakses lewat url '/dashboard'
Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 3. FITUR PROFILE (Bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Route Menu KOST
    Route::get('/kost', [HomeController::class, 'listKost'])
        ->middleware(['auth', 'verified'])
        ->name('kost.index');
    // Route Detail Kost (Menggunakan Slug)
    Route::get('/kost/{slug}', [HomeController::class, 'show'])
        ->middleware(['auth', 'verified'])
        ->name('kost.show');

    // --- ROUTE KHUSUS ADMIN ---
    Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
        
        // Route untuk CRUD Kost
        // Ini otomatis membuat route index, create, store, edit, update, destroy
        Route::resource('kost', AdminKostController::class);

    });
});

// Route Auth (Login, Register, Logout)
require __DIR__.'/auth.php';