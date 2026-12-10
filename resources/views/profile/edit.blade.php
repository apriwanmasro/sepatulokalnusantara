<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173e32">
    <title>Profil Saya — Sepatu Lokal Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="store-page profile-page">
    @include('components.storefront-header')

    <main class="profile-main">
        <div class="profile-breadcrumb"><a href="{{ route('home') }}">Beranda</a><span>/</span><b>Profil Saya</b></div>
        <header class="profile-heading">
            <div><span class="profile-kicker">AKUN SAYA</span><h1>Pengaturan Profil</h1><p>Kelola informasi pribadi dan keamanan akunmu.</p></div>
            <a class="profile-orders-link" href="{{ route('orders.index') }}">Lihat pesanan <span>→</span></a>
        </header>

        <div class="profile-content">
            <aside class="profile-summary">
                <div class="profile-summary-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <span class="profile-summary-label">AKUN AKTIF</span>
                <h2>{{ Auth::user()->name }}</h2>
                <p>{{ Auth::user()->email }}</p>
                <div class="profile-summary-divider"></div>
                <a href="#informasi-akun">Informasi akun <span>↗</span></a>
                <a href="#keamanan-akun">Keamanan akun <span>↗</span></a>
                <a href="{{ route('orders.index') }}">Pesanan saya <span>→</span></a>
            </aside>

            <div class="profile-settings">
                <section id="informasi-akun" class="profile-panel">
                    @include('profile.partials.update-profile-information-form')
                </section>
                <section id="keamanan-akun" class="profile-panel">
                    @include('profile.partials.update-password-form')
                </section>
                <section class="profile-panel profile-danger-panel">
                    @include('profile.partials.delete-user-form')
                </section>
                <section x-data="{ confirmLogout: false }" class="profile-panel profile-logout-panel">
                    <div class="profile-logout-copy"><span class="profile-panel-eyebrow">SESI AKUN</span><h2>Keluar dari akun</h2><p>Akhiri sesi akunmu di perangkat ini. Kamu bisa masuk kembali kapan saja.</p></div>
                    <button type="button" @click="confirmLogout = true" class="profile-logout-button">Keluar <span>↗</span></button>

                    <div x-cloak x-show="confirmLogout" x-transition.opacity class="profile-modal-backdrop" role="presentation" @click.self="confirmLogout = false" @keydown.escape.window="confirmLogout = false">
                        <section x-show="confirmLogout" x-transition role="dialog" aria-modal="true" aria-labelledby="logout-confirm-title" class="profile-confirm-modal">
                            <span class="profile-modal-icon" aria-hidden="true">↗</span>
                            <span class="profile-panel-eyebrow">KONFIRMASI</span>
                            <h2 id="logout-confirm-title">Yakin ingin keluar?</h2>
                            <p>Sesi akun {{ Auth::user()->name }} akan diakhiri. Kamu perlu masuk kembali untuk mengakses akunmu.</p>
                            <div class="profile-modal-actions">
                                <button type="button" @click="confirmLogout = false" class="profile-modal-cancel">Batal</button>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="profile-modal-confirm">Ya, keluar</button>
                                </form>
                            </div>
                        </section>
                    </div>
                </section>
            </div>
        </div>
    </main>

    @include('components.store-footer')
    @include('components.auth-result-modal')
</body>
</html>
