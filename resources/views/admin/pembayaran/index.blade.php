@extends('layouts.panel')

@section('title', 'Data Pembayaran')

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb">Dashboard / Data Pembayaran</div>
            <h1>Data Pembayaran</h1>
            <p>Periksa bukti pembayaran pasien, lalu verifikasi atau tolak pembayaran.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('admin.pembayaran.index', ['status' => 'waiting_verification']) }}" class="panel-btn panel-btn-outline"><i class="bi bi-hourglass-split"></i> Menunggu Verifikasi</a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.pembayaran.index') }}" class="panel-filter">
        <div>
            <label for="q" class="form-label">Pencarian</label>
            <input type="search" class="form-control" id="q" name="q" value="{{ $pencarian }}" placeholder="No. reservasi atau nama pasien">
        </div>
        <div>
            <label for="status" class="form-label">Status pembayaran</label>
            <select class="form-select" id="status" name="status">
                <option value="">Semua status</option>
                <option value="pending" @selected($status === 'pending')>Menunggu Pembayaran</option>
                <option value="waiting_verification" @selected($status === 'waiting_verification')>Menunggu Verifikasi</option>
                <option value="verified" @selected($status === 'verified')>Terverifikasi</option>
                <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
            </select>
        </div>
        <div>
            <label for="metode" class="form-label">Metode pembayaran</label>
            <select class="form-select" id="metode" name="metode">
                <option value="">Semua metode</option>
                <option value="{{ \App\Models\Pembayaran::METODE_QRIS }}" @selected($metode === \App\Models\Pembayaran::METODE_QRIS)>QRIS</option>
                <option value="{{ \App\Models\Pembayaran::METODE_TRANSFER }}" @selected($metode === \App\Models\Pembayaran::METODE_TRANSFER)>Transfer Bank</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="panel-btn panel-btn-outline"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('admin.pembayaran.index') }}" class="panel-btn panel-btn-light">Reset</a>
        </div>
    </form>

    <div class="panel-card">
        @if ($pembayaran->isEmpty())
            <div class="panel-empty">Belum ada pembayaran yang cocok dengan filter.</div>
        @else
            <div class="table-responsive">
                <table class="panel-table">
                    <thead>
                        <tr>
                            <th>No. Reservasi</th>
                            <th>Pasien</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Waktu Pembayaran</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pembayaran as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->reservasi?->no_reservasi ?? '-' }}</strong>
                                    <div class="text-muted small">{{ $item->reservasi?->dokter?->nama_dokter ?? '-' }}</div>
                                </td>
                                <td>
                                    {{ $item->reservasi?->pasien?->nama ?? '-' }}
                                    <div class="text-muted small">{{ $item->reservasi?->pasien?->nik ?? '-' }}</div>
                                </td>
                                <td>{{ $item->metode_pembayaran->value }}</td>
                                <td><strong>{{ $item->nominal_format }}</strong></td>
                                <td>{{ $item->waktu_pembayaran_format }}</td>
                                <td><span class="badge text-bg-{{ $item->status_badge }}">{{ $item->status_label }}</span></td>
                                <td class="text-end">
                                    <div class="d-flex flex-wrap gap-1 justify-content-end">
                                        <a href="{{ route('admin.pembayaran.show', $item) }}" class="panel-btn panel-btn-outline panel-btn-sm">Detail</a>
                                        @if ($item->bukti_pembayaran)
                                            <a href="{{ route('admin.pembayaran.bukti', $item) }}" target="_blank" rel="noopener" class="panel-btn panel-btn-light panel-btn-sm"><i class="bi bi-image"></i> Bukti</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="d-flex justify-content-between align-items-center">
        <div class="panel-meta">Menampilkan {{ $pembayaran->firstItem() ?? 0 }}–{{ $pembayaran->lastItem() ?? 0 }} dari {{ $pembayaran->total() }} pembayaran</div>
        {{ $pembayaran->links() }}
    </div>
@endsection
