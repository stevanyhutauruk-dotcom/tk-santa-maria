@extends('layouts.admin')
@section('title', ($item->exists ? 'Ubah ' : 'Tambah ').$judul)

@section('content')
@php
    $hintsProfil = [
        'profil' => 'Bagian Profil Umum: tampil pada tab Profil Umum dan ringkasan sambutan beranda. Gambar dipakai sebagai foto profil sekolah.',
        'sejarah' => 'Bagian Sejarah: tampil pada tab Sejarah sebagai garis waktu perjalanan sekolah.',
        'visi_misi' => 'Bagian Visi & Misi: tulis dengan format "Visi: ..." lalu baris baru "Misi: (1) ... (2) ... (3) ..." agar tampil sebagai kartu visi dan daftar misi.',
        'struktur' => 'Bagian Struktur Organisasi: jelaskan alur kepemimpinan (Yayasan, Kepala Sekolah, Guru, Tata Usaha). Gambar bagan boleh diunggah.',
        'tugas' => 'Bagian Tugas & Tanggung Jawab: pisahkan tiap tugas dengan titik koma (;) agar tampil sebagai accordion.',
        'lainnya' => 'Bagian Lainnya: tampil sebagai kartu tambahan di bawah tab halaman Profil.',
    ];
    $petunjukFile = [
        'berita' => 'Gambar wajib. Format JPG, PNG, atau WebP, maks. 2 MB. Pratinjau tampil otomatis setelah memilih gambar.',
        'galeri' => 'Foto wajib. Format JPG, PNG, atau WebP, maks. 2 MB. Pratinjau tampil otomatis setelah memilih foto.',
        'profil' => 'Gambar opsional. Format JPG, PNG, atau WebP, maks. 2 MB.',
        'pengumuman' => 'File lampiran wajib. Format PDF, Word (DOC/DOCX), atau Excel (XLS/XLSX), maks. 2 MB.',
        'ppdb' => 'Brosur/formulir opsional. Format PDF, Word (DOC/DOCX), atau Excel (XLS/XLSX), maks. 2 MB.',
    ][$route] ?? 'Maks. 2 MB.';
    $acceptFile = in_array($route, ['pengumuman', 'ppdb']) ? '.pdf,.doc,.docx,.xls,.xlsx' : 'image/jpeg,image/png,image/webp';
@endphp

<div class="mb-4">
    <a href="{{ route("admin.$route.index") }}" class="fw-bold" style="color:var(--amber-2)">&larr; Kembali ke {{ $judul }}</a>
    <h2 class="h4 fw-bold mt-2 mb-1">{{ $item->exists ? 'Ubah' : 'Tambah' }} {{ $judul }}</h2>
    <p class="text-muted mb-0">
        {{ $item->exists ? 'Perbarui data di bawah ini, lalu simpan perubahan.' : 'Isi formulir di bawah ini untuk menambah data baru.' }}
    </p>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:14px">
        <strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <form method="post" enctype="multipart/form-data" class="form-card" novalidate
              action="{{ $item->exists ? route("admin.$route.update", $item->getKey()) : route("admin.$route.store") }}">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            <div class="row g-3">
                @foreach ($fields as $nama => $f)
                    @php($nilai = old($nama, $item->$nama instanceof \DateTimeInterface ? $item->$nama->format('Y-m-d') : $item->$nama))
                    <div class="{{ in_array($f['type'], ['textarea', 'file']) || $nama === 'judul' || $nama === 'alamat' || $nama === 'nilai' ? 'col-12' : 'col-md-6' }}">
                        <label class="form-label" for="{{ $nama }}">{{ $f['label'] }}</label>

                        @if ($f['type'] === 'textarea')
                            <textarea class="form-control @error($nama) is-invalid @enderror" rows="7" id="{{ $nama }}"
                                      name="{{ $nama }}" data-count="count-{{ $nama }}">{{ $nilai }}</textarea>
                            <div class="char-count" id="count-{{ $nama }}"></div>
                        @elseif ($f['type'] === 'select')
                            <select class="form-select @error($nama) is-invalid @enderror" id="{{ $nama }}" name="{{ $nama }}">
                                @foreach ($f['options'] as $k => $v)
                                    <option value="{{ $k }}" @selected((string) $nilai === (string) $k)>{{ $v }}</option>
                                @endforeach
                            </select>
                            @if ($route === 'profil' && $nama === 'jenis')
                                <div class="info-note mt-3" id="jenisHint" data-hints='@json($hintsProfil)'></div>
                            @endif
                        @elseif ($f['type'] === 'file')
                            <div class="upload-box">
                                @if ($item->$nama && $route !== 'pengumuman')
                                    <img class="preview" id="preview-{{ $nama }}" src="{{ asset($item->$nama) }}" alt="Gambar saat ini">
                                @else
                                    <img class="preview d-none" id="preview-{{ $nama }}" src="" alt="Pratinjau gambar">
                                @endif
                                <input class="form-control @error($nama) is-invalid @enderror" type="file" id="{{ $nama }}"
                                       name="{{ $nama }}" accept="{{ $acceptFile }}"
                                       data-preview="preview-{{ $nama }}">
                                <div class="form-hint mt-2" id="preview-{{ $nama }}-name">{{ $petunjukFile }}</div>
                                @if ($item->$nama)
                                    <div class="mt-3">
                                        <a class="old-file" href="{{ asset($item->$nama) }}" target="_blank" rel="noopener">
                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4 0h5.5L13 3.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2z"/></svg>
                                            File lama: {{ basename($item->$nama) }}
                                            @if (!empty($item->ukuran_file_kb)) ({{ $item->ukuran_file_kb }} KB) @endif
                                        </a>
                                        <div class="form-hint mt-2">Kosongkan pilihan file jika tidak ingin mengganti file lama.</div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <input class="form-control @error($nama) is-invalid @enderror" type="{{ $f['type'] }}"
                                   id="{{ $nama }}" name="{{ $nama }}" value="{{ $nilai }}"
                                   @if ($f['type'] === 'number') min="0" @endif>
                        @endif

                        @error($nama)
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach
            </div>

            <hr class="my-4">
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-amber px-4">
                    {{ $item->exists ? 'Simpan Perubahan' : 'Simpan Data' }}
                </button>
                <a class="btn btn-soft" href="{{ route("admin.$route.index") }}">Batal</a>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card-admin" style="position:sticky;top:92px">
            <h3 class="h6 fw-bold mb-3">Panduan Singkat</h3>
            @if ($route === 'profil')
                <ul class="text-muted mb-0 ps-3">
                    <li class="mb-2">Pilih <strong>Jenis</strong> sesuai bagian halaman Profil: Profil Umum, Sejarah, Visi &amp; Misi, Struktur Organisasi, atau Tugas &amp; Tanggung Jawab.</li>
                    <li class="mb-2">Judul harus unik, tidak boleh sama dengan data profil lain.</li>
                    <li>Gambar bersifat opsional.</li>
                </ul>
            @elseif ($route === 'berita')
                <ul class="text-muted mb-0 ps-3">
                    <li class="mb-2">Gambar <strong>wajib</strong> diisi saat menambah berita.</li>
                    <li class="mb-2">Status <strong>Terbit</strong> tampil di website; <strong>Draf</strong> hanya tersimpan di panel admin.</li>
                    <li>Pratinjau gambar tampil otomatis setelah memilih file.</li>
                </ul>
            @elseif ($route === 'pengumuman')
                <ul class="text-muted mb-0 ps-3">
                    <li class="mb-2">File lampiran <strong>wajib</strong>: PDF, Word, atau Excel, maks. 2 MB.</li>
                    <li class="mb-2">Tanggal selesai tidak boleh sebelum tanggal mulai.</li>
                    <li>Pengumuman tampil menonjol di beranda selama masa berlakunya.</li>
                </ul>
            @elseif ($route === 'galeri')
                <ul class="text-muted mb-0 ps-3">
                    <li class="mb-2">Pilih kegiatan (album) terlebih dahulu; album dibuat di menu <strong>Kegiatan (Album)</strong>.</li>
                    <li>Foto tampil pada grid Galeri website beserta keterangannya.</li>
                </ul>
            @elseif ($route === 'kontak')
                <ul class="text-muted mb-0 ps-3">
                    <li class="mb-2"><strong>Jenis</strong> menentukan ikon dan posisi tampil kontak.</li>
                    <li class="mb-2"><strong>Label</strong> contoh: Alamat Sekolah, WhatsApp PPDB, Email Sekolah.</li>
                    <li><strong>Urutan Tampil</strong> yang lebih kecil tampil lebih dulu.</li>
                </ul>
            @elseif ($route === 'ppdb')
                <ul class="text-muted mb-0 ps-3">
                    <li class="mb-2">Satu data untuk satu <strong>gelombang</strong> pada satu tahun ajaran.</li>
                    <li class="mb-2">Tulis <strong>syarat</strong> satu per baris agar tampil sebagai daftar di website.</li>
                    <li>Status tampil otomatis: Segera Dibuka sebelum tanggal mulai, Ditutup setelah tanggal selesai atau bila status dipilih Ditutup.</li>
                </ul>
            @else
                <p class="text-muted mb-0">Isi semua kolom dengan benar. Kolom yang salah akan ditandai merah beserta pesan kesalahannya.</p>
            @endif
        </div>
    </div>
</div>
@endsection
