<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\BungaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Models\Bunga;

// Halaman Guest
Route::get('/', function () {
    $flowers = Bunga::with('kategori')->get();
    return view('guest.home', compact('flowers'));
})->name('home');

// Halaman Admin Dashboard
Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->name('dashboard');

Route::resource('pelanggan', PelangganController::class);
Route::resource('bunga', BungaController::class);
Route::resource('kategori', KategoriController::class);
Route::resource('user', UserController::class);

Route::get('/register', function () {
    return view('guest.register');
})->name('register');

Route::post('/register', function (Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'username' => 'required|string|max:100',
        'password' => 'required',
    ]);

    DB::table('pelanggan')->insert([
        'nama_pelanggan' => $request->name,
        'email' => $request->email,
        'no_hp' => '08123456789',
        'alamat' => 'jl. bata',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
})->name('register.process');

// Route Login & Logout sesuai Modul Pertemuan 11
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('auth.logout');