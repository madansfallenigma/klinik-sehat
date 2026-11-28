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

            @if ($reservasi->is_konsultasi_selesai)
                <div class="alert alert-success d-flex gap-2 align-items-start">
                    <i class="bi bi-check2-circle mt-1"></i>
                    <div>
                        <strong>Konsultasi telah selesai.</strong>
                        <p class="mb-0 small">Terima kasih telah menggunakan layanan Klinik Sehat.</p>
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
                            <li><span>Status</span><strong><span class="badge text-bg-{{ $reservasi->status_badge }}">{{ $reservasi->status_reservasi->value }}</span></strong></li>
                            <li><span>Verifikasi</span><strong><span class="badge text-bg-{{ $reservasi->verifikasi_badge }}">{{ $reservasi->status_verifikasi->value }}</span></strong></li>
                            <li><span>Konsultasi</span><strong><span class="badge text-bg-{{ $reservasi->status_konsultasi_badge }}">{{ $reservasi->status_konsultasi->value }}</span></strong></li>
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
                                <li><span>Metode</span><strong>{{ $pembayaran->metode_pembayaran->value }}</strong></li>
                                <li><span>Nominal</span><strong>{{ $pembayaran->nominal_format }}</strong></li>
                            </ul>
                            @if ($pembayaran->status_pembayaran === \App\Models\Pembayaran::STATUS_DITOLAK)
                                <div class="alert alert-danger small mt-3 mb-0">Alasan: {{ $pembayaran->alasan_penolakan }}</div>
                            @endif
                        @else
                            <p class="text-muted small mb-0">Pembayaran belum tersedia.</p>
                        @endif
                        @if ($reservasi->status_reservasi !== \App\Models\Reservasi::STATUS_DIBATALKAN)
                            <a href="{{ route('pasien.pembayaran.show', $reservasi) }}" class="btn btn-clinic w-100 mt-3">
                                <i class="bi bi-credit-card me-1"></i> Lihat / Bayar
                            </a>
                        @endif
                    </div>

                    <div class="content-card">
                        <h2>Aksi</h2>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-clinic" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak / Simpan PDF</button>
                            @if ($reservasi->bisa_direschedule_pasien)
                                <a href="{{ route('pasien.reservasi.reschedule', $reservasi) }}" class="btn btn-outline-clinic"><i class="bi bi-calendar2-week me-1"></i> Ubah Jadwal</a>
                            @endif
                            @if ($reservasi->bisa_diubah_pasien)
                                <form method="POST" action="{{ route('pasien.reservasi.cancel', $reservasi) }}" onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-danger w-100"><i class="bi bi-x-circle me-1"></i> Batalkan Reservasi</button>
                                </form>
                            @endif
                            <a href="{{ route('pasien.reservasi.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat</a>
                            <a href="{{ route('dokter.index') }}" class="btn btn-outline-clinic"><i class="bi bi-calendar2-plus me-1"></i> Buat Reservasi Baru</a>
                        </div>
                    </div>

                    <div class="content-card">
                        <h2>Catatan</h2>
                        <ul class="booking-notes">
                            <li><i class="bi bi-clock-history"></i><span>Datang 15 menit sebelum jam konsultasi.</span></li>
                            <li><i class="bi bi-person-vcard"></i><span>Tunjukkan bukti reservasi dan identitas diri kepada petugas.</span></li>
                            <li><i class="bi bi-pencil-square"></i><span>Perubahan atau pembatalan dapat dilakukan dari halaman ini selama pembayaran belum terverifikasi.</span></li>
                            <li><i class="bi bi-telephone"></i><span>Hubungi admin klinik di (021) 1234-5678 jika memerlukan bantuan.</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
