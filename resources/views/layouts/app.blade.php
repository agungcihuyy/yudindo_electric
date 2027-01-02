<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="@yield('meta_description', 'Yudindo Elektrik — solusi elektronik untuk hunian dan kerja modern, dengan garansi resmi dan layanan purna jual.')">

        <title>@yield('title', 'Yudindo Elektrik — Solusi Elektronik Hunian & Kerja')</title>
        <link rel="canonical" href="@yield('canonical', url()->current())">

        <meta property="og:site_name" content="Yudindo Elektrik">
        <meta property="og:type" content="@yield('og_type', 'website')">
        <meta property="og:url" content="@yield('canonical', url()->current())">
        <meta property="og:title" content="@yield('title', 'Yudindo Elektrik — Solusi Elektronik Hunian & Kerja')">
        <meta property="og:description" content="@yield('meta_description', 'Yudindo Elektrik — solusi elektronik untuk hunian dan kerja modern, dengan garansi resmi dan layanan purna jual.')">
        <meta property="og:image" content="@yield('og_image', asset('images/yudindo-logo.png'))">
        <meta property="og:locale" content="id_ID">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="@yield('title', 'Yudindo Elektrik — Solusi Elektronik Hunian & Kerja')">
        <meta name="twitter:description" content="@yield('meta_description', 'Yudindo Elektrik — solusi elektronik untuk hunian dan kerja modern, dengan garansi resmi dan layanan purna jual.')">
        <meta name="twitter:image" content="@yield('og_image', asset('images/yudindo-logo.png'))">

        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
        <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
        <meta name="theme-color" content="#112428">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="Yudindo">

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

        @php
            $accountCartState = \App\Http\Controllers\CustomerCartController::resolveAccountCart(request());
            $accountCartConfig = [
                'authenticated' => $accountCartState['authenticated'],
                'accountKey' => $accountCartState['accountKey'],
                'items' => $accountCartState['items'],
                'syncUrl' => route('customer.cart.update'),
            ];
        @endphp

        <script>
            window.yudindoCart = (function (config) {
                const accountKey = config.accountKey || 'guest';
                const isAuthenticated = Boolean(config.authenticated);
                const storageKey = `yudindo_cart:${accountKey}`;
                const legacyKey = 'yudindo_cart';
                const serverItems = Array.isArray(config.items) ? config.items : [];
                let syncTimer = null;

                const toSlug = (text) => String(text || '')
                    .replace(/\s*\([^)]*\)\s*$/, '')
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');

                const detailUrlFor = (item) => {
                    if (! item || typeof item !== 'object') {
                        return '/belanja';
                    }
                    if (item.detail_url && String(item.detail_url).trim() !== '') {
                        return String(item.detail_url).trim();
                    }
                    const slug = (item.slug && String(item.slug).trim()) || toSlug(item.name);
                    return slug ? `/produk/${encodeURIComponent(slug)}` : '/belanja';
                };

                const readJson = (key) => {
                    try {
                        const raw = JSON.parse(window.localStorage.getItem(key) || 'null');
                        return Array.isArray(raw) ? raw : null;
                    } catch {
                        return null;
                    }
                };

                const writeLocal = (items) => {
                    try {
                        const payload = JSON.stringify(items);
                        window.localStorage.setItem(storageKey, payload);
                        window.localStorage.setItem(legacyKey, payload);
                    } catch {
                        // Ignore storage errors in restricted contexts.
                    }
                };

                const pushToServer = (items, immediate = false) => {
                    if (! isAuthenticated || ! config.syncUrl) {
                        return;
                    }
                    const send = () => {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                        fetch(config.syncUrl, {
                            method: 'PUT',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                            },
                            keepalive: true,
                            body: JSON.stringify({ items }),
                        }).catch(() => {});
                    };
                    if (syncTimer) {
                        window.clearTimeout(syncTimer);
                    }
                    if (immediate) {
                        send();
                    } else {
                        syncTimer = window.setTimeout(send, 180);
                    }
                };

                const load = () => {
                    if (isAuthenticated) {
                        if (serverItems.length > 0) {
                            writeLocal(serverItems);
                            return serverItems.map((entry) => ({ ...entry }));
                        }

                        const guestItems = readJson('yudindo_cart:guest') || [];
                        if (guestItems.length > 0) {
                            writeLocal(guestItems);
                            try {
                                window.localStorage.removeItem('yudindo_cart:guest');
                            } catch {}
                            pushToServer(guestItems, true);
                            return guestItems.map((entry) => ({ ...entry }));
                        }

                        const accountLocal = readJson(storageKey) || [];
                        if (accountLocal.length > 0) {
                            pushToServer(accountLocal, true);
                            return accountLocal.map((entry) => ({ ...entry }));
                        }

                        writeLocal([]);
                        return [];
                    }

                    const guestItems = readJson(storageKey);
                    if (guestItems !== null) {
                        writeLocal(guestItems);
                        return guestItems.map((entry) => ({ ...entry }));
                    }

                    return [];
                };

                const save = (items, immediate = false) => {
                    const clean = Array.isArray(items) ? items : [];
                    writeLocal(clean);
                    pushToServer(clean, immediate);
                };

                return { load, save, detailUrlFor, accountKey, isAuthenticated };
            })(@js($accountCartConfig));
        </script>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        @stack('structured_data')
        @stack('head')
    </head>
    <body class="min-h-screen bg-[#F8F8F6] font-sans text-[#112428] antialiased">
        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-[#18181B] focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-white">
            Lewati ke konten utama
        </a>

        @unless (request()->routeIs('admin.dashboard', 'checkout.index', 'payment.qris', 'payment.pay', 'payment.show', 'customer.account.*'))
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

        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function () {
                    navigator.serviceWorker.register('/sw.js').catch(function () {
                        // Ignore service worker registration errors in unsupported contexts.
                    });
                });
            }
        </script>

        @stack('scripts')
    </body>
</html>
