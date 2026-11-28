@extends('layouts.front')

@section('title', 'Profil Pasien — Klinik Sehat')

@section('content')
    @include('partials.page-hero', [
        'title' => 'Profil Saya',
        'subtitle' => 'Perbarui data kontak dan keamanan akun Anda.',
        'eyebrow' => 'Akun Pasien',
        'breadcrumbs' => ['Dashboard' => route('pasien.dashboard'), 'Profil' => null],
    ])

    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="content-card">
                        <h2>Data Akun</h2>
                        <p class="text-muted small mb-4">Perubahan data akan digunakan pada reservasi berikutnya.</p>

                        <form method="POST" action="{{ route('pasien.profil.update') }}" novalidate>
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama" class="form-label">Nama lengkap</label>
                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required>
                                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="no_telepon" class="form-label">Nomor telepon</label>
                                    <input type="text" class="form-control @error('no_telepon') is-invalid @enderror" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}" required>
                                    @error('no_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">NIK</label>
                                    <input type="text" class="form-control" value="{{ $user->pasien?->nik }}" readonly>
                                    <div class="form-text">NIK tidak dapat diubah sendiri. Hubungi admin jika perlu diperbaiki.</div>
                                </div>
                                <div class="col-12">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $user->pasien?->alamat) }}</textarea>
                                    @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <hr class="my-4">

                            <h3 class="h5 mb-1">Ubah Password</h3>
                            <p class="text-muted small mb-3">Kosongkan bagian ini jika tidak ingin mengganti password.</p>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="current_password" class="form-label">Password saat ini</label>
                                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" autocomplete="current-password">
                                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="password" class="form-label">Password baru</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" minlength="8" autocomplete="new-password">
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="password_confirmation" class="form-label">Konfirmasi password baru</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password">
                                </div>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
                                <a href="{{ route('pasien.dashboard') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                                <button type="submit" class="btn btn-clinic"><i class="bi bi-check2 me-1"></i> Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="profile-panel">
                        <div class="text-center">
                            <span class="doctor-avatar doctor-avatar-initials mx-auto">{{ mb_strtoupper(mb_substr((string) $user->nama, 0, 1)) ?: '?' }}</span>
                            <h1>{{ $user->nama }}</h1>
                            <span class="specialty text-capitalize"><i class="bi bi-person-badge"></i> {{ $user->hak_akses }}</span>
                        </div>

                        <div class="profile-contact">
                            <p><i class="bi bi-envelope"></i> {{ $user->email }}</p>
                            <p><i class="bi bi-telephone"></i> {{ $user->no_telepon }}</p>
                            <p><i class="bi bi-geo-alt"></i> {{ $user->pasien?->alamat }}</p>
                        </div>

                        <ul class="summary-list mt-3">
                            <li><span>NIK</span><strong>{{ $user->pasien?->nik }}</strong></li>
                            <li><span>Jenis kelamin</span><strong>{{ $user->pasien?->jenis_kelamin }}</strong></li>
                            <li><span>Tanggal lahir</span><strong>{{ $user->pasien?->tanggal_lahir?->locale('id')->translatedFormat('d M Y') ?? '-' }}</strong></li>
                            <li><span>Terdaftar</span><strong>{{ $user->created_at?->locale('id')->translatedFormat('d M Y') }}</strong></li>
                        </ul>
                    </div>

                    <div class="content-card">
                        <h2>Keamanan Akun</h2>
                        <ul class="booking-notes">
                            <li><i class="bi bi-shield-lock"></i><span>Gunakan password minimal 8 karakter dan tidak dipakai di layanan lain.</span></li>
                            <li><i class="bi bi-envelope-check"></i><span>Pastikan email aktif karena digunakan untuk masuk ke akun.</span></li>
                            <li><i class="bi bi-telephone"></i><span>Perbarui nomor telepon agar petugas klinik mudah menghubungi Anda.</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
