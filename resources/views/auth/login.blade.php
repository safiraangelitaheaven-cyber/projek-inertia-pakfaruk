<x-guest-layout>
    <div class="auth-heading">
        <p class="auth-eyebrow">Selamat datang kembali</p>
        <h1>Masuk ke RuangData</h1>
        <p>Masuk untuk melihat dan mengelola data Anda.</p>
    </div>

    <x-auth-session-status class="auth-status" :status="session('status')" />

    <form class="auth-form" method="POST" action="{{ route('login') }}">
        @csrf

        <div class="auth-field">
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autofocus autocomplete="username" />
            <x-input-error class="auth-error" :messages="$errors->get('email')" />
        </div>

        <div class="auth-field">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" placeholder="Masukkan password Anda" required autocomplete="current-password" />
            <x-input-error class="auth-error" :messages="$errors->get('password')" />
        </div>

        <label class="auth-remember" for="remember_me">
            <input id="remember_me" type="checkbox" name="remember">
            <span>Ingat saya</span>
        </label>

        <div class="auth-actions">
            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">Lupa password?</a>
            @endif
            <x-primary-button class="rd-button rd-button-primary">
                Masuk
            </x-primary-button>
        </div>
    </form>

    <p class="auth-switch">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </p>
</x-guest-layout>
