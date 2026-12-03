
@extends('admin.layouts.app')

@section('title', 'Tambah Peminjaman')

@push('styles')
<style>
    .form-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
    }

    .form-title {
        font-size: 22px;
        font-weight: 700;
        color: #172554;
        margin-bottom: 6px;
    }

    .form-description {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 26px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .form-control {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        outline: none;
        font-size: 14px;
        color: #1e293b;
        background: #fff;
        transition: .2s;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 110px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #e5e7eb;
    }

    .btn-form {
        padding: 11px 20px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-cancel {
        color: #475569;
        background: #f1f5f9;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
    }

    .btn-submit {
        color: white;
        background: #2563eb;
    }

    .btn-submit:hover {
        background: #1d4ed8;
    }

    .alert {
        padding: 14px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert-danger {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .field-error {
        font-size: 12px;
        color: #dc2626;
    }

    @media(max-width: 640px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 20px;
        }

        .form-group.full {
            grid-column: auto;
        }
    }
</style>
@endpush

@section('content')
<div class="form-container">

    <div class="form-card">

        <h1 class="form-title">Tambah Peminjaman</h1>
        <p class="form-description">
            Lengkapi informasi peminjam dan barang yang akan dipinjam.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan!</strong>
                <ul class="mt-2 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.peminjaman.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label for="peminjam" class="form-label">
                        Nama Peminjam
                    </label>

                    <input
                        type="text"
                        name="peminjam"
                        id="peminjam"
                        class="form-control"
                        placeholder="Masukkan nama peminjam"
                        value="{{ old('peminjam') }}"
                        required
                    >

                    @error('peminjam')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="id_barang" class="form-label">
                        Barang Inventaris
                    </label>

                    <select
                        name="id_barang"
                        id="id_barang"
                        class="form-control"
                        required
                    >
                        <option value="" disabled
                            @selected(!old('id_barang'))>
                            Pilih barang
                        </option>

                        @foreach ($barangs as $brg)
                            <option
                                value="{{ $brg->id_barang }}"
                                @selected(old('id_barang') == $brg->id_barang)
                            >
                                {{ $brg->nama_barang }}
                            </option>
                        @endforeach
                    </select>

                    @error('id_barang')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_pinjam" class="form-label">
                        Tanggal Peminjaman
                    </label>

                    <input
                        type="date"
                        name="tanggal_pinjam"
                        id="tanggal_pinjam"
                        class="form-control"
                        value="{{ old('tanggal_pinjam') }}"
                        required
                    >

                    @error('tanggal_pinjam')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jam_pinjam" class="form-label">
                        Jam Peminjaman
                    </label>

                    <input
                        type="time"
                        name="jam_pinjam"
                        id="jam_pinjam"
                        class="form-control"
                        value="{{ old('jam_pinjam') }}"
                        required
                    >

                    @error('jam_pinjam')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_kembali" class="form-label">
                        Rencana Tanggal Pengembalian
                    </label>

                    <input
                        type="date"
                        name="tanggal_kembali"
                        id="tanggal_kembali"
                        class="form-control"
                        value="{{ old('tanggal_kembali') }}"
                        required
                    >

                    @error('tanggal_kembali')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jam_kembali" class="form-label">
                        Rencana Jam Pengembalian
                    </label>

                    <input
                        type="time"
                        name="jam_kembali"
                        id="jam_kembali"
                        class="form-control"
                        value="{{ old('jam_kembali') }}"
                        required
                    >

                    @error('jam_kembali')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="keterangan" class="form-label">
                        Keterangan
                    </label>

                    <textarea
                        name="keterangan"
                        id="keterangan"
                        class="form-control"
                        placeholder="Tambahkan keterangan jika diperlukan"
                    >{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <a
                    href="{{ route('admin.peminjaman.index') }}"
                    class="btn-form btn-cancel"
                >
                    Batal
                </a>

                <button type="submit" class="btn-form btn-submit">
                    Simpan Peminjaman
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
