<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class InvestasiController extends Controller
{
    public function index()
    {
        // Data sementara untuk tampilan katalog
        // Nantinya akan diganti dengan data dari MySQL

        $kategoriAset = [
            [
                'nama' => 'Komputer & Workstation',
                'kode' => 'R_301',
                'laboratorium' => 'Laboratorium Komputer',
                'tersedia' => 45,
                'deskripsi' => 'Komputer desktop, CPU, workstation, dan perangkat komputasi untuk kegiatan praktikum.',
                'gambar' => 'https://placehold.co/600x350/102b50/ffffff?text=Komputer+%26+Workstation',
                'status' => 'tersedia',
            ],
            [
                'nama' => 'Monitor & Display',
                'kode' => 'R_302',
                'laboratorium' => 'Laboratorium Multimedia',
                'tersedia' => 28,
                'deskripsi' => 'Monitor LCD/LED, monitor IPS, dan perangkat display untuk mendukung kegiatan pembelajaran.',
                'gambar' => 'https://placehold.co/600x350/203b55/ffffff?text=Monitor+%26+Display',
                'status' => 'tersedia',
            ],
            [
                'nama' => 'Jaringan & Infrastruktur',
                'kode' => 'R_303',
                'laboratorium' => 'Laboratorium Jaringan',
                'tersedia' => 35,
                'deskripsi' => 'Switch, router, access point, kabel LAN, rack server, dan perangkat jaringan untuk praktikum.',
                'gambar' => 'https://placehold.co/600x350/183b40/ffffff?text=Jaringan',
                'status' => 'tersedia',
            ],
            [
                'nama' => 'Audio & Multimedia',
                'kode' => 'R_301',
                'laboratorium' => 'Laboratorium Multimedia',
                'tersedia' => 22,
                'deskripsi' => 'Speaker, headset, mikrofon, webcam, dan perangkat multimedia untuk pembelajaran.',
                'gambar' => 'https://placehold.co/600x350/30343b/ffffff?text=Audio+%26+Multimedia',
                'status' => 'tersedia',
            ],
            [
                'nama' => 'Kamera & Webcam',
                'kode' => 'R_303',
                'laboratorium' => 'Laboratorium Multimedia',
                'tersedia' => 14,
                'deskripsi' => 'Webcam, kamera digital, tripod, dan perlengkapan dokumentasi.',
                'gambar' => 'https://placehold.co/600x350/304b60/ffffff?text=Kamera+%26+Webcam',
                'status' => 'tersedia',
            ],
            [
                'nama' => 'Server & Penyimpanan',
                'kode' => 'R_303',
                'laboratorium' => 'Laboratorium IT',
                'tersedia' => 10,
                'deskripsi' => 'Server, NAS, storage, dan perangkat penyimpanan untuk pengelolaan data.',
                'gambar' => 'https://placehold.co/600x350/edf2ff/174078?text=Server+%26+Storage',
                'status' => 'tersedia',
            ],
        ];

        return view('admin.investasi.index', compact(
            'kategoriAset'
        ));
    }
}
