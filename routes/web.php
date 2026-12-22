<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\TransaksiSewaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));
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
