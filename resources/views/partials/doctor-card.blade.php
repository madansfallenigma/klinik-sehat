<article class="doctor-card h-100">
    <div class="doctor-card-top">
        @if ($dokter->foto_url)
            <img src="{{ $dokter->foto_url }}" alt="Foto {{ $dokter->nama_dokter }}" class="doctor-avatar">
        @else
            <span class="doctor-avatar doctor-avatar-initials">{{ $dokter->inisial }}</span>
        @endif
        <span class="badge doctor-specialty-badge">{{ $dokter->spesialisasi }}</span>
    </div>

    <div class="doctor-card-body">
        <h3 class="doctor-name">{{ $dokter->nama_dokter }}</h3>
        <p class="doctor-experience">{{ \Illuminate\Support\Str::limit(strip_tags((string) $dokter->pengalaman), 95) }}</p>

        <div class="doctor-meta">
            <span><i class="bi bi-star-fill"></i> {{ $dokter->rating ? number_format((float) $dokter->rating, 1, ',', '.') : 'Baru' }}</span>
            @isset($dokter->jadwal_tersedia_count)
                <span><i class="bi bi-calendar2-check"></i> {{ $dokter->jadwal_tersedia_count }} jadwal</span>
            @endisset
        </div>

        <div class="doctor-card-footer">
            <div class="doctor-fee">
                <small>Biaya konsultasi</small>
                <strong>Rp {{ number_format((float) $dokter->biaya_konsultasi, 0, ',', '.') }}</strong>
            </div>
            <a href="{{ route('dokter.show', $dokter) }}" class="btn btn-sm btn-outline-clinic">
                Lihat Profil <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</article>
