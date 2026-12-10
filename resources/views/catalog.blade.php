<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#173e32">
    <title>Katalog Sepatu — Sepatu Lokal Nusantara</title>
    <meta name="description" content="Jelajahi pilihan sneakers, sepatu kasual, dan sandal dari perajin lokal Nusantara.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="store-page catalog-page">
    <div class="announcement catalog-announcement"><span>♧ Gratis ongkir se-Indonesia min. Rp 350.000</span><span class="catalog-announcement-detail">Gratis ongkir ke seluruh Indonesia dengan minimal belanja Rp 350.000 • Garansi tukar ukuran 7 hari</span><span>◎ ID / IDR⌄</span></div>
    @php
        $cartCount = collect(session('cart', []))->sum('quantity');
        $favoriteSlugs = session('favorites', []);
    @endphp
    <header class="store-header catalog-header">
        <a class="store-brand" href="{{ route('home') }}"><x-brand-logo /></a>
        <nav class="store-nav"><a href="{{ route('home') }}">Beranda</a><a class="active" href="{{ route('catalog.index') }}">Katalog</a><a href="{{ route('orders.index') }}">Pesanan Saya</a><a href="{{ route('home') }}#tentang">Tentang Kami</a></nav>
        <label class="catalog-global-search"><span>⌕</span><input type="search" placeholder="Cari sepatu kulit, sneakers, boots lokal..." aria-label="Cari katalog"><kbd>⌘K</kbd></label>
        <div class="store-actions"><a class="catalog-header-icon" href="{{ route('wishlist.index') }}" aria-label="Favorit saya">♡</a><a class="cart-header-link" href="{{ route('cart.index') }}" aria-label="Keranjang belanja"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 8h16l-1.2 12H5.2L4 8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 9V6a3 3 0 0 1 6 0v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/> </svg>@if($cartCount)<b>{{ $cartCount }}</b>@endif</a><x-account-logout-button class-name="catalog-header-icon catalog-header-user" /></div>
    </header>
    <main class="catalog-main">
        <div class="catalog-breadcrumb"><a class="catalog-back-link" href="{{ route('home') }}" data-history-back>← Kembali</a><span>·</span><a href="{{ route('home') }}">⌂ Beranda</a><span>/</span><b>Katalog Produk</b></div>
        <section class="catalog-intro"><div><span class="home-kicker"><i></i> KURASI ARTISAN NUSANTARA 2025</span><h1>Koleksi Sepatu</h1><p>Temukan sepatu yang sesuai dengan gaya dan kebutuhanmu. Pilihan kreasi alas kaki terbaik karya tangan perajin lokal dengan material pilihan.</p></div><label class="catalog-search"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="8.8" cy="8.8" r="5.8" stroke="currentColor" stroke-width="1.5"/><path d="m13 13 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><input id="catalog-search" type="search" placeholder="Cari sepatu yang kamu inginkan..." aria-label="Cari produk"></label></section>
        <section class="catalog-layout">
            <aside class="catalog-sidebar"><div class="catalog-filter-panel"><div class="catalog-filter-title"><b>☷ &nbsp;Filter Koleksi</b><button id="catalog-reset" type="button">↻ Reset</button></div><h2>Kategori</h2><div class="catalog-checks"><label><input type="checkbox" value="sneakers"><span>Sneakers</span><small>{{ collect($products)->where('category','sneakers')->count() }}</small></label><label><input type="checkbox" value="kasual"><span>Casual &amp; Slip-On</span><small>{{ collect($products)->where('category','kasual')->count() }}</small></label><label><input type="checkbox" value="formal"><span>Formal &amp; Derby</span><small>{{ collect($products)->where('category','formal')->count() }}</small></label><label><input type="checkbox" value="sandal"><span>Sandal &amp; Mules</span><small>{{ collect($products)->where('category','sandal')->count() }}</small></label></div></div><div class="catalog-artisan-note"><span>✿</span><div><b>100% Karya Artisan</b><p>Dibuat menggunakan material pilihan dengan jahitan tangan ahli perajin lokal.</p></div></div></aside>
            <div class="catalog-results"><div class="catalog-result-toolbar"><span>▦ &nbsp;Menampilkan <b id="catalog-visible-count">{{ count($products) }}</b> dari <b>{{ count($products) }}</b> produk kurasi</span><label>Urutkan: <select id="catalog-sort"><option value="featured">Pilihan Perajin</option><option value="name">Nama Produk</option><option value="price-asc">Harga Terendah</option><option value="price-desc">Harga Tertinggi</option></select></label></div>
                <div class="catalog-grid catalog-grid-ref" id="catalog-grid">
                    @foreach ($products as $slug => $product)
                        @php
                            $image = match ($product['category']) {
                                'sneakers' => 'images/Kategori Sneakers.png',
                                'kasual' => 'images/Kategori Casual & Slip-on.png',
                                'formal' => 'images/Kategori Formal & Derby.png',
                                'sandal' => 'images/AB6AXuCYEFVuYnW50o4aIPMuXMytdBp8CJC61nhIjrNtPaFB0qmPbzkYT_SD4ek7Wni5FXdmSPQ_QC7FQl6u-fm4xSyk_k-eppP8_zmVQFd1D2YSX5RgWUz5N2JDZN9LdvrlQ6-usHT6C3B9hPtMFE2ntydEpX0iHM7q2C4N8dHrorRZUi9YoWzATiyo0sF2UbTW8DKZSXwyZzifwd5cWvhPHeGg.png',
                                default => 'images/Hero.png',
                            };
                            $rating = ['4.8','4.9','4.9','4.7','4.8','4.6'][$loop->index % 6];
                            $isFavorite = in_array($slug, $favoriteSlugs, true);
                        @endphp
                        <article class="catalog-card catalog-card-ref" data-category="{{ $product['category'] }}" data-name="{{ strtolower($product['name'].' '.$product['type']) }}" data-price="{{ $product['price'] }}" data-order="{{ $loop->index }}">
                            <div class="catalog-real-image"><a class="catalog-image-link" href="{{ route('products.show', $slug) }}" aria-label="Lihat {{ $product['name'] }}"><img src="{{ asset($image) }}" alt="{{ $product['name'] }}"><span class="catalog-ref-badge">{{ $product['badge'] }}</span></a>@if($isFavorite)<form class="catalog-favorite-form" method="POST" action="{{ route('wishlist.remove', $slug) }}">@csrf @method('DELETE')<button class="catalog-image-heart is-favorite" type="submit" aria-label="Hapus dari favorit">♥</button></form>@else<form class="catalog-favorite-form" method="POST" action="{{ route('wishlist.add', $slug) }}">@csrf<button class="catalog-image-heart" type="submit" aria-label="Simpan ke favorit">♡</button></form>@endif</div>
                            <div class="catalog-ref-info"><small class="catalog-ref-rating"><b>★ {{ $rating }}</b> &nbsp;({{ 24 + $loop->index * 13 }} ulasan)</small><h2>{{ $product['name'] }}</h2><p>{{ $product['description'] }}</p><div class="catalog-ref-card-foot"><span><small>Harga Pengrajin</small><strong>Rp {{ number_format($product['price'],0,',','.') }}</strong></span><a href="{{ route('products.show', $slug) }}">Lihat Detail <b>→</b></a></div></div>
                        </article>
                    @endforeach
                </div>
                <p id="catalog-empty" class="catalog-empty" hidden>Produk tidak ditemukan. Coba kata kunci atau kategori lain.</p>
            </div>
        </section>
        <section class="catalog-assurances"><div><span>↔</span><div><b>Garansi Ukuran Pas</b><p>Tukar ukuran gratis dalam 7 hari jika terasa sempit atau longgar.</p></div></div><div><span>⚒</span><div><b>Kualitas Jahitan Tangan</b><p>Konstruksi kokoh dengan material pilihan dan pengerjaan teliti.</p></div></div><div><span>▰</span><div><b>Pengiriman Cepat Aman</b><p>Pengemasan rapi untuk pengiriman ke seluruh Nusantara.</p></div></div></section>
    </main>
    <footer class="home-footer catalog-full-footer"><div class="home-footer-main"><div class="home-footer-about"><a class="store-brand" href="{{ route('home') }}"><x-brand-logo /></a><p>Kurasi mahakarya alas kaki karya pengrajin terbaik Nusantara. Menggabungkan material pilihan, konstruksi kokoh, dan estetika kontemporer berjiwa Indonesia.</p><div class="footer-social"><a href="#" aria-label="Bagikan">⌯</a><a href="#" aria-label="Instagram">◎</a><a href="#" aria-label="Pesan">▤</a></div></div><div><b>TAUTAN CEPAT</b><a href="{{ route('home') }}">Beranda</a><a href="{{ route('catalog.index') }}">Katalog Produk</a><a href="{{ route('catalog.index') }}">Promo Spesial</a><a href="{{ route('catalog.index') }}">Panduan Ukuran</a></div><div><b>BANTUAN &amp; LAYANAN</b><a href="{{ route('orders.index') }}">⌕ Lacak Pesanan</a><a href="{{ route('home') }}#tentang">Pertanyaan Umum (FAQ)</a><a href="{{ route('home') }}#tentang">Kebijakan Retur 7 Hari</a><a href="{{ route('home') }}#tentang">☎ WhatsApp Pengrajin</a></div><div class="footer-news"><b>WARTA &amp; RILIS EKSKLUSIF</b><p>Dapatkan akses lebih awal untuk drop terbatas dan cerita artisan Nusantara.</p><form action="#" onsubmit="return false"><input type="email" placeholder="Alamat email Anda..." aria-label="Alamat email"><button aria-label="Berlangganan">→</button></form><small>METODE PEMBAYARAN AMAN</small><div class="payment-tags"><span>BCA</span><span>Mandiri</span><span>BRI</span><span>QRIS</span><span>GoPay</span><span>OVO</span><span>COD</span></div></div></div><div class="home-footer-bottom"><span>© {{ date('Y') }} Sepatu Lokal Nusantara. Seluruh Hak Cipta Dilindungi. Bangga Buatan Indonesia.</span><div><a href="#">Kebijakan Privasi</a><a href="#">Syarat &amp; Ketentuan</a><a href="#">Sertifikasi Material</a></div></div></footer>
    <script>
        document.querySelectorAll('[data-history-back]').forEach(link => link.addEventListener('click', event => {
            if (!document.referrer) return;
            try {
                if (new URL(document.referrer).origin === window.location.origin) {
                    event.preventDefault();
                    window.history.back();
                }
            } catch (_) {}
        }));
        (() => {
            const grid = document.querySelector('#catalog-grid');
            const cards = [...grid.querySelectorAll('.catalog-card')];
            const search = document.querySelector('#catalog-search');
            const empty = document.querySelector('#catalog-empty');
            const count = document.querySelector('#catalog-visible-count');
            const sort = document.querySelector('#catalog-sort');
            const categoryChecks = [...document.querySelectorAll('.catalog-checks input')];
            const update = () => {
                const query = search.value.trim().toLowerCase();
                const selected = categoryChecks.filter(input => input.checked).map(input => input.value);
                const visible = cards.filter(card => (!selected.length || selected.includes(card.dataset.category)) && card.dataset.name.includes(query));
                cards.forEach(card => card.hidden = !visible.includes(card));
                visible.sort((a,b) => {
                    if (sort.value === 'name') return a.dataset.name.localeCompare(b.dataset.name);
                    if (sort.value === 'price-asc') return Number(a.dataset.price) - Number(b.dataset.price);
                    if (sort.value === 'price-desc') return Number(b.dataset.price) - Number(a.dataset.price);
                    return Number(a.dataset.order) - Number(b.dataset.order);
                }).forEach(card => grid.append(card));
                count.textContent = visible.length;
                empty.hidden = visible.length > 0;
            };
            categoryChecks.forEach(input => input.addEventListener('change', update));
            search.addEventListener('input', update);
            sort.addEventListener('change', update);
            document.querySelector('#catalog-reset').addEventListener('click', () => {
                categoryChecks.forEach(input => input.checked = false);
                search.value = '';
                sort.value = 'featured';
                update();
            });
            const globalSearch = document.querySelector('.catalog-global-search input');
            globalSearch.addEventListener('input', () => { search.value = globalSearch.value; update(); });
        })();
    </script>
    @include('components.auth-result-modal')
</body></html>
