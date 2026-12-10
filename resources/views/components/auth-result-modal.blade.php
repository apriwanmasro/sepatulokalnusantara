@php
    $notice = session('auth_notice');
    $modal = null;

    if ($notice === 'register-success') {
        $modal = ['success', 'AKUN BERHASIL DIBUAT', 'Pendaftaran Berhasil!', 'Selamat! Akun Anda telah aktif di Sepatu Lokal Nusantara. Silakan mulai menikmati kemudahan belanja karya artisan lokal.', 'Masuk ke Akun Sekarang'];
    } elseif ($notice === 'login-success') {
        $modal = ['success', 'AUTENTIKASI BERHASIL', 'Login Berhasil!', 'Selamat datang kembali di Sepatu Lokal Nusantara. Anda berhasil masuk ke akun Anda.', 'Lanjut ke Beranda'];
    } elseif (session('status') === 'password-updated' || $notice === 'password-reset-success') {
        $modal = ['success', 'KATA SANDI DIPERBARUI', 'Kata Sandi Berhasil Diperbarui!', 'Kata sandi akun Anda telah berhasil diubah. Silakan masuk kembali menggunakan kata sandi baru Anda.', 'Selesai'];
    } elseif (request()->routeIs('register') && $errors->any()) {
        $modal = ['error', 'PENDAFTARAN GAGAL', 'Akun Belum Berhasil Dibuat', $errors->first(), 'Periksa Kembali'];
    } elseif (request()->routeIs('login') && $errors->any()) {
        $modal = ['error', 'AUTENTIKASI GAGAL', 'Login Gagal', $errors->first(), 'Coba Lagi'];
    } elseif (request()->routeIs('profile.edit') && $errors->updatePassword->any()) {
        $modal = ['error', 'PEMBARUAN GAGAL', 'Kata Sandi Gagal Diperbarui', $errors->updatePassword->first(), 'Periksa Kembali'];
    } elseif ((request()->routeIs('password.request') || request()->routeIs('password.store')) && $errors->any()) {
        $modal = ['error', 'PEMBARUAN GAGAL', 'Kata Sandi Gagal Diperbarui', $errors->first(), 'Periksa Kembali'];
    }
@endphp

@if ($modal)
    <div class="result-modal-backdrop" data-result-modal role="presentation">
        <section class="result-modal result-modal--{{ $modal[0] }}" role="dialog" aria-modal="true" aria-labelledby="result-modal-title" aria-describedby="result-modal-message">
            <button class="result-modal-close" type="button" data-modal-close aria-label="Tutup">×</button>
            <div class="result-modal-icon" aria-hidden="true">{{ $modal[0] === 'success' ? '✓' : '!' }}</div>
            <span class="result-modal-kicker">{{ $modal[1] }}</span>
            <h2 id="result-modal-title">{{ $modal[2] }}</h2>
            <p id="result-modal-message">{{ $modal[3] }}</p>
            @if ($modal[0] === 'success' && $notice === 'register-success')
                <a class="result-modal-action" href="{{ route('dashboard') }}">{{ $modal[4] }} <span>→</span></a>
            @elseif ($modal[0] === 'success' && $notice === 'login-success')
                <a class="result-modal-action" href="{{ route('dashboard') }}">{{ $modal[4] }} <span>→</span></a>
            @elseif ($modal[0] === 'success' && $notice === 'password-reset-success')
                <a class="result-modal-action" href="{{ route('login') }}">Masuk ke Akun Saya <span>→</span></a>
            @else
                <button class="result-modal-action" type="button" data-modal-close>{{ $modal[4] }}</button>
            @endif
            <button class="result-modal-dismiss" type="button" data-modal-close>Tutup</button>
        </section>
    </div>
    <script>
        (() => {
            const modal = document.querySelector('[data-result-modal]');
            if (!modal) return;
            const close = () => modal.remove();
            modal.querySelectorAll('[data-modal-close]').forEach(button => button.addEventListener('click', close));
            modal.addEventListener('click', event => { if (event.target === modal) close(); });
            document.addEventListener('keydown', event => { if (event.key === 'Escape') close(); }, { once: true });
        })();
    </script>
@endif
