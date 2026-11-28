@extends('layouts.front')

@section('title', 'Selamat Datang — Klinik Sehat')

@section('content')
    @include('partials.page-hero', [
        'title' => 'Selamat Datang di Klinik Sehat',
        'subtitle' => 'Sistem reservasi konsultasi dokter berbasis web.',
        'eyebrow' => 'Reservasi Klinik',
    ])

    <section class="section">
        <div class="container">
            <div class="content-card">
                <h2>Mulai dari sini</h2>
                <p class="text-muted">Pilih dokter dan jadwal praktik untuk membuat reservasi konsultasi.</p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="{{ route('dokter.index') }}" class="btn btn-clinic"><i class="bi bi-people me-1"></i> Daftar Dokter</a>
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-outline-clinic"><i class="bi bi-grid-1x2 me-1"></i> Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-clinic"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection
