<x-guest-layout>
    <div class="form-heading">
        <span class="form-kicker">SELAMAT DATANG KEMBALI</span>
        <h2>Masuk ke akunmu<span>.</span></h2>
        <p>Senang melihatmu lagi. Yuk, lanjutkan langkahmu.</p>
    </div>

    <x-auth-session-status class="notice-success" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf
        <div class="field-group">
            <label for="email">Alamat email</label>
            <div class="input-wrap"><svg viewBox="0 0 20 20" fill="none"><rect x="2.5" y="4" width="15" height="12" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="m3.5 5 6.5 5 6.5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com"></div>
            <x-input-error :messages="$errors->get('email')" class="field-error" />
        </div>
        <div class="field-group">
            <div class="label-row"><label for="password">Kata sandi</label><a href="{{ route('password.request') }}">Lupa kata sandi?</a></div>
            <div class="input-wrap"><svg viewBox="0 0 20 20" fill="none"><rect x="3.5" y="8.5" width="13" height="9" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M6.5 8.5V6a3.5 3.5 0 1 1 7 0v2.5M10 12v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi"></div>
            <x-input-error :messages="$errors->get('password')" class="field-error" />
        </div>
        <label class="check-row"><input type="checkbox" name="remember"><span class="custom-check"></span><span>Ingat saya</span></label>
        <button type="submit" class="submit-button">Masuk akun <span>→</span></button>
    </form>
    <div class="form-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></div>
</x-guest-layout>
