<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="@yield('meta_description', 'Yudindo Elektrik — solusi elektronik untuk hunian dan kerja modern, dengan garansi resmi dan layanan purna jual.')">

        <title>@yield('title', 'Yudindo Elektrik — Solusi Elektronik Hunian & Kerja')</title>

        <meta property="og:type" content="website">
        <meta property="og:title" content="@yield('title', 'Yudindo Elektrik — Solusi Elektronik Hunian & Kerja')">
        <meta property="og:description" content="@yield('meta_description', 'Yudindo Elektrik — solusi elektronik untuk hunian dan kerja modern, dengan garansi resmi dan layanan purna jual.')">
        <meta property="og:locale" content="id_ID">

        <link rel="preconnect" href="https://fonts.bunny.net">
        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        @stack('head')
    </head>
    <body class="min-h-screen bg-[#FAFAFA] font-sans text-[#0F172A] antialiased">
        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-[#18181B] focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-white">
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
