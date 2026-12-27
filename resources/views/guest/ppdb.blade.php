@extends('layouts.guest')
@section('title', 'PPDB')
@section('meta_description', 'Informasi dan jadwal Penerimaan Peserta Didik Baru (PPDB) TK Santa Maria Tarutung: gelombang pendaftaran, kuota, syarat, dan alur pendaftaran.')

@section('content')
@include('guest.partials.page-hero', [
    'judul' => 'PPDB — Penerimaan Peserta Didik Baru',
    'deskripsi' => 'Informasi gelombang pendaftaran, jadwal, kuota, dan syarat masuk TK Santa Maria Tarutung.',
    'crumb' => 'PPDB',
])

<section class="section">
    <div class="container">
        <div class="text-center mb-4 reveal">
            <span class="eyebrow justify-content-center">Jadwal Pendaftaran</span>
            <h2 class="section-title">Gelombang PPDB</h2>
            <p class="section-lead mx-auto">Pilih gelombang yang sedang dibuka, siapkan berkas syarat, lalu daftar melalui kantor sekolah atau WhatsApp.</p>
        </div>

        <div class="row g-4 mb-5">
            @forelse ($ppdb as $p)
                @php $status = $p->statusTampil(); @endphp
                <div class="col-md-6 col-lg-4 reveal">
                    <article class="announce-item h-100" style="border-left-color:{{ $status === 'dibuka' ? '#16A34A' : ($status === 'akan_datang' ? 'var(--amber)' : '#94A3B8') }}">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge-soft">Tahun Ajaran {{ $p->tahun_ajaran }}</span>
                            <span class="badge-status {{ $status === 'dibuka' ? 'badge-terbit' : ($status === 'akan_datang' ? 'badge-amber' : 'badge-arsip') }}"
                                  style="font-size:.76rem;font-weight:800;border-radius:999px;padding:.3rem .75rem;{{ $status === 'dibuka' ? 'background:#DCFCE7;color:#166534' : ($status === 'akan_datang' ? '' : 'background:#E2E8F0;color:#475569') }}">
                                {{ $p->labelStatus() }}
                            </span>
                        </div>
                        <h3 class="h4 fw-bold mb-3">{{ $p->nama_gelombang }}</h3>
                        <ul class="list-unstyled text-muted mb-3">
                            <li class="mb-2">
                                <strong class="text-dark">Jadwal:</strong>
                                {{ $p->tanggal_mulai->locale('id')->translatedFormat('d F Y') }}
                                s.d. {{ $p->tanggal_selesai->locale('id')->translatedFormat('d F Y') }}
                            </li>
                            <li>
                                <strong class="text-dark">Kuota:</strong> {{ $p->kuota }} anak
                            </li>
                        </ul>
                        <h4 class="h6 fw-bold">Syarat Pendaftaran</h4>
                        <ul class="text-muted ps-3 mb-3">
                            @foreach (array_filter(array_map('trim', preg_split('/\R/', $p->syarat))) as $syarat)
                                <li>{{ $syarat }}</li>
                            @endforeach
                        </ul>
                        @if ($p->keterangan)
                            <p class="text-muted small">{{ $p->keterangan }}</p>
                        @endif
                        @if ($p->file_brosur)
                            <a class="btn btn-navy btn-sm" href="{{ asset($p->file_brosur) }}" download>
                                Unduh Brosur / Formulir ({{ strtoupper(pathinfo($p->file_brosur, PATHINFO_EXTENSION)) }})
                            </a>
                        @endif
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <p class="mb-0 fw-semibold">Jadwal PPDB belum diterbitkan.</p>
                        <p class="mb-0 small">Silakan hubungi kantor sekolah untuk informasi pendaftaran.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Alur pendaftaran --}}
        <div class="text-center mb-4 reveal">
            <span class="eyebrow justify-content-center">Alur Pendaftaran</span>
            <h2 class="section-title">Cara Mendaftar</h2>
        </div>
        <div class="row g-4 mb-5">
            @foreach ([
                ['1', 'Siapkan Berkas', 'Lengkapi syarat pendaftaran sesuai gelombang yang dibuka.'],
                ['2', 'Daftar ke Sekolah', 'Datang ke kantor sekolah pada jam operasional, atau hubungi WhatsApp sekolah.'],
                ['3', 'Verifikasi Berkas', 'Petugas sekolah memeriksa kelengkapan berkas putra-putri Anda.'],
                ['4', 'Pengumuman & Daftar Ulang', 'Hasil penerimaan diumumkan melalui sekolah dan halaman Pengumuman website ini.'],
            ] as [$nomor, $judulLangkah, $isiLangkah])
                <div class="col-md-6 col-lg-3 reveal">
                    <div class="leader-card">
                        <div class="avatar-initial">{{ $nomor }}</div>
                        <h3 class="h6 fw-bold mb-2">{{ $judulLangkah }}</h3>
                        <p class="text-muted small mb-0">{{ $isiLangkah }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="cta-band reveal">
            <div class="row align-items-center g-4 position-relative" style="z-index:2">
                <div class="col-lg-8">
                    <h2 class="mb-2">Siap Mendaftarkan Putra-Putri Anda?</h2>
                    <p class="mb-0">Hubungi kantor TK Santa Maria Tarutung untuk informasi kuota dan jadwal terbaru.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="btn btn-cta" href="{{ route('kontak') }}">Hubungi Sekolah</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
