<x-guest-layout>
    <a class="back-link" href="{{ route('login') }}"><span>←</span> Kembali ke masuk</a>
    <div class="reset-icon"><svg viewBox="0 0 48 48" fill="none"><path d="M24 5 39 11v11c0 10-6.5 17-15 21C15.5 39 9 32 9 22V11l15-6Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><rect x="17" y="21" width="14" height="11" rx="2" stroke="currentColor" stroke-width="2"/><path d="M20 21v-3a4 4 0 1 1 8 0v3m-4 4v3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></div>
    <div class="form-heading">
        <span class="form-kicker">BANTUAN AKUN</span>
        <h2>Lupa kata sandi<span>?</span></h2>
        <p>Tenang, ini bisa terjadi. Masukkan email yang terhubung dengan akunmu dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.</p>
    </div>
    <x-auth-session-status class="notice-success" :status="session('status')" />
    <form method="POST" action="{{ route('password.email') }}" class="auth-form">
        @csrf
        <div class="field-group"><label for="email">Alamat email terdaftar</label><div class="input-wrap"><svg viewBox="0 0 20 20" fill="none"><rect x="2.5" y="4" width="15" height="12" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="m3.5 5 6.5 5 6.5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com"></div><x-input-error :messages="$errors->get('email')" class="field-error" /></div>
        <button type="submit" class="submit-button">Kirim tautan reset <span>→</span></button>
    </form>
    <div class="help-note"><span>?</span> Belum menerima email? Periksa folder spam atau coba lagi.</div>
</x-guest-layout>
