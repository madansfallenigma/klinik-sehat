@extends('layouts.front')

@section('title', 'Pembayaran '.$reservasi->no_reservasi.' — Klinik Sehat')

@section('content')
    @include('partials.page-hero', [
        'title' => 'Pembayaran Reservasi',
        'subtitle' => 'Selesaikan pembayaran konsultasi Anda untuk mengonfirmasi reservasi.',
        'eyebrow' => $reservasi->no_reservasi,
        'breadcrumbs' => ['Riwayat Reservasi' => route('pasien.reservasi.index'), 'Pembayaran' => null],
    ])

    <section class="section">
        <div class="container">
            <div class="step-row mb-4">
                <div class="step-item active"><span>1</span> Pilih jadwal</div>
                <div class="step-item active"><span>2</span> Ringkasan</div>
                <div class="step-item active"><span>3</span> Pembayaran</div>
                <div class="step-item"><span>4</span> Konfirmasi</div>
            </div>

            @if ($pembayaran->status_pembayaran === \App\Models\Pembayaran::STATUS_TERVERIFIKASI)
                <div class="alert alert-success d-flex gap-2 align-items-start">
                    <i class="bi bi-patch-check mt-1"></i>
                    <div>
                        <strong>Pembayaran terverifikasi.</strong>
                        <p class="mb-0 small">Reservasi Anda telah dikonfirmasi. Tunjukkan nomor antrean {{ $reservasi->no_antrean_format }} saat datang ke klinik.</p>
                    </div>
                </div>
            @elseif ($pembayaran->status_pembayaran === \App\Models\Pembayaran::STATUS_DITOLAK)
                <div class="alert alert-danger d-flex gap-2 align-items-start">
                    <i class="bi bi-x-octagon mt-1"></i>
                    <div>
                        <strong>Bukti pembayaran ditolak.</strong>
                        <p class="mb-0 small">Alasan: {{ $pembayaran->alasan_penolakan }}. Silakan unggah ulang bukti pembayaran Anda.</p>
                    </div>
                </div>
            @elseif ($pembayaran->status_pembayaran === \App\Models\Pembayaran::STATUS_MENUNGGU)
                <div class="alert alert-warning d-flex gap-2 align-items-start">
                    <i class="bi bi-hourglass-split mt-1"></i>
                    <div>
                        <strong>Bukti pembayaran sedang diperiksa.</strong>
                        <p class="mb-0 small">Admin klinik akan memverifikasi pembayaran Anda. Anda dapat memantau status di halaman ini.</p>
                    </div>
                </div>
            @endif

            <div class="row g-4">
                <div class="col-xl-8">
                    <div class="content-card">
                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
                            <div>
                                <h2 class="mb-1">Detail Pembayaran</h2>
                                <p class="text-muted small mb-0">Periksa kembali detail reservasi sebelum melakukan pembayaran.</p>
                            </div>
                            <span class="badge text-bg-{{ $pembayaran->status_badge }}">{{ $pembayaran->status_label }}</span>
                        </div>
                        <ul class="summary-list">
                            <li><span>Nomor reservasi</span><strong>{{ $reservasi->no_reservasi }}</strong></li>
                            <li><span>Nama pasien</span><strong>{{ $reservasi->pasien?->nama ?? '-' }}</strong></li>
                            <li><span>Dokter</span><strong>{{ $reservasi->dokter?->nama_dokter ?? '-' }}</strong></li>
                            <li><span>Tanggal konsultasi</span><strong>{{ $reservasi->tanggal_konsultasi_format }}</strong></li>
                            <li><span>Jadwal konsultasi</span><strong>{{ $reservasi->jam_konsultasi }}</strong></li>
                            <li><span>Biaya reservasi</span><strong>{{ $pembayaran->nominal_format }}</strong></li>
                            <li><span>Total pembayaran</span><strong class="fs-5 text-clinic">{{ $pembayaran->nominal_format }}</strong></li>
                        </ul>
                    </div>

                    <div class="content-card">
                        <h2>Metode Pembayaran</h2>
                        <p class="text-muted small">Pilih salah satu metode pembayaran berikut, lalu unggah bukti transaksi.</p>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran_display" id="tampil-qris" checked disabled>
                                    <label class="form-check-label fw-semibold" for="tampil-qris"><i class="bi bi-qr-code me-1"></i> QRIS</label>
                                </div>
                                <div class="text-center mt-2">
                                    <img src="{{ $qrisUrl }}" alt="QRIS Klinik Sehat" class="img-fluid rounded border" style="max-height: 220px;">
                                </div>
                                <ul class="summary-list mt-3">
                                    <li><span>Merchant</span><strong>{{ $qris['merchant_name'] ?: '-' }}</strong></li>
                                    <li><span>Nominal</span><strong>{{ $pembayaran->nominal_format }}</strong></li>
                                </ul>
                                @unless ($qris['image'])
                                    <div class="alert alert-warning small mb-0">
                                        <i class="bi bi-exclamation-triangle me-1"></i> QRIS klinik belum dikonfigurasi. Hubungi admin klinik untuk informasi pembayaran.
                                    </div>
                                @endunless
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran_display" id="tampil-transfer" disabled>
                                    <label class="form-check-label fw-semibold" for="tampil-transfer"><i class="bi bi-bank me-1"></i> Transfer Bank</label>
                                </div>
                                <ul class="summary-list mt-3">
                                    <li><span>Nama bank</span><strong>{{ $bank['name'] ?: 'Belum dikonfigurasi' }}</strong></li>
                                    <li><span>Nomor rekening</span><strong>{{ $bank['account_number'] ?: 'Belum dikonfigurasi' }}</strong></li>
                                    <li><span>Nama pemilik rekening</span><strong>{{ $bank['account_name'] ?: 'Belum dikonfigurasi' }}</strong></li>
                                    <li><span>Nominal</span><strong>{{ $pembayaran->nominal_format }}</strong></li>
                                </ul>
                                @unless ($bank['name'] && $bank['account_number'] && $bank['account_name'])
                                    <div class="alert alert-warning small mb-0">
                                        <i class="bi bi-exclamation-triangle me-1"></i> Data rekening klinik belum dikonfigurasi. Hubungi admin klinik untuk informasi pembayaran.
                                    </div>
                                @endunless
                            </div>
                        </div>
                    </div>

                    @if ($pembayaran->status_pembayaran !== \App\Models\Pembayaran::STATUS_TERVERIFIKASI)
                        @if ($midtransEnabled)
                            <div class="content-card">
                                <h2>Bayar Otomatis dengan Midtrans</h2>
                                <p class="text-muted small">Pembayaran akan dikonfirmasi otomatis setelah berhasil. Anda dapat memilih QRIS, virtual account, e-wallet, atau metode lain yang tersedia di Midtrans.</p>
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <button type="button" class="btn btn-clinic" id="btn-midtrans-pay">
                                        <i class="bi bi-credit-card me-1"></i> Bayar Sekarang
                                    </button>
                                    <span class="small text-muted" id="midtrans-status"></span>
                                </div>
                            </div>
                        @endif

                        <div class="content-card">
                            <h2>Upload Bukti Pembayaran Manual</h2>
                            <p class="text-muted small">Jika Anda membayar manual melalui QRIS/transfer bank, unggah bukti pembayaran di sini.</p>
                            @if ($pembayaran->bukti_pembayaran)
                                <div class="mb-3">
                                    <small class="text-muted d-block">Bukti yang telah diunggah:</small>
                                    <a href="{{ route('pasien.pembayaran.bukti', $pembayaran) }}" target="_blank" rel="noopener">
                                        <img src="{{ route('pasien.pembayaran.bukti', $pembayaran) }}" alt="Bukti pembayaran" class="img-fluid rounded border mt-2" style="max-height: 220px;">
                                    </a>
                                </div>
                            @endif
                            <form method="POST" action="{{ route('pasien.pembayaran.upload', $pembayaran) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Metode pembayaran yang digunakan <span class="text-danger">*</span></label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="metode-qris" value="{{ \App\Models\Pembayaran::METODE_QRIS->value }}" @checked(old('metode_pembayaran', $pembayaran->metode_pembayaran?->value) === \App\Models\Pembayaran::METODE_QRIS->value)>
                                        <label class="form-check-label" for="metode-qris">QRIS</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="metode-transfer" value="{{ \App\Models\Pembayaran::METODE_TRANSFER->value }}" @checked(old('metode_pembayaran', $pembayaran->metode_pembayaran?->value) === \App\Models\Pembayaran::METODE_TRANSFER->value)>
                                        <label class="form-check-label" for="metode-transfer">Transfer Bank</label>
                                    </div>
                                    @error('metode_pembayaran')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="bukti_pembayaran" class="form-label">Bukti pembayaran <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="bukti_pembayaran" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                                    <div class="form-text">Format JPG, JPEG, atau PNG. Ukuran maksimal 2 MB. Wajib diunggah setelah transaksi selesai.</div>
                                    @error('bukti_pembayaran')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-clinic">
                                    <i class="bi bi-upload me-1"></i> {{ $pembayaran->bukti_pembayaran ? 'Unggah Ulang Bukti' : 'Kirim Bukti Pembayaran' }}
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <div class="col-xl-4">
                    <div class="content-card">
                        <h2>Status Pembayaran</h2>
                        <ul class="summary-list">
                            <li><span>Status</span><strong><span class="badge text-bg-{{ $pembayaran->status_badge }}">{{ $pembayaran->status_label }}</span></strong></li>
                            <li><span>Status reservasi</span><strong>{{ $reservasi->status_reservasi->value }}</strong></li>
                            <li><span>Nomor antrean</span><strong>{{ $reservasi->no_antrean_format }}</strong></li>
                            <li><span>Waktu pembayaran</span><strong>{{ $pembayaran->waktu_pembayaran_format }}</strong></li>
                            <li><span>Waktu verifikasi</span><strong>{{ $pembayaran->waktu_verifikasi_format }}</strong></li>
                        </ul>
                        @if ($pembayaran->status_pembayaran === \App\Models\Pembayaran::STATUS_DITOLAK)
                            <div class="alert alert-danger small mt-3 mb-0">
                                <strong>Alasan penolakan:</strong><br>{{ $pembayaran->alasan_penolakan }}
                            </div>
                        @endif
                    </div>

                    <div class="content-card">
                        <h2>Aksi</h2>
                        <div class="d-grid gap-2">
                            <a href="{{ route('pasien.reservasi.show', $reservasi) }}" class="btn btn-outline-clinic"><i class="bi bi-file-earmark-text me-1"></i> Detail Reservasi</a>
                            <a href="{{ route('pasien.pembayaran.index') }}" class="btn btn-light border"><i class="bi bi-clock-history me-1"></i> Riwayat Pembayaran</a>
                            <button type="button" class="btn btn-light border" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak Halaman</button>
                        </div>
                    </div>

                    @if ($riwayat->isNotEmpty())
                        <div class="content-card">
                            <h2>Riwayat Terbaru</h2>
                            <ul class="booking-notes">
                                @foreach ($riwayat as $item)
                                    <li>
                                        <i class="bi bi-receipt"></i>
                                        <span>{{ $item->reservasi?->no_reservasi }} &middot; {{ $item->nominal_format }} &middot; {{ $item->status_label }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if ($midtransEnabled && $pembayaran->status_pembayaran !== \App\Models\Pembayaran::STATUS_TERVERIFIKASI)
        <script src="{{ $midtransSnapUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const btn = document.getElementById('btn-midtrans-pay');
                const status = document.getElementById('midtrans-status');
                if (!btn) return;
                btn.addEventListener('click', async function () {
                    btn.disabled = true;
                    status.textContent = 'Memproses...';
                    try {
                        const res = await fetch('{{ route('pasien.pembayaran.midtrans.token', $pembayaran) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({})
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message || 'Gagal membuat transaksi.');
                        window.snap.pay(data.snap_token, {
                            onSuccess: function () { window.location.reload(); },
                            onPending: function () { window.location.reload(); },
                            onError: function () { status.textContent = 'Pembayaran gagal. Silakan coba lagi.'; btn.disabled = false; },
                            onClose: function () { status.textContent = ''; btn.disabled = false; }
                        });
                    } catch (e) {
                        status.textContent = e.message || 'Terjadi kesalahan.';
                        btn.disabled = false;
                    }
                });
            });
        </script>
    @endif
@endsection
