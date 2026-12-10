<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\MidtransPaymentService;

class StorefrontController extends Controller
{
    public static function products(): array
    {
        return [
            'arunika-classic-sneakers' => ['name' => 'Arunika Classic Sneakers', 'type' => 'Sneakers', 'price' => 389000, 'tone' => 'sage', 'category' => 'sneakers', 'badge' => 'BARU', 'color' => 'Hijau lumut', 'description' => 'Sneakers klasik yang ringan dan nyaman untuk menemani langkahmu. Dibuat dengan material pilihan oleh pengrajin lokal, dengan detail yang terinspirasi dari alam Nusantara.'],
            'senja-klasik' => ['name' => 'Karya Terracotta Slip-On', 'type' => 'Sepatu kasual', 'price' => 425000, 'tone' => 'sand', 'category' => 'kasual', 'badge' => 'TERLARIS', 'color' => 'Krem pasir', 'description' => 'Siluet klasik yang mudah dipadukan untuk berbagai suasana. Material lembut dan sol fleksibel memberikan kenyamanan dari pagi hingga sore.'],
            'jelajah-kota' => ['name' => 'Jelajah Kota', 'type' => 'Sneakers harian', 'price' => 359000, 'tone' => 'clay', 'category' => 'sneakers', 'badge' => 'PILIHAN', 'color' => 'Terracotta', 'description' => 'Teman serbaguna untuk menjelajahi kota. Dirancang dengan bantalan empuk dan konstruksi ringan agar nyaman dipakai sepanjang hari.'],
            'pijak-bumi' => ['name' => 'Pijak Bumi', 'type' => 'Sepatu kasual', 'price' => 415000, 'tone' => 'sage', 'category' => 'kasual', 'badge' => 'LOKAL', 'color' => 'Hijau alam', 'description' => 'Sepatu kasual berkarakter dengan warna yang terinspirasi bumi Indonesia. Setiap pasang dibuat dengan perhatian pada kenyamanan dan ketahanan.'],
            'pagi-cerah' => ['name' => 'Pagi Cerah', 'type' => 'Sandal harian', 'price' => 229000, 'tone' => 'sand', 'category' => 'sandal', 'badge' => 'BARU', 'color' => 'Natural', 'description' => 'Sandal ringan untuk menemani aktivitas harian. Bentuk ergonomis dan bahan pilihan memberi pijakan yang nyaman.'],
            'ruang-gerak' => ['name' => 'Ruang Gerak', 'type' => 'Sneakers ringan', 'price' => 379000, 'tone' => 'clay', 'category' => 'sneakers', 'badge' => 'FAVORIT', 'color' => 'Cokelat tanah', 'description' => 'Sneakers ringan dengan ruang gerak yang leluasa. Dibuat untuk kamu yang aktif dan menghargai karya pengrajin lokal.'],
            'welden-heritage-derby' => ['name' => 'Welden Heritage Derby', 'type' => 'Formal & Derby', 'price' => 589000, 'tone' => 'clay', 'category' => 'formal', 'badge' => 'HANDCRAFTED', 'color' => 'Charcoal', 'description' => 'Sepatu derby kulit berkarakter dengan konstruksi kokoh dan sentuhan akhir rapi, dibuat oleh perajin lokal untuk acara formal maupun keseharian.'],
        ];
    }

    public function catalog(): View
    {
        $products = self::products();
        $catalogSlugs = [
            'arunika-classic-sneakers',
            'senja-klasik',
            'welden-heritage-derby',
            'pagi-cerah',
        ];

        return view('catalog', ['products' => array_intersect_key($products, array_flip($catalogSlugs))]);
    }

    public function wishlist(Request $request): View
    {
        $products = self::products();
        $favorites = collect($request->session()->get('favorites', []))
            ->filter(fn ($slug) => isset($products[$slug]))
            ->unique()
            ->mapWithKeys(fn ($slug) => [$slug => $products[$slug]]);

        return view('wishlist.index', ['favorites' => $favorites]);
    }

    public function addFavorite(Request $request, string $slug): RedirectResponse
    {
        abort_unless(isset(self::products()[$slug]), 404);
        $favorites = collect($request->session()->get('favorites', []))
            ->push($slug)
            ->unique()
            ->values()
            ->all();
        $request->session()->put('favorites', $favorites);

        return back()->with('wishlist_notice', 'Produk ditambahkan ke daftar favorit.');
    }

    public function removeFavorite(Request $request, string $slug): RedirectResponse
    {
        $favorites = collect($request->session()->get('favorites', []))
            ->reject(fn ($favorite) => $favorite === $slug)
            ->values()
            ->all();
        $request->session()->put('favorites', $favorites);

        return back()->with('wishlist_notice', 'Produk dihapus dari daftar favorit.');
    }

    public function show(string $slug): View|RedirectResponse
    {
        $products = self::products();
        abort_unless(isset($products[$slug]), 404);

        return view('products.show', ['product' => $products[$slug], 'slug' => $slug]);
    }

    public function addToCart(Request $request, string $slug): RedirectResponse
    {
        $product = self::products()[$slug] ?? abort(404);
        $validated = $request->validate([
            'size' => ['required', 'integer', 'in:38,39,40,41,42,43,44'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);
        $cart = $request->session()->get('cart', []);
        $key = $slug.'-'.$validated['size'];
        $cart[$key] = [
            'slug' => $slug,
            'size' => (int) $validated['size'],
            'quantity' => ($cart[$key]['quantity'] ?? 0) + (int) $validated['quantity'],
        ];
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('cart_notice', $product['name'].' berhasil ditambahkan ke keranjang.');
    }

    public function cart(Request $request): View
    {
        $products = self::products();
        $items = collect($request->session()->get('cart', []))
            ->filter(fn ($item) => isset($products[$item['slug']]))
            ->map(function ($item) use ($products) {
                $product = $products[$item['slug']];
                return $item + ['product' => $product, 'line_total' => $product['price'] * $item['quantity']];
            });

        return view('cart.index', ['items' => $items, 'subtotal' => $items->sum('line_total')]);
    }

    private function cartItems(Request $request)
    {
        $products = self::products();
        return collect($request->session()->get('cart', []))
            ->filter(fn ($item) => isset($products[$item['slug']]))
            ->map(function ($item) use ($products) {
                $product = $products[$item['slug']];
                return $item + ['product' => $product, 'line_total' => $product['price'] * $item['quantity']];
            });
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $items = $this->cartItems($request);
        if ($items->isEmpty()) return redirect()->route('cart.index')->with('cart_notice', 'Keranjang masih kosong.');
        return view('checkout.index', ['items' => $items, 'total' => $items->sum('line_total'), 'user' => $request->user()]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $items = $this->cartItems($request);
        if ($items->isEmpty()) return redirect()->route('cart.index')->with('cart_notice', 'Keranjang masih kosong.');
        $data = $request->validate([
            'recipient' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::in(['cod', 'va', 'qris'])],
        ]);
        $method = $data['payment_method'];
        $order = DB::transaction(function () use ($request, $data, $method, $items) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'SLN-'.strtoupper(Str::random(8)),
                'recipient' => $data['recipient'], 'phone' => $data['phone'], 'address' => $data['address'],
                'payment_method' => $method,
                'payment_status' => $method === 'cod' ? 'bayar_di_tempat' : 'menunggu_pembayaran',
                'order_status' => $method === 'cod' ? 'confirmed' : 'awaiting_payment',
                'confirmed_at' => $method === 'cod' ? now() : null,
                'total' => $items->sum('line_total'),
            ]);
            foreach ($items as $item) {
                $order->items()->create([
                    'product_slug' => $item['slug'], 'product_name' => $item['product']['name'],
                    'size' => $item['size'], 'quantity' => $item['quantity'],
                    'unit_price' => $item['product']['price'], 'subtotal' => $item['line_total'],
                ]);
            }
            return $order;
        });
        $request->session()->forget('cart');

        if ($method !== 'cod') {
            try {
                app(MidtransPaymentService::class)->createPayment($order);
            } catch (\Throwable $exception) {
                $this->logPaymentException($exception, $order);
                return redirect()->route('orders.payment', $order)
                    ->with('payment_error', 'Tautan Midtrans belum berhasil dibuat karena server tidak dapat terhubung. Pesanan tetap tersimpan; buka detail pesanan dan pilih “Coba buat tautan lagi” setelah koneksi server pulih.');
            }
        }

        return redirect()->route('orders.payment', $order);
    }

    public function payment(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        if ($order->payment_method !== 'cod' && $order->payment_status !== 'berhasil') {
            try {
                app(MidtransPaymentService::class)->syncStatus($order);
                $order->refresh();
            } catch (\Throwable $exception) {
                $this->logPaymentException($exception, $order);
            }
        }

        return view('checkout.payment', compact('order'));
    }

    public function editPaymentMethod(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless($this->isEditableUnpaidOrder($order), 403);

        $order->load('items');

        return view('checkout.payment-method', compact('order'));
    }

    public function changePaymentMethod(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless($this->isEditableUnpaidOrder($order), 403);

        $data = $request->validate([
            'payment_method' => ['required', Rule::in(['va', 'qris'])],
        ]);

        if ($data['payment_method'] === $order->payment_method) {
            return back()->with('order_action_notice', 'Metode pembayaran pesanan ini sudah dipilih.');
        }

        try {
            app(MidtransPaymentService::class)->cancelPayment($order);
        } catch (\DomainException $exception) {
            $order->refresh();
            return back()->with('order_action_error', $exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logPaymentException($exception, $order);
            return back()->with('order_action_error', 'Pembayaran lama belum dapat dibatalkan di Midtrans. Pesanan tidak diubah. Coba lagi setelah koneksi Midtrans tersedia.');
        }

        $gatewayOrderId = $order->order_number.'-P'.strtoupper(Str::random(6));
        $updated = DB::transaction(function () use ($order, $data) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();
            if (! $lockedOrder || ! $this->isEditableUnpaidOrder($lockedOrder)) {
                return false;
            }

            $lockedOrder->forceFill([
                'payment_method' => $data['payment_method'],
                'payment_status' => 'menunggu_pembayaran',
                'order_status' => 'awaiting_payment',
                'confirmed_at' => null,
                'midtrans_order_id' => null,
                'midtrans_transaction_id' => null,
                'midtrans_snap_token' => null,
                'midtrans_payment_url' => null,
                'payment_expires_at' => null,
            ])->save();

            return true;
        });

        if (! $updated) {
            $order->refresh();
            return back()->with('order_action_error', 'Status pesanan sudah berubah, jadi metode pembayaran tidak diganti.');
        }

        $order->refresh();
        try {
            app(MidtransPaymentService::class)->createPayment($order, $gatewayOrderId);
        } catch (\Throwable $exception) {
            $this->logPaymentException($exception, $order);
            return redirect()->route('orders.payment', $order)
                ->with('payment_error', 'Metode pembayaran sudah diganti, tetapi tautan baru belum berhasil dibuat. Coba buat ulang tautan pembayaran.');
        }

        return redirect()->route('orders.payment', $order)->with('order_action_notice', 'Metode pembayaran berhasil diganti.');
    }

    public function retryPayment(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless($this->isEditableUnpaidOrder($order), 403);

        try {
            app(MidtransPaymentService::class)->cancelPayment($order);
        } catch (\DomainException $exception) {
            $order->refresh();
            return back()->with('order_action_error', $exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logPaymentException($exception, $order);
            return back()->with('order_action_error', 'Tautan pembayaran lama belum dapat dibatalkan. Coba lagi setelah koneksi Midtrans tersedia.');
        }

        $gatewayOrderId = $order->order_number.'-P'.strtoupper(Str::random(6));
        $updated = DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();
            if (! $lockedOrder || ! $this->isEditableUnpaidOrder($lockedOrder)) {
                return false;
            }

            $lockedOrder->forceFill([
                'payment_status' => 'menunggu_pembayaran',
                'order_status' => 'awaiting_payment',
                'confirmed_at' => null,
                'midtrans_order_id' => null,
                'midtrans_transaction_id' => null,
                'midtrans_snap_token' => null,
                'midtrans_payment_url' => null,
                'payment_expires_at' => null,
            ])->save();

            return true;
        });

        if (! $updated) {
            return back()->with('order_action_error', 'Status pesanan sudah berubah. Muat ulang halaman dan periksa pesanan.');
        }

        $order->refresh();
        try {
            app(MidtransPaymentService::class)->createPayment($order, $gatewayOrderId);
        } catch (\Throwable $exception) {
            $this->logPaymentException($exception, $order);
            return redirect()->route('orders.payment', $order)
                ->with('payment_error', 'Tautan pembayaran belum berhasil dibuat. Pastikan koneksi Midtrans tersedia, lalu coba lagi.');
        }

        return redirect()->route('orders.payment', $order)->with('order_action_notice', 'Tautan pembayaran baru berhasil dibuat.');
    }

    public function deleteUnpaidOrder(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless($this->isEditableUnpaidOrder($order), 403);

        try {
            app(MidtransPaymentService::class)->cancelPayment($order);
        } catch (\DomainException $exception) {
            $order->refresh();
            return back()->with('order_action_error', $exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logPaymentException($exception, $order);
            return back()->with('order_action_error', 'Pembayaran belum dapat dibatalkan di Midtrans. Pesanan tidak dihapus. Coba lagi setelah koneksi Midtrans tersedia.');
        }

        $deleted = DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();
            if (! $lockedOrder || ! $this->isEditableUnpaidOrder($lockedOrder)) {
                return false;
            }

            $lockedOrder->delete();
            return true;
        });

        if (! $deleted) {
            return back()->with('order_action_error', 'Status pesanan sudah berubah. Pesanan tidak dihapus.');
        }

        return redirect()->route('orders.index')->with('order_action_notice', 'Pesanan yang belum dibayar berhasil dihapus.');
    }

    private function isEditableUnpaidOrder(Order $order): bool
    {
        return in_array($order->payment_method, ['va', 'qris'], true)
            && in_array($order->payment_status, ['menunggu_pembayaran', 'gagal', 'kedaluwarsa'], true)
            && in_array($order->order_status, ['awaiting_payment', 'payment_failed'], true);
    }

    public function myOrders(Request $request): View
    {
        $baseQuery = Order::where('user_id', $request->user()->id);
        $counts = [
            'all' => (clone $baseQuery)->count(),
            'unfinished' => (clone $baseQuery)->where('order_status', '!=', 'completed')->count(),
            'unpaid' => (clone $baseQuery)->whereIn('order_status', ['awaiting_payment', 'payment_failed'])->count(),
            'processing' => (clone $baseQuery)->whereIn('order_status', ['confirmed', 'craft_qc'])->count(),
            'shipping' => (clone $baseQuery)->where('order_status', 'shipping')->count(),
            'completed' => (clone $baseQuery)->where('order_status', 'completed')->count(),
        ];

        $filter = $request->query('status', 'all');
        if (! in_array($filter, ['all', 'unfinished', 'unpaid', 'processing', 'shipping', 'completed'], true)) {
            $filter = 'all';
        }
        $ordersQuery = (clone $baseQuery)->with('items');
        match ($filter) {
            'unfinished' => $ordersQuery->where('order_status', '!=', 'completed'),
            'unpaid' => $ordersQuery->whereIn('order_status', ['awaiting_payment', 'payment_failed']),
            'processing' => $ordersQuery->whereIn('order_status', ['confirmed', 'craft_qc']),
            'shipping' => $ordersQuery->where('order_status', 'shipping'),
            'completed' => $ordersQuery->where('order_status', 'completed'),
            default => null,
        };

        $orders = $ordersQuery->latest()->paginate(8)->withQueryString();

        foreach ($orders as $order) {
            if ($order->payment_method !== 'cod' && $order->payment_status !== 'berhasil' && $order->midtrans_order_id) {
                try {
                    app(MidtransPaymentService::class)->syncStatus($order);
                    $order->refresh();
                } catch (\Throwable $exception) {
                    $this->logPaymentException($exception, $order);
                }
            }
        }

        return view('orders.index', compact('orders', 'counts', 'filter'));
    }

    private function logPaymentException(\Throwable $exception, Order $order): void
    {
        $message = preg_replace('/(?:SB-)?Mid-server-[A-Za-z0-9._-]+/', '[redacted]', $exception->getMessage());

        Log::error('Midtrans payment operation failed.', [
            'order_number' => $order->order_number,
            'exception' => get_class($exception),
            'message' => $message,
        ]);
    }

    public function trackOrder(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        $order->load('items.review');
        if ($order->order_status === 'awaiting_payment') {
            $stages = [['key' => 'awaiting_payment', 'title' => 'Menunggu Pembayaran', 'description' => 'Selesaikan pembayaran melalui QRIS atau Virtual Account agar pesanan mulai diproses.', 'place' => 'Midtrans', 'date' => null]];
        } elseif ($order->order_status === 'payment_failed') {
            $stages = [['key' => 'payment_failed', 'title' => 'Pembayaran Belum Berhasil', 'description' => 'Pembayaran gagal atau kedaluwarsa. Buat pesanan baru untuk mencoba kembali.', 'place' => 'Midtrans', 'date' => null]];
        } else {
            $stages = [
                ['key' => 'confirmed', 'title' => 'Pesanan Dikonfirmasi', 'description' => 'Pesananmu sudah diterima dan masuk ke proses persiapan.', 'place' => 'Sepatu Lokal Nusantara', 'date' => $order->confirmed_at],
                ['key' => 'craft_qc', 'title' => 'Pemeriksaan Pengrajin', 'description' => 'Sepatu diperiksa kualitas dan kesesuaiannya sebelum dikirim.', 'place' => 'Sentra Cibaduyut', 'date' => $order->qc_at],
                ['key' => 'shipping', 'title' => 'Dalam Pengiriman', 'description' => 'Pesanan diserahkan kepada kurir untuk diantar ke alamatmu.', 'place' => $order->courier ?: 'Mitra logistik', 'date' => $order->shipped_at],
                ['key' => 'completed', 'title' => 'Pesanan Diterima', 'description' => 'Pesanan telah sampai dan proses pengiriman selesai.', 'place' => $order->recipient, 'date' => $order->completed_at],
            ];
        }
        $stageIndex = collect($stages)->search(fn ($stage) => $stage['key'] === $order->order_status);
        $stageIndex = $stageIndex === false ? 0 : $stageIndex;
        return view('orders.track', compact('order', 'stages', 'stageIndex'));
    }

    public function confirmOrderReceived(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        if ($order->order_status === 'completed') {
            return back()->with('order_notice', 'Pesanan ini sudah dikonfirmasi diterima. Silakan kirim ulasan produk.');
        }

        abort_unless(
            in_array($order->order_status, ['confirmed', 'craft_qc', 'shipping'], true)
                && in_array($order->payment_status, ['berhasil', 'bayar_di_tempat'], true),
            422,
            'Pesanan belum dapat dikonfirmasi diterima.'
        );

        $order->update([
            'order_status' => 'completed',
            'completed_at' => now(),
        ]);

        return redirect()->route('orders.track', $order)
            ->with('order_notice', 'Pesanan ditandai selesai. Kamu sekarang bisa mengirim ulasan produk.');
    }

    public function updateCart(Request $request, string $key): RedirectResponse
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:10']]);
        $cart = $request->session()->get('cart', []);
        abort_unless(isset($cart[$key]), 404);
        $cart[$key]['quantity'] = (int) $validated['quantity'];
        $request->session()->put('cart', $cart);

        return back()->with('cart_notice', 'Jumlah produk berhasil diperbarui.');
    }

    public function removeFromCart(Request $request, string $key): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        if (! array_key_exists($key, $cart)) {
            return redirect()->route('cart.index')->with('cart_notice', 'Produk tersebut sudah tidak ada di keranjang.');
        }

        unset($cart[$key]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('cart_notice', 'Produk berhasil dihapus dari keranjang.');
    }
}
