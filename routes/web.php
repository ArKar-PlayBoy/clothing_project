<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// HOMEPAGE
Route::get('/', [HomeController::class, 'index'])->name('home');

// FRONTEND ROUTES
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/collections', [CollectionController::class, 'index'])->name('collections.index');
Route::get('/collections/{slug}', [CollectionController::class, 'show'])->name('collections.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{itemId}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{itemId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
});

// AUTHENTICATION (Breeze)
require __DIR__.'/auth.php';

// AUTHENTICATED USER ROUTES
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/orders', [OrderController::class, 'userIndex'])->name('orders.index');
    Route::get('/orders/{orderNumber}', [OrderController::class, 'userShow'])->name('orders.show');

    Route::get('/checkout', [OrderController::class, 'showCheckout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ADMIN ROUTES (ADMIN + STAFF)
Route::middleware(['auth', 'staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/products', [ProductController::class, 'adminIndex'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'adminCreate'])->name('products.create');
    Route::post('/products', [ProductController::class, 'adminStore'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'adminEdit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'adminUpdate'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'adminDestroy'])->name('products.destroy');

    Route::get('/collections', [CollectionController::class, 'adminIndex'])->name('collections.index');
    Route::get('/collections/create', [CollectionController::class, 'adminCreate'])->name('collections.create');
    Route::post('/collections', [CollectionController::class, 'adminStore'])->name('collections.store');
    Route::get('/collections/{id}/edit', [CollectionController::class, 'adminEdit'])->name('collections.edit');
    Route::put('/collections/{id}', [CollectionController::class, 'adminUpdate'])->name('collections.update');
    Route::delete('/collections/{id}', [CollectionController::class, 'adminDestroy'])->name('collections.destroy');

    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'adminShow'])->name('orders.show');
    Route::patch('/orders/{id}/status', [OrderController::class, 'adminUpdateStatus'])->name('orders.status');
});
