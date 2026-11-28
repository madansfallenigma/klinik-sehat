@extends('layouts.auth')

@section('title', 'Lupa Password — Klinik Sehat')
@section('auth_eyebrow', 'Pemulihan Akun')
@section('auth_title', 'Lupa password?')
@section('auth_subtitle', 'Masukkan email terdaftar. Kami akan mengirim tautan untuk membuat password baru.')

@section('content')
    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control border-start-0 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus autocomplete="email">
            </div>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-clinic w-100">
            <i class="bi bi-envelope me-1"></i> Kirim Tautan Reset
        </button>
    </form>

    <p class="text-center small text-muted mt-4 mb-0">
        Ingat password Anda?
        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Kembali masuk</a>
    </p>
@endsection
