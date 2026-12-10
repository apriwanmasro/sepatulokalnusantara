<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173e32">
    <title>Ulasan Terkirim — {{ $order->order_number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="store-page orders-page-ref review-page review-success-page">
    @include('components.storefront-header')
    <main class="review-shell review-success-shell">
        <nav class="review-breadcrumb"><a href="{{ route('home') }}">Beranda</a><span>›</span><a href="{{ route('orders.index') }}">Pesanan Saya</a><span>›</span><a href="{{ route('orders.track', $order) }}">#{{ $order->order_number }}</a><span>›</span><b>Ulasan Selesai</b></nav>
        <ol class="review-checkout-steps" aria-label="Tahapan pesanan"><li class="is-done"><i>✓</i><span>1. Keranjang</span></li><li class="is-done"><i>✓</i><span>2. Pengiriman</span></li><li class="is-done"><i>✓</i><span>3. Pembayaran</span></li><li class="is-active"><i>✓</i><span>4. Ulasan &amp; Selesai</span></li></ol>
        <section class="review-success-card">
            <div class="review-success-icon"><span>★</span><i>✓</i></div>
            <span class="review-success-badge">✓ ULASAN TERVERIFIKASI &amp; TERSIMPAN</span>
            <h1>Terima Kasih Atas Ulasan &amp; Ceritamu!</h1>
            <p>Ulasan untuk {{ $order->items->count() > 1 ? 'produk-produk dalam' : 'produk dari' }} pesanan <b>{{ $order->order_number }}</b> telah berhasil kami terima. Ceritamu memberi semangat bagi pengrajin lokal untuk terus menjaga mutu karya Nusantara.</p>
            <div class="review-success-products">@foreach($order->items as $item)<span>✓ {{ $item->product_name }}</span>@endforeach</div>
            <a href="{{ route('home') }}" class="review-success-home">Kembali ke Beranda</a>
            <a href="{{ route('orders.track', $order) }}" class="review-success-track">Lihat detail pesanan</a>
        </section>
    </main>
    @include('components.storefront-footer')
</body>
</html>
