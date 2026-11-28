@extends('layouts.panel')

@section('title', 'Detail Reservasi '.$reservasi->no_reservasi)

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb"><a href="{{ route('admin.reservasi.index') }}">Data Reservasi</a> / {{ $reservasi->no_reservasi }}</div>
            <h1>{{ $reservasi->no_reservasi }}</h1>
            <p>Detail reservasi dan tindakan verifikasi.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('admin.reservasi.index') }}" class="panel-btn panel-btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
            @if ($reservasi->pembayaran)
                <a href="{{ route('admin.pembayaran.show', $reservasi->pembayaran) }}" class="panel-btn panel-btn-outline"><i class="bi bi-credit-card"></i> Pembayaran</a>
            @endif
            <button type="button" class="panel-btn panel-btn-outline" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
        </div>
    </div>

    @if ($reservasi->status_reservasi === \App\Models\Reservasi::STATUS_DIBATALKAN)
        <div class="alert alert-danger">
            <i class="bi bi-x-circle me-1"></i> Reservasi ini sudah dibatalkan. Kuota antrean telah dikembalikan untuk reservasi baru.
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
                    <a href="{{ route('admin.reservasi.index', ['q' => $reservasi->no_reservasi]) }}">Cari reservasi</a>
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
                        <small>Antrean</small>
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
                    <h2>Tindakan Admin</h2>
                </div>

                @if ($reservasi->status_reservasi === \App\Models\Reservasi::STATUS_BERHASIL)
                    @if ($reservasi->status_verifikasi === \App\Models\Reservasi::VERIFIKASI_BELUM)
                        <form method="POST" action="{{ route('admin.reservasi.verify', $reservasi) }}" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="panel-btn panel-btn-primary w-100 justify-content-center">
                                <i class="bi bi-patch-check"></i> Verifikasi Reservasi
                            </button>
                        </form>
                    @else
                        <div class="alert alert-success py-2">
                            <i class="bi bi-patch-check me-1"></i> Reservasi sudah terverifikasi.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.reservasi.cancel', $reservasi) }}" onsubmit="return confirm('Batalkan reservasi ini? Kuota akan dikembalikan.')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="panel-btn panel-btn-danger w-100 justify-content-center">
                            <i class="bi bi-x-circle"></i> Batalkan Reservasi
                        </button>
                    </form>
                @else
                    <div class="alert alert-secondary py-2 mb-0">
                        <i class="bi bi-info-circle me-1"></i> Tidak ada tindakan yang tersedia untuk reservasi yang dibatalkan.
                    </div>
                @endif
            </div>

            <div class="panel-card">
                <div class="panel-card-header">
                    <h2>Informasi Sistem</h2>
                </div>
                <div class="panel-detail-grid">
                    <div class="panel-detail-item">
                        <small>Dibuat pada</small>
                        <strong>{{ $reservasi->tanggal_reservasi?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Jadwal</small>
                        <strong>{{ $reservasi->jadwal?->jam_format }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Status reservasi</small>
                        <strong>{{ $reservasi->status_reservasi->value }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Status verifikasi</small>
                        <strong>{{ $reservasi->status_verifikasi->value }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Status konsultasi</small>
                        <strong><span class="badge text-bg-{{ $reservasi->status_konsultasi_badge }}">{{ $reservasi->status_konsultasi->value }}</span></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
