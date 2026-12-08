@extends('layouts.panel')

@section('title', 'Detail Pembayaran '.$pembayaran->reservasi?->no_reservasi)

@section('content')
    @php
        $gatewayError = data_get($pembayaran->gateway_payload, 'verification_error');
    @endphp

    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb"><a href="{{ route('admin.pembayaran.index') }}">Data Pembayaran</a> / {{ $pembayaran->reservasi?->no_reservasi }}</div>
            <h1>Pembayaran {{ $pembayaran->reservasi?->no_reservasi }}</h1>
            <p>Periksa bukti pembayaran sebelum mengambil tindakan.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('admin.pembayaran.index') }}" class="panel-btn panel-btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2>Bukti Pembayaran</h2>
                    @if ($pembayaran->bukti_pembayaran)
                        <a href="{{ route('admin.pembayaran.bukti', $pembayaran) }}" target="_blank" rel="noopener">Buka gambar</a>
                    @endif
                </div>
                @if ($pembayaran->bukti_pembayaran)
                    <div class="text-center">
                        <img src="{{ route('admin.pembayaran.bukti', $pembayaran) }}" alt="Bukti pembayaran {{ $pembayaran->reservasi?->no_reservasi }}" class="img-fluid rounded border" style="max-height: 480px;">
                    </div>
                @else
                    <div class="panel-empty"><i class="bi bi-image me-1"></i> Pasien belum mengunggah bukti pembayaran.</div>
                @endif
            </div>

            <div class="panel-card">
                <div class="panel-card-header"><h2>Detail Reservasi</h2></div>
                <div class="panel-detail-grid">
                    <div class="panel-detail-item">
                        <small>Nomor reservasi</small>
                        <strong>{{ $pembayaran->reservasi?->no_reservasi ?? '-' }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Nomor antrean</small>
                        <strong>{{ $pembayaran->reservasi?->no_antrean_format ?? '-' }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Nama pasien</small>
                        <strong>{{ $pembayaran->reservasi?->pasien?->nama ?? '-' }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Dokter</small>
                        <strong>{{ $pembayaran->reservasi?->dokter?->nama_dokter ?? '-' }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Tanggal konsultasi</small>
                        <strong>{{ $pembayaran->reservasi?->tanggal_konsultasi_format ?? '-' }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Jadwal</small>
                        <strong>{{ $pembayaran->reservasi?->jam_konsultasi ?? '-' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2>Informasi Pembayaran</h2>
                    <span class="badge text-bg-{{ $pembayaran->status_badge }}">{{ $pembayaran->status_label }}</span>
                </div>
                <div class="panel-detail-grid">
                    <div class="panel-detail-item">
                        <small>Metode pembayaran</small>
                        <strong>{{ $pembayaran->metode_pembayaran->value }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Nominal pembayaran</small>
                        <strong>{{ $pembayaran->nominal_format }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Waktu pembayaran</small>
                        <strong>{{ $pembayaran->waktu_pembayaran_format }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Waktu verifikasi</small>
                        <strong>{{ $pembayaran->waktu_verifikasi_format }}</strong>
                    </div>
                    <div class="panel-detail-item">
                        <small>Diverifikasi oleh</small>
                        <strong>{{ $pembayaran->verifier?->nama ?? ($pembayaran->isGatewayPayment() ? 'Sistem' : '-') }}</strong>
                    </div>
                    @if ($pembayaran->isGatewayPayment())
                        <div class="panel-detail-item">
                            <small>Gateway</small>
                            <strong>{{ ucfirst($pembayaran->payment_gateway) }}</strong>
                        </div>
                        @if ($pembayaran->gateway_order_id)
                            <div class="panel-detail-item">
                                <small>Order ID gateway</small>
                                <strong><code>{{ $pembayaran->gateway_order_id }}</code></strong>
                            </div>
                        @endif
                        @if ($pembayaran->gateway_transaction_id)
                            <div class="panel-detail-item">
                                <small>ID transaksi gateway</small>
                                <strong><code>{{ $pembayaran->gateway_transaction_id }}</code></strong>
                            </div>
                        @endif
                        @if ($pembayaran->gateway_payment_type)
                            <div class="panel-detail-item">
                                <small>Tipe pembayaran</small>
                                <strong>{{ $pembayaran->gateway_payment_type }}</strong>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            @if ($pembayaran->status_pembayaran === \App\Models\Pembayaran::STATUS_DITOLAK)
                <div class="alert alert-danger">
                    <strong>Alasan penolakan:</strong><br>{{ $pembayaran->alasan_penolakan }}
                </div>
            @endif

            @if ($gatewayError)
                <div class="alert alert-warning">
                    <strong>Perlu ditinjau:</strong><br>{{ $gatewayError }}
                </div>
            @endif

            <div class="panel-card">
                <div class="panel-card-header"><h2>Tindakan Admin</h2></div>

                @if ($pembayaran->status_pembayaran === \App\Models\Pembayaran::STATUS_MENUNGGU)
                    <form method="POST" action="{{ route('admin.pembayaran.verify', $pembayaran) }}" class="mb-3">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="panel-btn panel-btn-primary w-100 justify-content-center" onclick="return confirm('Verifikasi pembayaran ini? Reservasi pasien akan dikonfirmasi.')">
                            <i class="bi bi-patch-check"></i> Verifikasi Pembayaran
                        </button>
                    </form>

                    <hr>

                    <form method="POST" action="{{ route('admin.pembayaran.reject', $pembayaran) }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-2">
                            <label for="alasan_penolakan" class="form-label">Alasan penolakan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="alasan_penolakan" name="alasan_penolakan" rows="3" placeholder="Contoh: Nominal pada bukti tidak sesuai.">{{ old('alasan_penolakan') }}</textarea>
                            @error('alasan_penolakan')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="panel-btn panel-btn-danger w-100 justify-content-center">
                            <i class="bi bi-x-octagon"></i> Tolak Pembayaran
                        </button>
                    </form>
                @elseif ($pembayaran->status_pembayaran === \App\Models\Pembayaran::STATUS_TERVERIFIKASI)
                    <div class="alert alert-success mb-0"><i class="bi bi-patch-check me-1"></i> Pembayaran sudah terverifikasi.</div>
                @elseif ($pembayaran->status_pembayaran === \App\Models\Pembayaran::STATUS_DITOLAK)
                    <div class="alert alert-warning mb-0"><i class="bi bi-arrow-repeat me-1"></i> Menunggu pasien mengunggah ulang bukti pembayaran.</div>
                @else
                    <div class="alert alert-secondary mb-0"><i class="bi bi-info-circle me-1"></i> Pasien belum mengunggah bukti pembayaran.</div>
                @endif
            </div>
        </div>
    </div>
@endsection
