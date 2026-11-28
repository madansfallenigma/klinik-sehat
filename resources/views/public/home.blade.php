@extends('layouts.front')

@section('title', 'Klinik Sehat — Reservasi Dokter Online')

@section('content')
    @php($contohDokter = $dokterUnggulan->first())

    <section class="hero">
        <div class="container">
            <div class="hero-grid">
                <div>
                    <span class="eyebrow">Reservasi Klinik Online</span>
                    <h1>Konsultasi lebih mudah, <span class="hero-highlight">antrean lebih pasti.</span></h1>
                    <p class="hero-lead">
                        Pilih dokter, tentukan jadwal praktik, dan dapatkan nomor reservasi serta nomor antrean
                        secara otomatis. Tidak perlu datang lebih awal hanya untuk mengambil nomor.
                    </p>
                    <div class="hero-actions">
                        <a href="{{ auth()->check() && auth()->user()->isPasien() ? route('dokter.index') : route('register') }}" class="btn btn-clinic btn-lg">
                            <i class="bi bi-calendar2-plus me-2"></i>Buat Reservasi
                        </a>
                        <a href="{{ route('dokter.index') }}" class="btn btn-outline-clinic btn-lg">
                            Lihat Dokter <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                    <div class="hero-trust">
                        <div class="hero-stat">
                            <strong>{{ $statistik['dokter'] }}+</strong>
                            <span>Dokter aktif</span>
                        </div>
                        <div class="hero-stat">
                            <strong>{{ number_format($statistik['pasien'], 0, ',', '.') }}</strong>
                            <span>Pasien terdaftar</span>
                        </div>
                        <div class="hero-stat">
                            <strong>{{ number_format($statistik['reservasi'], 0, ',', '.') }}</strong>
                            <span>Reservasi berhasil</span>
                        </div>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="appointment-preview">
                        <div class="appointment-preview-top">
                            <div>
                                <small>Contoh bukti reservasi</small>
                                <strong>Konsultasi Terjadwal</strong>
                            </div>
                            <span class="appointment-live">Aktif</span>
                        </div>
                        <div class="appointment-doctor">
                            @if ($contohDokter?->foto_url)
                                <img src="{{ $contohDokter->foto_url }}" alt="" class="doctor-avatar">
                            @else
                                <span class="doctor-avatar doctor-avatar-initials">{{ $contohDokter?->inisial ?? 'KS' }}</span>
                            @endif
                            <div>
                                <h4>{{ $contohDokter?->nama_dokter ?? 'dr. Andi Pratama' }}</h4>
                                <p>{{ $contohDokter?->spesialisasi ?? 'Dokter Umum' }}</p>
                            </div>
                        </div>
                        <div class="appointment-details">
                            <div class="appointment-detail">
                                <small>Tanggal</small>
                                <strong>{{ now()->addDays(2)->locale('id')->translatedFormat('d M Y') }}</strong>
                            </div>
                            <div class="appointment-detail">
                                <small>Jam</small>
                                <strong>09.00 - 12.00</strong>
                            </div>
                            <div class="appointment-detail">
                                <small>No. Reservasi</small>
                                <strong>RSV-{{ now()->format('Ymd') }}-0001</strong>
                            </div>
                            <div class="appointment-detail">
                                <small>Lokasi</small>
                                <strong>Klinik Sehat</strong>
                            </div>
                        </div>
                        <div class="appointment-queue">
                            <div>
                                <small>Nomor Antrean</small>
                                <strong>012</strong>
                            </div>
                            <i class="bi bi-ticket-perforated"></i>
                        </div>
                    </div>
                    <div class="floating-card floating-card-one">
                        <i class="bi bi-shield-check"></i>
                        <span>Data reservasi tersimpan</span>
                    </div>
                    <div class="floating-card floating-card-two">
                        <i class="bi bi-clock-history"></i>
                        <span>Antrean otomatis</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="layanan">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Layanan Klinik</span>
                <h2 class="section-title">Konsultasi sesuai kebutuhan Anda</h2>
                <p class="section-subtitle">Pilih dokter dengan spesialisasi yang sesuai, lalu tentukan jadwal praktik yang tersedia.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="service-card">
                        <span class="service-icon"><i class="bi bi-heart-pulse"></i></span>
                        <h3>Dokter Umum</h3>
                        <p>Pemeriksaan kesehatan umum, keluhan ringan, konsultasi awal, dan rujukan lanjutan.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="service-card">
                        <span class="service-icon"><i class="bi bi-emoji-smile"></i></span>
                        <h3>Spesialis Anak</h3>
                        <p>Konsultasi tumbuh kembang, imunisasi, serta keluhan kesehatan anak sehari-hari.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="service-card">
                        <span class="service-icon"><i class="bi bi-clipboard2-pulse"></i></span>
                        <h3>Penyakit Dalam</h3>
                        <p>Penanganan keluhan kronis, pemeriksaan lanjutan, dan konsultasi penyakit dalam.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="service-card">
                        <span class="service-icon"><i class="bi bi-brightness-high"></i></span>
                        <h3>Dokter Gigi</h3>
                        <p>Pemeriksaan gigi dan mulut, konsultasi perawatan, serta tindakan dasar.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container">
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
                <div>
                    <span class="eyebrow">Tim Medis</span>
                    <h2 class="section-title mb-2">Dokter pilihan di Klinik Sehat</h2>
                    <p class="section-subtitle mb-0">Kenali dokter kami sebelum menentukan jadwal konsultasi.</p>
                </div>
                <a href="{{ route('dokter.index') }}" class="btn btn-outline-clinic">
                    Lihat Semua Dokter <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            @if ($dokterUnggulan->isEmpty())
                <div class="empty-state">
                    <span class="empty-state-icon"><i class="bi bi-person-badge"></i></span>
                    <h3>Belum ada dokter tersedia</h3>
                    <p>Data dokter akan tampil setelah admin menambahkannya.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($dokterUnggulan as $dokter)
                        <div class="col-md-6 col-xl-3">
                            @include('partials.doctor-card', ['dokter' => $dokter])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section" id="alur-reservasi">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Cara Reservasi</span>
                <h2 class="section-title">Empat langkah menuju jadwal konsultasi</h2>
                <p class="section-subtitle">Prosesnya singkat dan seluruh informasi reservasi tersimpan di akun Anda.</p>
            </div>
            <div class="step-grid">
                <div class="step-card">
                    <span class="step-number">01</span>
                    <h3>Daftar atau masuk</h3>
                    <p>Buat akun pasien untuk dapat melakukan reservasi dan melihat riwayat konsultasi.</p>
                </div>
                <div class="step-card">
                    <span class="step-number">02</span>
                    <h3>Pilih dokter</h3>
                    <p>Baca profil dokter, spesialisasi, pengalaman, dan jadwal praktik yang tersedia.</p>
                </div>
                <div class="step-card">
                    <span class="step-number">03</span>
                    <h3>Tentukan jadwal</h3>
                    <p>Pilih tanggal dan jam konsultasi, lalu tuliskan keluhan yang ingin dikonsultasikan.</p>
                </div>
                <div class="step-card">
                    <span class="step-number">04</span>
                    <h3>Simpan bukti reservasi</h3>
                    <p>Nomor reservasi dan nomor antrean langsung terbit dan dapat dicetak atau disimpan.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <span class="eyebrow">Mengapa Klinik Sehat</span>
                    <h2 class="section-title">Reservasi yang jelas, pelayanan yang teratur</h2>
                    <p class="section-subtitle mb-4">Kami merancang alur reservasi agar pasien dan tenaga medis memiliki informasi yang sama sebelum konsultasi.</p>
                    <div class="feature-list">
                        <div class="feature-item">
                            <span class="feature-item-icon"><i class="bi bi-calendar2-check"></i></span>
                            <div>
                                <h3>Jadwal praktik terupdate</h3>
                                <p>Jadwal dan kuota antrean ditampilkan berdasarkan data yang dikelola admin.</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <span class="feature-item-icon"><i class="bi bi-ticket-perforated"></i></span>
                            <div>
                                <h3>Nomor antrean otomatis</h3>
                                <p>Setiap dokter memiliki urutan antrean sendiri pada tanggal konsultasi.</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <span class="feature-item-icon"><i class="bi bi-shield-check"></i></span>
                            <div>
                                <h3>Riwayat reservasi tersimpan</h3>
                                <p>Pasien dapat membuka kembali detail reservasi dan bukti konsultasi kapan saja.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="content-card">
                        <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                            <div>
                                <span class="eyebrow mb-2">Contoh Jadwal</span>
                                <h3 class="mb-1">{{ $contohDokter?->nama_dokter ?? 'dr. Andi Pratama' }}</h3>
                                <p class="text-muted mb-0">{{ $contohDokter?->spesialisasi ?? 'Dokter Umum' }}</p>
                            </div>
                            <span class="badge text-bg-success">Tersedia</span>
                        </div>
                        <div class="schedule-date-heading">
                            <i class="bi bi-calendar3"></i> {{ now()->addDays(2)->locale('id')->translatedFormat('l, d F Y') }}
                        </div>
                        <div class="schedule-grid">
                            <div class="schedule-slot">
                                <div>
                                    <span class="schedule-slot-time"><i class="bi bi-clock"></i> 09.00 - 12.00</span>
                                    <span class="schedule-slot-meta">Sisa 8 dari 12 kuota</span>
                                </div>
                            </div>
                            <div class="schedule-slot">
                                <div>
                                    <span class="schedule-slot-time"><i class="bi bi-clock"></i> 16.00 - 19.00</span>
                                    <span class="schedule-slot-meta">Sisa 5 dari 10 kuota</span>
                                </div>
                            </div>
                        </div>
                        <hr class="my-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <small class="text-muted d-block">Biaya konsultasi</small>
                                <strong class="text-clinic">Rp {{ number_format((float) ($contohDokter?->biaya_konsultasi ?? 100000), 0, ',', '.') }}</strong>
                            </div>
                            <a href="{{ route('dokter.index') }}" class="btn btn-clinic">
                                Pilih Jadwal <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section pt-0">
        <div class="container">
            <div class="cta-banner">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="eyebrow eyebrow-light">Siap Berkonsultasi?</span>
                        <h2>Buat reservasi sekarang, datang sesuai jadwal.</h2>
                        <p>Pilih dokter dan jadwal yang paling sesuai untuk Anda dan keluarga.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ auth()->check() && auth()->user()->isPasien() ? route('dokter.index') : route('register') }}" class="btn btn-accent btn-lg">
                            Mulai Reservasi <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
