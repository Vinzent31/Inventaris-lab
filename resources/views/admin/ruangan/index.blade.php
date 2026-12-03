
@extends('admin.layouts.app')

@section('title', 'Data Barang')

@push('styles')
<style>
    /* ==============================
       PAGE HEADER
    ============================== */
    .page-header-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .page-title {
        font-size: 26px;
        font-weight: 800;
        margin: 0;
        color: #0f172a;
        letter-spacing: -0.3px;
    }

    .page-subtitle {
        font-size: 12px;
        color: #64748b;
        margin: 3px 0 0;
    }

    /* ==============================
       ALERT
    ============================== */
    .custom-alert {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 15px;
        margin-bottom: 18px;
        border-radius: 11px;
        border: 1px solid #a7f3d0;
        background: #ecfdf5;
        color: #065f46;
        animation: alertSlide .3s ease;
    }

    .custom-alert-content {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 12px;
        font-weight: 500;
    }

    .custom-alert-icon {
        width: 25px;
        height: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #d1fae5;
        color: #059669;
        flex-shrink: 0;
    }

    .custom-alert-close {
        border: 0;
        background: transparent;
        color: #047857;
        font-size: 17px;
        cursor: pointer;
    }

    .custom-alert.error {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .custom-alert.error .custom-alert-icon {
        background: #fee2e2;
        color: #dc2626;
    }

    @keyframes alertSlide {
        from {
            opacity: 0;
            transform: translateY(-6px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ==============================
       BUTTONS
    ============================== */
    .header-actions {
        display: flex !important;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
    }

    .btn-export-outline {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #1e293b !important;
        font-size: 12px;
        font-weight: 600;
        padding: 9px 14px;
        border-radius: 10px;
        cursor: pointer;
        visibility: visible !important;
        opacity: 1 !important;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-export-outline:hover {
        background: #f1f5f9 !important;
        border-color: #94a3b8 !important;
    }

    .btn-export-outline i {
        color: #16a34a;
    }

    .btn-tambah-solid {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background: #2563eb;
        border: 0;
        color: white;
        font-size: 12px;
        font-weight: 600;
        padding: 9px 16px;
        border-radius: 10px;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(37, 99, 235, .22);
        white-space: nowrap;
    }

    .btn-tambah-solid:hover {
        background: #1d4ed8;
    }

    /* ==============================
       SUMMARY
    ============================== */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 16px;
    }

    .summary-card {
        background: #fff;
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
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 4px;
    }

    .summary-value {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
    }

    .summary-value span,
    .summary-value small {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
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

    /* ==============================
       FILTER
    ============================== */
    .filter-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 11px 14px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-box-wrap {
        flex: 1;
        min-width: 220px;
        position: relative;
    }

    .search-box-wrap i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 12px;
    }

    .search-box-wrap .form-control {
        padding-left: 34px;
    }

    .filter-card .form-control,
    .filter-card .form-select {
        font-size: 12px;
        border-radius: 9px;
        border-color: #e2e8f0;
    }

    /* ==============================
       TABLE
    ============================== */
    .table-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(15, 23, 42, .03);
    }

    .barang-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 720px;
    }

    .barang-table thead {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .barang-table th {
        font-size: 9.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .6px;
        padding: 12px 16px;
        text-align: left;
    }

    .barang-table td {
        font-size: 12px;
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .barang-table tbody tr:hover {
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

    .item-kode-tag {
        display: inline-block;
        font-size: 9.5px;
        font-weight: 700;
        color: #2563eb;
        background: #eff6ff;
        padding: 1px 6px;
        border-radius: 5px;
    }

    .item-ket-text {
        font-size: 10.5px;
        color: #64748b;
    }

    .pill-jumlah {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 600;
        background: #eff6ff;
        color: #2563eb;
    }

    .badge-kondisi {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 600;
    }

    .kondisi-baik {
        background: #ecfdf5;
        color: #059669;
    }

    .kondisi-servis {
        background: #fffbeb;
        color: #d97706;
    }

    .kondisi-rusak {
        background: #fef2f2;
        color: #dc2626;
    }

    .badge-ruang {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 600;
        background: #f1f5f9;
        color: #334155;
    }

    .btn-icon {
        border: 0;
        background: transparent;
        color: #64748b;
        padding: 4px 6px;
        cursor: pointer;
    }

    .btn-icon:hover {
        color: #2563eb;
    }

    .btn-icon.hapus:hover {
        color: #dc2626;
    }

    /* ==============================
       FOOTER
    ============================== */
    .table-footer-bar {
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 11px;
        color: #64748b;
        flex-wrap: wrap;
    }

    .table-footer-bar .pagination {
        margin-bottom: 0;
    }

    .table-footer-bar .page-link {
        padding: 4px 9px;
        font-size: 11px;
    }

    /* ==============================
       RESPONSIVE
    ============================== */
    @media(max-width: 900px) {
        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 576px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }

        .page-title {
            font-size: 22px;
        }

        .search-box-wrap {
            min-width: 100%;
        }

        .header-actions {
            width: 100%;
        }

        .header-actions button {
            flex: 1;
        }
    }
</style>
@endpush


@section('content')

@php
    $paginasi = $items ?? null;

    $totalItemCount = $totalBarang ?? 0;
    $totalUnitCount = $totalUnit ?? 0;
    $baikCount = $barangBaik ?? 0;
    $masalahCount = $barangBermasalah ?? 0;

    $persenBaik = $totalUnitCount > 0
        ? number_format(($baikCount / $totalUnitCount) * 100, 1)
        : '0.0';
@endphp


{{-- ALERT SUCCESS --}}
@if(session('success'))
    <div class="custom-alert" id="successAlert">
        <div class="custom-alert-content">
            <div class="custom-alert-icon">
                <i class="fa-solid fa-check"></i>
            </div>
            <span>{{ session('success') }}</span>
        </div>

        <button type="button"
                class="custom-alert-close"
                onclick="this.closest('.custom-alert').remove()">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif


{{-- ALERT ERROR --}}
@if($errors->any())
    <div class="custom-alert error">
        <div class="custom-alert-content">
            <div class="custom-alert-icon">
                <i class="fa-solid fa-exclamation"></i>
            </div>

            <div>
                <strong>Terjadi kesalahan!</strong>
                <ul class="mb-0 ps-3 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <button type="button"
                class="custom-alert-close"
                onclick="this.closest('.custom-alert').remove()">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif


{{-- HEADER --}}
<div class="page-header-bar">

    <div>
        <h1 class="page-title">Data Barang</h1>
        <p class="page-subtitle">
            Kelola dan pantau seluruh data inventaris perangkat laboratorium komputer.
        </p>
    </div>

    <div class="header-actions">

        {{-- TOMBOL EXPORT EXCEL --}}
        <button type="button"
                class="btn-export-outline"
                id="btnExportBarangExcel">

            <i class="fa-solid fa-file-excel"></i>
            Ekspor Excel

        </button>

        {{-- TOMBOL TAMBAH --}}
        <button type="button"
                class="btn-tambah-solid"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahBarang">

            <i class="fa-solid fa-plus"></i>
            Tambah Barang

        </button>

    </div>

</div>


{{-- SUMMARY CARDS --}}
<div class="summary-grid">

    <div class="summary-card">
        <div>
            <div class="summary-label">JENIS BARANG</div>
            <div class="summary-value">
                {{ number_format($totalItemCount) }}
                <span>Item</span>
            </div>
        </div>

        <div class="summary-icon">
            <i class="fa-solid fa-microchip"></i>
        </div>
    </div>

    <div class="summary-card">
        <div>
            <div class="summary-label">TOTAL UNIT</div>
            <div class="summary-value">
                {{ number_format($totalUnitCount) }}
                <span>Unit</span>
            </div>
        </div>

        <div class="summary-icon">
            <i class="fa-solid fa-layer-group"></i>
        </div>
    </div>

    <div class="summary-card">
        <div>
            <div class="summary-label">KONDISI BAIK</div>
            <div class="summary-value text-success">
                {{ number_format($baikCount) }}
                <small>{{ $persenBaik }}%</small>
            </div>
        </div>

        <div class="summary-icon green">
            <i class="fa-solid fa-circle-check"></i>
        </div>
    </div>

    <div class="summary-card">
        <div>
            <div class="summary-label">PERLU SERVIS / RUSAK</div>
            <div class="summary-value text-danger">
                {{ number_format($masalahCount) }}
                <span>Unit</span>
            </div>
        </div>

        <div class="summary-icon red">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
    </div>

</div>


{{-- FILTER --}}
<form action="{{ route('admin.barang.index') }}"
      method="GET"
      class="filter-card"
      id="barangFilterForm">

    <div class="search-box-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>

        <input type="text"
               id="searchBarangInput"
               name="q"
               value="{{ request('q') }}"
               class="form-control form-control-sm"
               placeholder="Cari nama barang atau kode inventaris..."
               autocomplete="off">
    </div>

    <select name="id_ruang"
            id="filterRuangSelect"
            class="form-select form-select-sm"
            style="width:190px;">

        <option value="">Semua Ruangan</option>

        @foreach(($ruangan ?? []) as $r)
            <option value="{{ $r->id_ruang }}"
                    data-nama-ruang="{{ strtolower($r->nama_ruangan) }}"
                    {{ (string) request('id_ruang') === (string) $r->id_ruang ? 'selected' : '' }}>
                {{ $r->nama_ruangan }}
            </option>
        @endforeach

    </select>

    <select name="kondisi"
            id="filterKondisiSelect"
            class="form-select form-select-sm"
            style="width:170px;">

        <option value="">Semua Kondisi</option>
        <option value="Sangat Baik" {{ request('kondisi') === 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
        <option value="Baik" {{ request('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
        <option value="Perlu Servis" {{ request('kondisi') === 'Perlu Servis' ? 'selected' : '' }}>Perlu Servis</option>
        <option value="Rusak" {{ request('kondisi') === 'Rusak' ? 'selected' : '' }}>Rusak</option>

    </select>

    <button type="button"
            class="btn btn-light btn-sm border"
            id="btnResetFilterBarang">

        <i class="fa-solid fa-rotate-left me-1"></i>
        Reset Filter

    </button>

</form>


{{-- TABLE --}}
<div class="table-card">

    <div class="table-responsive">

        <table class="barang-table" id="barangTable">

            <thead>
                <tr>
                    <th>NAMA BARANG</th>
                    <th>JUMLAH</th>
                    <th>KONDISI</th>
                    <th>RUANGAN</th>
                    <th style="width:110px;">AKSI</th>
                </tr>
            </thead>

            <tbody>

                @forelse($items as $item)

                    @php
                        $kondisiLower = strtolower(
                            (string) $item->kondisi_barang
                        );

                        $kondisiClass = str_contains($kondisiLower, 'servis')
                            ? 'kondisi-servis'
                            : (str_contains($kondisiLower, 'rusak')
                                ? 'kondisi-rusak'
                                : 'kondisi-baik');

                        $kodeInv = $item->kode_inventaris
                            ?? $item->kode_barang
                            ?? ('INV-LAB-' . str_pad(
                                (string) $item->id_barang,
                                3,
                                '0',
                                STR_PAD_LEFT
                            ));

                        $ruangNama = $item->ruang->nama_ruangan ?? '-';
                        $ketBarang = $item->keterangan_barang ?? '';
                    @endphp

                    <tr class="barang-item-row"
                        data-search="{{ strtolower(($item->nama_barang ?? '') . ' ' . $kodeInv . ' ' . $ruangNama . ' ' . ($item->kondisi_barang ?? '') . ' ' . $ketBarang) }}"
                        data-id-ruang="{{ $item->id_ruang ?? '' }}"
                        data-ruang="{{ strtolower($ruangNama) }}"
                        data-kondisi="{{ strtolower((string) $item->kondisi_barang) }}">

                        {{-- NAMA BARANG --}}
                        <td>
                            <div class="d-flex align-items-center gap-3">

                                <div class="item-icon-box">
                                    <i class="fa-solid fa-cube"></i>
                                </div>

                                <div>
                                    <div class="fw-bold text-dark">
                                        {{ $item->nama_barang }}
                                    </div>

                                    <div class="mt-1">
                                        <span class="item-kode-tag">
                                            {{ $kodeInv }}
                                        </span>

                                        <span class="item-ket-text">
                                            {{ $ketBarang !== '' ? $ketBarang : ($item->jumlah_barang . ' unit') }}
                                        </span>
                                    </div>
                                </div>

                            </div>
                        </td>

                        {{-- JUMLAH --}}
                        <td>
                            <span class="pill-jumlah">
                                {{ $item->jumlah_barang }} unit
                            </span>
                        </td>

                        {{-- KONDISI --}}
                        <td>
                            <span class="badge-kondisi {{ $kondisiClass }}">
                                <span style="width:5px;height:5px;border-radius:50%;background:currentColor;"></span>
                                {{ $item->kondisi_barang }}
                            </span>
                        </td>

                        {{-- RUANGAN --}}
                        <td>
                            <span class="badge-ruang">
                                <span style="width:5px;height:5px;border-radius:50%;background:#2563eb;"></span>
                                {{ $ruangNama }}
                            </span>
                        </td>

                        {{-- AKSI --}}
                        <td>

                            <button type="button"
                                    class="btn-icon btn-detail-barang"
                                    title="Detail barang"
                                    data-kode="{{ $kodeInv }}"
                                    data-nama="{{ $item->nama_barang }}"
                                    data-ruangan="{{ $ruangNama }}"
                                    data-jumlah="{{ $item->jumlah_barang }}"
                                    data-kondisi="{{ $item->kondisi_barang }}"
                                    data-keterangan="{{ $ketBarang !== '' ? $ketBarang : '-' }}">

                                <i class="fa-regular fa-eye"></i>
                            </button>

                            <button type="button"
                                    class="btn-icon btn-edit-barang"
                                    title="Edit barang"
                                    data-url="{{ route('admin.barang.update', $item->id_barang) }}"
                                    data-id-ruang="{{ $item->id_ruang }}"
                                    data-nama-barang="{{ $item->nama_barang }}"
                                    data-jumlah-barang="{{ $item->jumlah_barang }}"
                                    data-kondisi-barang="{{ $item->kondisi_barang }}"
                                    data-keterangan-barang="{{ $ketBarang }}">

                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>

                            <form action="{{ route('admin.barang.destroy', $item->id_barang) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus barang ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn-icon hapus"
                                        title="Hapus barang">

                                    <i class="fa-regular fa-trash-can"></i>
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5"
                            class="text-center py-4 text-muted">
                            Belum ada data barang.
                        </td>
                    </tr>

                @endforelse

                <tr id="emptyLiveFilterRow" style="display:none;">
                    <td colspan="5"
                        class="text-center py-4 text-muted">
                        Tidak ada barang yang cocok dengan filter Anda.
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    {{-- FOOTER --}}
    <div class="table-footer-bar">

        <div id="liveFooterSummary"
             data-first-item="{{ ($paginasi && method_exists($paginasi, 'firstItem')) ? ($paginasi->firstItem() ?? 0) : 0 }}"
             data-last-item="{{ ($paginasi && method_exists($paginasi, 'lastItem')) ? ($paginasi->lastItem() ?? 0) : 0 }}"
             data-total-item="{{ ($paginasi && method_exists($paginasi, 'total')) ? $paginasi->total() : 0 }}">

            Menampilkan

            <strong>
                {{ ($paginasi && method_exists($paginasi, 'firstItem')) ? ($paginasi->firstItem() ?? 0) : 0 }}
                -
                {{ ($paginasi && method_exists($paginasi, 'lastItem')) ? ($paginasi->lastItem() ?? 0) : 0 }}
            </strong>

            dari

            <strong>
                {{ ($paginasi && method_exists($paginasi, 'total')) ? $paginasi->total() : 0 }}
            </strong>

            data barang

        </div>

        @if($paginasi && method_exists($paginasi, 'links'))
            {{ $paginasi->links('pagination::bootstrap-5') }}
        @endif

    </div>

</div>


{{-- MODAL DETAIL --}}
<div class="modal fade"
     id="modalDetailBarang"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h6 class="modal-title fw-semibold">Detail Barang</h6>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body small">

                <div class="mb-2">
                    <strong>Kode Inventaris:</strong>
                    <span id="detail_kode">-</span>
                </div>

                <div class="mb-2">
                    <strong>Nama Barang:</strong>
                    <span id="detail_nama">-</span>
                </div>

                <div class="mb-2">
                    <strong>Ruangan:</strong>
                    <span id="detail_ruangan">-</span>
                </div>

                <div class="mb-2">
                    <strong>Jumlah:</strong>
                    <span id="detail_jumlah">-</span>
                </div>

                <div class="mb-2">
                    <strong>Kondisi:</strong>
                    <span id="detail_kondisi">-</span>
                </div>

                <div>
                    <strong>Keterangan:</strong>
                    <span id="detail_keterangan">-</span>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>

    </div>
</div>


{{-- MODAL TAMBAH --}}
<div class="modal fade"
     id="modalTambahBarang"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <form action="{{ route('admin.barang.store') }}"
              method="POST"
              class="modal-content">

            @csrf

            <div class="modal-header">
                <h6 class="modal-title fw-semibold">Tambah Barang</h6>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body small">

                <div class="mb-2">
                    <label class="form-label">Ruangan</label>

                    <select name="id_ruang"
                            class="form-select form-select-sm"
                            required>

                        @foreach(($ruangan ?? []) as $r)
                            <option value="{{ $r->id_ruang }}">
                                {{ $r->nama_ruangan }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-2">
                    <label class="form-label">Nama Barang</label>

                    <input type="text"
                           name="nama_barang"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="row g-2">

                    <div class="col-md-6">
                        <label class="form-label">Jumlah Barang</label>

                        <input type="number"
                               name="jumlah_barang"
                               class="form-control form-control-sm"
                               min="1"
                               value="1"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kondisi Barang</label>

                        <select name="kondisi_barang"
                                class="form-select form-select-sm"
                                required>

                            <option value="Sangat Baik">Sangat Baik</option>
                            <option value="Baik">Baik</option>
                            <option value="Perlu Servis">Perlu Servis</option>
                            <option value="Rusak">Rusak</option>

                        </select>
                    </div>

                    <div class="col-md-12 mt-2">
                        <label class="form-label">Keterangan Barang</label>

                        <textarea name="keterangan_barang"
                                  class="form-control form-control-sm"
                                  rows="2"></textarea>
                    </div>

                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-light btn-sm"
                        data-bs-dismiss="modal">
                    Batal
                </button>

                <button type="submit"
                        class="btn btn-primary btn-sm">
                    Simpan
                </button>

            </div>

        </form>

    </div>
</div>


{{-- MODAL EDIT --}}
<div class="modal fade"
     id="modalEditBarang"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <form id="formEditBarang"
              method="POST"
              class="modal-content">

            @csrf
            @method('PUT')

            <div class="modal-header">
                <h6 class="modal-title fw-semibold">Edit Barang</h6>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body small">

                <div class="mb-2">
                    <label class="form-label">Ruangan</label>

                    <select name="id_ruang"
                            id="edit_id_ruang"
                            class="form-select form-select-sm"
                            required>

                        @foreach(($ruangan ?? []) as $r)
                            <option value="{{ $r->id_ruang }}">
                                {{ $r->nama_ruangan }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-2">
                    <label class="form-label">Nama Barang</label>

                    <input type="text"
                           name="nama_barang"
                           id="edit_nama_barang"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="row g-2">

                    <div class="col-md-6">
                        <label class="form-label">Jumlah Barang</label>

                        <input type="number"
                               name="jumlah_barang"
                               id="edit_jumlah_barang"
                               class="form-control form-control-sm"
                               min="1"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kondisi Barang</label>

                        <select name="kondisi_barang"
                                id="edit_kondisi_barang"
                                class="form-select form-select-sm"
                                required>

                            <option value="Sangat Baik">Sangat Baik</option>
                            <option value="Baik">Baik</option>
                            <option value="Perlu Servis">Perlu Servis</option>
                            <option value="Rusak">Rusak</option>

                        </select>
                    </div>

                    <div class="col-md-12 mt-2">
                        <label class="form-label">Keterangan Barang</label>

                        <textarea name="keterangan_barang"
                                  id="edit_keterangan_barang"
                                  class="form-control form-control-sm"
                                  rows="2"></textarea>
                    </div>

                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-light btn-sm"
                        data-bs-dismiss="modal">
                    Batal
                </button>

                <button type="submit"
                        class="btn btn-primary btn-sm">
                    Update
                </button>

            </div>

        </form>

    </div>
</div>

@endsection


@push('scripts')

{{-- LIBRARY SHEETJS --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       ALERT
    ===================================== */

    const successAlert = document.getElementById('successAlert');

    if (successAlert) {
        setTimeout(() => {
            successAlert.style.transition = 'all .4s ease';
            successAlert.style.opacity = '0';
            successAlert.style.transform = 'translateY(-6px)';

            setTimeout(() => successAlert.remove(), 400);
        }, 4000);
    }


    /* =====================================
       LIVE FILTER
    ===================================== */

    const searchInput = document.getElementById('searchBarangInput');
    const ruangSelect = document.getElementById('filterRuangSelect');
    const kondisiSelect = document.getElementById('filterKondisiSelect');
    const resetBtn = document.getElementById('btnResetFilterBarang');
    const emptyLiveRow = document.getElementById('emptyLiveFilterRow');
    const footerSummary = document.getElementById('liveFooterSummary');

    const initialFirst = Number(footerSummary?.dataset.firstItem || 0);
    const initialLast = Number(footerSummary?.dataset.lastItem || 0);
    const initialTotal = Number(footerSummary?.dataset.totalItem || 0);

    function getItems() {
        return Array.from(
            document.querySelectorAll('.barang-item-row')
        );
    }

    function updateFooterSummary(visibleCount, hasActiveFilter) {

        if (!footerSummary) return;

        if (!hasActiveFilter) {
            footerSummary.innerHTML =
                `Menampilkan <strong>${initialFirst} - ${initialLast}</strong> ` +
                `dari <strong>${initialTotal}</strong> data barang`;

            return;
        }

        footerSummary.innerHTML =
            `Menampilkan <strong>${visibleCount > 0 ? 1 : 0} - ${visibleCount}</strong> ` +
            `dari <strong>${visibleCount}</strong> data barang (terfilter)`;
    }

    function applyLiveFilter() {

        const keyword = (searchInput?.value || '').toLowerCase().trim();
        const selectedRuangId = (ruangSelect?.value || '').toString().trim();

        const selectedRuangNama = (
            ruangSelect?.options[ruangSelect.selectedIndex]?.dataset?.namaRuang || ''
        ).toLowerCase().trim();

        const selectedKondisi = (kondisiSelect?.value || '').toLowerCase().trim();

        const items = getItems();
        let visibleCount = 0;

        items.forEach(item => {

            const haystack = (item.dataset.search || '').toLowerCase();

            const itemRuangId = (item.dataset.idRuang || '').toString().trim();
            const itemRuangNama = (item.dataset.ruang || '').toLowerCase().trim();
            const itemKondisi = (item.dataset.kondisi || '').toLowerCase().trim();

            const matchKeyword = !keyword || haystack.includes(keyword);

            const matchRuang =
                !selectedRuangId ||
                itemRuangId === selectedRuangId ||
                (selectedRuangNama && itemRuangNama.includes(selectedRuangNama));

            const matchKondisi =
                !selectedKondisi || itemKondisi === selectedKondisi;

            const isMatch = matchKeyword && matchRuang && matchKondisi;

            item.style.display = isMatch ? '' : 'none';

            if (isMatch) visibleCount++;
        });

        if (emptyLiveRow) {
            emptyLiveRow.style.display =
                (items.length > 0 && visibleCount === 0) ? '' : 'none';
        }

        const hasActiveFilter = Boolean(
            keyword || selectedRuangId || selectedKondisi
        );

        updateFooterSummary(visibleCount, hasActiveFilter);
    }

    searchInput?.addEventListener('input', applyLiveFilter);
    ruangSelect?.addEventListener('change', applyLiveFilter);
    kondisiSelect?.addEventListener('change', applyLiveFilter);

    resetBtn?.addEventListener('click', function () {

        if (searchInput) searchInput.value = '';
        if (ruangSelect) ruangSelect.value = '';
        if (kondisiSelect) kondisiSelect.value = '';

        applyLiveFilter();

        window.history.replaceState({}, '', window.location.pathname);
    });

    if (searchInput?.value || ruangSelect?.value || kondisiSelect?.value) {
        applyLiveFilter();
    }


    /* =====================================
       MODAL DETAIL
    ===================================== */

    const modalDetailEl = document.getElementById('modalDetailBarang');

    const modalDetail = modalDetailEl && window.bootstrap
        ? new bootstrap.Modal(modalDetailEl)
        : null;

    document.querySelectorAll('.btn-detail-barang').forEach(btn => {

        btn.addEventListener('click', function () {

            document.getElementById('detail_kode').textContent =
                this.dataset.kode || '-';

            document.getElementById('detail_nama').textContent =
                this.dataset.nama || '-';

            document.getElementById('detail_ruangan').textContent =
                this.dataset.ruangan || '-';

            document.getElementById('detail_jumlah').textContent =
                (this.dataset.jumlah || 0) + ' unit';

            document.getElementById('detail_kondisi').textContent =
                this.dataset.kondisi || '-';

            document.getElementById('detail_keterangan').textContent =
                this.dataset.keterangan || '-';

            modalDetail?.show();
        });
    });


    /* =====================================
       MODAL EDIT
    ===================================== */

    const modalEditEl = document.getElementById('modalEditBarang');

    const modalEdit = modalEditEl && window.bootstrap
        ? new bootstrap.Modal(modalEditEl)
        : null;

    const formEdit = document.getElementById('formEditBarang');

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
            setInputValue('edit_keterangan_barang', this.dataset.keteranganBarang);

            modalEdit?.show();
        });
    });


    /* =====================================
       VALIDATION ERROR EDIT
    ===================================== */

    @if($errors->any() && request()->isMethod('put'))

        setInputValue('edit_id_ruang', @json(old('id_ruang')));
        setInputValue('edit_nama_barang', @json(old('nama_barang')));
        setInputValue('edit_jumlah_barang', @json(old('jumlah_barang')));
        setInputValue('edit_kondisi_barang', @json(old('kondisi_barang')));
        setInputValue('edit_keterangan_barang', @json(old('keterangan_barang')));

        modalEdit?.show();

    @endif


    /* =====================================
       EXPORT EXCEL
    ===================================== */

    const btnExportExcel = document.getElementById(
        'btnExportBarangExcel'
    );

    if (btnExportExcel) {

        btnExportExcel.addEventListener('click', function () {

            // Periksa library Excel.
            if (typeof window.XLSX === 'undefined') {

                alert(
                    'Library Excel belum berhasil dimuat. Periksa koneksi internet atau CDN.'
                );

                return;
            }

            const rows = document.querySelectorAll(
                '#barangTable tbody tr.barang-item-row'
            );

            const excelData = [
                [
                    'No',
                    'Kode Inventaris',
                    'Nama Barang',
                    'Jumlah',
                    'Kondisi',
                    'Ruangan',
                    'Keterangan'
                ]
            ];

            let nomor = 1;

            rows.forEach(tr => {

                // Ambil hanya baris yang terlihat setelah filter.
                if (getComputedStyle(tr).display === 'none') {
                    return;
                }

                const kode = tr.querySelector('.item-kode-tag')
                    ?.textContent.trim() || '-';

                const nama = tr.querySelector('.fw-bold.text-dark')
                    ?.textContent.trim() || '-';

                const jumlah = tr.querySelector('.pill-jumlah')
                    ?.textContent.trim() || '-';

                const kondisi = tr.querySelector('.badge-kondisi')
                    ?.textContent.trim() || '-';

                const ruangan = tr.querySelector('.badge-ruang')
                    ?.textContent.trim() || '-';

                const keterangan = tr.querySelector('.item-ket-text')
                    ?.textContent.trim() || '-';

                excelData.push([
                    nomor++,
                    kode,
                    nama,
                    jumlah,
                    kondisi,
                    ruangan,
                    keterangan
                ]);
            });

            // Tidak ada data.
            if (excelData.length === 1) {

                alert('Tidak ada data barang yang dapat diekspor.');

                return;
            }

            try {

                // Buat worksheet.
                const worksheet = XLSX.utils.aoa_to_sheet(excelData);

                // Atur lebar kolom.
                worksheet['!cols'] = [
                    { wch: 8 },
                    { wch: 22 },
                    { wch: 30 },
                    { wch: 15 },
                    { wch: 20 },
                    { wch: 22 },
                    { wch: 40 }
                ];

                // Buat workbook.
                const workbook = XLSX.utils.book_new();

                XLSX.utils.book_append_sheet(
                    workbook,
                    worksheet,
                    'Data Barang'
                );

                // Nama file.
                const tanggal = new Date()
                    .toISOString()
                    .slice(0, 10);

                const namaFile =
                    `Laporan_Data_Barang_${tanggal}.xlsx`;

                // Download Excel.
                XLSX.writeFile(
                    workbook,
                    namaFile
                );

            } catch (error) {

                console.error('Export Excel Error:', error);

                alert('Terjadi kesalahan saat membuat file Excel.');
            }

        });
    }

});
</script>

@endpush
