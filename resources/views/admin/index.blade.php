@extends('layouts.admin')
@section('title', $judul)

@section('content')
@php
    $labelTambah = [
        'berita' => 'Tambah Berita', 'pengumuman' => 'Tambah Pengumuman',
        'galeri' => 'Tambah Foto', 'profil' => 'Tambah Profil',
        'kontak' => 'Tambah Kontak', 'kegiatan' => 'Tambah Kegiatan', 'ppdb' => 'Tambah Gelombang PPDB',
    ][$route] ?? 'Tambah Data';
    $deskripsi = [
        'berita' => 'Berita yang terbit tampil di halaman Berita website.',
        'pengumuman' => 'Pengumuman beserta file lampiran wajibnya tampil di website.',
        'galeri' => 'Foto kegiatan tampil di halaman Galeri website.',
        'profil' => 'Setiap bagian profil tampil pada tab halaman Profil website.',
        'kontak' => 'Kontak ini tampil di top bar, footer, dan halaman Kontak website.',
        'ppdb' => 'Gelombang PPDB tampil di halaman PPDB website.',
    ][$route] ?? 'Kelola data '.$judul.'.';
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">{{ $judul }}</h2>
        <p class="text-muted mb-0">{{ $deskripsi }} <span class="badge-jenis">{{ $data->total() }} data</span></p>
    </div>
    <a class="btn btn-amber" href="{{ route("admin.$route.create") }}">+ {{ $labelTambah }}</a>
</div>

@if ($route === 'galeri')
    {{-- ===== Galeri: grid card foto ===== --}}
    <div class="row g-4">
        @forelse ($data as $d)
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="gallery-card">
                    <img src="{{ asset($d->gambar) }}" alt="{{ $d->keterangan }}" loading="lazy" style="object-fit:cover">
                    <div class="body">
                        <div class="fw-bold" style="color:var(--navy)">{{ $d->keterangan }}</div>
                        <small class="text-muted flex-grow-1">{{ $d->kegiatan?->nama_kegiatan ?? '-' }}</small>
                        <div class="d-flex gap-2 mt-3">
                            <a class="btn-action btn-edit flex-grow-1 justify-content-center" href="{{ route("admin.$route.edit", $d->getKey()) }}">
                                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10z"/></svg>
                                Ubah
                            </a>
                            <button type="button" class="btn-action btn-delete flex-grow-1 justify-content-center"
                                    data-delete-action="{{ route("admin.$route.destroy", $d->getKey()) }}"
                                    data-delete-label="foto &ldquo;{{ $d->keterangan }}&rdquo;">
                                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6zM14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1z"/></svg>
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="table-card empty-state">
                <p class="mb-0 fw-semibold">Belum ada foto galeri.</p>
            </div></div>
        @endforelse
    </div>

@elseif ($route === 'kontak')
    {{-- ===== Kontak: kartu terstruktur ===== --}}
    @php
        $ikonKontak = [
            'alamat' => '<path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>',
            'telepon' => '<path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.215-.45 1.85A12.03 12.03 0 0 0 8.662 12.45c.635.211 1.366.033 1.85-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-1.143.57a1 1 0 0 1-.95-.216A10.04 10.04 0 0 1 3.67 4.53a1 1 0 0 1-.216-.95l.57-1.143a.678.678 0 0 0-.122-.58L3.654 1.328z"/>',
            'email' => '<path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2z"/>',
            'media_sosial' => '<path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/><path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>',
        ];
    @endphp
    <div class="row g-4">
        @forelse ($data as $d)
            <div class="col-md-6 col-lg-4">
                <div class="contact-card">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="contact-icon">
                            <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">{!! $ikonKontak[$d->jenis] ?? $ikonKontak['media_sosial'] !!}</svg>
                        </div>
                        <span class="badge-jenis">Urutan {{ $d->urutan }}</span>
                    </div>
                    <small class="text-muted fw-bold text-uppercase" style="letter-spacing:.07em">{{ $d->label }}</small>
                    <div class="fw-bold mb-3" style="color:var(--navy);word-break:break-word">{{ $d->nilai }}</div>
                    <div class="d-flex gap-2">
                        <a class="btn-action btn-edit flex-grow-1 justify-content-center" href="{{ route("admin.$route.edit", $d->getKey()) }}">Ubah</a>
                        <button type="button" class="btn-action btn-delete flex-grow-1 justify-content-center"
                                data-delete-action="{{ route("admin.$route.destroy", $d->getKey()) }}"
                                data-delete-label="kontak &ldquo;{{ $d->label }}&rdquo;">Hapus</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="table-card empty-state"><p class="mb-0 fw-semibold">Belum ada data kontak.</p></div></div>
        @endforelse
    </div>

@elseif ($route === 'profil')
    {{-- ===== Profil: terkelompok per bagian ===== --}}
    @php
        $urutanJenis = ['profil' => 'Profil Umum', 'sejarah' => 'Sejarah', 'visi_misi' => 'Visi & Misi',
                        'struktur' => 'Struktur Organisasi', 'tugas' => 'Tugas & Tanggung Jawab', 'lainnya' => 'Lainnya'];
        $perJenis = $data->getCollection()->groupBy('jenis');
    @endphp
    @forelse ($urutanJenis as $jenis => $labelJenis)
        @if ($perJenis->has($jenis))
            <div class="section-head">
                <h2>{{ $labelJenis }}</h2>
                <span class="badge-jenis">{{ $perJenis[$jenis]->count() }} data</span>
                <span class="line"></span>
            </div>
            <div class="d-grid gap-3">
                @foreach ($perJenis[$jenis] as $d)
                    <div class="profil-row">
                        @if ($d->gambar)
                            <img class="thumb" src="{{ asset($d->gambar) }}" alt="{{ $d->judul }}" style="object-fit:cover">
                        @endif
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-bold" style="color:var(--navy)">{{ $d->judul }}</div>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($d->isi), 130) }}</small>
                        </div>
                        <div class="d-flex gap-2">
                            <a class="btn-action btn-edit" href="{{ route("admin.$route.edit", $d->getKey()) }}">Ubah</a>
                            <button type="button" class="btn-action btn-delete"
                                    data-delete-action="{{ route("admin.$route.destroy", $d->getKey()) }}"
                                    data-delete-label="profil &ldquo;{{ $d->judul }}&rdquo;">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @empty
    @endforelse
    @if ($data->isEmpty())
        <div class="table-card empty-state"><p class="mb-0 fw-semibold">Belum ada data profil.</p></div>
    @endif

@else
    {{-- ===== Tabel umum (berita, pengumuman, dan modul lain) ===== --}}
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-admin table-hover align-middle">
                <thead>
                    <tr>
                        @if ($route === 'berita')
                            <th>Berita</th><th>Kategori</th><th>Tanggal Terbit</th><th>Status</th><th>Dibaca</th>
                        @elseif ($route === 'pengumuman')
                            <th>Pengumuman</th><th>Masa Berlaku</th><th>File Lampiran</th><th>Status</th>
                        @elseif ($route === 'ppdb')
                            <th>Gelombang</th><th>Jadwal Pendaftaran</th><th>Kuota</th><th>Brosur</th><th>Status</th>
                        @else
                            @foreach ($columns as $label => $fn) <th>{{ $label }}</th> @endforeach
                        @endif
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($data as $d)
                    <tr>
                        @if ($route === 'berita')
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img class="thumb" src="{{ asset($d->gambar) }}" alt="{{ $d->judul }}" loading="lazy" style="object-fit:cover">
                                    <div class="fw-bold" style="color:var(--navy)">{{ \Illuminate\Support\Str::limit($d->judul, 55) }}</div>
                                </div>
                            </td>
                            <td><span class="badge-jenis">{{ $d->kategori?->nama_kategori ?? '-' }}</span></td>
                            <td class="text-nowrap">{{ $d->tanggal_terbit->locale('id')->translatedFormat('d F Y') }}</td>
                            <td><span class="badge-status badge-{{ $d->status }}">{{ ucfirst($d->status) }}</span></td>
                            <td>{{ number_format($d->jumlah_dibaca, 0, ',', '.') }}x</td>
                        @elseif ($route === 'pengumuman')
                            @php
                                $ekstensi = strtolower(pathinfo($d->file_lampiran, PATHINFO_EXTENSION));
                                $berlaku = now()->between($d->tanggal_mulai->startOfDay(), $d->tanggal_selesai->endOfDay());
                            @endphp
                            <td>
                                <div class="fw-bold" style="color:var(--navy)">{{ \Illuminate\Support\Str::limit($d->judul, 55) }}</div>
                                <small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($d->isi), 70) }}</small>
                            </td>
                            <td class="text-nowrap">
                                {{ $d->tanggal_mulai->locale('id')->translatedFormat('d M Y') }}<br>
                                <small class="text-muted">s.d. {{ $d->tanggal_selesai->locale('id')->translatedFormat('d M Y') }}</small>
                            </td>
                            <td>
                                <a class="file-badge {{ in_array($ekstensi, ['doc', 'docx']) ? 'docx' : (in_array($ekstensi, ['xls', 'xlsx']) ? 'xlsx' : '') }}"
                                   href="{{ asset($d->file_lampiran) }}" target="_blank" rel="noopener" title="Lihat file lampiran">
                                    <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4 0h5.5L13 3.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2z"/></svg>
                                    {{ strtoupper($ekstensi) }} &middot; {{ basename($d->file_lampiran) }}
                                </a>
                                <small class="text-muted d-block mt-1">{{ $d->ukuran_file_kb }} KB</small>
                            </td>
                            <td><span class="badge-status {{ $berlaku ? 'badge-berlaku' : 'badge-arsip' }}">{{ $berlaku ? 'Berlaku' : 'Arsip' }}</span></td>
                        @elseif ($route === 'ppdb')
                            <td>
                                <div class="fw-bold" style="color:var(--navy)">{{ $d->nama_gelombang }}</div>
                                <small class="text-muted">Tahun Ajaran {{ $d->tahun_ajaran }}</small>
                            </td>
                            <td class="text-nowrap">
                                {{ $d->tanggal_mulai->locale('id')->translatedFormat('d M Y') }}<br>
                                <small class="text-muted">s.d. {{ $d->tanggal_selesai->locale('id')->translatedFormat('d M Y') }}</small>
                            </td>
                            <td>{{ $d->kuota }} anak</td>
                            <td>
                                @if ($d->file_brosur)
                                    <a class="file-badge" href="{{ asset($d->file_brosur) }}" target="_blank" rel="noopener">
                                        {{ strtoupper(pathinfo($d->file_brosur, PATHINFO_EXTENSION)) }} &middot; {{ basename($d->file_brosur) }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td><span class="badge-status {{ $d->statusTampil() === 'dibuka' ? 'badge-berlaku' : 'badge-arsip' }}">{{ $d->labelStatus() }}</span></td>
                        @else
                            @foreach ($columns as $fn) <td>{{ $fn($d) }}</td> @endforeach
                        @endif
                        <td class="text-end text-nowrap">
                            <a class="btn-action btn-edit" href="{{ route("admin.$route.edit", $d->getKey()) }}">
                                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10z"/></svg>
                                Ubah
                            </a>
                            <button type="button" class="btn-action btn-delete"
                                    data-delete-action="{{ route("admin.$route.destroy", $d->getKey()) }}"
                                    data-delete-label="&ldquo;{{ \Illuminate\Support\Str::limit($d->judul ?? $d->nama_kegiatan ?? $d->nama_guru ?? $d->nama_kelas ?? $d->nama_sekolah ?? $d->nama_kategori ?? $d->nama_gelombang ?? 'data ini', 50) }}&rdquo;">
                                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6zM14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1z"/></svg>
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10">
                        <div class="empty-state">
                            <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H2z"/></svg>
                            <p class="mb-0 fw-semibold">Belum ada data.</p>
                            <p class="mb-0 small">Klik tombol &ldquo;{{ $labelTambah }}&rdquo; untuk menambah.</p>
                        </div>
                    </td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="d-flex justify-content-center mt-4">
    {{ $data->links() }}
</div>
@endsection
