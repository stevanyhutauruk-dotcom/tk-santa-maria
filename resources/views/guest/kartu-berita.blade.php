{{-- Grid kartu berita. Variabel: $berita (collection / paginator) --}}
<div class="row g-4">
    @forelse ($berita as $b)
        <div class="col-md-6 col-lg-4 reveal">
            <article class="news-card">
                <div class="news-thumb">
                    <a href="{{ route('berita.detail', $b->id_berita) }}" aria-label="Baca: {{ $b->judul }}">
                        <img src="{{ asset($b->gambar) }}" alt="{{ $b->judul }}" loading="lazy" style="object-fit:cover">
                    </a>
                    <span class="news-date">{{ $b->tanggal_terbit->locale('id')->translatedFormat('d F Y') }}</span>
                </div>
                <div class="news-body">
                    @if ($b->kategori)
                        <span><span class="badge-soft">{{ $b->kategori->nama_kategori }}</span></span>
                    @endif
                    <h3 class="news-title">
                        <a href="{{ route('berita.detail', $b->id_berita) }}">{{ $b->judul }}</a>
                    </h3>
                    <p class="news-excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($b->isi), 110) }}</p>
                    <a class="read-more" href="{{ route('berita.detail', $b->id_berita) }}">
                        Baca Selengkapnya
                        <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/></svg>
                    </a>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="empty-state">
                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H2zm1 1h10v2H3V3zm0 3h10v1H3V6zm0 2h7v1H3V8zm0 2h7v1H3v-1z"/></svg>
                <p class="mb-0 fw-semibold">Belum ada berita yang diterbitkan.</p>
                <p class="mb-0 small">Berita kegiatan sekolah akan tampil di sini.</p>
            </div>
        </div>
    @endforelse
</div>
