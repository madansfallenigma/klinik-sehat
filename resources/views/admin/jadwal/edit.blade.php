@extends('layouts.panel')

@section('title', 'Edit Jadwal')

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb"><a href="{{ route('admin.jadwal.index') }}">Jadwal Praktik</a> / Edit</div>
            <h1>Edit Jadwal</h1>
            <p>Perbarui waktu, kuota, atau status jadwal praktik.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('admin.jadwal.index') }}" class="panel-btn panel-btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="panel-card">
        @include('admin.jadwal._form', ['jadwal' => $jadwal])
    </div>
@endsection
