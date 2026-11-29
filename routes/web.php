<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InvestasiController;
use App\Http\Controllers\Admin\RuanganController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\PeminjamanController;

Route::get('/', function () {
    return view('home');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/investasi', [InvestasiController::class, 'index'])
        ->name('investasi.index');

    Route::get('/ruangan', [RuanganController::class, 'index'])
        ->name('ruangan.index');

    // Halaman & CRUD Barang
    Route::get('/barang', [BarangController::class, 'index'])
        ->name('barang.index');

    Route::post('/barang', [BarangController::class, 'store'])
        ->name('barang.store');

    Route::put('/barang/{id}', [BarangController::class, 'update'])
        ->name('barang.update');

    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])
        ->name('barang.destroy');

    // Alias route aset lama (satu blok saja agar tidak duplikat)
    Route::post('/aset', [BarangController::class, 'store'])
        ->name('aset.store');

    Route::put('/aset/{id}', [BarangController::class, 'update'])
        ->name('aset.update');

    Route::delete('/aset/{id}', [BarangController::class, 'destroy'])
        ->name('aset.destroy');

    // Route peminjaman dari Dashboard
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])
        ->name('peminjaman.store');
});