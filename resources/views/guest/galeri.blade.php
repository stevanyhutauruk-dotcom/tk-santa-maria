@extends('layouts.guest')
@section('title', 'Galeri Kegiatan')

@section('content')
@include('guest.partials.page-hero', [
    'judul' => 'Galeri Kegiatan',
    'deskripsi' => 'Dokumentasi foto kegiatan anak-anak TK Santa Maria Tarutung. Klik foto untuk melihat ukuran penuh.',
    'crumb' => 'Galeri',
])

<section class="section">
    <div class="container">
        @forelse ($kegiatan as $k)
            <div class="mb-5">
                <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3 reveal">
                    <div>
                        <span class="eyebrow">{{ $k->tanggal_kegiatan->locale('id')->translatedFormat('d F Y') }}</span>
                        <h2 class="section-title mb-0" style="font-size:1.55rem">{{ $k->nama_kegiatan }}</h2>
                    </div>
                    <span class="badge-soft">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="vertical-align:-2px"><path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                        {{ $k->lokasi }}
                    </span>
                </div>
                @if ($k->deskripsi)
                    <p class="text-muted reveal">{{ $k->deskripsi }}</p>
                @endif
                <div class="row g-3">
                    @foreach ($k->foto as $f)
                        <div class="col-6 col-md-4 col-lg-3 reveal">
                            <figure class="gallery-item mb-0" role="button" tabindex="0"
                                    data-lightbox="{{ asset($f->gambar) }}"
                                    data-caption="{{ $f->keterangan }} — {{ $k->nama_kegiatan }} ({{ $k->tanggal_kegiatan->locale('id')->translatedFormat('d F Y') }})">
                                <img src="{{ asset($f->gambar) }}" alt="{{ $f->keterangan }}" loading="lazy" style="object-fit:cover">
                                <figcaption class="gallery-caption">{{ $f->keterangan }}</figcaption>
                            </figure>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="empty-state">
                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H2zm1 9.5 2.5-3 2 2.5L10 8l3 3.5H3z"/></svg>
                <p class="mb-0 fw-semibold">Belum ada foto kegiatan.</p>
            </div>
        @endforelse
    </div>
</section>

@include('guest.partials.lightbox')
@endsection
