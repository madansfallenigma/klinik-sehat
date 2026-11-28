@extends('layouts.panel')

@section('title', 'Jadwal Praktik')

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb">Dashboard / Jadwal Praktik</div>
            <h1>Jadwal Praktik</h1>
            <p>Atur sesi jadwal dan kuota antrean dokter.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('admin.jadwal.create') }}" class="panel-btn panel-btn-primary"><i class="bi bi-calendar-plus"></i> Tambah Jadwal</a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.jadwal.index') }}" class="panel-filter">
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
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $tanggal }}">
        </div>
        <div>
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="">Semua status</option>
                <option value="Aktif" @selected($status === 'Aktif')>Aktif</option>
                <option value="Tidak Aktif" @selected($status === 'Tidak Aktif')>Tidak Aktif</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="panel-btn panel-btn-outline"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('admin.jadwal.index') }}" class="panel-btn panel-btn-light">Reset</a>
        </div>
    </form>

    <div class="panel-card">
        @if ($jadwal->isEmpty())
            <div class="panel-empty">Belum ada jadwal praktik yang cocok.</div>
        @else
            <div class="table-responsive">
                <table class="panel-table">
                    <thead>
                        <tr>
                            <th>Dokter</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Kuota</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwal as $item)
                            <tr>
                                <td>
                                    <div class="panel-doctor-cell">
                                        <span class="doctor-avatar doctor-avatar-initials">{{ $item->dokter?->inisial }}</span>
                                        <span>
                                            <strong>{{ $item->dokter?->nama_dokter }}</strong>
                                            <small>{{ $item->dokter?->spesialisasi }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td>{{ $item->tanggal_format }}</td>
                                <td>{{ $item->jam_format }}</td>
                                <td>
                                    <strong>{{ $item->jumlah_terisi }}</strong> / {{ $item->kuota_antrean }}
                                    <div class="text-muted small">Sisa {{ $item->sisa_kuota }}</div>
                                </td>
                                <td>
                                    <span class="badge text-bg-{{ $item->status_badge }}">{{ $item->status->value }}</span>
                                    @if ($item->is_penuh)
                                        <span class="badge text-bg-danger">Penuh</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="table-actions justify-content-end">
                                        <a href="{{ route('admin.jadwal.edit', $item) }}" class="panel-btn panel-btn-outline panel-btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('admin.jadwal.destroy', $item) }}" onsubmit="return confirm('Hapus jadwal praktik ini?')">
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
        <div class="panel-meta">Menampilkan {{ $jadwal->firstItem() ?? 0 }}–{{ $jadwal->lastItem() ?? 0 }} dari {{ $jadwal->total() }} jadwal</div>
        {{ $jadwal->links() }}
    </div>
@endsection
