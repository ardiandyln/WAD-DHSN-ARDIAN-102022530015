<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaketRentalController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung diarahkan ke daftar paket
Route::get('/', function () {
    return redirect()->route('paket.index');
});

// Hanya untuk pengguna yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Hanya untuk pengguna yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // CRUD paket rental: index, create, store, edit, update, destroy
    Route::resource('paket', PaketRentalController::class)->except('show');
});
