<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173e32">
    <title>Lacak {{ $order->order_number }} — Sepatu Lokal Nusantara</title>
    <meta name="description" content="Pantau status pengiriman pesanan {{ $order->order_number }}.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="store-page orders-page orders-page-ref tracking-detail-page">
    @include('components.storefront-header')

    @php
        $paymentLabels = [
            'va' => 'Virtual Account',
            'qris' => 'QRIS',
            'cod' => 'Bayar di Tempat',
        ];
        $paymentStatuses = [
            'berhasil' => 'Pembayaran Lunas',
            'bayar_di_tempat' => 'Bayar di Tempat',
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'gagal' => 'Pembayaran Gagal',
            'kedaluwarsa' => 'Pembayaran Kedaluwarsa',
        ];
        $isPaymentPending = in_array($order->order_status, ['awaiting_payment', 'payment_failed'], true);
        $currentStep = match ($order->order_status) {
            'confirmed' => 0,
            'craft_qc' => 1,
            'shipping' => 2,
            'completed' => 4,
            default => -1,
        };
        $timelineProgress = $currentStep > 0 ? min($currentStep, 4) * 20 : 0;
        $trackingSteps = [
            ['title' => 'Pesanan Dikonfirmasi', 'subtitle' => 'Pesanan diterima'],
            ['title' => 'Pemeriksaan Pengrajin', 'subtitle' => 'Pengecekan kualitas'],
            ['title' => 'Diserahkan ke Kurir', 'subtitle' => 'Menunggu penjemputan'],
            ['title' => 'Dalam Perjalanan', 'subtitle' => 'Menuju alamat tujuan'],
            ['title' => 'Pesanan Diterima', 'subtitle' => 'Sampai di tujuan'],
        ];
        $activities = collect([
            ['title' => 'Pesanan dibuat', 'description' => 'Pesanan berhasil dicatat dan menunggu proses berikutnya.', 'date' => $order->created_at],
            $order->confirmed_at ? ['title' => 'Pesanan dikonfirmasi', 'description' => 'Pesanan diteruskan ke proses persiapan pengrajin.', 'date' => $order->confirmed_at] : null,
            $order->qc_at ? ['title' => 'Pemeriksaan kualitas selesai', 'description' => 'Pesanan selesai diperiksa oleh pengrajin.', 'date' => $order->qc_at] : null,
            $order->shipped_at ? ['title' => 'Pesanan diserahkan ke kurir', 'description' => $order->courier ?: 'Paket mulai dikirim ke alamat tujuan.', 'date' => $order->shipped_at] : null,
            $order->completed_at ? ['title' => 'Pesanan diterima', 'description' => 'Pesanan telah sampai di tujuan.', 'date' => $order->completed_at] : null,
        ])->filter()->sortByDesc('date')->values();
    @endphp

    <main class="tracking-detail-shell">
        <nav class="tracking-detail-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a><span>›</span>
            <a href="{{ route('orders.index') }}">Riwayat Pesanan &amp; Pelacakan</a><span>›</span>
            <b>Detail Status Pesanan</b>
        </nav>

        <section class="tracking-detail-hero">
            <div>
                <span class="tracking-live-badge"><i></i> Sistem Pelacakan Pesanan</span>
                <h1>Pesanan &amp; Pengiriman Saya</h1>
                <p>Pantau status pesanan dan pergerakan pengiriman karya alas kaki pilihanmu.</p>
            </div>
            <a class="tracking-warranty-note" href="{{ route('orders.index') }}"><span>↻</span><span><b>Butuh bantuan pesanan?</b><small>Kembali ke riwayat pesanan</small></span></a>
        </section>

        <nav class="tracking-detail-tabs" aria-label="Navigasi pesanan">
            <a href="{{ route('orders.index') }}">Semua Pesanan</a>
            <a href="{{ route('orders.payment', $order) }}">Rincian Pembayaran</a>
            <a class="is-active" href="#tracking-progress">Lacak Pengiriman</a>
            @if ($order->order_status === 'completed')
                @if ($order->items->contains(fn ($item) => ! $item->review))
                    <a class="tracking-review-tab" href="{{ route('orders.reviews.create', $order) }}">★ Tulis Ulasan</a>
                @else
                    <a class="tracking-review-tab is-reviewed" href="{{ route('orders.reviews.success', $order) }}">✓ Ulasan Terkirim</a>
                @endif
            @endif
        </nav>

        <section class="tracking-order-panel">
            @if (session('order_notice'))<div class="tracking-order-notice" role="status">✓ {{ session('order_notice') }}</div>@endif
            <div class="tracking-order-meta">
                <div class="tracking-order-number"><small>ID Pesanan</small><b>#{{ $order->order_number }}</b><button type="button" class="tracking-copy-button" data-copy-order="{{ $order->order_number }}" aria-label="Salin nomor pesanan">▢</button></div>
                <span class="tracking-meta-dot"></span>
                <div class="tracking-meta-date"><span>▦</span>{{ $order->created_at->timezone(config('app.timezone'))->format('d M Y, H:i') }}</div>
                <span class="tracking-meta-dot"></span>
                <span class="tracking-payment-chip">▤ {{ $paymentLabels[$order->payment_method] ?? ucfirst($order->payment_method) }} · {{ $paymentStatuses[$order->payment_status] ?? ucfirst(str_replace('_', ' ', $order->payment_status)) }}</span>
                <span class="tracking-status-chip {{ $order->order_status === 'completed' ? 'is-complete' : '' }}"><i></i>{{ $stages[$stageIndex]['title'] }}</span>
            </div>

            @if ($isPaymentPending)
                <div class="tracking-payment-alert {{ $order->order_status === 'payment_failed' ? 'is-error' : '' }}">
                    <span aria-hidden="true">{{ $order->order_status === 'payment_failed' ? '!' : 'i' }}</span>
                    <div><b>{{ $order->order_status === 'payment_failed' ? 'Pembayaran belum berhasil' : 'Pesanan menunggu pembayaran' }}</b><p>{{ $stages[$stageIndex]['description'] }}</p></div>
                    <a href="{{ route('orders.payment', $order) }}">Lihat pembayaran <span>→</span></a>
                </div>
            @endif

            @if (in_array($order->payment_status, ['berhasil', 'bayar_di_tempat'], true) && in_array($order->order_status, ['confirmed', 'craft_qc', 'shipping'], true))
                <form class="tracking-received-confirm" method="POST" action="{{ route('orders.confirm-received', $order) }}" onsubmit="return window.confirm('Pastikan pesanan sudah benar-benar kamu terima. Konfirmasi ini akan menandai pesanan selesai dan membuka formulir ulasan. Lanjutkan?')">
                    @csrf
                    @method('PATCH')
                    <span>✓</span>
                    <div><b>Sudah menerima pesanan?</b><small>Konfirmasi setelah paket sampai agar kamu bisa mengirim ulasan.</small></div>
                    <button type="submit">Konfirmasi Pesanan Diterima <span>→</span></button>
                </form>
            @elseif ($order->order_status === 'completed')
                <div class="tracking-order-notice tracking-order-notice-success">Pesanan telah selesai. Kamu bisa mengirim ulasan dari menu <b>Tulis Ulasan</b> di atas.</div>
            @endif

            <div class="tracking-shipping-summary">
                <div><span class="tracking-summary-icon">⌖</span><span><small>Tujuan Pengiriman</small><b>{{ $order->recipient }}</b><p>{{ $order->address }}</p></span></div>
                <div><span class="tracking-summary-icon">▱</span><span><small>Kurir Pengiriman</small><b>{{ $order->courier ?: 'Menunggu kurir' }}</b><p>{{ $order->tracking_number ? 'Nomor resi: '.$order->tracking_number : 'Nomor resi tersedia setelah paket dikirim' }}</p></span></div>
                <div><span class="tracking-summary-icon">◷</span><span><small>Estimasi Pengiriman</small><b>{{ $order->completed_at ? 'Pesanan telah diterima' : ($order->shipped_at ? 'Dalam proses pengiriman' : 'Menunggu pesanan dikirim') }}</b><p>{{ $order->completed_at ? $order->completed_at->timezone(config('app.timezone'))->format('d M Y, H:i') : 'Informasi akan diperbarui saat status pengiriman berubah' }}</p></span></div>
            </div>

            <section id="tracking-progress" class="tracking-timeline-section">
                <div class="tracking-section-heading"><div><span class="tracking-section-kicker">PEMBARUAN STATUS</span><h2>Alur Pengerjaan &amp; Pengiriman</h2></div><span class="tracking-phase-pill">@if ($currentStep >= 0)
                    Fase {{ $currentStep + 1 }} dari 5
                @else
                    Menunggu pembayaran
                @endif</span></div>
                <div class="tracking-horizontal-timeline {{ $isPaymentPending ? 'is-pending' : '' }}" style="--tracking-progress: {{ $timelineProgress }}%">
                    @foreach ($trackingSteps as $index => $step)
                        @php
                            $stepDone = $currentStep >= 0 && $index < $currentStep;
                            $stepCurrent = $index === $currentStep;
                            $stepDate = match ($index) {
                                0 => $order->confirmed_at,
                                1 => $order->qc_at,
                                2 => $order->shipped_at,
                                4 => $order->completed_at,
                                default => null,
                            };
                            if ($order->order_status === 'completed' && $index === 3) $stepDone = true;
                        @endphp
                        <div class="tracking-timeline-step {{ $stepDone ? 'is-done' : '' }} {{ $stepCurrent ? 'is-current' : '' }}">
                            <div class="tracking-timeline-marker">@if($stepDone)✓@elseif($index === 0)⌂@elseif($index === 1)⚒@elseif($index < 4)▱@else⌖@endif</div>
                            <div class="tracking-timeline-copy"><b>{{ $step['title'] }}</b><small>{{ $stepDone ? 'Selesai' : ($stepCurrent ? 'Sedang berlangsung' : 'Menunggu') }}</small><p>{{ $step['subtitle'] }}</p>@if($stepDate)<time>{{ $stepDate->timezone(config('app.timezone'))->format('d M Y, H:i') }}</time>@endif</div>
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="tracking-detail-columns">
                <section class="tracking-activity-section">
                    <div class="tracking-section-heading"><div><span class="tracking-section-kicker">RIWAYAT STATUS</span><h2>Log Aktivitas Pelacakan</h2></div><span class="tracking-auto-label">Pembaruan pesanan</span></div>
                    <div class="tracking-activity-list">
                        @foreach ($activities as $activity)
                            <article class="tracking-activity-item"><span class="tracking-activity-marker"></span><div><header><b>{{ $activity['title'] }}</b><time>{{ $activity['date']->timezone(config('app.timezone'))->format('d M Y, H:i') }}</time></header><p>{{ $activity['description'] }}</p></div></article>
                        @endforeach
                    </div>
                </section>

                <aside class="tracking-products-section">
                    <div class="tracking-section-heading"><div><span class="tracking-section-kicker">RINGKASAN</span><h2>Daftar Karya Alas Kaki ({{ $order->items->sum('quantity') }} Pasang)</h2></div><span class="tracking-package-pill">{{ $order->order_status === 'completed' ? 'Diterima' : 'Pesanan' }}</span></div>
                    <div class="tracking-product-list">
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
                            <article class="tracking-product-row"><img src="{{ asset($orderImage) }}" alt="{{ $item->product_name }}"><div><small>{{ ucfirst($orderedProduct['category'] ?? 'Karya lokal') }} · Pilihan artisan</small><b>{{ $item->product_name }}</b><p>Ukuran {{ $item->size }} · {{ $item->quantity }} pasang</p></div><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></article>
                        @endforeach
                    </div>
                    <div class="tracking-price-breakdown"><div><span>Total produk</span><b>Rp {{ number_format($order->items->sum('subtotal'), 0, ',', '.') }}</b></div><div class="tracking-grand-total"><span>Total Pesanan</span><b>Rp {{ number_format($order->total, 0, ',', '.') }}</b></div></div>
                    <div class="tracking-order-actions"><a href="{{ route('orders.payment', $order) }}">▤ Rincian Pembayaran</a><a href="#tracking-progress">⌁ Pantau Pengiriman</a></div>
                </aside>
            </div>

            <div class="tracking-help-card"><span>✉</span><div><b>Perlu bantuan dengan pesanan ini?</b><small>Lihat rincian pembayaran atau hubungi layanan pelanggan kami.</small></div><a href="{{ route('orders.payment', $order) }}">Bantuan Pesanan ↗</a></div>
        </section>

        <section class="tracking-aftercare"><span class="tracking-aftercare-kicker">KARYA LOKAL, LANGKAH BERARTI</span><h2>Terima kasih telah mendukung pengrajin Nusantara.</h2><p>Setiap pesanan membantu menjaga karya dan keterampilan pengrajin lokal terus melangkah.</p><a href="{{ route('catalog.index') }}">Jelajahi koleksi lainnya <span>→</span></a><span class="tracking-aftercare-mark" aria-hidden="true">✳</span></section>
    </main>

    @include('components.storefront-footer')
    <script>
        document.querySelectorAll('[data-copy-order]').forEach(button => button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(button.dataset.copyOrder);
                button.textContent = '✓';
                setTimeout(() => button.textContent = '▢', 1500);
            } catch (_) {}
        }));
    </script>
</body>
</html>
