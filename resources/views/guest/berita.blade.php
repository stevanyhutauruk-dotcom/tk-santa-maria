@extends('layouts.guest')
@section('title', 'Berita')

@section('content')
@include('guest.partials.page-hero', [
    'judul' => 'Berita & Kegiatan',
    'deskripsi' => 'Kabar terbaru kegiatan belajar, keagamaan, prestasi, dan kesehatan anak-anak TK Santa Maria Tarutung.',
    'crumb' => 'Berita',
])

<section class="section">
    <div class="container">
        <form class="row g-3 align-items-center mb-4 reveal" method="get" action="{{ route('berita') }}" role="search">
            <div class="col-md-8 col-lg-9">
                <div class="search-box">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                    <input type="search" name="q" value="{{ $q ?? '' }}" placeholder="Cari berita, misalnya: mewarnai, Natal, kesehatan..." aria-label="Cari berita">
                </div>
            </div>
            <div class="col-md-4 col-lg-3 d-flex gap-2">
                <button class="btn btn-navy flex-grow-1" type="submit">Cari</button>
                @if (!empty($q))
                    <a class="btn btn-outline-navy" href="{{ route('berita') }}">Reset</a>
                @endif
            </div>
        </form>

        @if (!empty($q))
            <p class="text-muted reveal">
                Menampilkan <strong>{{ $berita->total() }}</strong> hasil untuk
                &ldquo;<strong>{{ $q }}</strong>&rdquo;.
            </p>
        @endif

        @include('guest.kartu-berita')

        <div class="d-flex justify-content-center mt-5">
            {{ $berita->links() }}
        </div>
    </div>
</section>
@endsection
