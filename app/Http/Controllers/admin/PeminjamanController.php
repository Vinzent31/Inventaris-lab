<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'aset_id'         => ['required'],
            'peminjam'        => ['required', 'string', 'max:255'],
            'tanggal_pinjam'  => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
        ]);

        // Simpan data peminjaman ke database / session sesuai struktur project Anda
        // dan ubah status aset terkait menjadi 'Dipinjam' jika diperlukan.

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Peminjaman barang berhasil dicatat.');
    }
}