@extends('layouts.panel')

@section('title', 'Data Reservasi')

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb">Dashboard / Data Reservasi</div>
            <h1>Data Reservasi</h1>
            <p>Pantau, verifikasi, dan batalkan reservasi pasien.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('admin.reservasi.index', ['verifikasi' => 'Belum Diverifikasi']) }}" class="panel-btn panel-btn-outline"><i class="bi bi-patch-question"></i> Belum Diverifikasi</a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.reservasi.index') }}" class="panel-filter">
        <div>
            <label for="q" class="form-label">Pencarian</label>
            <input type="search" class="form-control" id="q" name="q" value="{{ $pencarian }}" placeholder="No. reservasi atau nama pasien">
        </div>
        <div>
            <label for="tanggal" class="form-label">Tanggal konsultasi</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $tanggal }}">
        </div>
        <div>
            <label for="id_dokter" class="form-label">Dokter</label>
            <select class="form-select" id="id_dokter" name="id_dokter">
                <option value="">Semua dokter</option>
                @foreach ($daftarDokter as $item)
                    <option value="{{ $item->id_dokter }}" @selected((string) $idDokter === (string) $item->id_dokter)>{{ $item->nama_dokter }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="">Semua status</option>
                <option value="Berhasil" @selected($status === 'Berhasil')>Berhasil</option>
                <option value="Dibatalkan" @selected($status === 'Dibatalkan')>Dibatalkan</option>
            </select>
        </div>
        <div>
            <label for="verifikasi" class="form-label">Verifikasi</label>
            <select class="form-select" id="verifikasi" name="verifikasi">
                <option value="">Semua verifikasi</option>
                <option value="Belum Diverifikasi" @selected($verifikasi === 'Belum Diverifikasi')>Belum Diverifikasi</option>
                <option value="Terverifikasi" @selected($verifikasi === 'Terverifikasi')>Terverifikasi</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="panel-btn panel-btn-outline"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('admin.reservasi.index') }}" class="panel-btn panel-btn-light">Reset</a>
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
                            <th>Nomor Reservasi</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Konsultasi</th>
                            <th>Antrean</th>
                            <th>Status</th>
                            <th>Verifikasi</th>
                            <th class="text-end">Aksi</th>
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
                                    {{ $item->pasien?->nama }}
                                    <div class="text-muted small">{{ $item->pasien?->nik }}</div>
                                </td>
                                <td>
                                    {{ $item->dokter?->nama_dokter }}
                                    <div class="text-muted small">{{ $item->dokter?->spesialisasi }}</div>
                                </td>
                                <td>
                                    {{ $item->tanggal_konsultasi_singkat }}
                                    <div class="text-muted small">{{ $item->jam_konsultasi }}</div>
                                    <span class="badge text-bg-{{ $item->status_konsultasi_badge }}">{{ $item->status_konsultasi->value }}</span>
                                </td>
                                <td><strong>{{ $item->no_antrean_format }}</strong></td>
                                <td><span class="badge text-bg-{{ $item->status_badge }}">{{ $item->status_reservasi->value }}</span></td>
                                <td><span class="badge text-bg-{{ $item->verifikasi_badge }}">{{ $item->status_verifikasi->value }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('admin.reservasi.show', $item) }}" class="panel-btn panel-btn-outline panel-btn-sm">Detail</a>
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
