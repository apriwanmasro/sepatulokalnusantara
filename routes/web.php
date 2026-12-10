<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\OrderReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/katalog', [StorefrontController::class, 'catalog'])->middleware('auth')->name('catalog.index');

Route::get('/dashboard', function () {
    return redirect()->route('catalog.index');
})->middleware('auth')->name('dashboard');

Route::post('/midtrans/notification', MidtransNotificationController::class)->name('midtrans.notification');
Route::get('/midtrans/notification', fn () => response()->json(['status' => 'ok']))
    ->name('midtrans.notification.health');

Route::middleware('auth')->group(function () {
    Route::get('/favorit', [StorefrontController::class, 'wishlist'])->name('wishlist.index');
    Route::post('/favorit/{slug}', [StorefrontController::class, 'addFavorite'])->name('wishlist.add');
    Route::delete('/favorit/{slug}', [StorefrontController::class, 'removeFavorite'])->name('wishlist.remove');
    Route::get('/produk/{slug}', [StorefrontController::class, 'show'])->name('products.show');
    Route::post('/keranjang/{slug}', [StorefrontController::class, 'addToCart'])->name('cart.add');
    Route::get('/keranjang', [StorefrontController::class, 'cart'])->name('cart.index');
    Route::get('/checkout', [StorefrontController::class, 'checkout'])->name('checkout.show');
    Route::post('/checkout', [StorefrontController::class, 'placeOrder'])->name('checkout.store');
    Route::get('/pesanan/{order}', [StorefrontController::class, 'payment'])->name('orders.payment');
    Route::patch('/pesanan-saya/{order}/konfirmasi-diterima', [StorefrontController::class, 'confirmOrderReceived'])->name('orders.confirm-received');
    Route::get('/pesanan/{order}/metode-pembayaran', [StorefrontController::class, 'editPaymentMethod'])->name('orders.payment-method.edit');
    Route::patch('/pesanan/{order}/metode-pembayaran', [StorefrontController::class, 'changePaymentMethod'])->name('orders.payment-method');
    Route::post('/pesanan/{order}/buat-ulang-pembayaran', [StorefrontController::class, 'retryPayment'])->name('orders.payment.retry');
    Route::delete('/pesanan/{order}', [StorefrontController::class, 'deleteUnpaidOrder'])->name('orders.destroy');
    Route::get('/pesanan-saya', [StorefrontController::class, 'myOrders'])->name('orders.index');
    Route::get('/pesanan-saya/{order}/ulasan', [OrderReviewController::class, 'create'])->name('orders.reviews.create');
    Route::post('/pesanan-saya/{order}/ulasan', [OrderReviewController::class, 'store'])->name('orders.reviews.store');
    Route::get('/pesanan-saya/{order}/ulasan/selesai', [OrderReviewController::class, 'success'])->name('orders.reviews.success');
    Route::get('/pesanan-saya/{order}', [StorefrontController::class, 'trackOrder'])->name('orders.track');
    Route::patch('/keranjang/{key}', [StorefrontController::class, 'updateCart'])->name('cart.update');
    Route::delete('/keranjang/{key}', [StorefrontController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
