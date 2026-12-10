<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173e32">
    <meta name="description" content="Temukan sepatu lokal Nusantara pilihan yang dibuat dengan teliti oleh pengrajin Indonesia.">
    <title>Sepatu Lokal Nusantara — Langkah Lokal, Gaya Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="store-page home-page">
    <div class="announcement"><span>♧ Gratis ongkir se-Indonesia min. Rp 350.000</span><span class="announcement-detail">Gratis ongkir ke seluruh Indonesia dengan minimal belanja Rp 350.000 • Garansi tukar ukuran 7 hari</span><span class="announcement-region">◎ ID / IDR⌄</span></div>
    <header class="store-header home-header">
        <a class="store-brand" href="{{ route('home') }}"><x-brand-logo /></a>
        <nav class="store-nav"><a class="active" href="{{ route('home') }}">Beranda</a><a href="{{ route('catalog.index') }}">Katalog</a>@auth<a href="{{ route('orders.index') }}">Pesanan Saya</a>@endauth<a href="#tentang">Tentang Kami</a></nav>
        <div class="home-header-search"><span aria-hidden="true">⌕</span><input type="search" placeholder="Cari sepatu kulit, sneakers, boots lokal..." aria-label="Cari produk"><kbd>⌘K</kbd></div>
        <div class="store-actions">
            @auth
            @php($cartCount = collect(session('cart', []))->sum('quantity'))
            <a class="home-icon-link" href="{{ route('wishlist.index') }}" aria-label="Favorit saya">♡</a>
            <a class="cart-header-link" href="{{ route('cart.index') }}" aria-label="Keranjang belanja"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 8h16l-1.2 12H5.2L4 8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 9V6a3 3 0 0 1 6 0v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>@if ($cartCount)<b>{{ $cartCount }}</b>@endif</a>
            <x-account-logout-button class-name="home-icon-link home-user-icon" />
            @else
            <a class="home-icon-link" href="{{ route('login') }}" aria-label="Masuk untuk melihat favorit">♡</a><a class="home-icon-link" href="{{ route('login') }}" aria-label="Keranjang">♧</a><a class="home-icon-link home-user-icon" href="{{ route('login') }}" aria-label="Masuk">♙</a>
            @endauth
        </div>
    </header>

    <main>
        <section class="home-hero">
            <div class="hero-copy"><span class="home-kicker"><i></i> KOLEKSI KURASI NUSANTARA 2025</span>
                <h1>Langkah Lokal,<br><em>Gaya Nusantara.</em></h1>
                <p>Temukan sepatu lokal berkualitas yang dirancang dengan ketelitian perajin terbaik untuk menemani setiap langkahmu. Dari siluet kanvas kasual hingga kulit lokal yang abadi.</p>
                <div class="hero-buttons"><a class="store-button" href="{{ route('catalog.index') }}">Lihat Koleksi <span>→</span></a><a class="home-secondary-button" href="{{ route('catalog.index') }}">Jelajahi Produk</a></div>
                <div class="hero-benefits"><span><b>♧</b> 100% Asli Perajin</span><span><b>↻</b> Tukar 7 Hari</span><span><b>▰</b> Bebas Ongkir</span></div>
            </div>
            <div class="hero-visual"><img src="{{ asset('images/Hero.png') }}" alt="Sepatu kulit dan sneakers karya pengrajin lokal"><a class="hero-feature-card" href="{{ route('catalog.index') }}"><span><b>DROP MINGGUAN</b><strong>Arunika Canvas &amp; Derby Nusantara</strong><small>Konstruksi vulcanized &amp; kulit pilihan</small></span><i>↗</i></a></div>
        </section>

        <section class="home-categories">
            <div class="section-heading"><div><span class="home-kicker">EKSPLORASI KURASI</span><h2>Temukan Gaya Favoritmu</h2></div><p>Dari aktivitas santai perkotaan hingga kebutuhan formal yang berwibawa, dipadukan material lokal berkualitas.</p></div>
            <div class="category-grid">
                <a class="category-card" href="{{ route('catalog.index') }}"><img src="{{ asset('images/Kategori Sneakers.png') }}" alt="Sneakers kanvas hijau dan krem"><span><b>Sneakers</b><i>→</i></span><small>32 Model Tersedia <em>Populer</em></small></a>
                <a class="category-card" href="{{ route('catalog.index') }}"><img src="{{ asset('images/Kategori Casual & Slip-on.png') }}" alt="Sepatu casual slip-on warna terracotta"><span><b>Casual &amp; Slip-On</b><i>→</i></span><small>18 Model Nyaman <em>Favorit</em></small></a>
                <a class="category-card" href="{{ route('catalog.index') }}"><img src="{{ asset('images/Kategori Formal & Derby.png') }}" alt="Sepatu formal derby kulit hitam"><span><b>Formal &amp; Derby</b><i>→</i></span><small>14 Model Klasik <em>Kulit Asli</em></small></a>
                <a class="category-card" href="{{ route('catalog.index') }}"><img src="{{ asset('images/AB6AXuCYEFVuYnW50o4aIPMuXMytdBp8CJC61nhIjrNtPaFB0qmPbzkYT_SD4ek7Wni5FXdmSPQ_QC7FQl6u-fm4xSyk_k-eppP8_zmVQFd1D2YSX5RgWUz5N2JDZN9LdvrlQ6-usHT6C3B9hPtMFE2ntydEpX0iHM7q2C4N8dHrorRZUi9YoWzATiyo0sF2UbTW8DKZSXwyZzifwd5cWvhPHeGg.png') }}" alt="Pilihan warna sandal mule"><span><b>Sandals &amp; Mules</b><i>→</i></span><small>12 Model Santai <em class="warm-tag">Musim Panas</em></small></a>
            </div>
        </section>

        <section class="home-collection">
            <div class="section-heading"><div><span class="home-kicker collection-kicker">✺ KURASI MINGGUAN</span><h2>Koleksi Pilihan</h2><p>Karya pilihan minggu ini dari sentra perajin Bandung, Yogyakarta, dan Sidoarjo.</p></div><a class="text-link" href="{{ route('catalog.index') }}">Lihat Semua Koleksi (48) <span>→</span></a></div>
            <div class="featured-grid">
                @foreach ([['Arunika Classic Sneakers','Kanvas Alami • Sol Karet Mentah','Rp 389.000','images/Kategori Sneakers.png','Best Seller','4.8','124 ulasan'],['Karya Terracotta Slip-On','Kulit Sapi Nabati • Insole Busa','Rp 425.000','images/Kategori Casual & Slip-on.png','New Drop','4.9','88 ulasan'],['Welden Heritage Derby','Goodyear Welted • Burnished Leather','Rp 589.000','images/Kategori Formal & Derby.png','Handcrafted','4.9','64 ulasan'],['Sandal Pria Slip On Mules','Slip-on santai dengan kanvas pilihan','Rp 200.000','images/AB6AXuCYEFVuYnW50o4aIPMuXMytdBp8CJC61nhIjrNtPaFB0qmPbzkYT_SD4ek7Wni5FXdmSPQ_QC7FQl6u-fm4xSyk_k-eppP8_zmVQFd1D2YSX5RgWUz5N2JDZN9LdvrlQ6-usHT6C3B9hPtMFE2ntydEpX0iHM7q2C4N8dHrorRZUi9YoWzATiyo0sF2UbTW8DKZSXwyZzifwd5cWvhPHeGg.png','Artisan Batch','4.6','79 ulasan']] as [$name,$type,$price,$image,$badge,$rating,$reviews])
                <a class="home-product-card" href="{{ route('catalog.index') }}"><div class="home-product-image"><img src="{{ asset($image) }}" alt="{{ $name }}"><span class="home-product-badge">{{ $badge }}</span><span class="home-product-heart">♡</span></div><div class="home-product-info"><small><b>★ {{ $rating }}</b> ({{ $reviews }})</small><h3>{{ $name }}</h3><p>{{ $type }}</p><div><strong>{{ $price }}</strong><span>Lihat Detail</span></div></div></a>
                @endforeach
            </div>
        </section>

        <section class="home-promo"><div><span>VOUCHER SAMBUTAN PENGGUNA BARU</span><h2>Produk Lokal, Kualitas Maksimal.</h2><p>Dibuat dengan konstruksi vulcanized &amp; goodyear welted berstandar tinggi. Dapatkan potongan langsung <b>Rp 50.000</b> untuk pembelian pertama Anda.</p><small><strong>KODE: SLN50</strong> Gunakan saat checkout di keranjang</small></div><a href="{{ route('catalog.index') }}">Belanja Sekarang&nbsp; ↗</a></section>

        <section class="home-story" id="tentang"><div class="story-photo"><img src="{{ asset('images/Hero.png') }}" alt="Karya sepatu buatan pengrajin lokal"><span>Dirancang dengan teliti, dibuat dengan hati.</span></div><div><span class="home-kicker">WARISAN KETELITIAN</span><h2>Cerita Pengrajin Nusantara:<br>Dedikasi di Balik Tiap Jahitan</h2><p>Sepatu Lokal Nusantara berdiri di atas komitmen memberdayakan sentra kerajinan alas kaki tradisional di Cibaduyut, Yogyakarta, dan Tanggulangin Sidoarjo. Kami percaya setiap langkah dapat membawa cerita baik.</p><p>Setiap pasang sepatu melewati proses pengerjaan penuh ketelitian, dari pemilihan bahan berkualitas hingga penyelesaian detail oleh tangan terampil perajin Indonesia.</p><div class="story-stats"><span><b>100%</b><small>Material pilihan dari Nusantara</small></span><span><b>85+</b><small>Keluarga perajin mandiri</small></span></div><a class="store-button" href="{{ route('catalog.index') }}">Kenali Kami &amp; Perajin <span>→</span></a></div></section>
        <section class="home-location"><div><span class="home-kicker">SENTRA PRODUKSI KAMI</span><h2>Dari Sabang hingga Merauke,<br>Berpusat di Jawa Barat &amp; Timur</h2><p>Kunjungi showroom artisan kami untuk merasakan langsung karakter material dan berkonsultasi mengenai koleksi pilihan.</p><small>⌖ Atelier Bandung · Workshop Sidoarjo · Mitra Yogyakarta</small></div><div class="location-art"><span class="map-grid"></span><i>●</i><b>Bandung</b><small>Sentra Perajin Nusantara</small></div></section>
    </main>

    <footer class="home-footer"><div class="home-footer-main"><div class="home-footer-about"><a class="store-brand" href="{{ route('home') }}"><x-brand-logo /></a><p>Kurasi mahakarya alas kaki karya pengrajin terbaik Nusantara. Menggabungkan material pilihan, konstruksi kokoh, dan estetika kontemporer berjiwa Indonesia.</p><div class="footer-social"><a href="#" aria-label="Bagikan">⌯</a><a href="#" aria-label="Instagram">◎</a><a href="#" aria-label="Pesan">▤</a></div></div><div><b>TAUTAN CEPAT</b><a href="{{ route('home') }}">Beranda</a><a href="{{ route('catalog.index') }}">Katalog Produk</a><a href="{{ route('catalog.index') }}">Promo Spesial</a><a href="{{ route('catalog.index') }}">Panduan Ukuran</a></div><div><b>BANTUAN &amp; LAYANAN</b><a href="{{ route('login') }}">⌕ Lacak Pesanan</a><a href="#tentang">Pertanyaan Umum (FAQ)</a><a href="#tentang">Kebijakan Retur 7 Hari</a><a href="#tentang">☎ WhatsApp Pengrajin</a></div><div class="footer-news"><b>WARTA &amp; RILIS EKSKLUSIF</b><p>Dapatkan akses lebih awal untuk drop terbatas dan cerita artisan Nusantara.</p><form action="#" onsubmit="return false"><input type="email" placeholder="Alamat email Anda..." aria-label="Alamat email"><button aria-label="Berlangganan">→</button></form><small>METODE PEMBAYARAN AMAN</small><div class="payment-tags"><span>BCA</span><span>Mandiri</span><span>BRI</span><span>QRIS</span><span>GoPay</span><span>OVO</span><span>COD</span></div></div></div><div class="home-footer-bottom"><span>© {{ date('Y') }} Sepatu Lokal Nusantara. Seluruh Hak Cipta Dilindungi. Bangga Buatan Indonesia.</span><div><a href="#">Kebijakan Privasi</a><a href="#">Syarat &amp; Ketentuan</a><a href="#">Sertifikasi Material</a></div></div></footer>
</body>
</html>
