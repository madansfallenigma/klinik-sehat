<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Klinik Sehat</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">
    @stack('styles')
</head>
<body class="panel-body">
<header class="panel-topbar">
    <div class="panel-topbar-start">
        <button class="panel-menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#panelSidebarOffcanvas" aria-controls="panelSidebarOffcanvas" aria-label="Buka menu">
            <i class="bi bi-list"></i>
        </button>
        <a class="panel-topbar-brand" href="{{ route(auth()->user()->dashboardRouteName()) }}">
            <span class="brand-mark brand-mark-sm"><i class="bi bi-plus-lg"></i></span>
            <span>Klinik Sehat</span>
        </a>
    </div>
    <div class="panel-topbar-end">
        <a class="panel-topbar-link d-none d-sm-inline-flex" href="{{ route('home') }}" target="_blank" rel="noopener">
            <i class="bi bi-box-arrow-up-right"></i> Lihat Situs
        </a>
        <div class="dropdown">
            <button class="panel-user dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="user-avatar">{{ mb_strtoupper(mb_substr((string) auth()->user()->nama, 0, 1)) ?: '?' }}</span>
                <span class="d-none d-md-inline">{{ \Illuminate\Support\Str::limit(auth()->user()->nama, 20) }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li class="px-3 py-2">
                    <div class="fw-semibold">{{ auth()->user()->nama }}</div>
                    <div class="small text-muted text-capitalize">{{ auth()->user()->hak_akses->label() }}</div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

<aside class="panel-sidebar d-none d-lg-flex">
    @include('partials.panel-nav')
</aside>

<div class="offcanvas offcanvas-start panel-offcanvas" tabindex="-1" id="panelSidebarOffcanvas" aria-labelledby="panelSidebarOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="panelSidebarOffcanvasLabel">Menu Klinik</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body p-0">
        @include('partials.panel-nav')
    </div>
</div>

<main class="panel-main">
    <div class="panel-content">
        @include('partials.flash')
        @yield('content')
    </div>
</main>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/theme.js') }}"></script>
@stack('scripts')
</body>
</html>
