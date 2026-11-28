@extends('layouts.front')

@section('title', 'Ubah Jadwal '.$reservasi->no_reservasi.' — Klinik Sehat')

@section('content')
    @include('partials.page-hero', [
        'title' => 'Ubah Jadwal Konsultasi',
        'subtitle' => 'Pilih jadwal baru untuk dokter yang sama.',
        'eyebrow' => $reservasi->no_reservasi,
        'breadcrumbs' => [
            'Riwayat Reservasi' => route('pasien.reservasi.index'),
            $reservasi->no_reservasi => route('pasien.reservasi.show', $reservasi),
            'Ubah Jadwal' => null,
        ],
    ])

    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="content-card">
                        <h2>Jadwal Saat Ini</h2>
                        <ul class="summary-list">
                            <li><span>Dokter</span><strong>{{ $reservasi->dokter?->nama_dokter ?? '-' }}</strong></li>
                            <li><span>Tanggal</span><strong>{{ $reservasi->tanggal_konsultasi_format }}</strong></li>
                            <li><span>Jam</span><strong>{{ $reservasi->jam_konsultasi }}</strong></li>
                            <li><span>Antrean</span><strong>{{ $reservasi->no_antrean_format }}</strong></li>
                        </ul>
                    </div>

                    <div class="content-card">
                        <h2>Pilih Jadwal Baru</h2>

                        @if ($jadwal->isEmpty())
                            <div class="empty-state">
                                <span class="empty-state-icon"><i class="bi bi-calendar-x"></i></span>
                                <h3>Belum ada jadwal lain</h3>
                                <p>Dokter ini belum memiliki jadwal lain yang tersedia. Silakan hubungi admin klinik.</p>
                                <a href="{{ route('pasien.reservasi.show', $reservasi) }}" class="btn btn-light border">Kembali ke Detail</a>
                            </div>
                        @else
                            <form method="POST" action="{{ route('pasien.reservasi.reschedule.update', $reservasi) }}">
                                @csrf
                                @method('PATCH')

                                <div class="d-grid gap-2">
                                    @foreach ($jadwal as $item)
                                        <label class="border rounded-3 p-3 d-flex gap-3 align-items-start">
                                            <input type="radio" name="id_jadwal" value="{{ $item->id_jadwal }}" class="form-check-input mt-1" @checked((string) old('id_jadwal') === (string) $item->id_jadwal) required>
                                            <span>
                                                <strong class="d-block">{{ $item->tanggal_format }}</strong>
                                                <span class="text-muted small">{{ $item->jam_format }} · sisa {{ $item->sisa_kuota }} antrean</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>

                                @error('id_jadwal')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror

                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <button type="submit" class="btn btn-clinic"><i class="bi bi-check2-circle me-1"></i> Simpan Jadwal Baru</button>
                                    <a href="{{ route('pasien.reservasi.show', $reservasi) }}" class="btn btn-light border">Batal</a>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
