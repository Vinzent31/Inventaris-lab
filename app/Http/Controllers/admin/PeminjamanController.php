<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PeminjamanController extends Controller
{
    /**
     * ==========================================
     * MENAMPILKAN DATA PEMINJAMAN
     * ==========================================
     */
    public function index(Request $request)
    {
        $query = Peminjaman::with('barang.ruang');

        // Tab halaman
        $tab = $request->query('tab', 'semua');

        if ($tab === 'aktif' || $tab === 'dipinjam') {
            $query->where('status_peminjaman', 'dipinjam')
                ->whereNull('waktu_pengembalian');
        } elseif ($tab === 'dikembalikan') {
            $query->where(function ($q) {
                $q->where('status_peminjaman', 'dikembalikan')
                    ->orWhereNotNull('waktu_pengembalian');
            });
        } elseif ($tab === 'terlambat') {
            $query->where('status_peminjaman', 'dipinjam')
                ->whereNull('waktu_pengembalian')
                ->where('waktu_peminjaman', '<', now()->subDays(3));
        }

        // Filter status
        if ($request->filled('status')) {
            $statusFilter = strtolower(trim((string) $request->status));

            if ($statusFilter === 'dikembalikan') {
                $query->where(function ($q) {
                    $q->where('status_peminjaman', 'dikembalikan')
                        ->orWhereNotNull('waktu_pengembalian');
                });
            } elseif ($statusFilter === 'dipinjam') {
                $query->where('status_peminjaman', 'dipinjam')
                    ->whereNull('waktu_pengembalian');
            }
        }

        // Pencarian
        if ($request->filled('q')) {
            $kw = trim((string) $request->q);
            $digitsOnly = preg_replace('/\D+/', '', $kw);

            $query->where(function ($sub) use ($kw, $digitsOnly) {

                $sub->where('nama_peminjam', 'like', "%{$kw}%")
                    ->orWhere('nis', 'like', "%{$kw}%")
                    ->orWhere('kelas_jurusan', 'like', "%{$kw}%")

                    ->orWhereHas('barang', function ($b) use ($kw, $digitsOnly) {

                        $b->where('nama_barang', 'like', "%{$kw}%")

                            ->orWhereHas('ruang', function ($r) use ($kw) {
                                $r->where('nama_ruangan', 'like', "%{$kw}%");
                            });

                        if (stripos($kw, 'brg-') !== false && $digitsOnly !== '') {
                            $b->orWhere('id_barang', (int) $digitsOnly);
                        }
                    });
            });
        }

        // Pagination
        $perPage = (int) $request->query('per_page', 10);

        if (!in_array($perPage, [5, 10, 25, 50], true)) {
            $perPage = 10;
        }

        $peminjamans = $query
            ->orderBy('id_peminjaman', 'asc')
            ->paginate($perPage)
            ->withQueryString();

        // Jumlah data berdasarkan status
        $counts = [
            'semua' => Peminjaman::count(),

            'aktif' => Peminjaman::where('status_peminjaman', 'dipinjam')
                ->whereNull('waktu_pengembalian')
                ->count(),

            'dikembalikan' => Peminjaman::where(function ($q) {
                $q->where('status_peminjaman', 'dikembalikan')
                    ->orWhereNotNull('waktu_pengembalian');
            })->count(),

            'terlambat' => Peminjaman::where('status_peminjaman', 'dipinjam')
                ->whereNull('waktu_pengembalian')
                ->where('waktu_peminjaman', '<', now()->subDays(3))
                ->count(),
        ];

        // Alias agar kode tampilan lama yang menggunakan overdue tetap kompatibel
        $counts['overdue'] = $counts['terlambat'];

        return view(
            'admin.peminjaman.index',
            compact('peminjamans', 'counts', 'tab')
        );
    }


    /**
     * ==========================================
     * FORM TAMBAH PEMINJAMAN
     * ==========================================
     */
    public function create()
    {
        // Ambil barang yang masih memiliki stok
        $barangs = Barang::with('ruang')
            ->where('jumlah_barang', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        // Hitung seluruh unit barang tersedia
        $totalTersedia = $barangs->sum('jumlah_barang');

        return view(
            'admin.peminjaman.create',
            compact('barangs', 'totalTersedia')
        );
    }


    /**
     * ==========================================
     * SIMPAN PEMINJAMAN BARU
     * ==========================================
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjam' => 'required|string|max:100',
            'nis' => 'nullable|string|max:30',
            'kelas_jurusan' => 'nullable|string|max:80',
            'id_barang' => 'nullable|exists:barang,id_barang',
            'jumlah_barang' => 'nullable|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'jam_pinjam' => 'nullable|string|max:20',
        ]);

        $jumlah = (int) ($validated['jumlah_barang'] ?? 1);

        $waktuPinjam = Carbon::parse(
            $validated['tanggal_pinjam'] . ' ' .
            ($validated['jam_pinjam'] ?? '09:00')
        );

        DB::transaction(function () use ($validated, $jumlah, $waktuPinjam) {

            // Pastikan stok masih tersedia sebelum dikurangi
            if (!empty($validated['id_barang'])) {

                $barang = Barang::where(
                    'id_barang',
                    $validated['id_barang']
                )->lockForUpdate()->first();

                if (!$barang) {
                    throw new \RuntimeException('Barang tidak ditemukan.');
                }

                if ((int) $barang->jumlah_barang < $jumlah) {
                    throw new \RuntimeException(
                        'Stok barang tidak mencukupi untuk jumlah peminjaman tersebut.'
                    );
                }

                // Kurangi stok barang
                $barang->decrement('jumlah_barang', $jumlah);
            }

            // Simpan peminjaman dengan status otomatis
            Peminjaman::create([
                'nama_peminjam' => $validated['peminjam'],
                'nis' => $validated['nis'] ?? null,
                'kelas_jurusan' => $validated['kelas_jurusan'] ?? null,
                'id_barang' => $validated['id_barang'] ?? null,
                'jumlah_barang' => $jumlah,

                // Status hanya boleh dipinjam atau dikembalikan
                'status_peminjaman' => 'dipinjam',

                'waktu_peminjaman' => $waktuPinjam,
                'waktu_pengembalian' => null,
            ]);
        });

        return redirect()
            ->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil disimpan.');
    }


    /**
     * ==========================================
     * PROSES PENGEMBALIAN BARANG
     * ==========================================
     */
    public function kembalikan(Peminjaman $peminjaman)
    {
        $infoDenda = [
            'hari' => 0,
            'denda' => 0,
        ];

        DB::transaction(function () use ($peminjaman, &$infoDenda) {

            // Ambil ulang data dengan lock agar tidak diproses dua kali
            $data = Peminjaman::where(
                'id_peminjaman',
                $peminjaman->id_peminjaman
            )->lockForUpdate()->firstOrFail();

            // Jangan proses jika sudah dikembalikan
            if (
                $data->status_peminjaman === 'dikembalikan' ||
                !is_null($data->waktu_pengembalian)
            ) {
                return;
            }

            $waktuKembali = now();

            // Hitung denda
            $infoDenda = $data->hitungDenda(
                $waktuKembali,
                3,
                10000
            );

            $updateData = [
                'status_peminjaman' => 'dikembalikan',
                'waktu_pengembalian' => $waktuKembali,
            ];

            // Simpan informasi denda jika kolom tersedia
            if (Schema::hasColumn('peminjaman', 'hari_terlambat')) {
                $updateData['hari_terlambat'] = $infoDenda['hari'];
            }

            if (Schema::hasColumn('peminjaman', 'denda')) {
                $updateData['denda'] = $infoDenda['denda'];
            }

            $data->update($updateData);

            // Kembalikan stok barang
            if (!empty($data->id_barang)) {

                $barang = Barang::where(
                    'id_barang',
                    $data->id_barang
                )->lockForUpdate()->first();

                if ($barang) {
                    $barang->increment(
                        'jumlah_barang',
                        (int) $data->jumlah_barang
                    );
                }
            }
        });

        $pesan = 'Barang berhasil ditandai sebagai dikembalikan.';

        if ($infoDenda['denda'] > 0) {
            $pesan .= ' Terlambat ' .
                $infoDenda['hari'] .
                ' hari — Denda: Rp ' .
                number_format($infoDenda['denda'], 0, ',', '.') .
                '.';
        }

        return back()->with('success', $pesan);
    }


    /**
     * ==========================================
     * HAPUS DATA PEMINJAMAN
     * ==========================================
     */
    public function destroy(Peminjaman $peminjaman)
    {
        // Hanya data yang sudah dikembalikan boleh dihapus
        if (
            $peminjaman->status_peminjaman !== 'dikembalikan' &&
            is_null($peminjaman->waktu_pengembalian)
        ) {
            return back()->with(
                'error',
                'Data peminjaman yang masih aktif tidak dapat dihapus.'
            );
        }

        $peminjaman->delete();

        return redirect()
            ->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
