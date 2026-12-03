<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Ruang;
use App\Models\Peminjaman; // Tambahan

class DashboardController extends Controller
{
    public function index()
    {
        $ruangan = Ruang::orderBy('id_ruang')->get();

        $asetTersedia = Barang::whereIn('kondisi_barang', [
            'Baik',
            'Sangat Baik'
        ])->get();

        $totalBarang = (int) Barang::sum('jumlah_barang');

        $barangTersedia = (int) Barang::whereIn('kondisi_barang', [
            'Baik',
            'Sangat Baik'
        ])->sum('jumlah_barang');


        // Menghitung total unit barang yang sedang dipinjam
        $barangDipinjam = (int) Peminjaman::whereNull('waktu_pengembalian')
            ->where(function ($query) {
                $query->whereNull('status_peminjaman')
                    ->orWhere('status_peminjaman', 'dipinjam');
            })
            ->sum('jumlah_barang');


        $barangBermasalah = (int) Barang::whereIn('kondisi_barang', [
            'Perlu Servis',
            'Rusak'
        ])->sum('jumlah_barang');


        $aktivitasPeminjaman = [
            'Senin'  => 0,
            'Selasa' => 0,
            'Rabu'   => 0,
            'Kamis'  => 0,
            'Jumat'  => 0,
        ];


        $jumlahBarang = Barang::selectRaw(
            'kondisi_barang, SUM(jumlah_barang) as total'
        )
            ->groupBy('kondisi_barang')
            ->pluck('total', 'kondisi_barang')
            ->toArray();


        return view('admin.dashboard', compact(
            'totalBarang',
            'barangTersedia',
            'barangDipinjam',
            'barangBermasalah',
            'aktivitasPeminjaman',
            'jumlahBarang',
            'ruangan',
            'asetTersedia'
        ));
    }
}
