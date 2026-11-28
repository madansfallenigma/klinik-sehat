@extends('layouts.panel')

@section('title', 'Dashboard Dokter')

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb">Dashboard</div>
            <h1>Selamat datang, {{ $dokter->nama_dokter }}</h1>
            <p>{{ $dokter->spesialisasi }} &middot; Ringkasan jadwal dan pasien konsultasi Anda.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('dokter.konsultasi.index') }}" class="panel-btn panel-btn-primary"><i class="bi bi-calendar2-week"></i> Jadwal Konsultasi</a>
        </div>
    </div>

    <div class="panel-stat-grid">
        <div class="panel-stat is-green">
            <span class="panel-stat-icon"><i class="bi bi-people"></i></span>
            <small>Pasien hari ini</small>
            <strong>{{ $ringkasan['hari_ini'] }}</strong>
            <div class="panel-meta mt-2">reservasi berhasil</div>
        </div>
        <div class="panel-stat">
            <span class="panel-stat-icon"><i class="bi bi-calendar2-check"></i></span>
            <small>Reservasi mendatang</small>
            <strong>{{ $ringkasan['mendatang'] }}</strong>
            <div class="panel-meta mt-2">setelah hari ini</div>
        </div>
        <div class="panel-stat is-amber">
            <span class="panel-stat-icon"><i class="bi bi-person-heart"></i></span>
            <small>Total pasien</small>
            <strong>{{ $ringkasan['total_pasien'] }}</strong>
            <div class="panel-meta mt-2">pasien unik</div>
        </div>
        <div class="panel-stat is-red">
            <span class="panel-stat-icon"><i class="bi bi-patch-question"></i></span>
            <small>Belum diverifikasi</small>
            <strong>{{ $ringkasan['belum_diverifikasi'] }}</strong>
            <div class="panel-meta mt-2">perlu pemeriksaan admin</div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2>Pasien Hari Ini</h2>
                    <a href="{{ route('dokter.konsultasi.index', ['tanggal' => today()->toDateString()]) }}">Lihat semua</a>
                </div>

                @if ($reservasiHariIni->isEmpty())
                    <div class="panel-empty">Belum ada pasien yang dijadwalkan hari ini.</div>
                @else
                    <div class="table-responsive">
                        <table class="panel-table">
                            <thead>
                                <tr>
                                    <th>Antrean</th>
                                    <th>Pasien</th>
                                    <th>Jam</th>
                                    <th>Keluhan</th>
                                    <th>Verifikasi</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservasiHariIni as $item)
                                    <tr>
                                        <td><strong>{{ $item->no_antrean_format }}</strong></td>
                                        <td>
                                            {{ $item->pasien?->nama }}
                                            <div class="text-muted small">{{ $item->pasien?->nik }}</div>
                                        </td>
                                        <td>{{ $item->jam_konsultasi }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($item->keluhan, 48) }}</td>
                                        <td><span class="badge text-bg-{{ $item->verifikasi_badge }}">{{ $item->status_verifikasi->value }}</span></td>
                                        <td class="text-end">
                                            <a href="{{ route('dokter.konsultasi.show', $item) }}" class="panel-btn panel-btn-outline panel-btn-sm">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-xl-4">
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2>Jadwal Mendatang</h2>
                </div>

                @if ($jadwalMendatang->isEmpty())
                    <div class="panel-empty">Belum ada jadwal praktik mendatang.</div>
                @else
                    <div class="d-grid gap-3">
                        @foreach ($jadwalMendatang as $jadwal)
                            <div class="border rounded p-3">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <strong class="d-block">{{ $jadwal->tanggal_format }}</strong>
                                        <span class="text-muted small">{{ $jadwal->jam_format }}</span>
                                    </div>
                                    <span class="badge text-bg-{{ $jadwal->status_badge }}">{{ $jadwal->status->value }}</span>
                                </div>
                                <div class="panel-meta mt-2">
                                    <span><i class="bi bi-people me-1"></i>{{ $jadwal->jumlah_terisi }}/{{ $jadwal->kuota_antrean }} antrean</span>
                                    <span><i class="bi bi-hourglass me-1"></i>Sisa {{ $jadwal->sisa_kuota }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="panel-card">
                <div class="panel-card-header">
                    <h2>Informasi</h2>
                </div>
                <ul class="booking-notes">
                    <li><i class="bi bi-clock-history"></i><span>Pasien diharapkan datang 15 menit sebelum jadwal konsultasi.</span></li>
                    <li><i class="bi bi-ticket-perforated"></i><span>Nomor antrean mengikuti urutan reservasi pada tanggal konsultasi.</span></li>
                    <li><i class="bi bi-patch-check"></i><span>Verifikasi reservasi dilakukan oleh admin klinik.</span></li>
                </ul>
            </div>
        </div>
    </div>
@endsection
