<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Klinik Sehat — Reservasi Klinik Online')</title>
    <meta name="description" content="@yield('meta_description', 'Reservasi konsultasi dokter secara online di Klinik Sehat. Pilih dokter, jadwal praktik, dan dapatkan nomor reservasi serta nomor antrean secara otomatis.')">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">
    @stack('styles')
</head>
<body class="@yield('body_class', 'front-body')">
<a class="skip-link" href="#main-content">Lewati ke konten utama</a>

<div class="site-topbar">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="site-topbar-info">
            <span><i class="bi bi-geo-alt"></i> Jl. Kesehatan No. 12, Jakarta</span>
            <span class="d-none d-md-inline"><i class="bi bi-clock"></i> Senin–Sabtu, 08.00–20.00</span>
        </div>
        <div class="site-topbar-info">
            <a href="tel:+622112345678"><i class="bi bi-telephone"></i> (021) 1234-5678</a>
            <span class="d-none d-sm-inline"><i class="bi bi-envelope"></i> halo@kliniksehat.test</span>
        </div>
    </div>
</div>

<header class="site-header">
    <nav class="navbar navbar-expand-lg py-0">
        <div class="container">
            <a class="navbar-brand site-brand" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-plus-lg"></i></span>
                <span class="brand-copy">
                    <strong>Klinik Sehat</strong>
                    <small>Reservasi &amp; Konsultasi</small>
                </span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav site-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dokter.*') ? 'active' : '' }}" href="{{ route('dokter.index') }}">Dokter</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#layanan">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#alur-reservasi">Cara Reservasi</a>
                    </li>
                </ul>

                <div class="site-header-actions d-flex align-items-center gap-2">
                    @auth
                        @php($user = auth()->user())
                        <a class="btn btn-sm btn-outline-clinic" href="{{ route($user->dashboardRouteName()) }}">
                            <i class="bi bi-grid-1x2 me-1"></i> Dashboard
                        </a>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-user dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="user-avatar">{{ mb_strtoupper(mb_substr((string) $user->nama, 0, 1)) ?: '?' }}</span>
                                <span class="d-none d-md-inline">{{ \Illuminate\Support\Str::limit($user->nama, 18) }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <li class="px-3 py-2">
                                    <div class="fw-semibold">{{ $user->nama }}</div>
                                    <div class="small text-muted text-capitalize">{{ $user->hak_akses->label() }}</div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                @if ($user->isPasien())
                                    <li><a class="dropdown-item" href="{{ route('pasien.profil.edit') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                                    <li><a class="dropdown-item" href="{{ route('pasien.reservasi.index') }}"><i class="bi bi-clock-history me-2"></i>Riwayat Reservasi</a></li>
                                    <li><a class="dropdown-item" href="{{ route('pasien.pembayaran.index') }}"><i class="bi bi-credit-card me-2"></i>Riwayat Pembayaran</a></li>
                                @endif
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a class="btn btn-sm btn-link text-decoration-none text-dark" href="{{ route('login') }}">Masuk</a>
                        <a class="btn btn-sm btn-clinic" href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

<main id="main-content">
    <div class="container flash-container">
        @include('partials.flash')
    </div>

    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4 footer-widgets">
            <div class="col-lg-4">
                <a class="site-brand site-brand-footer" href="{{ route('home') }}">
                    <span class="brand-mark"><i class="bi bi-plus-lg"></i></span>
                    <span class="brand-copy">
                        <strong>Klinik Sehat</strong>
                        <small>Reservasi &amp; Konsultasi</small>
                    </span>
                </a>
                <p class="mt-3 mb-3">Melayani konsultasi kesehatan keluarga dengan jadwal yang pasti, antrean yang tertata, dan proses reservasi yang mudah.</p>
                <div class="footer-social">
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Tautan Cepat</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('dokter.index') }}">Daftar Dokter</a></li>
                    <li><a href="{{ route('home') }}#alur-reservasi">Cara Reservasi</a></li>
                    @guest
                        <li><a href="{{ route('login') }}">Masuk</a></li>
                    @endguest
                    @auth
                        <li><a href="{{ route(auth()->user()->dashboardRouteName()) }}">Dashboard</a></li>
                    @endauth
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Layanan</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('dokter.index') }}">Dokter Umum</a></li>
                    <li><a href="{{ route('dokter.index') }}">Spesialis Anak</a></li>
                    <li><a href="{{ route('dokter.index') }}">Penyakit Dalam</a></li>
                    <li><a href="{{ route('dokter.index') }}">Dokter Gigi</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6>Hubungi Kami</h6>
                <ul class="footer-contact">
                    <li><i class="bi bi-geo-alt"></i><span>Jl. Kesehatan No. 12, Jakarta Selatan</span></li>
                    <li><i class="bi bi-telephone"></i><span>(021) 1234-5678</span></li>
                    <li><i class="bi bi-envelope"></i><span>halo@kliniksehat.test</span></li>
                    <li><i class="bi bi-clock"></i><span>Senin–Sabtu, 08.00–20.00</span></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} Klinik Sehat. Seluruh hak cipta dilindungi.</span>
            <span>Sistem Informasi Reservasi Klinik &mdash; Laravel &amp; MySQL</span>
        </div>
    </div>
</footer>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/theme.js') }}"></script>
@stack('scripts')
</body>
</html>
