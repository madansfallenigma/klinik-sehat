<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb clinic-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                @foreach (($breadcrumbs ?? []) as $label => $url)
                    @if ($url)
                        <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
                    @else
                        <li class="breadcrumb-item active" aria-current="page">{{ $label }}</li>
                    @endif
                @endforeach
            </ol>
        </nav>

        <span class="eyebrow">{{ $eyebrow ?? 'Klinik Sehat' }}</span>
        <h1>{{ $title }}</h1>
        @isset($subtitle)
            <p class="page-hero-subtitle">{{ $subtitle }}</p>
        @endisset
        @isset($actions)
            <div class="page-hero-actions">{{ $actions }}</div>
        @endisset
    </div>
</section>
