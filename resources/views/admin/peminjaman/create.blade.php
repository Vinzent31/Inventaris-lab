<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Form Peminjaman - Inventaris Sekolah</title>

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

        /* TOP NAVBAR */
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

        /* FORM CONTAINER */
        .form-container {
            max-width: 960px;
            margin: 26px auto 46px;
            padding: 0 20px;
        }

        .field-group {
            margin-bottom: 18px;
        }

        .field-label {
            font-size: 11.5px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 7px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .req-star {
            color: #dc2626;
        }

        .available-pill {
            background: #dcfce7;
            color: #15803d;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 6px;
        }

        .input-card {
            background: #ffffff;
            border: 1px solid #dbe4f0;
            border-radius: 10px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
        }

        .input-card:focus-within {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .input-card i.leading-icon {
            color: #64748b;
            font-size: 13px;
            flex-shrink: 0;
        }

        .input-card input,
        .input-card select {
            width: 100%;
            border: 0;
            outline: none;
            background: transparent;
            font-size: 12px;
            color: #0f172a;
            font-weight: 500;
        }

        .field-hint {
            font-size: 10.5px;
            color: #64748b;
            margin-top: 6px;
            line-height: 1.4;
        }

        /* SCHEDULE SPLIT CARDS */
        .schedule-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .schedule-box {
            background: #f3f7fc;
            border: 1px solid #dbe4f0;
            border-radius: 10px;
            padding: 10px 12px;
        }

        .schedule-title {
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .schedule-title.blue {
            color: #1d4ed8;
        }

        .schedule-title.red {
            color: #dc2626;
        }

        .time-pair {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 8px;
        }

        .mini-input {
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

        .mini-input:focus {
            border-color: #2563eb;
        }

        .note-textarea {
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

        .note-textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        /* BOTTOM ACTIONS */
        .form-actions-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 22px;
            flex-wrap: wrap;
        }

        .btn-save-green {
            background: #059669;
            color: #ffffff;
            border: 0;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.3px;
            padding: 9px 18px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(5, 150, 105, 0.22);
        }

        .btn-save-green:hover {
            background: #047857;
        }

        .btn-back-dark {
            background: #1e293b;
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 600;
            padding: 9px 18px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-back-dark:hover {
            background: #0f172a;
            color: #ffffff;
        }

        .btn-reset-link {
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

        .btn-reset-link:hover {
            color: #0f172a;
        }

        @media (max-width: 768px) {
            .schedule-grid,
            .time-pair {
                grid-template-columns: 1fr;
            }
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>

    {{-- TOP NAVBAR --}}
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
                <li><a href="{{ route('admin.ruangan.index') }}">Data Barang</a></li>
                <li><a href="{{ route('admin.dashboard') }}" class="active">Data Peminjaman</a></li>
                <li><a href="{{ route('admin.ruangan.index') }}">Data Pengembalian</a></li>
            </ul>

            <a href="{{ route('admin.dashboard') }}" class="btn-admin-badge">
                <i class="fa-solid fa-right-to-bracket"></i> Dashboard Admin
            </a>
        </div>
    </nav>

    <div class="form-container">
        @if($errors->any())
            <div class="alert alert-danger py-2 px-3 small mb-3">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.peminjaman.store') }}" method="POST" id="formPeminjaman">
            @csrf

            {{-- NAMA SISWA / MAHASISWA --}}
            <div class="field-group">
                <label class="field-label" for="peminjam">
                    <span>Nama Siswa / Mahasiswa <span class="req-star">*</span></span>
                </label>
                <div class="input-card">
                    <i class="fa-solid fa-user-plus leading-icon"></i>
                    <input type="text"
                           id="peminjam"
                           name="peminjam"
                           value="{{ old('peminjam', 'Dinda Dwi Lestari- 10121088 (Teknik Informatika S1)') }}"
                           required>
                </div>
                <div class="field-hint">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    NIM: 10121088 • Semester 7 • Bebas tanggungan denda laboratorium
                </div>
            </div>

            {{-- ASET INVENTARIS LAB --}}
            <div class="field-group">
                <label class="field-label" for="aset_select">
                    <span>Aset Inventaris Lab <span class="req-star">*</span></span>
                    <span class="available-pill">Tersedia: 4 Unit Siap Pakai</span>
                </label>
                <div class="input-card">
                    <i class="fa-solid fa-laptop leading-icon"></i>
                    <select id="aset_select" name="kode_aset" required>
                        <option value="LAB-LP-014" selected>Laptop ASUS ROG Zephyrus G14 (LAB-LP-014) - Rak A3</option>
                        <option value="LAB-NB-014">Dell Precision 5570 Mobile Workstation (LAB-NB-014) - Rak A1</option>
                        <option value="LAB-PC-042">iMac 27" 5K Retina (LAB-PC-042) - Meja 04 Lab Multimedia</option>
                        <option value="LAB-PJ-002">Projector Epson EB-2250U 5000 Lumens (LAB-PJ-002) - Lemari B2</option>
                    </select>
                </div>
            </div>

            {{-- JADWAL & BATAS WAKTU PENGEMBALIAN --}}
            <div class="field-group">
                <label class="field-label">
                    <span>Jadwal &amp; Batas Waktu Pengembalian <span class="req-star">*</span></span>
                </label>

                <div class="schedule-grid">
                    <div class="schedule-box">
                        <div class="schedule-title blue">
                            <i class="fa-regular fa-calendar"></i> WAKTU AMBIL / MULAI PEMINJAMAN
                        </div>
                        <div class="time-pair">
                            <input type="date"
                                   id="tgl_mulai"
                                   name="tanggal_pinjam"
                                   class="mini-input"
                                   value="{{ old('tanggal_pinjam', '2024-10-24') }}"
                                   required>
                            <input type="time"
                                   id="jam_mulai"
                                   name="jam_pinjam"
                                   class="mini-input"
                                   value="{{ old('jam_pinjam', '09:00') }}"
                                   required>
                        </div>
                    </div>

                    <div class="schedule-box">
                        <div class="schedule-title red">
                            <i class="fa-regular fa-calendar-xmark"></i> TARGET PENGEMBALIAN (BATAS WAKTU)
                        </div>
                        <div class="time-pair">
                            <input type="date"
                                   id="tgl_kembali"
                                   name="tanggal_kembali"
                                   class="mini-input"
                                   value="{{ old('tanggal_kembali', '2024-10-26') }}"
                                   required>
                            <input type="time"
                                   id="jam_kembali"
                                   name="jam_kembali"
                                   class="mini-input"
                                   value="{{ old('jam_kembali', '16:00') }}"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="field-hint">
                    Durasi terhitung: <strong id="durasiText">2 Hari, 7 Jam</strong>. Sanksi keterlambatan berlaku otomatis jika melewati toleransi 30 menit.
                </div>
            </div>

            {{-- STATUS AWAL PEMINJAMAN --}}
            <div class="field-group">
                <label class="field-label" for="status_awal">
                    <span>Status Awal Peminjaman <span class="req-star">*</span></span>
                </label>
                <div class="input-card">
                    <i class="fa-regular fa-flag leading-icon"></i>
                    <select id="status_awal" name="status_awal" required>
                        <option value="Dipinjam" selected>🟡 DIPINJAM — Barang resmi diserahkan ke mahasiswa</option>
                        <option value="Menunggu Persetujuan">⚪ MENUNGGU APPROVAL — Menunggu verifikasi asisten lab</option>
                    </select>
                </div>
                <div class="field-hint">
                    Gunakan status Dipinjam saat serah terima barang sedang diproses dan kunci loker diserahkan.
                </div>
            </div>

            {{-- LAPORAN / KETERANGAN --}}
            <div class="field-group">
                <label class="field-label" for="keterangan">
                    <span>Laporan / Keterangan</span>
                </label>
                <textarea id="keterangan"
                          name="keterangan"
                          class="note-textarea"
                          placeholder="Tuliskan keperluan peminjaman dan kelengkapan barang...">Keperluan Ujian Akhir Semester Praktikum Pemrograman Grafis Lab 04. Kelengkapan adaptor 240W original terverifikasi utuh.</textarea>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="form-actions-bar">
                <div class="d-flex align-items-center gap-2">
                    <button type="submit" class="btn-save-green">
                        <i class="fa-regular fa-circle-check"></i> SIMPAN PEMINJAMAN
                    </button>

                    <a href="{{ route('admin.dashboard') }}" class="btn-back-dark">
                        Kembali
                    </a>
                </div>

                <button type="button" class="btn-reset-link" id="btnResetForm">
                    <i class="fa-solid fa-rotate-right"></i> Reset Formulir
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const tglMulai   = document.getElementById('tgl_mulai');
            const jamMulai   = document.getElementById('jam_mulai');
            const tglKembali = document.getElementById('tgl_kembali');
            const jamKembali = document.getElementById('jam_kembali');
            const durasiText = document.getElementById('durasiText');
            const formEl     = document.getElementById('formPeminjaman');
            const resetBtn   = document.getElementById('btnResetForm');

            function hitungDurasi() {
                if (!tglMulai.value || !tglKembali.value) return;

                const startStr = `${tglMulai.value}T${jamMulai.value || '00:00'}`;
                const endStr   = `${tglKembali.value}T${jamKembali.value || '00:00'}`;

                const start = new Date(startStr);
                const end   = new Date(endStr);

                const diffMs = end - start;
                if (isNaN(diffMs) || diffMs <= 0) {
                    durasiText.textContent = '0 Hari, 0 Jam';
                    return;
                }

                const totalHours = Math.floor(diffMs / (1000 * 60 * 60));
                const days  = Math.floor(totalHours / 24);
                const hours = totalHours % 24;

                durasiText.textContent = `${days} Hari, ${hours} Jam`;
            }

            [tglMulai, jamMulai, tglKembali, jamKembali].forEach(el => {
                if (el) el.addEventListener('change', hitungDurasi);
            });

            if (resetBtn && formEl) {
                resetBtn.addEventListener('click', function () {
                    formEl.reset();
                    hitungDurasi();
                });
            }

            hitungDurasi();
        })();
    </script>
</body>
</html>