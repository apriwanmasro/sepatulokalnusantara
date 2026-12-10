<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173e32">
    <title>Pembayaran {{ $order->order_number }} - Sepatu Lokal Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="store-page checkout-page">
    @include('components.store-header')
    <main class="checkout-shell payment-shell">
        <nav class="breadcrumbs">
            <a href="{{ route('home') }}">Beranda</a><span>/</span>
            <a href="{{ route('catalog.index') }}">Katalog</a><span>/</span><b>Pembayaran</b>
        </nav>

        <section class="payment-success-head">
            <span class="payment-success-icon">&#10003;</span>
            <span class="product-detail-kicker"><i></i> PESANAN {{ $order->order_number }}</span>
            <h1>{{ $order->payment_status === 'berhasil' ? 'Pembayaran diterima' : 'Selesaikan pembayaranmu' }}</h1>
            <p>Nomor pesanan <b>{{ $order->order_number }}</b></p>
        </section>

        @if (session('payment_error'))
            <div class="cart-notice checkout-error" role="alert">{{ session('payment_error') }}</div>
        @endif
        @if (session('order_action_notice'))
            <div class="cart-notice" role="status">{{ session('order_action_notice') }}</div>
        @endif
        @if (session('order_action_error'))
            <div class="cart-notice checkout-error" role="alert">{{ session('order_action_error') }}</div>
        @endif

        <div class="payment-layout">
            <section class="checkout-card payment-instructions">
                @if ($order->payment_method === 'cod')
                    <span class="payment-instruction-icon">&#9633;</span>
                    <h2>Bayar saat pesanan tiba</h2>
                    <p>Siapkan pembayaran sebesar <b>Rp {{ number_format($order->total, 0, ',', '.') }}</b> dan serahkan kepada kurir saat sepatu diterima.</p>
                    <div class="payment-status-box"><span>Status pembayaran</span><b>Bayar di tempat (COD)</b></div>
                @elseif ($order->payment_status === 'berhasil')
                    <span class="payment-instruction-icon">&#10003;</span>
                    <h2>Pembayaran berhasil</h2>
                    <p>Midtrans telah mengonfirmasi pembayaran pesanan ini.</p>
                    <div class="payment-status-box"><span>Status pembayaran</span><b>Berhasil</b></div>
                @elseif (in_array($order->payment_status, ['gagal', 'kedaluwarsa'], true))
                    <span class="payment-instruction-icon">!</span>
                    <h2>Pembayaran {{ $order->payment_status === 'kedaluwarsa' ? 'kedaluwarsa' : 'gagal' }}</h2>
                    <p>Buat ulang tautan atau ganti metode pembayaran untuk pesanan ini.</p>
                    <div class="payment-status-box"><span>Status pembayaran</span><b>{{ ucfirst($order->payment_status) }}</b></div>
                @else
                    <span class="payment-instruction-icon">{{ $order->payment_method === 'va' ? 'VA' : 'QRIS' }}</span>
                    <h2>{{ $order->payment_method === 'va' ? 'Transfer Virtual Account' : 'Pembayaran QRIS' }}</h2>
                    <p>{{ $order->payment_method === 'va' ? 'Lanjutkan ke halaman Midtrans untuk memilih bank dan mendapatkan nomor Virtual Account.' : 'Lanjutkan ke halaman Midtrans untuk menampilkan QRIS yang dapat dipindai dari aplikasi pembayaran.' }}</p>
                    @if ($order->midtrans_payment_url)
                        <a class="store-button payment-snap-button" href="{{ $order->midtrans_payment_url }}">
                            {{ $order->payment_method === 'va' ? 'Lanjut ke pembayaran VA' : 'Tampilkan QRIS' }} <span>&rarr;</span>
                        </a>
                        <p class="payment-delivery">Setelah pembayaran selesai, kembali ke halaman ini untuk melihat status terbaru pesanan.</p>
                    @else
                        <div class="payment-demo-box"><b>PEMBAYARAN BELUM TERSEDIA</b><p>Server belum berhasil menghubungi Midtrans. Coba buat tautan pembayaran kembali.</p></div>
                    @endif
                    <div class="payment-status-box"><span>Status pembayaran</span><b>Menunggu pembayaran</b></div>
                @endif

                @if (in_array($order->payment_method, ['va', 'qris'], true) && in_array($order->payment_status, ['menunggu_pembayaran', 'gagal', 'kedaluwarsa'], true) && in_array($order->order_status, ['awaiting_payment', 'payment_failed'], true))
                    <div class="order-payment-actions payment-secondary-actions">
                        @if (! $order->midtrans_payment_url || in_array($order->payment_status, ['gagal', 'kedaluwarsa'], true))
                            <form method="POST" action="{{ route('orders.payment.retry', $order) }}">@csrf<button class="store-button small" type="submit">Coba buat tautan lagi</button></form>
                        @endif
                        <a class="store-outline-button" href="{{ route('orders.payment-method.edit', $order) }}">Ubah metode</a>
                        <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Hapus pesanan {{ $order->order_number }} yang belum dibayar?')">
                            @csrf @method('DELETE')<button class="order-delete-button" type="submit">Hapus pesanan</button>
                        </form>
                    </div>
                @endif
                <a class="store-button payment-back-button" href="{{ route('orders.track', $order) }}">Lacak Pesanan <span>&rarr;</span></a>
            </section>

            <aside class="checkout-card payment-order-summary">
                <span class="product-detail-kicker"><i></i> DETAIL PESANAN</span>
                <h2>{{ $order->order_number }}</h2>
                <div class="payment-order-items">
                    @foreach ($order->items as $item)
                        <div>
                            <span><b>{{ $item->product_name }}</b><small>Ukuran {{ $item->size }} &middot; {{ $item->quantity }} pasang</small></span>
                            <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                </div>
                <div class="summary-total"><span>Total</span><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></div>
                <div class="payment-status-box">
                    <span>Status pembayaran</span>
                    <b>{{ $order->payment_status === 'berhasil' ? 'Berhasil' : ($order->payment_method === 'cod' ? 'Bayar saat diterima' : ucfirst(str_replace('_', ' ', $order->payment_status))) }}</b>
                </div>
                <p class="payment-delivery"><b>Dikirim ke {{ $order->recipient }}</b><br>{{ $order->phone }}<br>{{ $order->address }}</p>
            </aside>
        </div>
    </main>
    @include('components.store-footer')
</body>
</html>
