<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Data Barang - Inventaris Sekolah</title>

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

        .page-wrapper {
            max-width: 1180px;
            margin: 24px auto 40px;
            padding: 0 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .page-title {
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            letter-spacing: -0.3px;
        }

        .page-sub {
            font-size: 12px;
            color: #64748b;
            margin: 4px 0 0;
        }

        .btn-add-blue {
            background: #2563eb;
            border: 0;
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.22);
        }

        .btn-add-blue:hover {
            background: #1d4ed8;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 16px;
        }

        .summary-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .summary-label {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .summary-num {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }

        .summary-num span {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
        }

        .summary-num.danger {
            color: #dc2626;
        }

        .summary-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .summary-icon.green {
            background: #ecfdf5;
            color: #059669;
        }

        .summary-icon.red {
            background: #fef2f2;
            color: #dc2626;
        }

        .filter-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-select,
        .filter-input {
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 7px 12px;
            font-size: 12px;
            color: #334155;
            background: #ffffff;
            outline: none;
        }

        .table-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        .data-table thead {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .data-table th {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: #64748b;
            text-transform: uppercase;
            padding: 12px 16px;
            text-align: left;
        }

        .data-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            font-size: 12px;
        }

        .data-table tbody tr:hover {
            background: #f8fbff;
        }

        .item-icon-box {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .item-name {
            font-weight: 700;
            color: #0f172a;
            font-size: 12px;
        }

        .pill-kondisi {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 10px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 999px;
            background: #ecfdf5;
            color: #059669;
        }

        .pill-kondisi.warn {
            background: #fffbeb;
            color: #d97706;
        }

        .pill-kondisi.bad {
            background: #fef2f2;
            color: #dc2626;
        }

        .pill-ruang {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 10px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #334155;
        }

        .aksi-btn {
            border: 0;
            background: transparent;
            color: #64748b;
            padding: 4px 6px;
            font-size: 12px;
            cursor: pointer;
        }

        .aksi-btn:hover {
            color: #2563eb;
        }

        .aksi-btn.hapus:hover {
            color: #dc2626;
        }

        .table-bottom {
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 11px;
            color: #64748b;
            flex-wrap: wrap;
        }

        @media (max-width: 1024px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .nav-links {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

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
                <li><a href="{{ route('admin.barang.index') }}" class="active">Data Barang</a></li>
                <li><a href="{{ route('admin.ruangan.index') }}">Data Ruangan</a></li>
            </ul>

            <a href="{{ route('admin.dashboard') }}" class="btn-admin-badge">
                <i class="fa-solid fa-right-to-bracket"></i> Dashboard Admin
            </a>
        </div>
    </nav>

    @php
        $paginasi = $items ?? $aset ?? null;
    @endphp

    <div class="page-wrapper">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
                <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="page-header">
            <div>
                <h1 class="page-title">Data Barang</h1>
                <p class="page-sub">Kelola dan pantau seluruh data barang inventaris per ruangan.</p>
            </div>

            <button type="button" class="btn-add-blue" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
                <i class="fa-solid fa-plus"></i> Tambah Barang
            </button>
        </div>

        <div class="summary-grid">
            <div class="summary-card">
                <div>
                    <div class="summary-label">JENIS BARANG</div>
                    <div class="summary-num">{{ number_format($totalBarang ?? 0) }} <span>Item</span></div>
                </div>
                <div class="summary-icon"><i class="fa-solid fa-cubes"></i></div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">TOTAL UNIT</div>
                    <div class="summary-num">{{ number_format($totalUnit ?? 0) }} <span>Unit</span></div>
                </div>
                <div class="summary-icon green"><i class="fa-solid fa-layer-group"></i></div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">KONDISI BAIK</div>
                    <div class="summary-num">{{ number_format($barangBaik ?? 0) }} <span>Unit</span></div>
                </div>
                <div class="summary-icon green"><i class="fa-solid fa-circle-check"></i></div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">PERLU SERVIS / RUSAK</div>
                    <div class="summary-num danger">{{ number_format($barangBermasalah ?? 0) }} <span>Unit</span></div>
                </div>
                <div class="summary-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div>
            </div>
        </div>

        <form action="{{ route('admin.barang.index') }}" method="GET" class="filter-panel">
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   class="filter-input flex-grow-1"
                   placeholder="Cari nama barang atau ruangan...">

            <select name="id_ruang" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Ruangan</option>
                @foreach(($ruangan ?? []) as $r)
                    <option value="{{ $r->id_ruang }}" {{ (string) request('id_ruang') === (string) $r->id_ruang ? 'selected' : '' }}>
                        {{ $r->nama_ruangan }}
                    </option>
                @endforeach
            </select>

            <select name="kondisi" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Kondisi</option>
                <option value="Sangat baik" {{ request('kondisi') === 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
                <option value="Baik" {{ request('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
                <option value="Perlu Servis" {{ request('kondisi') === 'Perlu Servis' ? 'selected' : '' }}>Perlu Servis</option>
                <option value="Rusak" {{ request('kondisi') === 'Rusak' ? 'selected' : '' }}>Rusak</option>
            </select>

            <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            <a href="{{ route('admin.barang.index') }}" class="btn btn-light btn-sm border">Reset</a>
        </form>

        <div class="table-card">
            <div class="table-responsive">
                <table class="data-table" id="barangTable">
                    <thead>
                        <tr>
                            <th>NAMA BARANG</th>
                            <th>JUMLAH</th>
                            <th>KONDISI</th>
                            <th>RUANGAN</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($paginasi ?? collect()) as $row)
                            @php
                                $kondisi = $row->kondisi_barang ?? 'Baik';
                                $kondisiClass = match($kondisi) {
                                    'Perlu Servis' => 'warn',
                                    'Rusak'        => 'bad',
                                    'Sangat Baik'  => 'good',
                                    default        => '',
                                };
                                $ruanganNama = $row->ruang->nama_ruangan ?? '-';
                                $kodeBarang  = $row->kode_barang
                                    ?? $row->kode_inventaris
                                    ?? ('INV-LAB-' . str_pad((string) $row->id_barang, 3, '0', STR_PAD_LEFT));
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="item-icon-box">
                                            <i class="fa-solid fa-cube"></i>
                                        </div>
                                        <div>
                                            <div class="item-name">{{ $row->nama_barang }}</div>
                                            <div class="mt-1">
                                                <span class="badge bg-primary-subtle text-primary">{{ $kodeBarang }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $row->jumlah_barang }}</strong> Unit
                                </td>
                                <td>
                                    <span class="pill-kondisi {{ $kondisiClass }}">
                                        <span style="width:5px;height:5px;border-radius:50%;background:currentColor;"></span>
                                        {{ $kondisi }}
                                    </span>
                                </td>
                                <td>
                                    <span class="pill-ruang">
                                        <span style="width:5px;height:5px;border-radius:50%;background:#2563eb;"></span>
                                        {{ $ruanganNama }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button"
                                            class="aksi-btn btn-detail-barang"
                                            title="Detail barang"
                                            data-kode="{{ $kodeBarang }}"
                                            data-nama="{{ $row->nama_barang }}"
                                            data-ruangan="{{ $ruanganNama }}"
                                            data-jumlah="{{ $row->jumlah_barang }}"
                                            data-kondisi="{{ $kondisi }}">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                    <button type="button"
                                            class="aksi-btn btn-edit-barang"
                                            title="Edit barang"
                                            data-url="{{ route('admin.barang.update', $row->id_barang) }}"
                                            data-id-ruang="{{ $row->id_ruang }}"
                                            data-nama-barang="{{ $row->nama_barang }}"
                                            data-jumlah-barang="{{ $row->jumlah_barang }}"
                                            data-kondisi-barang="{{ $kondisi }}">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </button>

                                    <form action="{{ route('admin.barang.destroy', $row->id_barang) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Hapus barang {{ $row->nama_barang }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="aksi-btn hapus" title="Hapus barang">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada data barang di database.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-bottom">
                <div>
                    Menampilkan <strong>{{ method_exists($paginasi, 'firstItem') ? ($paginasi->firstItem() ?? 0) : 0 }} - {{ method_exists($paginasi, 'lastItem') ? ($paginasi->lastItem() ?? 0) : 0 }}</strong>
                    dari <strong>{{ method_exists($paginasi, 'total') ? $paginasi->total() : 0 }}</strong> data barang
                </div>

                <div>
                    @if(method_exists($paginasi, 'links'))
                        {{ $paginasi->links('pagination::bootstrap-5') }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL BARANG --}}
    <div class="modal fade" id="modalDetailBarang" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-semibold">Detail Barang</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body small">
                    <div class="mb-2"><strong>Kode Barang:</strong> <span id="detail_kode">-</span></div>
                    <div class="mb-2"><strong>Nama Barang:</strong> <span id="detail_nama">-</span></div>
                    <div class="mb-2"><strong>Ruangan:</strong> <span id="detail_ruangan">-</span></div>
                    <div class="mb-2"><strong>Jumlah:</strong> <span id="detail_jumlah">-</span></div>
                    <div class="mb-0"><strong>Kondisi:</strong> <span id="detail_kondisi">-</span></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH BARANG --}}
    <div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.barang.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Barang Inventaris</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body small">
                    <div class="mb-2">
                        <label class="form-label">Ruangan</label>
                        <select name="id_ruang" class="form-select form-select-sm" required>
                            @foreach(($ruangan ?? []) as $r)
                                <option value="{{ $r->id_ruang }}">{{ $r->nama_ruangan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control form-control-sm" required>
                    </div> 
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Jumlah Barang</label>
                            <input type="number" name="jumlah_barang" class="form-control form-control-sm" min="1" value="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kondisi Barang</label>
                            <select name="kondisi_barang" class="form-select form-select-sm" required>
                               <option value="sangat baik">Sangat Baik</option>
                                <option value="Baik">Baik</option>
                                <option value="Perlu Servis">Perlu Servis</option>
                                <option value="Rusak">Rusak</option>
                            </select>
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

    {{-- MODAL EDIT BARANG --}}
    <div class="modal fade" id="modalEditBarang" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="formEditBarang" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Barang Inventaris</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body small">
                    <div class="mb-2">
                        <label class="form-label">Ruangan</label>
                        <select name="id_ruang" id="edit_id_ruang" class="form-select form-select-sm" required>
                            @foreach(($ruangan ?? []) as $r)
                                <option value="{{ $r->id_ruang }}">{{ $r->nama_ruangan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" id="edit_nama_barang" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Jumlah Barang</label>
                            <input type="number" name="jumlah_barang" id="edit_jumlah_barang" class="form-control form-control-sm" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kondisi Barang</label>
                            <select name="kondisi_barang" id="edit_kondisi_barang" class="form-select form-select-sm" required>
                                <option value="Sangat baik">Sangat Baik</option>
                                <option value="Baik">Baik</option>
                                <option value="Perlu Servis">Perlu Servis</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modalDetailEl = document.getElementById('modalDetailBarang');
        const modalDetail   = modalDetailEl ? new bootstrap.Modal(modalDetailEl) : null;

        function setTextIfExists(id, text) {
            const el = document.getElementById(id);
            if (el) {
                el.textContent = text;
            }
        }

        document.querySelectorAll('.btn-detail-barang').forEach(btn => {
            btn.addEventListener('click', function () {
                setTextIfExists('detail_kode', this.dataset.kode || '-');
                setTextIfExists('detail_nama', this.dataset.nama || '-');
                setTextIfExists('detail_ruangan', this.dataset.ruangan || '-');
                setTextIfExists('detail_jumlah', (this.dataset.jumlah || 0) + ' Unit');
                setTextIfExists('detail_kondisi', this.dataset.kondisi || '-');

                if (modalDetail) {
                    modalDetail.show();
                }
            });
        });

        const modalEditEl = document.getElementById('modalEditBarang');
        const modalEdit   = modalEditEl ? new bootstrap.Modal(modalEditEl) : null;
        const formEdit    = document.getElementById('formEditBarang');

        function setInputValue(id, value) {
            const el = document.getElementById(id);
            if (el) {
                el.value = value ?? '';
            }
        }

        document.querySelectorAll('.btn-edit-barang').forEach(btn => {
            btn.addEventListener('click', function () {
                if (formEdit && this.dataset.url) {
                    formEdit.action = this.dataset.url;
                }
                setInputValue('edit_id_ruang', this.dataset.idRuang);
                setInputValue('edit_nama_barang', this.dataset.namaBarang);
                setInputValue('edit_jumlah_barang', this.dataset.jumlahBarang);
                setInputValue('edit_kondisi_barang', this.dataset.kondisiBarang);

                if (modalEdit) {
                    modalEdit.show();
                }
            });
        });
    </script>
</body>
</html>