@php($cartCount = collect(session('cart', []))->sum('quantity'))
<div class="announcement">Gratis ongkir untuk pesanan pertama <span>·</span> Bangga produk lokal Indonesia</div>
<header class="store-header">
    <a class="store-brand" href="{{ route('home') }}"><x-brand-logo /></a>
    <nav class="store-nav"><a href="{{ route('home') }}">Beranda</a><a class="{{ request()->routeIs('catalog.index') ? 'active' : '' }}" href="{{ route('catalog.index') }}">Katalog</a><a class="{{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Pesanan Saya</a><a href="{{ route('home') }}#tentang">Tentang Kami</a></nav>
    <div class="store-actions">
        <a class="cart-header-link" href="{{ route('cart.index') }}" aria-label="Keranjang belanja"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 8h16l-1.2 12H5.2L4 8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 9V6a3 3 0 0 1 6 0v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><span>Keranjang</span>@if ($cartCount)<b>{{ $cartCount }}</b>@endif</a>
        <x-account-logout-button class-name="catalog-user" :show-name="true" />
        <form method="POST" action="{{ route('logout') }}" onsubmit="return window.confirm('Yakin ingin keluar dari akun?')">@csrf<button class="store-outline-button" type="submit">Keluar</button></form>
    </div>
</header>
