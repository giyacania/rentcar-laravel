<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\TransaksiSewaController;
use Illuminate\Support\Facades\Route;

// Katalog publik (Landing Page)
Route::get('/', [CustomerPortalController::class, 'katalog'])->name('katalog');

// Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Area Terautentikasi (Customer & Admin)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/sewa-saya', [CustomerPortalController::class, 'index'])->name('customer.sewa.index');
    Route::get('/sewa-saya/create', [CustomerPortalController::class, 'create'])->name('customer.sewa.create');
    Route::post('/sewa-saya', [CustomerPortalController::class, 'store'])->name('customer.sewa.store');
    Route::get('/sewa-saya/{id}', [CustomerPortalController::class, 'show'])
        ->whereNumber('id')
        ->name('customer.sewa.show');
});

// Area Khusus Administrator
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('pelanggan', PelangganController::class)
        ->parameters(['pelanggan' => 'pelanggan']);

    Route::resource('mobil', MobilController::class)
        ->parameters(['mobil' => 'mobil']);

    Route::resource('petugas', PetugasController::class)
        ->parameters(['petugas' => 'petugas']);

    Route::post('/transaksi-sewa/{id}/selesai', [TransaksiSewaController::class, 'selesai'])
        ->whereNumber('id')
        ->name('transaksi-sewa.selesai');

    Route::resource('transaksi-sewa', TransaksiSewaController::class)
        ->parameters(['transaksi-sewa' => 'transaksi_sewa']);
});
