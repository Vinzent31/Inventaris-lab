@extends('admin.layouts.app')

@section('title', 'Data Barang')

@push('styles')
<style>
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

    .btn-export-outline {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #1e293b;
        font-size: 12px;
        font-weight: 600;
        padding: 8px 14px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
    }

    .btn-export-outline:hover {
        background: #f8fafc;
    }

    .btn-tambah-solid {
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

    .btn-tambah-solid:hover {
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
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
    }

    .summary-label {
        font-size: 9.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }

    .summary-value {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
    }

    .summary-value span {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
    }

    .summary-value small {
        font-size: 11px;
        font-weight: 600;
        color: #059669;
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

    .filter-card {
        background: #ffffff;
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

    .table-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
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
        letter-spacing: 0.6px;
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
        margin-right: 6px;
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

    .table-footer-bar .pagination .page-link {
        padding: 4px 9px;
        font-size: 11px;
        line-height: 1.2;
    }

    @media (max-width: 900px) {
        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

@php
    $paginasi = $items ?? null;
@endphp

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
    $totalItemCount = $totalBarang ?? 0;
    $totalUnitCount = $totalUnit ?? 0;
    $baikCount      = $barangBaik ?? 0;
    $masalahCount   = $barangBermasalah ?? 0;
    $persenBaik     = $totalUnitCount > 0 ? number_format(($baikCount / $totalUnitCount) * 100, 1) : '0.0';
@endphp

<div class="page-header-bar">
    <div>
        <h1 class="page-title">Data Barang</h1>
        <p class="page-subtitle">Kelola dan pantau seluruh data inventaris perangkat laboratorium komputer.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <button type="button" class="btn-export-outline" id="btnExportBarangCsv">
            <i class="fa-solid fa-arrow-up-from-bracket"></i> Ekspor Data
        </button>

        <button type="button"
                class="btn-tambah-solid"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahBarang">
            <i class="fa-regular fa-square-plus"></i> + Tambah Barang
        </button>
    </div>
</div>

{{-- RINGKASAN --}}
<div class="summary-grid">
    <div class="summary-card">
        <div>
            <div class="summary-label">JENIS BARANG</div>
            <div class="summary-value">{{ number_format($totalItemCount) }} <span>Item</span></div>
        </div>
        <div class="summary-icon"><i class="fa-solid fa-microchip"></i></div>
    </div>

    <div class="summary-card">
        <div>
            <div class="summary-label">SIAP DIPAKAI / BAIK</div>
            <div class="summary-value text-success">{{ number_format($baikCount) }} <small>({{ $persenBaik }}%)</small></div>
        </div>
        <div class="summary-icon green"><i class="fa-solid fa-circle-check"></i></div>
    </div>

    <div class="summary-card">
        <div>
            <div class="summary-label">TOTAL UNIT</div>
            <div class="summary-value">{{ number_format($totalUnitCount) }} <span>Unit</span></div>
        </div>
        <div class="summary-icon"><i class="fa-solid fa-layer-group"></i></div>
    </div>

    <div class="summary-card">
        <div>
            <div class="summary-label">PERLU SERVIS / RUSAK</div>
            <div class="summary-value text-danger">{{ number_format($masalahCount) }} <span>Unit</span></div>
        </div>
        <div class="summary-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div>
    </div>
</div>

{{-- FILTER --}}
<form action="{{ route('admin.barang.index') }}" method="GET" class="filter-card" id="barangFilterForm">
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

    <select name="id_ruang" id="filterRuangSelect" class="form-select form-select-sm" style="width: 190px;">
        <option value="">Semua Ruangan</option>
        @foreach(($ruangan ?? []) as $r)
            <option value="{{ $r->id_ruang }}"
                    data-nama-ruang="{{ strtolower($r->nama_ruangan) }}"
                    {{ (string) request('id_ruang') === (string) $r->id_ruang ? 'selected' : '' }}>
                {{ $r->nama_ruangan }}
            </option>
        @endforeach
    </select>

    <select name="kondisi" id="filterKondisiSelect" class="form-select form-select-sm" style="width: 170px;">
        <option value="">Semua Kondisi</option>
        <option value="Sangat Baik" {{ strcasecmp((string) request('kondisi'), 'Sangat Baik') === 0 ? 'selected' : '' }}>Sangat Baik</option>
        <option value="Baik" {{ strcasecmp((string) request('kondisi'), 'Baik') === 0 ? 'selected' : '' }}>Baik</option>
        <option value="Perlu Servis" {{ strcasecmp((string) request('kondisi'), 'Perlu Servis') === 0 ? 'selected' : '' }}>Perlu Servis</option>
        <option value="Rusak" {{ strcasecmp((string) request('kondisi'), 'Rusak') === 0 ? 'selected' : '' }}>Rusak</option>
    </select>

    <button type="button" class="btn btn-light btn-sm border" id="btnResetFilterBarang">
        <i class="fa-solid fa-rotate-left me-1"></i> Reset Filter
    </button>
</form>

{{-- TABEL --}}
<div class="table-card">
    <div class="table-responsive">
        <table class="barang-table" id="barangTable">
            <thead>
                <tr>
                    <th>NAMA BARANG</th>
                    <th>JUMLAH</th>
                    <th>KONDISI</th>
                    <th>RUANGAN</th>
                    <th style="width: 110px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    @php
                        $kondisiLower = strtolower((string) $item->kondisi_barang);
                        $kondisiClass = match(true) {
                            str_contains($kondisiLower, 'servis') => 'kondisi-servis',
                            str_contains($kondisiLower, 'rusak')  => 'kondisi-rusak',
                            default                               => 'kondisi-baik',
                        };
                        $kodeInv = $item->kode_inventaris
                            ?? $item->kode_barang
                            ?? ('INV-LAB-' . str_pad((string) $item->id_barang, 3, '0', STR_PAD_LEFT));
                        $ruangNama = $item->ruang->nama_ruangan ?? '-';
                        $ketBarang = $item->keterangan_barang ?? '';
                    @endphp
                    <tr class="barang-item-row"
                        data-search="{{ strtolower(($item->nama_barang ?? '') . ' ' . ($kodeInv ?? '') . ' ' . ($ruangNama ?? '') . ' ' . ($item->kondisi_barang ?? '') . ' ' . ($ketBarang ?? '')) }}"
                        data-id-ruang="{{ $item->id_ruang ?? '' }}"
                        data-ruang="{{ strtolower($ruangNama) }}"
                        data-kondisi="{{ strtolower((string) $item->kondisi_barang) }}">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="item-icon-box">
                                    <i class="fa-solid fa-cube"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $item->nama_barang }}</div>
                                    <div class="mt-1">
                                        <span class="item-kode-tag">{{ $kodeInv }}</span>
                                        <span class="item-ket-text">{{ $ketBarang !== '' ? $ketBarang : ($item->jumlah_barang . ' unit') }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="pill-jumlah">{{ $item->jumlah_barang }} unit</span>
                        </td>
                        <td>
                            <span class="badge-kondisi {{ $kondisiClass }}">
                                <span style="width:5px;height:5px;border-radius:50%;background:currentColor;"></span>
                                {{ $item->kondisi_barang }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-ruang">
                                <span style="width:5px;height:5px;border-radius:50%;background:#2563eb;"></span>
                                {{ $ruangNama }}
                            </span>
                        </td>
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
                                    data-id-barang="{{ $item->id_barang }}"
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
                                  onsubmit="return confirm('Hapus barang {{ $item->nama_barang }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon hapus" title="Hapus barang">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Belum ada data barang.
                        </td>
                    </tr>
                @endforelse

                <tr id="emptyLiveFilterRow" style="display: none;">
                    <td colspan="5" class="text-center py-4 text-muted">
                        Tidak ada barang atau kode inventaris yang cocok dengan filter Anda.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="table-footer-bar">
        <div id="liveFooterSummary"
             data-first-item="{{ ($paginasi && method_exists($paginasi, 'firstItem')) ? ($paginasi->firstItem() ?? 0) : 0 }}"
             data-last-item="{{ ($paginasi && method_exists($paginasi, 'lastItem')) ? ($paginasi->lastItem() ?? 0) : 0 }}"
             data-total-item="{{ ($paginasi && method_exists($paginasi, 'total')) ? $paginasi->total() : 0 }}">
            Menampilkan <strong>{{ ($paginasi && method_exists($paginasi, 'firstItem')) ? ($paginasi->firstItem() ?? 0) : 0 }} - {{ ($paginasi && method_exists($paginasi, 'lastItem')) ? ($paginasi->lastItem() ?? 0) : 0 }}</strong>
            dari <strong>{{ ($paginasi && method_exists($paginasi, 'total')) ? $paginasi->total() : 0 }}</strong> data barang
        </div>

        @if($paginasi && method_exists($paginasi, 'links'))
            {{ $paginasi->links('pagination::bootstrap-5') }}
        @endif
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
                <div class="mb-2"><strong>Kode Inventaris:</strong> <span id="detail_kode">-</span></div>
                <div class="mb-2"><strong>Nama Barang:</strong> <span id="detail_nama">-</span></div>
                <div class="mb-2"><strong>Ruangan:</strong> <span id="detail_ruangan">-</span></div>
                <div class="mb-2"><strong>Jumlah:</strong> <span id="detail_jumlah">-</span></div>
                <div class="mb-2"><strong>Kondisi:</strong> <span id="detail_kondisi">-</span></div>
                <div class="mb-0"><strong>Keterangan:</strong> <span id="detail_keterangan">-</span></div>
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
                <h6 class="modal-title fw-semibold">Tambah Barang</h6>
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
                            <option value="Sangat Baik">Sangat Baik</option>
                            <option value="Baik">Baik</option>
                            <option value="Perlu Servis">Perlu Servis</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                    </div>
                    <div class="col-md-12 mt-2">
                        <label class="form-label">Keterangan Barang</label>
                        <textarea name="keterangan_barang" class="form-control form-control-sm" rows="2"></textarea>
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
                <h6 class="modal-title fw-semibold">Edit Barang</h6>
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
                            <option value="Sangat Baik">Sangat Baik</option>
                            <option value="Baik">Baik</option>
                            <option value="Perlu Servis">Perlu Servis</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                    </div>
                    <div class="col-md-12 mt-2">
                        <label class="form-label">Keterangan Barang</label>
                        <textarea name="keterangan_barang" id="edit_keterangan_barang" class="form-control form-control-sm" rows="2"></textarea>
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

@endsection

@push('scripts')
<script>
    (function () {
        const searchInput   = document.getElementById('searchBarangInput');
        const ruangSelect   = document.getElementById('filterRuangSelect');
        const kondisiSelect = document.getElementById('filterKondisiSelect');
        const resetBtn      = document.getElementById('btnResetFilterBarang');
        const emptyLiveRow  = document.getElementById('emptyLiveFilterRow');
        const footerSummary = document.getElementById('liveFooterSummary');

        const initialFirst  = Number(footerSummary?.dataset.firstItem || 0);
        const initialLast   = Number(footerSummary?.dataset.lastItem || 0);
        const initialTotal  = Number(footerSummary?.dataset.totalItem || 0);

        function getItems() {
            return Array.from(document.querySelectorAll('.barang-item-row'));
        }

        function updateFooterSummary(visibleCount, hasActiveFilter) {
            if (!footerSummary) return;

            if (!hasActiveFilter) {
                footerSummary.innerHTML =
                    `Menampilkan <strong>${initialFirst} - ${initialLast}</strong> ` +
                    `dari <strong>${initialTotal}</strong> data barang`;
                return;
            }

            const startNum = visibleCount > 0 ? 1 : 0;
            footerSummary.innerHTML =
                `Menampilkan <strong>${startNum} - ${visibleCount}</strong> ` +
                `dari <strong>${visibleCount}</strong> data barang (terfilter)`;
        }

        function applyLiveFilter() {
            const keyword           = (searchInput?.value || '').toLowerCase().trim();
            const selectedRuangId   = (ruangSelect?.value || '').toString().trim();
            const selectedRuangNama = (ruangSelect?.options[ruangSelect.selectedIndex]?.dataset?.namaRuang || '').toLowerCase().trim();
            const selectedKondisi   = (kondisiSelect?.value || '').toLowerCase().trim();

            const items = getItems();
            let visibleCount = 0;

            items.forEach(item => {
                const haystack      = (item.dataset.search || '').toLowerCase();
                const itemRuangId   = (item.dataset.idRuang || '').toString().trim();
                const itemRuangNama = (item.dataset.ruang || '').toLowerCase().trim();
                const itemKondisi   = (item.dataset.kondisi || '').toLowerCase().trim();

                const matchKeyword = !keyword || haystack.includes(keyword);
                const matchRuang = !selectedRuangId
                    || itemRuangId === selectedRuangId
                    || (selectedRuangNama && itemRuangNama.includes(selectedRuangNama));
                const matchKondisi = !selectedKondisi || itemKondisi === selectedKondisi;

                const isMatch = matchKeyword && matchRuang && matchKondisi;
                item.style.display = isMatch ? '' : 'none';
                if (isMatch) visibleCount++;
            });

            if (emptyLiveRow) {
                emptyLiveRow.style.display = (items.length > 0 && visibleCount === 0) ? '' : 'none';
            }

            const hasActiveFilter = Boolean(keyword || selectedRuangId || selectedKondisi);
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

            if (window.history.replaceState) {
                window.history.replaceState({}, '', window.location.pathname);
            }
        });

        if (searchInput?.value || ruangSelect?.value || kondisiSelect?.value) {
            applyLiveFilter();
        }
    })();

    const modalDetailEl = document.getElementById('modalDetailBarang');
    const modalDetail   = modalDetailEl ? new bootstrap.Modal(modalDetailEl) : null;

    document.querySelectorAll('.btn-detail-barang').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('detail_kode').textContent       = this.dataset.kode || '-';
            document.getElementById('detail_nama').textContent       = this.dataset.nama || '-';
            document.getElementById('detail_ruangan').textContent    = this.dataset.ruangan || '-';
            document.getElementById('detail_jumlah').textContent     = (this.dataset.jumlah || 0) + ' unit';
            document.getElementById('detail_kondisi').textContent    = this.dataset.kondisi || '-';
            document.getElementById('detail_keterangan').textContent = this.dataset.keterangan || '-';

            if (modalDetail) modalDetail.show();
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
            setInputValue('edit_keterangan_barang', this.dataset.keteranganBarang);

            if (modalEdit) modalEdit.show();
        });
    });

    @if($errors->any() && request()->isMethod('put'))
        if (modalEdit) {
            setInputValue('edit_id_ruang', @json(old('id_ruang')));
            setInputValue('edit_nama_barang', @json(old('nama_barang')));
            setInputValue('edit_jumlah_barang', @json(old('jumlah_barang')));
            setInputValue('edit_kondisi_barang', @json(old('kondisi_barang')));
            setInputValue('edit_keterangan_barang', @json(old('keterangan_barang')));
            modalEdit.show();
        }
    @endif

    const btnExportCsv = document.getElementById('btnExportBarangCsv');
    if (btnExportCsv) {
        btnExportCsv.addEventListener('click', function () {
            const rows = document.querySelectorAll('#barangTable tbody tr.barang-item-row');
            const lines = ['Kode,Nama Barang,Jumlah,Kondisi,Ruangan'];
            rows.forEach(tr => {
                if (tr.style.display === 'none') return;
                const kode = tr.querySelector('.item-kode-tag')?.textContent.trim();
                if (!kode) return;
                const nama = tr.querySelector('.fw-bold.text-dark')?.textContent.trim() || '';
                const jml  = tr.querySelector('.pill-jumlah')?.textContent.trim() || '';
                const kon  = tr.querySelector('.badge-kondisi')?.textContent.trim() || '';
                const rng  = tr.querySelector('.badge-ruang')?.textContent.trim() || '';
                lines.push(`"${kode}","${nama}","${jml}","${kon}","${rng}"`);
            });
            const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = 'data-barang.csv';
            a.click();
        });
    }
</script>
@endpush