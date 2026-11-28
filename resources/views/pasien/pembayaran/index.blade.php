@extends('layouts.front')

@section('title', 'Riwayat Pembayaran — Klinik Sehat')

@section('content')
    @include('partials.page-hero', [
        'title' => 'Riwayat Pembayaran',
        'subtitle' => 'Pantau status seluruh pembayaran reservasi konsultasi Anda.',
        'eyebrow' => 'Pembayaran Pasien',
        'breadcrumbs' => ['Dashboard' => route('pasien.dashboard'), 'Riwayat Pembayaran' => null],
    ])

    <section class="section">
        <div class="container">
            <div class="btn-group btn-group-sm mb-3" role="group" aria-label="Filter status pembayaran">
                <a href="{{ route('pasien.pembayaran.index') }}" class="btn {{ $status === '' ? 'btn-clinic' : 'btn-light border' }}">Semua</a>
                <a href="{{ route('pasien.pembayaran.index', ['status' => 'pending']) }}" class="btn {{ $status === 'pending' ? 'btn-clinic' : 'btn-light border' }}">Menunggu Pembayaran</a>
                <a href="{{ route('pasien.pembayaran.index', ['status' => 'waiting_verification']) }}" class="btn {{ $status === 'waiting_verification' ? 'btn-clinic' : 'btn-light border' }}">Menunggu Verifikasi</a>
                <a href="{{ route('pasien.pembayaran.index', ['status' => 'verified']) }}" class="btn {{ $status === 'verified' ? 'btn-clinic' : 'btn-light border' }}">Terverifikasi</a>
                <a href="{{ route('pasien.pembayaran.index', ['status' => 'rejected']) }}" class="btn {{ $status === 'rejected' ? 'btn-clinic' : 'btn-light border' }}">Ditolak</a>
            </div>

            <div class="content-card">
                @if ($pembayaran->isEmpty())
                    <div class="empty-state">
                        <span class="empty-state-icon"><i class="bi bi-receipt"></i></span>
                        <h3>Belum ada pembayaran</h3>
                        <p>Buat reservasi konsultasi untuk melanjutkan ke pembayaran.</p>
                        <a href="{{ route('dokter.index') }}" class="btn btn-clinic">Cari Dokter</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table panel-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Nomor Reservasi</th>
                                    <th>Dokter</th>
                                    <th>Metode</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pembayaran as $item)
                                    <tr>
                                        <td>
                                            <strong class="d-block">{{ $item->reservasi?->no_reservasi ?? '-' }}</strong>
                                            <small class="text-muted">Dibuat {{ $item->created_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}</small>
                                        </td>
                                        <td>{{ $item->reservasi?->dokter?->nama_dokter ?? '-' }}</td>
                                        <td>{{ $item->metode_pembayaran->value }}</td>
                                        <td>{{ $item->nominal_format }}</td>
                                        <td><span class="badge text-bg-{{ $item->status_badge }}">{{ $item->status_label }}</span></td>
                                        <td class="text-end">
                                            <a href="{{ route('pasien.pembayaran.show', $item->id_reservasi) }}" class="btn btn-sm btn-outline-clinic">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">{{ $pembayaran->links() }}</div>
                @endif
            </div>
        </div>
    </section>
@endsection
