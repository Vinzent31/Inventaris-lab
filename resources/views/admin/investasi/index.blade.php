
@extends('admin.layouts.app')

@section('title', 'Investasi & Pengembangan Laboratorium')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(110deg, white, #f0f2ff);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .page-header h1 {
        font-size: 25px;
        font-weight: 600;
        margin-top: 10px;
    }

    .page-header p {
        font-size: 11px;
        color: #666;
        margin-bottom: 0;
    }

    .portal-label {
        display: inline-block;
        padding: 5px 10px;
        background: #e8eaff;
        color: #30267d;
        border-radius: 20px;
        font-size: 10px;
    }

    .info-banner {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px;
        background: #edf2ff;
        border-radius: 10px;
        margin-bottom: 30px;
        font-size: 11px;
        color: #31365b;
    }

    .info-banner i {
        font-size: 18px;
        color: #3158cb;
    }

    .info-banner strong {
        display: block;
        margin-bottom: 4px;
    }

    .catalog-layout {
        display: grid;
        grid-template-columns: minmax(0, 3fr) minmax(190px, 1fr);
        gap: 20px;
    }

    .catalog-title {
        font-size: 16px;
        font-weight: 500;
        margin-bottom: 15px;
    }

    .asset-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .asset-card {
        background: white;
        border-radius: 10px;
        padding: 8px;
        box-shadow: 0 2px 5px #0000000d;
        transition: .2s;
    }

    .asset-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 12px #00000015;
    }

    .asset-image {
        height: 130px;
        position: relative;
        overflow: hidden;
        border-radius: 7px;
        background: #edf2ff;
    }

    .asset-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .stock-label {
        position: absolute;
        top: 7px;
        left: 7px;
        background: #e3fff0;
        color: #008b49;
        padding: 4px 7px;
        font-size: 9px;
        font-weight: 600;
        border-radius: 20px;
    }

    .asset-info {
        padding: 10px 2px 3px;
    }

    .asset-info h5 {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .asset-location {
        color: #5269b5;
        font-size: 9px;
        margin-bottom: 8px;
    }

    .asset-description {
        font-size: 9px;
        color: #777;
        line-height: 1.5;
        min-height: 42px;
    }

    .asset-footer {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-top: 10px;
    }

    .asset-footer .btn {
        flex: 1;
        font-size: 10px;
        padding: 7px 5px;
    }

    .detail-btn {
        width: 28px;
        height: 28px;
        border: 1px solid #eee;
        border-radius: 7px;
        background: #f8f9ff;
        color: #555;
    }

    .side-panel {
        padding-top: 35px;
    }

    .side-link {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px;
        margin-bottom: 8px;
        background: #edf2ff;
        border-radius: 8px;
        color: #201a55;
        text-decoration: none;
        font-size: 10px;
    }

    .side-link.primary {
        background: #0755d8;
        color: white;
    }

    .side-link:hover {
        opacity: .85;
    }

    .status-card {
        background: #edf2ff;
        border-radius: 8px;
        padding: 12px;
        margin-top: 20px;
    }

    .status-card h6 {
        font-size: 9px;
        color: #555;
        margin-bottom: 8px;
    }

    .status-card p {
        font-size: 9px;
        color: #666;
        margin: 0;
        line-height: 1.5;
    }

    @media(max-width: 900px) {
        .catalog-layout {
            grid-template-columns: 1fr;
        }

        .side-panel {
            padding-top: 0;
        }
    }

    @media(max-width: 550px) {
        .asset-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="page-header">

    <span class="portal-label">
        Portal Investasi Lab
    </span>

    <span class="text-secondary ms-2" style="font-size: 10px;">
        T.A. 2025/2026
    </span>

    <h1>Investasi & Pengembangan Laboratorium</h1>

    <p>
        Kelola rencana investasi, pengadaan perangkat komputer,
        jaringan, dan fasilitas laboratorium untuk mendukung
        kegiatan pembelajaran dan praktikum.
    </p>

</div>


{{-- INFORMASI --}}
<div class="info-banner">

    <i class="fa-solid fa-circle-info"></i>

    <div>
        <strong>Kebijakan Investasi Laboratorium</strong>

        Pengadaan investasi dilakukan berdasarkan kebutuhan,
        kondisi, dan penggunaan aset yang tersedia.
        Setiap pengadaan wajib diverifikasi oleh Penanggung Jawab Laboratorium.
    </div>

</div>


{{-- KATALOG DAN SIDEBAR --}}
<div class="catalog-layout">

    <div>

        <h5 class="catalog-title">
            Katalog Aset & Kebutuhan Lab
        </h5>

        <div class="asset-grid">

            @foreach($kategoriAset as $index => $aset)

                <div class="asset-card">

                    <div class="asset-image">

                        <img src="{{ $aset['gambar'] }}"
                             alt="{{ $aset['nama'] }}">

                        <span class="stock-label">
                            <i class="fa-solid fa-check-circle"></i>
                            {{ $aset['tersedia'] }} UNIT TERSEDIA
                        </span>

                    </div>

                    <div class="asset-info">

                        <h5>{{ $aset['nama'] }}</h5>

                        <div class="asset-location">
                            <i class="fa-solid fa-location-dot"></i>

                            {{ $aset['laboratorium'] }}
                            - {{ $aset['kode'] }}
                        </div>

                        <p class="asset-description">
                            {{ $aset['deskripsi'] }}
                        </p>

                        <div class="asset-footer">

                            <a href="#"
                               class="btn btn-primary">
                                <i class="fa-solid fa-gear"></i>
                                Kelola Aset
                            </a>

                            <button type="button"
                                    class="detail-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailModal{{ $index }}">
                                <i class="fa-regular fa-eye"></i>
                            </button>

                        </div>

                    </div>

                </div>

                {{-- MODAL DETAIL --}}
                <div class="modal fade"
                     id="detailModal{{ $index }}"
                     tabindex="-1">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content">

                            <div class="modal-header">

                                <h5 class="modal-title">
                                    {{ $aset['nama'] }}
                                </h5>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal">
                                </button>

                            </div>

                            <div class="modal-body">

                                <img src="{{ $aset['gambar'] }}"
                                     class="img-fluid rounded mb-3"
                                     alt="{{ $aset['nama'] }}">

                                <p>
                                    <strong>Lokasi:</strong>
                                    {{ $aset['laboratorium'] }}
                                </p>

                                <p>
                                    <strong>Kode:</strong>
                                    {{ $aset['kode'] }}
                                </p>

                                <p>
                                    <strong>Unit tersedia:</strong>
                                    {{ $aset['tersedia'] }}
                                </p>

                                <p>
                                    {{ $aset['deskripsi'] }}
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>


    {{-- SIDEBAR KANAN --}}
    <aside class="side-panel">

        <a href="#" class="side-link">
            <i class="fa-solid fa-book"></i>
            SOP & Panduan Lab
        </a>

        <a href="#" class="side-link">
            <i class="fa-regular fa-calendar"></i>
            Jadwal Penggunaan Lab
        </a>

        <a href="#" class="side-link primary">
            <i class="fa-solid fa-file-circle-plus"></i>
            Daftar Investasi
            <span class="badge bg-light text-primary ms-auto">
                2
            </span>
        </a>


        <div class="status-card">

            <h6>STATUS KUOTA</h6>

            <p>
                Pantau jumlah ketersediaan unit
                laboratorium untuk mendukung
                kebutuhan kegiatan.
            </p>

        </div>

    </aside>

</div>

@endsection
