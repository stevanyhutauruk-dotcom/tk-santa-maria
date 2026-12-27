@extends('layouts.guest')
@section('title', 'Beranda')

@section('hero')
<header class="hero">
    <div class="container hero-inner">
        <span class="hero-badge">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 0l2.2 4.9 5.3.6-3.9 3.6 1 5.2L8 11.7l-4.6 2.6 1-5.2L.5 5.5l5.3-.6z"/></svg>
            @if ($sekolah)
                Terakreditasi {{ $sekolah->akreditasi }} · NPSN {{ $sekolah->npsn }} · Berdiri sejak {{ $sekolah->tanggal_pendirian?->format('Y') ?? '1974' }}
            @else
                Taman Kanak-Kanak Swasta di Tarutung, Tapanuli Utara
            @endif
        </span>
        <h1>Tempat Anak Belajar, Bermain, dan <span class="accent">Bertumbuh dalam Kasih</span></h1>
        <p class="lead mb-4">
            Selamat datang di website resmi TK Santa Maria Tarutung. Temukan profil sekolah,
            berita kegiatan anak, pengumuman resmi, dan dokumentasi galeri kami di sini.
        </p>
        <div class="d-flex flex-wrap gap-3 mb-4">
            <a class="btn btn-cta" href="{{ route('profil') }}">Profil Sekolah</a>
            <a class="btn btn-ghost-light" href="{{ route('pengumuman') }}">Pengumuman Terbaru</a>
        </div>
        <div class="hero-checks">
            <span><svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 16A8 8 0 1 1 8 0a8 8 0 0 1 0 16zm3.7-9.3a1 1 0 0 0-1.4-1.4L7 8.6 5.7 7.3a1 1 0 0 0-1.4 1.4l2 2a1 1 0 0 0 1.4 0l4-4z"/></svg>Pembelajaran menyenangkan</span>
            <span><svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 16A8 8 0 1 1 8 0a8 8 0 0 1 0 16zm3.7-9.3a1 1 0 0 0-1.4-1.4L7 8.6 5.7 7.3a1 1 0 0 0-1.4 1.4l2 2a1 1 0 0 0 1.4 0l4-4z"/></svg>Guru pendamping penuh kasih</span>
            <span><svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 16A8 8 0 1 1 8 0a8 8 0 0 1 0 16zm3.7-9.3a1 1 0 0 0-1.4-1.4L7 8.6 5.7 7.3a1 1 0 0 0-1.4 1.4l2 2a1 1 0 0 0 1.4 0l4-4z"/></svg>Lingkungan aman &amp; ceria</span>
        </div>
    </div>
</header>
@endsection

@section('content')
{{-- ================= Statistik sekolah ================= --}}
<div class="container stats-wrap">
    <div class="row g-3 g-lg-4">
        <div class="col-6 col-lg-3 reveal">
            <div class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/></svg>
                </div>
                <div>
                    <div class="stat-num" data-count="{{ $sekolah ? $sekolah->siswa_laki + $sekolah->siswa_perempuan : 85 }}">{{ $sekolah ? $sekolah->siswa_laki + $sekolah->siswa_perempuan : 85 }}</div>
                    <div class="stat-label">Peserta Didik</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 reveal">
            <div class="stat-card">
                <div class="stat-icon amber">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 1 0 5l8 4 8-4-8-4zM2 7.5V12c0 1.7 2.7 3 6 3s6-1.3 6-3V7.5l-6 3-6-3z"/></svg>
                </div>
                <div>
                    <div class="stat-num" data-count="{{ $sekolah?->jumlah_guru ?? 4 }}">{{ $sekolah?->jumlah_guru ?? 4 }}</div>
                    <div class="stat-label">Guru &amp; Pendidik</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 reveal">
            <div class="stat-card">
                <div class="stat-icon teal">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M2 15V3a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12h-4v-4H6v4H2zm3-11v2h2V4H5zm4 0v2h2V4H9zM5 8v2h2V8H5zm4 0v2h2V8H9z"/></svg>
                </div>
                <div>
                    <div class="stat-num" data-count="{{ $sekolah?->jumlah_rombel ?? 3 }}">{{ $sekolah?->jumlah_rombel ?? 3 }}</div>
                    <div class="stat-label">Rombongan Belajar</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 reveal">
            <div class="stat-card">
                <div class="stat-icon amber">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 0l2.2 4.9 5.3.6-3.9 3.6 1 5.2L8 11.7l-4.6 2.6 1-5.2L.5 5.5l5.3-.6z"/></svg>
                </div>
                <div>
                    <div class="stat-num">{{ $sekolah?->akreditasi ?? 'B' }}</div>
                    <div class="stat-label">Akreditasi Sekolah</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= Profil singkat / sambutan ================= --}}
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 reveal">
                <div class="photo-frame">
                    <img src="{{ asset($profilUtama?->gambar ?: 'images/gedung.jpg') }}" alt="Gedung TK Santa Maria Tarutung" loading="lazy">
                    <div class="photo-chip">
                        <strong>{{ $sekolah?->kepala_sekolah ?? 'Kepala Sekolah' }}</strong>
                        <span class="text-muted">Kepala TK Santa Maria Tarutung</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 reveal">
                <span class="eyebrow">Sambutan Kepala Sekolah</span>
                <h2 class="section-title">Selamat Datang di Keluarga Besar TK Santa Maria</h2>
                <span class="quote-mark" aria-hidden="true">&ldquo;</span>
                <p class="fs-5" style="color:#334155">
                    {{ $profilUtama?->isi ?? 'TK Santa Maria Tarutung adalah taman kanak-kanak swasta di Jl. D.I. Panjaitan, Tarutung, yang mendampingi anak belajar melalui bermain.' }}
                </p>
                <p class="text-muted">
                    Setiap anak adalah anugerah. Di sekolah kami, anak dibimbing untuk beriman, mandiri,
                    ceria, dan berkarakter melalui kegiatan belajar yang menyenangkan bersama guru-guru
                    yang penuh kasih dan orang tua sebagai mitra utama pendidikan.
                </p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a class="btn btn-navy" href="{{ route('profil') }}">Kenali Profil Kami</a>
                    <a class="btn btn-outline-navy" href="{{ route('sekolah') }}">Lihat Data Sekolah</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= Berita terbaru ================= --}}
<section class="section section-soft">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4 reveal">
            <div>
                <span class="eyebrow">Berita &amp; Kegiatan</span>
                <h2 class="section-title mb-0">Kabar Terbaru dari Sekolah</h2>
            </div>
            <a class="btn btn-outline-navy" href="{{ route('berita') }}">Semua Berita</a>
        </div>
        @include('guest.kartu-berita')
    </div>
</section>

{{-- ================= Pengumuman terbaru ================= --}}
<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 reveal">
                <span class="eyebrow">Pengumuman Resmi</span>
                <h2 class="section-title">Informasi Penting untuk Orang Tua</h2>
                <p class="section-lead">
                    Pengumuman resmi sekolah beserta berkas lampirannya dapat dilihat dan diunduh
                    langsung dari halaman ini.
                </p>
                <a class="btn btn-navy mt-2" href="{{ route('pengumuman') }}">Semua Pengumuman</a>
            </div>
            <div class="col-lg-8">
                <div class="row g-3">
                    @forelse ($pengumuman->take(4) as $p)
                        <div class="col-md-6">
                            @include('guest.partials.kartu-pengumuman', ['p' => $p, 'ringkas' => true])
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="empty-state">
                                <p class="mb-0 fw-semibold">Belum ada pengumuman yang sedang berlaku.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= Mini galeri ================= --}}
@if ($galeriPreview->isNotEmpty())
<section class="section section-soft">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4 reveal">
            <div>
                <span class="eyebrow">Galeri Kegiatan</span>
                <h2 class="section-title mb-0">Momen Ceria Anak-Anak Kami</h2>
            </div>
            <a class="btn btn-outline-navy" href="{{ route('galeri') }}">Lihat Semua Foto</a>
        </div>
        <div class="row g-3">
            @foreach ($galeriPreview as $f)
                <div class="col-6 col-md-3 reveal">
                    <div class="gallery-item" role="button" tabindex="0"
                         data-lightbox="{{ asset($f->gambar) }}"
                         data-caption="{{ $f->keterangan }}{{ $f->kegiatan ? ' — '.$f->kegiatan->nama_kegiatan : '' }}">
                        <img src="{{ asset($f->gambar) }}" alt="{{ $f->keterangan }}" loading="lazy" style="object-fit:cover">
                        <div class="gallery-caption">{{ $f->keterangan }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= CTA kontak ================= --}}
<section class="section pt-0">
    <div class="container">
        <div class="cta-band reveal">
            <div class="row align-items-center g-4 position-relative" style="z-index:2">
                <div class="col-lg-8">
                    <h2 class="mb-2">Ingin Mendaftarkan Putra-Putri Anda?</h2>
                    <p class="mb-0">Hubungi kantor sekolah atau kunjungi kami di Tarutung. Kami dengan senang hati menyambut keluarga Anda.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="btn btn-cta" href="{{ route('ppdb') }}">Info PPDB</a>
                </div>
            </div>
        </div>
    </div>
</section>

@include('guest.partials.lightbox')
@endsection
