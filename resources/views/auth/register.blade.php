<x-guest-layout>
    <div class="form-heading">
        <span class="form-kicker">MULAI PERJALANANMU</span>
        <h2>Buat akun baru<span>.</span></h2>
        <p>Bergabung dan temukan karya lokal favoritmu.</p>
    </div>

    <x-auth-session-status class="notice-success" :status="session('status')" />
    <form method="POST" action="{{ route('register') }}" class="auth-form register-form">
        @csrf
        <div class="field-group"><label for="name">Nama lengkap</label><div class="input-wrap"><svg viewBox="0 0 20 20" fill="none"><circle cx="10" cy="6" r="3" stroke="currentColor" stroke-width="1.5"/><path d="M3.5 17c.5-3.2 2.8-5 6.5-5s6 1.8 6.5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama sesuai identitas"></div><x-input-error :messages="$errors->get('name')" class="field-error" /></div>
        <div class="field-group"><label for="email">Alamat email</label><div class="input-wrap"><svg viewBox="0 0 20 20" fill="none"><rect x="2.5" y="4" width="15" height="12" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="m3.5 5 6.5 5 6.5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com"></div><x-input-error :messages="$errors->get('email')" class="field-error" /></div>
        <div class="field-group"><label for="password">Kata sandi</label><div class="input-wrap"><svg viewBox="0 0 20 20" fill="none"><rect x="3.5" y="8.5" width="13" height="9" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M6.5 8.5V6a3.5 3.5 0 1 1 7 0v2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter"></div><x-input-error :messages="$errors->get('password')" class="field-error" /></div>
        <div class="field-group"><label for="password_confirmation">Konfirmasi kata sandi</label><div class="input-wrap"><svg viewBox="0 0 20 20" fill="none"><rect x="3.5" y="8.5" width="13" height="9" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M6.5 8.5V6a3.5 3.5 0 1 1 7 0v2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi"></div><x-input-error :messages="$errors->get('password_confirmation')" class="field-error" /></div>
        <label class="check-row"><input type="checkbox" required><span class="custom-check"></span><span>Saya menyetujui <a href="#">Syarat &amp; Ketentuan</a></span></label>
        <button type="submit" class="submit-button">Buat akun <span>→</span></button>
    </form>
    <div class="form-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
</x-guest-layout>
