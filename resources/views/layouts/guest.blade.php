<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>RuangData — Kelola data lebih mudah</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <main class="auth-page">
            <div class="auth-shell">
                <a class="rd-brand auth-breeze-brand" href="{{ url('/') }}" aria-label="Laravel, kembali ke beranda">
                    <span class="rd-brand-mark auth-breeze-mark" aria-hidden="true">
                        <x-application-logo class="auth-breeze-logo" />
                    </span>
                </a>

                <section class="auth-card">
                    {{ $slot }}
                </section>

                <a class="auth-back" href="{{ url('/') }}">← Kembali ke beranda</a>
            </div>
        </main>
    </body>
</html>
