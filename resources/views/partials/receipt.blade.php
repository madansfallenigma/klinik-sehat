<div class="receipt">
    <div class="receipt-head">
        <div class="receipt-brand">
            <span class="brand-mark"><i class="bi bi-plus-lg"></i></span>
            <div>
                <strong>Klinik Sehat</strong>
                <small>Jl. Kesehatan No. 12, Jakarta Selatan<br>(021) 1234-5678 &middot; halo@kliniksehat.test</small>
            </div>
        </div>
        <div class="receipt-status">
            <span class="badge text-bg-{{ $reservasi->status_badge }}">{{ $reservasi->status_reservasi->value }}</span>
            <span class="badge text-bg-{{ $reservasi->verifikasi_badge }}">{{ $reservasi->status_verifikasi->value }}</span>
            @if ($reservasi->pembayaran)
                <span class="badge text-bg-{{ $reservasi->pembayaran->status_badge }}">Pembayaran: {{ $reservasi->pembayaran->status_label }}</span>
            @endif
        </div>
    </div>

    <div class="receipt-title">
        <span class="eyebrow">Bukti Reservasi</span>
        <h2>{{ $reservasi->no_reservasi }}</h2>
        <p>Diterbitkan pada {{ $reservasi->tanggal_reservasi?->copy()->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }} WIB</p>
    </div>

    <div class="receipt-number-grid">
        <div class="receipt-number-box">
            <small>Nomor Reservasi</small>
            <strong>{{ $reservasi->no_reservasi }}</strong>
        </div>
        <div class="receipt-number-box receipt-number-highlight">
            <small>Nomor Antrean</small>
            <strong>{{ $reservasi->no_antrean_format }}</strong>
        </div>
    </div>

    <div class="receipt-details">
        <div class="receipt-row">
            <span>Nama Pasien</span>
            <strong>{{ $reservasi->pasien?->nama ?? '-' }}</strong>
        </div>
        <div class="receipt-row">
            <span>Dokter</span>
            <strong>{{ $reservasi->dokter?->nama_dokter ?? '-' }}</strong>
        </div>
        <div class="receipt-row">
            <span>Spesialisasi</span>
            <strong>{{ $reservasi->dokter?->spesialisasi ?? '-' }}</strong>
        </div>
        <div class="receipt-row">
            <span>Tanggal Konsultasi</span>
            <strong>{{ $reservasi->tanggal_konsultasi_format }}</strong>
        </div>
        <div class="receipt-row">
            <span>Jam Konsultasi</span>
            <strong>{{ $reservasi->jam_konsultasi }}</strong>
        </div>
        <div class="receipt-row">
            <span>Keluhan</span>
            <strong>{{ $reservasi->keluhan }}</strong>
        </div>
        <div class="receipt-row">
            <span>Biaya Konsultasi</span>
            <strong>Rp {{ number_format((float) ($reservasi->dokter?->biaya_konsultasi ?? 0), 0, ',', '.') }}</strong>
        </div>
        <div class="receipt-row">
            <span>Status Reservasi</span>
            <strong>{{ $reservasi->status_reservasi->value }}</strong>
        </div>
        <div class="receipt-row">
            <span>Status Pembayaran</span>
            <strong>{{ $reservasi->pembayaran?->status_label ?? 'Belum tersedia' }}</strong>
        </div>
    </div>

    <div class="receipt-note">
        <i class="bi bi-info-circle"></i>
        <span>Harap datang 15 menit sebelum jam konsultasi dan tunjukkan bukti reservasi ini kepada petugas. Nomor antrean mengikuti urutan reservasi pada dokter dan tanggal yang sama.</span>
    </div>

    <div class="receipt-foot">
        <span>Terima kasih telah mempercayakan kesehatan Anda kepada Klinik Sehat.</span>
        <span>{{ $reservasi->no_reservasi }}</span>
    </div>
</div>
