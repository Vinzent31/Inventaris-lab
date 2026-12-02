<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - Inventaris Lab Komputer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background: #e9f2fb;
            color: #202124;
        }

        /* TOP STICKY NAVBAR */
        .app-top-navbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 28px;
            position: sticky;
            top: 0;
            z-index: 200;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .app-navbar-inner {
            max-width: 1180px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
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
            gap: 22px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            padding: 6px 0;
            transition: .2s;
            white-space: nowrap;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #1d4ed8;
            font-weight: 700;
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
            transition: .2s;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .btn-admin-badge:hover {
            background: #1e40af;
            color: #ffffff;
        }

        /* KONTEN TENGAH */
        .main {
            min-height: calc(100vh - 64px);
            width: 100%;
        }

        .content {
            max-width: 1180px;
            margin: 0 auto;
            padding: 24px 20px 40px;
        }

        @media (max-width: 900px) {
            .nav-links {
                display: none;
            }
            .app-top-navbar {
                padding: 12px 16px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- NAVBAR TETAP DI SETIAP HALAMAN --}}
    <nav class="app-top-navbar">
        <div class="app-navbar-inner">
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
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.ruangan.index') }}"
                       class="{{ request()->routeIs('admin.ruangan.*') ? 'active' : '' }}">
                        Data Barang/Ruangan
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.peminjaman.index') }}"
                        class="{{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                        Data Peminjaman/Pengembalian
                    </a>
                </li>            
            </ul>
            <a href="{{ route('admin.dashboard') }}" class="btn-admin-badge">
                <i class="fa-solid fa-right-to-bracket"></i> Dashboard Admin
            </a>
        </div>
    </nav>

    <main class="main">
        <section class="content">
            @yield('content')
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>