<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#173e32">
    <title>{{ $product['name'] }} — Sepatu Lokal Nusantara</title>
    <meta name="description" content="Lihat detail {{ $product['name'] }}, sepatu pilihan karya perajin lokal Nusantara.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="store-page product-page product-page-ref">
    @php
        $isFavorite = in_array($slug, session('favorites', []), true);
        $image = match ($product['category']) {
            'sneakers' => 'images/Kategori Sneakers.png',
            'kasual' => 'images/Kategori Casual & Slip-on.png',
            'formal' => 'images/Kategori Formal & Derby.png',
            'sandal' => 'images/AB6AXuCYEFVuYnW50o4aIPMuXMytdBp8CJC61nhIjrNtPaFB0qmPbzkYT_SD4ek7Wni5FXdmSPQ_QC7FQl6u-fm4xSyk_k-eppP8_zmVQFd1D2YSX5RgWUz5N2JDZN9LdvrlQ6-usHT6C3B9hPtMFE2ntydEpX0iHM7q2C4N8dHrorRZUi9YoWzATiyo0sF2UbTW8DKZSXwyZzifwd5cWvhPHeGg.png',
            default => 'images/Hero.png',
        };
        $relatedProducts = collect(\App\Http\Controllers\StorefrontController::products())
            ->reject(fn ($item, $itemSlug) => $itemSlug === $slug)
            ->take(4);
        $categoryName = match ($product['category']) {
            'sneakers' => 'Sneakers', 'kasual' => 'Casual & Slip-On', 'formal' => 'Formal & Derby', 'sandal' => 'Sandals & Mules', default => ucfirst($product['category']),
        };
    @endphp
    <div class="announcement product-announcement"><span>♧ Gratis ongkir se-Indonesia min. Rp 350.000</span><span class="product-announcement-detail">Gratis ongkir ke seluruh Indonesia dengan minimal belanja Rp 350.000 • Garansi tukar ukuran 7 hari</span><span>◎ ID / IDR⌄</span></div>
    @php
        $cartCount = collect(session('cart', []))->sum('quantity');
    @endphp
    <header class="store-header product-header">
        <a class="store-brand" href="{{ route('home') }}"><x-brand-logo /></a>
        <nav class="store-nav"><a href="{{ route('home') }}">Beranda</a><a class="active" href="{{ route('catalog.index') }}">Katalog</a><a href="{{ route('orders.index') }}">Pesanan Saya</a><a href="{{ route('home') }}#tentang">Tentang Kami</a></nav>
        <label class="product-global-search"><span>⌕</span><input type="search" placeholder="Cari sepatu kulit, sneakers, boots lokal..." aria-label="Cari katalog"><kbd>⌘K</kbd></label>
        <div class="store-actions"><a class="product-header-icon" href="{{ route('wishlist.index') }}" aria-label="Favorit saya">♡</a><a class="cart-header-link" href="{{ route('cart.index') }}" aria-label="Keranjang belanja"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 8h16l-1.2 12H5.2L4 8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 9V6a3 3 0 0 1 6 0v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>@if($cartCount)<b>{{ $cartCount }}</b>@endif</a><x-account-logout-button /></div>
    </header>
    <main>
        <section class="product-ref-main">
            <div class="product-ref-gallery"><div class="product-ref-photo"><img id="product-main-photo" src="{{ asset($image) }}" alt="{{ $product['name'] }}"><span class="product-photo-badge">✿ Karya Perajin</span><button class="product-zoom" type="button" aria-label="Perbesar foto">⌕</button></div><div class="product-ref-thumbnails"><button class="is-selected" type="button" data-photo="{{ asset($image) }}" aria-label="Foto utama"><img src="{{ asset($image) }}" alt=""></button><button type="button" data-photo="{{ asset($image) }}" aria-label="Tampilan detail"><img src="{{ asset($image) }}" alt=""></button><button type="button" data-photo="{{ asset($image) }}" aria-label="Detail bahan"><img src="{{ asset($image) }}" alt=""></button><button type="button" data-photo="{{ asset($image) }}" aria-label="Tampilan lainnya"><img src="{{ asset($image) }}" alt=""></button></div><div class="product-ref-assurances"><div><span>⚒</span><p><b>100% Jahit Tangan</b><small>Karya pengrajin lokal</small></p></div><div><span>♧</span><p><b>Garansi Ukuran 7 Hari</b><small>Tukar ukuran dengan mudah</small></p></div></div></div>
            <div class="product-ref-info"><div class="product-ref-kicker"><span>{{ $product['badge'] === 'TERLARIS' ? 'BEST SELLER' : 'KURASI PERAJIN' }}</span><i>•</i><small>{{ $categoryName }} Nusantara</small></div><h1>{{ $product['name'] }}</h1><div class="product-ref-rating"><span>★★★★★</span><b>4.8</b><a href="#ulasan">Lihat ulasan pelanggan</a><i></i><strong>Produk pilihan</strong></div><div class="product-ref-price">Rp {{ number_format($product['price'], 0, ',', '.') }}</div><p class="product-ref-description">{{ $product['description'] }}</p><div class="product-ref-color"><div><b>Pilihan Warna</b><span>{{ $product['color'] }}</span></div><small class="product-color-dot {{ $product['tone'] }}" title="{{ $product['color'] }}"></small></div>
                <form method="POST" action="{{ route('cart.add', $slug) }}" class="product-ref-form">@csrf<div class="product-ref-size-heading"><b>Ukuran Sepatu (EUR)</b><a href="#panduan-ukuran">▤ Panduan Ukuran</a></div><div class="size-options" role="group" aria-label="Pilih ukuran sepatu">@foreach ([38,39,40,41,42,43] as $size)<label><input type="radio" name="size" value="{{ $size }}" required><span>{{ $size }}</span></label>@endforeach</div>@error('size')<p class="form-feedback-error">{{ $message }}</p>@enderror<div class="product-ref-actions"><button class="product-ref-add" type="submit">♧ &nbsp;Tambah ke Keranjang</button><label class="product-ref-quantity">Jumlah<input type="number" name="quantity" min="1" max="10" value="1" aria-label="Jumlah produk"></label></div></form><div class="product-ref-links">@if($isFavorite)<form method="POST" action="{{ route('wishlist.remove', $slug) }}">@csrf @method('DELETE')<button type="submit" class="product-wishlist"><span>♥</span> Hapus dari Wishlist</button></form>@else<form method="POST" action="{{ route('wishlist.add', $slug) }}">@csrf<button type="submit" class="product-wishlist"><span>♡</span> Simpan ke Wishlist</button></form>@endif<button type="button" class="product-share" id="share-product">⌯ Bagikan Produk</button></div>
                <div class="product-detail-accordions"><details open><summary>▨ &nbsp;Deskripsi &amp; Karakter Material <span>⌄</span></summary><div class="product-detail-content"><p>{{ $product['description'] }}</p><ul><li>Nama: {{ $product['name'] }}</li><li>Kategori: {{ $categoryName }}</li><li>Warna: {{ $product['color'] }}</li><li>Ukuran tersedia: EU 38–43</li><li>Dibuat dengan pengerjaan teliti oleh perajin lokal.</li></ul></div></details><details id="panduan-ukuran"><summary>⚒ &nbsp;Spesifikasi Konstruksi <span>⌄</span></summary><div class="product-detail-content"><p>Material pilihan dengan jahitan rapi dan konstruksi nyaman untuk menemani aktivitas sehari-hari.</p></div></details><details><summary>▰ &nbsp;Pengiriman &amp; Asuransi <span>⌄</span></summary><div class="product-detail-content"><p>Produk dikemas dengan aman dan dikirim ke seluruh Indonesia. Gratis ongkir untuk belanja minimal Rp 350.000.</p></div></details><details><summary>↻ &nbsp;Garansi &amp; Kebijakan Retur <span>⌄</span></summary><div class="product-detail-content"><p>Tukar ukuran dapat diajukan dalam 7 hari sesuai ketentuan yang berlaku.</p></div></details></div>
            </div>
        </section>
        <section class="product-ref-reviews" id="ulasan"><div class="product-ref-section-heading"><div><span class="home-kicker">SUARA PEMBELI</span><h2>Ulasan &amp; Pengalaman Pelanggan</h2><p>Kualitas yang terasa di setiap langkah.</p></div><div class="product-ref-score"><b>4.8</b><span>★★★★★</span><small>Rating produk</small></div></div><div class="product-review-cards"><article><span>★★★★★</span><b>Kenyamanan untuk setiap langkah</b><p>Material pilihan dan konstruksi sepatu dirancang untuk penggunaan sehari-hari.</p></article><article><span>★★★★★</span><b>Karya perajin lokal</b><p>Setiap detail dikerjakan dengan teliti dan mengutamakan kualitas.</p></article><article><span>★★★★★</span><b>Gaya yang mudah dipadukan</b><p>Siluet klasik yang cocok menemani berbagai kegiatan.</p></article></div></section>
        <section class="product-ref-related"><div class="product-ref-section-heading"><div><span class="home-kicker">KURASI PILIHAN</span><h2>Produk yang Mungkin Kamu Suka</h2></div><a href="{{ route('catalog.index') }}">Lihat Koleksi Lengkap →</a></div><div class="product-related-grid">
            @foreach ($relatedProducts as $relatedSlug => $related)
                @php
                    $relatedImage = match ($related['category']) {
                        'sneakers' => 'images/Kategori Sneakers.png',
                        'kasual' => 'images/Kategori Casual & Slip-on.png',
                        'formal' => 'images/Kategori Formal & Derby.png',
                        'sandal' => 'images/AB6AXuCYEFVuYnW50o4aIPMuXMytdBp8CJC61nhIjrNtPaFB0qmPbzkYT_SD4ek7Wni5FXdmSPQ_QC7FQl6u-fm4xSyk_k-eppP8_zmVQFd1D2YSX5RgWUz5N2JDZN9LdvrlQ6-usHT6C3B9hPtMFE2ntydEpX0iHM7q2C4N8dHrorRZUi9YoWzATiyo0sF2UbTW8DKZSXwyZzifwd5cWvhPHeGg.png',
                        default => 'images/Hero.png',
                    };
                @endphp
                <a href="{{ route('products.show', $relatedSlug) }}"><div class="product-related-image"><img src="{{ asset($relatedImage) }}" alt="{{ $related['name'] }}"></div><small>{{ $related['type'] }}</small><b>{{ $related['name'] }}</b><strong>Rp {{ number_format($related['price'], 0, ',', '.') }}</strong><span>Lihat Detail →</span></a>
            @endforeach
        </div></section>
    </main>
    <footer class="home-footer product-full-footer"><div class="home-footer-main"><div class="home-footer-about"><a class="store-brand" href="{{ route('home') }}"><x-brand-logo /></a><p>Kurasi mahakarya alas kaki karya pengrajin terbaik Nusantara. Menggabungkan material pilihan, konstruksi kokoh, dan estetika kontemporer berjiwa Indonesia.</p><div class="footer-social"><a href="#" aria-label="Bagikan">⌯</a><a href="#" aria-label="Instagram">◎</a><a href="#" aria-label="Pesan">▤</a></div></div><div><b>TAUTAN CEPAT</b><a href="{{ route('home') }}">Beranda</a><a href="{{ route('catalog.index') }}">Katalog Produk</a><a href="{{ route('catalog.index') }}">Promo Spesial</a><a href="{{ route('catalog.index') }}">Panduan Ukuran</a></div><div><b>BANTUAN &amp; LAYANAN</b><a href="{{ route('orders.index') }}">⌕ Lacak Pesanan</a><a href="{{ route('home') }}#tentang">Pertanyaan Umum (FAQ)</a><a href="{{ route('home') }}#tentang">Kebijakan Retur 7 Hari</a><a href="{{ route('home') }}#tentang">☎ WhatsApp Pengrajin</a></div><div class="footer-news"><b>WARTA &amp; RILIS EKSKLUSIF</b><p>Dapatkan akses lebih awal untuk drop terbatas dan cerita artisan Nusantara.</p><form action="#" onsubmit="return false"><input type="email" placeholder="Alamat email Anda..." aria-label="Alamat email"><button aria-label="Berlangganan">→</button></form><small>METODE PEMBAYARAN AMAN</small><div class="payment-tags"><span>BCA</span><span>Mandiri</span><span>BRI</span><span>QRIS</span><span>GoPay</span><span>OVO</span><span>COD</span></div></div></div><div class="home-footer-bottom"><span>© {{ date('Y') }} Sepatu Lokal Nusantara. Seluruh Hak Cipta Dilindungi. Bangga Buatan Indonesia.</span><div><a href="#">Kebijakan Privasi</a><a href="#">Syarat &amp; Ketentuan</a><a href="#">Sertifikasi Material</a></div></div></footer>
    <script>
        document.querySelectorAll('.product-ref-thumbnails button').forEach(thumb => thumb.addEventListener('click', () => {
            document.querySelector('.product-ref-thumbnails .is-selected')?.classList.remove('is-selected');
            thumb.classList.add('is-selected');
            document.querySelector('#product-main-photo').src = thumb.dataset.photo;
        }));
        document.querySelector('#share-product').addEventListener('click', async () => {
            if (navigator.share) await navigator.share({ title: document.title, url: location.href });
            else if (navigator.clipboard) { await navigator.clipboard.writeText(location.href); alert('Tautan produk disalin.'); }
        });
    </script>
    @include('components.auth-result-modal')
</body></html>
