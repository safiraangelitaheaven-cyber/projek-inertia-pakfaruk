<x-guest-layout>
    <div class="auth-heading">
        <p class="auth-eyebrow">Mulai sekarang</p>
        <h1>Buat akun RuangData</h1>
        <p>Daftar untuk menyimpan dan mengelola data Anda dengan mudah.</p>
    </div>

    <form class="auth-form" method="POST" action="{{ route('register') }}">
        @csrf

        <div class="auth-field">
            <x-input-label for="name" value="Nama lengkap" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" placeholder="Nama Anda" required autofocus autocomplete="name" />
            <x-input-error class="auth-error" :messages="$errors->get('name')" />
        </div>

        <div class="auth-field">
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autocomplete="username" />
            <x-input-error class="auth-error" :messages="$errors->get('email')" />
        </div>

        <div class="auth-field">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" placeholder="Buat password" required autocomplete="new-password" />
            <x-input-error class="auth-error" :messages="$errors->get('password')" />
        </div>

        <div class="auth-field">
            <x-input-label for="password_confirmation" value="Konfirmasi password" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password" />
            <x-input-error class="auth-error" :messages="$errors->get('password_confirmation')" />
        </div>

        <div class="auth-actions">
            <a class="auth-link" href="{{ route('login') }}">Sudah punya akun?</a>
            <x-primary-button class="rd-button rd-button-primary">
                Buat akun
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
