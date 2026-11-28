<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="PT Yudindo Elektrik Nusantara — katalog pencarian peralatan kelistrikan bersertifikat SNI.">

        <title>@yield('title', 'PT Yudindo Elektrik') — Solusi Kelistrikan Anda</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="w-full overflow-x-clip bg-white text-[#202020] antialiased selection:bg-[#0065c2] selection:text-white">

        {{-- ===== HEADER ===== --}}
        <header id="site-header" class="site-header fixed inset-x-0 top-0 z-50 border-b border-[#e6e9ee] bg-white/95 backdrop-blur-xl transition-all duration-300">
            <div class="mx-auto flex h-[76px] max-w-[1320px] items-center justify-between gap-6 px-5 sm:px-8">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="PT Yudindo Elektrik">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#0065c2] text-white">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor" aria-hidden="true"><path d="M13 2 4 14h6l-1 8 9-12h-6l1-8Z"/></svg>
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="text-[18px] font-extrabold tracking-tight text-[#0c1b2e]">Yudindo<span class="text-[#0065c2]">.</span></span>
                        <span class="mt-1 text-[8.5px] font-bold uppercase tracking-[0.2em] text-[#5b6470]">Elektrik Nusantara</span>
                    </span>
                </a>

                <nav class="hidden items-center gap-6 xl:flex">
                    <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home', 'company.profile') ? 'is-active' : '' }}">Beranda</a>
                    <a href="{{ route('about') }}" class="nav-item {{ request()->routeIs('about') ? 'is-active' : '' }}">Tentang Kami</a>
                    <a href="{{ route('catalog') }}" class="nav-item {{ request()->routeIs('catalog') ? 'is-active' : '' }}">Katalog</a>
                    <a href="{{ route('products') }}" class="nav-item {{ request()->routeIs('products') ? 'is-active' : '' }}">Produk</a>
                    <a href="{{ route('contact') }}" class="nav-item {{ request()->routeIs('contact') ? 'is-active' : '' }}">Kontak</a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="{{ route('catalog') }}" class="hidden items-center gap-2 border-b border-[#0c1b2e]/30 pb-1 text-[11px] font-bold uppercase tracking-[0.14em] text-[#5b6470] transition hover:border-[#0065c2] hover:text-[#0065c2] sm:inline-flex">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        Cari Produk
                    </a>
                    <a href="https://wa.me/6281234567890?text=Halo%20Yudindo%20Elektrik%2C%20saya%20ingin%20bertanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-[#0065c2] px-5 py-2.5 text-[11px] font-bold uppercase tracking-[0.12em] text-white shadow-[0_12px_28px_rgba(0,101,194,.25)] transition hover:bg-[#0049a0]">
                        Pesan Grosir
                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <button id="menu-toggle" class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#0c1b2e]/15 text-[#0c1b2e] xl:hidden" aria-label="Buka navigasi" aria-expanded="false">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/></svg>
                    </button>
                </div>
            </div>

            <nav id="mobile-menu" class="mobile-menu mx-4 rounded-2xl border border-[#e6e9ee] bg-white px-6 shadow-lg xl:hidden">
                <a href="{{ route('home') }}" class="mobile-link">Beranda</a>
                <a href="{{ route('about') }}" class="mobile-link">Tentang Kami</a>
                <a href="{{ route('catalog') }}" class="mobile-link">Katalog &amp; Pencarian</a>
                <a href="{{ route('products') }}" class="mobile-link">Produk</a>
                <a href="{{ route('contact') }}" class="mobile-link font-bold text-[#0065c2]">Kontak &amp; Penawaran</a>
            </nav>
        </header>

        <main class="w-full pt-[76px]">
            @yield('content')
        </main>

        <footer class="border-t border-[#e6e9ee] bg-white px-5 py-10 sm:px-8">
            <div class="mx-auto flex max-w-[1320px] flex-col items-center justify-between gap-5 sm:flex-row">
                <a href="{{ route('home') }}" class="text-[16px] font-extrabold tracking-tight text-[#0c1b2e]">PT Yudindo Elektrik Nusantara<span class="text-[#0065c2]">.</span></a>
                <div class="flex flex-wrap items-center justify-center gap-6 text-[11px] font-bold uppercase tracking-[0.14em] text-[#5b6470]">
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="transition hover:text-[#0065c2]">WhatsApp</a>
                    <a href="mailto:halo@yudindoelektrik.co.id" class="transition hover:text-[#0065c2]">Email</a>
                    <a href="{{ route('catalog') }}" class="transition hover:text-[#0065c2]">Katalog</a>
                </div>
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#7a828c]">© {{ date('Y') }} PT Yudindo Elektrik Nusantara.</p>
            </div>
        </footer>

        <style>
            html { scroll-behavior: smooth; }
            body { font-family: 'Lato', ui-sans-serif, system-ui, sans-serif; }
            h1, h2, h3, h4, .font-heading { font-family: 'Montserrat', 'Lato', sans-serif; }

            .display-giant { font-size: clamp(42px, 7.2vw, 86px); font-weight: 800; line-height: .95; letter-spacing: -.03em; text-transform: uppercase; }
            .display-sub { font-size: clamp(28px, 4vw, 44px); font-weight: 800; line-height: 1.05; letter-spacing: -.025em; text-transform: uppercase; }

            .nav-item {
                position: relative;
                display: inline-block;
                padding-bottom: 5px;
                font-size: 12px;
                font-weight: 700;
                color: #3a3f47;
                transition: color .2s ease;
            }
            .nav-item::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                width: 0;
                height: 2px;
                border-radius: 2px;
                background: #0065c2;
                transition: width .25s ease;
            }
            .nav-item:hover, .nav-item.is-active { color: #0065c2; }
            .nav-item:hover::after, .nav-item.is-active::after { width: 100%; }

            .site-header.is-scrolled { box-shadow: 0 12px 34px rgba(11, 36, 29, .08); }

            .mobile-link {
                display: block;
                padding: 12px 0;
                font-size: 12px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .1em;
                color: #3a3f47;
                border-bottom: 1px solid #e6e9ee;
                transition: color .2s ease, padding-left .2s ease;
            }
            .mobile-link:last-child { border-bottom: 0; }
            .mobile-link:hover { color: #0065c2; padding-left: 5px; }
            .mobile-menu { max-height: 0; margin-top: 0; opacity: 0; overflow: hidden; border-width: 0; transition: max-height .35s ease, opacity .25s ease, margin-top .25s ease, border-width .2s ease; }
            .mobile-menu.is-open { max-height: 460px; margin-top: 8px; opacity: 1; border-width: 1px; }

            @media (prefers-reduced-motion: reduce) {
                html { scroll-behavior: auto; }
                .mobile-menu, .nav-item::after { transition: none !important; }
            }
        </style>

        <script>
            (function () {
                var header = document.getElementById('site-header');
                var toggle = document.getElementById('menu-toggle');
                var menu = document.getElementById('mobile-menu');

                function onScroll() {
                    if (header) { header.classList.toggle('is-scrolled', window.scrollY > 24); }
                }
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();

                function closeMenu() {
                    if (!menu || !toggle) { return; }
                    menu.classList.remove('is-open');
                    toggle.setAttribute('aria-expanded', 'false');
                }
                if (toggle && menu) {
                    toggle.addEventListener('click', function () {
                        var open = menu.classList.toggle('is-open');
                        toggle.setAttribute('aria-expanded', String(open));
                    });
                    menu.addEventListener('click', function (e) {
                        if (e.target.tagName === 'A') { closeMenu(); }
                    });
                    document.addEventListener('click', function (e) {
                        if (menu.classList.contains('is-open') && !header.contains(e.target)) { closeMenu(); }
                    });
                }
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') { closeMenu(); }
                });
            })();
        </script>
        @stack('scripts')
    </body>
</html>
