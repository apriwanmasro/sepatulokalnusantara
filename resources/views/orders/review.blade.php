<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173e32">
    <title>Ulasan Produk — {{ $order->order_number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="store-page orders-page-ref review-page">
    @include('components.storefront-header')

    @php
        $reviewProduct = \App\Http\Controllers\StorefrontController::products()[$activeItem->product_slug] ?? null;
        $reviewImage = match ($reviewProduct['category'] ?? '') {
            'sneakers' => 'images/Kategori Sneakers.png',
            'kasual' => 'images/Kategori Casual & Slip-on.png',
            'formal' => 'images/Kategori Formal & Derby.png',
            'sandal' => 'images/AB6AXuCYEFVuYnW50o4aIPMuXMytdBp8CJC61nhIjrNtPaFB0qmPbzkYT_SD4ek7Wni5FXdmSPQ_QC7FQl6u-fm4xSyk_k-eppP8_zmVQFd1D2YSX5RgWUz5N2JDZN9LdvrlQ6-usHT6C3B9hPtMFE2ntydEpX0iHM7q2C4N8dHrorRZUi9YoWzATiyo0sF2UbTW8DKZSXwyZzifwd5cWvhPHeGg.png',
            default => 'images/Hero.png',
        };
        $allItems = $order->items;
        $reviewedCount = $allItems->filter(fn ($item) => $item->review)->count();
    @endphp

    <main class="review-shell">
        <nav class="review-breadcrumb"><a href="{{ route('home') }}">Beranda</a><span>›</span><a href="{{ route('orders.index') }}">Pesanan Saya</a><span>›</span><a href="{{ route('orders.track', $order) }}">#{{ $order->order_number }}</a><span>›</span><b>Ulasan Produk</b></nav>

        <ol class="review-checkout-steps" aria-label="Tahapan pesanan">
            <li class="is-done"><i>✓</i><span>1. Keranjang</span></li><li class="is-done"><i>✓</i><span>2. Pengiriman</span></li><li class="is-done"><i>✓</i><span>3. Pembayaran</span></li><li class="is-active"><i>4</i><span>4. Ulasan &amp; Selesai</span></li>
        </ol>

        <header class="review-page-heading"><div><span class="review-heading-kicker">PESANAN SELESAI · PEMBELI TERVERIFIKASI</span><h1>Ulasan Produk &amp; Pengalaman Belanja</h1></div><span class="review-guarantee">✿ Jaminan Karya Artisan</span></header>

        @if (session('review_notice'))<div class="review-flash" role="status">{{ session('review_notice') }}</div>@endif

        <div class="review-item-tabs" role="navigation" aria-label="Pilih produk untuk diulas">
            @foreach ($allItems as $item)
                @php($itemProduct = \App\Http\Controllers\StorefrontController::products()[$item->product_slug] ?? null)
                @if ($item->review)
                    <span class="review-item-tab is-complete">✓ {{ $loop->iteration }}. {{ $item->product_name }} · Ulasan dikirim</span>
                @else
                    <a class="review-item-tab {{ $item->id === $activeItem->id ? 'is-active' : '' }}" href="{{ route('orders.reviews.create', [$order, 'item' => $item->id]) }}">{{ $item->id === $activeItem->id ? '✎' : '○' }} {{ $loop->iteration }}. {{ $item->product_name }} <small>{{ $item->id === $activeItem->id ? 'Sedang diulas' : 'Menunggu ulasan' }}</small></a>
                @endif
            @endforeach
        </div>

        <div class="review-layout">
            <form class="review-form" method="POST" action="{{ route('orders.reviews.store', $order) }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="order_item_id" value="{{ $activeItem->id }}">

                <section class="review-form-card review-quality-card">
                    <header class="review-card-heading"><span>1</span><div><h2>Penilaian Kualitas &amp; Kepuasan</h2><p>Bagaimana pengalamanmu memakai {{ $activeItem->product_name }}?</p></div><small>Wajib diisi</small></header>
                    <fieldset class="review-overall-rating"><legend class="sr-only">Nilai kepuasan keseluruhan</legend>
                        @for ($rating = 1; $rating <= 5; $rating++)
                            <label class="review-star-choice"><input type="radio" name="rating" value="{{ $rating }}" @checked((int) old('rating', 5) === $rating)><span aria-label="{{ $rating }} bintang">★</span></label>
                        @endfor
                    </fieldset>
                    <p class="review-rating-summary"><b id="review-rating-value">{{ old('rating', 5) }}/5</b> — <span id="review-rating-description">Sangat memuaskan</span></p>
                    @error('rating')<small class="review-error">{{ $message }}</small>@enderror
                </section>

                <section class="review-form-card">
                    <header class="review-card-heading"><span>2</span><div><h2>Karakteristik Produk &amp; Fitting</h2><p>Bagikan detail yang bisa membantu pembeli lain.</p></div><small>Wajib diisi</small></header>
                    <fieldset class="review-fit-field"><legend>Kesesuaian ukuran sepatu</legend>
                        @php($fitOptions = ['too_tight' => 'Terlalu sempit', 'slightly_tight' => 'Sedikit sempit', 'just_right' => 'Sangat pas', 'slightly_loose' => 'Sedikit longgar', 'too_loose' => 'Terlalu longgar'])
                        @foreach ($fitOptions as $value => $label)
                            <label><input type="radio" name="fit" value="{{ $value }}" @checked(old('fit', 'just_right') === $value)><span>{{ $label }}</span></label>
                        @endforeach
                    </fieldset>
                    @error('fit')<small class="review-error">{{ $message }}</small>@enderror

                    <div class="review-criteria-grid">
                        @foreach (['material_rating' => ['Material & bahan', 'Tekstur dan daya tahan bahan'], 'comfort_rating' => ['Kenyamanan', 'Kenyamanan sol saat dipakai'], 'craftsmanship_rating' => ['Kerapian pengerjaan', 'Detail jahitan dan finishing']] as $field => $criterion)
                            <fieldset class="review-criterion"><legend><b>{{ $criterion[0] }}</b><small>{{ $criterion[1] }}</small></legend><div class="review-score-options">@for ($score = 1; $score <= 5; $score++)<label><input type="radio" name="{{ $field }}" value="{{ $score }}" @checked((int) old($field, 5) === $score)><span>{{ $score }}</span></label>@endfor</div></fieldset>
                            @error($field)<small class="review-error">{{ $message }}</small>@enderror
                        @endforeach
                    </div>
                </section>

                <section class="review-form-card review-story-card">
                    <header class="review-card-heading"><span>3</span><div><h2>Cerita Pemakaian &amp; Foto</h2><p>Ceritakan pengalamanmu secara jujur dan bermanfaat.</p></div><small>Foto opsional</small></header>
                    <fieldset class="review-tags"><legend>Pilih hal yang paling kamu sukai</legend>
                        @foreach (['suede_lembut' => 'Suede lembut', 'sol_nyaman' => 'Sol nyaman', 'ukuran_pas' => 'Ukuran pas', 'jahitan_rapi' => 'Jahitan rapi', 'kemasan_aman' => 'Kemasan aman'] as $tag => $label)
                            <label><input type="checkbox" name="tags[]" value="{{ $tag }}" @checked(in_array($tag, old('tags', []), true))><span>+ {{ $label }}</span></label>
                        @endforeach
                    </fieldset>
                    @error('tags')<small class="review-error">{{ $message }}</small>@enderror

                    <label class="review-field-label" for="review-title">Judul Ulasan</label>
                    <input class="review-text-input" id="review-title" type="text" name="title" maxlength="120" value="{{ old('title') }}" placeholder="Contoh: Sepatu nyaman dan kualitasnya bagus" required>
                    @error('title')<small class="review-error">{{ $message }}</small>@enderror

                    <div class="review-body-label"><label class="review-field-label" for="review-body">Ulasan Lengkap</label><small><span id="review-char-count">{{ strlen(old('body', '')) }}</span>/1.000 karakter</small></div>
                    <textarea class="review-textarea" id="review-body" name="body" minlength="20" maxlength="1000" rows="5" placeholder="Ceritakan kualitas, kenyamanan, dan pengalamanmu menggunakan produk ini..." required>{{ old('body') }}</textarea>
                    @error('body')<small class="review-error">{{ $message }}</small>@enderror

                    <div class="review-photo-heading"><b>Foto produk saat dipakai (opsional)</b><small>Maksimal 5 foto, JPG, PNG atau WebP. Maksimal 10 MB per foto.</small></div>
                    <div class="review-photo-upload"><label for="review-photos"><span>▧</span><b>Tambah Foto</b><small>Pilih foto dari perangkatmu</small></label><input id="review-photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple hidden><div class="review-photo-previews" id="review-photo-previews"><div class="review-photo-tip"><span>✧</span><b>Tips Foto</b><small>Gunakan cahaya yang cukup agar detail produk terlihat.</small></div></div></div>
                    @error('photos')<small class="review-error">{{ $message }}</small>@enderror
                    @error('photos.*')<small class="review-error">{{ $message }}</small>@enderror
                </section>

                <button class="review-submit-button" type="submit">✿ {{ $pendingItems->count() > 1 ? 'Simpan Ulasan & Lanjutkan' : 'Kirim Ulasan' }} <span>→</span></button>
                <p class="review-privacy-note">▣ Data ulasanmu tersimpan dengan aman · Ulasan berasal dari pembeli terverifikasi</p>
            </form>

            <aside class="review-sidebar">
                <section class="review-summary-card"><header><h2>Ringkasan Pesanan</h2><small>{{ $order->items->sum('quantity') }} pasang sepatu</small></header>
                    <div class="review-summary-product"><img src="{{ asset($reviewImage) }}" alt="{{ $activeItem->product_name }}"><div><small>{{ strtoupper($reviewProduct['category'] ?? 'KARYA LOKAL') }} · ARTISAN NUSANTARA</small><b>{{ $activeItem->product_name }}</b><span>Ukuran {{ $activeItem->size }} · {{ $activeItem->quantity }} pasang</span><em>Produk sedang diulas</em></div><strong>Rp {{ number_format($activeItem->subtotal, 0, ',', '.') }}</strong></div>
                    <div class="review-total-row"><div><small>TOTAL PESANAN · #{{ $order->order_number }}</small><b>{{ $order->payment_status === 'berhasil' ? 'Pembayaran lunas' : 'Pesanan selesai' }}</b></div><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></div>
                </section>
                <section class="review-help-card"><b>Perlu bantuan dengan produk?</b><p>Jika ada kendala pada sepatu, kamu bisa kembali ke detail pelacakan pesanan.</p><a href="{{ route('orders.track', $order) }}">Kembali ke pelacakan ↗</a></section>
                <div class="review-verified-note">✓ Ulasan hanya dapat dikirim untuk produk dari pesanan yang telah diterima.</div>
            </aside>
        </div>
    </main>

    @include('components.storefront-footer')
    <script>
        const ratingDescriptions = {1:'Kurang memuaskan',2:'Cukup memuaskan',3:'Memuaskan',4:'Sangat memuaskan',5:'Sangat memuaskan'};
        const updateReviewStars = rating => document.querySelectorAll('.review-star-choice').forEach((choice, index) => {
            choice.classList.toggle('is-filled', index < Number(rating));
        });
        document.querySelectorAll('.review-star-choice input').forEach(input => input.addEventListener('change', () => {
            document.getElementById('review-rating-value').textContent = `${input.value}/5`;
            document.getElementById('review-rating-description').textContent = ratingDescriptions[input.value];
            updateReviewStars(input.value);
        }));
        updateReviewStars(document.querySelector('.review-star-choice input:checked')?.value || 5);
        const reviewBody = document.getElementById('review-body');
        reviewBody.addEventListener('input', () => document.getElementById('review-char-count').textContent = reviewBody.value.length);
        const photoInput = document.getElementById('review-photos');
        const previewBox = document.getElementById('review-photo-previews');
        photoInput.addEventListener('change', () => {
            previewBox.querySelectorAll('.review-photo-preview').forEach(preview => preview.remove());
            [...photoInput.files].slice(0, 5).forEach(file => {
                const preview = document.createElement('div');
                preview.className = 'review-photo-preview';
                const image = document.createElement('img');
                image.src = URL.createObjectURL(file);
                image.alt = file.name;
                preview.append(image);
                previewBox.prepend(preview);
            });
        });
    </script>
</body>
</html>
