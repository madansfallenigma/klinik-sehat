@php($isEdit = isset($jadwal))
@php($current = $jadwal ?? null)
@php($minTanggal = $isEdit && $current?->tanggal_praktik?->isPast() ? $current->tanggal_praktik->toDateString() : today()->toDateString())

@if ($isEdit && $current->reservasi()->exists())
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-1"></i>
        Jadwal ini sudah memiliki reservasi. Dokter, tanggal, dan jam tidak dapat diubah. Anda hanya dapat memperbarui kuota atau status.
    </div>
@endif

<form method="POST" action="{{ $isEdit ? route('admin.jadwal.update', $current) : route('admin.jadwal.store') }}" novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="id_dokter" class="form-label">Dokter</label>
            <select class="form-select @error('id_dokter') is-invalid @enderror" id="id_dokter" name="id_dokter" required>
                <option value="" disabled @selected(! old('id_dokter', $current?->id_dokter))>Pilih dokter</option>
                @foreach ($daftarDokter as $item)
                    <option value="{{ $item->id_dokter }}" @selected((string) old('id_dokter', $current?->id_dokter) === (string) $item->id_dokter)>{{ $item->nama_dokter }} — {{ $item->spesialisasi }}</option>
                @endforeach
            </select>
            @error('id_dokter')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="tanggal_praktik" class="form-label">Tanggal praktik</label>
            <input type="date" class="form-control @error('tanggal_praktik') is-invalid @enderror" id="tanggal_praktik" name="tanggal_praktik" value="{{ old('tanggal_praktik', $current?->tanggal_praktik?->toDateString()) }}" min="{{ $minTanggal }}" required>
            @error('tanggal_praktik')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="jam_mulai" class="form-label">Jam mulai</label>
            <input type="time" class="form-control @error('jam_mulai') is-invalid @enderror" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', $current ? substr((string) $current->jam_mulai, 0, 5) : '') }}" required>
            @error('jam_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="jam_selesai" class="form-label">Jam selesai</label>
            <input type="time" class="form-control @error('jam_selesai') is-invalid @enderror" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', $current ? substr((string) $current->jam_selesai, 0, 5) : '') }}" required>
            @error('jam_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="kuota_antrean" class="form-label">Kuota antrean</label>
            <input type="number" min="1" max="500" class="form-control @error('kuota_antrean') is-invalid @enderror" id="kuota_antrean" name="kuota_antrean" value="{{ old('kuota_antrean', $current?->kuota_antrean ?? 10) }}" required>
            @error('kuota_antrean')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Jumlah maksimal pasien yang dapat mengambil antrean pada sesi ini.</div>
        </div>

        <div class="col-md-6">
            <label for="status" class="form-label">Status jadwal</label>
            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                <option value="Aktif" @selected(old('status', $current?->status ?? 'Aktif') === 'Aktif')>Aktif</option>
                <option value="Tidak Aktif" @selected(old('status', $current?->status) === 'Tidak Aktif')>Tidak Aktif</option>
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <hr class="my-4">

    <div class="d-flex flex-wrap justify-content-between gap-2">
        <a href="{{ route('admin.jadwal.index') }}" class="panel-btn panel-btn-light"><i class="bi bi-arrow-left"></i> Batal</a>
        <button type="submit" class="panel-btn panel-btn-primary"><i class="bi bi-check2"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Jadwal' }}</button>
    </div>
</form>
