<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Buyer\HomeController;
use App\Http\Controllers\Buyer\CartController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Admin Routes
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{transaction}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{transaction}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

// Buyer Routes
Route::middleware(['auth', 'verified', 'role:pembeli'])->prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/product/{product}', [HomeController::class, 'show'])->name('product.show');
    Route::get('/checkout/{product}', [HomeController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/{product}', [HomeController::class, 'store'])->name('checkout.store');
    Route::get('/riwayat', [HomeController::class, 'riwayat'])->name('riwayat');
});

// Profile (shared admin & buyer)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';