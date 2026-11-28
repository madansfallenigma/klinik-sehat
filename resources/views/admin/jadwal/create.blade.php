@extends('layouts.panel')

@section('title', 'Tambah Jadwal')

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb"><a href="{{ route('admin.jadwal.index') }}">Jadwal Praktik</a> / Tambah</div>
            <h1>Tambah Jadwal</h1>
            <p>Buat sesi jadwal praktik dan tentukan kuota antrean.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('admin.jadwal.index') }}" class="panel-btn panel-btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    @if ($daftarDokter->isEmpty())
        <div class="panel-card">
            <div class="panel-empty">
                Belum ada dokter aktif. Tambahkan atau aktifkan dokter terlebih dahulu.
                <div class="mt-3"><a href="{{ route('admin.dokter.index') }}" class="panel-btn panel-btn-primary">Buka Data Dokter</a></div>
            </div>
        </div>
    @else
        <div class="panel-card">
            @include('admin.jadwal._form')
        </div>
    @endif
@endsection
