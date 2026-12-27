{{-- Header halaman dalam: @include('guest.partials.page-hero', ['judul' => ..., 'deskripsi' => ..., 'crumb' => ...]) --}}
<header class="page-hero">
    <div class="container page-hero-inner">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-guest mb-0">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $crumb ?? $judul }}</li>
            </ol>
        </nav>
        <h1>{{ $judul }}</h1>
        @if (!empty($deskripsi))
            <p>{{ $deskripsi }}</p>
        @endif
    </div>
</header>
