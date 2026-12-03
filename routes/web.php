
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InvestasiController;
use App\Http\Controllers\Admin\RuanganController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\PeminjamanController;

Route::get('/', function () {
    return view('home');
});

// ==========================================
// ROUTE LOGIN ADMIN
// ==========================================

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.process');

// ==========================================
// ROUTE ADMIN
// ==========================================

Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Investasi
    Route::get('/investasi', [InvestasiController::class, 'index'])
        ->name('investasi.index');

    // Ruangan
    Route::get('/ruangan', [RuanganController::class, 'index'])
        ->name('ruangan.index');

    // ======================================
    // BARANG
    // ======================================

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

    // ======================================
    // PEMINJAMAN
    // ======================================

    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->name('peminjaman.index');

    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])
        ->name('peminjaman.create');

    Route::post('/peminjaman', [PeminjamanController::class, 'store'])
        ->name('peminjaman.store');

    // Tandai barang sudah dikembalikan
    Route::patch('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])
        ->name('peminjaman.kembalikan');

    // Hapus data peminjaman yang sudah dikembalikan
    Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])
        ->name('peminjaman.destroy');
});

