<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - Inventaris Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #e9f2fb;
            color: #0f172a;
        }

        /* TOP NAVBAR */
        .top-nav {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 32px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);
        }

        .brand-title {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.3px;
            color: #0f172a;
            line-height: 1.15;
        }

        .brand-title span {
            color: #2563eb;
        }

        .brand-sub {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: #64748b;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            padding: 6px 0;
            transition: .2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #1d4ed8;
            font-weight: 600;
        }

        .btn-admin-badge {
            background: #1d4ed8;
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 10px rgba(29, 78, 216, 0.22);
            transition: .2s;
        }

        .btn-admin-badge:hover {
            background: #1e40af;
            color: #ffffff;
        }

        /* MAIN CONTAINER */
        .page-wrapper {
            max-width: 1180px;
            margin: 24px auto 40px;
            padding: 0 20px;
        }

        /* HERO BANNER */
        .hero-card {
            background: linear-gradient(95deg, #f8fbff 0%, #eff6ff 62%, #dbeafe 100%);
            border: 1px solid #dbeafe;
            border-radius: 18px;
            padding: 26px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .status-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }

        .status-pill {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.4px;
            padding: 5px 11px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .dot-green {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #16a34a;
            display: inline-block;
        }

        .hero-title {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 8px;
            letter-spacing: -0.4px;
        }

        .hero-sub {
            font-size: 12.5px;
            color: #475569;
            margin: 0;
            line-height: 1.5;
        }

        .condition-box {
            background: #ffffff;
            border: 1px solid #dbeafe;
            border-radius: 14px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 245px;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.08);
        }

        .condition-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .condition-label {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #64748b;
            text-transform: uppercase;
        }

        .condition-val {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.15;
        }

        .condition-meta {
            font-size: 10.5px;
            color: #64748b;
        }

        /* SECTION TITLE */
        .section-kicker {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.7px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        /* AKSI CEPAT (5 KOLOM) */
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        .action-tile {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            transition: .2s;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .action-tile:hover {
            transform: translateY(-2px);
            border-color: #93c5fd;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.08);
        }

        .action-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .action-title {
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }

        .action-desc {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
            line-height: 1.25;
        }

        /* KPI CARDS (4 KOLOM) */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        }

        .kpi-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 12px;
        }

        .kpi-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .kpi-number {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }

        .kpi-number.danger {
            color: #dc2626;
        }

        .kpi-number span {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }

        .kpi-badge-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .kpi-badge-icon.green {
            background: #ecfdf5;
            color: #059669;
        }

        .kpi-badge-icon.red {
            background: #fef2f2;
            color: #dc2626;
        }

        .kpi-subbox {
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 10px;
            padding: 8px 10px;
            font-size: 10.5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
            margin-bottom: 10px;
        }

        .kpi-progress {
            height: 4px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }

        .kpi-progress-bar {
            height: 100%;
            border-radius: 999px;
        }

        @media (max-width: 1024px) {
            .quick-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .kpi-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .nav-links {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .hero-card {
                flex-direction: column;
                align-items: flex-start;
            }
            .condition-box {
                width: 100%;
            }
            .quick-grid,
            .kpi-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    {{-- TOP NAVBAR --}}
    <nav class="top-nav">
        <div class="container-fluid px-0 d-flex justify-content-between align-items-center" style="max-width: 1180px; margin: 0 auto;">
            <a href="{{ route('admin.dashboard') }}" class="brand-wrap">
                <div class="brand-box">
                    <i class="fa-solid fa-cube"></i>
                </div>
                <div>
                    <div class="brand-title">INVENTARIS <span>SEKOLAH</span></div>
                    <div class="brand-sub">SISTEM INVENTARIS TERINTEGRASI</div>
                </div>
            </a>

            <ul class="nav-links">
                <li><a href="{{ url('/') }}">Login</a></li>
                <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                <li><a href="{{ route('admin.ruangan.index') }}" class="{{ request()->routeIs('admin.ruangan.*') ? 'active' : '' }}">Data Barang</a></li>
                <li><a href="#" data-bs-toggle="modal" data-bs-target="#modalCatatPeminjaman">Data Peminjaman</a></li>
                <li><a href="{{ route('admin.ruangan.index') }}">Data Pengembalian</a></li>
            </ul>

            <a href="{{ route('admin.ruangan.index') }}" class="btn-admin-badge">
                <i class="fa-solid fa-right-to-bracket"></i> Dashboard Admin
            </a>
        </div>
    </nav>

    <div class="page-wrapper">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
                <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @php
            $totalVal      = $totalBarang ?? 1240;
            $tersediaVal   = $barangTersedia ?? 1185;
            $dipinjamVal   = $barangDipinjam ?? 182;
            $bermasalahVal = $barangBermasalah ?? 53;

            $baikCount     = max($totalVal - $bermasalahVal, 0);
            $kondisiPersen = $totalVal > 0 ? number_format(($baikCount / $totalVal) * 100, 1) : '92.4';
            $tersediaPersen = $totalVal > 0 ? number_format(($tersediaVal / $totalVal) * 100, 1) : '83.4';
            $rusakPersen    = $totalVal > 0 ? number_format(($bermasalahVal / $totalVal) * 100, 1) : '3.8';
        @endphp

        {{-- HERO BANNER --}}
        <div class="hero-card">
            <div>
                <div class="status-pills">
                    <span class="status-pill">
                        <span class="dot-green"></span> SISTEM OPERASIONAL AKTIF
                    </span>
                    <span class="status-pill">
                        <i class="fa-solid fa-desktop"></i> Lab Komputer: Terhubung
                    </span>
                </div>

                <h1 class="hero-title">Selamat Datang kembali, Admin Lab</h1>
                <p class="hero-sub">
                    Selamat Datang kembali, Admin Lab<br>
                    Pantau ketersediaan aset, peminjaman, pengembalian, dan kondisi perangkat laboratorium komputer.
                </p>
            </div>

            <div class="condition-box">
                <div class="condition-icon">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
                <div>
                    <div class="condition-label">KONDISI ASET</div>
                    <div class="condition-val">{{ $kondisiPersen }}%</div>
                    <div class="condition-meta">{{ number_format($baikCount) }} dari {{ number_format($totalVal) }} barang</div>
                </div>
            </div>
        </div>

        {{-- AKSI CEPAT & NAVIGASI TUGAS --}}
        <div class="section-kicker">AKSI CEPAT &amp; NAVIGASI TUGAS</div>

        <div class="quick-grid">
            <button type="button" class="action-tile" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
                <div class="action-icon">
                    <i class="fa-regular fa-square-plus"></i>
                </div>
                <div>
                    <div class="action-title">Tambah Barang</div>
                    <div class="action-desc">Registrasi aset baru</div>
                </div>
            </button>

            <button type="button" class="action-tile" data-bs-toggle="modal" data-bs-target="#modalCatatPeminjaman">
                <div class="action-icon">
                    <i class="fa-solid fa-clipboard-user"></i>
                </div>
                <div>
                    <div class="action-title">Data Peminjama</div>
                    <div class="action-desc">Serah terima alat</div>
                </div>
            </button>

            <a href="{{ route('admin.ruangan.index') }}" class="action-tile">
                <div class="action-icon">
                    <i class="fa-solid fa-box-archive"></i>
                </div>
                <div>
                    <div class="action-title">Pengembalian</div>
                    <div class="action-desc">Cek kelengkapan fisik</div>
                </div>
            </a>

            <a href="{{ route('admin.ruangan.index') }}" class="action-tile">
                <div class="action-icon">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <div>
                    <div class="action-title">Scan QR / Barcode</div>
                    <div class="action-desc">Audit cepat instan</div>
                </div>
            </a>

            <a href="{{ route('admin.ruangan.index') }}" class="action-tile">
                <div class="action-icon">
                    <i class="fa-regular fa-file-lines"></i>
                </div>
                <div>
                    <div class="action-title">Lihat Laporan</div>
                    <div class="action-desc">Ekspor PDF &amp; Excel</div>
                </div>
            </a>
        </div>

        {{-- 4 KARTU STATISTIK UTAMA --}}
        <div class="kpi-grid">
            {{-- TOTAL INVENTARIS --}}
            <div class="kpi-card">
                <div class="kpi-top">
                    <div>
                        <div class="kpi-label">TOTAL INVENTARIS</div>
                        <div class="kpi-number">{{ number_format($totalVal) }} <span>Unit</span></div>
                    </div>
                    <div class="kpi-badge-icon">
                        <i class="fa-solid fa-box"></i>
                    </div>
                </div>
                <div class="kpi-subbox">
                    <span class="text-primary fw-semibold">
                        <i class="fa-regular fa-circle-check me-1"></i> +12 barang baru
                    </span>
                    <span class="text-muted">Bulan ini</span>
                </div>
                <div class="kpi-progress">
                    <div class="kpi-progress-bar" style="width: 78%; background: #2563eb;"></div>
                </div>
            </div>

            {{-- BARANG TERSEDIA --}}
            <div class="kpi-card">
                <div class="kpi-top">
                    <div>
                        <div class="kpi-label">BARANG TERSEDIA</div>
                        <div class="kpi-number">{{ number_format($tersediaVal) }} <span>Unit</span></div>
                    </div>
                    <div class="kpi-badge-icon green">
                        <i class="fa-regular fa-circle-check"></i>
                    </div>
                </div>
                <div class="kpi-subbox">
                    <span class="text-success fw-semibold">
                        <i class="fa-solid fa-check me-1"></i> {{ $tersediaPersen }}% Siap Pakai
                    </span>
                    <span class="text-muted">Di Lab &amp; Gudang</span>
                </div>
                <div class="kpi-progress">
                    <div class="kpi-progress-bar" style="width: {{ min((float) $tersediaPersen, 100) }}%; background: #0d9488;"></div>
                </div>
            </div>

            {{-- SEDANG DIPINJAM --}}
            <div class="kpi-card">
                <div class="kpi-top">
                    <div>
                        <div class="kpi-label">SEDANG DIPINJAM</div>
                        <div class="kpi-number">{{ number_format($dipinjamVal) }} <span>Unit</span></div>
                    </div>
                    <div class="kpi-badge-icon">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                </div>
                <div class="kpi-subbox">
                    <span class="text-primary fw-semibold">
                        <i class="fa-solid fa-users me-1"></i> 24 Mahasiswa/Dosen
                    </span>
                    <span class="text-muted">Sirkulasi aktif</span>
                </div>
                <div class="kpi-progress">
                    <div class="kpi-progress-bar" style="width: 35%; background: #2563eb;"></div>
                </div>
            </div>

            {{-- RUSAK / SERVIS --}}
            <div class="kpi-card">
                <div class="kpi-top">
                    <div>
                        <div class="kpi-label">RUSAK / SERVIS</div>
                        <div class="kpi-number danger">{{ number_format($bermasalahVal) }} <span>Unit</span></div>
                    </div>
                    <div class="kpi-badge-icon red">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                </div>
                <div class="kpi-subbox">
                    <span class="text-danger fw-semibold">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ $bermasalahVal }} Antrean Servis
                    </span>
                    <span class="text-muted">{{ $rusakPersen }}% Total Aset</span>
                </div>
                <div class="kpi-progress">
                    <div class="kpi-progress-bar" style="width: {{ min((float) $rusakPersen * 4, 100) }}%; background: #dc2626;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH BARANG --}}
    <div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.aset.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Barang Inventaris</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body small">
                    <div class="mb-2">
                        <label class="form-label">Ruangan</label>
                        <select name="ruangan_id" class="form-select form-select-sm" required>
                            @foreach(($ruangan ?? []) as $r)
                                <option value="{{ is_array($r) ? $r['id'] : $r->id }}">
                                    {{ is_array($r) ? $r['nama'] : $r->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label">Kode Aset</label>
                            <input type="text" name="kode" class="form-control form-control-sm" placeholder="AST-LAB-099" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Barcode</label>
                            <input type="text" name="barcode" class="form-control form-control-sm" placeholder="Opsional">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Spesifikasi</label>
                        <input type="text" name="spesifikasi" class="form-control form-control-sm">
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select form-select-sm" required>
                                <option value="Komputer">Komputer</option>
                                <option value="Periferal & Display">Periferal &amp; Display</option>
                                <option value="Networking">Networking</option>
                                <option value="Power Supply">Power Supply</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kondisi</label>
                            <select name="kondisi" class="form-select form-select-sm" required>
                                <option value="Baik">Baik</option>
                                <option value="Perlu Servis">Perlu Servis</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select form-select-sm" required>
                                <option value="Tersedia">Tersedia</option>
                                <option value="Dipinjam">Dipinjam</option>
                                <option value="Perawatan">Perawatan</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL CATAT PEMINJAMAN --}}
    <div class="modal fade" id="modalCatatPeminjaman" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.peminjaman.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Catat Peminjaman Barang</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body small">
                    <div class="mb-2">
                        <label class="form-label">Pilih Barang Tersedia</label>
                        <select name="aset_id" class="form-select form-select-sm" required>
                            @foreach(($asetTersedia ?? []) as $item)
                                <option value="{{ is_array($item) ? $item['id'] : $item->id }}">
                                    {{ is_array($item) ? $item['kode'] : $item->kode }} - {{ is_array($item) ? $item['nama'] : $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Peminjam</label>
                        <input type="text" name="peminjam" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rencana Kembali</label>
                            <input type="date" name="tanggal_kembali" class="form-control form-control-sm" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>