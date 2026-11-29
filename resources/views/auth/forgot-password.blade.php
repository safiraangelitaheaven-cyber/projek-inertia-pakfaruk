<x-guest-layout>
    <div class="auth-heading">
        <p class="auth-eyebrow">Bantuan akun</p>
        <h1>Lupa password?</h1>
        <p>Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat password baru.</p>
    </div>

    <x-auth-session-status class="auth-status" :status="session('status')" />

    <form class="auth-form" method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="auth-field">
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autofocus />
            <x-input-error class="auth-error" :messages="$errors->get('email')" />
        </div>

        <div class="auth-actions">
            <a class="auth-link" href="{{ route('login') }}">Kembali ke login</a>
            <x-primary-button class="rd-button rd-button-primary">
                Kirim tautan
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
