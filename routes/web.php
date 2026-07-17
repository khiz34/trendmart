<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Vendor\ProductController;
use App\Http\Controllers\CartController;  // ← ADD THIS
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Super Admin Routes -------------
Route::middleware(['auth', 'role:super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', function () {
        return 'Admin Panel - Super Admin Only!';
    })->name('dashboard');

    Route::resource('categories', CategoryController::class);
});

// ---- Vendor Routes -------------
Route::middleware(['auth', 'role:vendor'])
    ->prefix('vendor')
    ->name('vendor.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return 'Vendor Dashboard - Vendors Only!';
        })->name('dashboard');

        Route::resource('products', ProductController::class);
      });

 // ---- Customer Routes -------------
Route::middleware(['auth', 'role:customer'])
    ->group(function () {

        Route::get('/shop', function () {
            return 'Shop Page — Customers Only!';
        })->name('shop');

        // ↓ CART ROUTES — ADD THESE ↓
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::put('/cart/update/{cartItem}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
});

// ---- Delivery Routes -------------
Route::middleware(['auth', 'role:delivery'])
    ->group(function () {

        Route::get('/delivery', function () {
            return 'Delivery Dashboard — Delivery Boys Only!';
    })->name('delivery.dashboard');
});

require __DIR__.'/auth.php';