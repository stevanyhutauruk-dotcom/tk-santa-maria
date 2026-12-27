<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Panel Admin TK Santa Maria Tarutung</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-tk.svg') }}">
    {{-- Bootstrap 5 lokal + gaya dashboard custom (template admin, terpisah dari guest) --}}
    <link href="{{ asset('vendor/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>
@php
    $ikon = [
        'dashboard' => '<path d="M3 3h4v7H3zM9 3h4v4H9zM9 9h4v4H9zM3 12h4v1H3z" transform="translate(1.5 1.5)"/>',
        'profil' => '<path d="M8 0a3 3 0 1 1 0 6A3 3 0 0 1 8 0zm0 7c2.67 0 8 1.34 8 4v3H0v-3c0-2.66 5.33-4 8-4z"/>',
        'berita' => '<path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H2zm1 1h10v2H3V3zm0 3h10v1H3V6zm0 2h7v1H3V8zm0 2h7v1H3v-1z"/>',
        'kategori' => '<path d="M2 1a1 1 0 0 0-1 1v4.5a1 1 0 0 0 .293.707l6.5 6.5a1 1 0 0 0 1.414 0l5.086-5.086a1 1 0 0 0 0-1.414l-6.5-6.5A1 1 0 0 0 7.086 1H2zm3.5 2A1.5 1.5 0 1 1 4 4.5 1.5 1.5 0 0 1 5.5 3z"/>',
        'pengumuman' => '<path d="M13.5 1.5a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0V2.707L9.354 6.354a.5.5 0 1 1-.708-.708L12.293 2H11a.5.5 0 0 1 0-1h2.5zM10 6.5a.5.5 0 0 1 .5.5v7a2 2 0 0 1-2 2h-7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h7a.5.5 0 0 1 0 1h-7A1 1 0 0 0 .5 4v10a1 1 0 0 0 1 1h7a1 1 0 0 0 1-1V7a.5.5 0 0 1 .5-.5z"/>',
        'kegiatan' => '<path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>',
        'galeri' => '<path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H2zm1 9.5 2.5-3 2 2.5L10 8l3 3.5H3zM5 6a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>',
        'sekolah' => '<path d="M2 15V3a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12h-4v-4H6v4H2zm3-11v2h2V4H5zm4 0v2h2V4H9zM5 8v2h2V8H5zm4 0v2h2V8H9z"/>',
        'guru' => '<path d="M8 1 0 5l8 4 8-4-8-4zM2 7.5V12c0 1.7 2.7 3 6 3s6-1.3 6-3V7.5l-6 3-6-3z"/>',
        'kelas' => '<path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>',
        'kontak' => '<path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.215-.45 1.85A12.03 12.03 0 0 0 8.662 12.45c.635.211 1.366.033 1.85-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-1.143.57a1 1 0 0 1-.95-.216A10.04 10.04 0 0 1 3.67 4.53a1 1 0 0 1-.216-.95l.57-1.143a.678.678 0 0 0-.122-.58L3.654 1.328z"/>',
        'ppdb' => '<path d="M8 1 0 5l8 4 8-4-8-4zM2 7.5V12c0 1.7 2.7 3 6 3s6-1.3 6-3V7.5l-6 3-6-3z"/>',
        'website' => '<path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM5.78 8.75a.75.75 0 0 0 0 1.5h4.44a.75.75 0 0 0 0-1.5H5.78z"/>',
        'logout' => '<path d="M10.5 1A1.5 1.5 0 0 1 12 2.5v11A1.5 1.5 0 0 1 10.5 15h-7A1.5 1.5 0 0 1 2 13.5v-11A1.5 1.5 0 0 1 3.5 1h7zm-1 1h-6a.5.5 0 0 0-.5.5v11a.5.5 0 0 0 .5.5h6a.5.5 0 0 0 .5-.5v-11a.5.5 0 0 0-.5-.5zM7.354 5.146a.5.5 0 1 1 .708.708L6.707 7.207H14.5a.5.5 0 0 1 0 1H6.707l1.355 1.353a.5.5 0 0 1-.708.708l-2.5-2.5a.5.5 0 0 1 0-.708l2.5-2.5z"/>',
    ];
    $menu = [
        'Utama' => ['dashboard' => 'Dashboard'],
        'Konten Website' => [
            'profil' => 'Kelola Profil',
            'berita' => 'Kelola Berita',
            'kategori' => 'Kategori Berita',
            'pengumuman' => 'Kelola Pengumuman',
            'kegiatan' => 'Kegiatan (Album)',
            'galeri' => 'Kelola Galeri',
            'ppdb' => 'Kelola PPDB',
        ],
        'Data Sekolah' => [
            'sekolah' => 'Data Sekolah',
            'guru' => 'Data Guru',
            'kelas' => 'Data Kelas',
            'kontak' => 'Kelola Kontak',
        ],
    ];
    $judulHalaman = trim($__env->yieldContent('title')) ?: 'Dashboard';
@endphp

<div class="admin-shell">
    {{-- ================= Sidebar ================= --}}
    <aside class="sidebar" id="sidebarAdmin">
        <a class="sidebar-brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/logo-tk.svg') }}" alt="Logo TK Santa Maria">
            <span>
                <span class="name d-block">Panel Admin</span>
                <span class="sub">TK Santa Maria Tarutung</span>
            </span>
        </a>

        <nav class="sidebar-nav" aria-label="Menu admin">
            @foreach ($menu as $grup => $item)
                <div class="nav-section">{{ $grup }}</div>
                @foreach ($item as $r => $t)
                    @php($namaRoute = $r === 'dashboard' ? 'admin.dashboard' : "admin.$r.index")
                    <a class="sidebar-link {{ request()->routeIs($r === 'dashboard' ? $namaRoute : "admin.$r.*") ? 'active' : '' }}"
                       href="{{ route($namaRoute) }}">
                        <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">{!! $ikon[$r] !!}</svg>
                        {{ $t }}
                    </a>
                @endforeach
            @endforeach

        </nav>

        <div class="sidebar-foot">
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="button" class="btn-logout" id="logoutConfirmButton">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">{!! $ikon['logout'] !!}</svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    {{-- ================= Area utama ================= --}}
    <div class="admin-main">
        <header class="topbar">
            <button class="btn-toggle" id="sidebarToggle" type="button" aria-label="Buka/tutup menu">
                <svg width="20" height="20" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M2 3.5A.5.5 0 0 1 2.5 3h11a.5.5 0 0 1 0 1h-11A.5.5 0 0 1 2 3.5zm0 4A.5.5 0 0 1 2.5 7h11a.5.5 0 0 1 0 1h-11A.5.5 0 0 1 2 7.5zm0 4a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"/></svg>
            </button>
            <div class="flex-grow-1 min-w-0">
                <h1 class="text-truncate">{{ $judulHalaman }}</h1>
                <div class="crumb">Panel Admin &rsaquo; {{ $judulHalaman }} &middot; {{ now()->locale('id')->translatedFormat('l, d F Y') }}</div>
            </div>
            <div class="admin-chip">
                <div class="avatar">{{ collect(explode(' ', auth()->user()->nama))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}</div>
                <div class="who d-none d-sm-block">
                    <strong>{{ auth()->user()->nama }}</strong>
                    <small>{{ auth()->user()->username }} &middot; Administrator</small>
                </div>
            </div>
        </header>

        <main class="admin-content">
            @yield('content')
        </main>

        <footer class="text-center text-muted small pb-4">
            &copy; {{ date('Y') }} TK Santa Maria Tarutung &middot; Panel Admin
        </footer>
    </div>
</div>

{{-- ================= Toast notifikasi ================= --}}
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:1090">
    @if (session('sukses'))
        <div class="toast toast-admin align-items-center text-bg-success" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fw-semibold">
                    <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="vertical-align:-3px"><path d="M8 16A8 8 0 1 1 8 0a8 8 0 0 1 0 16zm3.7-9.3a1 1 0 0 0-1.4-1.4L7 8.6 5.7 7.3a1 1 0 0 0-1.4 1.4l2 2a1 1 0 0 0 1.4 0l4-4z"/></svg>
                    {{ session('sukses') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    @endif
    @if (session('gagal'))
        <div class="toast toast-admin align-items-center text-bg-danger" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fw-semibold">{{ session('gagal') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    @endif
</div>

{{-- ================= Modal konfirmasi logout ================= --}}
<div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="modal-icon">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zm0 3a.8.8 0 0 1 .8.8v4.4a.8.8 0 0 1-1.6 0V3.8A.8.8 0 0 1 8 3zm0 9.8a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/></svg>
                </div>
                <h5 class="fw-bold" id="logoutConfirmTitle">Keluar dari Panel Admin?</h5>
                <p class="text-muted mb-4">Apakah Anda yakin ingin mengakhiri sesi dan logout dari akun admin?</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger fw-bold" id="logoutConfirmSubmit" style="border-radius:11px;padding:.6rem 1.2rem">Ya, Logout</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= Modal konfirmasi hapus ================= --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="modal-icon">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6zM14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3h11V2h-11v1z"/></svg>
                </div>
                <h5 class="fw-bold" id="deleteModalTitle">Hapus Data Ini?</h5>
                <p class="text-muted mb-4">
                    Anda akan menghapus <strong id="deleteLabel" class="text-dark">data ini</strong>.
                    Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="post" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger fw-bold" style="border-radius:11px;padding:.6rem 1.2rem">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('vendor/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/admin.js') }}"></script>
@yield('scripts')
</body>
</html>
