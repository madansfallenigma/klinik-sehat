<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk — Klinik Sehat')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">
</head>
<body class="auth-body">
<div class="auth-shell">
    <aside class="auth-aside">
        <a class="site-brand site-brand-light" href="{{ route('home') }}">
            <span class="brand-mark"><i class="bi bi-plus-lg"></i></span>
            <span class="brand-copy">
                <strong>Klinik Sehat</strong>
                <small>Reservasi &amp; Konsultasi</small>
            </span>
        </a>

        <div class="auth-aside-content">
            <span class="eyebrow eyebrow-light">Reservasi Online</span>
            <h1>Jadwal konsultasi lebih pasti, antrean lebih tertata.</h1>
            <p>Pilih dokter, tentukan jadwal, dan dapatkan nomor reservasi serta nomor antrean dalam satu proses yang sederhana.</p>
            <ul class="auth-benefits">
                <li><i class="bi bi-check2-circle"></i> Dokter dan jadwal praktik yang jelas</li>
                <li><i class="bi bi-check2-circle"></i> Nomor antrean otomatis per dokter</li>
                <li><i class="bi bi-check2-circle"></i> Riwayat reservasi tersimpan</li>
            </ul>
        </div>

        <div class="auth-aside-footer">
            <i class="bi bi-shield-check"></i>
            <span>Data pasien disimpan dengan aman.</span>
        </div>
    </aside>

    <main class="auth-main">
        <div class="auth-main-inner">
            <div class="auth-topline">
                <a href="{{ route('home') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke beranda</a>
            </div>

            <div class="auth-card">
                <span class="eyebrow">@yield('auth_eyebrow', 'Akun Klinik')</span>
                <h2>@yield('auth_title', 'Selamat datang')</h2>
                <p class="auth-subtitle">@yield('auth_subtitle', 'Masuk untuk melanjutkan.')</p>

                @include('partials.flash')

                @yield('content')
            </div>

            <p class="auth-copyright">&copy; {{ date('Y') }} Klinik Sehat. Sistem Informasi Reservasi Klinik.</p>
        </div>
    </main>
</div>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
