@extends('admin.layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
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
        .quick-grid,
        .kpi-grid {
            grid-template-columns: repeat(2, 1fr);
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
@endpush

@section('content')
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

    @php
        $totalVal       = $totalBarang ?? 0;
        $tersediaVal    = $barangTersedia ?? 0;
        $dipinjamVal    = $barangDipinjam ?? 0;
        $bermasalahVal  = $barangBermasalah ?? 0;

        $baikCount      = max($totalVal - $bermasalahVal, 0);
        $kondisiPersen  = $totalVal > 0 ? number_format(($baikCount / $totalVal) * 100, 1) : '0.0';
        $tersediaPersen = $totalVal > 0 ? number_format(($tersediaVal / $totalVal) * 100, 1) : '0.0';
        $rusakPersen    = $totalVal > 0 ? number_format(($bermasalahVal / $totalVal) * 100, 1) : '0.0';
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

        <a href="{{ route('admin.peminjaman.index') }}" class="action-tile">
            <div class="action-icon">
                <i class="fa-solid fa-clipboard-user"></i>
            </div>
            <div>
                <div class="action-title">Data Peminjaman</div>
                <div class="action-desc">Serah terima alat</div>
            </div>
        </a>

        <a href="{{ route('admin.peminjaman.index', ['tab' => 'aktif']) }}" class="action-tile">
            <div class="action-icon">
                <i class="fa-solid fa-box-archive"></i>
            </div>
            <div>
                <div class="action-title">Pengembalian</div>
                <div class="action-desc">Cek kelengkapan fisik</div>
            </div>
        </a>

        <a href="{{ route('admin.barang.index') }}" class="action-tile">
            <div class="action-icon">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <div>
                <div class="action-title">Scan QR / Barcode</div>
                <div class="action-desc">Audit cepat instan</div>
            </div>
        </a>

        <a href="{{ route('admin.barang.index') }}" class="action-tile">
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
                    <i class="fa-regular fa-circle-check me-1"></i> Total aset terdaftar
                </span>
                <span class="text-muted">Semua Lab</span>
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
                    <i class="fa-solid fa-users me-1"></i> Peminjaman aktif
                </span>
                <span class="text-muted">Sirkulasi lab</span>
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
                            <option value="" disabled selected>-- Pilih Ruangan --</option>
                            @foreach(($ruangan ?? []) as $r)
                                <option value="{{ is_array($r) ? ($r['id_ruang'] ?? $r['id'] ?? '') : ($r->id_ruang ?? $r->id ?? '') }}">
                                    {{ is_array($r) ? ($r['nama_ruangan'] ?? $r['nama'] ?? '') : ($r->nama_ruangan ?? $r->nama ?? '') }}
                                </option>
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
                                <option value="Sangat Baik">Sangat Baik</option>
                                <option value="Baik">Baik</option>
                                <option value="Perlu Servis">Perlu Servis</option>
                                <option value="Rusak">Rusak</option>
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
@endsection