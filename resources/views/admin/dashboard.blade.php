@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
@php
    $statistik = [
        ['label' => 'Total Berita', 'jumlah' => \App\Models\Berita::count(), 'route' => 'admin.berita.index', 'warna' => '',
         'ikon' => '<path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H2zm1 1h10v2H3V3zm0 3h10v1H3V6zm0 2h7v1H3V8zm0 2h7v1H3v-1z"/>'],
        ['label' => 'Total Pengumuman', 'jumlah' => \App\Models\Pengumuman::count(), 'route' => 'admin.pengumuman.index', 'warna' => 'amber',
         'ikon' => '<path d="M13.5 1.5a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0V2.707L9.354 6.354a.5.5 0 1 1-.708-.708L12.293 2H11a.5.5 0 0 1 0-1h2.5zM10 6.5a.5.5 0 0 1 .5.5v7a2 2 0 0 1-2 2h-7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h7a.5.5 0 0 1 0 1h-7A1 1 0 0 0 .5 4v10a1 1 0 0 0 1 1h7a1 1 0 0 0 1-1V7a.5.5 0 0 1 .5-.5z"/>'],
        ['label' => 'Total Foto Galeri', 'jumlah' => \App\Models\Galeri::count(), 'route' => 'admin.galeri.index', 'warna' => 'teal',
         'ikon' => '<path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H2zm1 9.5 2.5-3 2 2.5L10 8l3 3.5H3z"/>'],
        ['label' => 'Total Guru', 'jumlah' => \App\Models\Guru::count(), 'route' => 'admin.guru.index', 'warna' => 'rose',
         'ikon' => '<path d="M8 1 0 5l8 4 8-4-8-4zM2 7.5V12c0 1.7 2.7 3 6 3s6-1.3 6-3V7.5l-6 3-6-3z"/>'],
        ['label' => 'Total Kelas', 'jumlah' => \App\Models\Kelas::count(), 'route' => 'admin.kelas.index', 'warna' => 'green',
         'ikon' => '<path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>'],
        ['label' => 'Gelombang PPDB', 'jumlah' => \App\Models\Ppdb::count(), 'route' => 'admin.ppdb.index', 'warna' => 'amber',
         'ikon' => '<path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>'],
    ];
    $beritaTerbaru = \App\Models\Berita::with('kategori')->latest('tanggal_terbit')->take(5)->get();
    $pengumumanTerbaru = \App\Models\Pengumuman::latest('tanggal_mulai')->take(5)->get();
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">Halo, {{ auth()->user()->nama }} 👋</h2>
        <p class="text-muted mb-0">Berikut ringkasan konten website TK Santa Maria Tarutung.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-amber" href="{{ route('admin.berita.create') }}">+ Tambah Berita</a>
        <a class="btn btn-navy" href="{{ route('admin.pengumuman.create') }}">+ Tambah Pengumuman</a>
    </div>
</div>

<div class="row g-3 g-lg-4 mb-4">
    @foreach ($statistik as $s)
        <div class="col-6 col-lg-4 col-xl-2">
            <div class="stat-card flex-column gap-2">
                <div class="stat-icon {{ $s['warna'] }}">
                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">{!! $s['ikon'] !!}</svg>
                </div>
                <div>
                    <div class="stat-num">{{ $s['jumlah'] }}</div>
                    <div class="stat-label">{{ $s['label'] }}</div>
                    <a class="stat-link" href="{{ route($s['route']) }}">Kelola &rarr;</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="table-card h-100">
            <div class="d-flex align-items-center justify-content-between p-3 pb-0">
                <h3 class="h6 fw-bold mb-0">Berita Terbaru</h3>
                <a class="stat-link" href="{{ route('admin.berita.index') }}">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-admin align-middle">
                    <thead><tr><th>Berita</th><th>Tanggal</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($beritaTerbaru as $b)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img class="thumb" src="{{ asset($b->gambar) }}" alt="{{ $b->judul }}" style="object-fit:cover">
                                    <div>
                                        <div class="fw-bold" style="color:var(--navy)">{{ \Illuminate\Support\Str::limit($b->judul, 42) }}</div>
                                        <small class="text-muted">{{ $b->kategori?->nama_kategori ?? '-' }} &middot; {{ $b->jumlah_dibaca }} kali dibaca</small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-nowrap">{{ $b->tanggal_terbit->locale('id')->translatedFormat('d M Y') }}</td>
                            <td><span class="badge-status badge-{{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada berita.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="table-card h-100">
            <div class="d-flex align-items-center justify-content-between p-3 pb-0">
                <h3 class="h6 fw-bold mb-0">Pengumuman Terbaru</h3>
                <a class="stat-link" href="{{ route('admin.pengumuman.index') }}">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-admin align-middle">
                    <thead><tr><th>Pengumuman</th><th>Berlaku s.d.</th></tr></thead>
                    <tbody>
                    @forelse ($pengumumanTerbaru as $p)
                        <tr>
                            <td>
                                <div class="fw-bold" style="color:var(--navy)">{{ \Illuminate\Support\Str::limit($p->judul, 40) }}</div>
                                <small class="text-muted">{{ strtoupper(pathinfo($p->file_lampiran, PATHINFO_EXTENSION)) }} &middot; {{ $p->ukuran_file_kb }} KB</small>
                            </td>
                            <td class="text-nowrap">
                                {{ $p->tanggal_selesai->locale('id')->translatedFormat('d M Y') }}
                                @if (now()->between($p->tanggal_mulai->startOfDay(), $p->tanggal_selesai->endOfDay()))
                                    <span class="badge-status badge-berlaku d-block mt-1 text-center">Berlaku</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="text-center text-muted py-4">Belum ada pengumuman.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
