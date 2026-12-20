<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\BungaController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Models\Bunga;

// Halaman Guest
Route::get('/', function () {
    $flowers = Bunga::with(['kategori', 'images'])->get();
    return view('guest.home', compact('flowers'));
})->name('home');

// Halaman Admin Dashboard
Route::middleware(['checkislogin', 'checkrole:Admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('pelanggan', PelangganController::class);
    Route::resource('bunga', BungaController::class);
    Route::delete('/bunga/image/{id}', [BungaController::class, 'deleteImage'])->name('bunga.image.delete');
    Route::resource('kategori', KategoriController::class);
    Route::resource('user', UserController::class);
});

// Route Register 
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');

// Route Login & Logout
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('checkislogin')
    ->name('auth.logout');

// Route Forgot Password
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile/photo', [UserController::class, 'deleteProfilePhoto'])->name('profile.photo.delete');
});

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

Route::get('/orders', [CartController::class, 'orders'])->middleware('auth')->name('orders.index');

Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
Route::put('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');