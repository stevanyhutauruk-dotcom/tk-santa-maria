@extends('layouts.guest')
@section('title', 'Data Sekolah')

@section('content')
@include('guest.partials.page-hero', [
    'judul' => 'Data Sekolah',
    'deskripsi' => 'Identitas resmi, legalitas, akreditasi, dan sarana TK Santa Maria Tarutung.',
    'crumb' => 'Data Sekolah',
])

<section class="section">
    <div class="container">
        @if ($s)
            <div class="row g-4 mb-4">
                <div class="col-lg-5 reveal">
                    <div class="photo-frame h-100">
                        <img src="{{ asset('images/gedung.jpg') }}" alt="Gedung {{ $s->nama_sekolah }}" loading="lazy">
                        <div class="photo-chip">
                            <strong>{{ $s->nama_sekolah }} Tarutung</strong>
                            <span class="text-muted">NPSN {{ $s->npsn }} · {{ $s->status }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3 h-100">
                        <div class="col-6 reveal">
                            <div class="stat-card">
                                <div>
                                    <div class="stat-num" data-count="{{ $s->siswa_laki + $s->siswa_perempuan }}">{{ $s->siswa_laki + $s->siswa_perempuan }}</div>
                                    <div class="stat-label">Peserta Didik<br>({{ $s->siswa_laki }} laki-laki, {{ $s->siswa_perempuan }} perempuan)</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 reveal">
                            <div class="stat-card">
                                <div>
                                    <div class="stat-num">{{ $s->akreditasi }}</div>
                                    <div class="stat-label">Akreditasi<br>{{ $s->tanggal_akreditasi?->locale('id')->translatedFormat('d F Y') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 reveal">
                            <div class="stat-card">
                                <div>
                                    <div class="stat-num" data-count="{{ $s->jumlah_rombel }}">{{ $s->jumlah_rombel }}</div>
                                    <div class="stat-label">Rombongan Belajar</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 reveal">
                            <div class="stat-card">
                                <div>
                                    <div class="stat-num" data-count="{{ $s->jumlah_guru }}">{{ $s->jumlah_guru }}</div>
                                    <div class="stat-label">Guru</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6 reveal">
                    <div class="panel-card h-100">
                        <span class="eyebrow">Identitas</span>
                        <h2 class="h4 fw-bold mb-3">Identitas Sekolah</h2>
                        <table class="info-table">
                            <tr><th>Nama Sekolah</th><td>{{ $s->nama_sekolah }}</td></tr>
                            <tr><th>NPSN</th><td>{{ $s->npsn }}</td></tr>
                            <tr><th>Status</th><td>{{ $s->status }}</td></tr>
                            <tr><th>Alamat</th><td>{{ $s->alamat }}</td></tr>
                            <tr><th>Kepala Sekolah</th><td>{{ $s->kepala_sekolah }}</td></tr>
                            <tr><th>Telepon</th><td>{{ $s->telepon ?? '-' }}</td></tr>
                        </table>
                    </div>
                </div>
                <div class="col-lg-6 reveal">
                    <div class="panel-card h-100">
                        <span class="eyebrow">Legalitas</span>
                        <h2 class="h4 fw-bold mb-3">Legalitas &amp; Akreditasi</h2>
                        <table class="info-table">
                            <tr><th>SK Pendirian</th><td>{{ $s->sk_pendirian ?? '-' }}</td></tr>
                            <tr><th>Tanggal Pendirian</th><td>{{ $s->tanggal_pendirian?->locale('id')->translatedFormat('d F Y') ?? '-' }}</td></tr>
                            <tr><th>SK Operasional</th><td>{{ $s->sk_operasional ?? '-' }}</td></tr>
                            <tr><th>Tanggal Operasional</th><td>{{ $s->tanggal_operasional?->locale('id')->translatedFormat('d F Y') ?? '-' }}</td></tr>
                            <tr><th>Akreditasi</th><td><span class="badge-amber">{{ $s->akreditasi }}</span></td></tr>
                            <tr><th>SK Akreditasi</th><td>{{ $s->sk_akreditasi ?? '-' }}</td></tr>
                        </table>
                    </div>
                </div>
                <div class="col-12 reveal">
                    <div class="panel-card">
                        <span class="eyebrow">Sarana</span>
                        <h2 class="h4 fw-bold mb-3">Sarana &amp; Prasarana</h2>
                        <div class="table-responsive">
                            <table class="info-table">
                                <tr><th>Luas Tanah</th><td>{{ number_format($s->luas_tanah_m2, 0, ',', '.') }} m&sup2;</td></tr>
                                <tr><th>Perpustakaan</th><td>{{ $s->jumlah_perpustakaan }} ruang</td></tr>
                                <tr><th>Daya Listrik</th><td>{{ number_format($s->daya_listrik_watt, 0, ',', '.') }} watt</td></tr>
                            </table>
                        </div>
                        <p class="small text-muted mt-3 mb-0">Sumber data: {{ $s->sumber_data }}</p>
                    </div>
                </div>
            </div>
        @else
            <div class="empty-state">
                <p class="mb-0 fw-semibold">Data sekolah belum diisi.</p>
            </div>
        @endif
    </div>
</section>
@endsection
