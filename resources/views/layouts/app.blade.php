<!DOCTYPE html>
<html lang="id">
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

        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        @fonts

        {{-- Anti-FOUC: apply the saved language before the stylesheet paints and keep public pages in light mode. --}}
        <script>
            (function () {
                try {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.classList.toggle(
                        'palette-warm',
                        localStorage.getItem('yudindo_palette') === 'warm'
                    );
                    document.documentElement.setAttribute(
                        'lang',
                        localStorage.getItem('yudindo_lang') === 'en' ? 'en' : 'id'
                    );
                } catch (error) {
                    // localStorage can be unavailable in privacy-restricted contexts.
                }
            })();
        </script>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        @stack('head')
    </head>
    <body class="min-h-screen bg-[#F8F8F6] font-sans text-[#112428] antialiased">
        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-[#18181B] focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-white">
            Lewati ke konten utama
        </a>

        @unless (request()->routeIs('admin.dashboard', 'checkout.index', 'payment.qris', 'payment.pay', 'payment.show'))
            <x-navbar />
        @endunless

        <div
            id="scroll-progress"
            class="fixed left-0 top-0 z-50 h-[2px] w-full origin-left bg-[#0E8A80] will-change-transform"
            style="transform: scaleX(0)"
            role="progressbar"
            aria-label="Kemajuan gulir halaman"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-valuenow="0"
        ></div>

        <main id="main" class="bg-[#F8F8F6]">
            @yield('content')
        </main>

        @unless (request()->routeIs('checkout.index', 'payment.qris', 'payment.pay', 'payment.show', 'customer.orders.index', 'customer.account.*'))
            <x-footer />
        @endunless
        <x-gemini-advisor />

        @stack('scripts')
    </body>
</html>
