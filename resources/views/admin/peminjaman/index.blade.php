
@extends('admin.layouts.app')

@section('title', 'Manajemen Peminjaman')

@push('styles')
<style>
    .sirkulasi-banner {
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

    .sirkulasi-badge {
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

    .sirkulasi-title {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px;
        letter-spacing: -0.3px;
    }

    .sirkulasi-sub {
        font-size: 12px;
        color: #475569;
        margin: 0;
        max-width: 560px;
        line-height: 1.5;
    }

    .sirkulasi-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 195px;
    }

    .btn-ajukan-blue {
        background: #1d4ed8;
        color: #ffffff;
        border: 0;
        font-size: 11.5px;
        font-weight: 600;
        padding: 8px 14px;
        border-radius: 9px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        box-shadow: 0 4px 10px rgba(29, 78, 216, 0.22);
    }

    .btn-ajukan-blue:hover {
        background: #1e40af;
        color: #ffffff;
    }

    .btn-sirkulasi-light {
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

    .btn-sirkulasi-light:hover {
        background: #f8fafc;
    }

    .panel-sirkulasi {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }

    .tabs-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .tab-pill {
        border: 1px solid transparent;
        background: #f8fafc;
        color: #475569;
        font-size: 11.5px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 9px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .tab-pill.active {
        background: #0f172a;
        color: #ffffff;
    }

    .tab-num {
        font-size: 10px;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.18);
    }

    .tab-pill:not(.active) .tab-num {
        background: #e2e8f0;
        color: #334155;
    }

    .tab-num.amber { background: #fef3c7; color: #b45309; }
    .tab-num.blue  { background: #dbeafe; color: #1d4ed8; }
    .tab-num.red   { background: #fee2e2; color: #dc2626; }

    .filter-sirkulasi {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-sirkulasi {
        flex: 1;
        min-width: 220px;
        position: relative;
    }

    .search-sirkulasi i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 11.5px;
    }

    .search-sirkulasi input {
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 7px 12px 7px 32px;
        font-size: 11.5px;
        outline: none;
    }

    .ctrl-sirkulasi {
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 7px 11px;
        font-size: 11.5px;
        color: #334155;
        background: #ffffff;
        outline: none;
    }

    .tabel-sirkulasi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    }

    .tbl-peminjaman {
        width: 100%;
        border-collapse: collapse;
        min-width: 820px;
    }

    .tbl-peminjaman thead {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .tbl-peminjaman th {
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.6px;
        color: #64748b;
        text-transform: uppercase;
        padding: 11px 14px;
        text-align: left;
    }

    .tbl-peminjaman td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 11.5px;
    }

    .tbl-peminjaman tr.is-overdue {
        background: #fffafb;
    }

    .tbl-peminjaman tbody tr:hover {
        background: #f8fbff;
    }

    .inisial-bulat {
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

    .kode-aset-badge {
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

    .pill-pinjam {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10px;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .p-terlambat { background: #fef2f2; color: #dc2626; }
    .p-aktif     { background: #eff6ff; color: #1d4ed8; }
    .p-menunggu  { background: #fef3c7; color: #b45309; }
    .p-selesai   { background: #ecfdf5; color: #059669; }

    .btn-aksi-sq {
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

    .btn-aksi-sq.blue-solid {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #ffffff;
    }

    .btn-aksi-sq.approve-btn {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #059669;
    }

    .btn-aksi-sq.approve-btn:hover {
        background: #059669;
        border-color: #059669;
        color: #ffffff;
    }

    .btn-aksi-sq.tolak-btn {
        background: #fef2f2;
        border-color: #fecaca;
        color: #dc2626;
    }

    .btn-aksi-sq.tolak-btn:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }

    .btn-aksi-sq.delete-btn {
        background: #fef2f2;
        border-color: #fecaca;
        color: #dc2626;
    }

    .btn-aksi-sq.delete-btn:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }

    .footer-peminjaman {
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        font-size: 11px;
        color: #64748b;
        flex-wrap: wrap;
    }

    .footer-peminjaman .pagination {
        margin-bottom: 0;
        gap: 4px;
    }

    .footer-peminjaman .page-item .page-link {
        padding: 4px 9px;
        font-size: 11px;
        line-height: 1.25;
        border-radius: 7px;
        min-width: 28px;
        text-align: center;
    }

    .footer-peminjaman .page-item:first-child .page-link,
    .footer-peminjaman .page-item:last-child .page-link {
        border-radius: 7px;
    }

    @media (max-width: 900px) {
        .sirkulasi-banner {
            flex-direction: column;
        }

        .sirkulasi-actions {
            width: 100%;
            flex-direction: row;
            flex-wrap: wrap;
        }
    }
</style>
@endpush

@section('content')

{{-- ALERT SUKSES --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
        <i class="fa-solid fa-circle-check me-1"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ALERT ERROR --}}
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-1"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-1"></i>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- BANNER --}}
<div class="sirkulasi-banner">
    <div>
        <div class="sirkulasi-badge">MODUL SIRKULASI V2</div>
        <h1 class="sirkulasi-title">Manajemen Peminjaman Inventaris Lab</h1>
        <p class="sirkulasi-sub">
            Kelola permohonan peminjaman, pantau unit yang sedang digunakan siswa &amp; guru, serta verifikasi kelengkapan kondisi fisik saat pengembalian alat.
        </p>
    </div>

    <div class="sirkulasi-actions">
        <a href="{{ route('admin.peminjaman.create') }}" class="btn-ajukan-blue">
            <i class="fa-solid fa-circle-plus"></i> Ajukan Peminjaman Baru
        </a>

        <button type="button" class="btn-sirkulasi-light" id="btnEksporPeminjaman">
            <i class="fa-solid fa-arrow-up-from-bracket"></i> Ekspor Laporan
        </button>
    </div>
</div>

{{-- PANEL FILTER DAN TAB --}}
<div class="panel-sirkulasi">

    <div class="tabs-top">
        <div class="d-flex align-items-center gap-2 flex-wrap">

            <a href="{{ route('admin.peminjaman.index', array_merge(request()->except('tab', 'page'), ['tab' => 'semua'])) }}"
               class="tab-pill {{ ($tab ?? 'semua') === 'semua' ? 'active' : '' }}">
                Semua Peminjaman
                <span class="tab-num">{{ $counts['semua'] ?? 0 }}</span>
            </a>

            <a href="{{ route('admin.peminjaman.index', array_merge(request()->except('tab', 'page'), ['tab' => 'aktif'])) }}"
               class="tab-pill {{ ($tab ?? '') === 'aktif' ? 'active' : '' }}">
                Aktif Dipinjam
                <span class="tab-num blue">{{ $counts['aktif'] ?? 0 }}</span>
            </a>

            <a href="{{ route('admin.peminjaman.index', array_merge(request()->except('tab', 'page'), ['tab' => 'dikembalikan'])) }}"
               class="tab-pill {{ ($tab ?? '') === 'dikembalikan' ? 'active' : '' }}">
                Dikembalikan
                <span class="tab-num">{{ $counts['dikembalikan'] ?? 0 }}</span>
            </a>

        </div>

     
    </div>

    {{-- FORM FILTER --}}
    <form action="{{ route('admin.peminjaman.index') }}"
          method="GET"
          class="filter-sirkulasi"
          id="filterPeminjamanForm">

        @if(request('tab'))
            <input type="hidden" name="tab" value="{{ request('tab') }}">
        @endif

        @if(request('per_page'))
            <input type="hidden" name="per_page" value="{{ request('per_page') }}">
        @endif

        <div class="search-sirkulasi">
            <i class="fa-solid fa-magnifying-glass"></i>

            <input type="text"
                   id="cariPeminjaman"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Cari nama peminjam">
        </div>

        <select name="status" class="ctrl-sirkulasi" onchange="this.form.submit()">
            <option value="">Status: Semua</option>

            <option value="dipinjam"
                {{ request('status') === 'dipinjam' ? 'selected' : '' }}>
                Dipinjam
            </option>

            <option value="dikembalikan"
                {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>
                Dikembalikan
            </option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm">
            Cari
        </button>

        <a href="{{ route('admin.peminjaman.index') }}"
           class="btn btn-light btn-sm border">
            Reset
        </a>
    </form>
</div>

{{-- TABEL PEMINJAMAN --}}
<div class="tabel-sirkulasi-card">

    <div class="table-responsive">

        <table class="tbl-peminjaman" id="tabelPeminjaman">

            <thead>
                <tr>
                    <th>KODE &amp; PEMINJAM</th>
                    <th>ASET INVENTARIS</th>
                    <th>JADWAL &amp; DURASI</th>
                    <th>STATUS PEMINJAMAN</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>

                @forelse($peminjamans as $row)

                    @php
                        $namaPeminjam = $row->nama_peminjam ?? 'Peminjam';

                        $parts = preg_split('/\s+/', trim($namaPeminjam));

                        $inisial = strtoupper(
                            substr($parts[0] ?? 'P', 0, 1) .
                            substr($parts[1] ?? ($parts[0] ?? 'M'), 0, 1)
                        );

                        $statusRaw = strtolower($row->status_peminjaman ?? 'dipinjam');

                        $isSelesai = $statusRaw === 'dikembalikan'
                            || !is_null($row->waktu_pengembalian);

                        $tglPinjam = !empty($row->waktu_peminjaman)
                            ? \Illuminate\Support\Carbon::parse($row->waktu_peminjaman)
                            : null;

                        $tglKembali = !empty($row->waktu_pengembalian)
                            ? \Illuminate\Support\Carbon::parse($row->waktu_pengembalian)
                            : null;

                        $isOverdue = !$isSelesai
                            && $tglPinjam
                            && $tglPinjam->lt(now()->subDays(3));

                        $pillClass = $isSelesai
                            ? 'p-selesai'
                            : ($isOverdue ? 'p-terlambat' : 'p-aktif');

                        $statusLabel = $isSelesai
                            ? 'Dikembalikan'
                            : 'Dipinjam';

                        $namaBarang = $row->barang->nama_barang ?? 'Barang Lab';

                        $ruangNama = $row->barang->ruang->nama_ruangan ?? '-';

                        $kodeAset = 'BRG-' . str_pad(
                            (string) ($row->id_barang ?? 0),
                            3,
                            '0',
                            STR_PAD_LEFT
                        );

                        $identitasExtra = collect([
                            $row->nis ?? null,
                            $row->kelas_jurusan ?? null
                        ])->filter()->implode(' • ');

                        $infoDenda = $row->hitungDenda();

                        $hariTelat = $infoDenda['hari'] ?? 0;
                        $nominalDenda = $infoDenda['denda'] ?? 0;
                    @endphp

                    <tr class="{{ $isOverdue ? 'is-overdue' : '' }}">

                        {{-- KODE DAN IDENTITAS PEMINJAM --}}
                        {{-- Checkbox lama sudah dihapus --}}
                        <td>
                            <div class="d-flex align-items-center gap-2">

                                <div class="inisial-bulat">
                                    {{ $inisial }}
                                </div>

                                <div>
                                    <div class="fw-bold text-dark nama-pjm-val">
                                        {{ $namaPeminjam }}
                                    </div>

                                    <div class="text-muted" style="font-size: 10px;">
                                        ID #{{ $row->id_peminjaman }}

                                        @if($identitasExtra !== '')
                                            • {{ $identitasExtra }}
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </td>

                        {{-- ASET INVENTARIS --}}
                        <td>
                            <div class="kode-aset-badge kode-pjm-val">
                                {{ $kodeAset }}
                            </div>

                            <div class="fw-bold text-dark barang-pjm-val">
                                {{ $namaBarang }}
                            </div>

                            <div class="text-muted" style="font-size: 10px;">
                                {{ $row->jumlah_barang }} Unit • {{ $ruangNama }}
                            </div>
                        </td>

                        {{-- JADWAL DAN DURASI --}}
                        <td>
                            <div class="fw-semibold {{ $isOverdue ? 'text-danger' : 'text-dark' }}"
                                 style="font-size: 10.5px;">

                                Pinjam:
                                {{ $tglPinjam ? $tglPinjam->format('d M Y, H:i') : '-' }}

                                @if($nominalDenda > 0)
                                    <div class="text-danger fw-bold mt-1"
                                         style="font-size: 10px;">
                                        Denda ({{ $hariTelat }} hr):
                                        Rp {{ number_format($nominalDenda, 0, ',', '.') }}
                                    </div>
                                @endif
                            </div>

                            <div class="text-muted" style="font-size: 10px;">
                                Kembali:
                                {{ $tglKembali
                                    ? $tglKembali->format('d M Y, H:i')
                                    : 'Belum dikembalikan' }}
                            </div>
                        </td>

                        {{-- STATUS --}}
                        <td>
                            <span class="pill-pinjam {{ $pillClass }} status-pjm-val">
                                <span style="width:5px;height:5px;border-radius:50%;background:currentColor;"></span>

                                {{ $statusLabel }}

                                @if($isOverdue)
                                    <span style="font-size:9px;">• Terlambat</span>
                                @endif
                            </span>
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <div class="d-flex align-items-center gap-1">

                                @if(!$isSelesai)

                                    {{-- Tombol pengembalian --}}
                                    <form
                                        action="{{ route('admin.peminjaman.kembalikan', $row->id_peminjaman) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Tandai peminjaman ini sudah dikembalikan? Stok barang akan ditambahkan kembali.')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn-aksi-sq blue-solid"
                                                title="Tandai Dikembalikan">
                                            <i class="fa-solid fa-box-archive"></i>
                                        </button>
                                    </form>

                                @else

                                    {{-- Tombol hapus setelah dikembalikan --}}
                                    <form
                                        action="{{ route('admin.peminjaman.destroy', $row->id_peminjaman) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data peminjaman ini secara permanen?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-aksi-sq delete-btn"
                                                title="Hapus Peminjaman">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                @endif

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Belum ada data peminjaman di database.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    {{-- FOOTER TABEL --}}
    <div class="footer-peminjaman">

        <div class="d-flex align-items-center gap-3 flex-wrap">

            <span>
                Menampilkan
                <strong>
                    {{ $peminjamans->firstItem() ?? 0 }} -
                    {{ $peminjamans->lastItem() ?? 0 }}
                </strong>

                dari
                <strong>{{ $peminjamans->total() }}</strong>
                total transaksi
            </span>

            <span>
                Baris per halaman:

                <select id="perPagePjm" class="ctrl-sirkulasi py-1 px-2 ms-1">

                    @foreach([5, 10, 25, 50] as $pp)

                        <option value="{{ $pp }}"
                            {{ (int) request('per_page', 10) === $pp ? 'selected' : '' }}>
                            {{ $pp }}
                        </option>

                    @endforeach

                </select>
            </span>

        </div>

        {{ $peminjamans->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection

@push('scripts')

{{-- Library Excel XLSX --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>

    // ==========================================
    // PER PAGE
    // ==========================================

    const perPagePjm = document.getElementById('perPagePjm');
    const filterPjmForm = document.getElementById('filterPeminjamanForm');

    if (perPagePjm && filterPjmForm) {

        perPagePjm.addEventListener('change', function () {

            let inputPp = filterPjmForm.querySelector('input[name="per_page"]');

            if (!inputPp) {

                inputPp = document.createElement('input');

                inputPp.type = 'hidden';
                inputPp.name = 'per_page';

                filterPjmForm.appendChild(inputPp);
            }

            inputPp.value = this.value;

            filterPjmForm.submit();
        });
    }


    // ==========================================
    // EXPORT EXCEL XLSX
    // ==========================================

    const btnEksporPjm = document.getElementById('btnEksporPeminjaman');

    if (btnEksporPjm) {

        btnEksporPjm.addEventListener('click', function () {

            if (typeof XLSX === 'undefined') {

                alert('Library Excel gagal dimuat. Periksa koneksi internet.');

                return;
            }

            const rows = document.querySelectorAll(
                '#tabelPeminjaman tbody tr'
            );

            const dataExcel = [

                [
                    'ID Peminjaman',
                    'Nama Peminjam',
                    'Kode Aset',
                    'Nama Barang',
                    'Jadwal Peminjaman',
                    'Waktu Pengembalian',
                    'Status'
                ]

            ];

            rows.forEach(tr => {

                // Abaikan baris kosong
                if (tr.querySelector('td[colspan]')) {
                    return;
                }

                const nama = tr.querySelector('.nama-pjm-val')
                    ?.textContent.trim();

                if (!nama) {
                    return;
                }

                const idText = tr.cells[0]?.innerText.trim() || '';

                const id = idText.match(/ID\s*#(\d+)/)?.[1] || '';

                const kode = tr.querySelector('.kode-pjm-val')
                    ?.textContent.trim() || '';

                const barang = tr.querySelector('.barang-pjm-val')
                    ?.textContent.trim() || '';

                const jadwal = tr.cells[2]?.innerText
                    .replace(/\s+/g, ' ')
                    .trim() || '';

                const status = tr.querySelector('.status-pjm-val')
                    ?.textContent.trim() || '';

                dataExcel.push([

                    id,
                    nama,
                    kode,
                    barang,
                    jadwal,
                    status.includes('Dikembalikan')
                        ? 'Dikembalikan'
                        : 'Dipinjam'

                ]);
            });

            if (dataExcel.length === 1) {

                alert('Tidak ada data peminjaman untuk diekspor.');

                return;
            }

            // Membuat worksheet
            const worksheet = XLSX.utils.aoa_to_sheet(dataExcel);

            // Lebar kolom
            worksheet['!cols'] = [
                { wch: 15 },
                { wch: 25 },
                { wch: 15 },
                { wch: 25 },
                { wch: 30 },
                { wch: 25 },
                { wch: 18 }
            ];

            // Membuat workbook
            const workbook = XLSX.utils.book_new();

            XLSX.utils.book_append_sheet(
                workbook,
                worksheet,
                'Data Peminjaman'
            );

            // Tanggal lokal
            const now = new Date();

            const tanggal = [
                now.getFullYear(),
                String(now.getMonth() + 1).padStart(2, '0'),
                String(now.getDate()).padStart(2, '0')
            ].join('-');

            // Download file Excel
            XLSX.writeFile(
                workbook,
                `Laporan_Peminjaman_${tanggal}.xlsx`
            );

        });
    }


    // ==========================================
    // PENCARIAN TABEL
    // ==========================================

    const inputCariPjm = document.getElementById('cariPeminjaman');

    if (inputCariPjm) {

        inputCariPjm.addEventListener('input', function () {

            const term = this.value.toLowerCase().trim();

            const rows = document.querySelectorAll(
                '#tabelPeminjaman tbody tr'
            );

            rows.forEach(tr => {

                if (tr.querySelector('td[colspan]')) {
                    return;
                }

                const text = tr.textContent.toLowerCase();

                tr.style.display = text.includes(term) ? '' : 'none';

            });
        });
    }

</script>

@endpush
