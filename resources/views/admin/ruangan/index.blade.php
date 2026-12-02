@extends('admin.layouts.app')

@section('title', 'Data Barang')

@push('styles')
<style>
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

    .item-ket-text {
        font-size: 10.5px;
        color: #64748b;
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

    /* FOOTER PAGINASI ALA GAMBAR 2 */
    .table-bottom {
        padding: 12px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        font-size: 11.5px;
        color: #475569;
        flex-wrap: wrap;
        background: #ffffff;
        border-top: 1px solid #f1f5f9;
    }

    .footer-left-group {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .footer-divider {
        width: 1px;
        height: 16px;
        background: #e2e8f0;
    }

    .per-page-group {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #475569;
    }

    .per-page-select {
    background-color: #f1f5f9;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    padding: 4px 24px 4px 10px;
    font-size: 11.5px;
    font-weight: 700;
    color: #0f172a;
    cursor: pointer;
    outline: none;
    appearance: auto;
    -webkit-appearance: auto;
    }

    .per-page-select:focus {
        border-color: #2563eb;
        background-color: #ffffff;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
    }

    .table-bottom nav > div.d-sm-none,
    .table-bottom nav > div.d-none.d-sm-flex > div:first-child {
        display: none !important;
    }

    .table-bottom nav > div.d-none.d-sm-flex {
        justify-content: flex-end !important;
        width: auto;
    }

    .table-bottom .pagination {
        margin-bottom: 0;
        gap: 5px;
        align-items: center;
    }

    .table-bottom .pagination .page-item .page-link {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 5px 10px;
        font-size: 11.5px;
        font-weight: 600;
        line-height: 1.25;
        color: #334155;
        background: #ffffff;
    }

    .table-bottom .pagination .page-item:first-child .page-link,
    .table-bottom .pagination .page-item:last-child .page-link {
        background: #f8fafc;
        color: #475569;
        padding: 5px 11px;
    }

    .table-bottom .pagination .page-item .page-link:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    .table-bottom .pagination .page-item.active .page-link {
        background: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
    }

    .table-bottom .pagination .page-item.disabled .page-link {
        background: #f8fafc;
        border-color: #e2e8f0;
        color: #94a3b8;
    }

    @media (max-width: 1024px) {
        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }
        .footer-divider {
            display: none;
        }
    }
</style>
@endpush

@section('content')

    @php
        $paginasi = $items ?? $aset ?? null;
        $firstNum = ($paginasi && method_exists($paginasi, 'firstItem')) ? ($paginasi->firstItem() ?? 0) : 0;
        $lastNum  = ($paginasi && method_exists($paginasi, 'lastItem')) ? ($paginasi->lastItem() ?? 0) : 0;
        $totalNum = ($paginasi && method_exists($paginasi, 'total')) ? $paginasi->total() : 0;
        $currentPerPage = (int) request('per_page', 10);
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

    <form action="{{ route('admin.ruangan.index') }}" method="GET" class="filter-panel" id="ruanganFilterForm">
        <div class="position-relative flex-grow-1" style="min-width: 240px;">
            <i class="fa-solid fa-magnifying-glass text-muted position-absolute"
               style="left: 12px; top: 50%; transform: translateY(-50%); font-size: 12px;"></i>
            <input type="text"
                   id="searchRuanganInput"
                   name="q"
                   value="{{ request('q') }}"
                   class="filter-input w-100 ps-5"
                   placeholder="Cari nama barang atau kode inventaris..."
                   autocomplete="off">
        </div>

        <select name="id_ruang" id="filterRuangSelect" class="filter-select">
            <option value="">Semua Ruangan</option>
            @foreach(($ruangan ?? []) as $r)
                <option value="{{ $r->id_ruang }}"
                        data-nama-ruang="{{ strtolower($r->nama_ruangan) }}"
                        {{ (string) request('id_ruang') === (string) $r->id_ruang ? 'selected' : '' }}>
                    {{ $r->nama_ruangan }}
                </option>
            @endforeach
        </select>

        <select name="kondisi" id="filterKondisiSelect" class="filter-select">
            <option value="">Semua Kondisi</option>
            <option value="Sangat Baik" {{ strcasecmp((string) request('kondisi'), 'Sangat Baik') === 0 ? 'selected' : '' }}>Sangat Baik</option>
            <option value="Baik" {{ strcasecmp((string) request('kondisi'), 'Baik') === 0 ? 'selected' : '' }}>Baik</option>
            <option value="Perlu Servis" {{ strcasecmp((string) request('kondisi'), 'Perlu Servis') === 0 ? 'selected' : '' }}>Perlu Servis</option>
            <option value="Rusak" {{ strcasecmp((string) request('kondisi'), 'Rusak') === 0 ? 'selected' : '' }}>Rusak</option>
        </select>

        <button type="button" class="btn btn-light btn-sm border" id="btnResetFilterRuangan">
            <i class="fa-solid fa-rotate-left me-1"></i> Reset Filter
        </button>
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
                            $kondisiLower = strtolower((string) $kondisi);
                            $kondisiClass = match(true) {
                                str_contains($kondisiLower, 'servis') => 'warn',
                                str_contains($kondisiLower, 'rusak')  => 'bad',
                                default                               => '',
                            };
                            $ruanganNama = $row->ruang->nama_ruangan ?? '-';
                            $kodeBarang  = $row->kode_barang
                                ?? $row->kode_inventaris
                                ?? ('INV-LAB-' . str_pad((string) $row->id_barang, 3, '0', STR_PAD_LEFT));
                            $ketBarang   = $row->keterangan_barang ?? '';
                        @endphp
                        <tr class="ruangan-item-row"
                            data-search="{{ strtolower(($row->nama_barang ?? '') . ' ' . ($kodeBarang ?? '') . ' ' . ($ruanganNama ?? '') . ' ' . ($kondisi ?? '') . ' ' . ($ketBarang ?? '')) }}"
                            data-id-ruang="{{ $row->id_ruang ?? '' }}"
                            data-ruang="{{ strtolower($ruanganNama ?? '') }}"
                            data-kondisi="{{ strtolower($kondisi ?? '') }}">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="item-icon-box">
                                        <i class="fa-solid fa-cube"></i>
                                    </div>
                                    <div>
                                        <div class="item-name">{{ $row->nama_barang }}</div>
                                        <div class="mt-1">
                                            <span class="badge bg-primary-subtle text-primary">{{ $kodeBarang }}</span>
                                            @if($ketBarang !== '')
                                                <span class="item-ket-text ms-1">{{ $ketBarang }}</span>
                                            @endif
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
                                        data-kondisi="{{ $kondisi }}"
                                        data-keterangan="{{ $ketBarang !== '' ? $ketBarang : '-' }}">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                                <button type="button"
                                        class="aksi-btn btn-edit-barang"
                                        title="Edit barang"
                                        data-url="{{ route('admin.barang.update', $row->id_barang) }}"
                                        data-id-ruang="{{ $row->id_ruang }}"
                                        data-nama-barang="{{ $row->nama_barang }}"
                                        data-jumlah-barang="{{ $row->jumlah_barang }}"
                                        data-kondisi-barang="{{ $kondisi }}"
                                        data-keterangan-barang="{{ $ketBarang }}">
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

                    <tr id="emptyLiveFilterRow" style="display: none;">
                        <td colspan="5" class="text-center py-4 text-muted">
                            Tidak ada barang atau kode inventaris yang cocok dengan pencarian Anda.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-bottom">
            <div class="footer-left-group">
                <div id="liveFooterSummary"
                     data-first-item="{{ $firstNum }}"
                     data-last-item="{{ $lastNum }}"
                     data-total-item="{{ $totalNum }}">
                    Menampilkan <strong>{{ $firstNum }} - {{ $lastNum }}</strong>
                    dari <strong>{{ number_format($totalNum) }}</strong> barang
                </div>

                <span class="footer-divider"></span>

                <form action="{{ route('admin.ruangan.index') }}" method="GET" class="per-page-group m-0" id="perPageForm">
                    @foreach(request()->except(['per_page', 'page']) as $key => $val)
                        @if(is_array($val))
                            @foreach($val as $v)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endif
                    @endforeach
                    <label for="perPageSelect" class="m-0">Tampilkan:</label>
                    <select name="per_page" id="perPageSelect" class="per-page-select" onchange="this.form.submit()">
                        @foreach([5, 10, 15, 25, 50] as $opt)
                            <option value="{{ $opt }}" {{ $currentPerPage === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div id="paginationNavWrap"
                data-per-page="{{ $currentPerPage }}"
                data-initial-visible="{{ ($paginasi && method_exists($paginasi, 'hasPages') && $paginasi->hasPages() && ($paginasi->count() >= $currentPerPage)) ? '1' : '0' }}">
                @if($paginasi && method_exists($paginasi, 'links') && $paginasi->hasPages())
                    {{ $paginasi->links('pagination::bootstrap-5') }}
                @endif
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
                    <div class="mb-2"><strong>Kondisi:</strong> <span id="detail_kondisi">-</span></div>
                    <div class="mb-0"><strong>Keterangan Barang:</strong> <span id="detail_keterangan">-</span></div>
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
                                      rows="2"
                                      placeholder="Catatan spesifikasi, kondisi, atau kelengkapan..."></textarea>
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
                                      rows="2"
                                      placeholder="Catatan spesifikasi, kondisi, atau kelengkapan..."></textarea>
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
        const searchInput    = document.getElementById('searchRuanganInput');
        const ruangSelect    = document.getElementById('filterRuangSelect');
        const kondisiSelect  = document.getElementById('filterKondisiSelect');
        const resetBtn       = document.getElementById('btnResetFilterRuangan');
        const emptyLiveRow   = document.getElementById('emptyLiveFilterRow');
        const footerSummary  = document.getElementById('liveFooterSummary');
        const paginationWrap = document.getElementById('paginationNavWrap');

        const initialFirst   = Number(footerSummary?.dataset.firstItem || 0);
        const initialLast    = Number(footerSummary?.dataset.lastItem || 0);
        const initialTotal   = Number(footerSummary?.dataset.totalItem || 0);

        function getItems() {
            return Array.from(document.querySelectorAll('.ruangan-item-row'));
        }

        function updateFooterSummary(visibleCount, hasActiveFilter) {
            if (!footerSummary) return;

            if (!hasActiveFilter) {
                footerSummary.innerHTML =
                    `Menampilkan <strong>${initialFirst} - ${initialLast}</strong> ` +
                    `dari <strong>${initialTotal.toLocaleString('id-ID')}</strong> barang`;
                return;
            }

            const startNum = visibleCount > 0 ? 1 : 0;
            footerSummary.innerHTML =
                `Menampilkan <strong>${startNum} - ${visibleCount}</strong> ` +
                `dari <strong>${visibleCount.toLocaleString('id-ID')}</strong> barang`;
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

            if (paginationWrap) {
                if (hasActiveFilter) {
                    paginationWrap.style.display = visibleCount >= 10 ? '' : 'none';
                } else {
                    const showInitial = paginationWrap.dataset.initialVisible === '1' && items.length >= 10;
                    paginationWrap.style.display = showInitial ? '' : 'none';
                }
            }

            const perPageSelect  = document.getElementById('perPageSelect');
            const activePerPage  = Number(perPageSelect?.value || paginationWrap?.dataset.perPage || 10);

            if (paginationWrap) {
                if (hasActiveFilter) {
                    paginationWrap.style.display = visibleCount >= activePerPage ? '' : 'none';
                } else {
                    const showInitial = paginationWrap.dataset.initialVisible === '1' && items.length >= activePerPage;
                    paginationWrap.style.display = showInitial ? '' : 'none';
                }
            }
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
            setTextIfExists('detail_keterangan', this.dataset.keterangan || '-');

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
            setInputValue('edit_keterangan_barang', this.dataset.keteranganBarang);

            if (modalEdit) {
                modalEdit.show();
            }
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
</script>
@endpush