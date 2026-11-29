<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Ruang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $ruangan = Ruang::orderBy('id_ruang')->get();

        $search = trim((string) $request->query('q', ''));
        $kondisi = trim((string) $request->query('kondisi', ''));
        $idRuang = $request->query('id_ruang', '');

        $items = Barang::with('ruang')
            ->when($idRuang !== '', function ($query) use ($idRuang) {
                $query->where('id_ruang', (int) $idRuang);
            })
            ->when($kondisi !== '', function ($query) use ($kondisi) {
                $query->where('kondisi_barang', $kondisi);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', "%{$search}%")
                      ->orWhere('kondisi_barang', 'like', "%{$search}%")
                      ->orWhereHas('ruang', function ($rq) use ($search) {
                          $rq->where('nama_ruangan', 'like', "%{$search}%");
                      });
                });
            })
            ->orderByDesc('id_barang')
            ->paginate(10)
            ->appends($request->query());

        $totalBarang = Barang::count();
        $totalUnit = (int) Barang::sum('jumlah_barang');
        $barangBaik = (int) Barang::whereIn('kondisi_barang', ['Baik', 'Sangat Baik'])->sum('jumlah_barang');
        $barangBermasalah = (int) Barang::whereIn('kondisi_barang', ['Perlu Servis', 'Rusak'])->sum('jumlah_barang');

        return view('admin.barang.index', compact(
            'items',
            'ruangan',
            'totalBarang',
            'totalUnit',
            'barangBaik',
            'barangBermasalah'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_ruang'          => 'required|integer|exists:ruang,id_ruang',
            'nama_barang'       => 'required|string|max:150',
            'jumlah_barang'     => 'required|integer|min:1',
            'kondisi_barang'    => 'required|string|max:50',
            'keterangan_barang' => 'nullable|string|max:255',
        ]);

        Barang::create([
            'id_ruang'          => (int) $validated['id_ruang'],
            'nama_barang'       => $validated['nama_barang'],
            'jumlah_barang'     => (int) $validated['jumlah_barang'],
            'kondisi_barang'    => $validated['kondisi_barang'],
            'keterangan_barang' => $request->filled('keterangan_barang')
                ? $request->input('keterangan_barang')
                : null,
        ]);

        if ($request->filled('redirect_to_ruangan')) {
            return redirect()
                ->route('admin.ruangan.index', ['ruangan' => $validated['id_ruang']])
                ->with('success', 'Barang berhasil ditambahkan.');
        }

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'id_ruang'          => 'required|integer|exists:ruang,id_ruang',
            'nama_barang'       => 'required|string|max:150',
            'jumlah_barang'     => 'required|integer|min:1',
            'kondisi_barang'    => 'required|string|max:50',
            'keterangan_barang' => 'nullable|string|max:255',
        ]);

        $barang = Barang::findOrFail($id);

        $barang->update([
            'id_ruang'          => (int) $validated['id_ruang'],
            'nama_barang'       => $validated['nama_barang'],
            'jumlah_barang'     => (int) $validated['jumlah_barang'],
            'kondisi_barang'    => $validated['kondisi_barang'],
            'keterangan_barang' => $request->filled('keterangan_barang')
                ? $request->input('keterangan_barang')
                : null,
        ]);

        if ($request->filled('redirect_to_ruangan')) {
            return redirect()
                ->route('admin.ruangan.index', ['ruangan' => $validated['id_ruang']])
                ->with('success', 'Data barang berhasil diperbarui.');
        }

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        $barang = Barang::findOrFail($id);
        $idRuang = $barang->id_ruang;
        $barang->delete();

        if ($request->filled('redirect_to_ruangan')) {
            return redirect()
                ->route('admin.ruangan.index', ['ruangan' => $idRuang])
                ->with('success', 'Barang berhasil dihapus.');
        }

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}