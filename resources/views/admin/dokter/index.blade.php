@extends('layouts.panel')

@section('title', 'Data Dokter')

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb">Dashboard / Data Dokter</div>
            <h1>Data Dokter</h1>
            <p>Kelola profil dokter dan akun login dokter.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('admin.dokter.create') }}" class="panel-btn panel-btn-primary"><i class="bi bi-person-plus"></i> Tambah Dokter</a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.dokter.index') }}" class="panel-filter">
        <div>
            <label for="q" class="form-label">Pencarian</label>
            <input type="search" class="form-control" id="q" name="q" value="{{ $pencarian }}" placeholder="Nama, email, atau spesialisasi">
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="panel-btn panel-btn-outline"><i class="bi bi-search"></i> Cari</button>
            <a href="{{ route('admin.dokter.index') }}" class="panel-btn panel-btn-light">Reset</a>
        </div>
    </form>

    <div class="panel-card">
        @if ($dokter->isEmpty())
            <div class="panel-empty">Belum ada data dokter yang cocok.</div>
        @else
            <div class="table-responsive">
                <table class="panel-table">
                    <thead>
                        <tr>
                            <th>Dokter</th>
                            <th>Kontak</th>
                            <th>Spesialisasi</th>
                            <th>Jadwal</th>
                            <th>Reservasi</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dokter as $item)
                            <tr>
                                <td>
                                    <div class="panel-doctor-cell">
                                        @if ($item->foto_url)
                                            <img src="{{ $item->foto_url }}" alt="Foto {{ $item->nama_dokter }}" class="doctor-avatar">
                                        @else
                                            <span class="doctor-avatar doctor-avatar-initials">{{ $item->inisial }}</span>
                                        @endif
                                        <span>
                                            <strong>{{ $item->nama_dokter }}</strong>
                                            <small>{{ $item->jenis_kelamin }} &middot; Rp {{ number_format((float) $item->biaya_konsultasi, 0, ',', '.') }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div>{{ $item->email }}</div>
                                    <div class="text-muted small">{{ $item->no_telepon }}</div>
                                </td>
                                <td>{{ $item->spesialisasi }}</td>
                                <td>{{ $item->jadwal_praktik_count }}</td>
                                <td>{{ $item->reservasi_count }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $item->status_dokter === \App\Models\Dokter::STATUS_AKTIF ? 'success' : 'secondary' }}">{{ $item->status_dokter->value }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="table-actions justify-content-end">
                                        <a href="{{ route('admin.dokter.edit', $item) }}" class="panel-btn panel-btn-outline panel-btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('admin.dokter.destroy', $item) }}" onsubmit="return confirm('Hapus data dokter ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="panel-btn panel-btn-danger panel-btn-sm">Hapus</button>
                                        </form>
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
        <div class="panel-meta">Menampilkan {{ $dokter->firstItem() ?? 0 }}–{{ $dokter->lastItem() ?? 0 }} dari {{ $dokter->total() }} dokter</div>
        {{ $dokter->links() }}
    </div>
@endsection
