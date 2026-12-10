@props([
    'className' => 'product-header-icon product-header-user',
    'showName' => false,
])

<button type="button" class="{{ $className }} account-logout-trigger" aria-label="Profil {{ Auth::user()->name }}" x-data @click="$dispatch('open-modal', 'account-logout-confirm')">
    @if ($showName)
        <span class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span><span>{{ Auth::user()->name }}</span>
    @else
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
    @endif
</button>

<x-modal name="account-logout-confirm" focusable>
    <div class="account-logout-modal">
        <span class="account-logout-modal-icon" aria-hidden="true">↗</span>
        <span class="account-logout-modal-kicker">KONFIRMASI AKUN</span>
        <h2>Apakah Anda ingin keluar dari akun ini?</h2>
        <p>Sesi {{ Auth::user()->name }} akan diakhiri. Anda dapat masuk kembali kapan saja.</p>
        <div class="account-logout-modal-actions">
            <button type="button" class="account-logout-cancel" x-on:click="$dispatch('close-modal', 'account-logout-confirm')">Batal</button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="account-logout-confirm">Ya, keluar</button>
            </form>
        </div>
    </div>
</x-modal>
