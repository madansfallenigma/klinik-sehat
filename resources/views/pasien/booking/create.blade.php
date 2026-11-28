@extends('layouts.front')

@section('title', 'Buat Reservasi — '.$dokter->nama_dokter)

@section('content')
    @include('partials.page-hero', [
        'title' => 'Buat Reservasi',
        'subtitle' => 'Pilih jadwal konsultasi dan tuliskan keluhan yang ingin dikonsultasikan.',
        'eyebrow' => 'Reservasi Pasien',
        'breadcrumbs' => ['Dokter' => route('dokter.index'), $dokter->nama_dokter => route('dokter.show', $dokter), 'Reservasi' => null],
    ])

    <section class="section">
        <div class="container">
            <div class="step-row mb-4">
                <div class="step-item active"><span>1</span> Pilih jadwal</div>
                <div class="step-item"><span>2</span> Ringkasan</div>
                <div class="step-item"><span>3</span> Selesai</div>
            </div>

            <div class="booking-layout">
                <div>
                    <form method="POST" action="{{ route('pasien.reservasi.preview') }}" novalidate>
                        @csrf

                        <div class="content-card">
                            <h2>Pilih Jadwal Praktik</h2>
                            <p class="text-muted small mb-3">Jadwal ditampilkan berdasarkan ketersediaan kuota saat ini.</p>

                            @if ($jadwal->isEmpty())
                                <div class="empty-state">
                                    <span class="empty-state-icon"><i class="bi bi-calendar-x"></i></span>
                                    <h3>Belum ada jadwal tersedia</h3>
                                    <p>Dokter ini belum memiliki jadwal praktik yang dapat dipesan.</p>
                                    <a href="{{ route('dokter.show', $dokter) }}" class="btn btn-outline-clinic">Kembali ke Profil Dokter</a>
                                </div>
                            @else
                                @if ($jadwal->every(fn ($item) => $item->is_penuh))
                                    <div class="alert alert-warning small">
                                        <i class="bi bi-exclamation-triangle me-1"></i> Semua jadwal yang tampil sudah penuh. Silakan pilih dokter atau tanggal lain.
                                    </div>
                                @endif

                                @error('id_jadwal')
                                    <div class="alert alert-danger small">{{ $message }}</div>
                                @enderror

                                <div class="mt-2">
                                    @foreach ($jadwalPerTanggal as $tanggal => $sesi)
                                        <div class="schedule-date-group">
                                            <div class="schedule-date-heading">
                                                <i class="bi bi-calendar3"></i>
                                                {{ $sesi->first()->tanggal_format }}
                                            </div>
                                            <div class="d-grid gap-2">
                                                @foreach ($sesi as $item)
                                                    <label class="schedule-option {{ $item->is_penuh ? 'is-disabled' : '' }}">
                                                        <span class="schedule-option-left">
                                                            <input type="radio" name="id_jadwal" value="{{ $item->id_jadwal }}" @checked((string) old('id_jadwal', request('jadwal')) === (string) $item->id_jadwal) @disabled($item->is_penuh)>
                                                            <span>
                                                                <span class="schedule-option-time"><i class="bi bi-clock me-1"></i>{{ $item->jam_format }}</span>
                                                                <span class="schedule-option-meta">
                                                                    @if ($item->is_penuh)
                                                                        Kuota penuh
                                                                    @else
                                                                        Sisa {{ $item->sisa_kuota }} dari {{ $item->kuota_antrean }} kuota
                                                                    @endif
                                                                </span>
                                                            </span>
                                                        </span>
                                                        <span class="badge text-bg-{{ $item->is_penuh ? 'secondary' : 'success' }}">
                                                            {{ $item->is_penuh ? 'Penuh' : 'Tersedia' }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="content-card">
                            <h2>Keluhan</h2>
                            <p class="text-muted small mb-3">Tuliskan keluhan utama atau alasan konsultasi agar dokter dapat mempersiapkan pemeriksaan.</p>
                            <label for="keluhan" class="form-label">Keluhan pasien</label>
                            <textarea class="form-control @error('keluhan') is-invalid @enderror" id="keluhan" name="keluhan" rows="5" maxlength="1000" placeholder="Contoh: demam dan batuk sejak tiga hari terakhir" required>{{ old('keluhan') }}</textarea>
                            @error('keluhan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="d-flex justify-content-between mt-1">
                                <div class="form-text">Minimal 5 karakter, maksimal 1000 karakter.</div>
                                <div class="form-text"><span id="keluhan-count">0</span>/1000</div>
                            </div>
                        </div>

                        <div class="content-card">
                            <h2>Data Pasien</h2>
                            <div class="patient-summary">
                                <div class="patient-summary-item">
                                    <small>Nama</small>
                                    <strong>{{ $pasien->nama }}</strong>
                                </div>
                                <div class="patient-summary-item">
                                    <small>NIK</small>
                                    <strong>{{ $pasien->nik }}</strong>
                                </div>
                                <div class="patient-summary-item">
                                    <small>Telepon</small>
                                    <strong>{{ $pasien->no_telepon }}</strong>
                                </div>
                                <div class="patient-summary-item">
                                    <small>Jenis kelamin</small>
                                    <strong>{{ $pasien->jenis_kelamin }}</strong>
                                </div>
                            </div>
                            <p class="text-muted small mt-3 mb-0">{{ $pasien->alamat }}</p>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
                            <a href="{{ route('dokter.show', $dokter) }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                            <button type="submit" class="btn btn-clinic" @disabled($jadwal->isEmpty())>
                                Lanjut ke Ringkasan <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <aside>
                    <div class="booking-summary">
                        <h3>Dokter Dipilih</h3>
                        <div class="booking-doctor">
                            @if ($dokter->foto_url)
                                <img src="{{ $dokter->foto_url }}" alt="Foto {{ $dokter->nama_dokter }}" class="doctor-avatar">
                            @else
                                <span class="doctor-avatar doctor-avatar-initials">{{ $dokter->inisial }}</span>
                            @endif
                            <div>
                                <h4>{{ $dokter->nama_dokter }}</h4>
                                <p>{{ $dokter->spesialisasi }}</p>
                            </div>
                        </div>
                        <ul class="summary-list">
                            <li><span>Biaya konsultasi</span><strong>Rp {{ number_format((float) $dokter->biaya_konsultasi, 0, ',', '.') }}</strong></li>
                            <li><span>Rating</span><strong>{{ $dokter->rating ? number_format((float) $dokter->rating, 1, ',', '.') : 'Baru' }}</strong></li>
                            <li><span>Jadwal tersedia</span><strong>{{ $jadwal->where('is_penuh', false)->count() }} sesi</strong></li>
                        </ul>
                        <hr>
                        <ul class="booking-notes">
                            <li><i class="bi bi-check2-circle"></i><span>Nomor reservasi dan nomor antrean terbit setelah reservasi dikonfirmasi.</span></li>
                            <li><i class="bi bi-check2-circle"></i><span>Datang 15 menit sebelum jam konsultasi dan tunjukkan bukti reservasi.</span></li>
                            <li><i class="bi bi-check2-circle"></i><span>Pembatalan reservasi hanya dapat dilakukan melalui admin klinik.</span></li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const keluhan = document.getElementById('keluhan');
        const counter = document.getElementById('keluhan-count');
        if (keluhan && counter) {
            const update = () => { counter.textContent = keluhan.value.length; };
            keluhan.addEventListener('input', update);
            update();
        }
    </script>
@endpush
