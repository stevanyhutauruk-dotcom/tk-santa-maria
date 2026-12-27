@extends('layouts.guest')
@section('title', 'Kontak')

@section('content')
@include('guest.partials.page-hero', [
    'judul' => 'Hubungi Kami',
    'deskripsi' => 'Kantor TK Santa Maria Tarutung siap membantu informasi pendaftaran dan kegiatan sekolah.',
    'crumb' => 'Kontak',
])

@php
    $ikonKontak = [
        'alamat' => '<path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>',
        'telepon' => '<path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.215-.45 1.85A12.03 12.03 0 0 0 8.662 12.45c.635.211 1.366.033 1.85-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-1.143.57a1 1 0 0 1-.95-.216A10.04 10.04 0 0 1 3.67 4.53a1 1 0 0 1-.216-.95l.57-1.143a.678.678 0 0 0-.122-.58L3.654 1.328z"/>',
        'email' => '<path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2z"/>',
        'media_sosial' => '<path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/><path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>',
    ];
    $alamatPeta = $kontak->firstWhere('jenis', 'alamat')?->nilai
        ?? $sekolah?->alamat
        ?? 'Jl. D.I. Panjaitan, Partali Toruan, Tarutung, Tapanuli Utara';
    $teleponUtama = $kontak->firstWhere('jenis', 'telepon')?->nilai ?? $sekolah?->telepon;
    $waDigits = preg_replace('/\D+/', '', (string) $teleponUtama);
    $waLink = $waDigits ? 'https://wa.me/'.(str_starts_with($waDigits, '0') ? '62'.substr($waDigits, 1) : $waDigits) : null;
@endphp

<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5 reveal">
                <div class="contact-card">
                    <span class="eyebrow">Kontak Resmi</span>
                    <h2 class="h4 fw-bold mb-2">TK Santa Maria Tarutung</h2>
                    <p class="text-muted">Data kontak berikut dikelola langsung oleh admin sekolah melalui panel admin.</p>

                    @forelse ($kontak as $k)
                        <div class="contact-row">
                            <div class="contact-icon">
                                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">{!! $ikonKontak[$k->jenis] ?? $ikonKontak['media_sosial'] !!}</svg>
                            </div>
                            <div>
                                <small>{{ $k->label }}</small>
                                @if ($k->jenis === 'email')
                                    <strong><a href="mailto:{{ $k->nilai }}">{{ $k->nilai }}</a></strong>
                                @elseif ($k->jenis === 'telepon')
                                    @php $digit = preg_replace('/\D+/', '', $k->nilai); @endphp
                                    <strong><a href="https://wa.me/{{ str_starts_with($digit, '0') ? '62'.substr($digit, 1) : $digit }}" target="_blank" rel="noopener">{{ $k->nilai }}</a></strong>
                                @else
                                    <strong>{{ $k->nilai }}</strong>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Data kontak belum diisi.</p>
                    @endforelse

                    <div class="contact-row">
                        <div class="contact-icon">
                            <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 16A8 8 0 1 1 8 0a8 8 0 0 1 0 16zm.5-13.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8.5 8.71V2.5z"/></svg>
                        </div>
                        <div>
                            <small>Jam Operasional</small>
                            <strong>Senin–Jumat · 07.30–12.00 WIB</strong>
                        </div>
                    </div>

                    @if ($waLink)
                        <a class="btn btn-cta w-100 mt-4" href="{{ $waLink }}" target="_blank" rel="noopener">
                            Chat WhatsApp Sekolah
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-lg-7 reveal">
                <iframe class="map-frame" title="Peta lokasi TK Santa Maria Tarutung" loading="lazy"
                        src="https://www.google.com/maps?q={{ urlencode('TK Santa Maria Tarutung '.$alamatPeta) }}&output=embed"
                        allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                <p class="text-muted small mt-3 mb-0">
                    Lokasi: {{ $alamatPeta }}.
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode('TK Santa Maria Tarutung '.$alamatPeta) }}"
                       target="_blank" rel="noopener" class="fw-bold">Buka di Google Maps &rarr;</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
