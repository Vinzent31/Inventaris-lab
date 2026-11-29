<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Ruang;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index(Request $request)
    {
        $ruangan = Ruang::orderBy('id_ruang')->get();
        $ruanganAktif = (int) $request->query('ruangan', $ruangan->first()->id_ruang ?? 1);

        $dataRuangan = $ruangan->firstWhere('id_ruang', $ruanganAktif);

        if (!$dataRuangan) {
            abort(404);
        }

        $search = trim((string) $request->query('q', ''));
        $kondisi = trim((string) $request->query('kondisi', ''));

        $aset = Barang::with('ruang')
            ->where('id_ruang', $ruanganAktif)
            ->when($kondisi !== '', function ($query) use ($kondisi) {
                $query->where('kondisi_barang', $kondisi);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', "%{$search}%")
                      ->orWhere('kondisi_barang', 'like', "%{$search}%")
                      ->orWhere('jumlah_barang', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id_barang')
            ->paginate(7)
            ->appends($request->query());

        $items = $aset;

        $totalBarang = Barang::count();
        $totalUnit = (int) Barang::sum('jumlah_barang');
        $barangBaik = (int) Barang::whereIn('kondisi_barang', ['Baik', 'Sangat Baik'])->sum('jumlah_barang');
        $barangBermasalah = (int) Barang::whereIn('kondisi_barang', ['Perlu Servis', 'Rusak'])->sum('jumlah_barang');

        return view('admin.ruangan.index', compact(
            'ruangan',
            'dataRuangan',
            'ruanganAktif',
            'aset',
            'items',
            'totalBarang',
            'totalUnit',
            'barangBaik',
            'barangBermasalah'
        ));
    }
}