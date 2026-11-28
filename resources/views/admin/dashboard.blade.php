@extends('layouts.panel')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb">Dashboard</div>
            <h1>Ringkasan Klinik</h1>
            <p>Pantau jadwal, reservasi, dan aktivitas klinik hari ini.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('admin.jadwal.create') }}" class="panel-btn panel-btn-outline"><i class="bi bi-calendar-plus"></i> Tambah Jadwal</a>
            <a href="{{ route('admin.dokter.create') }}" class="panel-btn panel-btn-primary"><i class="bi bi-person-plus"></i> Tambah Dokter</a>
        </div>
    </div>

    <div class="panel-stat-grid">
        <div class="panel-stat is-green">
            <span class="panel-stat-icon"><i class="bi bi-person-badge"></i></span>
            <small>Dokter aktif</small>
            <strong>{{ $ringkasan['dokter_aktif'] }}</strong>
            <div class="panel-meta mt-2">dari {{ $ringkasan['total_dokter'] }} dokter terdaftar</div>
        </div>
        <div class="panel-stat">
            <span class="panel-stat-icon"><i class="bi bi-people"></i></span>
            <small>Pasien terdaftar</small>
            <strong>{{ number_format($ringkasan['pasien'], 0, ',', '.') }}</strong>
            <div class="panel-meta mt-2">total akun pasien</div>
        </div>
        <div class="panel-stat is-amber">
            <span class="panel-stat-icon"><i class="bi bi-calendar3"></i></span>
            <small>Jadwal hari ini</small>
            <strong>{{ $ringkasan['jadwal_hari_ini'] }}</strong>
            <div class="panel-meta mt-2">{{ $ringkasan['reservasi_hari_ini'] }} reservasi aktif hari ini</div>
        </div>
        <div class="panel-stat is-red">
            <span class="panel-stat-icon"><i class="bi bi-patch-question"></i></span>
            <small>Belum diverifikasi</small>
            <strong>{{ $ringkasan['belum_diverifikasi'] }}</strong>
            <div class="panel-meta mt-2">dari {{ $ringkasan['total_reservasi'] }} reservasi berhasil</div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-6">
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2>Jadwal Hari Ini</h2>
                    <a href="{{ route('admin.jadwal.index', ['tanggal' => today()->toDateString()]) }}">Lihat semua</a>
                </div>

                @if ($jadwalHariIni->isEmpty())
                    <div class="panel-empty">Belum ada jadwal praktik hari ini.</div>
                @else
                    <div class="table-responsive">
                        <table class="panel-table">
                            <thead>
                                <tr>
                                    <th>Dokter</th>
                                    <th>Jam</th>
                                    <th>Kuota</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jadwalHariIni as $jadwal)
                                    <tr>
                                        <td>
                                            <div class="panel-doctor-cell">
                                                <span class="doctor-avatar doctor-avatar-initials">{{ $jadwal->dokter?->inisial }}</span>
                                                <span>
                                                    <strong>{{ $jadwal->dokter?->nama_dokter }}</strong>
                                                    <small>{{ $jadwal->dokter?->spesialisasi }}</small>
                                                </span>
                                            </div>
                                        </td>
                                        <td>{{ $jadwal->jam_format }}</td>
                                        <td>{{ $jadwal->jumlah_terisi }}/{{ $jadwal->kuota_antrean }}</td>
                                        <td><span class="badge text-bg-{{ $jadwal->status_badge }}">{{ $jadwal->status->value }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-xl-6">
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2>Reservasi Hari Ini</h2>
                    <a href="{{ route('admin.reservasi.index', ['tanggal' => today()->toDateString()]) }}">Lihat semua</a>
                </div>

                @if ($reservasiHariIni->isEmpty())
                    <div class="panel-empty">Belum ada reservasi untuk hari ini.</div>
                @else
                    <div class="table-responsive">
                        <table class="panel-table">
                            <thead>
                                <tr>
                                    <th>Antrean</th>
                                    <th>Pasien</th>
                                    <th>Dokter</th>
                                    <th>Verifikasi</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservasiHariIni as $item)
                                    <tr>
                                        <td><strong>{{ $item->no_antrean_format }}</strong></td>
                                        <td>{{ $item->pasien?->nama }}</td>
                                        <td>{{ $item->dokter?->nama_dokter }}</td>
                                        <td><span class="badge text-bg-{{ $item->verifikasi_badge }}">{{ $item->status_verifikasi->value }}</span></td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.reservasi.show', $item) }}" class="panel-btn panel-btn-light panel-btn-sm">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-card-header">
            <h2>Reservasi Terbaru</h2>
            <a href="{{ route('admin.reservasi.index') }}">Buka data reservasi</a>
        </div>

        @if ($reservasiTerbaru->isEmpty())
            <div class="panel-empty">Belum ada reservasi yang dibuat.</div>
        @else
            <div class="table-responsive">
                <table class="panel-table">
                    <thead>
                        <tr>
                            <th>Nomor Reservasi</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Konsultasi</th>
                            <th>Antrean</th>
                            <th>Status</th>
                            <th>Verifikasi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reservasiTerbaru as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->no_reservasi }}</strong>
                                    <div class="text-muted small">{{ $item->tanggal_reservasi->locale('id')->translatedFormat('d M Y, H:i') }}</div>
                                </td>
                                <td>{{ $item->pasien?->nama }}</td>
                                <td>{{ $item->dokter?->nama_dokter }}</td>
                                <td>
                                    {{ $item->tanggal_konsultasi_singkat }}
                                    <div class="text-muted small">{{ $item->jam_konsultasi }}</div>
                                </td>
                                <td>{{ $item->no_antrean_format }}</td>
                                <td><span class="badge text-bg-{{ $item->status_badge }}">{{ $item->status_reservasi->value }}</span></td>
                                <td><span class="badge text-bg-{{ $item->verifikasi_badge }}">{{ $item->status_verifikasi->value }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('admin.reservasi.show', $item) }}" class="panel-btn panel-btn-outline panel-btn-sm">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
