<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — TK Santa Maria Tarutung</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-tk.svg') }}">
    <link href="{{ asset('vendor/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>
<div class="login-shell">
    {{-- Sisi kiri: identitas & foto sekolah --}}
    <section class="login-visual">
        <a class="brand text-white" href="{{ route('beranda') }}">
            <img src="{{ asset('images/logo-tk.svg') }}" alt="Logo TK Santa Maria Tarutung">
            <span>
                <span class="d-block fw-bold font-heading text-white" style="font-size:1.1rem;line-height:1.2">TK Santa Maria</span>
                <span style="color:#B9CCE6;font-size:.82rem">Tarutung · Tapanuli Utara</span>
            </span>
        </a>

        <div>
            <span class="badge rounded-pill mb-3" style="background:rgba(245,158,11,.2);color:#FFE9BC;border:1px solid rgba(245,158,11,.5);font-weight:700">
                Panel Admin Sekolah
            </span>
            <h2>Kelola Website Sekolah<br>dengan Mudah &amp; Aman</h2>
            <p class="mt-3 mb-0">
                Perbarui profil, berita kegiatan, pengumuman resmi, galeri foto,
                dan kontak sekolah dari satu tempat.
            </p>
        </div>

        <p class="mb-0 small" style="color:#8FA8C8">
            &copy; {{ date('Y') }} TK Santa Maria Tarutung &middot; Belajar · Bermain · Bertumbuh dalam Kasih
        </p>
    </section>

    {{-- Sisi kanan: form login --}}
    <section class="login-panel">
        <div class="login-box">
            <div class="logo-mobile">
                <img src="{{ asset('images/logo-tk.svg') }}" alt="Logo TK Santa Maria Tarutung">
            </div>

            <h1 class="fw-bold mb-1" style="font-size:1.7rem">Selamat Datang</h1>
            <p class="text-muted mb-4">Masuk dengan akun administrator untuk mengelola website sekolah.</p>

            @error('username')
                <div class="alert alert-danger d-flex align-items-center gap-2" role="alert" style="border-radius:12px">
                    <svg width="19" height="19" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 16A8 8 0 1 1 8 0a8 8 0 0 1 0 16zm-.93-9.412-1 4.992c-.07.34.029.533.304.533h1.382c.275 0 .374-.193.304-.533l-1-4.992c-.07-.34-.352-.533-.59-.533-.238 0-.54.193-.59.533zM8 13a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/></svg>
                    <span class="fw-semibold">{{ $message }}</span>
                </div>
            @enderror

            <form method="post" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <div class="input-icon">
                        <svg class="lead" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/></svg>
                        <input class="form-control @error('username') is-invalid @enderror" id="username" name="username"
                               value="{{ old('username') }}" placeholder="Masukkan username" autocomplete="username" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-icon">
                        <svg class="lead" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/></svg>
                        <input class="form-control" type="password" id="password" name="password"
                               placeholder="Masukkan password" autocomplete="current-password" required>
                        <button class="toggle-pass" type="button" id="togglePassword" aria-label="Tampilkan password">
                            <svg class="icon-eye" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                            <svg class="icon-eye-off d-none" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M13.359 11.238A8.697 8.697 0 0 1 8 13.5c-1.898 0-3.616-.758-4.859-1.738l-2.646 2.646a.5.5 0 0 1-.708-.708l1.868-1.868C.653 10.644 0 8 0 8a8.697 8.697 0 0 1 2.641-2.238l-.341-.341a.5.5 0 1 1 .708-.708l10.5 10.5a.5.5 0 1 1-.708.708l-1.441-1.683zM8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login-submit">Masuk ke Panel Admin</button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('beranda') }}" class="fw-bold" style="color:var(--navy)">
                    &larr; Kembali ke Beranda Website
                </a>
            </div>
        </div>
    </section>
</div>

<script src="{{ asset('vendor/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
