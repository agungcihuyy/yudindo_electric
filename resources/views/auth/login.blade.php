<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk Admin — Yudindo Elektrik</title>

        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        @fonts

        <style>
            @@keyframes login-rise {
                from { opacity: 0; transform: translateY(18px); }
                to { opacity: 1; transform: translateY(0); }
            }

            @@keyframes login-float {
                0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
                50% { transform: translate3d(0, -16px, 0) scale(1.05); }
            }

            @@keyframes login-sheen {
                from { transform: translateX(-140%) skewX(-18deg); }
                to { transform: translateX(260%) skewX(-18deg); }
            }

            .login-rise { animation: login-rise .7s cubic-bezier(.22, 1, .36, 1) both; }
            .login-float { animation: login-float 9s ease-in-out infinite; }
            .login-sheen { animation: login-sheen 3.4s ease-in-out 1s infinite; }

            /* Subtle angled cuts that give the backdrop and showcase photo their tilted diagonal split look. */
            .login-backdrop-slant { clip-path: polygon(0 0, 100% 0, calc(100% - 140px) 100%, 0 100%); }
            .login-panel-slant { clip-path: none; }

            @@media (min-width: 1024px) {
                .login-panel-slant { clip-path: polygon(0 0, 100% 0, calc(100% - 42px) 100%, 0 100%); }
            }

            @@media (prefers-reduced-motion: reduce) {
                .login-rise, .login-float, .login-sheen { animation: none !important; }
            }
        </style>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <script>
            (function () {
                const savedTheme = localStorage.getItem('yudindo_theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            })();
        </script>
    </head>
    <body class="min-h-screen bg-[#F4F4F1] font-sans text-[#112428] antialiased transition-colors duration-300 dark:bg-[#0B1215] dark:text-[#F1F5F9]">
        <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#F4F4F1] p-4 transition-colors duration-300 dark:bg-[#0B1215] sm:p-6 lg:p-10">
            {{-- Full-bleed split backdrop: slanted dark atmospheric image on the left, clean light/dark canvas on the right. --}}
            <div class="login-backdrop-slant pointer-events-none absolute inset-y-0 left-0 hidden w-[80%] overflow-hidden bg-[#0B1215] lg:block" aria-hidden="true">
                <img
                    src="{{ asset('images/gambaran.webp') }}"
                    alt=""
                    class="h-full w-full scale-105 object-cover object-right opacity-[0.88]"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-[#0B1215]/90 via-[#0B1215]/45 to-[#0B1215]/60"></div>
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(14,138,128,0.28),transparent_58%)]"></div>
            </div>

            <main
                x-data="loginScreen()"
                data-error="{{ $errors->first() }}"
                class="login-rise relative z-10 grid w-full max-w-[1060px] grid-cols-1 gap-0 overflow-hidden rounded-[28px] border border-[#112428]/[0.06] bg-white p-2.5 shadow-[0_24px_70px_rgba(17,36,40,0.16)] transition-colors duration-300 dark:border-white/10 dark:bg-[#131E24] sm:rounded-[34px] sm:p-3.5 lg:min-h-[620px] lg:grid-cols-2"
            >
                {{-- Interactive showcase panel with diagonal right edge --}}
                <section class="login-panel-slant relative flex min-h-[280px] flex-col justify-between overflow-hidden rounded-[22px] bg-[#0B1215] p-6 text-white sm:rounded-[26px] sm:p-8 lg:min-h-full lg:pr-14">
                    <template x-for="(slide, index) in slides" :key="'bg-' + index">
                        <img
                            x-show="currentSlide === index"
                            x-cloak
                            x-transition.opacity.duration.700ms
                            :src="slide.image"
                            :alt="slide.alt"
                            class="pointer-events-none absolute inset-0 h-full w-full scale-105 object-cover"
                        >
                    </template>

                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1215]/90 via-[#0B1215]/35 to-[#0B1215]/50" aria-hidden="true"></div>
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(14,138,128,0.22),transparent_55%)]" aria-hidden="true"></div>
                    <div class="login-float pointer-events-none absolute -right-16 -top-20 h-56 w-56 rounded-full bg-[#0E8A80]/20 blur-3xl" aria-hidden="true"></div>
                    <div class="login-float pointer-events-none absolute -bottom-24 -left-10 h-48 w-48 rounded-full bg-[#C97B3C]/20 blur-3xl" style="animation-delay: 1.2s" aria-hidden="true"></div>

                    <div class="login-rise relative z-10 flex items-center justify-between gap-3" style="animation-delay: 120ms">
                        <p class="text-xs font-semibold text-white/95 sm:text-sm">Produk Pilihan</p>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('home') }}" class="text-xs text-white/80 transition-colors hover:text-white">Beranda</a>
                            <a
                                href="{{ route('shop.index') }}"
                                class="rounded-full border border-white/40 px-4 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-white hover:text-[#112428]"
                            >
                                Lihat Katalog
                            </a>
                        </div>
                    </div>

                    <div class="login-rise relative z-10 flex items-end justify-between gap-4" style="animation-delay: 200ms">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#0E8A80] text-xs font-bold text-white" x-text="slide.tag">01</span>
                            <div class="min-w-0" aria-live="polite">
                                <p class="text-sm font-bold text-white" x-text="slide.title">Gerai Pedungan</p>
                                <p class="mt-0.5 text-[11px] leading-snug text-white/70" x-text="slide.subtitle">Solusi Elektronik Modern &amp; Bergaransi Resmi</p>
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <button
                                type="button"
                                x-on:click="prevSlide()"
                                class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-white/30 text-white transition-colors hover:border-white hover:bg-white/10"
                                aria-label="Slide sebelumnya"
                            >
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 12H5" />
                                    <path d="m12 19-7-7 7-7" />
                                </svg>
                            </button>
                            <button
                                type="button"
                                x-on:click="nextSlide()"
                                class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-white/30 text-white transition-colors hover:border-white hover:bg-white/10"
                                aria-label="Slide berikutnya"
                            >
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </section>

                {{-- Login form panel --}}
                <section class="flex flex-col justify-between rounded-[24px] bg-white px-6 py-8 transition-colors duration-300 dark:bg-[#131E24] sm:px-12 sm:py-10">
                    <div class="login-rise flex items-center justify-between gap-4" style="animation-delay: 160ms">
                        <span class="text-base font-extrabold uppercase tracking-tight text-[#112428] dark:text-white sm:text-lg">YUDINDO</span>
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                x-on:click="toggleTheme()"
                                class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-[#112428]/[0.12] text-[#112428] transition-all duration-200 hover:scale-105 hover:border-[#0E8A80]/50 dark:border-white/15 dark:text-white"
                                :aria-label="isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                                :title="isDark ? 'Mode Terang' : 'Mode Gelap'"
                            >
                                <svg x-show="!isDark" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                                </svg>
                                <svg x-show="isDark" x-cloak class="h-3.5 w-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="4" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
                                </svg>
                            </button>
                            <span class="flex items-center gap-1.5 rounded-full border border-[#112428]/[0.12] px-3 py-1 text-[11px] font-semibold text-[#112428] dark:border-white/15 dark:text-white">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#0E8A80]"></span>
                                ID
                            </span>
                        </div>
                    </div>

                    <div class="login-rise mx-auto my-auto w-full max-w-[340px] py-6" style="animation-delay: 220ms">
                        <h1 class="text-center text-3xl font-extrabold tracking-tight text-[#112428] dark:text-white sm:text-4xl">Halo Admin</h1>
                        <p class="mt-2 text-center text-xs text-[#5C6F73] dark:text-slate-400 sm:text-[13px]">Selamat datang di Portal Yudindo Elektrik</p>

                        @if (session('status'))
                            <div class="mt-6 rounded-xl border border-[#0E8A80]/[0.18] bg-[#E6F4F2] px-3.5 py-2.5 text-[11px] font-medium text-[#0B5F58]" role="status">
                                {{ session('status') }}
                            </div>
                        @endif

                        <div
                            x-show="errorMsg"
                            x-cloak
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="mt-6 flex items-start gap-2 rounded-xl border border-[#B23A12]/[0.18] bg-[#FDF1EC] px-3.5 py-2.5 text-[11px] font-medium text-[#8A2C0D]"
                            role="alert"
                        >
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 8v4" />
                                <path d="M12 16h.01" />
                            </svg>
                            <span x-text="errorMsg"></span>
                        </div>

                        <form method="POST" action="{{ route('login.store') }}" class="mt-7">
                            @csrf

                            <div class="login-rise" style="animation-delay: 260ms">
                                <label for="email" class="sr-only">Email</label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Email"
                                    x-on:input="errorMsg = null"
                                    x-bind:aria-invalid="errorMsg ? 'true' : 'false'"
                                    class="w-full rounded-xl border border-[#112428]/[0.15] bg-white px-4 py-3 text-xs text-[#112428] placeholder:text-[#5C6F73]/70 outline-none transition duration-200 focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 dark:border-white/15 dark:bg-[#0F171B] dark:text-white dark:placeholder:text-slate-400 sm:text-sm @error('email') border-[#B23A12] @enderror"
                                >
                            </div>

                            <div class="login-rise mt-3.5" style="animation-delay: 300ms">
                                <label for="password" class="sr-only">Password</label>
                                <div class="relative">
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        x-bind:type="showPassword ? 'text' : 'password'"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Password"
                                        x-on:input="errorMsg = null"
                                        x-bind:aria-invalid="errorMsg ? 'true' : 'false'"
                                        class="w-full rounded-xl border border-[#112428]/[0.15] bg-white px-4 py-3 pr-10 text-xs text-[#112428] placeholder:text-[#5C6F73]/70 outline-none transition duration-200 focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 dark:border-white/15 dark:bg-[#0F171B] dark:text-white dark:placeholder:text-slate-400 sm:text-sm @error('password') border-[#B23A12] @enderror"
                                    >
                                    <button
                                        type="button"
                                        x-on:click="showPassword = !showPassword"
                                        class="absolute right-2 top-1/2 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-lg text-[#5C6F73] transition-colors hover:bg-[#112428]/[0.04] hover:text-[#112428]"
                                        aria-label="Tampilkan atau sembunyikan password"
                                    >
                                        <svg x-show="!showPassword" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        <svg x-show="showPassword" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m3 3 18 18" />
                                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                                            <path d="M9.4 5.5A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a17.5 17.5 0 0 1-3.2 4.1" />
                                            <path d="M6.2 6.7A17.6 17.6 0 0 0 2 12s3.5 7 10 7a10.6 10.6 0 0 0 4.1-.8" />
                                        </svg>
                                    </button>
                                </div>
                                <a
                                    href="https://wa.me/{{ config('yudindo.brand.whatsapp') }}?text={{ urlencode('Halo admin Yudindo, saya lupa password dashboard.') }}"
                                    target="_blank"
                                    rel="noreferrer"
                                    class="mt-2 block text-right text-[11px] font-semibold text-[#0E8A80] hover:underline"
                                >
                                    Lupa password?
                                </a>
                            </div>

                            @if (! app()->isProduction())
                                <div class="my-5 flex items-center gap-3 text-[11px] text-[#5C6F73]">
                                    <span class="h-px flex-1 bg-[#112428]/10"></span>
                                    <span>atau</span>
                                    <span class="h-px flex-1 bg-[#112428]/10"></span>
                                </div>

                                <button
                                    type="submit"
                                    formaction="{{ route('login.demo') }}"
                                    formnovalidate
                                    class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#112428]/[0.15] px-4 py-2.5 text-xs font-semibold text-[#112428] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#F8F8F6] active:scale-[0.99] dark:border-white/15 dark:text-white dark:hover:bg-white/5"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" aria-hidden="true">
                                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47a5.57 5.57 0 0 1-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82Z" />
                                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09A11.99 11.99 0 0 0 12 24Z" />
                                        <path fill="#FBBC05" d="M5.27 14.29a7.2 7.2 0 0 1 0-4.58V6.62H1.29a11.99 11.99 0 0 0 0 10.76l3.98-3.09Z" />
                                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0A11.99 11.99 0 0 0 1.29 6.62l3.98 3.09C6.22 6.86 8.87 4.75 12 4.75Z" />
                                    </svg>
                                    Masuk Cepat (Akun Demo)
                                </button>
                            @endif

                            <button
                                type="submit"
                                class="group relative mt-4 w-full cursor-pointer overflow-hidden rounded-full bg-[#0E8A80] px-6 py-3.5 text-xs font-bold text-white shadow-[0_10px_24px_rgba(14,138,128,0.25)] transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#112428] active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#0E8A80]/20 sm:text-sm"
                            >
                                <span class="login-sheen pointer-events-none absolute inset-y-0 left-0 w-1/3 bg-white/20 blur-md" aria-hidden="true"></span>
                                <span class="relative z-10">Masuk ke Dashboard</span>
                            </button>
                        </form>

                        <p class="mt-4 text-center text-[11px] text-[#5C6F73] dark:text-slate-400">
                            Bukan pengelola gerai?
                            <a href="{{ route('home') }}" class="font-semibold text-[#0E8A80] hover:underline">Kembali ke Beranda</a>
                        </p>
                    </div>

                    <div class="login-rise flex items-center justify-center gap-3.5 pt-2" style="animation-delay: 320ms">
                        <a
                            href="https://wa.me/{{ config('yudindo.brand.whatsapp') }}"
                            target="_blank"
                            rel="noreferrer"
                            class="flex h-7 w-7 items-center justify-center rounded-full bg-[#112428] text-white transition-colors hover:bg-[#0E8A80]"
                            aria-label="WhatsApp Yudindo Elektrik"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.47-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.18-.3-.02-.46.13-.6.13-.14.3-.35.44-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.09 3.2 5.07 4.49.71.3 1.27.49 1.7.62.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.18-1.42-.08-.12-.28-.2-.57-.35M12.05 21.8h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.88 9.88m8.41-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.69 1.45c6.55 0 11.89-5.34 11.89-11.89 0-3.18-1.24-6.17-3.48-8.41Z" />
                            </svg>
                        </a>
                        <a
                            href="https://www.instagram.com/"
                            target="_blank"
                            rel="noreferrer"
                            class="flex h-7 w-7 items-center justify-center rounded-full bg-[#112428] text-white transition-colors hover:bg-[#0E8A80]"
                            aria-label="Instagram Yudindo Elektrik"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" />
                                <circle cx="12" cy="12" r="4" />
                                <path d="M17.5 6.5h.01" />
                            </svg>
                        </a>
                        <a
                            href="https://www.google.com/maps/search/?api=1&amp;query=Gerai+Pedungan+Denpasar"
                            target="_blank"
                            rel="noreferrer"
                            class="flex h-7 w-7 items-center justify-center rounded-full bg-[#112428] text-white transition-colors hover:bg-[#0E8A80]"
                            aria-label="Lokasi Gerai Pedungan di Google Maps"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                        </a>
                        <a
                            href="mailto:{{ config('yudindo.brand.email') }}"
                            class="flex h-7 w-7 items-center justify-center rounded-full bg-[#112428] text-white transition-colors hover:bg-[#0E8A80]"
                            aria-label="Email Yudindo Elektrik"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="m3 7 9 6 9-6" />
                            </svg>
                        </a>
                    </div>
                </section>
            </main>
        </div>

        <script>
            window.loginScreen = function () {
                return {
                    isDark: document.documentElement.classList.contains('dark'),
                    currentSlide: 0,
                    showPassword: false,
                    errorMsg: null,
                    slides: [
                        {
                            tag: '01',
                            title: 'Gerai Pedungan',
                            subtitle: 'Solusi Elektronik Modern & Bergaransi Resmi',
                            image: @js(asset('images/perdana.jpg')),
                            alt: 'Suasana Gerai Pedungan Yudindo Elektrik',
                        },
                        {
                            tag: '02',
                            title: 'Yudindo AI Advisor',
                            subtitle: 'Konsultasi Daya & Negosiasi Harga Hingga 20%',
                            image: @js(asset('images/gambaran.webp')),
                            alt: 'Showroom elektronik Yudindo Elektrik',
                        },
                        {
                            tag: '03',
                            title: 'Instalasi Profesional',
                            subtitle: 'Pemasangan Rapi Area Denpasar & Sekitarnya',
                            image: @js(asset('images/karyawan.png')),
                            alt: 'Teknisi Yudindo Elektrik saat instalasi perangkat',
                        },
                    ],

                    init() {
                        this.errorMsg = this.$el.dataset.error || null;
                    },

                    get slide() {
                        return this.slides[this.currentSlide];
                    },

                    nextSlide() {
                        this.currentSlide = (this.currentSlide + 1) % this.slides.length;
                    },

                    prevSlide() {
                        this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
                    },

                    toggleTheme() {
                        this.isDark = !this.isDark;
                        document.documentElement.classList.toggle('dark', this.isDark);
                        try {
                            localStorage.setItem('yudindo_theme', this.isDark ? 'dark' : 'light');
                        } catch (e) {
                            // Ignore storage errors
                        }
                    },
                };
            };
        </script>
    </body>
</html>
