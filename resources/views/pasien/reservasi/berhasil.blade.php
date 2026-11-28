@extends('layouts.front')

@section('title', 'Reservasi Berhasil — Klinik Sehat')

@section('content')
    <section class="section">
        <div class="container">
            <div class="step-row mb-4">
                <div class="step-item active"><span>1</span> Pilih jadwal</div>
                <div class="step-item active"><span>2</span> Ringkasan</div>
                <div class="step-item active"><span>3</span> Selesai</div>
            </div>

            <div class="success-banner">
                <span class="success-banner-icon"><i class="bi bi-check-lg"></i></span>
                <div>
                    <h2>Reservasi berhasil dibuat</h2>
                    <p>Nomor reservasi dan nomor antrean Anda sudah diterbitkan. Lanjutkan pembayaran untuk mengonfirmasi reservasi.</p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-xl-10">
                    @include('partials.receipt', ['reservasi' => $reservasi])

                    <div class="receipt-actions">
                        <a href="{{ route('pasien.pembayaran.show', $reservasi) }}" class="btn btn-clinic">
                            <i class="bi bi-credit-card me-1"></i> Lanjutkan Pembayaran
                        </a>
                        <button type="button" class="btn btn-outline-clinic" onclick="window.print()">
                            <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
                        </button>
                        <a href="{{ route('pasien.reservasi.show', $reservasi) }}" class="btn btn-light border">
                            <i class="bi bi-file-earmark-text me-1"></i> Detail Reservasi
                        </a>
                    </div>

                    <div class="alert alert-info small mt-4 mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Reservasi akan dikonfirmasi setelah pembayaran diverifikasi admin. Nomor antrean tetap berlaku dan dapat dilihat pada halaman pembayaran.
                    </div>

                    <div class="alert alert-warning small mt-2 mb-0">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Harap datang 15 menit sebelum jam konsultasi. Jika berhalangan hadir, hubungi admin klinik untuk proses pembatalan.
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
