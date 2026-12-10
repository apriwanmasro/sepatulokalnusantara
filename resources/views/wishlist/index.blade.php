<!DOCTYPE html>
<html lang="id"><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#173e32">
    <title>Favorit Saya — Sepatu Lokal Nusantara</title><meta name="description" content="Simpan sepatu lokal favorit dan tambahkan ke keranjang kapan saja.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head><body class="store-page wishlist-page">
    @include('components.storefront-header')
    <main class="wishlist-shell">
        <nav class="wishlist-breadcrumb"><a class="wishlist-back-link" href="{{ route('catalog.index') }}" data-history-back>← Kembali</a><span>·</span><a href="{{ route('home') }}">Beranda</a><span>›</span><b>Wishlist</b></nav>
        <section class="wishlist-hero"><div><span class="home-kicker">ARSIP PILIHAN PRIBADI <i></i> EDISI 2025</span><div class="wishlist-title"><h1>Wishlist Koleksi Favorit</h1><span>{{ $favorites->count() }} Produk Disimpan</span></div><p>Kumpulan sepatu yang kamu tandai. Pilih ukuran dan tambahkan ke keranjang saat siap melangkah.</p></div><div class="wishlist-hero-actions"><a class="wishlist-secondary-action" href="{{ route('catalog.index') }}">Lihat Katalog</a><a class="wishlist-primary-action" href="{{ route('cart.index') }}">♧ &nbsp;Lihat Keranjang</a></div></section>
        @if (session('wishlist_notice'))<div class="cart-notice" role="status">{{ session('wishlist_notice') }}</div>@endif
        @if ($favorites->isEmpty())
            <section class="wishlist-empty"><span>♡</span><h2>Belum ada produk favorit</h2><p>Simpan sepatu yang kamu suka dari katalog atau halaman detail produk. Favorit akan muncul di sini.</p><a href="{{ route('catalog.index') }}">Jelajahi Katalog <span>→</span></a></section>
        @else
            <div class="wishlist-toolbar"><div class="wishlist-filters" role="group" aria-label="Filter kategori favorit"><button class="is-active" type="button" data-category="all">Semua ({{ $favorites->count() }})</button>@foreach ([['sneakers','Sneakers'],['kasual','Casual & Slip-On'],['formal','Formal & Derby'],['sandal','Sandals & Mules']] as [$category,$label]) @if($favorites->where('category', $category)->count())<button type="button" data-category="{{ $category }}">{{ $label }} ({{ $favorites->where('category', $category)->count() }})</button>@endif @endforeach</div><span>↻ Garansi tukar ukuran 7 hari</span></div>
            <section class="wishlist-grid" id="wishlist-grid">
                @foreach ($favorites as $slug => $product)
                    @php
                        $image = match ($product['category']) {
                            'sneakers' => 'images/Kategori Sneakers.png',
                            'kasual' => 'images/Kategori Casual & Slip-on.png',
                            'formal' => 'images/Kategori Formal & Derby.png',
                            'sandal' => 'images/AB6AXuCYEFVuYnW50o4aIPMuXMytdBp8CJC61nhIjrNtPaFB0qmPbzkYT_SD4ek7Wni5FXdmSPQ_QC7FQl6u-fm4xSyk_k-eppP8_zmVQFd1D2YSX5RgWUz5N2JDZN9LdvrlQ6-usHT6C3B9hPtMFE2ntydEpX0iHM7q2C4N8dHrorRZUi9YoWzATiyo0sF2UbTW8DKZSXwyZzifwd5cWvhPHeGg.png',
                            default => 'images/Hero.png',
                        };
                        $categoryLabel = match ($product['category']) {
                            'sneakers' => 'Sneakers', 'kasual' => 'Casual & Slip-On', 'formal' => 'Formal & Derby', 'sandal' => 'Sandals & Mules', default => ucfirst($product['category']),
                        };
                    @endphp
                    <article class="wishlist-card" data-category="{{ $product['category'] }}"><div class="wishlist-card-image"><a href="{{ route('products.show', $slug) }}"><img src="{{ asset($image) }}" alt="{{ $product['name'] }}"></a><span class="wishlist-product-badge">{{ $product['badge'] }}</span><form method="POST" action="{{ route('wishlist.remove', $slug) }}">@csrf @method('DELETE')<button type="submit" class="wishlist-remove" aria-label="Hapus {{ $product['name'] }} dari favorit">♥</button></form></div><div class="wishlist-card-body"><small>{{ $categoryLabel }}</small><h2><a href="{{ route('products.show', $slug) }}">{{ $product['name'] }}</a></h2><p>{{ $product['description'] }}</p><div class="wishlist-price">Rp {{ number_format($product['price'], 0, ',', '.') }}</div><form class="wishlist-add-form" method="POST" action="{{ route('cart.add', $slug) }}">@csrf<label>Pilih ukuran<select name="size" required><option value="" disabled selected>Ukuran</option>@foreach ([38,39,40,41,42,43] as $size)<option value="{{ $size }}">EU {{ $size }}</option>@endforeach</select></label><input type="hidden" name="quantity" value="1"><button type="submit">Tambah ke Keranjang <span>→</span></button></form></div></article>
                @endforeach
            </section>
            <p class="wishlist-no-results" hidden>Tidak ada produk favorit dalam kategori ini.</p>
        @endif
        <section class="wishlist-benefits"><div><span>♢</span><p><b>Material Pilihan Lokal</b><small>Dibuat dengan bahan pilihan dari pengrajin Nusantara.</small></p></div><div><span>↔</span><p><b>Garansi Tukar Ukuran 7 Hari</b><small>Kami bantu proses penukaran jika ukuran kurang pas.</small></p></div><div><span>♧</span><p><b>Dukung Pengrajin</b><small>Setiap pembelian mendukung karya alas kaki lokal.</small></p></div></section>
    </main>
    @include('components.storefront-footer')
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
            const buttons = [...document.querySelectorAll('.wishlist-filters button')];
            const cards = [...document.querySelectorAll('.wishlist-card')];
            const empty = document.querySelector('.wishlist-no-results');
            buttons.forEach(button => button.addEventListener('click', () => {
                buttons.forEach(item => item.classList.toggle('is-active', item === button));
                let visible = 0;
                cards.forEach(card => {
                    const match = button.dataset.category === 'all' || card.dataset.category === button.dataset.category;
                    card.hidden = !match;
                    if (match) visible++;
                });
                if (empty) empty.hidden = visible > 0;
            }));
        })();
    </script>
</body></html>
