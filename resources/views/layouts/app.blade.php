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
        <div class="rd-app">
            @include('layouts.navigation')

            @if (isset($header))
                <header class="rd-page-header">
                    <div class="rd-page-header-inner">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main class="rd-page-content">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
