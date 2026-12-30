<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, follow">
        <title>@yield('code', 'Error') — @yield('title', 'Terjadi Kendala') · Yudindo Elektrik</title>

        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        @fonts

        <script>
            (function () {
                try {
                    document.documentElement.classList.toggle('dark', localStorage.getItem('yudindo_theme') === 'dark');
                    document.documentElement.setAttribute('lang', localStorage.getItem('yudindo_lang') === 'en' ? 'en' : 'id');
                } catch (e) {}
            })();
        </script>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css'])
        @endif
    </head>
    <body class="yudindo-dot-canvas min-h-screen bg-[#F8F8F6] font-sans text-[#112428] antialiased transition-colors duration-300 dark:bg-[#0B1215] dark:text-[#F4F4F1]">
        @php
            $whatsapp = config('yudindo.brand.whatsapp', '6282115668611');
            $homeUrl = url('/');
            $shopUrl = url('/belanja');
            $trackUrl = url('/lacak-pesanan');
        @endphp

        <div class="mx-auto flex min-h-screen w-full max-w-5xl flex-col justify-between px-6 py-8 sm:px-10 sm:py-11">
            {{-- Top Minimal Brand Bar (Cardless, hairline divider) --}}
            <header class="flex items-center justify-between gap-4 border-b border-[#112428]/10 pb-5 dark:border-white/10">
                <a href="{{ $homeUrl }}" class="inline-flex items-center gap-3 transition-opacity hover:opacity-80">
                    <img
                        src="{{ asset('images/yudindo-logo.png') }}"
                        alt="Yudindo Elektrik"
                        class="h-8 w-auto object-contain dark:brightness-110 sm:h-9"
                    >
                    <div class="leading-tight">
                        <span class="block text-sm font-extrabold tracking-tight text-[#112428] dark:text-[#F4F4F1]">Yudindo Elektrik</span>
                        <span class="block font-mono text-[10px] uppercase tracking-[0.16em] text-[#5C6F73] dark:text-slate-400">Pedungan · Denpasar Selatan</span>
                    </div>
                </a>

                <div class="flex items-center gap-4 text-xs">
                    <a
                        href="{{ $shopUrl }}"
                        class="hidden font-semibold text-[#5C6F73] transition-colors hover:text-[#0E8A80] dark:text-slate-400 dark:hover:text-[#2DD4BF] sm:inline"
                        data-i18n
                        data-id="Katalog"
                        data-en="Catalog"
                    >Katalog</a>
                    <a
                        href="{{ $trackUrl }}"
                        class="hidden font-semibold text-[#5C6F73] transition-colors hover:text-[#0E8A80] dark:text-slate-400 dark:hover:text-[#2DD4BF] sm:inline"
                        data-i18n
                        data-id="Lacak Pesanan"
                        data-en="Track Order"
                    >Lacak Pesanan</a>
                    <span class="font-mono text-[11px] font-bold uppercase tracking-[0.16em] text-[#0E8A80] dark:text-[#2DD4BF]">
                        HTTP @yield('code', '500')
                    </span>
                </div>
            </header>

            {{-- Full-Bleed Cardless Editorial Error Composition --}}
            <main class="my-auto py-12 sm:py-16">
                <div class="grid grid-cols-1 items-end gap-8 lg:grid-cols-12 lg:gap-12">
                    {{-- Left: Monumental Typographic Status Numeral --}}
                    <div class="lg:col-span-5">
                        <div class="inline-flex items-center gap-2.5 text-[#0E8A80] dark:text-[#2DD4BF]">
                            @yield('icon')
                            <span
                                class="font-mono text-[11px] font-bold uppercase tracking-[0.2em]"
                                data-i18n
                                data-id="@yield('eyebrow_id', 'Status Halaman')"
                                data-en="@yield('eyebrow_en', 'Page Status')"
                            >@yield('eyebrow_id', 'Status Halaman')</span>
                        </div>

                        <p
                            aria-hidden="true"
                            class="mt-3 select-none font-heading text-[clamp(5.75rem,20vw,10.5rem)] font-extrabold leading-[0.84] tracking-[-0.06em] text-[#112428] dark:text-[#F4F4F1]"
                        >
                            @yield('code', '500')
                        </p>

                        <div class="mt-5 h-[2px] w-16 bg-[#0E8A80] dark:bg-[#2DD4BF]" aria-hidden="true"></div>
                    </div>

                    {{-- Right: Editorial Message & Clean Action Row --}}
                    <div class="lg:col-span-7 lg:border-l lg:border-[#112428]/12 lg:pl-10 dark:lg:border-white/12">
                        <h1 class="font-heading text-3xl font-bold leading-[1.15] tracking-[-0.025em] text-[#112428] dark:text-[#F4F4F1] sm:text-4xl lg:text-[42px]">
                            <span
                                data-i18n
                                data-id="@yield('heading_id', 'Terjadi kendala saat memuat halaman')"
                                data-en="@yield('heading_en', 'Something went wrong while loading this page')"
                            >@yield('heading_id', 'Terjadi kendala saat memuat halaman')</span>
                            <span
                                class="font-serif font-normal italic text-[#0E8A80] dark:text-[#2DD4BF]"
                                data-i18n
                                data-id="@yield('heading_accent_id', '')"
                                data-en="@yield('heading_accent_en', '')"
                            >@yield('heading_accent_id', '')</span>
                        </h1>

                        <p
                            class="mt-4 max-w-xl text-sm leading-relaxed text-[#5C6F73] dark:text-slate-300 sm:text-base"
                            data-i18n
                            data-id="@yield('message_id', 'Silakan kembali ke beranda atau jelajahi katalog produk Yudindo Elektrik.')"
                            data-en="@yield('message_en', 'Please return to the homepage or browse the Yudindo Elektrik product catalog.')"
                        >
                            @yield('message_id', 'Silakan kembali ke beranda atau jelajahi katalog produk Yudindo Elektrik.')
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3.5">
                            @hasSection('primary_action')
                                @yield('primary_action')
                            @else
                                <a
                                    href="{{ $homeUrl }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-full bg-[#112428] px-6 py-3 text-xs font-bold text-white transition-colors hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] sm:text-sm"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m12 19-7-7 7-7" />
                                        <path d="M19 12H5" />
                                    </svg>
                                    <span data-i18n data-id="Kembali ke Beranda" data-en="Back to Home">Kembali ke Beranda</span>
                                </a>
                            @endif

                            <a
                                href="{{ $shopUrl }}"
                                class="inline-flex items-center justify-center gap-2 rounded-full border border-[#112428]/20 px-5 py-3 text-xs font-semibold text-[#112428] transition-colors hover:border-[#0E8A80] hover:text-[#0E8A80] dark:border-white/20 dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF] dark:hover:text-[#2DD4BF] sm:text-sm"
                            >
                                <span data-i18n data-id="Jelajahi Katalog" data-en="Browse Catalog">Jelajahi Katalog</span>
                            </a>

                            <a
                                href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Halo Yudindo Elektrik, saya butuh bantuan saat membuka halaman di website.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 px-1 py-2 text-xs font-semibold text-[#5C6F73] underline decoration-[#112428]/25 underline-offset-4 transition-colors hover:text-[#0E8A80] hover:decoration-[#0E8A80] dark:text-slate-400 dark:decoration-white/25 dark:hover:text-[#2DD4BF]"
                            >
                                <span data-i18n data-id="Chat WhatsApp" data-en="Chat WhatsApp">Chat WhatsApp</span>
                                <span aria-hidden="true">&nearr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </main>

            {{-- Bottom Minimal Hairline Footer --}}
            <footer class="flex flex-wrap items-center justify-between gap-2 border-t border-[#112428]/10 pt-5 text-xs text-[#5C6F73] dark:border-white/10 dark:text-slate-400">
                <span>&copy; {{ date('Y') }} Yudindo Elektrik</span>
                <span class="font-mono text-[11px]">Jl. Pulau Belitung, Pedungan, Denpasar Selatan</span>
            </footer>
        </div>

        <script>
            (function () {
                try {
                    if (localStorage.getItem('yudindo_lang') === 'en') {
                        document.querySelectorAll('[data-i18n]').forEach(function (el) {
                            var en = el.getAttribute('data-en');
                            if (en !== null && en !== '') {
                                el.textContent = en;
                            }
                        });
                    }
                } catch (e) {}
            })();
        </script>
    </body>
</html>
