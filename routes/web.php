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
Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 3. GRUP ROUTE UNTUK USER YANG SUDAH LOGIN
Route::middleware('auth')->group(function () {
    
    // --- Route Profile ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Route Menu KOST ---
    Route::get('/kost', [HomeController::class, 'listKost'])->name('kost.index');
    Route::get('/kost/{slug}', [HomeController::class, 'show'])->name('kost.show');

    // --- Route PENCARIAN (DIPINDAHKAN KE SINI AGAR BENAR) ---
    Route::get('/pencarian', [HomeController::class, 'search'])->name('search');

    // --- ROUTE KHUSUS ADMIN ---
    Route::middleware(['verified'])->prefix('admin')->name('admin.')->group(function () {
        // Route CRUD Kost (URL: /admin/kost)
        Route::resource('kost', AdminKostController::class);
    });

    // Route Wishlist
    Route::post('/wishlist/{id}', [HomeController::class, 'toggleWishlist'])->name('wishlist.toggle');

    // Route Halaman List Wishlist
    Route::get('/wishlist', [HomeController::class, 'wishlist'])->name('wishlist.index');
    
    // Route Kirim Review
    Route::post('/kost/{id}/review', [HomeController::class, 'storeReview'])->name('review.store');

    // Route Hapus Review
    Route::delete('/review/{id}', [HomeController::class, 'destroyReview'])->name('review.destroy');
});

require __DIR__.'/auth.php';