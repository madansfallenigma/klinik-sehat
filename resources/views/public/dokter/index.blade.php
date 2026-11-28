@extends('layouts.front')

@section('title', 'Daftar Dokter — Klinik Sehat')

@section('content')
    @include('partials.page-hero', [
        'title' => 'Dokter Klinik Sehat',
        'subtitle' => 'Temukan dokter yang sesuai dengan kebutuhan Anda, lalu lihat jadwal praktik yang tersedia.',
        'eyebrow' => 'Tim Medis',
        'breadcrumbs' => ['Dokter' => null],
    ])

    <section class="section">
        <div class="container">
            <div class="filter-bar">
                <form method="GET" action="{{ route('dokter.index') }}" class="row g-2 align-items-end">
                    <div class="col-lg-5">
                        <label for="q" class="form-label">Cari dokter</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                            <input type="search" class="form-control border-start-0" id="q" name="q" value="{{ $pencarian }}" placeholder="Nama dokter atau spesialisasi">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <label for="spesialisasi" class="form-label">Spesialisasi</label>
                        <select class="form-select" id="spesialisasi" name="spesialisasi">
                            <option value="">Semua spesialisasi</option>
                            @foreach ($daftarSpesialisasi as $item)
                                <option value="{{ $item }}" @selected($filterSpesialisasi === $item)>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn btn-clinic flex-fill"><i class="bi bi-funnel me-1"></i>Terapkan</button>
                        <a href="{{ route('dokter.index') }}" class="btn btn-light border">Reset</a>
                    </div>
                </form>
            </div>

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <p class="mb-0 text-muted small">
                    Menampilkan {{ $dokter->firstItem() ?? 0 }}–{{ $dokter->lastItem() ?? 0 }} dari {{ $dokter->total() }} dokter
                </p>
            </div>

            @if ($dokter->isEmpty())
                <div class="empty-state">
                    <span class="empty-state-icon"><i class="bi bi-search"></i></span>
                    <h3>Dokter tidak ditemukan</h3>
                    <p>Coba gunakan kata kunci atau spesialisasi lain.</p>
                    <a href="{{ route('dokter.index') }}" class="btn btn-outline-clinic">Tampilkan semua dokter</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($dokter as $item)
                        <div class="col-md-6 col-xl-4">
                            @include('partials.doctor-card', ['dokter' => $item])
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $dokter->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
