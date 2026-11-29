<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="@yield('meta_description', 'AETHER Electronics — toko elektronik kurasi untuk audio, komputasi, smart home, dan aksesori premium di Indonesia.')">

        <title>@yield('title', 'AETHER Electronics — Curated Technology')</title>

        <meta property="og:type" content="website">
        <meta property="og:title" content="@yield('title', 'AETHER Electronics — Curated Technology')">
        <meta property="og:description" content="@yield('meta_description', 'AETHER Electronics — toko elektronik kurasi untuk audio, komputasi, smart home, dan aksesori premium di Indonesia.')">
        <meta property="og:locale" content="id_ID">

        <link rel="preconnect" href="https://fonts.bunny.net">
        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        @stack('head')
    </head>
    <body class="min-h-screen bg-[#FAFAF8] font-sans text-[#171717] antialiased">
        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-md focus:bg-[#171717] focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-white">
            Lewati ke konten utama
        </a>

        <x-navbar />

        <main id="main">
            @yield('content')
        </main>

        <x-footer />
        <x-gemini-advisor />

        @stack('scripts')
    </body>
</html>
