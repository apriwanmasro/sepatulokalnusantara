<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#173e32">
    <title>Keranjang Belanja — Sepatu Lokal Nusantara</title>
    <meta name="description" content="Periksa pilihan sepatu lokalmu sebelum melanjutkan ke checkout.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="store-page cart-page cart-page-ref">
    @php
        $cartCount = collect(session('cart', []))->sum('quantity');
    @endphp
    <div class="announcement product-announcement"><span>♧ Gratis ongkir se-Indonesia min. Rp 350.000</span><span class="product-announcement-detail">Gratis ongkir ke seluruh Indonesia dengan minimal belanja Rp 350.000 • Garansi tukar ukuran 7 hari</span><span>◎ ID / IDR⌄</span></div>
    <header class="store-header product-header"><a class="store-brand" href="{{ route('home') }}"><x-brand-logo /></a><nav class="store-nav"><a href="{{ route('home') }}">Beranda</a><a class="active" href="{{ route('catalog.index') }}">Katalog</a><a href="{{ route('orders.index') }}">Pesanan Saya</a><a href="{{ route('home') }}#tentang">Tentang Kami</a></nav><label class="product-global-search"><span>⌕</span><input type="search" placeholder="Cari sepatu kulit, sneakers, boots lokal..." aria-label="Cari katalog"><kbd>⌘K</kbd></label><div class="store-actions"><a class="product-header-icon" href="{{ route('wishlist.index') }}" aria-label="Favorit saya">♡</a><a class="cart-header-link" href="{{ route('cart.index') }}" aria-label="Keranjang belanja"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 8h16l-1.2 12H5.2L4 8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 9V6a3 3 0 0 1 6 0v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>@if($cartCount)<b>{{ $cartCount }}</b>@endif</a><x-account-logout-button /></div></header>
    <main class="cart-shell cart-shell-ref">
        <nav class="cart-ref-breadcrumb"><a href="{{ route('catalog.index') }}">Katalog</a><span>›</span><b>Keranjang Belanja</b><span>›</span><span>Pembayaran</span></nav>
        <div class="cart-ref-heading"><div><h1>Keranjang Belanja</h1><span>{{ $items->sum('quantity') }} Produk Dipilih</span></div><p><span>♢ 100% Produk Asli</span><i>·</i><span>↻ Bebas Tukar Ukuran</span></p></div>
        @if (session('cart_notice'))<div class="cart-notice" role="status"><span>✓</span>{{ session('cart_notice') }}</div>@endif
        @if ($items->isEmpty())
            <section class="cart-empty cart-empty-ref"><div class="cart-empty-icon">♧</div><span class="product-detail-kicker"><i></i> BELUM ADA PILIHAN</span><h2>Keranjangmu masih kosong.</h2><p>Temukan sepatu lokal yang cocok untuk langkah berikutnya.</p><a class="store-button" href="{{ route('catalog.index') }}">Jelajahi Katalog <span>→</span></a></section>
        @else
            <section class="cart-ref-layout">
                <div class="cart-ref-products">
                    <div class="cart-ref-toolbar"><span><i></i> {{ $items->count() }} pilihan produk</span><a href="{{ route('catalog.index') }}">＋ Tambah produk</a></div>
                    @foreach ($items as $key => $item)
                        @php
                            $itemImage = match ($item['product']['category']) {
                                'sneakers' => 'images/Kategori Sneakers.png',
                                'kasual' => 'images/Kategori Casual & Slip-on.png',
                                'formal' => 'images/Kategori Formal & Derby.png',
                                'sandal' => 'images/AB6AXuCYEFVuYnW50o4aIPMuXMytdBp8CJC61nhIjrNtPaFB0qmPbzkYT_SD4ek7Wni5FXdmSPQ_QC7FQl6u-fm4xSyk_k-eppP8_zmVQFd1D2YSX5RgWUz5N2JDZN9LdvrlQ6-usHT6C3B9hPtMFE2ntydEpX0iHM7q2C4N8dHrorRZUi9YoWzATiyo0sF2UbTW8DKZSXwyZzifwd5cWvhPHeGg.png',
                                default => 'images/Hero.png',
                            };
                        @endphp
                        <article class="cart-ref-item">
                            <a class="cart-ref-image" href="{{ route('products.show', $item['slug']) }}"><img src="{{ asset($itemImage) }}" alt="{{ $item['product']['name'] }}"><span>{{ $item['product']['badge'] }}</span></a>
                            <div class="cart-ref-item-info"><span class="cart-ref-maker">KARYA PENGRAJIN NUSANTARA</span><h2><a href="{{ route('products.show', $item['slug']) }}">{{ $item['product']['name'] }}</a></h2><div class="cart-ref-tags"><span>Warna: {{ $item['product']['color'] }}</span><span>Ukuran: {{ $item['size'] }}</span></div><div class="cart-ref-item-controls"><form class="cart-quantity-form" method="POST" action="{{ route('cart.update', $key) }}">@csrf @method('PATCH')<label class="quantity-control"><button type="button" data-quantity-change="-1" aria-label="Kurangi jumlah">−</button><input name="quantity" type="number" min="1" max="10" value="{{ $item['quantity'] }}" aria-label="Jumlah" onchange="this.form.requestSubmit()"><button type="button" data-quantity-change="1" aria-label="Tambah jumlah">+</button></label></form><form method="POST" action="{{ route('cart.remove', $key) }}">@csrf @method('DELETE')<button class="cart-ref-remove" type="submit" aria-label="Hapus {{ $item['product']['name'] }} dari keranjang">Hapus</button></form></div></div>
                            <div class="cart-ref-price"><b>Rp {{ number_format($item['product']['price'], 0, ',', '.') }}</b><small>Subtotal</small><strong>Rp {{ number_format($item['line_total'], 0, ',', '.') }}</strong></div>
                        </article>
                    @endforeach
                    <div class="cart-local-banner"><span>▰</span><div><b>Pilihan lokal, dikirim dengan aman</b><p>Setiap pembelian mendukung karya pengrajin Indonesia. Biaya pengiriman ditampilkan saat checkout.</p></div><i>100% LOKAL</i></div>
                    <a class="cart-continue-link" href="{{ route('catalog.index') }}">← Lanjut Belanja <small>Jelajahi kurasi alas kaki pengrajin Indonesia</small></a>
                </div>
                <aside class="cart-ref-aside"><section class="cart-ref-summary"><h2>Ringkasan Belanja</h2><div class="cart-ref-summary-row"><span>Subtotal Produk ({{ $items->sum('quantity') }} barang)</span><b>Rp {{ number_format($subtotal, 0, ',', '.') }}</b></div><div class="cart-ref-summary-row"><span>Biaya Pengiriman</span><b class="cart-free-label">Gratis</b></div><div class="cart-ref-total"><span>TOTAL PESANAN<small>Biaya pengiriman gratis</small></span><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div><a class="cart-ref-checkout" href="{{ route('checkout.show') }}">Lanjut ke Checkout <span>→</span></a><p class="cart-ref-payment-note">Mendukung COD, Virtual Account, dan QRIS melalui Midtrans.</p></section><div class="cart-ref-benefits"><div><span>♢</span><p><b>Transaksi Aman</b><small>Pembayaran VA dan QRIS diproses melalui Midtrans.</small></p></div><div><span>▰</span><p><b>Pengiriman Terlindungi</b><small>Pesanan dikemas untuk menjaga produk selama pengiriman.</small></p></div><div><span>↻</span><p><b>Garansi Tukar Ukuran 7 Hari</b><small>Hubungi kami jika ukuran sepatu kurang sesuai.</small></p></div></div></aside>
            </section>
        @endif
    </main>
    <footer class="home-footer product-full-footer"><div class="home-footer-main"><div class="home-footer-about"><a class="store-brand" href="{{ route('home') }}"><x-brand-logo /></a><p>Kurasi mahakarya alas kaki karya pengrajin terbaik Nusantara. Menggabungkan material pilihan, konstruksi kokoh, dan estetika kontemporer berjiwa Indonesia.</p><div class="footer-social"><a href="#" aria-label="Bagikan">⌯</a><a href="#" aria-label="Instagram">◎</a><a href="#" aria-label="Pesan">▤</a></div></div><div><b>TAUTAN CEPAT</b><a href="{{ route('home') }}">Beranda</a><a href="{{ route('catalog.index') }}">Katalog Produk</a><a href="{{ route('catalog.index') }}">Promo Spesial</a><a href="{{ route('catalog.index') }}">Panduan Ukuran</a></div><div><b>BANTUAN &amp; LAYANAN</b><a href="{{ route('orders.index') }}">⌕ Lacak Pesanan</a><a href="{{ route('home') }}#tentang">Pertanyaan Umum (FAQ)</a><a href="{{ route('home') }}#tentang">Kebijakan Retur 7 Hari</a><a href="{{ route('home') }}#tentang">☎ WhatsApp Pengrajin</a></div><div class="footer-news"><b>WARTA &amp; RILIS EKSKLUSIF</b><p>Dapatkan akses lebih awal untuk drop terbatas dan cerita artisan Nusantara.</p><form action="#" onsubmit="return false"><input type="email" placeholder="Alamat email Anda..." aria-label="Alamat email"><button aria-label="Berlangganan">→</button></form><small>METODE PEMBAYARAN AMAN</small><div class="payment-tags"><span>BCA</span><span>Mandiri</span><span>BRI</span><span>QRIS</span><span>GoPay</span><span>OVO</span><span>COD</span></div></div></div><div class="home-footer-bottom"><span>© {{ date('Y') }} Sepatu Lokal Nusantara. Seluruh Hak Cipta Dilindungi. Bangga Buatan Indonesia.</span><div><a href="#">Kebijakan Privasi</a><a href="#">Syarat &amp; Ketentuan</a><a href="#">Sertifikasi Material</a></div></div></footer>
    <script>
        document.querySelectorAll('[data-quantity-change]').forEach(button => button.addEventListener('click', () => {
            const input = button.closest('.quantity-control').querySelector('input');
            input.value = Math.max(1, Math.min(10, Number(input.value || 1) + Number(button.dataset.quantityChange)));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }));
    </script>
</body></html>
