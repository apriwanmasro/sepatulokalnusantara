<!DOCTYPE html>
<html lang="id"><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#173e32">
    <title>Pesanan Saya — Sepatu Lokal Nusantara</title><meta name="description" content="Lihat status dan perjalanan pesanan sepatu lokalmu.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head><body class="store-page orders-page orders-page-ref">
    @include('components.storefront-header')
    <main class="orders-shell orders-shell-ref">
        <nav class="orders-ref-breadcrumb"><a href="{{ route('home') }}">Beranda</a><span>›</span><b>Pesanan Saya</b></nav>
        <section class="orders-ref-hero"><div><span class="home-kicker">PESANAN &amp; PERJALANAN</span><h1>Pesanan Saya</h1><p>Pantau perjalanan sepatu pilihanmu sampai ke rumah.</p></div><a href="{{ route('catalog.index') }}">Lanjut Belanja <span>→</span></a></section>
        @php
            $orderFilters = ['all' => 'Semua', 'unfinished' => 'Belum Selesai', 'unpaid' => 'Menunggu Pembayaran', 'processing' => 'Diproses', 'shipping' => 'Dikirim', 'completed' => 'Selesai'];
        @endphp
        <nav class="orders-filter-tabs" aria-label="Filter status pesanan">
            @foreach ($orderFilters as $key => $label)
                <a class="{{ $filter === $key ? 'is-active' : '' }}" href="{{ route('orders.index', $key === 'all' ? [] : ['status' => $key]) }}">{{ $label }} <span>{{ $counts[$key] ?? $counts['all'] }}</span></a>
            @endforeach
        </nav>        @if (session('order_notice'))<div class="cart-notice" role="status">{{ session('order_notice') }}</div>@endif
        @if (session('order_action_notice'))<div class="cart-notice" role="status">{{ session('order_action_notice') }}</div>@endif
        @if (session('order_action_error'))<div class="cart-notice checkout-error" role="alert">{{ session('order_action_error') }}</div>@endif
        @if ($orders->isEmpty())
            <section class="orders-empty orders-empty-ref"><span>▱</span><h2>{{ $filter === 'all' ? 'Belum ada pesanan' : 'Tidak ada pesanan di kategori ini' }}</h2><p>{{ $filter === 'all' ? 'Pesanan yang kamu buat akan muncul di sini.' : 'Coba pilih kategori status yang lain.' }}</p><a class="store-button" href="{{ route('catalog.index') }}">Jelajahi Katalog <span>→</span></a></section>
        @else
            <section class="orders-ref-list">
                @foreach ($orders as $order)
                    @php
                        $stages = ['awaiting_payment' => 'Menunggu pembayaran', 'payment_failed' => 'Pembayaran gagal', 'confirmed' => 'Pesanan dikonfirmasi', 'craft_qc' => 'Pemeriksaan pengrajin', 'shipping' => 'Dalam pengiriman', 'completed' => 'Pesanan diterima'];
                        $stage = $stages[$order->order_status] ?? 'Pesanan dikonfirmasi';
                    @endphp
                    <article class="orders-ref-card"><header><div><small>NOMOR PESANAN</small><b>{{ $order->order_number }}</b></div><div><small>TANGGAL PESANAN</small><b>{{ $order->created_at->format('d M Y') }}</b></div><span class="orders-ref-status {{ $order->order_status === 'completed' ? 'is-complete' : '' }}"><i></i>{{ $stage }}</span></header>
                        <div class="orders-ref-products">
                            @foreach ($order->items as $item)
                                @php
                                    $orderedProduct = \App\Http\Controllers\StorefrontController::products()[$item->product_slug] ?? null;
                                    $orderImage = match ($orderedProduct['category'] ?? '') {
                                        'sneakers' => 'images/Kategori Sneakers.png',
                                        'kasual' => 'images/Kategori Casual & Slip-on.png',
                                        'formal' => 'images/Kategori Formal & Derby.png',
                                        'sandal' => 'images/AB6AXuCYEFVuYnW50o4aIPMuXMytdBp8CJC61nhIjrNtPaFB0qmPbzkYT_SD4ek7Wni5FXdmSPQ_QC7FQl6u-fm4xSyk_k-eppP8_zmVQFd1D2YSX5RgWUz5N2JDZN9LdvrlQ6-usHT6C3B9hPtMFE2ntydEpX0iHM7q2C4N8dHrorRZUi9YoWzATiyo0sF2UbTW8DKZSXwyZzifwd5cWvhPHeGg.png',
                                        default => 'images/Hero.png',
                                    };
                                @endphp
                                <div class="orders-ref-product"><img src="{{ asset($orderImage) }}" alt="{{ $item->product_name }}"><span><b>{{ $item->product_name }}</b><small>Ukuran {{ $item->size }} · {{ $item->quantity }} pasang</small></span><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></div>
                            @endforeach
                        </div>
                        <footer>
                            <div><small>Total pesanan</small><b>Rp {{ number_format($order->total, 0, ',', '.') }}</b></div>
                            <div class="orders-ref-actions">
                                <a href="{{ route('orders.track', $order) }}" class="orders-track-button">Lacak Pesanan <span>&rarr;</span></a>
                                <a href="{{ route('orders.payment', $order) }}" class="orders-detail-button">Detail</a>
                                @if (in_array($order->payment_status, ['berhasil', 'bayar_di_tempat'], true) && in_array($order->order_status, ['confirmed', 'craft_qc', 'shipping'], true))
                                    <form class="orders-complete-form" method="POST" action="{{ route('orders.confirm-received', $order) }}" onsubmit="return window.confirm('Konfirmasi setelah pesanan benar-benar diterima. Tandai pesanan selesai?')">
                                        @csrf @method('PATCH')<button class="orders-track-button orders-complete-button" type="submit">Konfirmasi Diterima</button>
                                    </form>
                                @endif
                            </div>
                        </footer>
                        @if (in_array($order->payment_method, ['va', 'qris'], true) && in_array($order->payment_status, ['menunggu_pembayaran', 'gagal', 'kedaluwarsa'], true) && in_array($order->order_status, ['awaiting_payment', 'payment_failed'], true))
                            <div class="order-payment-actions"><a class="store-outline-button" href="{{ route('orders.payment', $order) }}">Lanjutkan pembayaran</a><a class="store-outline-button" href="{{ route('orders.payment-method.edit', $order) }}">Ubah metode</a><form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Hapus pesanan {{ $order->order_number }} yang belum dibayar?')">@csrf @method('DELETE')<button class="order-delete-button" type="submit">Hapus</button></form></div>
                        @endif
                    </article>
                @endforeach
            </section>
            <div class="orders-pagination">{{ $orders->links() }}</div>
        @endif
    </main>
    @include('components.storefront-footer')
</body></html>
