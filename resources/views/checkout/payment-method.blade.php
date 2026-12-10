<!DOCTYPE html>
<html lang="id"><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#173e32">
    <title>Ubah pembayaran {{ $order->order_number }} — Sepatu Lokal Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head><body class="store-page checkout-page">
    @include('components.store-header')
    <main class="checkout-shell">
        <nav class="breadcrumbs"><a href="{{ route('home') }}">Beranda</a><span>/</span><a href="{{ route('orders.index') }}">Pesanan Saya</a><span>/</span><b>Metode pembayaran</b></nav>
        <div class="checkout-title"><span class="product-detail-kicker"><i></i> PESANAN {{ $order->order_number }}</span><h1>Ubah metode pembayaran</h1><p>Pilih cara pembayaran untuk pesanan ini. Tautan pembayaran lama akan dibatalkan setelah pilihan disimpan.</p></div>
        @if (session('order_action_error'))<div class="cart-notice checkout-error" role="alert">{{ session('order_action_error') }}</div>@endif
        <form class="checkout-grid" method="POST" action="{{ route('orders.payment-method', $order) }}">
            @csrf @method('PATCH')
            <div class="checkout-main">
                <section class="checkout-card"><div class="checkout-card-heading"><span>01</span><div><h2>Pilih metode pembayaran</h2><p>Pembayaran diproses melalui halaman aman Midtrans.</p></div></div>
                    <div class="payment-options">
                        <label class="payment-option"><input type="radio" name="payment_method" value="va" @checked(old('payment_method', $order->payment_method) === 'va') required><span class="payment-radio"></span><span class="payment-icon">▤</span><span class="payment-copy"><b>Virtual Account</b><small>Transfer melalui ATM atau mobile banking</small></span><span class="payment-chip">BANK</span></label>
                        <label class="payment-option"><input type="radio" name="payment_method" value="qris" @checked(old('payment_method', $order->payment_method) === 'qris')><span class="payment-radio"></span><span class="payment-icon">▦</span><span class="payment-copy"><b>QRIS</b><small>Pindai kode QR dengan aplikasi pembayaran</small></span><span class="payment-chip">QR</span></label>
                    </div>
                    @error('payment_method')<small class="checkout-validation">{{ $message }}</small>@enderror
                    <p class="demo-payment-note">Nomor Virtual Account atau kode QR akan ditampilkan Midtrans setelah kamu melanjutkan pembayaran.</p>
                </section>
                <a class="store-outline-button" href="{{ route('orders.payment', $order) }}">Kembali ke detail pesanan</a>
            </div>
            <aside class="checkout-card checkout-summary"><span class="product-detail-kicker"><i></i> RINGKASAN PESANAN</span><h2>{{ $order->order_number }}</h2><div class="checkout-products">
                @foreach ($order->items as $item)<div class="checkout-product"><span class="checkout-product-art">{{ strtoupper(substr($item->product_name, 0, 2)) }}</span><span class="checkout-product-copy"><b>{{ $item->product_name }}</b><small>Ukuran {{ $item->size }} · {{ $item->quantity }} pasang</small></span><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></div>@endforeach
            </div><div class="summary-total"><span>Total pembayaran</span><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></div><button class="store-button checkout-button" type="submit">Simpan dan lanjutkan <span>→</span></button><p class="checkout-caption">Pilihan baru akan membuat tautan pembayaran baru untuk pesanan ini.</p></aside>
        </form>
    </main>
    @include('components.store-footer')
</body></html>
