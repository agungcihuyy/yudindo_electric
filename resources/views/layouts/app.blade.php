<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="PT Yudindo Elektrik Nusantara — Distributor & Kontraktor Kelistrikan Resmi Berstandar SNI & K3 Sejak 2010.">

        <title>@yield('title', 'PT Yudindo Elektrik') — Power In Motion</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Space+Grotesk:wght@400;500;600;700&family=Syne:wght@700;800;900&display=swap" rel="stylesheet">
        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="w-full overflow-x-hidden bg-[#f3f2ec] text-[#111111] antialiased selection:bg-[#e62e2d] selection:text-white font-sans">

        {{-- ===== FLOATING PILL NAVBAR DENGAN GLASS EFFECT ===== --}}
        <header id="site-header" class="fixed inset-x-0 top-3 sm:top-5 z-50 px-4 sm:px-6 pointer-events-none transition-all duration-300">
            <div class="pointer-events-auto mx-auto max-w-[1140px]">
                <div id="header-inner" class="flex h-14 sm:h-16 items-center justify-between rounded-full border border-black/15 bg-[#f3f2ec]/75 px-5 sm:px-7 shadow-[0_12px_36px_rgba(0,0,0,0.08)] backdrop-blur-xl transition-all duration-300">
                    {{-- Logo --}}
                    <a href="{{ route('home') }}" class="group flex items-center gap-2 font-black text-[18px] sm:text-[20px] tracking-tighter text-black uppercase transition">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-black text-white text-[12px] group-hover:bg-[#e62e2d] transition">⚡</span>
                        <span>YUDINDO</span>
                        <span class="text-[11px] font-bold text-[#e62e2d] relative -top-1">®</span>
                    </a>

                    {{-- Navigation Links --}}
                    <nav class="hidden lg:flex items-center gap-6 text-[11px] font-bold uppercase tracking-[1.8px] text-black/85" id="desktop-nav">
                        <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home') ? 'is-active text-[#e62e2d]' : 'hover:text-[#e62e2d]' }} transition">HOME</a>
                        <span class="text-black/25">|</span>
                        <a href="{{ route('about') }}" class="nav-item {{ request()->routeIs('about') ? 'is-active text-[#e62e2d]' : 'hover:text-[#e62e2d]' }} transition">OUR STORY</a>
                        <span class="text-black/25">|</span>
                        <a href="{{ route('catalog') }}" class="nav-item flex items-center gap-1.5 {{ request()->routeIs('catalog', 'products') ? 'is-active text-[#e62e2d]' : 'hover:text-[#e62e2d]' }} transition">
                            <span>KATALOG &amp; CARI</span>
                            <span class="rounded-full bg-[#e62e2d] px-1.5 py-0.2 text-[9px] font-black text-white">8</span>
                        </a>
                        <span class="text-black/25">|</span>
                        <a href="{{ route('services') }}" class="nav-item {{ request()->routeIs('services') ? 'is-active text-[#e62e2d]' : 'hover:text-[#e62e2d]' }} transition">SERVICES</a>
                        <span class="text-black/25">|</span>
                        <a href="{{ route('contact') }}" class="nav-item {{ request()->routeIs('contact') ? 'is-active text-[#e62e2d]' : 'hover:text-[#e62e2d]' }} transition">KONTAK</a>
                    </nav>

                    {{-- Right Action CTA --}}
                    <div class="flex items-center gap-3">
                        <a href="{{ route('catalog') }}" class="hidden sm:inline-flex items-center gap-1.5 rounded-full border border-black/15 bg-white/80 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-wider text-black hover:border-black transition">
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                            <span>CARI</span>
                        </a>

                        <a href="{{ route('contact') }}" class="hidden md:inline-flex items-center gap-2 rounded-full bg-[#e62e2d] px-4 py-2 text-[11px] font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-black">
                            <span>HUBUNGI KAMI</span>
                            <span>→</span>
                        </a>

                        <button id="menu-toggle" class="flex h-9 w-9 items-center justify-center rounded-full border border-black/20 text-black lg:hidden hover:bg-black hover:text-white transition" aria-label="Menu" aria-expanded="false">
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path id="bar-1" d="M4 7h16"/><path id="bar-2" d="M4 12h16"/><path id="bar-3" d="M4 17h16"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Mobile Dropdown Menu (Glass Effect) --}}
                <nav id="mobile-menu" class="hidden mt-2 rounded-2xl border border-black/15 bg-[#f3f2ec]/90 p-5 shadow-[0_16px_40px_rgba(0,0,0,0.15)] backdrop-blur-2xl lg:hidden">
                    <div class="flex flex-col space-y-3 text-[13px] font-bold uppercase tracking-wider text-black">
                        <a href="{{ route('home') }}" class="mobile-link {{ request()->routeIs('home') ? 'text-[#e62e2d]' : '' }}">01 • Home</a>
                        <a href="{{ route('about') }}" class="mobile-link {{ request()->routeIs('about') ? 'text-[#e62e2d]' : '' }}">02 • Our Story</a>
                        <a href="{{ route('catalog') }}" class="mobile-link {{ request()->routeIs('catalog', 'products') ? 'text-[#e62e2d]' : '' }}">03 • Katalog &amp; Cari Produk</a>
                        <a href="{{ route('services') }}" class="mobile-link {{ request()->routeIs('services') ? 'text-[#e62e2d]' : '' }}">04 • Services &amp; K3</a>
                        <a href="{{ route('contact') }}" class="mobile-link text-[#e62e2d]">05 • Contact &amp; RFQ</a>
                    </div>
                </nav>
            </div>
        </header>

        {{-- ===== MAIN CONTENT (Offset for Floating Pill) ===== --}}
        <main class="w-full pt-20 sm:pt-24">
            @yield('content')
        </main>

        {{-- ===== FOOTER ===== --}}
        <footer class="w-full bg-[#f3f2ec] border-t border-black/20 px-6 py-10 sm:px-10 lg:px-14">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-6">
                <a href="{{ route('home') }}" class="flex items-center gap-1 font-black text-[18px] tracking-tighter text-black uppercase">
                    <span>YUDINDO</span>
                    <span class="text-[10px] font-bold text-[#e62e2d]">®</span>
                </a>

                <div class="flex flex-wrap items-center justify-center gap-6 text-[10.5px] font-bold uppercase tracking-[2px] text-black/70">
                    <a href="https://wa.me/6281234567890" target="_blank" class="hover:text-black">WHATSAPP</a>
                    <a href="mailto:halo@yudindoelektrik.co.id" class="hover:text-black">EMAIL</a>
                    <a href="{{ route('catalog') }}" class="hover:text-black">KATALOG &amp; PENCARIAN</a>
                    <a href="{{ route('about') }}" class="hover:text-black">CABANG JAKARTA &amp; SURABAYA</a>
                </div>

                <div class="text-[10px] font-mono uppercase tracking-[1px] text-black/50">
                    © 2026 PT YUDINDO ELEKTRIK NUSANTARA. ALL RIGHTS RESERVED.
                </div>
            </div>
        </footer>

        {{-- ===== SHARED STYLES ===== --}}
        <style>
            html { scroll-behavior: smooth; }
            .display-giant {
                font-family: 'Syne', 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
                font-weight: 900;
                font-size: clamp(48px, 8.5vw, 110px);
            }
            .display-sub {
                font-family: 'Syne', 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
                font-weight: 800;
                font-size: clamp(30px, 4vw, 50px);
            }
            .font-script { font-family: 'Caveat', cursive; }
            .nav-item { position: relative; padding-bottom: 2px; }
            .nav-item::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 2px; background: #e62e2d; transition: width 0.2s ease; }
            .nav-item:hover::after, .nav-item.is-active::after { width: 100%; }

            .is-scrolled #header-inner {
                background: rgba(255, 255, 255, 0.88);
                box-shadow: 0 16px 44px rgba(0, 0, 0, 0.12);
                border-color: rgba(0, 0, 0, 0.18);
            }

            .stacking-container { position: relative; width: 100%; margin: 0; padding: 0; }
            .stack-card-section { position: relative; width: 100%; margin: 0; border-radius: 0 !important; box-shadow: none !important; }
            @media (min-width: 768px) {
                .stack-card-section { position: sticky; top: 88px; }
            }
        </style>

        {{-- ===== SHARED JAVASCRIPT ===== --}}
        <script>
            (function () {
                var header = document.getElementById('site-header');
                var toggle = document.getElementById('menu-toggle');
                var menu = document.getElementById('mobile-menu');

                // Header scroll effect
                function onScroll() {
                    if (header) {
                        header.classList.toggle('is-scrolled', window.scrollY > 30);
                    }
                }
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();

                // Mobile Menu Toggle
                if (toggle && menu) {
                    toggle.addEventListener('click', function () {
                        var open = menu.classList.toggle('hidden');
                        toggle.setAttribute('aria-expanded', String(!open));
                    });
                    menu.addEventListener('click', function (e) {
                        if (e.target.tagName === 'A') { menu.classList.add('hidden'); }
                    });
                }
            })();
        </script>
        @stack('scripts')
    </body>
</html>
