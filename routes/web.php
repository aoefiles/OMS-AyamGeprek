<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\FrontendController;

/*
|--------------------------------------------------------------------------
| RUTE PUBLIK (E-MENU PEMBELI)
|--------------------------------------------------------------------------
| Rute di bawah ini dapat diakses oleh siapa saja tanpa perlu login.
*/

Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');
Route::post('/checkout', [FrontendController::class, 'checkout'])->name('frontend.checkout');
Route::post('/order', [FrontendController::class, 'processOrder'])->name('frontend.processOrder');
Route::get('/payment/{order}', [FrontendController::class, 'payment'])->name('frontend.payment');
Route::post('/payment/{order}/success', [FrontendController::class, 'mockSuccess'])->name('frontend.mockSuccess');

/*
|--------------------------------------------------------------------------
| RUTE ADMIN (DASHBOARD)
|--------------------------------------------------------------------------
| Rute di bawah ini dilindungi oleh middleware 'auth'. 
| Hanya admin yang sudah login yang bisa mengaksesnya.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard & Proses Pesanan
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/orders/{order}/status', [AdminController::class, 'updateStatus'])->name('orders.updateStatus');

    // Analisis & Transaksi
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // Manajemen Menu & Kategori
    Route::resource('categories', CategoryController::class)->except(['index', 'create', 'show', 'edit']);
    Route::resource('menus', MenuController::class);

    // Pengaturan Profile Admin
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

// Otentikasi Bawaan Laravel Breeze (Login, Logout, dll)
require __DIR__.'/auth.php';