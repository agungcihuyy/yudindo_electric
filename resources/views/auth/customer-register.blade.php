<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Daftar Akun Pelanggan — Yudindo Elektrik</title>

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
                try {
                    const saved = localStorage.getItem('yudindo_theme');
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    const isDark = saved ? saved === 'dark' : prefersDark;

                    document.documentElement.classList.toggle('dark', isDark);
                    document.documentElement.setAttribute(
                        'lang',
                        localStorage.getItem('yudindo_lang') === 'en' ? 'en' : 'id'
                    );
                } catch (error) {
                    // localStorage can be unavailable in privacy-restricted contexts.
                }
            })();
        </script>
    </head>
    <body class="min-h-screen bg-[#F4F4F1] font-sans text-[#112428] antialiased transition-colors duration-300 dark:bg-[#0B1215] dark:text-[#F4F4F1]">
        <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#F4F4F1] p-4 transition-colors duration-300 dark:bg-[#0B1215] sm:p-6 lg:p-10">
            {{-- Full-bleed split backdrop --}}
            <div class="login-backdrop-slant pointer-events-none absolute inset-y-0 left-0 hidden w-[80%] overflow-hidden bg-[#09191F] lg:block" aria-hidden="true">
                <img
                    src="{{ asset('images/anjay/logain.png') }}"
                    alt=""
                    class="h-full w-full scale-105 object-cover object-center opacity-[0.88]"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-[#09191F]/90 via-[#09191F]/45 to-[#09191F]/60"></div>
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(14,138,128,0.28),transparent_58%)]"></div>
            </div>

            <main
                x-data="customerRegisterScreen()"
                data-error="{{ $errors->first() }}"
                class="login-rise relative z-10 grid w-full max-w-[1060px] grid-cols-1 gap-0 overflow-hidden rounded-[28px] border border-[#112428]/[0.06] bg-white p-2.5 shadow-[0_24px_70px_rgba(17,36,40,0.16)] transition-colors duration-300 dark:border-white/10 dark:bg-[#131E24] sm:rounded-[34px] sm:p-3.5 lg:min-h-[620px] lg:grid-cols-2"
            >
                {{-- Left Interactive Showcase Panel --}}
                <section class="login-panel-slant relative hidden min-h-[280px] flex-col justify-between overflow-hidden rounded-[22px] bg-[#09191F] p-6 text-white sm:rounded-[26px] sm:p-8 lg:flex lg:min-h-full lg:pr-14">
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

                    <div class="absolute inset-0 bg-gradient-to-t from-[#09191F]/90 via-[#09191F]/35 to-[#09191F]/50" aria-hidden="true"></div>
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

                    <div class="login-rise relative z-10 flex items-end justify-end gap-4" style="animation-delay: 200ms">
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

                {{-- Right Customer Register Form Panel --}}
                <section class="flex flex-col justify-between rounded-[24px] bg-white px-6 py-8 transition-colors duration-300 dark:bg-[#131E24] sm:px-12 sm:py-9">
                    <div class="login-rise flex flex-wrap items-center justify-between gap-3" style="animation-delay: 160ms">
                        <a href="{{ route('home') }}" class="text-base font-extrabold uppercase tracking-tight text-[#112428] dark:text-white sm:text-lg">YUDINDO</a>
                        <div class="flex items-center gap-2.5">
                            <div class="flex items-center gap-2.5 lg:hidden">
                                <a href="{{ route('home') }}" class="text-xs font-medium text-[#5C6F73] transition-colors hover:text-[#112428] dark:text-slate-300 dark:hover:text-white">Beranda</a>
                                <a
                                    href="{{ route('shop.index') }}"
                                    class="rounded-full border border-[#112428]/20 px-3 py-1 text-[11px] font-semibold text-[#112428] transition-colors hover:border-[#0E8A80] hover:bg-[#0E8A80] hover:text-white dark:border-white/20 dark:text-white dark:hover:border-[#0E8A80] dark:hover:bg-[#0E8A80]"
                                >
                                    Lihat Katalog
                                </a>
                            </div>
                            <x-prefs-toggles on-light />
                        </div>
                    </div>

                    <div class="login-rise mx-auto my-auto w-full max-w-[350px] py-5" style="animation-delay: 220ms">
                        <h1 class="text-center text-3xl font-extrabold tracking-tight text-[#112428] dark:text-white sm:text-4xl">Buat Akun Baru</h1>
                        <p class="mt-2 text-center text-xs text-[#5C6F73] dark:text-slate-400 sm:text-[13px]">Daftar cepat untuk mulai belanja di Yudindo Elektrik</p>

                        <div
                            x-show="errorMsg"
                            x-cloak
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="mt-5 flex items-start gap-2 rounded-xl border border-[#B23A12]/[0.18] bg-[#FDF1EC] px-3.5 py-2.5 text-[11px] font-medium text-[#8A2C0D]"
                            role="alert"
                        >
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 8v4" />
                                <path d="M12 16h.01" />
                            </svg>
                            <span x-text="errorMsg"></span>
                        </div>

                        <form method="POST" action="{{ route('customer.register.store') }}" class="mt-6 space-y-3">
                            @csrf

                            <div>
                                <label for="reg-name" class="sr-only">Nama Lengkap</label>
                                <input
                                    id="reg-name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    required
                                    autofocus
                                    placeholder="Nama Lengkap"
                                    x-on:input="errorMsg = null"
                                    class="w-full rounded-xl border border-[#112428]/[0.15] bg-white px-4 py-2.5 text-xs text-[#112428] placeholder:text-[#5C6F73]/70 outline-none transition duration-200 focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 dark:border-white/15 dark:bg-[#112428] dark:text-white dark:placeholder:text-slate-400 sm:text-sm"
                                >
                            </div>

                            <div>
                                <label for="reg-email" class="sr-only">Email</label>
                                <input
                                    id="reg-email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    placeholder="Email"
                                    x-on:input="errorMsg = null"
                                    class="w-full rounded-xl border border-[#112428]/[0.15] bg-white px-4 py-2.5 text-xs text-[#112428] placeholder:text-[#5C6F73]/70 outline-none transition duration-200 focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 dark:border-white/15 dark:bg-[#112428] dark:text-white dark:placeholder:text-slate-400 sm:text-sm"
                                >
                            </div>

                            <div>
                                <label for="reg-phone" class="sr-only">Nomor WhatsApp / HP</label>
                                <input
                                    id="reg-phone"
                                    name="phone"
                                    type="tel"
                                    value="{{ old('phone') }}"
                                    required
                                    placeholder="Nomor WhatsApp / HP"
                                    x-on:input="errorMsg = null"
                                    class="w-full rounded-xl border border-[#112428]/[0.15] bg-white px-4 py-2.5 text-xs text-[#112428] placeholder:text-[#5C6F73]/70 outline-none transition duration-200 focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 dark:border-white/15 dark:bg-[#112428] dark:text-white dark:placeholder:text-slate-400 sm:text-sm"
                                >
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="relative">
                                    <label for="reg-password" class="sr-only">Password</label>
                                    <input
                                        id="reg-password"
                                        name="password"
                                        type="password"
                                        x-bind:type="showPassword ? 'text' : 'password'"
                                        required
                                        minlength="6"
                                        autocomplete="new-password"
                                        placeholder="Password"
                                        x-on:input="errorMsg = null"
                                        class="w-full rounded-xl border border-[#112428]/[0.15] bg-white px-4 py-2.5 pr-9 text-xs text-[#112428] placeholder:text-[#5C6F73]/70 outline-none transition duration-200 focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 dark:border-white/15 dark:bg-[#112428] dark:text-white dark:placeholder:text-slate-400 sm:text-sm"
                                    >
                                    <button
                                        type="button"
                                        x-on:click="showPassword = !showPassword"
                                        class="absolute right-1.5 top-1/2 flex h-7 w-7 -translate-y-1/2 cursor-pointer items-center justify-center rounded-lg text-[#5C6F73] hover:text-[#112428] dark:text-slate-400 dark:hover:text-white"
                                        aria-label="Tampilkan atau sembunyikan password"
                                    >
                                        <svg x-show="!showPassword" x-cloak class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        <svg x-show="showPassword" x-cloak class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m3 3 18 18" />
                                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                                        </svg>
                                    </button>
                                </div>

                                <div>
                                    <label for="reg-password-confirm" class="sr-only">Konfirmasi Password</label>
                                    <input
                                        id="reg-password-confirm"
                                        name="password_confirmation"
                                        type="password"
                                        x-bind:type="showPassword ? 'text' : 'password'"
                                        required
                                        minlength="6"
                                        autocomplete="new-password"
                                        placeholder="Ulangi Password"
                                        x-on:input="errorMsg = null"
                                        class="w-full rounded-xl border border-[#112428]/[0.15] bg-white px-4 py-2.5 text-xs text-[#112428] placeholder:text-[#5C6F73]/70 outline-none transition duration-200 focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 dark:border-white/15 dark:bg-[#112428] dark:text-white dark:placeholder:text-slate-400 sm:text-sm"
                                    >
                                </div>
                            </div>

                            <button
                                type="submit"
                                class="group relative mt-2 w-full cursor-pointer overflow-hidden rounded-full bg-[#0E8A80] px-6 py-3.5 text-xs font-bold text-white shadow-[0_10px_24px_rgba(14,138,128,0.25)] transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#112428] active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#0E8A80]/20 sm:text-sm"
                            >
                                <span class="login-sheen pointer-events-none absolute inset-y-0 left-0 w-1/3 bg-white/20 blur-md" aria-hidden="true"></span>
                                <span class="relative z-10">Daftar &amp; Lanjut Belanja</span>
                            </button>
                        </form>

                        {{-- Social Login (Google & GitHub) --}}
                        <div class="mt-4">
                            <div class="relative flex items-center justify-center">
                                <div class="h-px flex-1 bg-[#112428]/10 dark:bg-white/10"></div>
                                <span class="px-3 text-[11px] font-medium text-[#5C6F73] dark:text-slate-400">atau daftar dengan</span>
                                <div class="h-px flex-1 bg-[#112428]/10 dark:bg-white/10"></div>
                            </div>

                            <div class="mt-3 grid grid-cols-2 gap-2.5">
                                <a
                                    href="{{ route('customer.social.redirect', ['provider' => 'google']) }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#112428]/[0.15] bg-white px-3.5 py-2.5 text-xs font-semibold text-[#112428] transition-colors hover:border-[#0E8A80] hover:bg-[#F8F8F6] dark:border-white/15 dark:bg-[#112428] dark:text-white dark:hover:border-[#0E8A80]"
                                >
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.44a5.5 5.5 0 0 1-2.39 3.61v3h3.87c2.26-2.08 3.57-5.15 3.57-8.85Z" />
                                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.9l-3.87-3c-1.07.72-2.45 1.15-4.06 1.15-3.13 0-5.78-2.11-6.72-4.96H1.28v3.1A12 12 0 0 0 12 24Z" />
                                        <path fill="#FBBC05" d="M5.28 14.29A7.18 7.18 0 0 1 4.9 12c0-.79.14-1.56.38-2.29V6.61H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.39l4-3.1Z" />
                                        <path fill="#EA4335" d="M12 4.75c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.28 6.61l4 3.1C6.22 6.86 8.87 4.75 12 4.75Z" />
                                    </svg>
                                    <span>Google</span>
                                </a>

                                <a
                                    href="{{ route('customer.social.redirect', ['provider' => 'github']) }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#112428]/[0.15] bg-white px-3.5 py-2.5 text-xs font-semibold text-[#112428] transition-colors hover:border-[#0E8A80] hover:bg-[#F8F8F6] dark:border-white/15 dark:bg-[#112428] dark:text-white dark:hover:border-[#0E8A80]"
                                >
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.48 2 2 6.58 2 12.26c0 4.54 2.87 8.39 6.84 9.75.5.09.68-.22.68-.49 0-.24-.01-.88-.01-1.73-2.78.62-3.37-1.37-3.37-1.37-.45-1.18-1.11-1.49-1.11-1.49-.91-.64.07-.63.07-.63 1 .07 1.53 1.05 1.53 1.05.89 1.56 2.34 1.11 2.91.85.09-.66.35-1.11.63-1.37-2.22-.26-4.55-1.14-4.55-5.08 0-1.12.39-2.04 1.03-2.76-.1-.26-.45-1.3.1-2.71 0 0 .84-.27 2.75 1.05A9.36 9.36 0 0 1 12 6.84c.85 0 1.71.12 2.51.35 1.91-1.32 2.75-1.05 2.75-1.05.55 1.41.2 2.45.1 2.71.64.72 1.03 1.64 1.03 2.76 0 3.95-2.34 4.82-4.57 5.07.36.32.68.94.68 1.9 0 1.37-.01 2.48-.01 2.82 0 .27.18.59.69.49A10.02 10.02 0 0 0 22 12.26C22 6.58 17.52 2 12 2Z" />
                                    </svg>
                                    <span>GitHub</span>
                                </a>
                            </div>
                        </div>

                        <p class="mt-4 text-center text-[11px] text-[#5C6F73] dark:text-slate-400">
                            Sudah punya akun?
                            <a href="{{ route('customer.login') }}" class="font-semibold text-[#0E8A80] hover:underline">Masuk di sini</a>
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
                            href="https://www.instagram.com/tokoyudindoelectric/"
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
                            href="https://maps.app.goo.gl/ogGLnQ7ies8vqHd38"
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
            window.customerRegisterScreen = function () {
                return {
                    currentSlide: 0,
                    showPassword: false,
                    errorMsg: null,
                    slides: [
                        {
                            image: @js(asset('images/anjay/toko.jpeg')),
                            alt: 'Ilustrasi Gerai Pedungan Yudindo Elektrik',
                        },
                        {
                            image: @js(asset('images/anjay/logain.png')),
                            alt: 'Visual Portal Yudindo Elektrik',
                        },
                    ],

                    init() {
                        this.errorMsg = this.$el.dataset.error || null;
                    },

                    nextSlide() {
                        this.currentSlide = (this.currentSlide + 1) % this.slides.length;
                    },

                    prevSlide() {
                        this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
                    },
                };
            };
        </script>
    </body>
</html>
