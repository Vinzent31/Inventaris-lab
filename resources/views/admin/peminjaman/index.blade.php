<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Manajemen Peminjaman - Inventaris Sekolah</title>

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
        }

        .btn-admin-badge:hover {
            background: #1e40af;
            color: #ffffff;
        }

        /* CONTAINER */
        .page-wrapper {
            max-width: 1180px;
            margin: 22px auto 40px;
            padding: 0 20px;
        }

        /* HEADER BANNER */
        .module-banner {
            background: linear-gradient(95deg, #f8fbff 0%, #f1f6ff 65%, #e2ecff 100%);
            border: 1px solid #dbeafe;
            border-radius: 16px;
            padding: 22px 24px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 16px;
        }

        .module-badge {
            display: inline-block;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #1d4ed8;
            background: #ffffff;
            border: 1px solid #bfdbfe;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .module-title {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 6px;
            letter-spacing: -0.3px;
        }

        .module-sub {
            font-size: 12px;
            color: #475569;
            margin: 0;
            max-width: 560px;
            line-height: 1.5;
        }

        .banner-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 195px;
        }

        .btn-ajukan-primary {
            background: #1d4ed8;
            color: #ffffff;
            border: 0;
            font-size: 11.5px;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(29, 78, 216, 0.22);
        }

        .btn-ajukan-primary:hover {
            background: #1e40af;
        }

        .btn-banner-light {
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #cbd5e1;
            font-size: 11.5px;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
        }

        .btn-banner-light:hover {
            background: #f8fafc;
        }

        /* FILTER & TABS PANEL */
        .control-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 14px 16px;
            margin-bottom: 16px;
        }

        .tabs-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .status-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .tab-btn {
            border: 1px solid transparent;
            background: #f8fafc;
            color: #475569;
            font-size: 11.5px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            transition: .15s;
        }

        .tab-btn.active {
            background: #0f172a;
            color: #ffffff;
        }

        .tab-count {
            font-size: 10px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
        }

        .tab-btn:not(.active) .tab-count {
            background: #e2e8f0;
            color: #334155;
        }

        .tab-count.warn-num {
            background: #fef3c7;
            color: #b45309;
        }

        .tab-count.blue-num {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .tab-count.red-num {
            background: #fee2e2;
            color: #dc2626;
        }

        .filter-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-box-sm {
            flex: 1;
            min-width: 240px;
            position: relative;
        }

        .search-box-sm i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 11.5px;
        }

        .search-box-sm input {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 7px 12px 7px 32px;
            font-size: 11.5px;
            outline: none;
        }

        .filter-ctrl {
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 7px 11px;
            font-size: 11.5px;
            color: #334155;
            background: #ffffff;
            outline: none;
        }

        /* TABLE CARD */
        .table-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        }

        .loan-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 840px;
        }

        .loan-table thead {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .loan-table th {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: #64748b;
            text-transform: uppercase;
            padding: 11px 14px;
            text-align: left;
        }

        .loan-table td {
            padding: 13px 14px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            font-size: 11.5px;
        }

        .loan-table tr.row-overdue {
            background: #fffafb;
        }

        .loan-table tbody tr:hover {
            background: #f8fbff;
        }

        .avatar-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 10.5px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .avatar-circle.dark {
            background: #0f172a;
            color: #ffffff;
        }

        .aset-tag {
            display: inline-block;
            font-size: 9.5px;
            font-weight: 700;
            color: #334155;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 1px 6px;
            border-radius: 5px;
            margin-bottom: 3px;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 10px;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .st-terlambat {
            background: #fef2f2;
            color: #dc2626;
        }

        .st-dipinjam {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .st-menunggu {
            background: #f1f5f9;
            color: #475569;
        }

        .st-selesai {
            background: #ecfdf5;
            color: #059669;
        }

        .btn-approve {
            background: #1d4ed8;
            color: #ffffff;
            border: 0;
            font-size: 10.5px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 7px;
            cursor: pointer;
        }

        .btn-icon-sq {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            width: 28px;
            height: 28px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            cursor: pointer;
        }

        .btn-icon-sq:hover {
            border-color: #93c5fd;
            color: #1d4ed8;
        }

        .btn-icon-sq.primary-fill {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        .table-footer-bar {
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 11px;
            color: #64748b;
            flex-wrap: wrap;
        }

        .pg-btn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 7px;
            cursor: pointer;
        }

        .pg-btn.active {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        @media (max-width: 900px) {
            .module-banner {
                flex-direction: column;
            }
            .banner-actions {
                width: 100%;
                flex-direction: row;
                flex-wrap: wrap;
            }
            .nav-links {
                display: none;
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
                <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('admin.ruangan.index') }}">Data Barang</a></li>
                <li><a href="#" class="active">Data Peminjaman</a></li>
                <li><a href="{{ route('admin.ruangan.index') }}">Data Pengembalian</a></li>
            </ul>

            <a href="{{ route('admin.dashboard') }}" class="btn-admin-badge">
                <i class="fa-solid fa-right-to-bracket"></i> Dashboard Admin
            </a>
        </div>
    </nav>

    @php
        $loans = session('riwayat_peminjaman');
        if (!is_array($loans) || empty($loans)) {
            $loans = [
                [
                    'id' => 1, 'inisial' => 'DD', 'dark_avatar' => true,
                    'peminjam' => 'Dinda Dwi', 'identitas' => '2108561045 • Teknik Informatika',
                    'kode_aset' => 'LAB-NB-014', 'nama_aset' => 'Dell Precision 5570 Mobile Workstation',
                    'detail_aset' => 'SN: 8HG9-Q201-XYZ • 1 Unit', 'kategori' => 'Komputer',
                    'jadwal_top' => 'Terlambat 2 Hari', 'jadwal_top_class' => 'text-danger fw-semibold',
                    'jadwal_mid' => 'Batas: 23 Okt, 17:00', 'jadwal_bot' => 'Denda: Rp10.000',
                    'jadwal_bot_class' => 'text-danger fw-bold', 'status' => 'terlambat',
                    'status_label' => 'Terlambat (Denda)', 'status_class' => 'st-terlambat'
                ],
                [
                    'id' => 2, 'inisial' => 'JS', 'dark_avatar' => false,
                    'peminjam' => 'Juwita Serina', 'identitas' => '2108561023 • Sistem Informasi',
                    'kode_aset' => 'LAB-PC-042', 'nama_aset' => 'iMac 27" 5K Retina (Core i7 / 32GB)',
                    'detail_aset' => 'Meja 04 Lab Multimedia • 1 Unit', 'kategori' => 'Komputer',
                    'jadwal_top' => 'Hari Ini (16:30)', 'jadwal_top_class' => 'text-primary fw-semibold',
                    'jadwal_mid' => 'Durasi: 1 Hari Kerja', 'jadwal_bot' => 'Sisa 3 Jam lagi',
                    'jadwal_bot_class' => 'text-success fw-semibold', 'status' => 'aktif',
                    'status_label' => 'Sedang Dipinjam', 'status_class' => 'st-dipinjam'
                ],
                [
                    'id' => 3, 'inisial' => 'WN', 'dark_avatar' => false,
                    'peminjam' => 'Wasilatun Nasiha', 'identitas' => '2208561088 • Teknologi Informasi',
                    'kode_aset' => 'LAB-TAB-008', 'nama_aset' => 'Wacom Intuos Pro L Pen Tablet',
                    'detail_aset' => 'Aksesoris Meja Digital • 1 Unit', 'kategori' => 'Peripheral',
                    'jadwal_top' => '3 Hari (Mulai 25 Okt)', 'jadwal_top_class' => 'text-dark fw-semibold',
                    'jadwal_mid' => 'Batas: 28 Okt 2024', 'jadwal_bot' => 'Estimasi pengembalian',
                    'jadwal_bot_class' => 'text-muted', 'status' => 'menunggu',
                    'status_label' => 'Menunggu Approval', 'status_class' => 'st-menunggu'
                ],
                [
                    'id' => 4, 'inisial' => 'RA', 'dark_avatar' => false,
                    'peminjam' => 'Rasti Amalia', 'identitas' => '2008561094 • Ilmu Komputer',
                    'kode_aset' => 'LAB-NET-003', 'nama_aset' => 'Cisco Switch Catalyst 2960',
                    'detail_aset' => 'Rak 02 • Kabel Roll Lengkap', 'kategori' => 'Jaringan',
                    'jadwal_top' => 'Tepat Waktu (2 Hari)', 'jadwal_top_class' => 'text-success fw-semibold',
                    'jadwal_mid' => 'Kembali: 24 Okt, 09:10', 'jadwal_bot' => 'Sesuai tanggal',
                    'jadwal_bot_class' => 'text-muted', 'status' => 'selesai',
                    'status_label' => 'Selesai (Baik)', 'status_class' => 'st-selesai'
                ],
                [
                    'id' => 5, 'inisial' => 'NR', 'dark_avatar' => true,
                    'peminjam' => 'Nanda Rezky', 'identitas' => '2108561019 • Teknik Informatika',
                    'kode_aset' => 'LAB-PJ-002', 'nama_aset' => 'Projector Epson EB-2250U 5000 Lumens',
                    'detail_aset' => 'Tas + Kabel HDMI 10m • 1 Set', 'kategori' => 'Multimedia',
                    'jadwal_top' => 'Batas: Besok, 12:00', 'jadwal_top_class' => 'text-dark fw-semibold',
                    'jadwal_mid' => 'Durasi: 2 Hari', 'jadwal_bot' => 'Sisa 24 Jam',
                    'jadwal_bot_class' => 'text-primary fw-semibold', 'status' => 'aktif',
                    'status_label' => 'Sedang Dipinjam', 'status_class' => 'st-dipinjam'
                ],
            ];
        }
    @endphp

    <div class="page-wrapper">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
                <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- HEADER MODUL --}}
        <div class="module-banner">
            <div>
                <div class="module-badge">MODUL SIRKULASI V2</div>
                <h1 class="module-title">Manajemen Peminjaman Inventaris Lab</h1>
                <p class="module-sub">
                    Kelola permohonan peminjaman, pantau unit yang sedang digunakan siswa &amp; guru, serta verifikasi kelengkapan kondisi fisik saat pengembalian alat.
                </p>
            </div>

            <div class="banner-actions">
                <button type="button" class="btn-ajukan-primary" data-bs-toggle="modal" data-bs-target="#modalAjukanPinjam">
                    <i class="fa-solid fa-circle-plus"></i> + Ajukan Peminjaman Baru
                </button>
                <button type="button" class="btn-banner-light" onclick="document.getElementById('searchLoanInput').focus()">
                    <i class="fa-solid fa-qrcode"></i> Scan Barcode / QR Alat
                </button>
                <button type="button" class="btn-banner-light" id="btnEksporPinjam">
                    <i class="fa-solid fa-arrow-up-from-bracket"></i> Ekspor Laporan
                </button>
            </div>
        </div>

        {{-- TABS & FILTER --}}
        <div class="control-card">
            <div class="tabs-row">
                <div class="status-tabs" id="statusTabs">
                    <button type="button" class="tab-btn active" data-tab="semua">
                        Semua Peminjaman <span class="tab-count">47</span>
                    </button>
                    <button type="button" class="tab-btn" data-tab="menunggu">
                        Menunggu Persetujuan <span class="tab-count warn-num">6</span>
                    </button>
                    <button type="button" class="tab-btn" data-tab="aktif">
                        Aktif Dipinjam <span class="tab-count blue-num">38</span>
                    </button>
                    <button type="button" class="tab-btn" data-tab="terlambat">
                        Overdue / Terlambat <span class="tab-count red-num">3</span>
                    </button>
                </div>

                <div class="d-flex align-items-center gap-1 text-muted small">
                    <span>Tampilan:</span>
                    <button type="button" class="btn-icon-sq primary-fill" title="Tampilan Tabel">
                        <i class="fa-solid fa-list"></i>
                    </button>
                    <button type="button" class="btn-icon-sq" title="Tampilan Ringkas">
                        <i class="fa-solid fa-border-all"></i>
                    </button>
                </div>
            </div>

            <div class="filter-row">
                <div class="search-box-sm">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="searchLoanInput" placeholder="Cari nama peminjam, NIS/NIP, kode aset, atau nama alat...">
                </div>

                <select id="filterKatLoan" class="filter-ctrl">
                    <option value="">Kategori: Semua Alat Lab</option>
                    <option value="Komputer">Komputer</option>
                    <option value="Jaringan">Jaringan</option>
                    <option value="Multimedia">Multimedia</option>
                    <option value="Peripheral">Peripheral</option>
                </select>

                <select id="filterStatLoan" class="filter-ctrl">
                    <option value="">Status: Semua</option>
                    <option value="terlambat">Terlambat (Denda)</option>
                    <option value="aktif">Sedang Dipinjam</option>
                    <option value="menunggu">Menunggu Approval</option>
                    <option value="selesai">Selesai (Baik)</option>
                </select>

                <select id="filterWaktuLoan" class="filter-ctrl">
                    <option value="">Rentang Waktu</option>
                    <option value="hari_ini">Hari Ini</option>
                    <option value="minggu_ini">Minggu Ini</option>
                    <option value="bulan_ini">Bulan Ini</option>
                </select>
            </div>
        </div>

        {{-- TABEL PEMINJAMAN --}}
        <div class="table-card">
            <div class="table-responsive">
                <table class="loan-table">
                    <thead>
                        <tr>
                            <th style="width: 36px;"><input type="checkbox" id="checkAllLoans"></th>
                            <th>KODE &amp; MAHASISWA</th>
                            <th>ASET INVENTARIS</th>
                            <th>JADWAL &amp; DURASI</th>
                            <th>STATUS PEMINJAMAN</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="loanTableBody">
                        @foreach($loans as $loan)
                            @php
                                $st = $loan['status'] ?? 'aktif';
                                $searchBlob = strtolower(
                                    ($loan['peminjam'] ?? '') . ' ' .
                                    ($loan['identitas'] ?? '') . ' ' .
                                    ($loan['kode_aset'] ?? '') . ' ' .
                                    ($loan['nama_aset'] ?? '') . ' ' .
                                    ($loan['detail_aset'] ?? '')
                                );
                            @endphp
                            <tr class="{{ $st === 'terlambat' ? 'row-overdue' : '' }}"
                                data-status="{{ $st }}"
                                data-kategori="{{ $loan['kategori'] ?? '' }}"
                                data-search="{{ $searchBlob }}">
                                <td><input type="checkbox" class="loan-check"></td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-circle {{ !empty($loan['dark_avatar']) ? 'dark' : '' }}">
                                            {{ $loan['inisial'] ?? 'PM' }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $loan['peminjam'] }}</div>
                                            <div class="text-muted" style="font-size: 10px;">{{ $loan['identitas'] ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="aset-tag">{{ $loan['kode_aset'] }}</div>
                                    <div class="fw-bold text-dark">{{ $loan['nama_aset'] }}</div>
                                    <div class="text-muted" style="font-size: 10px;">{{ $loan['detail_aset'] ?? '' }}</div>
                                </td>

                                <td>
                                    <div class="{{ $loan['jadwal_top_class'] ?? 'fw-semibold' }}" style="font-size: 10.5px;">
                                        @if($st === 'terlambat')
                                            <i class="fa-regular fa-clock me-1"></i>
                                        @elseif($st === 'aktif' && str_contains($loan['jadwal_top'] ?? '', 'Hari Ini'))
                                            <i class="fa-regular fa-clock me-1"></i>
                                        @endif
                                        {{ $loan['jadwal_top'] ?? '' }}
                                    </div>
                                    <div class="text-muted" style="font-size: 10px;">{{ $loan['jadwal_mid'] ?? '' }}</div>
                                    <div class="{{ $loan['jadwal_bot_class'] ?? 'text-muted' }}" style="font-size: 10px;">
                                        {{ $loan['jadwal_bot'] ?? '' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="badge-status {{ $loan['status_class'] ?? 'st-dipinjam' }}">
                                        <span style="width:5px;height:5px;border-radius:50%;background:currentColor;"></span>
                                        {{ $loan['status_label'] ?? 'Sedang Dipinjam' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        @if($st === 'menunggu')
                                            <button type="button" class="btn-approve btn-setujui-loan" data-nama="{{ $loan['peminjam'] }}">
                                                <i class="fa-solid fa-check me-1"></i> Setujui
                                            </button>
                                            <button type="button" class="btn-icon-sq text-danger" title="Tolak">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        @elseif($st === 'selesai')
                                            <button type="button" class="btn-icon-sq" title="Cetak Bukti" onclick="window.print()">
                                                <i class="fa-solid fa-print"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn-icon-sq" title="Riwayat / Detail">
                                                <i class="fa-solid fa-clock-rotate-left"></i>
                                            </button>
                                            <button type="button" class="btn-icon-sq primary-fill btn-kembali-loan"
                                                    title="Tandai Dikembalikan"
                                                    data-kode="{{ $loan['kode_aset'] }}">
                                                <i class="fa-solid fa-box-archive"></i>
                                            </button>
                                        @endif
                                        <button type="button" class="btn-icon-sq border-0" title="Opsi Lainnya">
                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-footer-bar">
                <div>
                    Menampilkan <strong id="loanShownCount">1 - {{ count($loans) }}</strong> dari <strong>128</strong> total transaksi
                    <span class="ms-3">
                        Baris per halaman:
                        <select class="filter-ctrl py-1 px-2 ms-1">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </span>
                </div>

                <div class="d-flex align-items-center gap-1">
                    <button type="button" class="pg-btn">|&lt;</button>
                    <button type="button" class="pg-btn">&lt;</button>
                    <button type="button" class="pg-btn active">1</button>
                    <button type="button" class="pg-btn">2</button>
                    <button type="button" class="pg-btn">3</button>
                    <span class="px-1">...</span>
                    <button type="button" class="pg-btn">13</button>
                    <button type="button" class="pg-btn">&gt;</button>
                    <button type="button" class="pg-btn">&gt;|</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL AJUKAN PEMINJAMAN BARU --}}
    <div class="modal fade" id="modalAjukanPinjam" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.peminjaman.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Ajukan Peminjaman Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body small">
                    <div class="mb-2">
                        <label class="form-label">Nama Peminjam</label>
                        <input type="text" name="peminjam" class="form-control form-control-sm" placeholder="Nama lengkap & NIM/NIP" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kode / Nama Aset</label>
                        <input type="text" name="kode_aset" class="form-control form-control-sm" placeholder="Contoh: LAB-NB-014" required>
                        <input type="hidden" name="aset_id" value="1">
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Kembali</label>
                            <input type="date" name="tanggal_kembali" class="form-control form-control-sm" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Peminjaman</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            let activeTab = 'semua';
            const tabBtns     = document.querySelectorAll('#statusTabs .tab-btn');
            const searchLoan  = document.getElementById('searchLoanInput');
            const katLoan     = document.getElementById('filterKatLoan');
            const statLoan    = document.getElementById('filterStatLoan');
            const rows        = Array.from(document.querySelectorAll('#loanTableBody tr'));
            const shownCount  = document.getElementById('loanShownCount');

            function filterLoans() {
                const q   = (searchLoan.value || '').toLowerCase().trim();
                const kat = katLoan.value;
                const stDrop = statLoan.value;

                let visible = 0;
                rows.forEach(tr => {
                    const rowSt  = tr.dataset.status || '';
                    const rowKat = tr.dataset.kategori || '';
                    const rowTxt = tr.dataset.search || '';

                    const matchTab  = (activeTab === 'semua') || (rowSt === activeTab);
                    const matchDrop = !stDrop || (rowSt === stDrop);
                    const matchKat  = !kat || (rowKat === kat);
                    const matchQ    = !q || rowTxt.includes(q);

                    const ok = matchTab && matchDrop && matchKat && matchQ;
                    tr.style.display = ok ? '' : 'none';
                    if (ok) visible++;
                });

                if (shownCount) {
                    shownCount.textContent = visible > 0 ? `1 - ${visible}` : '0';
                }
            }

            tabBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    tabBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    activeTab = this.dataset.tab;
                    filterLoans();
                });
            });

            [searchLoan, katLoan, statLoan].forEach(el => {
                if (el) el.addEventListener('input', filterLoans);
                if (el) el.addEventListener('change', filterLoans);
            });

            document.querySelectorAll('.btn-setujui-loan').forEach(btn => {
                btn.addEventListener('click', function () {
                    const tr = this.closest('tr');
                    tr.dataset.status = 'aktif';
                    const badge = tr.querySelector('.badge-status');
                    if (badge) {
                        badge.className = 'badge-status st-dipinjam';
                        badge.innerHTML = '<span style="width:5px;height:5px;border-radius:50%;background:currentColor;"></span> Sedang Dipinjam';
                    }
                    filterLoans();
                });
            });

            document.querySelectorAll('.btn-kembali-loan').forEach(btn => {
                btn.addEventListener('click', function () {
                    const tr = this.closest('tr');
                    tr.dataset.status = 'selesai';
                    tr.classList.remove('row-overdue');
                    const badge = tr.querySelector('.badge-status');
                    if (badge) {
                        badge.className = 'badge-status st-selesai';
                        badge.innerHTML = '<span style="width:5px;height:5px;border-radius:50%;background:currentColor;"></span> Selesai (Baik)';
                    }
                    filterLoans();
                });
            });

            const checkAll = document.getElementById('checkAllLoans');
            if (checkAll) {
                checkAll.addEventListener('change', function () {
                    document.querySelectorAll('.loan-check').forEach(c => c.checked = this.checked);
                });
            }

            const exportBtn = document.getElementById('btnEksporPinjam');
            if (exportBtn) {
                exportBtn.addEventListener('click', function () {
                    const csv = ['Peminjam,Kode Aset,Nama Aset,Status'];
                    rows.forEach(tr => {
                        if (tr.style.display === 'none') return;
                        const nama = tr.querySelector('.fw-bold.text-dark')?.textContent.trim() || '';
                        const kode = tr.querySelector('.aset-tag')?.textContent.trim() || '';
                        const alat = tr.querySelectorAll('.fw-bold.text-dark')[1]?.textContent.trim() || '';
                        const st   = tr.querySelector('.badge-status')?.textContent.trim() || '';
                        csv.push(`"${nama}","${kode}","${alat}","${st}"`);
                    });
                    const blob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
                    const a = document.createElement('a');
                    a.href = URL.createObjectURL(blob);
                    a.download = 'data-peminjaman-lab.csv';
                    a.click();
                });
            }
        })();
    </script>
</body>
</html>