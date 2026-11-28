@extends('layouts.front')

@section('title', 'Riwayat Reservasi — Klinik Sehat')

@section('content')
    @include('partials.page-hero', [
        'title' => 'Riwayat Reservasi',
        'subtitle' => 'Lihat seluruh reservasi konsultasi yang pernah Anda buat.',
        'eyebrow' => 'Reservasi Pasien',
        'breadcrumbs' => ['Dashboard' => route('pasien.dashboard'), 'Riwayat Reservasi' => null],
    ])

    <section class="section">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div class="btn-group btn-group-sm" role="group" aria-label="Filter status reservasi">
                    <a href="{{ route('pasien.reservasi.index') }}" class="btn {{ $status === '' ? 'btn-clinic' : 'btn-light border' }}">Semua</a>
                    <a href="{{ route('pasien.reservasi.index', ['status' => 'Berhasil']) }}" class="btn {{ $status === 'Berhasil' ? 'btn-clinic' : 'btn-light border' }}">Berhasil</a>
                    <a href="{{ route('pasien.reservasi.index', ['status' => 'Dibatalkan']) }}" class="btn {{ $status === 'Dibatalkan' ? 'btn-clinic' : 'btn-light border' }}">Dibatalkan</a>
                </div>
                <a href="{{ route('dokter.index') }}" class="btn btn-clinic"><i class="bi bi-calendar2-plus me-1"></i> Reservasi Baru</a>
            </div>

            @if ($reservasi->isEmpty())
                <div class="empty-state">
                    <span class="empty-state-icon"><i class="bi bi-clock-history"></i></span>
                    <h3>Belum ada reservasi</h3>
                    <p>Reservasi yang Anda buat akan tampil di halaman ini.</p>
                    <a href="{{ route('dokter.index') }}" class="btn btn-clinic">Cari Dokter</a>
                </div>
            @else
                <div class="content-card">
                    <div class="table-responsive">
                        <table class="table panel-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Nomor Reservasi</th>
                                    <th>Dokter</th>
                                    <th>Tanggal Konsultasi</th>
                                    <th>Antrean</th>
                                    <th>Status</th>
                                    <th>Verifikasi</th>
                                    <th>Konsultasi</th>
                                    <th>Pembayaran</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservasi as $item)
                                    <tr>
                                        <td>
                                            <strong class="d-block">{{ $item->no_reservasi }}</strong>
                                            <small class="text-muted">Dibuat {{ $item->tanggal_reservasi->locale('id')->translatedFormat('d M Y') }}</small>
                                        </td>
                                        <td>
                                            <span class="d-block">{{ $item->dokter?->nama_dokter }}</span>
                                            <small class="text-muted">{{ $item->dokter?->spesialisasi }}</small>
                                        </td>
                                        <td>
                                            <span class="d-block">{{ $item->tanggal_konsultasi_singkat }}</span>
                                            <small class="text-muted">{{ $item->jam_konsultasi }}</small>
                                        </td>
                                        <td><span class="fw-bold">{{ $item->no_antrean_format }}</span></td>
                                        <td><span class="badge text-bg-{{ $item->status_badge }}">{{ $item->status_reservasi->value }}</span></td>
                                        <td><span class="badge text-bg-{{ $item->verifikasi_badge }}">{{ $item->status_verifikasi->value }}</span></td>
                                        <td><span class="badge text-bg-{{ $item->status_konsultasi_badge }}">{{ $item->status_konsultasi->value }}</span></td>
                                        <td>
                                            @if ($item->pembayaran)
                                                <span class="badge text-bg-{{ $item->pembayaran->status_badge }}">{{ $item->pembayaran->status_label }}</span>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex flex-wrap gap-1 justify-content-end">
                                                <a href="{{ route('pasien.reservasi.show', $item) }}" class="btn btn-sm btn-outline-clinic">Detail</a>
                                                <a href="{{ route('pasien.pembayaran.show', $item) }}" class="btn btn-sm btn-light border">Bayar</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4">
                    {{ $reservasi->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
