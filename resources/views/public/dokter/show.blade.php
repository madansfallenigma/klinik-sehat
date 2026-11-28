@extends('layouts.front')

@section('title', $dokter->nama_dokter.' — Klinik Sehat')

@section('content')
    @include('partials.page-hero', [
        'title' => 'Profil Dokter',
        'subtitle' => 'Kenali dokter dan pilih jadwal praktik yang tersedia.',
        'eyebrow' => 'Tim Medis',
        'breadcrumbs' => ['Dokter' => route('dokter.index'), $dokter->nama_dokter => null],
    ])

    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="profile-panel">
                        <div class="text-center">
                            @if ($dokter->foto_url)
                                <img src="{{ $dokter->foto_url }}" alt="Foto {{ $dokter->nama_dokter }}" class="doctor-avatar mx-auto">
                            @else
                                <span class="doctor-avatar doctor-avatar-initials mx-auto">{{ $dokter->inisial }}</span>
                            @endif
                            <h1>{{ $dokter->nama_dokter }}</h1>
                            <span class="specialty"><i class="bi bi-patch-check"></i> {{ $dokter->spesialisasi }}</span>
                        </div>

                        <div class="profile-stats">
                            <div class="profile-stat">
                                <small>Rating</small>
                                <strong><i class="bi bi-star-fill text-warning"></i> {{ $dokter->rating ? number_format((float) $dokter->rating, 1, ',', '.') : 'Baru' }}</strong>
                            </div>
                            <div class="profile-stat">
                                <small>Pasien ditangani</small>
                                <strong>{{ number_format($jumlahPasien, 0, ',', '.') }}</strong>
                            </div>
                            <div class="profile-stat">
                                <small>Biaya konsultasi</small>
                                <strong>Rp {{ number_format((float) $dokter->biaya_konsultasi, 0, ',', '.') }}</strong>
                            </div>
                            <div class="profile-stat">
                                <small>Jadwal tersedia</small>
                                <strong>{{ $jadwal->count() }} sesi</strong>
                            </div>
                        </div>

                        <div class="profile-contact">
                            <p><i class="bi bi-gender-ambiguous"></i> {{ $dokter->jenis_kelamin }}</p>
                            <p><i class="bi bi-envelope"></i> {{ $dokter->email }}</p>
                            <p><i class="bi bi-telephone"></i> {{ $dokter->no_telepon }}</p>
                        </div>

                        @if (auth()->check() && ! auth()->user()->isPasien())
                            <div class="alert alert-info small mt-3 mb-0">
                                <i class="bi bi-info-circle me-1"></i> Reservasi hanya dapat dilakukan menggunakan akun pasien.
                            </div>
                        @else
                            <a href="{{ route('pasien.reservasi.create', $dokter) }}" class="btn btn-clinic w-100 mt-3">
                                <i class="bi bi-calendar2-plus me-2"></i>Book Appointment
                            </a>
                            @guest
                                <p class="text-muted small text-center mt-2 mb-0">Anda akan diarahkan untuk masuk atau mendaftar terlebih dahulu.</p>
                            @endguest
                        @endif
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="content-card">
                        <h2>Tentang Dokter</h2>
                        <p class="text-muted mb-0">{!! nl2br(e($dokter->pengalaman)) !!}</p>
                    </div>

                    <div class="content-card">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <div>
                                <h2 class="mb-1">Jadwal Praktik</h2>
                                <p class="text-muted small mb-0">Pilih sesi jadwal yang masih memiliki kuota.</p>
                            </div>
                            <span class="badge text-bg-light border">{{ $jadwal->count() }} sesi tersedia</span>
                        </div>

                        @if ($jadwal->isEmpty())
                            <div class="empty-state">
                                <span class="empty-state-icon"><i class="bi bi-calendar-x"></i></span>
                                <h3>Belum ada jadwal tersedia</h3>
                                <p>Silakan periksa kembali beberapa waktu ke depan.</p>
                            </div>
                        @else
                            @foreach ($jadwalPerTanggal as $tanggal => $sesi)
                                <div class="schedule-date-group">
                                    <div class="schedule-date-heading">
                                        <i class="bi bi-calendar3"></i>
                                        {{ $sesi->first()->tanggal_format }}
                                    </div>
                                    <div class="schedule-grid">
                                        @foreach ($sesi as $item)
                                            <div class="schedule-slot {{ $item->is_penuh ? 'is-full' : '' }}">
                                                <div>
                                                    <span class="schedule-slot-time"><i class="bi bi-clock"></i> {{ $item->jam_format }}</span>
                                                    <span class="schedule-slot-meta">
                                                        @if ($item->is_penuh)
                                                            Kuota penuh
                                                        @else
                                                            Sisa {{ $item->sisa_kuota }} dari {{ $item->kuota_antrean }} kuota
                                                        @endif
                                                    </span>
                                                </div>
                                                <div class="schedule-slot-action">
                                                    @if ($item->is_penuh)
                                                        <span class="badge text-bg-secondary">Penuh</span>
                                                    @elseif (auth()->check() && ! auth()->user()->isPasien())
                                                        <span class="badge text-bg-light border">Tersedia</span>
                                                    @else
                                                        <a href="{{ route('pasien.reservasi.create', ['dokter' => $dokter, 'jadwal' => $item->id_jadwal]) }}" class="btn btn-sm btn-outline-clinic">Pilih</a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
