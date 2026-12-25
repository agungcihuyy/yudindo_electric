<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Lupa Password — Yudindo Elektrik</title>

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

            .login-backdrop-slant { clip-path: polygon(0 0, 100% 0, 100% 62%, 0 76%); }
            .login-panel-slant { clip-path: none; }

            @@media (min-width: 1024px) {
                .login-backdrop-slant { clip-path: polygon(0 0, 100% 0, calc(100% - 140px) 100%, 0 100%); }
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
            {{-- Full-bleed split backdrop (Responsive + Desktop) --}}
            <div class="login-backdrop-slant pointer-events-none absolute inset-0 w-full overflow-hidden bg-[#09191F] lg:inset-y-0 lg:right-auto lg:w-[80%]" aria-hidden="true">
                <img
                    src="{{ asset('images/anjay/logain.png') }}"
                    alt=""
                    class="h-full w-full scale-105 object-cover object-center opacity-[0.88]"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-[#09191F]/90 via-[#09191F]/45 to-[#09191F]/60"></div>
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(14,138,128,0.28),transparent_58%)]"></div>
            </div>

            <main class="login-rise relative z-10 grid w-full max-w-[1060px] grid-cols-1 gap-0 overflow-hidden rounded-[28px] border border-[#112428]/[0.06] bg-white p-2.5 shadow-[0_24px_70px_rgba(17,36,40,0.16)] transition-colors duration-300 dark:border-white/10 dark:bg-[#131E24] sm:rounded-[34px] sm:p-3.5 lg:min-h-[620px] lg:grid-cols-2">
                {{-- Left Visual Panel (Desktop) --}}
                <section class="login-panel-slant relative hidden min-h-[280px] flex-col justify-between overflow-hidden rounded-[22px] bg-[#09191F] p-6 text-white sm:rounded-[26px] sm:p-8 lg:flex lg:min-h-full lg:pr-14">
                    <img
                        src="{{ asset('images/anjay/toko.jpeg') }}"
                        alt="Gerai Yudindo Elektrik"
                        class="pointer-events-none absolute inset-0 h-full w-full scale-105 object-cover"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-[#09191F]/90 via-[#09191F]/35 to-[#09191F]/50" aria-hidden="true"></div>
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(14,138,128,0.22),transparent_55%)]" aria-hidden="true"></div>
                    <div class="login-float pointer-events-none absolute -right-16 -top-20 h-56 w-56 rounded-full bg-[#0E8A80]/20 blur-3xl" aria-hidden="true"></div>

                    <div class="login-rise relative z-10 flex items-center justify-between gap-3" style="animation-delay: 120ms">
                        <p class="text-xs font-semibold text-white/95 sm:text-sm">Pemulihan Akun</p>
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

                    <div class="login-rise relative z-10 max-w-xs" style="animation-delay: 200ms">
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.2em] text-[#2DD4BF]">Keamanan Akun</p>
                        <p class="mt-2 text-lg font-bold leading-snug text-white">Atur ulang kata sandi dengan cepat dan aman.</p>
                    </div>
                </section>

                {{-- Right Forgot Password Form Panel --}}
                <section class="flex flex-col justify-between rounded-[24px] bg-white px-6 py-8 transition-colors duration-300 dark:bg-[#131E24] sm:px-12 sm:py-10">
                    <div class="login-rise flex items-center justify-between gap-3" style="animation-delay: 160ms">
                        <a href="{{ route('home') }}" class="group flex shrink-0 items-center" aria-label="Yudindo Elektrik — Beranda">
                            <img
                                src="{{ asset('images/yudindo-logo.png') }}"
                                alt="Yudindo Elektrik"
                                width="480"
                                height="156"
                                class="h-8 w-auto object-contain transition-transform duration-300 group-hover:-translate-y-0.5 dark:brightness-0 dark:invert sm:h-9"
                                loading="eager"
                                decoding="async"
                            >
                        </a>
                        <x-prefs-toggles />
                    </div>

                    <div class="login-rise mx-auto my-auto w-full max-w-[340px] py-6" style="animation-delay: 220ms">
                        <h1 class="text-center text-3xl font-extrabold tracking-tight text-[#112428] dark:text-white sm:text-4xl">Lupa Password</h1>
                        <p class="mt-2 text-center text-xs leading-relaxed text-[#5C6F73] dark:text-slate-400 sm:text-[13px]">
                            Masukkan email akun Anda. Kami akan mengirimkan tautan untuk membuat kata sandi baru.
                        </p>

                        @if (session('status'))
                            <div class="mt-6 rounded-xl border border-[#0E8A80]/25 bg-[#E6F4F2] px-3.5 py-3 text-xs font-medium text-[#0B5F58]" role="status">
                                <p>{{ session('status') }}</p>
                                @if (session('reset_link_preview'))
                                    <a
                                        href="{{ session('reset_link_preview') }}"
                                        class="mt-2.5 inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-[#0E8A80] px-3.5 py-2 text-xs font-bold text-white transition-colors hover:bg-[#112428]"
                                    >
                                        <span>Buka Tautan Reset Password</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                @endif
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mt-6 flex items-start gap-2 rounded-xl border border-[#B23A12]/[0.18] bg-[#FDF1EC] px-3.5 py-2.5 text-[11px] font-medium text-[#8A2C0D]" role="alert">
                                <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 8v4" />
                                    <path d="M12 16h.01" />
                                </svg>
                                <span>{{ $errors->first() }}</span>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}" class="mt-7">
                            @csrf

                            <div>
                                <label for="forgot-email" class="sr-only">Alamat Email</label>
                                <input
                                    id="forgot-email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email', $email ?? '') }}"
                                    required
                                    autofocus
                                    autocomplete="email"
                                    placeholder="Masukkan alamat email Anda"
                                    class="w-full rounded-xl border border-[#112428]/[0.15] bg-white px-4 py-3 text-xs text-[#112428] placeholder:text-[#5C6F73]/70 outline-none transition duration-200 focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 dark:border-white/15 dark:bg-[#112428] dark:text-white dark:placeholder:text-slate-400 sm:text-sm @error('email') border-[#B23A12] @enderror"
                                >
                            </div>

                            <button
                                type="submit"
                                class="group relative mt-5 w-full cursor-pointer overflow-hidden rounded-full bg-[#0E8A80] px-6 py-3.5 text-xs font-bold text-white shadow-[0_10px_24px_rgba(14,138,128,0.25)] transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#112428] active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#0E8A80]/20 sm:text-sm"
                            >
                                <span class="login-sheen pointer-events-none absolute inset-y-0 left-0 w-1/3 bg-white/20 blur-md" aria-hidden="true"></span>
                                <span class="relative z-10">Kirim Tautan Reset</span>
                            </button>
                        </form>

                        <p class="mt-5 text-center text-[11px] text-[#5C6F73] dark:text-slate-400">
                            Sudah ingat kata sandi?
                            <a href="{{ route('customer.login') }}" class="font-semibold text-[#0E8A80] hover:underline">Kembali ke Masuk</a>
                        </p>
                    </div>

                    <div class="pt-2 text-center text-[11px] text-[#5C6F73] dark:text-slate-500">
                        Yudindo Elektrik &middot; Keamanan Akun Pelanggan
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
