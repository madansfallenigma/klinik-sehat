@extends('layouts.front')

@section('title', 'Ringkasan Reservasi — Klinik Sehat')

@section('content')
    @include('partials.page-hero', [
        'title' => 'Ringkasan Reservasi',
        'subtitle' => 'Periksa kembali data reservasi sebelum dikonfirmasi.',
        'eyebrow' => 'Reservasi Pasien',
        'breadcrumbs' => ['Dokter' => route('dokter.index'), $dokter->nama_dokter => route('dokter.show', $dokter), 'Ringkasan' => null],
    ])

    <section class="section">
        <div class="container">
            <div class="step-row mb-4">
                <div class="step-item active"><span>1</span> Pilih jadwal</div>
                <div class="step-item active"><span>2</span> Ringkasan</div>
                <div class="step-item"><span>3</span> Selesai</div>
            </div>

            <div class="booking-layout">
                <div>
                    <div class="content-card">
                        <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                            <div>
                                <h2 class="mb-1">Detail Konsultasi</h2>
                                <p class="text-muted small mb-0">Pastikan dokter, tanggal, dan jam konsultasi sudah sesuai.</p>
                            </div>
                            <span class="badge text-bg-success">Siap dikonfirmasi</span>
                        </div>

                        <div class="patient-summary mb-3">
                            <div class="patient-summary-item">
                                <small>Dokter</small>
                                <strong>{{ $dokter->nama_dokter }}</strong>
                            </div>
                            <div class="patient-summary-item">
                                <small>Spesialisasi</small>
                                <strong>{{ $dokter->spesialisasi }}</strong>
                            </div>
                            <div class="patient-summary-item">
                                <small>Tanggal</small>
                                <strong>{{ $jadwal->tanggal_format }}</strong>
                            </div>
                            <div class="patient-summary-item">
                                <small>Jam</small>
                                <strong>{{ $jadwal->jam_format }}</strong>
                            </div>
                        </div>

                        <h3 class="h6 mt-4">Keluhan</h3>
                        <p class="text-muted mb-0">{{ $keluhan }}</p>
                    </div>

                    <div class="content-card">
                        <h2>Data Pasien</h2>
                        <ul class="summary-list">
                            <li><span>Nama pasien</span><strong>{{ $pasien->nama }}</strong></li>
                            <li><span>NIK</span><strong>{{ $pasien->nik }}</strong></li>
                            <li><span>Jenis kelamin</span><strong>{{ $pasien->jenis_kelamin }}</strong></li>
                            <li><span>Tanggal lahir</span><strong>{{ $pasien->tanggal_lahir?->locale('id')->translatedFormat('d F Y') ?? '-' }}</strong></li>
                            <li><span>Nomor telepon</span><strong>{{ $pasien->no_telepon }}</strong></li>
                            <li><span>Alamat</span><strong>{{ $pasien->alamat }}</strong></li>
                        </ul>
                    </div>

                    <form method="POST" action="{{ route('pasien.reservasi.store') }}">
                        @csrf
                        <input type="hidden" name="id_jadwal" value="{{ $jadwal->id_jadwal }}">
                        <input type="hidden" name="keluhan" value="{{ $keluhan }}">

                        <div class="alert alert-info small">
                            <i class="bi bi-info-circle me-1"></i> Dengan mengonfirmasi, nomor reservasi dan nomor antrean akan diterbitkan. Pembatalan hanya dapat dilakukan melalui admin klinik.
                        </div>

                        <div class="d-flex flex-wrap justify-content-between gap-2">
                            <a href="{{ route('pasien.reservasi.create', ['dokter' => $dokter, 'jadwal' => $jadwal->id_jadwal]) }}" class="btn btn-light border">
                                <i class="bi bi-arrow-left me-1"></i> Ubah Jadwal
                            </a>
                            <button type="submit" class="btn btn-clinic btn-lg">
                                <i class="bi bi-check2-circle me-1"></i> Konfirmasi Reservasi
                            </button>
                        </div>
                    </form>
                </div>

                <aside>
                    <div class="booking-summary">
                        <h3>Dokter Dipilih</h3>
                        <div class="booking-doctor">
                            @if ($dokter->foto_url)
                                <img src="{{ $dokter->foto_url }}" alt="Foto {{ $dokter->nama_dokter }}" class="doctor-avatar">
                            @else
                                <span class="doctor-avatar doctor-avatar-initials">{{ $dokter->inisial }}</span>
                            @endif
                            <div>
                                <h4>{{ $dokter->nama_dokter }}</h4>
                                <p>{{ $dokter->spesialisasi }}</p>
                            </div>
                        </div>
                        <ul class="summary-list">
                            <li><span>Biaya konsultasi</span><strong>Rp {{ number_format((float) $dokter->biaya_konsultasi, 0, ',', '.') }}</strong></li>
                            <li><span>Jumlah antrean</span><strong>{{ $jadwal->jumlah_terisi }} dari {{ $jadwal->kuota_antrean }}</strong></li>
                            <li><span>Sisa kuota</span><strong>{{ $jadwal->sisa_kuota }} pasien</strong></li>
                        </ul>
                        <hr>
                        <ul class="booking-notes">
                            <li><i class="bi bi-clock-history"></i><span>Datang 15 menit sebelum jadwal konsultasi.</span></li>
                            <li><i class="bi bi-ticket-perforated"></i><span>Nomor antrean mengikuti urutan reservasi pada dokter dan tanggal yang sama.</span></li>
                            <li><i class="bi bi-shield-check"></i><span>Bukti reservasi dapat dicetak atau disimpan setelah konfirmasi.</span></li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
