@php($isEdit = isset($dokter))
@php($current = $dokter ?? null)

<form method="POST" action="{{ $isEdit ? route('admin.dokter.update', $current) : route('admin.dokter.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <h2 class="h6 mb-3">Profil Dokter</h2>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_dokter" class="form-label">Nama lengkap</label>
                    <input type="text" class="form-control @error('nama_dokter') is-invalid @enderror" id="nama_dokter" name="nama_dokter" value="{{ old('nama_dokter', $current?->nama_dokter) }}" placeholder="dr. Nama Dokter" required>
                    @error('nama_dokter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="spesialisasi" class="form-label">Spesialisasi</label>
                    <input type="text" class="form-control @error('spesialisasi') is-invalid @enderror" id="spesialisasi" name="spesialisasi" value="{{ old('spesialisasi', $current?->spesialisasi) }}" placeholder="Dokter Umum" required>
                    @error('spesialisasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="jenis_kelamin" class="form-label">Jenis kelamin</label>
                    <select class="form-select @error('jenis_kelamin') is-invalid @enderror" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="" disabled @selected(! old('jenis_kelamin', $current?->jenis_kelamin))>Pilih jenis kelamin</option>
                        <option value="Laki-laki" @selected(old('jenis_kelamin', $current?->jenis_kelamin) === 'Laki-laki')>Laki-laki</option>
                        <option value="Perempuan" @selected(old('jenis_kelamin', $current?->jenis_kelamin) === 'Perempuan')>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="no_telepon" class="form-label">Nomor telepon</label>
                    <input type="text" class="form-control @error('no_telepon') is-invalid @enderror" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $current?->no_telepon) }}" required>
                    @error('no_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $current?->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="biaya_konsultasi" class="form-label">Biaya konsultasi (Rp)</label>
                    <input type="number" min="0" step="1000" class="form-control @error('biaya_konsultasi') is-invalid @enderror" id="biaya_konsultasi" name="biaya_konsultasi" value="{{ old('biaya_konsultasi', $current?->biaya_konsultasi) }}" required>
                    @error('biaya_konsultasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="rating" class="form-label">Rating</label>
                    <input type="number" min="0" max="5" step="0.1" class="form-control @error('rating') is-invalid @enderror" id="rating" name="rating" value="{{ old('rating', $current?->rating) }}" placeholder="Contoh: 4.8">
                    @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">Opsional, skala 0–5.</div>
                </div>
                <div class="col-md-6">
                    <label for="status_dokter" class="form-label">Status dokter</label>
                    <select class="form-select @error('status_dokter') is-invalid @enderror" id="status_dokter" name="status_dokter" required>
                        <option value="Aktif" @selected(old('status_dokter', $current?->status_dokter ?? 'Aktif') === 'Aktif')>Aktif</option>
                        <option value="Tidak Aktif" @selected(old('status_dokter', $current?->status_dokter) === 'Tidak Aktif')>Tidak Aktif</option>
                    </select>
                    @error('status_dokter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label for="pengalaman" class="form-label">Pengalaman / deskripsi</label>
                    <textarea class="form-control @error('pengalaman') is-invalid @enderror" id="pengalaman" name="pengalaman" rows="4" required>{{ old('pengalaman', $current?->pengalaman) }}</textarea>
                    @error('pengalaman')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <h2 class="h6 mb-3">Akun Login</h2>

            <div class="row g-3">
                <div class="col-12">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" minlength="8" autocomplete="new-password" @required(! $isEdit)>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">{{ $isEdit ? 'Kosongkan jika tidak ingin mengganti password.' : 'Minimal 8 karakter.' }}</div>
                </div>
                <div class="col-12">
                    <label for="password_confirmation" class="form-label">Konfirmasi password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" @required(! $isEdit)>
                </div>
                <div class="col-12">
                    <label for="foto" class="form-label">Foto dokter</label>
                    <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
                    @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">JPG, PNG, atau WebP. Maksimal 2 MB.</div>
                </div>
                @if ($current?->foto_url)
                    <div class="col-12">
                        <img src="{{ $current->foto_url }}" alt="Foto {{ $current->nama_dokter }}" class="img-fluid rounded border">
                        <div class="form-text">Foto saat ini. Unggah file baru untuk menggantinya.</div>
                    </div>
                @endif
            </div>

            <div class="alert alert-info mt-3 small">
                <i class="bi bi-info-circle me-1"></i>
                Dokter dapat masuk menggunakan email dan password yang diisi di sini.
            </div>
        </div>
    </div>

    <hr class="my-4">

    <div class="d-flex flex-wrap justify-content-between gap-2">
        <a href="{{ route('admin.dokter.index') }}" class="panel-btn panel-btn-light"><i class="bi bi-arrow-left"></i> Batal</a>
        <button type="submit" class="panel-btn panel-btn-primary"><i class="bi bi-check2"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Dokter' }}</button>
    </div>
</form>
