@extends('layouts.panel')

@section('title', 'Detail Konsultasi '.$reservasi->no_reservasi)

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb"><a href="{{ route('dokter.konsultasi.index') }}">Jadwal Konsultasi</a> / {{ $reservasi->no_reservasi }}</div>
            <h1>{{ $reservasi->no_reservasi }}</h1>
            <p>Detail pasien dan jadwal konsultasi.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('dokter.konsultasi.index') }}" class="panel-btn panel-btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
            @if ($reservasi->status_reservasi === \App\Models\Reservasi::STATUS_BERHASIL && $reservasi->status_verifikasi === \App\Models\Reservasi::VERIFIKASI_SUDAH && ! $reservasi->is_konsultasi_selesai && ! $reservasi->tanggal_konsultasi?->isFuture())
                <form method="POST" action="{{ route('dokter.konsultasi.complete', $reservasi) }}" onsubmit="return confirm('Tandai konsultasi ini sebagai selesai?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="panel-btn panel-btn-primary"><i class="bi bi-check2-circle"></i> Tandai Selesai</button>
                </form>
            @endif
            <button type="button" class="panel-btn panel-btn-outline" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
        </div>
    </div>

    @if ($reservasi->status_reservasi === \App\Models\Reservasi::STATUS_DIBATALKAN)
        <div class="alert alert-danger">
            <i class="bi bi-x-circle me-1"></i> Reservasi ini telah dibatalkan oleh admin.
        </div>
    @endif

    @if ($reservasi->is_konsultasi_selesai)
        <div class="alert alert-success">
            <i class="bi bi-check2-circle me-1"></i> Konsultasi ini telah ditandai selesai.
        </div>
    @endif

    <div class="row g-4">
        <div class="col-xl-8">
            @include('partials.receipt', ['reservasi' => $reservasi])
        </div>

        <div class="col-xl-4 no-print">
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2>Data Pasien</h2>
                </div>
                <div class="panel-detail-grid">
                    <div class="panel-detail-item">
                        <small>Nama</small>
                        <strong>{{ $reservasi->pasien?->nama ?? '-' }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>NIK</small>
                        <strong>{{ $reservasi->pasien?->nik ?? '-' }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Telepon</small>
                        <strong>{{ $reservasi->pasien?->no_telepon ?? '-' }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Jenis kelamin</small>
                        <strong>{{ $reservasi->pasien?->jenis_kelamin ?? '-' }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Tanggal lahir</small>
                        <strong>{{ $reservasi->pasien?->tanggal_lahir?->locale('id')->translatedFormat('d M Y') ?? '-' }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Nomor antrean</small>
                        <strong>{{ $reservasi->no_antrean_format }}</strong>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-muted d-block">Alamat</small>
                    <span>{{ $reservasi->pasien?->alamat ?? '-' }}</span>
                </div>
            </div>

            <div class="panel-card">
                <div class="panel-card-header">
                    <h2>Keluhan Pasien</h2>
                </div>
                <p class="mb-0">{{ $reservasi->keluhan }}</p>
            </div>

            <div class="panel-card">
                <div class="panel-card-header">
                    <h2>Status</h2>
                </div>
                <div class="panel-detail-grid">
                    <div class="panel-detail-item">
                        <small>Reservasi</small>
                        <strong><span class="badge text-bg-{{ $reservasi->status_badge }}">{{ $reservasi->status_reservasi->value }}</span></strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Verifikasi</small>
                        <strong><span class="badge text-bg-{{ $reservasi->verifikasi_badge }}">{{ $reservasi->status_verifikasi->value }}</span></strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Konsultasi</small>
                        <strong><span class="badge text-bg-{{ $reservasi->status_konsultasi_badge }}">{{ $reservasi->status_konsultasi->value }}</span></strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Dibuat pada</small>
                        <strong>{{ $reservasi->tanggal_reservasi?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Jam konsultasi</small>
                        <strong>{{ $reservasi->jam_konsultasi }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
