<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173e32">
    <title>{{ $title ?? 'Masuk' }} — Sepatu Lokal Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="auth-page">
    <main class="auth-shell">
        <aside class="auth-story">
            <div class="story-grain"></div>
            <a class="brand" href="{{ route('home') }}" aria-label="Sepatu Lokal Nusantara, beranda">
                <img class="auth-site-logo" src="{{ asset('images/logo.webp') }}" alt="Sepatu Lokal Nusantara">
            </a>

            <div class="story-copy">
                <span class="eyebrow"><span></span> DIBUAT DENGAN BANGGA DI INDONESIA</span>
                <h1>Langkah awal<br>bersama karya<br><em>Nusantara.</em></h1>
                <p>Setiap langkah punya cerita. Temukan kenyamanan dan karakter dalam karya terbaik anak bangsa.</p>
                <div class="story-points">
                    <div><span class="point-icon">✳</span><span><b>Karya lokal pilihan</b><small>Dari tangan pengrajin Indonesia</small></span></div>
                    <div><span class="point-icon">↗</span><span><b>Nyaman di setiap langkah</b><small>Dirancang untuk menemani harimu</small></span></div>
                </div>
            </div>

            <div class="shoe-art" aria-hidden="true">
                <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
                <div class="art-sun"></div>
                <svg class="shoe-drawing" viewBox="0 0 620 330" fill="none">
                    <path d="M90 213c45-7 92-27 119-75l24-43c5-9 17-11 25-5l81 62c27 21 57 36 91 44l77 18c20 5 35 23 35 44v8c0 15-12 27-27 27H126c-38 0-68-30-68-68v-5c0-4 0-6 2-9 6-19 12-28 30-32Z" fill="#efe5d4" stroke="#0d2b22" stroke-width="8" stroke-linejoin="round"/>
                    <path d="m235 96 52 43 38 27m-68-82 54 46m-76-34 54 46m-74-33 54 45" stroke="#a66a3f" stroke-width="9" stroke-linecap="round"/>
                    <path d="M63 241c49 16 117 21 201 15 99-7 194-3 273 12" stroke="#bd8051" stroke-width="8" stroke-linecap="round"/>
                    <path d="M335 147c16 15 35 30 57 39m-259 34c-15 2-24 12-25 25" stroke="#345b49" stroke-width="7" stroke-linecap="round"/>
                    <circle cx="370" cy="209" r="5" fill="#bd8051"/><circle cx="397" cy="220" r="5" fill="#bd8051"/><circle cx="423" cy="227" r="5" fill="#bd8051"/>
                </svg>
                <span class="art-caption">LANGKAH KECIL, CERITA BESAR <span>— 01 / NUSANTARA</span></span>
            </div>
            <div class="story-footer"><span>© {{ date('Y') }} Sepatu Lokal Nusantara</span><span>Bangga melangkah bersama.</span></div>
        </aside>

        <section class="auth-panel">
            <div class="panel-top"><span class="mobile-brand">SLN <i>·</i> NUSANTARA</span>
                @if (request()->routeIs('register'))
                    <span>Sudah punya akun?</span> <a href="{{ route('login') }}">Masuk</a>
                @elseif (request()->routeIs('login'))
                    <span>Belum punya akun?</span> <a href="{{ route('register') }}">Daftar</a>
                @else
                    <a href="{{ route('home') }}">Kembali ke beranda</a>
                @endif
            </div>
            <div class="form-wrap">{{ $slot }}</div>
            <div class="panel-footer"><span>Dengan melanjutkan, kamu menyetujui <a href="#">Syarat &amp; Ketentuan</a> dan <a href="#">Kebijakan Privasi</a>.</span><span class="secure-note"><svg viewBox="0 0 16 16" fill="none"><path d="M4 7V5a4 4 0 0 1 8 0v2m-9 0h10v7H3V7Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg> Koneksi aman</span></div>
        </section>
    </main>
    @include('components.auth-result-modal')
</body>

</html>
