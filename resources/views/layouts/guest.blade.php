<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Website resmi TK Santa Maria Tarutung — profil sekolah, berita kegiatan, pengumuman resmi, galeri, dan kontak sekolah.')">
    <title>@yield('title', 'Beranda') — TK Santa Maria Tarutung</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-tk.svg') }}">
    {{-- Bootstrap 5 lokal (sudah ada di proyek, tetap jalan tanpa internet) --}}
    <link href="{{ asset('vendor/bootstrap.min.css') }}" rel="stylesheet">
    {{-- Google Fonts: Plus Jakarta Sans (heading) + Inter (isi) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/guest.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

@php
    $sekolahLayout = $sekolahLayout ?? null;
    $kontakLayout = $kontakLayout ?? collect();
    $alamatTop = $kontakLayout->firstWhere('jenis', 'alamat')?->nilai
        ?? $sekolahLayout?->alamat
        ?? 'Jl. D.I. Panjaitan, Partali Toruan, Tarutung, Tapanuli Utara';
    $teleponTop = $kontakLayout->firstWhere('jenis', 'telepon')?->nilai
        ?? $sekolahLayout?->telepon ?? '0822-7216-8525';
    $emailTop = $kontakLayout->firstWhere('jenis', 'email')?->nilai;
    $waDigits = preg_replace('/\D+/', '', $teleponTop);
    $waLink = 'https://wa.me/'.(str_starts_with($waDigits, '0') ? '62'.substr($waDigits, 1) : $waDigits);
    $petaQuery = urlencode(($sekolahLayout?->nama_sekolah ?? 'TK Santa Maria').' Tarutung '.$alamatTop);
    
@endphp

{{-- ================= Top Info Bar ================= --}}
<div class="topbar d-none d-md-block">
    <div class="container d-flex align-items-center justify-content-between py-2">
        <div class="d-flex align-items-center gap-4">
            <span>
                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                {{ \Illuminate\Support\Str::limit($alamatTop, 72) }}
            </span>
            <a href="{{ $waLink }}" target="_blank" rel="noopener">
                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.215-.45 1.85A12.03 12.03 0 0 0 8.662 12.45c.635.211 1.366.033 1.85-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-1.143.57a1 1 0 0 1-.95-.216A10.04 10.04 0 0 1 3.67 4.53a1 1 0 0 1-.216-.95l.57-1.143a.678.678 0 0 0-.122-.58L3.654 1.328z"/></svg>
                {{ $teleponTop }}
            </a>
            @if ($emailTop)
                <a href="mailto:{{ $emailTop }}" class="d-none d-lg-inline">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2zm13 2.383-4.708 2.825L15 11.105V5.383zm-.034 6.876-4.64-3.456L9 9.953a.5.5 0 0 1-.5.293L7 9.953l-1.326-.796-4.64 3.456A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741zM1 11.105l4.708-2.897L1 5.383v5.722z"/></svg>
                    {{ $emailTop }}
                </a>
            @endif
        </div>
        <div class="d-flex align-items-center">
            <span class="me-2 d-none d-lg-inline">Senin–Jumat · 07.30–12.00 WIB</span>
            <span class="social">
                <a href="{{ $waLink }}" target="_blank" rel="noopener" aria-label="WhatsApp sekolah">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.1-1.372-.114-.198-.011-.304.088-.403.089-.088.197-.232.296-.346.1-.114.133-.198.2-.33.066-.134.034-.248-.017-.347-.05-.099-.445-1.076-.61-1.47-.161-.389-.323-.335-.445-.34h-.38c-.132 0-.346.05-.527.247-.182.198-.695.677-.695 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.473.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/></svg>
                </a>
                <a href="{{ route('galeri') }}" aria-label="Galeri kegiatan">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/><path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm5.5-6.5a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0z"/></svg>
                </a>
                <a href="{{ route('kontak') }}" aria-label="Kontak sekolah">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM5.78 8.75a.75.75 0 0 0 0 1.5h4.44a.75.75 0 0 0 0-1.5H5.78z"/></svg>
                </a>
            </span>
        </div>
    </div>
</div>

{{-- ================= Navbar ================= --}}
<nav class="navbar navbar-expand-lg navbar-guest sticky-top">
    <div class="container">
        <a class="navbar-brand brand-wrap" href="{{ route('beranda') }}">
            <img class="brand-logo" src="{{ asset('images/logo-tk.svg') }}" alt="Logo TK Santa Maria Tarutung">
            <span>
                <span class="brand-name d-block">TK Santa Maria</span>
                <span class="brand-sub">Tarutung · Tapanuli Utara</span>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuGuest"
                aria-controls="menuGuest" aria-expanded="false" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuGuest">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('profil', 'sekolah', 'guru') ? 'active' : '' }}"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Profil</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('profil') }}#tab-profil">Profil Umum</a></li>
                        <li><a class="dropdown-item" href="{{ route('profil') }}#tab-sejarah">Sejarah</a></li>
                        <li><a class="dropdown-item" href="{{ route('profil') }}#tab-visi-misi">Visi &amp; Misi</a></li>
                        <li><a class="dropdown-item" href="{{ route('profil') }}#tab-struktur">Struktur Organisasi</a></li>
                        <li><a class="dropdown-item" href="{{ route('profil') }}#tab-tugas">Tugas &amp; Tanggung Jawab</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('sekolah') }}">Data Sekolah</a></li>
                        <li><a class="dropdown-item" href="{{ route('guru') }}">Guru &amp; Kelas</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('berita*') ? 'active' : '' }}" href="{{ route('berita') }}">Berita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pengumuman') ? 'active' : '' }}" href="{{ route('pengumuman') }}">Pengumuman</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}" href="{{ route('galeri') }}">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('ppdb') ? 'active' : '' }}" href="{{ route('ppdb') }}">PPDB</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="nav-link btn-login" href="{{ route('login') }}">Login Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

@yield('hero')

<main class="flex-grow-1">
    @yield('content')
</main>

{{-- ================= Footer ================= --}}
<footer class="footer-guest">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="brand-wrap mb-3" href="{{ route('beranda') }}">
                    <img class="brand-logo" src="{{ asset('images/logo-tk.svg') }}" alt="Logo TK Santa Maria Tarutung">
                    <span>
                        <span class="brand-name d-block text-white">TK Santa Maria</span>
                        <span class="brand-sub" style="color:#8FA8C8">Tarutung · Tapanuli Utara</span>
                    </span>
                </a>
                <p class="mb-0">Taman kanak-kanak swasta yang mendampingi anak belajar melalui bermain — beriman, mandiri, ceria, dan berkarakter sejak dini.</p>
                @if ($sekolahLayout?->akreditasi)
                    <span class="badge-amber d-inline-block mt-3">Terakreditasi {{ $sekolahLayout->akreditasi }} · NPSN {{ $sekolahLayout->npsn }}</span>
                @endif
            </div>
            <div class="col-6 col-lg-2">
                <h5>Tautan Cepat</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('beranda') }}">Beranda</a></li>
                    <li><a href="{{ route('profil') }}">Profil Sekolah</a></li>
                    <li><a href="{{ route('sekolah') }}">Data Sekolah</a></li>
                    <li><a href="{{ route('guru') }}">Guru &amp; Kelas</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Informasi</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('berita') }}">Berita Kegiatan</a></li>
                    <li><a href="{{ route('pengumuman') }}">Pengumuman Resmi</a></li>
                    <li><a href="{{ route('galeri') }}">Galeri Kegiatan</a></li>
                    <li><a href="{{ route('ppdb') }}">Info PPDB</a></li>
                    <li><a href="{{ route('login') }}">Login Admin</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5>Kontak &amp; Lokasi</h5>
                <p class="footer-contact mb-2">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                    {{ $alamatTop }}
                </p>
                <p class="footer-contact mb-2">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.215-.45 1.85A12.03 12.03 0 0 0 8.662 12.45c.635.211 1.366.033 1.85-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-1.143.57a1 1 0 0 1-.95-.216A10.04 10.04 0 0 1 3.67 4.53a1 1 0 0 1-.216-.95l.57-1.143a.678.678 0 0 0-.122-.58L3.654 1.328z"/></svg>
                    <a href="{{ $waLink }}" target="_blank" rel="noopener">{{ $teleponTop }}</a>
                </p>
                @if ($emailTop)
                    <p class="footer-contact mb-3">
                        <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2z"/></svg>
                        <a href="mailto:{{ $emailTop }}">{{ $emailTop }}</a>
                    </p>
                @endif
                <div class="map-slot">
                    <iframe title="Peta lokasi TK Santa Maria Tarutung" loading="lazy"
                            src="https://www.google.com/maps?q={{ $petaQuery }}&output=embed"></iframe>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container py-3 d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} TK Santa Maria Tarutung. Seluruh hak cipta dilindungi.</span>
            <span>Belajar · Bermain · Bertumbuh dalam Kasih</span>
        </div>
    </div>
</footer>

<button id="backToTop" type="button" aria-label="Kembali ke atas">
    <svg width="20" height="20" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 3.5 2.5 9l1.4 1.4L8 6.3l4.1 4.1L13.5 9z"/></svg>
</button>

<script src="{{ asset('vendor/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/guest.js') }}"></script>
@yield('scripts')
</body>
</html>
