<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="PT Yudindo Elektrik Nusantara — distributor peralatan kelistrikan bersertifikat SNI untuk kebutuhan industri, gedung, dan residensial.">

        <title>{{ config('app.name', 'PT Yudindo Elektrik') }} — Solusi Kelistrikan Anda</title>

        <script>document.documentElement.classList.add('js');</script>

        <link rel="preconnect" href="https://fonts.bunny.net">
        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="w-full bg-white text-[#202020] antialiased selection:bg-[#0065c2] selection:text-white">

        {{-- ===== HEADER ===== --}}
        <header id="site-header" class="site-header is-transparent fixed inset-x-0 top-0 z-50 border-b border-transparent transition-all duration-300">
            <div class="mx-auto flex h-[76px] max-w-[1320px] items-center justify-between gap-6 px-5 sm:px-8">
                <a href="#home" class="flex shrink-0 items-center gap-3" aria-label="PT Yudindo Elektrik">
                    <span class="brand-mark flex h-10 w-10 items-center justify-center rounded-xl bg-[#0065c2] text-white transition-colors duration-300">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor" aria-hidden="true"><path d="M13 2 4 14h6l-1 8 9-12h-6l1-8Z"/></svg>
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="brand-title text-[18px] font-extrabold tracking-tight text-[#0c1b2e] transition-colors duration-300">Yudindo<span class="brand-accent text-[#0065c2]">.</span></span>
                        <span class="brand-sub mt-1 text-[8.5px] font-bold uppercase tracking-[0.2em] text-[#5b6470] transition-colors duration-300">Elektrik Nusantara</span>
                    </span>
                </a>

                <nav class="hidden items-center gap-6 xl:flex" id="desktop-nav">
                    <a href="#home" class="nav-link is-active" data-nav="home">Beranda</a>
                    <a href="#about" class="nav-link" data-nav="about">Tentang Kami</a>
                    <a href="{{ route('catalog') }}" class="nav-link">Katalog</a>
                    <a href="#produk" class="nav-link" data-nav="produk">Produk</a>
                    <a href="#berita" class="nav-link" data-nav="berita">Berita</a>
                    <a href="#faq" class="nav-link" data-nav="faq">FAQ</a>
                    <a href="#review" class="nav-link" data-nav="review">Review</a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="{{ route('catalog') }}" class="header-search hidden items-center gap-2 border-b border-[#0c1b2e]/30 pb-1 text-[11px] font-bold uppercase tracking-[0.14em] text-[#5b6470] transition hover:border-[#0065c2] hover:text-[#0065c2] sm:inline-flex">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        Cari Produk
                    </a>
                    <a href="#kontak" class="header-cta inline-flex items-center gap-2 rounded-full bg-[#0065c2] px-5 py-2.5 text-[11px] font-bold uppercase tracking-[0.12em] text-white transition hover:bg-[#0049a0]">
                        Pesan Grosir
                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <button id="menu-toggle" class="menu-button flex h-10 w-10 items-center justify-center rounded-xl border border-[#0c1b2e]/15 text-[#0c1b2e] xl:hidden" aria-label="Buka navigasi" aria-expanded="false">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/></svg>
                    </button>
                </div>
            </div>

            <nav id="mobile-menu" class="mobile-menu mx-4 rounded-2xl border border-[#e6e9ee] bg-white px-6 xl:hidden">
                <a href="#home" class="mobile-link">Beranda</a>
                <a href="#about" class="mobile-link">Tentang Kami</a>
                <a href="{{ route('catalog') }}" class="mobile-link">Katalog &amp; Pencarian</a>
                <a href="#produk" class="mobile-link">Produk</a>
                <a href="#berita" class="mobile-link">Berita</a>
                <a href="#faq" class="mobile-link">FAQ</a>
                <a href="#review" class="mobile-link">Review</a>
                <a href="#kontak" class="mobile-link font-bold text-[#0065c2]">Kontak &amp; Penawaran</a>
            </nav>
        </header>

        {{-- ===== 01 · HERO SLIDER ===== --}}
        @php
            $heroSlides = [
                [
                    'tagline' => 'Distributor Peralatan Kelistrikan',
                    'title' => 'Upgrade Proyek Kelistrikan Anda dengan Peralatan yang Tepat',
                    'subtitle' => 'Dari kontraktor hingga gedung komersial, kami sediakan kabel, breaker, dan panel bersertifikat SNI untuk kebutuhan Anda.',
                    'image' => 'https://images.unsplash.com/photo-1581092335397-9583fe92d232?auto=format&fit=crop&w=1800&q=85',
                ],
                [
                    'tagline' => 'Prinsipal Resmi Sejak 2010',
                    'title' => 'Distributor Peralatan Listrik Terpercaya di Indonesia',
                    'subtitle' => 'Bekerja langsung dengan prinsipal resmi. Produk original, stok jelas, dan pengiriman ke seluruh Indonesia.',
                    'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1800&q=85',
                ],
                [
                    'tagline' => 'Satu Tempat untuk Semua Kebutuhan',
                    'title' => 'Solusi Lengkap Kabel, Breaker, dan Panel Industri',
                    'subtitle' => 'Lengkapi kebutuhan distribusi daya, proteksi, otomasi, dan pencahayaan industri dari satu distributor yang sama.',
                    'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1800&q=85',
                ],
            ];
        @endphp

        <section id="home" class="relative min-h-[660px] overflow-hidden">
            <div class="absolute inset-0">
                @foreach ($heroSlides as $slide)
                    <div class="hero-slide {{ $loop->first ? 'is-active' : '' }}" style="background-image: url('{{ $slide['image'] }}')" aria-hidden="true"></div>
                @endforeach
            </div>
            <div class="hero-scrim absolute inset-0"></div>

            <div class="relative z-10 mx-auto grid min-h-[660px] max-w-[1320px] items-center px-5 pb-36 pt-32 sm:px-8">
                @foreach ($heroSlides as $slide)
                    <div class="hero-copy col-start-1 row-start-1 {{ $loop->first ? 'is-active' : '' }}">
                        <p class="hero-tagline">{{ $slide['tagline'] }}</p>
                        <h1 class="hero-headline mt-5 max-w-[900px] text-white">{{ $slide['title'] }}</h1>
                        <p class="mt-6 max-w-xl text-[15px] leading-[1.8] text-white/85 sm:text-[17px]">{{ $slide['subtitle'] }}</p>
                        <div class="mt-9 flex flex-wrap items-center gap-4">
                            <a href="{{ route('catalog') }}" class="inline-flex items-center gap-3 rounded-full bg-[#0065c2] px-7 py-3.5 text-[13px] font-bold text-white transition hover:bg-[#0049a0]">
                                Belanja Sekarang
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </a>
                            <a href="#about" class="inline-flex items-center gap-2 border-b border-white/50 pb-1 text-[12px] font-bold uppercase tracking-[0.14em] text-white transition hover:border-white">Kenali Kami</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="absolute bottom-28 right-5 z-20 flex items-center gap-2 sm:right-8">
                @foreach ($heroSlides as $slide)
                    <button type="button" class="hero-dot {{ $loop->first ? 'is-active' : '' }}" data-slide="{{ $loop->index }}" aria-label="Tampilkan slide {{ $loop->iteration }}"></button>
                @endforeach
            </div>
        </section>

        {{-- ===== STATS ===== --}}
        @php
            $stats = [
                ['value' => '500+', 'label' => 'Pelanggan Aktif', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>'],
                ['value' => '15+', 'label' => 'Tahun Pengalaman', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>'],
                ['value' => '100%', 'label' => 'Produk Original', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 3 8 4v5c0 5-3.4 8.3-8 9-4.6-.7-8-4-8-9V7l8-4Z"/><path d="m9 12 2 2 4-4"/></svg>'],
                ['value' => '6', 'label' => 'Cabang Kota', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5"/><path d="M9 10h.01M15 10h.01"/></svg>'],
            ];
        @endphp

        <section class="relative z-20 -mt-16 px-5 sm:px-8" aria-label="Statistik Yudindo Elektrik">
            <div class="mx-auto grid max-w-[1320px] grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-5">
                @foreach ($stats as $stat)
                    <div class="stat-card flex items-center gap-4 rounded-2xl border border-[#e6e9ee] bg-white p-4 sm:p-5">
                        <span class="stat-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#d4e7f8] bg-white text-[#0065c2] sm:h-12 sm:w-12">{!! $stat['icon'] !!}</span>
                        <span class="min-w-0">
                            <span class="block text-[22px] font-extrabold leading-none tracking-tight text-[#0c1b2e] sm:text-[28px]">{{ $stat['value'] }}</span>
                            <span class="mt-1.5 block text-[10px] font-bold uppercase tracking-[0.12em] text-[#5b6470] sm:text-[11px]">{{ $stat['label'] }}</span>
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ===== PRINCIPALS / CLIENTS ===== --}}
        @php
            $clients = ['Schneider Electric', 'ABB', 'Philips', 'Kabelindo', 'Supreme', 'Chint', 'Jembo', 'Epcos'];
        @endphp
        <section class="mt-14 border-y border-[#e6e9ee] bg-[#faf7f0] py-10">
            <p class="text-center text-[11px] font-bold uppercase tracking-[0.2em] text-[#5b6470]">Dipercaya oleh kontraktor, gedung, dan industri</p>
            <div class="clients-marquee mt-7 overflow-hidden">
                <div class="clients-track">
                    @foreach (range(1, 2) as $copy)
                        <div class="flex shrink-0 items-center gap-12 pr-12" aria-hidden="{{ $copy === 2 ? 'true' : 'false' }}">
                            @foreach ($clients as $client)
                                <span class="whitespace-nowrap text-[15px] font-extrabold uppercase tracking-[0.08em] text-[#9aa3ad]">{{ $client }}</span>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== STACKING SECTIONS: ABOUT → PRODUK → KEUNGGULAN → REVIEW ===== --}}
        <div id="company-stack-container" class="stacking-container relative w-full">

            {{-- 02 · ABOUT --}}
            <section id="about" class="stack-card-section" style="--stack-idx: 0; z-index: 10;">
                <div class="stack-face w-full overflow-hidden rounded-none border-x-0 border-y border-[#e6e9ee] bg-[#faf7f0] px-5 py-16 sm:px-8 lg:flex lg:min-h-[calc(100vh-150px)] lg:items-center lg:py-20">
                    <div class="mx-auto w-full max-w-[1320px]">
                    <div class="grid items-center gap-12 lg:grid-cols-[0.85fr_1.15fr] lg:gap-20">
                        <div class="reveal order-2 lg:order-1">
                            <div class="relative rounded-3xl border border-[#e6e9ee] bg-white p-3">
                                <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=85"
                                     alt="Tim Yudindo Elektrik di workshop"
                                     class="aspect-[4/5] w-full rounded-2xl object-cover sm:aspect-square" loading="lazy">
                                <span class="absolute bottom-6 left-6 rounded-full border border-[#e6e9ee] bg-white px-4 py-2 text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#0065c2]">Sejak 2010 • Mangga Dua</span>
                            </div>
                        </div>

                        <div class="reveal order-1 lg:order-2" style="--reveal-delay: 90ms">
                            <p class="section-label">Tentang Kami</p>
                            <h2 class="section-title mt-4">Our Story</h2>
                            <p class="section-intro mt-6 max-w-2xl">
                                Didirikan pada tahun 2010, <strong class="font-bold text-[#0c1b2e]">PT Yudindo Elektrik Nusantara</strong> tumbuh dari satu toko kecil menjadi distributor peralatan kelistrikan yang melayani kebutuhan industri, gedung komersial, dan residensial di seluruh Indonesia.
                            </p>
                            <p class="section-intro mt-4 max-w-2xl">
                                Kami bekerja langsung dengan prinsipal dan distributor resmi. Setiap produk original, bersegel, dan disertai sertifikat SNI/IEC — dengan stok yang jelas serta pengiriman yang bisa diandalkan.
                            </p>

                            <div class="mt-8 grid gap-3 sm:grid-cols-3">
                                @foreach (['Prinsipal resmi & segel pabrik', 'Sertifikat SNI/IEC per produk', 'Stok siap dari 6 cabang'] as $point)
                                    <div class="flex items-start gap-2.5 rounded-2xl border border-[#e6e9ee] bg-white p-4">
                                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-[#d4e7f8] bg-white text-[#0065c2]">
                                            <svg viewBox="0 0 24 24" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
                                        </span>
                                        <span class="text-[12px] font-semibold leading-[1.6] text-[#3a3f47]">{{ $point }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <a href="{{ route('catalog') }}" class="mt-8 inline-flex items-center gap-3 rounded-full border border-[#0065c2] bg-white px-6 py-3 text-[12px] font-bold text-[#0065c2] transition hover:bg-[#0065c2] hover:text-white">
                                Lihat Kami Menjual Apa
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 03 · PRODUK --}}
            @php
                $products = [
                    ['KABEL & WIRING', 'KABEL LISTRIK NYM & NYY', 'Kabelindo / Supreme', 'SNI • 0.6/1 kV', 'https://images.unsplash.com/photo-1581092335397-9583fe92d232?auto=format&fit=crop&w=700&q=80'],
                    ['PROTEKSI', 'MINIATURE CIRCUIT BREAKER', 'Schneider / ABB', 'IEC 60898', 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80'],
                    ['DAYA MENENGAH', 'MOULDED CASE BREAKER', 'Compact NSX / ABB', '16–1600A', 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=700&q=80'],
                    ['DAYA UTAMA', 'AIR CIRCUIT BREAKER', 'Masterpact / Emax', '800–6300A', 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=700&q=80'],
                    ['PANEL UTAMA', 'PANEL LVMDP CUSTOM', 'Fabrikasi Yudindo', 'PUIL 2020', 'https://images.unsplash.com/photo-1581092335397-9583fe92d232?auto=format&fit=crop&w=700&q=80'],
                    ['OTOMASI', 'PANEL ATS – AMF GENSET', 'DeepSea / SmartGen', '20–2000 kVA', 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=700&q=80'],
                    ['EFISIENSI', 'PANEL KAPASITOR BANK', 'Epcos / Schneider', '50–800 kVAR', 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80'],
                    ['LIGHTING', 'LAMPU LED HIGH-BAY', 'Philips / Osram', 'IP65 • 100–200W', 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=700&q=80'],
                ];
            @endphp
            <section id="produk" class="stack-card-section" style="--stack-idx: 1; z-index: 11;">
                <div class="stack-face w-full overflow-hidden rounded-none border-x-0 border-y border-[#e6e9ee] bg-[#eef5fb] px-5 py-16 sm:px-8 lg:min-h-[calc(100vh-150px)] lg:py-20">
                    <div class="mx-auto max-w-[1320px]">
                    <div class="product-stack-head flex flex-wrap items-end justify-between gap-6">
                        <div>
                            <p class="section-label">Katalog Produk</p>
                            <h2 class="section-title mt-4">Pilihan Peralatan Kelistrikan Berkualitas</h2>
                            <p class="section-intro mt-3 max-w-xl">Berbagai lini produk kelistrikan untuk kebutuhan proyek, gedung, dan operasional harian Anda.</p>
                        </div>
                        <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 rounded-full border border-[#0065c2] px-5 py-2.5 text-[12px] font-bold text-[#0065c2] transition hover:bg-[#0065c2] hover:text-white">
                            Lihat Selengkapnya
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </div>

                    <div class="product-stack-filters mt-8 flex flex-wrap gap-2">
                        @foreach (['Semua', 'Kabel', 'Breaker', 'Panel', 'Lighting'] as $filter)
                            <a href="{{ route('catalog') }}" class="rounded-full border border-[#e6e9ee] bg-white px-4 py-2 text-[11px] font-bold uppercase tracking-[0.1em] text-[#5b6470] transition hover:border-[#0065c2] hover:text-[#0065c2] {{ $loop->first ? '!border-[#0065c2] !bg-[#0065c2] !text-white' : '' }}">{{ $filter }}</a>
                        @endforeach
                    </div>

                    <div class="product-stack-grid mt-7 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($products as $product)
                            <article class="product-item group overflow-hidden rounded-2xl border border-[#e6e9ee] bg-white" style="--reveal-delay: {{ $loop->index * 40 }}ms">
                                <div class="product-stack-media relative h-[190px] overflow-hidden bg-[#0c1b2e]">
                                    <img src="{{ $product[4] }}" alt="{{ $product[1] }}" class="h-full w-full object-cover opacity-90 transition duration-500 group-hover:scale-105 group-hover:opacity-100" loading="lazy">
                                    <span class="absolute left-3 top-3 rounded-full border border-[#e6e9ee] bg-white px-3 py-1 text-[9px] font-extrabold uppercase tracking-[0.12em] text-[#0065c2]">{{ $product[0] }}</span>
                                </div>
                                <div class="product-stack-body p-5">
                                    <div class="flex items-center justify-between gap-3 text-[10px] font-bold uppercase tracking-[0.1em] text-[#7a828c]">
                                        <span>{{ $product[3] }}</span>
                                        <span class="text-[#0065c2]">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    <h3 class="product-stack-title mt-3 text-[15px] font-extrabold leading-snug tracking-tight text-[#0c1b2e]">{{ $product[1] }}</h3>
                                    <p class="product-stack-brand mt-1 text-[11px] font-semibold uppercase tracking-[0.08em] text-[#7a828c]">{{ $product[2] }}</p>
                                    <a href="{{ route('catalog') }}" class="product-stack-btn mt-5 inline-flex w-full items-center justify-center gap-2 rounded-full border border-[#d4e7f8] bg-white px-4 py-2.5 text-[11px] font-bold text-[#0065c2] transition group-hover:bg-[#0065c2] group-hover:text-white">
                                        Belanja Sekarang
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- 04 · KEUNGGULAN --}}
            <section id="keunggulan" class="stack-card-section" style="--stack-idx: 2; z-index: 12;">
                <div class="stack-face w-full overflow-hidden rounded-none border-x-0 border-y border-[#e6e9ee] bg-[#faf7f0] px-5 py-16 sm:px-8 lg:flex lg:min-h-[calc(100vh-150px)] lg:items-center lg:py-20">
                    <div class="mx-auto max-w-[1320px]">
                    <div class="text-center">
                        <p class="section-label">Kenapa Yudindo</p>
                        <h2 class="section-title mt-4">Keunggulan Bermitra dengan Kami</h2>
                        <p class="section-intro mx-auto mt-3 max-w-2xl">Lebih dari sekadar distributor, kami partner untuk kebutuhan kelistrikan bisnis Anda.</p>
                    </div>

                    <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                        @foreach ([
                            ['Langsung Prinsipal', 'Distributor tangan pertama dengan harga lebih kompetitif.'],
                            ['SNI & Bersertifikat', 'Produk original, bersegel, dan lengkap dengan sertifikat SNI/IEC.'],
                            ['Ready Stock', 'Stok terlengkap di enam cabang untuk kebutuhan mendesak.'],
                            ['Pengiriman Cepat', 'Armada mandiri dan mitra ekspedisi ke seluruh Indonesia.'],
                            ['Harga Distributor', 'Cocok untuk ritel, kontraktor, hingga pengadaan proyek besar.'],
                        ] as $feature)
                            <article class="reveal rounded-2xl border border-[#e6e9ee] bg-white p-6" style="--reveal-delay: {{ $loop->index * 50 }}ms">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-[#d4e7f8] bg-white text-[#0065c2]">
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
                                </span>
                                <h3 class="mt-5 text-[15px] font-extrabold tracking-tight text-[#0c1b2e]">{{ $feature[0] }}</h3>
                                <p class="mt-2 text-[12.5px] leading-[1.8] text-[#5b6470]">{{ $feature[1] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- 05 · REVIEW --}}
            <section id="review" class="stack-card-section" style="--stack-idx: 3; z-index: 13;">
                <span id="testimoni" aria-hidden="true"></span>
                <div class="stack-face w-full overflow-hidden rounded-none border-x-0 border-y border-[#e6e9ee] bg-[#eef5fb] px-5 py-16 sm:px-8 lg:min-h-[calc(100vh-150px)] lg:py-20">
                    <div class="mx-auto max-w-[1320px]">
                    <div class="review-stack-head flex flex-wrap items-end justify-between gap-6">
                        <div>
                            <p class="section-label">Testimoni</p>
                            <h2 class="section-title mt-4">Apa Kata Pelanggan Kami</h2>
                            <p class="section-intro mt-3 max-w-xl">Cerita nyata dari pelanggan yang sudah berbelanja dan bekerja bersama Yudindo Elektrik.</p>
                        </div>
                        <div class="review-stack-rating flex items-center gap-3 rounded-full border border-[#e6e9ee] bg-white px-5 py-2.5">
                            <span class="text-[22px] font-extrabold text-[#0c1b2e]">4.9</span>
                            <span class="text-[13px] tracking-[0.15em] text-[#0065c2]">★★★★★</span>
                        </div>
                    </div>

                    <div class="review-stack-grid mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ([
                            ['Kabel NYY yang dikirim sesuai spesifikasi dan sampai dalam dua hari. Sertifikatnya lengkap.', 'A*** P***', 'Kontraktor • Cikarang'],
                            ['Harga distributor, stok lengkap, dan tim cepat merespons saat kami butuh MCB tambahan.', 'R*** S***', 'Procurement • Jakarta'],
                            ['Sudah langganan untuk breaker dan lampu industri. Semua bergaransi resmi dan tepat waktu.', 'D*** W***', 'Facility Manager • Surabaya'],
                            ['Panel LVMDP yang dibuat sesuai gambar kerja kami. Rapi, sesuai PUIL, dan commissioning-nya lancar.', 'B*** T***', 'Gedung Komersial • Tangerang'],
                            ['Admin responsif saat kami minta penawaran grosir. Barang datang habis dan packing aman.', 'M*** A***', 'Distributor • Semarang'],
                            ['Produk selalu original dan harganya jelas. Sangat membantu pengadaan rutin kami.', 'S*** H***', 'Pabrik • Bekasi'],
                        ] as $review)
                            <article class="review-stack-card reveal rounded-2xl border border-[#e6e9ee] bg-white p-6" style="--reveal-delay: {{ $loop->index * 40 }}ms">
                                <p class="text-[12px] tracking-[0.2em] text-[#0065c2]">★★★★★</p>
                                <p class="mt-5 text-[13.5px] leading-[1.9] text-[#3a3f47]">“{{ $review[0] }}”</p>
                                <div class="mt-6 flex items-center gap-3 border-t border-[#e6e9ee] pt-4">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-full border border-[#d4e7f8] bg-white text-[11px] font-extrabold text-[#0065c2]">{{ substr($review[1], 0, 1) }}</span>
                                    <div>
                                        <p class="text-[12px] font-bold text-[#0c1b2e]">{{ $review[1] }}</p>
                                        <p class="mt-0.5 text-[10px] font-bold uppercase tracking-[0.1em] text-[#7a828c]">{{ $review[2] }}</p>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

        {{-- ===== 06 · BERITA ===== --}}
        <section id="berita" class="scroll-mt-[76px] border-t border-[#e6e9ee] bg-white px-5 py-20 sm:px-8 lg:py-24">
            <div class="mx-auto max-w-[1320px]">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div>
                        <p class="section-label">Blog &amp; Insight</p>
                        <h2 class="section-title mt-4">Artikel Terbaru</h2>
                        <p class="section-intro mt-3 max-w-xl">Tips, tren, dan informasi seputar peralatan kelistrikan untuk bisnis Anda.</p>
                    </div>
                    <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 rounded-full border border-[#e6e9ee] px-5 py-2.5 text-[12px] font-bold text-[#5b6470] transition hover:border-[#0065c2] hover:text-[#0065c2]">Semua Artikel</a>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ([
                        ['26 Nov 2026', 'Produk', 'Stok Baru Kabel NYY', 'Kabel tembaga 0.6/1 kV siap kirim untuk kebutuhan proyek akhir tahun.'],
                        ['28 Okt 2026', 'Edukasi', 'Panduan Memilih MCB', 'Memahami kurva trip dan kapasitas pemutusan sebelum membeli breaker.'],
                        ['22 Okt 2026', 'Mutu', 'Sertifikasi SNI Diperbarui', 'Seluruh lini distribusi kami telah melalui pengujian ulang standar mutu.'],
                    ] as $article)
                        <article class="group overflow-hidden rounded-2xl border border-[#e6e9ee] bg-white">
                            <div class="h-[190px] overflow-hidden bg-[#f5f8fc]">
                                <img src="{{ asset('images/news-banner.svg') }}" alt="" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                            </div>
                            <div class="p-6">
                                <div class="flex items-center justify-between text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#7a828c]">
                                    <span>{{ $article[0] }}</span>
                                    <span class="text-[#0065c2]">{{ $article[1] }}</span>
                                </div>
                                <h3 class="mt-3 text-[17px] font-extrabold leading-snug tracking-tight text-[#0c1b2e]">{{ $article[2] }}</h3>
                                <p class="mt-2 text-[12.5px] leading-[1.8] text-[#5b6470]">{{ $article[3] }}</p>
                                <a href="{{ route('catalog') }}" class="mt-5 inline-flex items-center gap-2 text-[12px] font-bold text-[#0065c2] transition hover:gap-3">Baca Selengkapnya <span>→</span></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== FAQ ===== --}}
        <section id="faq" class="scroll-mt-[76px] border-t border-[#e6e9ee] bg-[#faf7f0] px-5 py-20 sm:px-8 lg:py-24">
            <div class="mx-auto max-w-[900px]">
                <div class="text-center">
                    <p class="section-label">FAQ</p>
                    <h2 class="section-title mt-4">Pertanyaan yang Sering Diajukan</h2>
                    <p class="section-intro mx-auto mt-3 max-w-xl">Masih ragu? Cek dulu jawaban untuk pertanyaan yang paling sering kami terima.</p>
                </div>

                <div class="mt-10 space-y-3">
                    @foreach ([
                        ['Apakah produk yang dijual original dan bersertifikat SNI?', 'Ya. Seluruh produk berasal dari prinsipal atau distributor resmi, original, bersegel, dan disertai sertifikat SNI/IEC sesuai jenis barang.'],
                        ['Bagaimana cara memesan produk?', 'Pilih produk di katalog, lalu kirim daftar kebutuhan melalui WhatsApp. Tim kami akan membalas dengan ketersediaan stok dan penawaran harga.'],
                        ['Apakah bisa membeli dalam jumlah besar?', 'Bisa. Kami melayani pembelian ritel maupun pengadaan proyek dengan harga distributor dan jadwal pengiriman yang disesuaikan.'],
                        ['Bagaimana pengiriman ke luar kota?', 'Kami mengirim ke seluruh Indonesia melalui armada mandiri dan mitra ekspedisi. Estimasi serta biaya kirim dikonfirmasi sebelum pemesanan.'],
                        ['Apakah ada garansi produk?', 'Setiap produk bergaransi resmi sesuai prinsipal, mulai dari 12 bulan hingga 3 tahun tergantung jenis barang.'],
                    ] as $faq)
                        <div class="faq-item rounded-2xl border border-[#e6e9ee] bg-white px-5 sm:px-6" style="--reveal-delay: {{ $loop->index * 40 }}ms">
                            <button type="button" class="faq-trigger flex w-full items-center justify-between gap-5 py-5 text-left" aria-expanded="false" aria-controls="faq-ans-{{ $loop->index }}" id="faq-trig-{{ $loop->index }}">
                                <span class="text-[13px] font-bold leading-snug text-[#0c1b2e] sm:text-[14px]">{{ $faq[0] }}</span>
                                <span class="faq-icon flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#d4e7f8] text-[17px] leading-none text-[#0065c2]">+</span>
                            </button>
                            <div id="faq-ans-{{ $loop->index }}" class="faq-answer" role="region" aria-labelledby="faq-trig-{{ $loop->index }}">
                                <p class="pb-5 text-[13px] leading-[1.9] text-[#5b6470]">{{ $faq[1] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== KONTAK / CTA ===== --}}
        <section id="kontak" class="scroll-mt-[76px] bg-[#0c1b2e] px-5 py-20 text-white sm:px-8 lg:py-24">
            <div class="mx-auto grid max-w-[1320px] items-center gap-12 lg:grid-cols-[1.2fr_0.8fr]">
                <div class="reveal">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#8cc0f0]">Konsultasi Gratis</p>
                    <h2 class="mt-4 text-[38px] font-extrabold leading-[1.08] tracking-tight sm:text-[56px]">Siap upgrade kebutuhan kelistrikan bisnis Anda?</h2>
                    <p class="mt-6 max-w-xl text-[14px] leading-[1.9] text-[#e8eef6]/75">Konsultasikan kebutuhan kabel, breaker, panel, dan pencahayaan Anda. Tim kami siap membantu dari pemilihan produk hingga pengiriman.</p>
                    <div class="mt-9 flex flex-wrap items-center gap-4">
                        <a href="https://wa.me/6281234567890?text=Halo%20Yudindo%20Elektrik%2C%20saya%20ingin%20konsultasi%20kebutuhan%20kelistrikan." target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-3 rounded-full bg-white px-7 py-3.5 text-[13px] font-bold text-[#0065c2] transition hover:bg-[#eaf3fc]">
                            Hubungi Marketing
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                        <a href="{{ route('catalog') }}" class="rounded-full border border-white/30 px-7 py-3.5 text-[13px] font-bold text-white transition hover:bg-white/10">Lihat Katalog</a>
                    </div>
                </div>

                <div class="reveal rounded-3xl border border-white/15 bg-transparent p-7 sm:p-9" style="--reveal-delay: 100ms">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-[#8cc0f0]">Kantor &amp; Gudang</p>
                    <p class="mt-5 text-[14px] leading-[1.9] text-[#e8eef6]/85">Ruko Mangga Dua Raya Blok C-12<br>Jakarta Pusat 10730, Indonesia</p>
                    <div class="mt-6 space-y-3 border-t border-white/10 pt-5 text-[13px] text-[#e8eef6]/75">
                        <p><span class="font-bold text-white">Telepon</span> &nbsp; (021) 6123-4567</p>
                        <p><span class="font-bold text-white">WhatsApp</span> &nbsp; 0812-3456-7890</p>
                        <p><span class="font-bold text-white">Email</span> &nbsp; halo@yudindoelektrik.co.id</p>
                        <p><span class="font-bold text-white">Jam Kerja</span> &nbsp; Senin–Jumat, 08.00–17.00</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== FOOTER ===== --}}
        <footer class="bg-[#081324] px-5 py-14 text-white sm:px-8">
            <div class="mx-auto max-w-[1320px]">
                <div class="grid gap-10 border-b border-white/10 pb-12 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <p class="text-[18px] font-extrabold tracking-tight">PT Yudindo Elektrik Nusantara<span class="text-[#0065c2]">.</span></p>
                        <p class="mt-4 max-w-xs text-[12.5px] leading-[1.9] text-white/55">Distributor peralatan kelistrikan bersertifikat SNI untuk kebutuhan industri, gedung, dan residensial di seluruh Indonesia.</p>
                    </div>
                    <div>
                        <p class="footer-title">Navigasi</p>
                        <ul class="mt-4 space-y-3 text-[12.5px] text-white/70">
                            <li><a href="#about" class="transition hover:text-white">Tentang Kami</a></li>
                            <li><a href="{{ route('catalog') }}" class="transition hover:text-white">Katalog</a></li>
                            <li><a href="#produk" class="transition hover:text-white">Produk</a></li>
                            <li><a href="#berita" class="transition hover:text-white">Berita</a></li>
                            <li><a href="#faq" class="transition hover:text-white">FAQ</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="footer-title">Kategori</p>
                        <ul class="mt-4 space-y-3 text-[12.5px] text-white/70">
                            <li><a href="{{ route('catalog') }}" class="transition hover:text-white">Kabel &amp; Wiring</a></li>
                            <li><a href="{{ route('catalog') }}" class="transition hover:text-white">Circuit Breaker</a></li>
                            <li><a href="{{ route('catalog') }}" class="transition hover:text-white">Panel &amp; Otomasi</a></li>
                            <li><a href="{{ route('catalog') }}" class="transition hover:text-white">Lighting</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="footer-title">Hubungi Kami</p>
                        <p class="mt-4 text-[12.5px] leading-[1.9] text-white/70">Mangga Dua, Jakarta Pusat<br><a href="tel:+6281234567890" class="transition hover:text-white">0812-3456-7890</a><br>Senin–Jumat, 08.00–17.00</p>
                    </div>
                </div>
                <div class="flex flex-col items-center justify-between gap-4 pt-7 text-[10px] font-bold uppercase tracking-[0.14em] text-white/40 sm:flex-row">
                    <p>© {{ date('Y') }} PT Yudindo Elektrik Nusantara. Hak cipta dilindungi.</p>
                    <a href="#home" class="transition hover:text-white">Kembali ke Atas ↑</a>
                </div>
            </div>
        </footer>
        </div>

        <style>
            html { scroll-behavior: smooth; }
            body { font-family: 'Lato', ui-sans-serif, system-ui, sans-serif; }
            h1, h2, h3, h4, .font-heading { font-family: 'Montserrat', 'Lato', sans-serif; }

            .site-header { background: #fff; border-bottom-color: #e6e9ee; }
            .site-header.is-transparent { background: transparent; border-bottom-color: transparent; }
            .site-header.is-transparent .brand-mark { background: #fff; color: #0065c2; }
            .site-header.is-transparent .brand-title { color: #fff; }
            .site-header.is-transparent .brand-accent { color: #d4e7f8; }
            .site-header.is-transparent .brand-sub { color: rgba(255, 255, 255, .72); }
            .site-header.is-transparent .nav-link { color: rgba(255, 255, 255, .92); }
            .site-header.is-transparent .nav-link::after { background: #fff; }
            .site-header.is-transparent .header-search { color: #fff; border-color: rgba(255, 255, 255, .5); }
            .site-header.is-transparent .header-cta { background: #fff; color: #0065c2; }
            .nav-link {
                position: relative;
                display: inline-block;
                padding-bottom: 5px;
                font-size: 12px;
                font-weight: 700;
                color: #3a3f47;
                transition: color .2s ease;
            }
            .nav-link::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                height: 2px;
                width: 0;
                border-radius: 2px;
                background: #0065c2;
                transition: width .25s ease;
            }
            .nav-link:hover, .nav-link.is-active { color: #0065c2; }
            .site-header.is-transparent .nav-link:hover, .site-header.is-transparent .nav-link.is-active { color: #fff; }
            .nav-link:hover::after, .nav-link.is-active::after { width: 100%; }

            .menu-button svg { width: 20px; height: 20px; }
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
            .mobile-menu.is-open { max-height: 620px; margin-top: 8px; opacity: 1; border-width: 1px; }

            .hero-slide {
                opacity: 0;
                background-size: cover;
                background-position: center;
                transform: scale(1.02);
                transition: opacity .9s ease, transform 6.5s linear;
            }
            .hero-slide.is-active { opacity: 1; transform: scale(1); }
            .hero-scrim { background: rgba(7, 26, 48, .78); }
            .hero-tagline {
                display: inline-flex;
                align-items: center;
                font-size: 11px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: .18em;
                color: rgba(255, 255, 255, .9);
            }
            .hero-headline { font-family: Georgia, 'Times New Roman', serif; font-size: clamp(38px, 5vw, 68px); font-weight: 700; line-height: 1.08; letter-spacing: -.02em; }
            .hero-copy { opacity: 0; transform: translateY(14px); pointer-events: none; transition: opacity .6s ease, transform .6s ease; }
            .hero-copy.is-active { opacity: 1; transform: none; pointer-events: auto; }
            .hero-dot { width: 8px; height: 8px; border-radius: 999px; background: rgba(255, 255, 255, .45); transition: width .25s ease, background .25s ease; }
            .hero-dot.is-active { width: 28px; background: #fff; }

            .stat-icon svg, .section-label + * svg { width: 22px; height: 22px; }
            .clients-track { display: flex; width: max-content; animation: clients-scroll 34s linear infinite; }
            .clients-marquee:hover .clients-track { animation-play-state: paused; }
            @keyframes clients-scroll { to { transform: translateX(-50%); } }

            .section-label { display: inline-flex; align-items: center; gap: 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .18em; color: #0065c2; }
            .section-label::before { content: ''; width: 30px; height: 1px; background: #0065c2; }
            .section-label::after { content: ''; width: 6px; height: 6px; border: 1px solid #0065c2; transform: rotate(45deg); }
            .section-title {
                position: relative;
                font-family: Georgia, 'Times New Roman', serif;
                font-size: clamp(30px, 4vw, 46px);
                font-weight: 700;
                line-height: 1.14;
                letter-spacing: -.015em;
                color: #0c1b2e;
            }
            .section-title::after { content: ''; position: absolute; left: 0; bottom: -9px; width: 54px; height: 2px; background: #0065c2; opacity: .55; }
            .section-intro { font-size: 14px; line-height: 1.85; color: #5b6470; }
            .footer-title { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: .18em; color: #8cc0f0; }

            .faq-answer { max-height: 0; overflow: hidden; transition: max-height .35s ease; }
            .faq-icon { transition: transform .25s ease, background-color .2s ease, color .2s ease; }
            .faq-item.is-open .faq-icon { transform: rotate(45deg); background: #0065c2; border-color: #0065c2; color: #fff; }

            .reveal { opacity: 0; transform: translateY(18px); transition: opacity .7s ease, transform .7s ease; transition-delay: var(--reveal-delay, 0ms); }
            .reveal.is-visible { opacity: 1; transform: none; }
            .product-item { transition: border-color .25s ease; }
            .product-item:hover { border-color: #0065c2; }

            .stacking-container { position: relative; width: 100%; margin: 0; padding: 0; background: #fff; }
            .stack-card-section {
                position: sticky;
                top: calc(76px + var(--stack-idx, 0) * 18px);
                width: 100%;
                margin: 0;
                min-height: calc(100svh - 76px);
                padding-top: 14px;
                scroll-margin-top: calc(76px + var(--stack-idx, 0) * 18px);
            }
            .stack-face {
                position: relative;
                min-height: calc(100svh - 160px);
                transform-origin: 50% 0;
                will-change: transform;
            }
            .stack-face::before {
                content: '';
                position: absolute;
                inset: 8px;
                border: 1px solid rgba(0, 101, 194, .14);
                pointer-events: none;
                z-index: 0;
            }
            .js .stack-face > div {
                position: relative;
                z-index: 1;
                opacity: 0;
                transform: translateY(28px);
                transition: opacity .65s ease, transform .65s cubic-bezier(.22, 1, .36, 1);
            }
            .js .stack-card-section.is-in-view .stack-face > div { opacity: 1; transform: none; }

            #berita, #faq, #kontak, footer { position: relative; z-index: 20; }

            #about.stack-card-section { padding-top: 0; }
            #about .stack-face { padding-top: 0; }

            #produk .stack-face { max-width: none; padding-top: 24px; padding-bottom: 32px; }
            #produk .stack-face > div { max-width: none; }
            #produk .product-stack-head { margin-bottom: 0; }
            #produk .product-stack-head h2 { margin-top: 8px; font-size: clamp(24px, 2.4vw, 30px); }
            #produk .product-stack-head .section-intro { margin-top: 6px; font-size: 11px; line-height: 1.5; }
            #produk .product-stack-filters { margin-top: 10px; gap: 6px; }
            #produk .product-stack-filters a { padding: 4px 10px; font-size: 10px; }
            #produk .product-stack-grid { margin-top: 10px; gap: 8px; }
            #produk .product-stack-media { height: 70px; }
            #produk .product-stack-body { padding: 8px; }
            #produk .product-stack-body > div:first-child { font-size: 10px; }
            #produk .product-stack-title {
                margin-top: 5px;
                min-height: 26px;
                font-size: 12px;
                line-height: 1.25;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            #produk .product-stack-brand { margin-top: 3px; font-size: 10px; }
            #produk .product-stack-btn { margin-top: 6px; padding: 4px 7px; font-size: 10px; }

            #review .stack-face { padding-top: 24px; padding-bottom: 32px; }
            #review .review-stack-head h2 { margin-top: 8px; font-size: clamp(24px, 2.4vw, 30px); }
            #review .review-stack-head .section-intro { margin-top: 6px; font-size: 11px; line-height: 1.5; }
            #review .review-stack-rating { padding: 4px 10px; }
            #review .review-stack-rating span:first-child { font-size: 20px; }
            #review .review-stack-grid { margin-top: 12px; gap: 10px; }
            #review .review-stack-card { padding: 14px; }
            #review .review-stack-card > p:first-child { font-size: 10px; letter-spacing: .12em; }
            #review .review-stack-card > p:nth-child(2) {
                margin-top: 8px;
                min-height: 55px;
                font-size: 12px;
                line-height: 1.55;
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            #review .review-stack-card > div { margin-top: 10px; padding-top: 8px; }
            #review .review-stack-card > div > span { height: 34px; width: 34px; font-size: 10px; }
            #review .review-stack-card > div > div > p:first-child { font-size: 11px; }
            #review .review-stack-card > div > div > p:last-child { font-size: 9px; }

            @media (prefers-reduced-motion: reduce) {
                html { scroll-behavior: auto; }
                .hero-slide, .hero-copy, .clients-track, .reveal, .mobile-menu, .faq-answer, .faq-icon, .product-item, .nav-link::after { transition: none !important; animation: none !important; }
                .hero-copy { opacity: 1; transform: none; }
                .reveal { opacity: 1 !important; transform: none !important; }
                .stack-face { transform: none !important; }
                .js .stack-face > div { opacity: 1 !important; transform: none !important; }
            }
        </style>

        <script>
            (function () {
                var header = document.getElementById('site-header');
                var toggle = document.getElementById('menu-toggle');
                var menu = document.getElementById('mobile-menu');
                var links = document.querySelectorAll('.nav-link[data-nav]');

                function onScroll() {
                    if (!header) { return; }
                    header.classList.toggle('is-scrolled', window.scrollY > 24);
                    header.classList.toggle('is-transparent', window.scrollY <= 40);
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

                var slides = document.querySelectorAll('.hero-slide');
                var copies = document.querySelectorAll('.hero-copy');
                var dots = document.querySelectorAll('.hero-dot');
                var currentSlide = 0;
                var slideTimer;

                function showSlide(index) {
                    if (!slides.length) { return; }
                    currentSlide = (index + slides.length) % slides.length;
                    slides.forEach(function (slide, i) { slide.classList.toggle('is-active', i === currentSlide); });
                    copies.forEach(function (copy, i) { copy.classList.toggle('is-active', i === currentSlide); });
                    dots.forEach(function (dot, i) { dot.classList.toggle('is-active', i === currentSlide); });
                }
                function startSlider() {
                    window.clearInterval(slideTimer);
                    slideTimer = window.setInterval(function () { showSlide(currentSlide + 1); }, 6500);
                }
                dots.forEach(function (dot) {
                    dot.addEventListener('click', function () {
                        showSlide(parseInt(dot.dataset.slide, 10));
                        startSlider();
                    });
                });
                startSlider();

                var reveals = document.querySelectorAll('.reveal');
                if ('IntersectionObserver' in window) {
                    var revealObserver = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                revealObserver.unobserve(entry.target);
                            }
                        });
                    }, { threshold: .12, rootMargin: '0px 0px -40px 0px' });
                    reveals.forEach(function (item) { revealObserver.observe(item); });
                } else {
                    reveals.forEach(function (item) { item.classList.add('is-visible'); });
                }

                var stackCards = document.querySelectorAll('.stack-card-section');

                if ('IntersectionObserver' in window) {
                    var stackObserver = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-in-view');
                                stackObserver.unobserve(entry.target);
                            }
                        });
                    }, { threshold: .08 });
                    stackCards.forEach(function (card) { stackObserver.observe(card); });
                } else {
                    stackCards.forEach(function (card) { card.classList.add('is-in-view'); });
                }

                if ('IntersectionObserver' in window) {
                    var navObserver = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (!entry.isIntersecting) { return; }
                            links.forEach(function (link) {
                                link.classList.toggle('is-active', link.dataset.nav === entry.target.id);
                            });
                        });
                    }, { rootMargin: '-25% 0px -55% 0px' });
                    document.querySelectorAll('section[id]').forEach(function (section) { navObserver.observe(section); });
                }

                var triggers = document.querySelectorAll('.faq-trigger');
                triggers.forEach(function (trigger) {
                    trigger.addEventListener('click', function () {
                        var item = trigger.closest('.faq-item');
                        var panel = document.getElementById(trigger.getAttribute('aria-controls'));
                        var isOpen = item.classList.contains('is-open');

                        triggers.forEach(function (other) {
                            if (other === trigger) { return; }
                            var otherItem = other.closest('.faq-item');
                            var otherPanel = document.getElementById(other.getAttribute('aria-controls'));
                            otherItem.classList.remove('is-open');
                            other.setAttribute('aria-expanded', 'false');
                            if (otherPanel) { otherPanel.style.maxHeight = '0px'; }
                        });

                        item.classList.toggle('is-open', !isOpen);
                        trigger.setAttribute('aria-expanded', String(!isOpen));
                        if (panel) { panel.style.maxHeight = isOpen ? '0px' : panel.scrollHeight + 'px'; }
                    });
                });
            })();
        </script>
    </body>
</html>
