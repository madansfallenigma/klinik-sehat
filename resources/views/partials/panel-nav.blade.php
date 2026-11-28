@php($user = auth()->user())
<nav class="panel-nav">
    <div class="panel-nav-section">Menu Utama</div>

    @if ($user->isAdmin())
        <a class="panel-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
        <a class="panel-nav-link {{ request()->routeIs('admin.dokter.*') ? 'active' : '' }}" href="{{ route('admin.dokter.index') }}">
            <i class="bi bi-person-badge"></i><span>Data Dokter</span>
        </a>
        <a class="panel-nav-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}" href="{{ route('admin.jadwal.index') }}">
            <i class="bi bi-calendar3"></i><span>Jadwal Praktik</span>
        </a>
        <a class="panel-nav-link {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}" href="{{ route('admin.reservasi.index') }}">
            <i class="bi bi-journal-check"></i><span>Data Reservasi</span>
        </a>
        <a class="panel-nav-link {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}" href="{{ route('admin.pembayaran.index') }}">
            <i class="bi bi-credit-card"></i><span>Data Pembayaran</span>
        </a>
        <a class="panel-nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}" href="{{ route('admin.laporan.index') }}">
            <i class="bi bi-bar-chart-line"></i><span>Laporan</span>
        </a>
    @endif

    @if ($user->isDokter())
        <a class="panel-nav-link {{ request()->routeIs('dokter.dashboard') ? 'active' : '' }}" href="{{ route('dokter.dashboard') }}">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
        <a class="panel-nav-link {{ request()->routeIs('dokter.konsultasi.*') ? 'active' : '' }}" href="{{ route('dokter.konsultasi.index') }}">
            <i class="bi bi-calendar2-week"></i><span>Jadwal Konsultasi</span>
        </a>
    @endif

    <div class="panel-nav-section">Situs Publik</div>
    <a class="panel-nav-link" href="{{ route('home') }}" target="_blank" rel="noopener">
        <i class="bi bi-globe2"></i><span>Beranda Klinik</span>
    </a>
    <a class="panel-nav-link" href="{{ route('dokter.index') }}" target="_blank" rel="noopener">
        <i class="bi bi-people"></i><span>Daftar Dokter</span>
    </a>

    <div class="panel-nav-footer">
        <div class="panel-nav-user">
            <span class="user-avatar">{{ mb_strtoupper(mb_substr((string) $user->nama, 0, 1)) ?: '?' }}</span>
            <span>
                <strong>{{ $user->nama }}</strong>
                <small>{{ ucfirst($user->hak_akses) }}</small>
            </span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="panel-nav-logout" type="submit"><i class="bi bi-box-arrow-right"></i> Keluar</button>
        </form>
    </div>
</nav>
