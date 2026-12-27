@extends('layouts.guest')
@section('title', 'Profil Sekolah')

@section('content')
@include('guest.partials.page-hero', [
    'judul' => 'Profil Sekolah',
    'deskripsi' => 'Mengenal TK Santa Maria Tarutung lebih dekat: profil umum, sejarah, visi dan misi, struktur organisasi, serta tugas dan tanggung jawab.',
    'crumb' => 'Profil',
])

@php
    $perJenis = $profil->groupBy('jenis');
    $profilUmum = $perJenis->get('profil', collect())->first();
    $sejarah = $perJenis->get('sejarah', collect())->first();
    $visiMisi = $perJenis->get('visi_misi', collect())->first();
    $struktur = $perJenis->get('struktur', collect())->first();
    $tugas = $perJenis->get('tugas', collect())->first();
    $lainnya = $perJenis->get('lainnya', collect());

    // Pisahkan teks visi dan misi bila formatnya "Visi: ...\nMisi: ..."
    $visiTeks = null; $misiTeks = null;
    if ($visiMisi) {
        $baris = array_values(array_filter(array_map('trim', preg_split('/\R|\\\\n/', $visiMisi->isi))));
        foreach ($baris as $b) {
            if (stripos($b, 'visi:') === 0) $visiTeks = trim(substr($b, 5));
            elseif (stripos($b, 'misi:') === 0) $misiTeks = trim(substr($b, 5));
        }
        $visiTeks ??= $visiMisi->isi;
    }
    $misiPoin = $misiTeks
        ? array_values(array_filter(array_map(fn ($s) => trim($s, " \t."), preg_split('/\(\d+\)/', $misiTeks))))
        : [];

    // Garis waktu sejarah dari data sekolah + teks sejarah
    $linimasa = [];
    if ($sekolah?->tanggal_pendirian) {
        $linimasa[] = ['tahun' => $sekolah->tanggal_pendirian->format('Y'),
            'judul' => 'Sekolah Didirikan',
            'isi' => 'TK Santa Maria berdiri berdasarkan SK Pendirian '.($sekolah->sk_pendirian ?? '-')
                .' tanggal '.$sekolah->tanggal_pendirian->locale('id')->translatedFormat('d F Y').'.'];
    }
    if ($sejarah) {
        $linimasa[] = ['tahun' => 'Sejarah', 'judul' => $sejarah->judul, 'isi' => $sejarah->isi];
    }
    if ($sekolah?->tanggal_akreditasi) {
        $linimasa[] = ['tahun' => $sekolah->tanggal_akreditasi->format('Y'),
            'judul' => 'Terakreditasi '.$sekolah->akreditasi,
            'isi' => 'Berdasarkan SK Akreditasi '.($sekolah->sk_akreditasi ?? '-')
                .' tanggal '.$sekolah->tanggal_akreditasi->locale('id')->translatedFormat('d F Y').'.'];
    }
    if ($sekolah?->tanggal_operasional) {
        $linimasa[] = ['tahun' => $sekolah->tanggal_operasional->format('Y'),
            'judul' => 'Izin Operasional Terbaru',
            'isi' => 'SK Operasional '.($sekolah->sk_operasional ?? '-')
                .' tanggal '.$sekolah->tanggal_operasional->locale('id')->translatedFormat('d F Y').'.'];
    }
@endphp

<section class="section">
    <div class="container">
        <ul class="nav nav-tabs profile-tabs justify-content-center mb-4" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-profil" type="button" role="tab">Profil Umum</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-sejarah" type="button" role="tab">Sejarah</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-visi-misi" type="button" role="tab">Visi &amp; Misi</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-struktur" type="button" role="tab">Struktur Organisasi</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-tugas" type="button" role="tab">Tugas &amp; Tanggung Jawab</button>
            </li>
        </ul>

        <div class="tab-content">
            {{-- ===== Profil Umum ===== --}}
            <div class="tab-pane fade show active" id="tab-profil" role="tabpanel">
                <div class="panel-card">
                    <div class="row g-5 align-items-center">
                        <div class="col-lg-5">
                            <div class="photo-frame">
                                <img src="{{ asset($profilUmum?->gambar ?: 'images/gedung.jpg') }}" alt="{{ $profilUmum?->judul ?? 'TK Santa Maria Tarutung' }}" loading="lazy">
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <span class="eyebrow">Profil Umum</span>
                            <h2 class="section-title">{{ $profilUmum?->judul ?? 'TK Santa Maria Tarutung' }}</h2>
                            <p class="fs-5" style="color:#334155">{!! nl2br(e($profilUmum?->isi ?? 'Profil sekolah belum diisi.')) !!}</p>
                            @if ($sekolah)
                                <div class="row g-3 mt-2">
                                    <div class="col-6 col-md-3">
                                        <div class="stat-label">NPSN</div>
                                        <div class="fw-bold" style="color:var(--navy)">{{ $sekolah->npsn }}</div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="stat-label">Status</div>
                                        <div class="fw-bold" style="color:var(--navy)">{{ $sekolah->status }}</div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="stat-label">Akreditasi</div>
                                        <div class="fw-bold" style="color:var(--navy)">{{ $sekolah->akreditasi }}</div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="stat-label">Kepala Sekolah</div>
                                        <div class="fw-bold" style="color:var(--navy)">{{ $sekolah->kepala_sekolah }}</div>
                                    </div>
                                </div>
                                <a class="btn btn-outline-navy mt-4" href="{{ route('sekolah') }}">Lihat Data Sekolah Lengkap</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== Sejarah ===== --}}
            <div class="tab-pane fade" id="tab-sejarah" role="tabpanel">
                <div class="panel-card">
                    <span class="eyebrow">Sejarah</span>
                    <h2 class="section-title mb-4">Perjalanan TK Santa Maria</h2>
                    @if ($linimasa)
                        <div class="timeline">
                            @foreach ($linimasa as $item)
                                <div class="timeline-item">
                                    <span class="badge-amber">{{ $item['tahun'] }}</span>
                                    <h3 class="h5 fw-bold mt-2 mb-1">{{ $item['judul'] }}</h3>
                                    <p class="text-muted mb-0">{{ $item['isi'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Sejarah sekolah belum diisi.</p>
                    @endif
                </div>
            </div>

            {{-- ===== Visi & Misi ===== --}}
            <div class="tab-pane fade" id="tab-visi-misi" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="visi-card">
                            <span class="eyebrow" style="color:var(--amber)">Visi</span>
                            <h3 class="h4 fw-bold">Arah &amp; Cita-Cita Kami</h3>
                            <p class="fs-5 mb-0">{{ $visiTeks ?? 'Visi sekolah belum diisi.' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="misi-card">
                            <span class="eyebrow">Misi</span>
                            <h3 class="h4 fw-bold">Langkah Nyata Kami</h3>
                            @if ($misiPoin)
                                <ol class="mb-0 ps-3">
                                    @foreach ($misiPoin as $poin)
                                        <li class="mb-2">{{ ucfirst($poin) }}.</li>
                                    @endforeach
                                </ol>
                            @elseif ($misiTeks)
                                <p class="mb-0">{{ $misiTeks }}</p>
                            @else
                                <p class="text-muted mb-0">Misi sekolah belum diisi.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== Struktur Organisasi ===== --}}
            <div class="tab-pane fade" id="tab-struktur" role="tabpanel">
                <div class="panel-card mb-4">
                    <span class="eyebrow">Struktur Organisasi</span>
                    <h2 class="section-title">{{ $struktur?->judul ?? 'Struktur Organisasi' }}</h2>
                    <p class="text-muted mb-0">{!! nl2br(e($struktur?->isi ?? 'Struktur organisasi belum diisi.')) !!}</p>
                    @if ($struktur?->gambar)
                        <img class="img-fluid rounded-4 mt-4" src="{{ asset($struktur->gambar) }}" alt="{{ $struktur->judul }}" loading="lazy" style="object-fit:cover">
                    @endif
                </div>
                <div class="row g-4">
                    @if ($sekolah)
                        <div class="col-md-6 col-lg-3">
                            <div class="leader-card">
                                <div class="avatar-initial">{{ collect(explode(' ', $sekolah->kepala_sekolah))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}</div>
                                <h3 class="h6 fw-bold mb-1">{{ $sekolah->kepala_sekolah }}</h3>
                                <span class="badge-amber">Kepala Sekolah</span>
                            </div>
                        </div>
                    @endif
                    @foreach ($guru->where('jabatan', '!=', 'Kepala Sekolah') as $g)
                        <div class="col-md-6 col-lg-3">
                            <div class="leader-card">
                                <div class="avatar-initial">{{ collect(explode(' ', $g->nama_guru))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}</div>
                                <h3 class="h6 fw-bold mb-1">{{ $g->nama_guru }}</h3>
                                <span class="badge-soft">{{ $g->jabatan }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="text-center mt-4 mb-0">
                    <a class="btn btn-outline-navy" href="{{ route('guru') }}">Lihat Guru &amp; Kelas</a>
                </p>
            </div>

            {{-- ===== Tugas & Tanggung Jawab ===== --}}
            <div class="tab-pane fade" id="tab-tugas" role="tabpanel">
                <div class="panel-card">
                    <span class="eyebrow">Tugas &amp; Tanggung Jawab</span>
                    <h2 class="section-title mb-4">{{ $tugas?->judul ?? 'Tugas dan Tanggung Jawab' }}</h2>
                    @if ($tugas)
                        @php $poinTugas = array_values(array_filter(array_map('trim', explode(';', $tugas->isi)))); @endphp
                        <div class="accordion accordion-guest" id="accordionTugas">
                            @foreach ($poinTugas as $i => $poin)
                                <div class="accordion-item">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }}" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#tugas-{{ $i }}"
                                                aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                                            {{ \Illuminate\Support\Str::limit(ucfirst($poin), 64) }}
                                        </button>
                                    </h3>
                                    <div id="tugas-{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#accordionTugas">
                                        <div class="accordion-body text-muted">{{ ucfirst($poin) }}.</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Tugas dan tanggung jawab belum diisi.</p>
                    @endif
                </div>
            </div>
        </div>

        @foreach ($lainnya as $p)
            <div class="panel-card mt-4">
                <h2 class="h4 fw-bold">{{ $p->judul }}</h2>
                @if ($p->gambar)
                    <img class="img-fluid rounded-4 mb-3" src="{{ asset($p->gambar) }}" alt="{{ $p->judul }}" loading="lazy" style="object-fit:cover;max-height:380px;width:100%">
                @endif
                <p class="text-muted mb-0">{!! nl2br(e($p->isi)) !!}</p>
            </div>
        @endforeach
    </div>
</section>
@endsection

{{-- Aktifkan tab Profil sesuai tautan dropdown dan perubahan hash URL. --}}
@section('scripts')
<script>
(() => {
    const activateProfileTab = () => {
        const hash = window.location.hash;
        if (!hash) return;

        // Hash harus sama dengan ID tab-pane di halaman Profil.
        const tabButton = document.querySelector(
            '.profile-tabs [data-bs-toggle="tab"][data-bs-target="' + hash + '"]'
        );

        if (tabButton && window.bootstrap) {
            window.bootstrap.Tab.getOrCreateInstance(tabButton).show();
        }
    };

    document.addEventListener('DOMContentLoaded', activateProfileTab);
    window.addEventListener('hashchange', activateProfileTab);
})();
</script>
@endsection
