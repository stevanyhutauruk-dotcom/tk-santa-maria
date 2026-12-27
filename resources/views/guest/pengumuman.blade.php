@extends('layouts.guest')
@section('title', 'Pengumuman')

@section('content')
@include('guest.partials.page-hero', [
    'judul' => 'Pengumuman Resmi',
    'deskripsi' => 'Informasi resmi sekolah untuk orang tua dan masyarakat, lengkap dengan berkas lampiran yang dapat diunduh.',
    'crumb' => 'Pengumuman',
])

<section class="section">
    <div class="container">
        <div class="row g-4">
            @forelse ($pengumuman as $p)
                <div class="col-lg-6">
                    @include('guest.partials.kartu-pengumuman', ['p' => $p])
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4 0h5.5L13 3.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2z"/></svg>
                        <p class="mb-0 fw-semibold">Belum ada pengumuman.</p>
                        <p class="mb-0 small">Pengumuman resmi sekolah akan tampil di sini.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $pengumuman->links() }}
        </div>
    </div>
</section>
@endsection
