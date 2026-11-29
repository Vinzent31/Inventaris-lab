<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - Inventasi Lab Komputer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f6f7ff;
            color: #202124;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #fff;
            padding: 20px 15px;
            border-right: 1px solid #eee;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .brand-icon {
            background: #172b45;
            color: #00aaff;
            width: 32px;
            height: 32px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 8px;
        }

        .semester {
            background: #edf2ff;
            color: #1b1464;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 11px;
            margin-bottom: 20px;
        }

        .nav-title {
            font-size: 11px;
            font-weight: 600;
            color: #555;
            margin: 15px 0 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            text-decoration: none;
            color: #444;
            font-size: 12px;
            border-radius: 8px;
            margin-bottom: 3px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #edf2ff;
            color: #0054d8;
        }

        .main {
            margin-left: 230px;
            min-height: 100vh;
        }

        .topbar {
            height: 65px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            position: sticky;
            top: 0;
            z-index: 50;
            border-bottom: 1px solid #f0f2f8;
        }

        .search-box {
            position: relative;
            width: 65%;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8f9ff;
            border: 1px solid #eee;
            padding: 8px 14px;
            border-radius: 10px;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 12px;
        }

        .search-results-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            max-height: 280px;
            overflow-y: auto;
            z-index: 999;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 12px;
        }

        .profile-icon {
            background: #050505;
            color: white;
            padding: 10px;
            border-radius: 50%;
        }

        .content {
            padding: 20px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 15px 8px;
            }

            .brand span,
            .nav-title,
            .sidebar a span,
            .semester {
                display: none;
            }

            .sidebar a {
                justify-content: center;
            }

            .main {
                margin-left: 70px;
            }

            .search-box {
                width: 55%;
            }

            .topbar {
                padding: 0 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-desktop"></i>
            </div>
            <span>SISTEM INVENTASI LAB<br>KOMPUTER</span>
        </div>

        <div class="semester">
            <i class="fa-regular fa-calendar"></i>
            Ganjil 2025/2026
        </div>

        <div class="nav-title">NAVIGASI UTAMA</div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-border-all"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.ruangan.index') }}"
           class="{{ request()->routeIs('admin.ruangan.*') ? 'active' : '' }}">
            <i class="fa-solid fa-cube"></i>
            <span>Aset & Peralatan</span>
        </a>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-border-all"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.ruangan.index') }}"
           class="{{ request()->routeIs('admin.ruangan.*') ? 'active' : '' }}">
            <i class="fa-solid fa-door-open"></i>
            <span>Data Ruangan</span>
        </a>

        <a href="{{ route('admin.barang.index') }}"
           class="{{ request()->routeIs('admin.barang.*') ? 'active' : '' }}">
            <i class="fa-solid fa-cube"></i>
            <span>Data Barang</span>
        </a>

        <a href="#">
            <i class="fa-solid fa-chart-line"></i>
            <span>Rencana Investasi</span>
        </a>

        <a href="#">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span>Riwayat Investasi</span>
        </a>

        <a href="#">
            <i class="fa-regular fa-calendar-check"></i>
            <span>Jadwal Pengembalian</span>
        </a>

        <a href="#">
            <i class="fa-regular fa-circle-question"></i>
            <span>Bantuan & SOP</span>
        </a>
    </aside>

    <main class="main">
        <header class="topbar">
            <form action="{{ route('admin.ruangan.index') }}" method="GET" class="search-box" id="globalSearchForm">
                <i class="fa-solid fa-magnifying-glass text-muted"></i>
                @if(request('ruangan'))
                    <input type="hidden" name="ruangan" value="{{ request('ruangan') }}">
                @endif
                <input type="text"
                       name="q"
                       id="globalSearchInput"
                       value="{{ request('q') }}"
                       placeholder="Cari kode aset, barcode, periferal, mikrokontroler..."
                       autocomplete="off">
                @if(request('q'))
                    <button type="button" class="btn btn-sm p-0 text-muted" id="clearSearchBtn" title="Reset pencarian">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                @endif

                <div id="searchResultsDropdown" class="search-results-dropdown"></div>
            </form>

            <div class="profile">
                <i class="fa-regular fa-bell"></i>
                <div class="text-end">
                    <strong>Dinda Amelia</strong>
                    <br>
                    <small class="text-primary">ASISTEN LAB</small>
                </div>
                <div class="profile-icon">
                    <i class="fa-solid fa-user"></i>
                </div>
            </div>
        </header>

        <section class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2 px-3 small" role="alert">
                    <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @php
        $fallbackAset = [
            ['id' => 1, 'ruangan_id' => 1, 'kode' => 'AST-LAB-034', 'barcode' => '899001034', 'nama' => 'PC Laboratorium Core i5 Gen 12', 'spesifikasi' => 'Intel Core i5 • RAM 16 GB • SSD 512 GB', 'kategori' => 'Komputer', 'status' => 'Tersedia'],
            ['id' => 2, 'ruangan_id' => 1, 'kode' => 'AST-LAB-022', 'barcode' => '899001022', 'nama' => 'PC Laboratorium Core i3 Gen 12', 'spesifikasi' => 'Intel Core i3 • RAM 8 GB • SSD 1 TB', 'kategori' => 'Komputer', 'status' => 'Tersedia'],
            ['id' => 3, 'ruangan_id' => 1, 'kode' => 'AST-LAB-031', 'barcode' => '899001031', 'nama' => 'Monitor LED 24 Inch', 'spesifikasi' => 'Full HD • HDMI • DisplayPort', 'kategori' => 'Periferal & Display', 'status' => 'Perawatan'],
            ['id' => 4, 'ruangan_id' => 1, 'kode' => 'AST-LAB-045', 'barcode' => '899001045', 'nama' => 'Cisco Managed Switch 24 Port', 'spesifikasi' => 'Gigabit Ethernet • Managed • 24 Port', 'kategori' => 'Networking', 'status' => 'Tersedia'],
            ['id' => 5, 'ruangan_id' => 1, 'kode' => 'AST-LAB-056', 'barcode' => '899001056', 'nama' => 'Router Mikrotik', 'spesifikasi' => '5 Gigabit Port • Dual Band • RouterOS', 'kategori' => 'Networking', 'status' => 'Dipinjam'],
            ['id' => 6, 'ruangan_id' => 2, 'kode' => 'AST-LAB-062', 'barcode' => '899002062', 'nama' => 'UPS APC 1200VA', 'spesifikasi' => 'Backup Power • AVR • LED Display', 'kategori' => 'Power Supply', 'status' => 'Tersedia'],
            ['id' => 7, 'ruangan_id' => 3, 'kode' => 'AST-LAB-072', 'barcode' => '899003072', 'nama' => 'Keyboard & Mouse USB', 'spesifikasi' => 'Keyboard Full Size • Mouse Optical', 'kategori' => 'Peripheral', 'status' => 'Drop'],
        ];
        $dataBarangSearch = \App\Models\Barang::with('ruang')
            ->get()
            ->map(function ($item) {
                return [
                    'id_barang'      => $item->id_barang,
                    'id_ruang'       => $item->id_ruang,
                    'nama_ruangan'   => $item->ruang->nama_ruangan ?? 'Ruangan',
                    'nama_barang'    => $item->nama_barang,
                    'jumlah_barang'  => $item->jumlah_barang,
                    'kondisi_barang' => $item->kondisi_barang,
                ];
            });
    @endphp
    @endphp

    <script>
        (function () {
            const searchInput = document.getElementById('globalSearchInput');
            const searchForm  = document.getElementById('globalSearchForm');
            const clearBtn    = document.getElementById('clearSearchBtn');
            const dropdown    = document.getElementById('searchResultsDropdown');

            if (clearBtn && searchInput && searchForm) {
                clearBtn.addEventListener('click', function () {
                    searchInput.value = '';
                    searchForm.submit();
                });
            }

            if (!searchInput) return;

            const daftarBarang = @json($dataBarangSearch);
            const daftarRuangan = {
                1: 'Ruangan E-201',
                2: 'Ruangan E-202',
                3: 'Ruangan E-203'
            };

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            function jalankanPencarian() {
                const keyword = searchInput.value.toLowerCase().trim();

                // 1. Jika berada di halaman tabel ruangan, filter baris tabel secara instan
                const rows = document.querySelectorAll('#inventoryTableBody tr[data-search]');
                if (rows.length) {
                    let visibleCount = 0;
                    rows.forEach(row => {
                        const haystack = (row.getAttribute('data-search') || '').toLowerCase();
                        const match = !keyword || haystack.includes(keyword);
                        row.style.display = match ? '' : 'none';
                        if (match) visibleCount++;
                    });

                    const emptySearchRow = document.getElementById('emptySearchRow');
                    if (emptySearchRow) {
                        emptySearchRow.style.display = (keyword && visibleCount === 0) ? '' : 'none';
                    }
                }

                // 2. Tampilkan hasil pencarian di dropdown (terutama saat di Dashboard atau halaman lain)
                if (!dropdown) return;

                if (!keyword) {
                    dropdown.style.display = 'none';
                    dropdown.innerHTML = '';
                    return;
                }

                const matches = daftarBarang.filter(item => {
                    const text = [
                        item.nama_barang || '',
                        item.kondisi_barang || '',
                        item.nama_ruangan || ''
                    ].join(' ').toLowerCase();
                    return text.includes(keyword);
                });

                if (!matches.length) {
                    dropdown.innerHTML = `
                        <div class="p-3 small text-muted text-center">
                            Tidak ada barang yang cocok dengan "<strong>${escapeHtml(keyword)}</strong>".
                        </div>
                    `;
                    dropdown.style.display = 'block';
                    return;
                }

                dropdown.innerHTML = matches.map(item => {
                    const targetUrl = `{{ route('admin.barang.index') }}?q=${encodeURIComponent(item.nama_barang || '')}`;

                    return `
                        <a href="${targetUrl}" class="d-flex justify-content-between align-items-center px-3 py-2 text-decoration-none text-dark border-bottom small">
                            <div>
                                <strong class="text-primary">${escapeHtml(item.nama_barang || '')}</strong>
                                <div class="text-muted" style="font-size: 10px;">
                                    Jumlah: ${escapeHtml(String(item.jumlah_barang ?? 0))} unit • ${escapeHtml(item.kondisi_barang || '')}
                                </div>
                            </div>
                            <span class="badge bg-light text-dark border ms-2">${escapeHtml(item.nama_ruangan || 'Ruangan')}</span>
                        </a>
                    `;
                }).join('');

                dropdown.innerHTML = matches.map(item => {
                    const ruangId   = item.ruangan_id || 1;
                    const ruangNama = daftarRuangan[ruangId] || 'Ruangan';
                    const targetUrl = `{{ route('admin.ruangan.index') }}?ruangan=${encodeURIComponent(ruangId)}&q=${encodeURIComponent(item.kode || item.nama)}`;

                    return `
                        <a href="${targetUrl}" class="d-flex justify-content-between align-items-center px-3 py-2 text-decoration-none text-dark border-bottom small">
                            <div>
                                <strong class="text-primary">${escapeHtml(item.kode || '')}</strong>
                                <span>— ${escapeHtml(item.nama || '')}</span>
                                <div class="text-muted" style="font-size: 10px;">${escapeHtml(item.spesifikasi || item.kategori || '')}</div>
                            </div>
                            <span class="badge bg-light text-dark border ms-2">${escapeHtml(ruangNama)}</span>
                        </a>
                    `;
                }).join('');

                dropdown.style.display = 'block';
            }

            searchInput.addEventListener('input', jalankanPencarian);
            searchInput.addEventListener('focus', function () {
                if (this.value.trim()) jalankanPencarian();
            });

            document.addEventListener('click', function (e) {
                if (dropdown && searchForm && !searchForm.contains(e.target)) {
                    dropdown.style.display = 'none';
                }
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>