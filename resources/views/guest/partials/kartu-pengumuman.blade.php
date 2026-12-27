{{-- Kartu satu pengumuman. Variabel: $p (Pengumuman), $ringkas (bool, opsional) --}}
@php
    $ekstensi = strtoupper(pathinfo($p->file_lampiran, PATHINFO_EXTENSION) ?: 'FILE');
    $kelasFile = $ekstensi === 'PDF' ? '' : (in_array($ekstensi, ['DOC', 'DOCX']) ? 'docx' : 'other');
    $berlaku = now()->between($p->tanggal_mulai->startOfDay(), $p->tanggal_selesai->endOfDay());
@endphp
<article class="announce-item reveal">
    <div class="d-flex gap-3">
        <div class="announce-icon">
            <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4 0h5.5L13 3.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2zm5 1.5V4h2.5L9 1.5zM4 14.5h7a.5.5 0 0 0 .5-.5V5H8.5a1 1 0 0 1-1-1V1.5H4a.5.5 0 0 0-.5.5v12a.5.5 0 0 0 .5.5z"/></svg>
        </div>
        <div class="flex-grow-1">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="file-badge {{ $kelasFile }}">{{ $ekstensi }}</span>
                @if ($berlaku)
                    <span class="badge-soft">Sedang Berlaku</span>
                @else
                    <span class="badge-soft" style="background:#EEF2F7;color:#64748B">Arsip</span>
                @endif
                <small class="text-muted">
                    {{ $p->tanggal_mulai->locale('id')->translatedFormat('d F Y') }}
                    s.d. {{ $p->tanggal_selesai->locale('id')->translatedFormat('d F Y') }}
                </small>
            </div>
            <h3 class="h5 fw-bold mb-1" style="color:var(--navy)">{{ $p->judul }}</h3>
            <p class="text-muted mb-3" style="font-size:.95rem">
                @if (!empty($ringkas))
                    {{ \Illuminate\Support\Str::limit(strip_tags($p->isi), 120) }}
                @else
                    {!! nl2br(e($p->isi)) !!}
                @endif
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-navy btn-sm" href="{{ asset($p->file_lampiran) }}" target="_blank" rel="noopener">
                    Lihat File
                </a>
                <a class="btn btn-outline-navy btn-sm" href="{{ asset($p->file_lampiran) }}" download>
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="vertical-align:-2px"><path d="M7.5 1a.5.5 0 0 1 .5.5v8.793l2.146-2.147a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-3-3a.5.5 0 1 1 .708-.708L7 10.293V1.5A.5.5 0 0 1 7.5 1zM2 13.5a.5.5 0 0 1 .5.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 1 1 0v1.5z"/></svg>
                    Unduh Lampiran ({{ number_format($p->ukuran_file_kb, 0, ',', '.') }} KB)
                </a>
            </div>
        </div>
    </div>
</article>
