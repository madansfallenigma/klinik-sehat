@extends('layouts.panel')

@section('title', 'Laporan Reservasi')

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb">Dashboard / Laporan</div>
            <h1>Laporan Reservasi</h1>
            <p>Ringkasan reservasi, konsultasi, dan pendapatan terverifikasi.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('admin.laporan.export', request()->query()) }}" class="panel-btn panel-btn-primary">
                <i class="bi bi-download"></i> Export CSV
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.laporan.index') }}" class="panel-filter">
        <div>
            <label for="dari" class="form-label">Dari tanggal</label>
            <input type="date" class="form-control" id="dari" name="dari" value="{{ $filters['dari'] }}">
        </div>
        <div>
            <label for="sampai" class="form-label">Sampai tanggal</label>
            <input type="date" class="form-control" id="sampai" name="sampai" value="{{ $filters['sampai'] }}">
        </div>
        <div>
            <label for="id_dokter" class="form-label">Dokter</label>
            <select class="form-select" id="id_dokter" name="id_dokter">
                <option value="">Semua dokter</option>
                @foreach ($daftarDokter as $item)
                    <option value="{{ $item->id_dokter }}" @selected((string) $filters['id_dokter'] === (string) $item->id_dokter)>{{ $item->nama_dokter }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="form-label">Status reservasi</label>
            <select class="form-select" id="status" name="status">
                <option value="">Semua</option>
                <option value="Berhasil" @selected($filters['status'] === 'Berhasil')>Berhasil</option>
                <option value="Dibatalkan" @selected($filters['status'] === 'Dibatalkan')>Dibatalkan</option>
            </select>
        </div>
        <div>
            <label for="verifikasi" class="form-label">Verifikasi</label>
            <select class="form-select" id="verifikasi" name="verifikasi">
                <option value="">Semua</option>
                <option value="Belum Diverifikasi" @selected($filters['verifikasi'] === 'Belum Diverifikasi')>Belum Diverifikasi</option>
                <option value="Terverifikasi" @selected($filters['verifikasi'] === 'Terverifikasi')>Terverifikasi</option>
            </select>
        </div>
        <div>
            <label for="konsultasi" class="form-label">Konsultasi</label>
            <select class="form-select" id="konsultasi" name="konsultasi">
                <option value="">Semua</option>
                <option value="Menunggu" @selected($filters['konsultasi'] === 'Menunggu')>Menunggu</option>
                <option value="Selesai" @selected($filters['konsultasi'] === 'Selesai')>Selesai</option>
            </select>
        </div>
        <div>
            <label for="pembayaran" class="form-label">Pembayaran</label>
            <select class="form-select" id="pembayaran" name="pembayaran">
                <option value="">Semua</option>
                <option value="pending" @selected($filters['pembayaran'] === 'pending')>Menunggu Pembayaran</option>
                <option value="waiting_verification" @selected($filters['pembayaran'] === 'waiting_verification')>Menunggu Verifikasi</option>
                <option value="verified" @selected($filters['pembayaran'] === 'verified')>Terverifikasi</option>
                <option value="rejected" @selected($filters['pembayaran'] === 'rejected')>Ditolak</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="panel-btn panel-btn-outline"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('admin.laporan.index') }}" class="panel-btn panel-btn-light">Reset</a>
        </div>
    </form>

    <div class="panel-stat-grid">
        <div class="panel-stat">
            <span class="panel-stat-icon"><i class="bi bi-journal-check"></i></span>
            <small>Total reservasi</small>
            <strong>{{ number_format($ringkasan['total'], 0, ',', '.') }}</strong>
            <div class="panel-meta mt-2">{{ $ringkasan['berhasil'] }} berhasil · {{ $ringkasan['dibatalkan'] }} dibatalkan</div>
        </div>
        <div class="panel-stat is-green">
            <span class="panel-stat-icon"><i class="bi bi-check2-circle"></i></span>
            <small>Reservasi berhasil</small>
            <strong>{{ number_format($ringkasan['berhasil'], 0, ',', '.') }}</strong>
            <div class="panel-meta mt-2">status reservasi aktif</div>
        </div>
        <div class="panel-stat is-amber">
            <span class="panel-stat-icon"><i class="bi bi-clipboard2-check"></i></span>
            <small>Konsultasi selesai</small>
            <strong>{{ number_format($ringkasan['selesai'], 0, ',', '.') }}</strong>
            <div class="panel-meta mt-2">ditandai selesai oleh dokter</div>
        </div>
        <div class="panel-stat is-green">
            <span class="panel-stat-icon"><i class="bi bi-cash-coin"></i></span>
            <small>Pendapatan terverifikasi</small>
            <strong>Rp {{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}</strong>
            <div class="panel-meta mt-2">dari pembayaran berstatus terverifikasi</div>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-card-header">
            <h2>Detail Reservasi</h2>
            <span class="panel-meta">{{ $filters['dari'] }} s.d. {{ $filters['sampai'] }}</span>
        </div>

        @if ($reservasi->isEmpty())
            <div class="panel-empty">Tidak ada reservasi yang cocok dengan filter.</div>
        @else
            <div class="table-responsive">
                <table class="panel-table">
                    <thead>
                        <tr>
                            <th>Nomor Reservasi</th>
                            <th>Jadwal</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Status</th>
                            <th>Verifikasi</th>
                            <th>Konsultasi</th>
                            <th>Pembayaran</th>
                            <th class="text-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reservasi as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->no_reservasi }}</strong>
                                    <div class="text-muted small">{{ $item->tanggal_reservasi?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}</div>
                                </td>
                                <td>
                                    {{ $item->tanggal_konsultasi_singkat }}
                                    <div class="text-muted small">{{ $item->jam_konsultasi }}</div>
                                </td>
                                <td>
                                    {{ $item->pasien?->nama }}
                                    <div class="text-muted small">{{ $item->pasien?->nik }}</div>
                                </td>
                                <td>
                                    {{ $item->dokter?->nama_dokter }}
                                    <div class="text-muted small">{{ $item->dokter?->spesialisasi }}</div>
                                </td>
                                <td><span class="badge text-bg-{{ $item->status_badge }}">{{ $item->status_reservasi->value }}</span></td>
                                <td><span class="badge text-bg-{{ $item->verifikasi_badge }}">{{ $item->status_verifikasi->value }}</span></td>
                                <td><span class="badge text-bg-{{ $item->status_konsultasi_badge }}">{{ $item->status_konsultasi->value }}</span></td>
                                <td>
                                    @if ($item->pembayaran)
                                        <span class="badge text-bg-{{ $item->pembayaran->status_badge }}">{{ $item->pembayaran->status_label }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-end">{{ $item->pembayaran?->nominal_format ?? '-' }}</td>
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
