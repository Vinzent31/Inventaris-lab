@extends('admin.layouts.app')

@section('title', 'Form Peminjaman')

@push('styles')
<style>
    .form-pinjam-wrap {
        max-width: 960px;
        margin: 0 auto;
    }

    .pjm-field {
        margin-bottom: 18px;
    }

    .pjm-label {
        font-size: 11.5px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 7px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pjm-req {
        color: #dc2626;
    }

    .pjm-ready-pill {
        background: #dcfce7;
        color: #15803d;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
    }

    .pjm-input-card {
        background: #ffffff;
        border: 1px solid #dbe4f0;
        border-radius: 10px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
    }

    .pjm-input-card:focus-within {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .pjm-input-card i {
        color: #64748b;
        font-size: 13px;
        flex-shrink: 0;
    }

    .pjm-input-card input,
    .pjm-input-card select {
        width: 100%;
        border: 0;
        outline: none;
        background: transparent;
        font-size: 12px;
        color: #0f172a;
        font-weight: 500;
    }

    .pjm-hint {
        font-size: 10.5px;
        color: #64748b;
        margin-top: 6px;
        line-height: 1.4;
    }

    .jadwal-split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .jadwal-box {
        background: #f3f7fc;
        border: 1px solid #dbe4f0;
        border-radius: 10px;
        padding: 10px 12px;
    }

    .jadwal-head {
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .jadwal-head.blue { color: #1d4ed8; }
    .jadwal-head.red  { color: #dc2626; }

    .jadwal-pair {
        display: grid;
        grid-template-columns: 1.35fr 1fr;
        gap: 8px;
    }

    .jadwal-ctrl {
        background: #ffffff;
        border: 1px solid #dbe4f0;
        border-radius: 7px;
        padding: 6px 10px;
        font-size: 11.5px;
        font-weight: 500;
        color: #0f172a;
        width: 100%;
        outline: none;
    }

    .ket-area {
        width: 100%;
        min-height: 82px;
        background: #ffffff;
        border: 1px solid #dbe4f0;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 12px;
        color: #0f172a;
        outline: none;
        resize: vertical;
    }

    .ket-area:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .pjm-footer-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 22px;
        flex-wrap: wrap;
    }

    .btn-simpan-ijau {
        background: #059669;
        color: #ffffff;
        border: 0;
        font-size: 11.5px;
        font-weight: 700;
        padding: 9px 18px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
    }

    .btn-simpan-ijau:hover {
        background: #047857;
    }

    .btn-kembali-gelap {
        background: #1e293b;
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 600;
        padding: 9px 18px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-kembali-gelap:hover {
        background: #0f172a;
        color: #ffffff;
    }

    .btn-reset-pjm {
        background: transparent;
        border: 0;
        color: #475569;
        font-size: 11.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .jadwal-split,
        .jadwal-pair {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

@if($errors->any())
    <div class="alert alert-danger py-2 px-3 small mb-3">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-pinjam-wrap">
    <form action="{{ route('admin.peminjaman.store') }}" method="POST" id="formCreatePeminjaman">
        @csrf

        <div class="pjm-field">
            <label class="pjm-label" for="peminjam">
                <span>Nama Siswa<span class="pjm-req">*</span></span>
            </label>
            <div class="pjm-input-card">
                <i class="fa-solid fa-user-plus"></i>
                <input type="text"
                       id="peminjam"
                       name="peminjam"
                       value="{{ old('peminjam') }}"
                       placeholder="Masukkan nama peminjam, NIS/NIM, atau kelas/jurusan..."
                       required>
            </div>
            <div class="pjm-hint">
                <i class="fa-solid fa-circle-info me-1"></i>
                Pastikan identitas peminjam tercatat jelas untuk keperluan sirkulasi laboratorium.
            </div>
        </div>

        <div class="pjm-field">
            <label class="pjm-label" for="id_barang">
                <span>Aset Inventaris Lab <span class="pjm-req">*</span></span>
                <span class="pjm-ready-pill">Tersedia: {{ $totalTersedia ?? 0 }} Unit Siap Pakai</span>
            </label>
            <div class="pjm-input-card">
                <i class="fa-solid fa-laptop"></i>
                <select id="id_barang" name="id_barang" required>
                    <option value="" disabled selected>Pilih Barang Inventaris</option>
                    @foreach(($barangs ?? []) as $brg)
                        <option value="{{ $brg->id_barang }}" {{ (string) old('id_barang') === (string) $brg->id_barang ? 'selected' : '' }}>
                            {{ $brg->nama_barang }} ({{ $brg->jumlah_barang }} unit) - {{ $brg->ruang->nama_ruangan ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="pjm-field">
            <label class="pjm-label" for="jumlah_barang">
                <span>Jumlah Barang <span class="pjm-req">*</span></span>
            </label>
            <div class="pjm-input-card">
                <i class="fa-solid fa-hashtag"></i>
                <input type="number"
                       id="jumlah_barang"
                       name="jumlah_barang"
                       min="1"
                       value="{{ old('jumlah_barang', 1) }}"
                       required>
            </div>
            <div class="pjm-hint">
                Masukkan jumlah unit barang yang dipinjam.
            </div>
        </div>

        <div class="pjm-field">
            <label class="pjm-label">
                <span>Jadwal &amp; Batas Waktu Pengembalian <span class="pjm-req">*</span></span>
            </label>

            <div class="jadwal-split">
                <div class="jadwal-box">
                    <div class="jadwal-head blue">
                        <i class="fa-regular fa-calendar"></i> WAKTU AMBIL / MULAI PEMINJAMAN
                    </div>
                    <div class="jadwal-pair">
                        <input type="date" id="tgl_pinjam" name="tanggal_pinjam" class="jadwal-ctrl"
                               value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                        <input type="time" id="jam_pinjam" name="jam_pinjam" class="jadwal-ctrl"
                               value="{{ old('jam_pinjam', '09:00') }}" required>
                    </div>
                </div>

                <div class="jadwal-box">
                    <div class="jadwal-head red">
                        <i class="fa-regular fa-calendar-xmark"></i> TARGET PENGEMBALIAN (BATAS WAKTU)
                    </div>
                    <div class="jadwal-pair">
                        <input type="date" id="tgl_kembali" name="tanggal_kembali" class="jadwal-ctrl"
                               value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+2 days'))) }}" required>
                        <input type="time" id="jam_kembali" name="jam_kembali" class="jadwal-ctrl"
                               value="{{ old('jam_kembali', '16:00') }}" required>
                    </div>
                </div>
            </div>

            <div class="pjm-hint">
                Durasi terhitung: <strong id="durasiHitung">2 Hari, 7 Jam</strong>. Sanksi keterlambatan berlaku otomatis jika melewati toleransi 30 menit.
            </div>
        </div>

        <div class="pjm-field">
            <label class="pjm-label" for="status_awal">
                <span>Status Awal Peminjaman <span class="pjm-req">*</span></span>
            </label>
            <div class="pjm-input-card">
                <i class="fa-regular fa-flag"></i>
                <select id="status_awal" name="status_awal" required>
                    <option value="dipinjam" {{ old('status_awal', 'dipinjam') === 'dipinjam' ? 'selected' : '' }}>
                        DIPINJAM — Barang resmi diserahkan ke peminjam
                    </option>
                    <option value="menunggu_approval" {{ old('status_awal') === 'menunggu_approval' ? 'selected' : '' }}>
                        MENUNGGU APPROVAL — Menunggu verifikasi asisten lab
                    </option>
                </select>
            </div>
            <div class="pjm-hint">
                Gunakan status Dipinjam saat serah terima barang sedang diproses dan kunci loker diserahkan.
            </div>
        </div>

        <div class="pjm-field">
            <label class="pjm-label" for="keterangan">
                <span>Laporan / Keterangan</span>
            </label>
            <textarea id="keterangan"
                      name="keterangan"
                      class="ket-area"
                      placeholder="Tuliskan keperluan praktikum/kegiatan dan kelengkapan fisik barang...">{{ old('keterangan') }}</textarea>
        </div>

        <div class="pjm-footer-bar">
            <div class="d-flex align-items-center gap-2">
                <button type="submit" class="btn-simpan-ijau">
                    <i class="fa-regular fa-circle-check"></i> SIMPAN PEMINJAMAN
                </button>
                <a href="{{ route('admin.peminjaman.index') }}" class="btn-kembali-gelap">Kembali</a>
            </div>

            <button type="button" class="btn-reset-pjm" id="btnResetPjm">
                <i class="fa-solid fa-rotate-right"></i> Reset Formulir
            </button>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
    (function () {
        const tglPinjam   = document.getElementById('tgl_pinjam');
        const jamPinjam   = document.getElementById('jam_pinjam');
        const tglKembali  = document.getElementById('tgl_kembali');
        const jamKembali  = document.getElementById('jam_kembali');
        const durasiEl    = document.getElementById('durasiHitung');
        const formPjm     = document.getElementById('formCreatePeminjaman');
        const resetPjmBtn = document.getElementById('btnResetPjm');

        function updateDurasi() {
            if (!tglPinjam?.value || !tglKembali?.value || !durasiEl) return;
            const start = new Date(`${tglPinjam.value}T${jamPinjam?.value || '00:00'}`);
            const end   = new Date(`${tglKembali.value}T${jamKembali?.value || '00:00'}`);
            const diff  = end - start;

            if (isNaN(diff) || diff <= 0) {
                durasiEl.textContent = '0 Hari, 0 Jam';
                return;
            }

            const totalHours = Math.floor(diff / (1000 * 60 * 60));
            const days = Math.floor(totalHours / 24);
            const hours = totalHours % 24;
            durasiEl.textContent = `${days} Hari, ${hours} Jam`;
        }

        [tglPinjam, jamPinjam, tglKembali, jamKembali].forEach(el => {
            el?.addEventListener('change', updateDurasi);
        });

        resetPjmBtn?.addEventListener('click', function () {
            formPjm?.reset();
            updateDurasi();
        });

        updateDurasi();
    })();
</script>
@endpush