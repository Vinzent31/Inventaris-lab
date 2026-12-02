<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with('barang.ruang');

        $tab = $request->query('tab', 'semua');
        if ($tab === 'menunggu') {
            $query->where('status_peminjaman', 'menunggu_approval')
                ->whereNull('waktu_pengembalian');
        } elseif ($tab === 'aktif') {
            $query->whereNull('waktu_pengembalian')
                ->where(function ($q) {
                    $q->whereNull('status_peminjaman')
                        ->orWhere('status_peminjaman', 'dipinjam');
                });
        } elseif ($tab === 'terlambat') {
            $query->whereNull('waktu_pengembalian')
                ->where(function ($q) {
                    $q->whereNull('status_peminjaman')
                        ->orWhere('status_peminjaman', 'dipinjam');
                })
                ->where('waktu_peminjaman', '<', now()->subDays(3));
        }

        if ($request->filled('status')) {
            $statusFilter = strtolower(trim((string) $request->status));

            if (in_array($statusFilter, ['selesai', 'dikembalikan'], true)) {
                $query->where(function ($q) {
                    $q->whereNotNull('waktu_pengembalian')
                    ->orWhere('status_peminjaman', 'dikembalikan');
                });
            } elseif (in_array($statusFilter, ['menunggu approval', 'menunggu_approval', 'menunggu persetujuan'], true)) {
                $query->where('status_peminjaman', 'menunggu_approval')
                    ->whereNull('waktu_pengembalian');
            } elseif (in_array($statusFilter, ['ditolak'], true)) {
                $query->where('status_peminjaman', 'ditolak');
            } elseif (in_array($statusFilter, ['sedang dipinjam', 'dipinjam', 'aktif'], true)) {
                $query->whereNull('waktu_pengembalian')
                    ->where(function ($q) {
                        $q->whereNull('status_peminjaman')
                            ->orWhere('status_peminjaman', 'dipinjam');
                    });
            } elseif ($statusFilter === 'terlambat') {
                $query->whereNull('waktu_pengembalian')
                    ->where(function ($q) {
                        $q->whereNull('status_peminjaman')
                            ->orWhere('status_peminjaman', 'dipinjam');
                    })
                    ->where('waktu_peminjaman', '<', now()->subDays(3));
            }
        }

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

        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [5, 10, 25, 50], true)) {
            $perPage = 10;
        }

        $peminjamans = $query->orderBy('id_peminjaman', 'asc')
        ->paginate($perPage)
        ->withQueryString();

        $counts = [
            'semua'    => Peminjaman::count(),
            'menunggu' => Peminjaman::where('status_peminjaman', 'menunggu_approval')
                ->whereNull('waktu_pengembalian')
                ->count(),
            'aktif'    => Peminjaman::whereNull('waktu_pengembalian')
                ->where(function ($q) {
                    $q->whereNull('status_peminjaman')
                    ->orWhere('status_peminjaman', 'dipinjam');
                })
                ->count(),
            'overdue'  => Peminjaman::whereNull('waktu_pengembalian')
                ->where(function ($q) {
                    $q->whereNull('status_peminjaman')
                    ->orWhere('status_peminjaman', 'dipinjam');
                })
                ->where('waktu_peminjaman', '<', now()->subDays(3))
                ->count(),
        ];
        $counts['terlambat'] = $counts['overdue'];

        return view('admin.peminjaman.index', compact('peminjamans', 'counts', 'tab'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjam'        => 'required|string|max:100',
            'nis'             => 'nullable|string|max:30',
            'kelas_jurusan'   => 'nullable|string|max:80',
            'id_barang'       => 'nullable|exists:barang,id_barang',
            'jumlah_barang'   => 'nullable|integer|min:1',
            'tanggal_pinjam'  => 'required|date',
            'jam_pinjam'      => 'nullable|string|max:20',
            'status_awal'     => [
                'nullable',
                'string',
                Rule::in([
                    'Dipinjam',
                    'dipinjam',
                    'Menunggu Persetujuan',
                    'Menunggu Approval',
                    'menunggu_approval',
                ]),
            ],
        ]);

        $rawStatus = strtolower(trim((string) ($validated['status_awal'] ?? 'dipinjam')));
        $isMenungguApproval = in_array($rawStatus, [
            'menunggu persetujuan',
            'menunggu approval',
            'menunggu_approval',
        ], true);

        $statusAwal = $isMenungguApproval ? 'menunggu_approval' : 'dipinjam';
        $jumlah = (int) ($validated['jumlah_barang'] ?? 1);
        $waktuPinjam = Carbon::parse($validated['tanggal_pinjam'] . ' ' . ($validated['jam_pinjam'] ?? '09:00'));

        DB::transaction(function () use ($validated, $jumlah, $waktuPinjam, $statusAwal) {
            Peminjaman::create([
                'nama_peminjam'      => $validated['peminjam'],
                'nis'                => $validated['nis'] ?? null,
                'kelas_jurusan'      => $validated['kelas_jurusan'] ?? null,
                'id_barang'          => $validated['id_barang'] ?? null,
                'jumlah_barang'      => $jumlah,
                'status_peminjaman'  => $statusAwal,
                'waktu_peminjaman'   => $waktuPinjam,
                'waktu_pengembalian' => null,
            ]);

            // Kurangi stok langsung hanya jika status awal langsung "dipinjam"
            if ($statusAwal === 'dipinjam' && !empty($validated['id_barang'])) {
                $barang = Barang::where('id_barang', $validated['id_barang'])->lockForUpdate()->first();
                if ($barang) {
                    $sisa = max(0, (int) $barang->jumlah_barang - $jumlah);
                    $barang->update(['jumlah_barang' => $sisa]);
                }
            }
        });

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil disimpan ke database.');
    }

    public function approve(Peminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {
            if ($peminjaman->status_peminjaman === 'menunggu_approval') {
                $peminjaman->update([
                    'status_peminjaman' => 'dipinjam',
                ]);

                if (!empty($peminjaman->id_barang)) {
                    $barang = Barang::where('id_barang', $peminjaman->id_barang)->lockForUpdate()->first();
                    if ($barang) {
                        $sisa = max(0, (int) $barang->jumlah_barang - (int) $peminjaman->jumlah_barang);
                        $barang->update(['jumlah_barang' => $sisa]);
                    }
                }
            }
        });

        return back()->with('success', 'Peminjaman berhasil disetujui (Approval).');
    }

    public function tolak(Peminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {
            if ($peminjaman->status_peminjaman === 'menunggu_approval') {
                $peminjaman->update([
                    'status_peminjaman' => 'ditolak',
                ]);
            }
        });

        return back()->with('success', 'Peminjaman telah ditolak.');
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        $infoDenda = ['hari' => 0, 'denda' => 0];

        DB::transaction(function () use ($peminjaman, &$infoDenda) {
            if (is_null($peminjaman->waktu_pengembalian) && $peminjaman->status_peminjaman !== 'menunggu_approval') {
                $waktuKembali = now();
                $infoDenda    = $peminjaman->hitungDenda($waktuKembali, 3, 10000);

                $updateData = [
                    'status_peminjaman'  => 'dikembalikan',
                    'waktu_pengembalian' => $waktuKembali,
                ];

                if (\Illuminate\Support\Facades\Schema::hasColumn('peminjaman', 'hari_terlambat')) {
                    $updateData['hari_terlambat'] = $infoDenda['hari'];
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('peminjaman', 'denda')) {
                    $updateData['denda'] = $infoDenda['denda'];
                }

                $peminjaman->update($updateData);

                if (!empty($peminjaman->id_barang)) {
                    $barang = Barang::where('id_barang', $peminjaman->id_barang)->lockForUpdate()->first();
                    if ($barang) {
                        $barang->increment('jumlah_barang', (int) $peminjaman->jumlah_barang);
                    }
                }
            }
        });

        $pesan = 'Barang telah ditandai dikembalikan.';
        if ($infoDenda['denda'] > 0) {
            $pesan .= ' Terlambat ' . $infoDenda['hari'] . ' hari — Denda: Rp ' . number_format($infoDenda['denda'], 0, ',', '.') . '.';
        }

        return back()->with('success', $pesan);
    }
}