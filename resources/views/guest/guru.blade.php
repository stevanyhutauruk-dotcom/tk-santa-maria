@extends('layouts.guest')
@section('title', 'Guru & Kelas')

@section('content')
@include('guest.partials.page-hero', [
    'judul' => 'Guru & Kelas',
    'deskripsi' => 'Tenaga pendidik dan rombongan belajar TK Santa Maria Tarutung.',
    'crumb' => 'Guru & Kelas',
])

<section class="section">
    <div class="container">
        <div class="text-center mb-4 reveal">
            <span class="eyebrow justify-content-center">Tenaga Pendidik</span>
            <h2 class="section-title">Guru-Guru Kami</h2>
            <p class="section-lead mx-auto">Didampingi guru kelas dan guru pendamping yang sabar, ceria, dan penuh kasih.</p>
        </div>

        <div class="row g-4 mb-5">
            @forelse ($guru as $g)
                <div class="col-md-6 col-lg-4 reveal">
                    <div class="leader-card">
                        <div class="avatar-initial">{{ collect(explode(' ', $g->nama_guru))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}</div>
                        <h3 class="h5 fw-bold mb-1">{{ $g->nama_guru }}</h3>
                        <span class="badge-soft">{{ $g->jabatan }}</span>
                        <p class="text-muted small mt-3 mb-0">
                            Kode guru {{ $g->kode_guru }}
                            @if ($g->tanggal_masuk)
                                · Mengabdi sejak {{ $g->tanggal_masuk->format('Y') }}
                            @endif
                        </p>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="empty-state"><p class="mb-0 fw-semibold">Data guru belum diisi.</p></div></div>
            @endforelse
        </div>

        <div class="text-center mb-4 reveal">
            <span class="eyebrow justify-content-center">Rombongan Belajar</span>
            <h2 class="section-title">Kelas-Kelas Kami</h2>
        </div>

        <div class="row g-4">
            @forelse ($kelas as $k)
                <div class="col-md-6 col-lg-4 reveal">
                    <div class="announce-item" style="border-left-color:var(--teal)">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h3 class="h5 fw-bold mb-0">Kelas {{ $k->nama_kelas }}</h3>
                            <span class="badge-amber">Kelompok {{ $k->kelompok }}</span>
                        </div>
                        <p class="text-muted mb-1">
                            <strong class="text-dark">Wali kelas:</strong> {{ $k->wali?->nama_guru ?? 'Belum ditentukan' }}
                        </p>
                        <p class="text-muted mb-0">
                            <strong class="text-dark">Kapasitas:</strong> {{ $k->kapasitas }} anak
                        </p>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="empty-state"><p class="mb-0 fw-semibold">Data kelas belum diisi.</p></div></div>
            @endforelse
        </div>

        @if ($kelas->isNotEmpty())
            <div class="panel-card mt-5 reveal">
                <h2 class="h5 fw-bold mb-3">Ringkasan Kelas</h2>
                <div class="table-responsive">
                    <table class="table table-guest mb-0 align-middle">
                        <thead>
                            <tr><th>Kelas</th><th>Kelompok</th><th>Kapasitas</th><th>Wali Kelas</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($kelas as $k)
                                <tr>
                                    <td class="fw-semibold">{{ $k->nama_kelas }}</td>
                                    <td><span class="badge-soft">{{ $k->kelompok }}</span></td>
                                    <td>{{ $k->kapasitas }} anak</td>
                                    <td>{{ $k->wali?->nama_guru ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
