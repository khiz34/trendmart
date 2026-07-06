<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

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

Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/admin', function () {
        return 'Admin Panel - Super Admin Only!';
    })->name('admin.dashboard');
});

Route::middleware(['auth', 'role:vendor'])->group(function () {
    Route::get('/vendor', function () {
        return 'Vender Dashboard - Vendors Only';
    })->name('vendor.dashboard');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/shop', function () {
        return 'Shop Page - Customers Only!';
    })->name('shop');
});

Route::middleware(['auth', 'role:delivery'])->group(function () {
    Route::get('/delivery', function () {
        return 'Delivery Dashboard — Delivery Boys Only!';
    })->name('delivery.dashboard');
});

require __DIR__.'/auth.php';
