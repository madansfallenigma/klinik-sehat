@foreach (['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $key => $class)
    @if (session($key))
        <div class="alert alert-{{ $class }} alert-dismissible fade show clinic-alert" role="alert">
            <i class="bi {{ $class === 'success' ? 'bi-check-circle' : ($class === 'danger' ? 'bi-exclamation-octagon' : ($class === 'warning' ? 'bi-exclamation-triangle' : 'bi-info-circle')) }} me-2"></i>
            {{ session($key) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show clinic-alert" role="alert">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-octagon me-2"></i>Periksa kembali data yang Anda masukkan.</div>
        <ul class="mb-0 ps-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
