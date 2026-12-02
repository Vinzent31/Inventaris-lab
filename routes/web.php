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

    // Alias route aset lama
    Route::post('/aset', [BarangController::class, 'store'])
        ->name('aset.store');

    Route::put('/aset/{id}', [BarangController::class, 'update'])
        ->name('aset.update');

    Route::delete('/aset/{id}', [BarangController::class, 'destroy'])
        ->name('aset.destroy');

    // Peminjaman
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->name('peminjaman.index');

    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])
        ->name('peminjaman.create');

    Route::post('/peminjaman', [PeminjamanController::class, 'store'])
        ->name('peminjaman.store');

    Route::patch('/peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve'])
        ->name('peminjaman.approve');

    Route::patch('/peminjaman/{peminjaman}/tolak', [PeminjamanController::class, 'tolak'])
        ->name('peminjaman.tolak');

    Route::patch('/peminjaman/{peminjaman}/setujui', [PeminjamanController::class, 'setujui'])
        ->name('peminjaman.setujui');

    Route::patch('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])
        ->name('peminjaman.kembalikan');
});