<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\TransactionController;
use Illuminate\Support\Facades\Route;

/* HOME (LOGIN REQUIRED) */

Route::middleware('auth')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('home');
});


/* USER AREA */

Route::middleware(['auth'])->group(function () {

    // dashboard user
    Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard');

    // profile breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // detail produk
    Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.detail');

    // cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

});


/* ADMIN AREA */

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // dashboard admin
    Route::get('/dashboard', [AdminProductController::class, 'index'])->name('admin.dashboard');

    // CRUD produk
    Route::resource('/products', AdminProductController::class);

    // list transaksi
    Route::get('/transactions', [TransactionController::class, 'index'])->name('admin.transactions');

    // DETAIL transaksi (INI YANG DITAMBAHKAN)
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('admin.transactions.show');

});

require __DIR__.'/auth.php';