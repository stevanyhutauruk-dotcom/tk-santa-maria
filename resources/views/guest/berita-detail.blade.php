@extends('layouts.guest')
@section('title', $berita->judul)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($berita->isi), 150))

@section('content')
@include('guest.partials.page-hero', [
    'judul' => 'Berita Sekolah',
    'deskripsi' => 'Dokumentasi kegiatan anak-anak TK Santa Maria Tarutung.',
    'crumb' => 'Berita',
])

<section class="section">
    <div class="container">
        <div class="row g-5">
            <article class="col-lg-8">
                @if ($berita->kategori)
                    <span class="badge-amber">{{ $berita->kategori->nama_kategori }}</span>
                @endif
                <h1 class="fw-bold mt-3 mb-3" style="font-size:clamp(1.7rem,3.4vw,2.4rem);line-height:1.25">{{ $berita->judul }}</h1>
                <div class="meta-line mb-4">
                    <span>
                        <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/></svg>
                        {{ $berita->tanggal_terbit->locale('id')->translatedFormat('l, d F Y') }}
                    </span>
                    <span>
                        <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                        {{ number_format($berita->jumlah_dibaca, 0, ',', '.') }} kali dibaca
                    </span>
                    <span>
                        <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/></svg>
                        Admin TK Santa Maria
                    </span>
                </div>

                <img class="article-hero-img mb-4" src="{{ asset($berita->gambar) }}" alt="{{ $berita->judul }}" style="object-fit:cover">

                <div class="article-body">
                    @foreach (preg_split('/\R{2,}/', trim($berita->isi)) as $paragraf)
                        <p>{!! nl2br(e(trim($paragraf))) !!}</p>
                    @endforeach
                </div>

                <hr class="my-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <a class="btn btn-outline-navy" href="{{ route('berita') }}">&larr; Kembali ke Daftar Berita</a>
                    <a class="btn btn-navy" href="{{ route('pengumuman') }}">Lihat Pengumuman</a>
                </div>
            </article>

            <aside class="col-lg-4">
                <div class="panel-card" style="position:sticky;top:96px">
                    <span class="eyebrow">Berita Lainnya</span>
                    <h2 class="h5 fw-bold mb-2">Jangan Lewatkan</h2>
                    @forelse ($beritaLain ?? [] as $lain)
                        <div class="side-news">
                            <a href="{{ route('berita.detail', $lain->id_berita) }}">
                                <img src="{{ asset($lain->gambar) }}" alt="{{ $lain->judul }}" loading="lazy" style="object-fit:cover">
                            </a>
                            <div>
                                <a href="{{ route('berita.detail', $lain->id_berita) }}">{{ $lain->judul }}</a>
                                <small class="d-block">{{ $lain->tanggal_terbit->locale('id')->translatedFormat('d F Y') }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada berita lain.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
