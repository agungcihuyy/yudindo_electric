<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="PT Yudindo Elektrik Nusantara - Profil Perusahaan Distributor & Kontraktor Kelistrikan Resmi Berstandar SNI & K3 Sejak 2010.">

        <title>{{ config('app.name', 'PT Yudindo Elektrik Nusantara') }} — Without Limits</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="w-full overflow-x-hidden bg-white text-[#2d3748] antialiased selection:bg-[#3cad51] selection:text-white">

        {{-- ===== FLOATING PILL NAVBAR DENGAN GLASS EFFECT ===== --}}
        <header id="site-header" class="pointer-events-none fixed inset-x-0 top-3 sm:top-5 z-50 px-4 sm:px-6 transition-all duration-300">
            <div class="pointer-events-auto mx-auto max-w-[1180px]">
                <div id="header-inner" class="flex h-14 sm:h-16 items-center justify-between rounded-full border border-white/40 bg-white/70 px-5 sm:px-7 shadow-[0_12px_36px_rgba(0,0,0,0.12)] backdrop-blur-2xl transition-all duration-300">
                    {{-- Logo / Brand Left --}}
                    <a href="#home" class="group flex items-center gap-2 text-black">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#006041] shadow-md transition-transform duration-300 group-hover:scale-110">
                            <svg viewBox="0 0 24 24" class="h-4 w-4 text-white" fill="currentColor" aria-hidden="true">
                                <path d="M13 2 4 14h6l-1 8 9-12h-6l1-8Z"/>
                            </svg>
                        </span>
                        <div class="flex flex-col">
                            <span class="text-[16px] font-black tracking-tight text-black leading-none">Yudindo</span>
                            <span class="text-[9px] font-bold uppercase tracking-[1.5px] text-[#006041]">Elektrik</span>
                        </div>
                    </a>

                    {{-- Center Nav Links --}}
                    <nav class="hidden lg:flex items-center gap-6 text-[12px] font-bold tracking-wider text-black/85" id="desktop-nav">
                        <a href="#home" class="nav-item is-active hover:text-[#006041] transition" data-nav="home">Home</a>
                        <a href="#about" class="nav-item hover:text-[#006041] transition" data-nav="about">Our Story</a>
                        <a href="{{ route('catalog') }}" class="nav-item flex items-center gap-1.5 rounded-full bg-black/5 hover:bg-black/10 px-3 py-1 text-[#006041] transition font-extrabold" data-nav="produk">
                            <span>Katalog &amp; Cari</span>
                            <span class="rounded-full bg-[#006041] px-1.5 py-0.2 text-[9px] text-white">8</span>
                        </a>
                        <a href="#keunggulan" class="nav-item hover:text-[#006041] transition" data-nav="keunggulan">Keunggulan</a>
                        <a href="#testimoni" class="nav-item hover:text-[#006041] transition" data-nav="testimoni">Testimoni</a>
                        <a href="#berita" class="nav-item hover:text-[#006041] transition" data-nav="berita">Berita</a>
                        <a href="#faq" class="nav-item hover:text-[#006041] transition" data-nav="faq">FAQ</a>
                        <a href="#kontak" class="nav-item hover:text-[#006041] transition" data-nav="kontak">Kontak</a>
                    </nav>

                    {{-- Right Action Button --}}
                    <div class="flex items-center gap-3">
                        <a href="{{ route('catalog') }}"
                           class="hidden sm:inline-flex items-center gap-1.5 rounded-full border border-black/15 bg-white/80 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-wider text-black hover:border-black transition">
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                            <span>Cari Produk</span>
                        </a>

                        <a href="#kontak"
                           class="group inline-flex items-center gap-2 rounded-full bg-[#006041] hover:bg-[#3cad51] px-4 py-2 text-[11px] font-bold uppercase tracking-wider text-white shadow-sm transition">
                            <span>Hubungi Kami</span>
                            <span>→</span>
                        </a>

                        <button id="menu-toggle" class="flex h-9 w-9 items-center justify-center rounded-full border border-black/20 text-black lg:hidden hover:bg-black hover:text-white transition" aria-label="Buka navigasi" aria-expanded="false">
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <path id="bar-1" d="M4 7h16"/><path id="bar-2" d="M4 12h16"/><path id="bar-3" d="M4 17h16"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Menu Mobile Dropdown dengan Glass Effect --}}
                <nav id="mobile-menu" class="mobile-menu mx-auto mt-2 max-w-[560px] overflow-hidden rounded-2xl border border-white/40 bg-white/85 p-5 shadow-[0_16px_40px_rgba(0,0,0,0.15)] backdrop-blur-2xl lg:hidden">
                    <a href="#home" class="mobile-link">Home</a>
                    <a href="#about" class="mobile-link">Our Story</a>
                    <a href="{{ route('catalog') }}" class="mobile-link font-bold text-[#006041]">⚡ Katalog &amp; Pencarian Produk</a>
                    <a href="#keunggulan" class="mobile-link">Keunggulan K3</a>
                    <a href="#testimoni" class="mobile-link">Testimoni Klien</a>
                    <a href="#berita" class="mobile-link">Berita &amp; Artikel</a>
                    <a href="#faq" class="mobile-link">FAQ</a>
                    <a href="#kontak" class="mobile-link font-bold text-[#006041]">Kontak &amp; Penawaran</a>
                </nav>
            </div>
        </header>

        {{-- ===== HERO SECTION (Mirip dengan gambar referensi Nepalonia) ===== --}}
        <section id="home" class="hero-screen relative flex min-h-screen w-full flex-col items-center justify-center overflow-hidden px-6 pt-24 text-center sm:px-12 lg:px-16">
            {{-- Background Cinematic Image & Gradient --}}
            <div class="pointer-events-none absolute inset-0 z-0 bg-cover bg-center" style="background-image: linear-gradient(180deg, rgba(7, 24, 44, 0.45) 0%, rgba(13, 31, 51, 0.3) 35%, rgba(6, 17, 30, 0.82) 100%), url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=2560&q=85');"></div>

            {{-- Hero Content --}}
            <div class="relative z-10 mx-auto flex max-w-4xl flex-col items-center justify-center">
                <h1 class="hero-title tracking-tight text-white">
                    <span class="block">Yudindo <span class="font-serif italic font-light text-white/95">Without Limits.</span></span>
                    <span class="block mt-1 sm:mt-2">Power beyond the ordinary.</span>
                </h1>

                <p class="mt-6 max-w-2xl text-[14px] leading-relaxed text-white/85 sm:text-[16px] sm:leading-[28px]">
                    Solusi kelistrikan berstandar SNI &amp; K3 yang dirancang untuk kebutuhan Anda — andal, presisi, dan aman setiap saat. Perlindungan menyeluruh untuk industri, gedung komersial, dan masa depan Anda.
                </p>

                {{-- White Pill Button --}}
                <div class="mt-8 flex flex-col items-center sm:mt-10">
                    <a href="#produk" class="rounded-full bg-white px-9 py-3.5 text-[14px] font-bold text-[#1a1a1a] shadow-2xl transition duration-200 hover:scale-105 hover:bg-white/95">
                        Lihat 8 Produk Unggulan
                    </a>

                    {{-- Mouse Scroll Indicator --}}
                    <a href="#about" class="mt-8 flex flex-col items-center text-white/70 transition hover:text-white" aria-label="Gulir ke bawah">
                        <div class="flex h-9 w-5 items-start justify-center rounded-full border-[1.5px] border-white/60 p-1">
                            <div class="h-2 w-1 rounded-full bg-white animate-scroll-pill"></div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        {{-- ===== SECTION OUR STORY (PERSIS SEPERTI GAMBAR REFERENSI FORE COFFEE) ===== --}}
        <section id="about" class="scroll-mt-20 w-full overflow-hidden bg-white px-6 py-20 sm:px-12 lg:px-20 lg:py-28">
            <div class="w-full">
                {{-- Header "Our Story" dengan watermark outline hollow text di belakangnya --}}
                <div class="relative mb-12 w-full select-none sm:mb-16">
                    <div class="pointer-events-none absolute -top-8 left-0 whitespace-nowrap text-[64px] font-extrabold uppercase tracking-tight sm:-top-12 sm:text-[100px] lg:-top-16 lg:text-[130px] outline-watermark" aria-hidden="true">
                        our storyour storyour storyour story
                    </div>
                    <h2 class="relative z-10 text-[42px] font-extrabold tracking-tight text-[#006041] sm:text-[56px] lg:text-[68px]">
                        Our Story
                    </h2>
                </div>

                {{-- Grid 2 Kolom: Kiri Foto Berlekuk & Fade, Kanan Paragraf Cerita --}}
                <div class="grid w-full items-center gap-12 lg:grid-cols-12 lg:gap-16">
                    {{-- Kolom Kiri: Foto Toko / Workshop dengan rounded-tl besar & soft right fade mask --}}
                    <div class="relative w-full lg:col-span-6">
                        <div class="relative overflow-hidden rounded-tl-[70px] sm:rounded-tl-[100px] bg-[#f8f9fa] shadow-none story-image-fade">
                            <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=80"
                                 alt="Workshop & Pusat Operasional Yudindo Elektrik"
                                 class="h-[360px] w-full object-cover sm:h-[440px] lg:h-[480px]">
                            {{-- Fallback overlay decorative --}}
                            <div class="absolute bottom-4 left-6 rounded-full bg-white/90 px-4 py-1.5 text-[11px] font-bold text-[#006041] shadow-sm backdrop-blur-sm">
                                Sejak 2010 • Mangga Dua, Jakarta
                            </div>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Teks Cerita (Persis format Fore Coffee di gambar referensi) --}}
                    <div class="space-y-6 text-[16px] leading-[32px] text-[#333333] sm:text-[17px] sm:leading-[34px] lg:col-span-6">
                        <p>
                            Didirikan pada tahun 2010, <strong>Yudindo Elektrik</strong> (PT Yudindo Elektrik Nusantara) adalah perusahaan distributor dan kontraktor kelistrikan yang bercita-cita membuat sistem dan instalasi listrik terbaik untuk pelanggan. Seperti nama kami yang diambil dari semangat ketangguhan dan keamanan, kami ingin tumbuh cepat, kuat, andal, dan menciptakan perlindungan di sekitar kita. Kami ingin kehadiran kami bisa meningkatkan kualitas dan keselamatan energi dalam komunitas kita.
                        </p>
                        <p>
                            Dengan jaringan dan pengalaman lebih dari 15 tahun, kami menggunakan teknologi terkini untuk perakitan panel dan pengujian distribusi daya kami. Seluruh produk kami bersertifikat SNI resmi dan dikerjakan oleh teknisi bersertifikat K3 serta SKA, menjamin efisiensi daya maksimal, keandalan jangka panjang, serta jaminan zero-incident untuk kebutuhan industri, gedung komersial, maupun residensial Anda.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- =========================================================================
             ===== STACKING SCROLLING SECTIONS (SETELAH SECTION ABOUT US) =====
             - BORDER RADIUS: 0 (DIHILANGKAN SESUAI INSTRUKSI)
             - SHADOW: NONE (DIHILANGKAN SESUAI INSTRUKSI)
             - PRODUK: TAMPILAN FULL SCREEN (MIN-H-SCREEN) DENGAN 8 PRODUK
             - SECTION 2 & SECTION 4 TETAP DIHILANGKAN
             ========================================================================= --}}
        <div id="company-stack-container" class="stacking-container relative w-full px-0">

            {{-- ===== STACK CARD 1: 8 PRODUK KELISTRIKAN (TAMPILAN FULL SCREEN DI LAYAR) ===== --}}
            <section id="produk" class="stack-card-section scroll-mt-0 w-full min-h-screen flex flex-col justify-between bg-[#022b1e] text-white px-6 py-12 sm:px-12 lg:px-20 lg:py-16" style="--stack-idx: 0; z-index: 10;">
                <div class="w-full flex-1 flex flex-col justify-between">
                    {{-- Header Section Produk --}}
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-4">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-[2.5px] text-[#d0d784]">Katalog Distribusi Resmi</span>
                                <h3 class="text-[28px] font-black tracking-tight text-white sm:text-[38px] lg:text-[44px]">8 Produk Kelistrikan Unggulan</h3>
                            </div>
                            <span class="rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-[12px] font-semibold text-white/90">
                                100% Bersertifikat SNI &amp; Garansi Resmi
                            </span>
                        </div>
                        <p class="mt-3 max-w-3xl text-[14px] leading-relaxed text-white/75 sm:text-[15px]">
                            8 komponen dan peralatan listrik utama siap kirim untuk instalasi pabrik, gedung komersial, dan proyek infrastruktur:
                        </p>
                    </div>

                    {{-- 8 PRODUK: 2 BARIS X 4 KESAMPING (FULL VIEWPORT GRID) --}}
                    <div class="my-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 flex-1 items-stretch">
                        {{-- Produk 1 --}}
                        <div class="product-item flex flex-col justify-between border border-white/10 bg-white/5 p-5 backdrop-blur-sm transition duration-200 hover:border-[#3cad51] hover:bg-white/10">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="bg-[#3cad51]/30 px-2.5 py-0.5 text-[10px] font-bold text-[#3cad51]">01 • KABEL</span>
                                    <span class="text-[10px] text-white/50">SNI / LMK</span>
                                </div>
                                <h4 class="mt-3 text-[17px] font-bold text-white">Kabel Listrik NYM &amp; NYY</h4>
                                <p class="mt-2 text-[12.5px] leading-[20px] text-white/70">
                                    Kabel tembaga murni isolasi ganda untuk instalasi tegangan rendah &amp; beban industri.
                                </p>
                            </div>
                            <div class="mt-4 border-t border-white/10 pt-2.5 text-[11px] font-semibold text-[#d0d784]">
                                Supreme • Kabelindo • Jembo
                            </div>
                        </div>

                        {{-- Produk 2 --}}
                        <div class="product-item flex flex-col justify-between border border-white/10 bg-white/5 p-5 backdrop-blur-sm transition duration-200 hover:border-[#3cad51] hover:bg-white/10">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="bg-[#3cad51]/30 px-2.5 py-0.5 text-[10px] font-bold text-[#3cad51]">02 • PROTEKSI</span>
                                    <span class="text-[10px] text-white/50">1P - 3P</span>
                                </div>
                                <h4 class="mt-3 text-[17px] font-bold text-white">Miniature Circuit Breaker (MCB)</h4>
                                <p class="mt-2 text-[12.5px] leading-[20px] text-white/70">
                                    Pengaman beban lebih &amp; hubung singkat berstandar IEC untuk gedung dan rumah.
                                </p>
                            </div>
                            <div class="mt-4 border-t border-white/10 pt-2.5 text-[11px] font-semibold text-[#d0d784]">
                                Schneider Acti9 • ABB • Chint
                            </div>
                        </div>

                        {{-- Produk 3 --}}
                        <div class="product-item flex flex-col justify-between border border-white/10 bg-white/5 p-5 backdrop-blur-sm transition duration-200 hover:border-[#3cad51] hover:bg-white/10">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="bg-[#3cad51]/30 px-2.5 py-0.5 text-[10px] font-bold text-[#3cad51]">03 • DAYA MENENGAH</span>
                                    <span class="text-[10px] text-white/50">s/d 1600A</span>
                                </div>
                                <h4 class="mt-3 text-[17px] font-bold text-white">Moulded Case Breaker (MCCB)</h4>
                                <p class="mt-2 text-[12.5px] leading-[20px] text-white/70">
                                    Pemutus arus daya menengah kapasitas breaking capacity tinggi untuk sub-panel.
                                </p>
                            </div>
                            <div class="mt-4 border-t border-white/10 pt-2.5 text-[11px] font-semibold text-[#d0d784]">
                                Compact NSX • Formula ABB
                            </div>
                        </div>

                        {{-- Produk 4 --}}
                        <div class="product-item flex flex-col justify-between border border-white/10 bg-white/5 p-5 backdrop-blur-sm transition duration-200 hover:border-[#3cad51] hover:bg-white/10">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="bg-[#3cad51]/30 px-2.5 py-0.5 text-[10px] font-bold text-[#3cad51]">04 • DAYA UTAMA</span>
                                    <span class="text-[10px] text-white/50">s/d 6300A</span>
                                </div>
                                <h4 class="mt-3 text-[17px] font-bold text-white">Air Circuit Breaker (ACB)</h4>
                                <p class="mt-2 text-[12.5px] leading-[20px] text-white/70">
                                    Proteksi gardu trafo utama pabrik dengan kontrol trip unit mikroprosesor digital.
                                </p>
                            </div>
                            <div class="mt-4 border-t border-white/10 pt-2.5 text-[11px] font-semibold text-[#d0d784]">
                                Masterpact NW/MTZ • Emax 2
                            </div>
                        </div>

                        {{-- Baris 2: Produk 5 --}}
                        <div class="product-item flex flex-col justify-between border border-white/10 bg-white/5 p-5 backdrop-blur-sm transition duration-200 hover:border-[#3cad51] hover:bg-white/10">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="bg-[#3cad51]/30 px-2.5 py-0.5 text-[10px] font-bold text-[#3cad51]">05 • PANEL UTAMA</span>
                                    <span class="text-[10px] text-white/50">IP55/IP65</span>
                                </div>
                                <h4 class="mt-3 text-[17px] font-bold text-white">Panel LVMDP Custom</h4>
                                <p class="mt-2 text-[12.5px] leading-[20px] text-white/70">
                                    Perakitan panel tegangan rendah kustom berbusbar tembaga murni 99.9% anti-korosi.
                                </p>
                            </div>
                            <div class="mt-4 border-t border-white/10 pt-2.5 text-[11px] font-semibold text-[#d0d784]">
                                Desain Kustom • Standar PUIL 2020
                            </div>
                        </div>

                        {{-- Baris 2: Produk 6 --}}
                        <div class="product-item flex flex-col justify-between border border-white/10 bg-white/5 p-5 backdrop-blur-sm transition duration-200 hover:border-[#3cad51] hover:bg-white/10">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="bg-[#3cad51]/30 px-2.5 py-0.5 text-[10px] font-bold text-[#3cad51]">06 • OTOMASI</span>
                                    <span class="text-[10px] text-white/50">Auto Transfer</span>
                                </div>
                                <h4 class="mt-3 text-[17px] font-bold text-white">Panel ATS - AMF Genset</h4>
                                <p class="mt-2 text-[12.5px] leading-[20px] text-white/70">
                                    Pengalihan otomatis sumber listrik PLN ke genset darurat saat pemadaman tiba-tiba.
                                </p>
                            </div>
                            <div class="mt-4 border-t border-white/10 pt-2.5 text-[11px] font-semibold text-[#d0d784]">
                                DeepSea Controller • Motorized
                            </div>
                        </div>

                        {{-- Baris 2: Produk 7 --}}
                        <div class="product-item flex flex-col justify-between border border-white/10 bg-white/5 p-5 backdrop-blur-sm transition duration-200 hover:border-[#3cad51] hover:bg-white/10">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="bg-[#3cad51]/30 px-2.5 py-0.5 text-[10px] font-bold text-[#3cad51]">07 • EFISIENSI</span>
                                    <span class="text-[10px] text-white/50">Cos Phi &gt; 0.95</span>
                                </div>
                                <h4 class="mt-3 text-[17px] font-bold text-white">Panel Kapasitor Bank</h4>
                                <p class="mt-2 text-[12.5px] leading-[20px] text-white/70">
                                    Memperbaiki faktor daya listrik pabrik untuk mengeliminasi tagihan denda kVARh PLN.
                                </p>
                            </div>
                            <div class="mt-4 border-t border-white/10 pt-2.5 text-[11px] font-semibold text-[#d0d784]">
                                Epcos • Schneider VarPlus
                            </div>
                        </div>

                        {{-- Baris 2: Produk 8 --}}
                        <div class="product-item flex flex-col justify-between border border-white/10 bg-white/5 p-5 backdrop-blur-sm transition duration-200 hover:border-[#3cad51] hover:bg-white/10">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="bg-[#3cad51]/30 px-2.5 py-0.5 text-[10px] font-bold text-[#3cad51]">08 • LIGHTING</span>
                                    <span class="text-[10px] text-white/50">Hemat 60%</span>
                                </div>
                                <h4 class="mt-3 text-[17px] font-bold text-white">Lampu LED High-Bay Industri</h4>
                                <p class="mt-2 text-[12.5px] leading-[20px] text-white/70">
                                    Penerangan plafon tinggi hemat energi untuk pergudangan dan area perakitan pabrik.
                                </p>
                            </div>
                            <div class="mt-4 border-t border-white/10 pt-2.5 text-[11px] font-semibold text-[#d0d784]">
                                Philips • Osram • Garansi 3 Thn
                            </div>
                        </div>
                    </div>

                    {{-- Bottom Action Row --}}
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-4">
                        <p class="text-[13px] text-white/75">
                            Ketersediaan stok siap kirim (ready stock) di 6 cabang dengan garansi orisinalitas 100%.
                        </p>
                        <a href="#kontak" class="inline-flex items-center gap-2 rounded-full bg-[#3cad51] px-6 py-2.5 text-[12px] font-bold uppercase tracking-wider text-white transition hover:bg-[#349d43]">
                            Minta Penawaran Harga Proyek →
                        </a>
                    </div>
                </div>
            </section>

            {{-- ===== STACK CARD 2: KEUNGGULAN KOMPETITIF & STANDAR K3 (NO BORDER RADIUS, NO SHADOW) ===== --}}
            <section id="keunggulan" class="stack-card-section scroll-mt-0 w-full min-h-screen flex flex-col justify-center border-t border-black/10 bg-[#f4f2ef] text-[#1e4a3c] px-6 py-16 sm:px-12 lg:px-20 lg:py-20" style="--stack-idx: 1; z-index: 11;">
                <div class="w-full">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#006041]/15 pb-6">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-[2.5px] text-[#006041]">Komitmen Mutu &amp; Keselamatan</span>
                            <h3 class="text-[28px] font-black tracking-tight text-[#006041] sm:text-[38px] lg:text-[44px]">Mengapa Memilih Yudindo Elektrik?</h3>
                        </div>
                        <span class="rounded-full bg-[#006041] px-4 py-1.5 text-[12px] font-bold text-white">
                            Zero Incident Commitment
                        </span>
                    </div>

                    <div class="mt-10 grid gap-10 lg:grid-cols-2">
                        <div>
                            <p class="text-[16px] leading-[32px] text-[#444] sm:text-[18px]">
                                Kami membangun reputasi selama lebih dari 15 tahun berdasarkan 4 pilar utama yang menjamin ketepatan mutu, kepatuhan K3, dan efisiensi biaya proyek Anda.
                            </p>
                            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                                <div class="border border-black/10 bg-white p-6">
                                    <p class="text-[36px] font-black text-[#006041]">0%</p>
                                    <p class="text-[14px] font-bold text-[#222]">Toleransi Barang Palsu</p>
                                    <p class="mt-1 text-[12px] text-[#777]">Hanya mendistribusikan produk resmi bersertifikat SNI.</p>
                                </div>
                                <div class="border border-black/10 bg-white p-6">
                                    <p class="text-[36px] font-black text-[#006041]">12 Bln</p>
                                    <p class="text-[14px] font-bold text-[#222]">Garansi Pemasangan</p>
                                    <p class="mt-1 text-[12px] text-[#777]">Dukungan pemeliharaan purna jual dan suku cadang terjamin.</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex gap-4 border border-black/10 bg-white p-5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center bg-[#006041] text-[15px] font-bold text-white">1</span>
                                <div>
                                    <h4 class="text-[16px] font-bold text-[#222]">Teknisi Bersertifikasi BNSP &amp; K3</h4>
                                    <p class="mt-1 text-[13px] leading-[22px] text-[#666]">
                                        Tenaga ahli kami memegang Surat Izin Operator (SIO) dan Sertifikat Keahlian (SKA) resmi PUIL 2020.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4 border border-black/10 bg-white p-5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center bg-[#006041] text-[15px] font-bold text-white">2</span>
                                <div>
                                    <h4 class="text-[16px] font-bold text-[#222]">Transparansi BoQ &amp; Gambar As-Built</h4>
                                    <p class="mt-1 text-[13px] leading-[22px] text-[#666]">
                                        Rincian biaya jelas tanpa biaya tersembunyi, lengkap dengan cetak biru diagram satu garis (SLD).
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4 border border-black/10 bg-white p-5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center bg-[#006041] text-[15px] font-bold text-white">3</span>
                                <div>
                                    <h4 class="text-[16px] font-bold text-[#222]">Armada Logistik Sendiri di 6 Cabang</h4>
                                    <p class="mt-1 text-[13px] leading-[22px] text-[#666]">
                                        Pengiriman cepat langsung ke lokasi proyek untuk menjaga ketepatan jadwal konstruksi Anda.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ===== STACK CARD 3: TESTIMONI & REPUTASI KLIEN (NO BORDER RADIUS, NO SHADOW) ===== --}}
            <section id="testimoni" class="stack-card-section scroll-mt-0 w-full min-h-screen flex flex-col justify-center border-t border-black/10 bg-white text-[#222126] px-6 py-16 sm:px-12 lg:px-20 lg:py-20" style="--stack-idx: 2; z-index: 12;">
                <div class="w-full">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-black/10 pb-6">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-[2.5px] text-[#006041]">Reputasi &amp; Kepercayaan</span>
                            <h3 class="text-[28px] font-black tracking-tight text-[#006041] sm:text-[38px] lg:text-[44px]">Apa Kata Klien &amp; Mitra Kami?</h3>
                        </div>
                        <div class="flex items-center gap-1 text-[#f59e0b]">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                            <span class="ml-2 text-[12px] font-bold text-[#444]">4.9 / 5.0 (500+ Mitra Puas)</span>
                        </div>
                    </div>

                    <div class="mt-10 grid gap-6 lg:grid-cols-3">
                        <article class="flex flex-col justify-between border border-black/10 bg-[#fafafa] p-6">
                            <div>
                                <div class="flex items-center gap-1 text-[#f59e0b]">★★★★★</div>
                                <p class="mt-4 text-[14px] italic leading-[26px] text-[#555]">
                                    "Pemasangan trafo dan perakitan panel LVMDP di pabrik Cikarang kami dikerjakan sangat rapi dan tepat jadwal. Laporan pengujian serta sertifikat laik operasi (SLO) dibantu tuntas tanpa kendala."
                                </p>
                            </div>
                            <div class="mt-6 flex items-center gap-3 border-t border-black/5 pt-4">
                                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#006041] text-[14px] font-bold text-white">AP</span>
                                <div>
                                    <h4 class="text-[15px] font-bold text-[#222]">Ir. Andi Prasetyo</h4>
                                    <p class="text-[12px] text-[#777]">Project Director • Kawasan Industri Cikarang</p>
                                </div>
                            </div>
                        </article>

                        <article class="flex flex-col justify-between border border-black/10 bg-[#fafafa] p-6">
                            <div>
                                <div class="flex items-center gap-1 text-[#f59e0b]">★★★★★</div>
                                <p class="mt-4 text-[14px] italic leading-[26px] text-[#555]">
                                    "Sebagai pengelola gedung 24 lantai, kami sangat terbantu dengan respon tim teknis Yudindo Elektrik. Saat terjadi kendala di gardu distribusi, tim tiba dalam waktu kurang dari 45 menit."
                                </p>
                            </div>
                            <div class="mt-6 flex items-center gap-3 border-t border-black/5 pt-4">
                                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#006041] text-[14px] font-bold text-white">SW</span>
                                <div>
                                    <h4 class="text-[15px] font-bold text-[#222]">Sari Wulandari, S.T.</h4>
                                    <p class="text-[12px] text-[#777]">Building Manager • Menara Sudirman Jakarta</p>
                                </div>
                            </div>
                        </article>

                        <article class="flex flex-col justify-between border border-black/10 bg-[#fafafa] p-6">
                            <div>
                                <div class="flex items-center gap-1 text-[#f59e0b]">★★★★★</div>
                                <p class="mt-4 text-[14px] italic leading-[26px] text-[#555]">
                                    "Ketersediaan stok kabel NYY dan MCB Schneider berstandar SNI di Yudindo selalu ready saat kami butuh pengiriman cepat ke lokasi proyek di Surabaya. Harga kompetitif dan garansi jelas."
                                </p>
                            </div>
                            <div class="mt-6 flex items-center gap-3 border-t border-black/5 pt-4">
                                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#006041] text-[14px] font-bold text-white">BH</span>
                                <div>
                                    <h4 class="text-[15px] font-bold text-[#222]">Budi Hartono</h4>
                                    <p class="text-[12px] text-[#777]">Procurement Head • Kontraktor Rekacipta Utama</p>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div class="mt-10 flex flex-wrap items-center justify-between gap-4 bg-[#006041] p-6 text-white sm:p-8">
                        <div>
                            <h4 class="text-[18px] font-bold">Siap Mengembangkan Proyek Anda Bersama Kami?</h4>
                            <p class="mt-1 text-[13px] text-white/80">Dapatkan penawaran harga khusus untuk pengadaan barang proyek skala besar.</p>
                        </div>
                        <a href="#kontak" class="inline-flex h-11 items-center justify-center rounded-full bg-[#3cad51] px-6 text-[13px] font-bold uppercase tracking-wider text-white transition hover:bg-[#349d43]">
                            Hubungi Tim Kami Sekarang
                        </a>
                    </div>
                </div>
            </section>

        </div>

        {{-- ===== SECTION BERITA & PUBLIKASI ===== --}}
        <section id="berita" class="scroll-mt-20 w-full border-t border-black/10 bg-white px-6 py-20 sm:px-12 lg:px-20 lg:py-24">
            <div class="w-full">
                <div class="flex flex-col items-start justify-between gap-4 md:flex-row md:items-end">
                    <div>
                        <span class="inline-block rounded-full bg-[#006041]/10 px-4 py-1.5 text-[11px] font-bold uppercase tracking-[3px] text-[#006041]">
                            Publikasi &amp; Wawasan
                        </span>
                        <h2 class="mt-3 text-[32px] font-black text-[#006041] sm:text-[42px]">YudindoNews &amp; Artikel Terkini</h2>
                    </div>
                    <p class="max-w-md text-[14px] text-[#666]">
                        Kabar terbaru seputar industri kelistrikan, pembaruan standar SNI, dan aktivitas cabang di Indonesia.
                    </p>
                </div>

                <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        ['26 November 2026', 'Ekspansi Cabang ke-6 di Surabaya', 'Mempercepat jangkauan logistik dan respon darurat teknisi di kawasan industri Jawa Timur.', 'Ekspansi'],
                        ['28 Oktober 2026', 'Sertifikasi Ulang K3 untuk 150 Teknisi', 'Komitmen zero accident kami diperkuat melalui pelatihan intensif penanganan tegangan tinggi.', 'Keselamatan K3'],
                        ['22 Oktober 2026', 'Pembaruan Sertifikasi SNI & ISO 9001', 'Seluruh lini produk distribusi resmi dinyatakan lolos uji standar mutu ketat.', 'Standar Mutu'],
                        ['14 Oktober 2026', 'Peluncuran Armada Respon Cepat 24 Jam', 'Layanan penanganan gangguan darurat panel dan instalasi kini aktif 24/7 di seluruh cabang.', 'Layanan 24/7'],
                    ] as [$date, $title, $excerpt, $tag])
                        <article class="flex flex-col justify-between border border-black/10 bg-white">
                            <div>
                                <div class="relative overflow-hidden bg-[#eef4f0]">
                                    <img src="{{ asset('images/news-banner.svg') }}" alt="" class="h-[180px] w-full object-cover transition-transform duration-500 hover:scale-105" loading="lazy">
                                    <span class="absolute left-3 top-3 bg-[#006041] px-3 py-1 text-[10px] font-bold text-white">
                                        {{ $tag }}
                                    </span>
                                </div>
                                <div class="p-5">
                                    <p class="text-[12px] font-semibold text-[#828282]">{{ $date }}</p>
                                    <h3 class="mt-2 text-[16px] font-bold leading-snug text-[#222126]">{{ $title }}</h3>
                                    <p class="mt-3 text-[13px] leading-[22px] text-[#777]">{{ $excerpt }}</p>
                                </div>
                            </div>
                            <div class="border-t border-black/10 px-5 py-3">
                                <a href="#berita" class="inline-flex items-center gap-1.5 text-[12px] font-bold text-[#006041] hover:text-[#3cad51]">
                                    Baca Selengkapnya →
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== SECTION FAQ ===== --}}
        <section id="faq" class="scroll-mt-20 w-full border-t border-black/10 bg-[#f4f2ef] px-6 py-20 sm:px-12 lg:px-20 lg:py-24">
            <div class="mx-auto max-w-4xl">
                <div class="text-center">
                    <span class="inline-block rounded-full bg-[#006041]/10 px-4 py-1.5 text-[11px] font-bold uppercase tracking-[3px] text-[#006041]">
                        Pertanyaan Umum
                    </span>
                    <h2 class="mt-3 text-[32px] font-black text-[#006041] sm:text-[42px]">Frequently Asked Questions</h2>
                    <p class="mt-3 text-[15px] text-[#666]">
                        Pertanyaan umum seputar keaslian produk SNI, garansi instalasi, dan prosedur pemesanan.
                    </p>
                </div>

                <div class="mt-12 space-y-4">
                    @foreach ([
                        ['Apakah 8 produk kelistrikan tersebut memiliki sertifikat resmi SNI?', 'Ya, seluruh 8 produk yang kami distribusikan (kabel, MCB, MCCB, ACB, panel kustom, hingga lampu LED industri) 100% orisinal dan bersertifikasi SNI serta lulus uji LMK/PLN. Sertifikat keaslian akan disertakan saat pengiriman barang.'],
                        ['Bagaimana proses pemesanan dan pengiriman barang?', 'Anda dapat menghubungi kontak tim marketing atau mengisi formulir di bawah. Kami melayani pengiriman kilat ke seluruh Jabodetabek dan 6 cabang kota di Indonesia dengan armada logistik mandiri.'],
                        ['Apakah ada garansi untuk perakitan panel dan komponen?', 'Setiap panel LVMDP, Capacitor Bank, dan ATS yang kami rakit dilengkapi garansi pengerjaan 12 bulan serta garansi suku cadang resmi dari prinsipal masing-masing.'],
                        ['Bagaimana jika membutuhkan layanan darurat di luar jam kerja?', 'Kami menyiagakan teknisi piket darurat selama 24 jam sehari di nomor hotline WhatsApp 0812-3456-7890 untuk menangani trip panel atau gangguan instalasi darurat.'],
                    ] as [$question, $answer])
                        <div class="faq-item border border-black/10 bg-white transition">
                            <button type="button" class="faq-trigger flex w-full items-center justify-between gap-4 p-5 text-left" aria-expanded="false" aria-controls="faq-ans-{{ $loop->index }}" id="faq-trig-{{ $loop->index }}">
                                <span class="flex items-center gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#006041] text-[12px] font-bold text-white">0{{ $loop->iteration }}</span>
                                    <span class="text-[15px] font-bold text-[#222] sm:text-[16px]">{{ $question }}</span>
                                </span>
                                <span class="faq-icon flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-black/15 text-[#006041]">
                                    +
                                </span>
                            </button>
                            <div id="faq-ans-{{ $loop->index }}" class="faq-answer max-h-0 overflow-hidden transition-all duration-300" role="region" aria-labelledby="faq-trig-{{ $loop->index }}">
                                <p class="px-5 pb-5 pt-1 text-[14px] leading-[26px] text-[#666] sm:pl-[58px] sm:pr-8">{{ $answer }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== SECTION KONTAK & FORM PERMINTAAN PENAWARAN ===== --}}
        <section id="kontak" class="scroll-mt-20 w-full border-t border-black/10 bg-white px-6 py-20 sm:px-12 lg:px-20 lg:py-24">
            <div class="w-full">
                <div class="text-center">
                    <span class="inline-block rounded-full bg-[#006041]/10 px-4 py-1.5 text-[11px] font-bold uppercase tracking-[3px] text-[#006041]">
                        Hubungi Kami
                    </span>
                    <h2 class="mt-3 text-[32px] font-black text-[#006041] sm:text-[42px]">Konsultasi &amp; Permintaan Penawaran</h2>
                    <p class="mx-auto mt-3 max-w-xl text-[15px] text-[#666]">
                        Dapatkan pricelist resmi untuk 8 produk kelistrikan kami atau diskusikan kebutuhan proyek Anda.
                    </p>
                </div>

                <div class="mt-14 grid gap-10 lg:grid-cols-12">
                    {{-- Contact Info Cards --}}
                    <div class="space-y-6 lg:col-span-5">
                        <div class="border border-black/10 bg-[#f8faf8] p-7">
                            <h3 class="text-[20px] font-black text-[#006041]">Kantor Pusat &amp; Gudang Distribusi</h3>
                            <p class="mt-3 text-[14px] leading-[26px] text-[#666]">
                                Kompleks Ruko Mangga Dua Raya Blok C-12, Jl. Mangga Dua Raya, Jakarta Pusat 10730 — Indonesia.
                            </p>
                            <div class="mt-6 space-y-3 border-t border-black/10 pt-5 text-[14px]">
                                <div class="flex items-center gap-3 text-[#333]">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#006041]/10 text-[#006041]">📞</span>
                                    <span>(021) 6123-4567 • (021) 6123-4568</span>
                                </div>
                                <div class="flex items-center gap-3 text-[#333]">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#006041]/10 text-[#006041]">💬</span>
                                    <span class="font-bold text-[#006041]">WhatsApp 24 Jam: 0812-3456-7890</span>
                                </div>
                                <div class="flex items-center gap-3 text-[#333]">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#006041]/10 text-[#006041]">✉️</span>
                                    <span>halo@yudindoelektrik.co.id</span>
                                </div>
                            </div>
                        </div>

                        <div class="border border-[#006041]/20 bg-[#006041] p-7 text-white">
                            <span class="bg-white/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#d0d784]">Emergency Support</span>
                            <h4 class="mt-3 text-[18px] font-black">Layanan Siaga Gangguan Listrik</h4>
                            <p class="mt-2 text-[13px] leading-[22px] text-white/80">
                                Butuh penanganan trip panel pabrik atau pasokan kabel mendesak di luar jam kantor? Teknisi piket kami aktif 24 jam penuh.
                            </p>
                            <a href="https://wa.me/6281234567890?text=Halo%20Yudindo%20Elektrik%2C%20saya%20membutuhkan%20informasi%20produk%20kelistrikan" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#3cad51] px-5 py-2.5 text-[12px] font-bold uppercase tracking-wider text-white transition hover:bg-[#349d43]">
                                Chat WhatsApp Sekarang →
                            </a>
                        </div>
                    </div>

                    {{-- Form RFQ --}}
                    <div class="border border-black/10 bg-white p-8 lg:col-span-7">
                        <h3 class="text-[20px] font-black text-[#006041]">Formulir Permintaan Penawaran</h3>
                        <p class="mt-1 text-[13px] text-[#777]">Isi formulir dan tim kami akan segera menghubungi Anda dengan penawaran harga terbaik.</p>

                        <form id="contact-form" class="mt-6 space-y-4">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-[12px] font-bold text-[#333]" for="nama">Nama Lengkap *</label>
                                    <input type="text" id="nama" required placeholder="Budi Santoso" class="mt-1.5 w-full border border-black/15 px-4 py-2.5 text-[14px] text-[#222] transition focus:border-[#006041] focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[12px] font-bold text-[#333]" for="perusahaan">Nama Perusahaan / Proyek</label>
                                    <input type="text" id="perusahaan" placeholder="PT Maju Bangun Sejahtera" class="mt-1.5 w-full border border-black/15 px-4 py-2.5 text-[14px] text-[#222] transition focus:border-[#006041] focus:outline-none">
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-[12px] font-bold text-[#333]" for="email">Alamat Email *</label>
                                    <input type="email" id="email" required placeholder="budi@perusahaan.com" class="mt-1.5 w-full border border-black/15 px-4 py-2.5 text-[14px] text-[#222] transition focus:border-[#006041] focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[12px] font-bold text-[#333]" for="telepon">Nomor WhatsApp / HP *</label>
                                    <input type="tel" id="telepon" required placeholder="0812-xxxx-xxxx" class="mt-1.5 w-full border border-black/15 px-4 py-2.5 text-[14px] text-[#222] transition focus:border-[#006041] focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[12px] font-bold text-[#333]" for="kebutuhan">Produk yang Diminati *</label>
                                <select id="kebutuhan" required class="mt-1.5 w-full border border-black/15 px-4 py-2.5 text-[14px] text-[#222] transition focus:border-[#006041] focus:outline-none">
                                    <option value="Kabel NYM & NYY">01. Kabel Listrik NYM &amp; NYY SNI</option>
                                    <option value="MCB Schneider">02. Miniature Circuit Breaker (MCB)</option>
                                    <option value="MCCB Daya Menengah">03. Moulded Case Circuit Breaker (MCCB)</option>
                                    <option value="ACB Daya Besar">04. Air Circuit Breaker (ACB)</option>
                                    <option value="Panel LVMDP Custom">05. Panel Distribusi LVMDP Custom</option>
                                    <option value="Panel ATS-AMF">06. Panel Otomatis ATS - AMF Genset</option>
                                    <option value="Kapasitor Bank">07. Panel Kapasitor Bank</option>
                                    <option value="Lampu High-Bay LED">08. Lampu Industri LED High-Bay</option>
                                    <option value="Paket Lengkap Proyek">Paket Lengkap Pengadaan Proyek</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-[12px] font-bold text-[#333]" for="pesan">Rincian Jumlah &amp; Lokasi Pengiriman *</label>
                                <textarea id="pesan" rows="3" required placeholder="Tuliskan estimasi kuantitas yang dibutuhkan dan lokasi pengiriman..." class="mt-1.5 w-full border border-black/15 p-4 text-[14px] text-[#222] transition focus:border-[#006041] focus:outline-none"></textarea>
                            </div>

                            <button type="submit" class="flex h-12 w-full items-center justify-center gap-2 bg-[#006041] text-[14px] font-bold uppercase tracking-wider text-white transition hover:bg-[#007a52]">
                                Kirim Permintaan Penawaran
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </button>

                            <div id="form-alert" class="hidden bg-emerald-50 border border-emerald-300 p-4 text-[13px] text-emerald-800">
                                <strong>Terima kasih!</strong> Permintaan penawaran Anda telah kami terima. Tim marketing Yudindo Elektrik akan segera menghubungi WhatsApp Anda.
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== FOOTER PERUSAHAAN (NO BORDER RADIUS, NO SHADOW) ===== --}}
        <footer class="w-full border-t border-white/10 bg-[#0c1a16] text-white px-6 py-14 sm:px-12 lg:px-20">
            <div class="w-full">
                <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#3cad51]">
                                <svg viewBox="0 0 24 24" class="h-4 w-4 text-white" fill="currentColor"><path d="M13 2 4 14h6l-1 8 9-12h-6l1-8Z"/></svg>
                            </span>
                            <span class="text-[17px] font-extrabold tracking-tight">PT Yudindo Elektrik</span>
                        </div>
                        <p class="mt-4 text-[13px] leading-[24px] text-white/70">
                            Distributor resmi peralatan kelistrikan bersertifikasi SNI dan perakitan panel berkualitas tinggi sejak 2010.
                        </p>
                    </div>

                    <div>
                        <h4 class="text-[14px] font-bold uppercase tracking-wider text-[#d0d784]">Navigasi Cepat</h4>
                        <ul class="mt-4 space-y-2 text-[13px] text-white/75">
                            <li><a href="#home" class="hover:text-white transition">Home</a></li>
                            <li><a href="#about" class="hover:text-white transition">Our Story</a></li>
                            <li><a href="#produk" class="hover:text-white transition">8 Produk Kelistrikan</a></li>
                            <li><a href="#keunggulan" class="hover:text-white transition">Keunggulan K3</a></li>
                            <li><a href="#testimoni" class="hover:text-white transition">Testimoni Klien</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-[14px] font-bold uppercase tracking-wider text-[#d0d784]">Cabang Operasional</h4>
                        <ul class="mt-4 space-y-2 text-[13px] text-white/75">
                            <li><strong>Jakarta (Pusat):</strong> Mangga Dua Raya Blok C-12</li>
                            <li><strong>Surabaya:</strong> Rungkut Industri Raya</li>
                            <li><strong>Bandung:</strong> Soekarno Hatta Technopark</li>
                            <li><strong>Medan:</strong> Kawasan Industri KIM II</li>
                            <li><strong>Semarang:</strong> Kawasan Candi Pratama</li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-[14px] font-bold uppercase tracking-wider text-[#d0d784]">Kontak Langsung</h4>
                        <p class="mt-4 text-[13px] text-white/75">Hotline: (021) 6123-4567</p>
                        <p class="mt-1 text-[13px] font-bold text-[#3cad51]">WhatsApp 24/7: 0812-3456-7890</p>
                        <p class="mt-1 text-[13px] text-white/75">halo@yudindoelektrik.co.id</p>
                    </div>
                </div>

                <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-6 text-[12px] text-white/50 sm:flex-row">
                    <p>© {{ date('Y') }} PT Yudindo Elektrik Nusantara. All rights reserved.</p>
                    <a href="#home" class="hover:text-white">Kembali ke Atas ↑</a>
                </div>
            </div>
        </footer>

        {{-- ===== STYLING KHUSUS (NO BORDER RADIUS, NO SHADOW ON SECTIONS) ===== --}}
        <style>
            html { scroll-behavior: smooth; }

            /* Hero Title Typography matching the Nepalonia reference */
            .hero-title {
                font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
                font-size: clamp(38px, 6.5vw, 84px);
                font-weight: 500;
                line-height: 1.05;
                letter-spacing: -0.03em;
            }

            .hero-title span.italic {
                font-family: Georgia, 'Times New Roman', Cambria, serif;
                font-style: italic;
                font-weight: 300;
            }

            /* Nav Link indicator */
            .nav-item {
                position: relative;
                padding-bottom: 4px;
                transition: color 0.2s ease;
            }
            .nav-item::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 50%;
                width: 0;
                height: 2px;
                background: #ffffff;
                transition: width 0.25s ease, left 0.25s ease;
            }
            .nav-item:hover::after, .nav-item.is-active::after {
                width: 100%;
                left: 0;
            }

            /* Scrolled header state */
            .is-scrolled #header-inner {
                background: rgba(12, 26, 22, 0.95);
                backdrop-filter: blur(16px);
                padding-top: 14px;
                padding-bottom: 14px;
            }

            /* Scroll pill animation */
            @keyframes pillScroll {
                0% { transform: translateY(0); opacity: 1; }
                50% { transform: translateY(8px); opacity: 0.3; }
                100% { transform: translateY(0); opacity: 1; }
            }
            .animate-scroll-pill {
                animation: pillScroll 1.8s infinite ease-in-out;
            }

            /* Mobile Menu */
            .mobile-link {
                display: block;
                padding: 12px 0;
                font-size: 14px;
                font-weight: 600;
                color: #ffffff;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }
            .mobile-menu {
                max-height: 0;
                margin-top: 0;
                opacity: 0;
                transition: max-height .35s ease, opacity .25s ease, margin-top .25s ease;
            }
            .mobile-menu.is-open {
                max-height: 500px;
                margin-top: 10px;
                opacity: 1;
            }

            /* Watermark outline hollow text persis gambar Our Story */
            .outline-watermark {
                color: transparent;
                -webkit-text-stroke: 1.5px #dcdfe4;
                opacity: 0.65;
            }

            /* Mask image gradient fade to white persis gambar Fore Coffee */
            .story-image-fade {
                -webkit-mask-image: linear-gradient(to right, rgba(0,0,0,1) 60%, rgba(0,0,0,0) 100%);
                mask-image: linear-gradient(to right, rgba(0,0,0,1) 60%, rgba(0,0,0,0) 100%);
            }

            /* =========================================================================
               ===== STACKING SCROLL DYNAMICS (NO BORDER RADIUS, NO SHADOW) =====
               ========================================================================= */
            .stacking-container {
                position: relative;
                width: 100%;
                margin: 0;
                padding: 0;
            }

            .stack-card-section {
                position: relative;
                width: 100%;
                margin: 0;
                border-radius: 0 !important;
                box-shadow: none !important;
                transition: transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1), filter 0.3s ease;
                will-change: transform;
            }

            @media (min-width: 768px) {
                .stack-card-section {
                    position: sticky;
                    top: 0;
                }

                .stack-card-section.is-scaled-down {
                    transform: scale(0.98);
                    filter: brightness(0.92);
                }
            }

            .product-item {
                border-radius: 0 !important;
            }
            .product-item:hover {
                transform: translateY(-4px);
            }

            /* FAQ Accordion */
            .faq-item.is-open .faq-icon {
                transform: rotate(45deg);
                background-color: #006041;
                color: white;
            }
            .faq-icon {
                transition: transform 0.25s ease, background-color 0.25s ease, color 0.25s ease;
            }
        </style>

        {{-- ===== JAVASCRIPT LOGIC ===== --}}
        <script>
            (function () {
                var header = document.getElementById('site-header');
                var toggle = document.getElementById('menu-toggle');
                var menu = document.getElementById('mobile-menu');
                var links = document.querySelectorAll('.nav-item');

                // Header scroll effect
                function onScroll() {
                    header.classList.toggle('is-scrolled', window.scrollY > 40);
                }
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();

                // Mobile Menu
                function closeMenu() {
                    if (menu) {
                        menu.classList.remove('is-open');
                        toggle.setAttribute('aria-expanded', 'false');
                    }
                }
                if (toggle) {
                    toggle.addEventListener('click', function () {
                        var open = menu.classList.toggle('is-open');
                        toggle.setAttribute('aria-expanded', String(open));
                    });
                }
                if (menu) {
                    menu.addEventListener('click', function (e) {
                        if (e.target.tagName === 'A') { closeMenu(); }
                    });
                }

                // Stacking scroll effect (Flat sheets sticking smoothly)
                var stackCards = document.querySelectorAll('.stack-card-section');
                function updateStacking() {
                    if (!window.matchMedia('(min-width: 768px)').matches) {
                        stackCards.forEach(function (card) { card.classList.remove('is-scaled-down'); });
                        return;
                    }
                    stackCards.forEach(function (card, i) {
                        var next = stackCards[i + 1];
                        if (next) {
                            var nextRect = next.getBoundingClientRect();
                            var currentRect = card.getBoundingClientRect();
                            if (nextRect.top <= currentRect.top + 50) {
                                card.classList.add('is-scaled-down');
                            } else {
                                card.classList.remove('is-scaled-down');
                            }
                        }
                    });
                }
                window.addEventListener('scroll', updateStacking, { passive: true });
                window.addEventListener('resize', updateStacking);
                updateStacking();

                // Active nav item indicator
                var sections = document.querySelectorAll('section[id]');
                if ('IntersectionObserver' in window) {
                    var navObs = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                links.forEach(function (link) {
                                    link.classList.toggle('is-active', link.dataset.nav === entry.target.id);
                                });
                            }
                        });
                    }, { rootMargin: '-25% 0px -50% 0px' });
                    sections.forEach(function (sec) { navObs.observe(sec); });
                }

                // FAQ Accordion
                var triggers = document.querySelectorAll('.faq-trigger');
                triggers.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var item = btn.closest('.faq-item');
                        var panel = document.getElementById(btn.getAttribute('aria-controls'));
                        var isOpen = item.classList.contains('is-open');

                        triggers.forEach(function (other) {
                            var otherItem = other.closest('.faq-item');
                            var otherPanel = document.getElementById(other.getAttribute('aria-controls'));
                            if (otherItem !== item) {
                                otherItem.classList.remove('is-open');
                                other.setAttribute('aria-expanded', 'false');
                                if (otherPanel) { otherPanel.style.maxHeight = '0px'; }
                            }
                        });

                        if (isOpen) {
                            item.classList.remove('is-open');
                            btn.setAttribute('aria-expanded', 'false');
                            panel.style.maxHeight = '0px';
                        } else {
                            item.classList.add('is-open');
                            btn.setAttribute('aria-expanded', 'true');
                            panel.style.maxHeight = panel.scrollHeight + 'px';
                        }
                    });
                });

                // Form submit handler
                var form = document.getElementById('contact-form');
                var alertBox = document.getElementById('form-alert');
                if (form) {
                    form.addEventListener('submit', function (e) {
                        e.preventDefault();
                        var nama = document.getElementById('nama').value;
                        var perusahaan = document.getElementById('perusahaan').value;
                        var kebutuhan = document.getElementById('kebutuhan').value;
                        var pesan = document.getElementById('pesan').value;

                        if (alertBox) { alertBox.classList.remove('hidden'); }

                        setTimeout(function () {
                            var waMsg = "Halo Yudindo Elektrik,%0A%0ASaya " + encodeURIComponent(nama) +
                                (perusahaan ? " dari " + encodeURIComponent(perusahaan) : "") +
                                " ingin berkonsultasi mengenai produk " + encodeURIComponent(kebutuhan) +
                                ".%0A%0APesan:%0A" + encodeURIComponent(pesan);
                            window.open("https://wa.me/6281234567890?text=" + waMsg, "_blank");
                        }, 1200);
                    });
                }
            })();
        </script>
    </body>
</html>
