<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderReviewController extends Controller
{
    public function create(Request $request, Order $order): View|RedirectResponse
    {
        $this->authorizeOrder($request, $order);
        abort_unless($order->order_status === 'completed', 403);

        $order->load(['items.review']);
        $pendingItems = $order->items->filter(fn (OrderItem $item) => ! $item->review)->values();

        if ($pendingItems->isEmpty()) {
            return redirect()->route('orders.reviews.success', $order);
        }

        $activeItemId = $request->integer('item');
        $activeItem = $pendingItems->firstWhere('id', $activeItemId) ?? $pendingItems->first();

        return view('orders.review', compact('order', 'pendingItems', 'activeItem'));
    }

    public function store(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrder($request, $order);
        abort_unless($order->order_status === 'completed', 403);

        $validated = $request->validate([
            'order_item_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'fit' => ['required', Rule::in(['too_tight', 'slightly_tight', 'just_right', 'slightly_loose', 'too_loose'])],
            'material_rating' => ['required', 'integer', 'between:1,5'],
            'comfort_rating' => ['required', 'integer', 'between:1,5'],
            'craftsmanship_rating' => ['required', 'integer', 'between:1,5'],
            'tags' => ['nullable', 'array', 'max:5'],
            'tags.*' => ['string', Rule::in(['suede_lembut', 'sol_nyaman', 'ukuran_pas', 'jahitan_rapi', 'kemasan_aman'])],
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'min:20', 'max:1000'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'body.min' => 'Ulasan lengkap minimal 20 karakter.',
            'photos.*.image' => 'Berkas yang diunggah harus berupa gambar.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 10 MB.',
        ]);

        $item = $order->items()->whereKey($validated['order_item_id'])->firstOrFail();
        abort_if($item->review()->exists(), 409, 'Ulasan untuk produk ini sudah dikirim.');

        $photoPaths = collect($request->file('photos', []))
            ->map(fn ($photo) => $photo->store('order-reviews', 'public'))
            ->all();

        OrderReview::create([
            'order_item_id' => $item->id,
            'user_id' => $request->user()->id,
            'rating' => $validated['rating'],
            'fit' => $validated['fit'],
            'material_rating' => $validated['material_rating'],
            'comfort_rating' => $validated['comfort_rating'],
            'craftsmanship_rating' => $validated['craftsmanship_rating'],
            'tags' => $validated['tags'] ?? [],
            'title' => $validated['title'],
            'body' => $validated['body'],
            'photos' => $photoPaths,
            'submitted_at' => now(),
        ]);

        $nextItem = $order->items()->whereDoesntHave('review')->first();
        if ($nextItem) {
            return redirect()->route('orders.reviews.create', [$order, 'item' => $nextItem->id])
                ->with('review_notice', 'Ulasan produk tersimpan. Silakan lanjutkan ulasan produk berikutnya.');
        }

        return redirect()->route('orders.reviews.success', $order);
    }

    public function success(Request $request, Order $order): View|RedirectResponse
    {
        $this->authorizeOrder($request, $order);
        abort_unless($order->order_status === 'completed', 403);

        $order->load(['items.review']);
        if ($order->items->contains(fn (OrderItem $item) => ! $item->review)) {
            return redirect()->route('orders.reviews.create', $order);
        }

        return view('orders.review-success', compact('order'));
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 404);
    }
}
