@extends('layouts.panel')

@section('title', 'Jadwal Konsultasi')

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb">Dashboard / Jadwal Konsultasi</div>
            <h1>Jadwal Konsultasi</h1>
            <p>Daftar reservasi pasien yang menjadi jadwal konsultasi Anda.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('dokter.konsultasi.index') }}" class="panel-filter">
        <div>
            <label for="tanggal" class="form-label">Tanggal konsultasi</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $tanggal }}">
        </div>
        <div>
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="Berhasil" @selected($status === 'Berhasil')>Berhasil</option>
                <option value="Dibatalkan" @selected($status === 'Dibatalkan')>Dibatalkan</option>
                <option value="semua" @selected($status === 'semua' || $status === '')>Semua status</option>
            </select>
        </div>
        <div>
            <label for="konsultasi" class="form-label">Status konsultasi</label>
            <select class="form-select" id="konsultasi" name="konsultasi">
                <option value="" @selected($konsultasi === '' || $konsultasi === 'semua')>Semua</option>
                <option value="Menunggu" @selected($konsultasi === 'Menunggu')>Menunggu</option>
                <option value="Selesai" @selected($konsultasi === 'Selesai')>Selesai</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="panel-btn panel-btn-outline"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('dokter.konsultasi.index') }}" class="panel-btn panel-btn-light">Reset</a>
        </div>
    </form>

    <div class="panel-card">
        @if ($reservasi->isEmpty())
            <div class="panel-empty">Belum ada reservasi yang cocok dengan filter.</div>
        @else
            <div class="table-responsive">
                <table class="panel-table">
                    <thead>
                        <tr>
                            <th>Antrean</th>
                            <th>Pasien</th>
                            <th>Tanggal Konsultasi</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                            <th>Verifikasi</th>
                            <th>Konsultasi</th>
                            <th>Pembayaran</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reservasi as $item)
                            <tr>
                                <td><strong>{{ $item->no_antrean_format }}</strong></td>
                                <td>
                                    {{ $item->pasien?->nama }}
                                    <div class="text-muted small">{{ $item->pasien?->nik }}</div>
                                </td>
                                <td>
                                    {{ $item->tanggal_konsultasi_singkat }}
                                    <div class="text-muted small">{{ $item->jam_konsultasi }}</div>
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($item->keluhan, 60) }}</td>
                                <td><span class="badge text-bg-{{ $item->status_badge }}">{{ $item->status_reservasi->value }}</span></td>
                                <td><span class="badge text-bg-{{ $item->verifikasi_badge }}">{{ $item->status_verifikasi->value }}</span></td>
                                <td><span class="badge text-bg-{{ $item->status_konsultasi_badge }}">{{ $item->status_konsultasi->value }}</span></td>
                                <td><span class="badge text-bg-{{ $item->pembayaran?->status_badge ?? 'secondary' }}">{{ $item->pembayaran?->status_label ?? '-' }}</span></td>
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

    <div class="d-flex justify-content-between align-items-center">
        <div class="panel-meta">Menampilkan {{ $reservasi->firstItem() ?? 0 }}–{{ $reservasi->lastItem() ?? 0 }} dari {{ $reservasi->total() }} reservasi</div>
        {{ $reservasi->links() }}
    </div>
@endsection
