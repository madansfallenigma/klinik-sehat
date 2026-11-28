@extends('layouts.panel')

@section('title', 'Edit Dokter')

@section('content')
    <div class="panel-page-header">
        <div>
            <div class="panel-breadcrumb"><a href="{{ route('admin.dokter.index') }}">Data Dokter</a> / Edit</div>
            <h1>Edit Dokter</h1>
            <p>Perbarui profil dokter dan akun login terkait.</p>
        </div>
        <div class="panel-page-actions">
            <a href="{{ route('dokter.show', $dokter) }}" class="panel-btn panel-btn-outline" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> Lihat Profil</a>
            <a href="{{ route('admin.dokter.index') }}" class="panel-btn panel-btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="panel-card">
        @include('admin.dokter._form', ['dokter' => $dokter])
    </div>
@endsection
