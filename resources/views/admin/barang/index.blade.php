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
        font-size: 23px;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
    }

    .page-subtitle {
        font-size: 12px;
        color: #64748b;
        margin: 2px 0 0;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 18px;
    }

    .summary-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }

    .summary-label {
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .summary-value {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        margin-top: 4px;
    }

    .filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filter-card .form-control,
    .filter-card .form-select {
        font-size: 12px;
    }

    .table-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }

    .barang-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 680px;
    }

    .barang-table thead {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .barang-table th {
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 12px 14px;
        text-align: left;
    }

    .barang-table td {
        font-size: 12px;
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .barang-table tbody tr:hover {
        background: #f8fbff;
    }

    .badge-kondisi {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 600;
    }

    .kondisi-baik {
        background: #dcfce7;
        color: #15803d;
    }

    .kondisi-servis {
        background: #fef3c7;
        color: #b45309;
    }

    .kondisi-rusak {
        background: #fee2e2;
        color: #b91c1c;
    }

    .badge-ruang {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 600;
        background: #eff6ff;
        color: #1d4ed8;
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
        padding: 12px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 11px;
        color: #64748b;
        flex-wrap: wrap;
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

<div class="page-header-bar">
    <div>
        <h1 class="page-title">Data Barang</h1>
        <p class="page-subtitle">Daftar seluruh barang inventaris per ruangan.</p>
    </div>

    <button type="button"
            class="btn btn-primary btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#modalTambahBarang">
        <i class="fa-solid fa-plus me-1"></i> Tambah Barang
    </button>
</div>

{{-- RINGKASAN --}}
<div class="summary-grid">
    <div class="summary-card">
        <div class="summary-label">Jenis Barang</div>
        <div class="summary-value">{{ $totalBarang ?? 0 }}</div>
    </div>

    <div class="summary-card">
        <div class="summary-label">Total Unit</div>
        <div class="summary-value">{{ $totalUnit ?? 0 }}</div>
    </div>

    <div class="summary-card">
        <div class="summary-label">Kondisi Baik</div>
        <div class="summary-value text-success">{{ $barangBaik ?? 0 }}</div>
    </div>

    <div class="summary-card">
        <div class="summary-label">Perlu Servis / Rusak</div>
        <div class="summary-value text-danger">{{ $barangBermasalah ?? 0 }}</div>
    </div>
</div>

{{-- FILTER --}}
<form action="{{ route('admin.barang.index') }}" method="GET" class="filter-card">
    <input type="text"
           name="q"
           value="{{ request('q') }}"
           class="form-control form-control-sm"
           style="max-width: 260px;"
           placeholder="Cari nama barang atau ruangan...">

    <select name="id_ruang" class="form-select form-select-sm" style="width: 190px;" onchange="this.form.submit()">
        <option value="">Semua Ruangan</option>
        @foreach(($ruangan ?? []) as $r)
            <option value="{{ $r->id_ruang }}" {{ (string) request('id_ruang') === (string) $r->id_ruang ? 'selected' : '' }}>
                {{ $r->nama_ruangan }}
            </option>
        @endforeach
    </select>

    <select name="kondisi" class="form-select form-select-sm" style="width: 170px;" onchange="this.form.submit()">
        <option value="">Semua Kondisi</option>
        <option value="Sangat baik" {{ request('kondisi') === 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
        <option value="Baik" {{ request('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
        <option value="Perlu Servis" {{ request('kondisi') === 'Perlu Servis' ? 'selected' : '' }}>Perlu Servis</option>
        <option value="Rusak" {{ request('kondisi') === 'Rusak' ? 'selected' : '' }}>Rusak</option>
    </select>

    <button type="submit" class="btn btn-primary btn-sm">Filter</button>

    <a href="{{ route('admin.barang.index') }}" class="btn btn-light btn-sm border">Reset</a>
</form>

{{-- TABEL --}}
<div class="table-card">
    <div class="table-responsive">
        <table class="barang-table">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Barang</th>
                    <th>Ruangan</th>
                    <th>Jumlah</th>
                    <th>Kondisi</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    @php
                        $kondisiClass = match($item->kondisi_barang) {
                            'Perlu Servis' => 'kondisi-servis',
                            'Rusak'        => 'kondisi-rusak',
                            default        => 'kondisi-baik',
                        };
                    @endphp
                    <tr>
                        <td>{{ $items->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold text-dark">{{ $item->nama_barang }}</td>
                        <td>
                            <span class="badge-ruang">
                                {{ $item->ruang->nama_ruangan ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $item->jumlah_barang }} unit</td>
                        <td>
                            <span class="badge-kondisi {{ $kondisiClass }}">
                                {{ $item->kondisi_barang }}
                            </span>
                        </td>
                        <td>
                            <button type="button"
                                    class="btn-icon btn-edit-barang"
                                    title="Edit barang"
                                    data-url="{{ route('admin.barang.update', $item->id_barang) }}"
                                    data-id-ruang="{{ $item->id_ruang }}"
                                    data-nama-barang="{{ $item->nama_barang }}"
                                    data-jumlah-barang="{{ $item->jumlah_barang }}"
                                    data-kondisi-barang="{{ $item->kondisi_barang }}">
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
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada data barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer-bar">
        <span>
            Menampilkan {{ $items->firstItem() ?? 0 }} sampai {{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} data barang
        </span>

        {{ $items->links('pagination::bootstrap-5') }}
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
                    <td class="fw-semibold text-dark">
                        <div>{{ $item->nama_barang }}</div>
                        <span class="badge bg-primary-subtle text-primary mt-1">{{ $item->kode_inventaris }}</span>
                    </td>
                </div>

                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label">Jumlah Barang</label>
                        <input type="number" name="jumlah_barang" class="form-control form-control-sm" min="1" value="1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kondisi Barang</label>
                        <select name="kondisi_barang" class="form-select form-select-sm" required>
                            <option value="Sangat baik" {{ request('kondisi') === 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
                            <option value="Baik" {{ request('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Perlu Servis" {{ request('kondisi') === 'Perlu Servis' ? 'selected' : '' }}>Perlu Servis</option>
                            <option value="Rusak" {{ request('kondisi') === 'Rusak' ? 'selected' : '' }}>Rusak</option>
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
                            <option value="Sangat baik" {{ request('kondisi') === 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
                            <option value="Baik" {{ request('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Perlu Servis" {{ request('kondisi') === 'Perlu Servis' ? 'selected' : '' }}>Perlu Servis</option>
                            <option value="Rusak" {{ request('kondisi') === 'Rusak' ? 'selected' : '' }}>Rusak</option>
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

@endsection

@push('scripts')
<script>
    const modalEditEl = document.getElementById('modalEditBarang');
    const modalEdit   = modalEditEl ? new bootstrap.Modal(modalEditEl) : null;
    const formEdit    = document.getElementById('formEditBarang');

    document.querySelectorAll('.btn-edit-barang').forEach(btn => {
        btn.addEventListener('click', function () {
            formEdit.action = this.dataset.url;
            document.getElementById('edit_id_ruang').value       = this.dataset.idRuang;
            document.getElementById('edit_nama_barang').value    = this.dataset.namaBarang;
            document.getElementById('edit_jumlah_barang').value  = this.dataset.jumlahBarang;
            document.getElementById('edit_kondisi_barang').value = this.dataset.kondisiBarang;

            if (modalEdit) modalEdit.show();
        });
    });
</script>
@endpush