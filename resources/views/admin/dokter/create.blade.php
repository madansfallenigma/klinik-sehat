@extends('layouts.panel')

@section('title', 'Tambah Dokter')

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb"><a href="{{ route('admin.dokter.index') }}">Data Dokter</a> / Tambah</div>
            <h1>Tambah Dokter</h1>
            <p>Data ini akan membuat profil dokter sekaligus akun login dokter.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('admin.dokter.index') }}" class="panel-btn panel-btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="panel-card">
        @include('admin.dokter._form')
    </div>
@endsection
