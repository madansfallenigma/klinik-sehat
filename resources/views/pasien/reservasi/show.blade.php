@extends('layouts.front')

@section('title', 'Detail Reservasi '.$reservasi->no_reservasi.' — Klinik Sehat')

@section('content')
    @include('partials.page-hero', [
        'title' => 'Detail Reservasi',
        'subtitle' => 'Informasi lengkap reservasi konsultasi Anda.',
        'eyebrow' => $reservasi->no_reservasi,
        'breadcrumbs' => ['Riwayat Reservasi' => route('pasien.reservasi.index'), $reservasi->no_reservasi => null],
    ])

    <section class="section">
        <div class="container">
            @if ($reservasi->status_reservasi === \App\Models\Reservasi::STATUS_DIBATALKAN)
                <div class="alert alert-danger d-flex gap-2 align-items-start">
                    <i class="bi bi-x-circle mt-1"></i>
                    <div>
                        <strong>Reservasi ini telah dibatalkan.</strong>
                        <p class="mb-0 small">Hubungi admin klinik jika memerlukan informasi lebih lanjut atau ingin membuat reservasi baru.</p>
                    </div>
                </div>
            @endif

            <div class="row g-4">
                <div class="col-xl-8">
                    @include('partials.receipt', ['reservasi' => $reservasi])
                </div>

                <div class="col-xl-4">
                    <div class="content-card">
                        <h2>Status Reservasi</h2>
                        <ul class="summary-list">
                            <li><span>Status</span><strong><span class="badge text-bg-{{ $reservasi->status_badge }}">{{ $reservasi->status_reservasi }}</span></strong></li>
                            <li><span>Verifikasi</span><strong><span class="badge text-bg-{{ $reservasi->verifikasi_badge }}">{{ $reservasi->status_verifikasi }}</span></strong></li>
                            <li><span>Nomor antrean</span><strong>{{ $reservasi->no_antrean_format }}</strong></li>
                            <li><span>Dibuat pada</span><strong>{{ $reservasi->tanggal_reservasi?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }} WIB</strong></li>
                        </ul>
                    </div>

                    @php($pembayaran = $reservasi->pembayaran)
                    <div class="content-card">
                        <h2>Status Pembayaran</h2>
                        @if ($pembayaran)
                            <ul class="summary-list">
                                <li><span>Status</span><strong><span class="badge text-bg-{{ $pembayaran->status_badge }}">{{ $pembayaran->status_label }}</span></strong></li>
                                <li><span>Metode</span><strong>{{ $pembayaran->metode_pembayaran }}</strong></li>
                                <li><span>Nominal</span><strong>{{ $pembayaran->nominal_format }}</strong></li>
                            </ul>
                            @if ($pembayaran->status_pembayaran === \App\Models\Pembayaran::STATUS_DITOLAK)
                                <div class="alert alert-danger small mt-3 mb-0">Alasan: {{ $pembayaran->alasan_penolakan }}</div>
                            @endif
                        @else
                            <p class="text-muted small mb-0">Pembayaran belum tersedia.</p>
                        @endif
                        <a href="{{ route('pasien.pembayaran.show', $reservasi) }}" class="btn btn-clinic w-100 mt-3">
                            <i class="bi bi-credit-card me-1"></i> Lihat / Bayar
                        </a>
                    </div>

                    <div class="content-card">
                        <h2>Aksi</h2>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-clinic" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak / Simpan PDF</button>
                            <a href="{{ route('pasien.reservasi.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat</a>
                            <a href="{{ route('dokter.index') }}" class="btn btn-outline-clinic"><i class="bi bi-calendar2-plus me-1"></i> Buat Reservasi Baru</a>
                        </div>
                    </div>

                    <div class="content-card">
                        <h2>Catatan</h2>
                        <ul class="booking-notes">
                            <li><i class="bi bi-clock-history"></i><span>Datang 15 menit sebelum jam konsultasi.</span></li>
                            <li><i class="bi bi-person-vcard"></i><span>Tunjukkan bukti reservasi dan identitas diri kepada petugas.</span></li>
                            <li><i class="bi bi-telephone"></i><span>Hubungi admin klinik di (021) 1234-5678 untuk perubahan atau pembatalan.</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
