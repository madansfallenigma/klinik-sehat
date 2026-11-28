@extends('layouts.front')

@section('title', 'Dashboard Pasien — Klinik Sehat')

@section('content')
    <section class="section pt-4">
        <div class="container">
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
                <div>
                    <span class="eyebrow">Dashboard Pasien</span>
                    <h1 class="mb-1">Halo, {{ $pasien->nama }}</h1>
                    <p class="text-muted mb-0">Pantau jadwal konsultasi dan riwayat reservasi Anda di satu tempat.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('dokter.index') }}" class="btn btn-clinic"><i class="bi bi-calendar2-plus me-1"></i> Buat Reservasi</a>
                    <a href="{{ route('pasien.profil.edit') }}" class="btn btn-light border"><i class="bi bi-person me-1"></i> Profil</a>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="stat-card">
                    <span class="stat-icon"><i class="bi bi-calendar2-week"></i></span>
                    <div>
                        <small>Total reservasi</small>
                        <strong>{{ $ringkasan['total'] }}</strong>
                    </div>
                </div>
                <div class="stat-card">
                    <span class="stat-icon"><i class="bi bi-hourglass-split"></i></span>
                    <div>
                        <small>Reservasi aktif</small>
                        <strong>{{ $ringkasan['aktif'] }}</strong>
                    </div>
                </div>
                <div class="stat-card">
                    <span class="stat-icon"><i class="bi bi-patch-check"></i></span>
                    <div>
                        <small>Terverifikasi</small>
                        <strong>{{ $ringkasan['terverifikasi'] }}</strong>
                    </div>
                </div>
                <div class="stat-card">
                    <span class="stat-icon"><i class="bi bi-x-circle"></i></span>
                    <div>
                        <small>Dibatalkan</small>
                        <strong>{{ $ringkasan['dibatalkan'] }}</strong>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    @if ($reservasiBerikutnya)
                        <div class="next-appointment mb-4">
                            <span class="eyebrow">Jadwal Berikutnya</span>
                            <h2>{{ $reservasiBerikutnya->dokter?->nama_dokter }}</h2>
                            <p class="mb-0 text-white-50">{{ $reservasiBerikutnya->dokter?->spesialisasi }} &middot; {{ $reservasiBerikutnya->no_reservasi }}</p>

                            <div class="next-appointment-info">
                                <div class="next-appointment-item">
                                    <small>Tanggal</small>
                                    <strong>{{ $reservasiBerikutnya->tanggal_konsultasi_singkat }}</strong>
                                </div>
                                <div class="next-appointment-item">
                                    <small>Jam</small>
                                    <strong>{{ $reservasiBerikutnya->jam_konsultasi }}</strong>
                                </div>
                                <div class="next-appointment-item">
                                    <small>Nomor antrean</small>
                                    <strong>{{ $reservasiBerikutnya->no_antrean_format }}</strong>
                                </div>
                                <div class="next-appointment-item">
                                    <small>Verifikasi</small>
                                    <strong>{{ $reservasiBerikutnya->status_verifikasi->value }}</strong>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('pasien.reservasi.show', $reservasiBerikutnya) }}" class="btn btn-accent">Lihat Detail</a>
                                <a href="{{ route('pasien.reservasi.berhasil', $reservasiBerikutnya) }}" class="btn btn-light-outline">Buka Bukti Reservasi</a>
                            </div>
                        </div>
                    @else
                        <div class="empty-state mb-4">
                            <span class="empty-state-icon"><i class="bi bi-calendar2-x"></i></span>
                            <h3>Belum ada jadwal konsultasi</h3>
                            <p>Pilih dokter dan jadwal yang tersedia untuk membuat reservasi baru.</p>
                            <a href="{{ route('dokter.index') }}" class="btn btn-clinic">Cari Dokter</a>
                        </div>
                    @endif

                    <div class="content-card">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <div>
                                <h2 class="mb-1">Reservasi Terbaru</h2>
                                <p class="text-muted small mb-0">Lima reservasi terakhir yang Anda buat.</p>
                            </div>
                            <a href="{{ route('pasien.reservasi.index') }}" class="btn btn-sm btn-outline-clinic">Lihat Semua</a>
                        </div>

                        @if ($reservasiTerbaru->isEmpty())
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada reservasi.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table panel-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Reservasi</th>
                                            <th>Dokter</th>
                                            <th>Jadwal</th>
                                            <th>Status</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($reservasiTerbaru as $item)
                                            <tr>
                                                <td>
                                                    <strong class="d-block">{{ $item->no_reservasi }}</strong>
                                                    <small class="text-muted">Antrean {{ $item->no_antrean_format }}</small>
                                                </td>
                                                <td>
                                                    <span class="d-block">{{ $item->dokter?->nama_dokter }}</span>
                                                    <small class="text-muted">{{ $item->dokter?->spesialisasi }}</small>
                                                </td>
                                                <td>
                                                    <span class="d-block">{{ $item->tanggal_konsultasi_singkat }}</span>
                                                    <small class="text-muted">{{ $item->jam_konsultasi }}</small>
                                                </td>
                                                <td>
                                                    <span class="badge text-bg-{{ $item->status_badge }}">{{ $item->status_reservasi->value }}</span>
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('pasien.reservasi.show', $item) }}" class="btn btn-sm btn-light border">Detail</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="content-card">
                        <h2>Aksi Cepat</h2>
                        <div class="quick-actions">
                            <a href="{{ route('dokter.index') }}" class="quick-action">
                                <i class="bi bi-calendar2-plus"></i>
                                <div>
                                    <strong>Buat reservasi</strong>
                                    <small>Pilih dokter dan jadwal praktik</small>
                                </div>
                            </a>
                            <a href="{{ route('pasien.reservasi.index') }}" class="quick-action">
                                <i class="bi bi-clock-history"></i>
                                <div>
                                    <strong>Riwayat reservasi</strong>
                                    <small>Lihat seluruh reservasi Anda</small>
                                </div>
                            </a>
                            <a href="{{ route('pasien.profil.edit') }}" class="quick-action">
                                <i class="bi bi-person-gear"></i>
                                <div>
                                    <strong>Perbarui profil</strong>
                                    <small>Ubah data kontak dan alamat</small>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="content-card">
                        <h2>Data Pasien</h2>
                        <div class="patient-summary">
                            <div class="patient-summary-item">
                                <small>Nama</small>
                                <strong>{{ $pasien->nama }}</strong>
                            </div>
                            <div class="patient-summary-item">
                                <small>NIK</small>
                                <strong>{{ $pasien->nik }}</strong>
                            </div>
                            <div class="patient-summary-item">
                                <small>Telepon</small>
                                <strong>{{ $pasien->no_telepon }}</strong>
                            </div>
                            <div class="patient-summary-item">
                                <small>Jenis kelamin</small>
                                <strong>{{ $pasien->jenis_kelamin }}</strong>
                            </div>
                        </div>
                        <p class="text-muted small mt-3 mb-0">{{ $pasien->alamat }}</p>
                    </div>

                    <div class="content-card">
                        <h2>Butuh Bantuan?</h2>
                        <p class="text-muted small">Hubungi petugas klinik jika membutuhkan perubahan atau pembatalan reservasi.</p>
                        <div class="d-grid gap-2">
                            <a href="tel:+622112345678" class="btn btn-outline-clinic btn-sm"><i class="bi bi-telephone me-1"></i> (021) 1234-5678</a>
                            <a href="mailto:halo@kliniksehat.test" class="btn btn-light border btn-sm"><i class="bi bi-envelope me-1"></i> halo@kliniksehat.test</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
