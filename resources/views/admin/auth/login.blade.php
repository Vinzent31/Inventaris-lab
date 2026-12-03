
@extends('admin.layouts.app')

@section('title', 'Login Admin')

@push('styles')
<style>
    /* STYLE KHUSUS HALAMAN LOGIN */
    
    .login-page {
        min-height: calc(100vh - 64px);
        background: #e9f2fb;
        padding: 30px 20px 45px;
    }

    .login-container {
        max-width: 1180px;
        margin: 0 auto;
    }

    .login-grid {
        display: grid;
        grid-template-columns: 1fr 460px;
        align-items: center;
        gap: 55px;
    }

    .hero-section {
        padding: 25px 0;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #dbeafe;
        border: 1px solid #bfdbfe;
        border-radius: 999px;
        padding: 6px 12px;
        margin-bottom: 22px;
        color: #1e40af;
        font-size: 9px;
        font-weight: 700;
    }

    .hero-title {
        font-size: 38px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -1px;
        color: #0f172a;
        margin: 0;
    }

    .hero-title span {
        color: #2563eb;
    }

    .hero-description {
        font-size: 13px;
        line-height: 1.8;
        color: #64748b;
        max-width: 510px;
        margin-top: 18px;
    }

    .hero-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .hero-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        border-radius: 9px;
        background: #1d4ed8;
        color: #ffffff;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
    }

    .hero-btn-primary:hover {
        background: #1e40af;
        color: #ffffff;
    }

    .hero-btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        border-radius: 9px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #334155;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
    }

    .hero-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 40px;
    }

    .stat-number {
        font-size: 25px;
        font-weight: 800;
        color: #0f172a;
    }

    .stat-label {
        font-size: 10px;
        color: #64748b;
        margin-top: 5px;
    }

    /* LOGIN CARD */
    .login-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 12px 35px rgba(37, 99, 235, .08);
    }

    .login-heading {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
    }

    .login-description {
        font-size: 11px;
        line-height: 1.7;
        color: #64748b;
        margin-top: 8px;
    }

    .role-selector {
        display: flex;
        background: #f1f5f9;
        border-radius: 999px;
        padding: 4px;
        margin: 22px 0;
    }

    .role-selector span {
        flex: 1;
        text-align: center;
        padding: 10px 5px;
        font-size: 10px;
        font-weight: 600;
        border-radius: 999px;
    }

    .role-selector .active {
        background: #ffffff;
        color: #1d4ed8;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .06);
    }

    .login-label {
        display: block;
        font-size: 10px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 8px;
    }

    .login-input {
        width: 100%;
        height: 44px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 0 13px;
        font-size: 12px;
        color: #334155;
        background: #ffffff;
        transition: .2s;
    }

    .login-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px #dbeafe;
    }

    .login-field {
        margin-bottom: 20px;
    }

    .login-submit {
        width: 100%;
        height: 44px;
        border: none;
        border-radius: 9px;
        background: #2563eb;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 5px 12px rgba(37, 99, 235, .2);
        transition: .2s;
    }

    .login-submit:hover {
        background: #1d4ed8;
    }

    .login-footer {
        font-size: 10px;
        color: #94a3b8;
        margin-top: 25px;
        text-align: center;
    }

    @media (max-width: 1000px) {
        .login-grid {
            grid-template-columns: 1fr 420px;
            gap: 30px;
        }

        .hero-title {
            font-size: 32px;
        }
    }

    @media (max-width: 850px) {
        .login-grid {
            grid-template-columns: 1fr;
        }

        .hero-section {
            padding: 10px 0;
        }

        .login-card {
            max-width: 520px;
            width: 100%;
            margin: 0 auto;
        }
    }

    @media (max-width: 500px) {
        .login-page {
            padding: 20px 14px;
        }

        .hero-title {
            font-size: 29px;
        }

        .login-card {
            padding: 22px;
        }

        .hero-stats {
            gap: 10px;
        }

        .stat-number {
            font-size: 20px;
        }
    }
</style>
@endpush


@section('content')

<div class="login-page">

    <div class="login-container">

        <div class="login-grid">

            <!-- HERO KIRI -->
            <section class="hero-section">

                <div class="hero-badge">
                    <i class="fa-solid fa-circle-check"></i>
                    SISTEM INVENTARIS LABORATORIUM
                </div>

                <h1 class="hero-title">
                    Sistem Inventaris
                    <span>Laboratorium</span>
                    Komputer yang Modern, Akurat & Terintegrasi
                </h1>

                <p class="hero-description">
                    Kelola, pantau, dan dokumentasikan seluruh aset
                    laboratorium komputer dalam satu sistem yang
                    terintegrasi.
                </p>

                <div class="hero-buttons">

                  

                </div>

                <div class="hero-stats">

                    <div>
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Aset Terinventaris</div>
                    </div>

                    <div>
                        <div class="stat-number text-primary">99.8%</div>
                        <div class="stat-label">Akurasi Status Stok</div>
                    </div>

                    <div>
                        <div class="stat-number">24 Jam</div>
                        <div class="stat-label">Layanan Mandiri</div>
                    </div>

                </div>

            </section>


            <!-- LOGIN CARD KANAN -->
            <section id="login">

                <div class="login-card">

                    <h2 class="login-heading">
                        Selamat Datang
                    </h2>

                    <p class="login-description">
                        Masuk ke sistem manajemen inventaris,
                        monitor semua PC, lab, dan perizinan unit.
                    </p>


                  

                    <!-- ERROR -->
                    @if ($errors->has('login'))
                        <div class="alert alert-danger small py-2">
                            {{ $errors->first('login') }}
                        </div>
                    @endif


                    <!-- FORM LOGIN -->
                    <form action="{{ route('admin.login.process') }}"
                          method="POST">

                        @csrf

                        <div class="login-field">

                            <label for="nama" class="login-label">
                                NAMA PENGGUNA
                            </label>

                            <input
                                type="text"
                                name="nama"
                                id="nama"
                                value="{{ old('nama') }}"
                                placeholder="Contoh: Vinzent"
                                autocomplete="username"
                                required
                                class="login-input"
                            >

                            @error('nama')
                                <p class="text-danger small mt-1">
                                    {{ $message }}
                                </p>
                            @enderror
<div class="login-field">

    <label for="password" class="login-label">
        KATA SANDI
    </label>

    <div style="position: relative; width: 100%;">

        <input
            type="password"
            name="password"
            id="password"
            placeholder="Masukkan kata sandi akun"
            autocomplete="current-password"
            required
            class="login-input pr-12"
        >

        <button
            type="button"
            id="togglePassword"
            style="
                position: absolute;
                right: 12px;
                top: 50%;
                transform: translateY(-50%);
                width: 32px;
                height: 32px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: transparent;
                border: none;
                color: #64748b;
                cursor: pointer;
            "
        >
            <i class="fa-solid fa-eye"></i>
        </button>

    </div>

</div>


                            </div>

                            @error('password')
                                <p class="text-danger small mt-1">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        

                        


                        <button type="submit" class="login-submit">
                            Masuk ke Dashboard
                            <i class="fa-solid fa-arrow-right ml-2"></i>
                        </button>

                    </form>


                    <!-- FOOTER -->
                    <div class="login-footer">

                        

                    </div>

                </div>

            </section>

        </div>

    </div>

</div>

@endsection


@push('scripts')
<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        this.innerHTML = isPassword
            ? '<i class="fa-solid fa-eye-slash"></i>'
            : '<i class="fa-solid fa-eye"></i>';
    });
</script>
@endpush
