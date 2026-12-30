@props([
    'cards' => [
        [
            'index' => '01',
            'eyebrow' => 'PELAYANAN JOSJIS',
            'eyebrow_en' => 'EXCELLENT SERVICE',
            'title' => 'Pelayanan super ramah',
            'title_en' => 'Warm & attentive service',
            'description' => 'Pelayanan Yudindo Elektrik tidak hanya menjual perangkat, tetapi juga memberikan pengalaman konsultasi yang menyenangkan. Tim kami siap membantu Anda memilih perangkat yang sesuai dengan kebutuhan dan preferensi Anda.',
            'description_en' => 'Yudindo Elektrik does more than sell electronics—we deliver a pleasant, honest consultation experience. Our team helps you pick devices tailored to your needs and preferences.',
            'points' => [
                'Konsultasi personal & ramah',
                '3S (Service, Support, Satisfaction) dijamin',
            ],
            'points_en' => [
                'Personal & friendly consultation',
                '3S (Service, Support, Satisfaction) guaranteed',
            ],
            'image' => '../images/chose/ramah.jpeg',
            'alt' => 'Perangkat kerja modern di meja studio',
        ],
        [
            'index' => '02',
            'eyebrow' => 'GARANSI JOSJIS',
            'eyebrow_en' => 'OFFICIAL WARRANTY',
            'title' => '100% Produk Baru & Garansi Resmi Pabrikan',
            'title_en' => '100% Brand-New & Official Manufacturer Warranty',
            'description' => 'Semua unit berasal langsung dari distributor resmi dengan segel utuh dan kelengkapan yang diperiksa satu per satu. Tidak ada barang rekondisi atau komponen pengganti yang disembunyikan.',
            'description_en' => 'Every unit comes directly from authorized distributors with intact factory seals and individually checked accessories. No refurbished stock or hidden replacement parts.',
            'points' => [
                'Garansi resmi pabrikan',
                'Segel & kelengkapan terverifikasi',
            ],
            'points_en' => [
                'Official manufacturer warranty',
                'Verified factory seals & accessories',
            ],
            'image' => '../images/chose/garansi.jpeg',
            'alt' => 'Detail perangkat elektronik di showroom resmi',
        ],
        [
            'index' => '03',
            'eyebrow' => 'KEBUTUHAN ANDA TERPENUHI',
            'eyebrow_en' => 'TAILORED TO YOUR NEEDS',
            'title' => 'Memenuhi kebutuhan Anda',
            'title_en' => 'Built around your needs',
            'description' => 'Segala jenis kebutuhan Anda, baik untuk ruang kerja maupun hunian, kami pastikan terpenuhi dengan solusi yang tepat dan efisien. Tim teknisi kami siap melakukan instalasi dan konfigurasi sesuai permintaan Anda.',
            'description_en' => 'Whether for your workspace or home, we deliver accurate and efficient solutions. Our technicians are ready to handle installation and setup to your exact specifications.',
            'points' => [
                'Kebutuhan ruang kerja terpenuhi',
                'Keinginan barang elektronik terpenuhi',
            ],
            'points_en' => [
                'Complete workspace equipment solutions',
                'Home & lifestyle electronics fulfilled',
            ],
            'image' => '../images/chose/jempol.webp',
            'alt' => 'Teknisi memasang perangkat elektronik dengan rapi di lokasi',
        ],
        [
            'index' => '04',
            'eyebrow' => 'PRODUK BERKUALITAS',
            'eyebrow_en' => 'QUALITY PRODUCTS',
            'title' => 'Produk berkualitas & teruji',
            'title_en' => 'Curated & tested quality',
            'description' => 'Setiap perangkat elektronik di Yudindo Elektrik dipilih melalui kurasi ketat untuk daya tahan, efisiensi listrik, dan performa optimal jangka panjang bagi hunian maupun ruang kerja Anda.',
            'description_en' => 'Every device at Yudindo Elektrik passes strict curation for durability, energy efficiency, and long-term performance for your home or workspace.',
            'points' => [
                'Unit pilihan hemat daya & awet digunakan',
                'Melewati pengecekan kualitas sebelum pengiriman',
            ],
            'points_en' => [
                'Energy-efficient & long-lasting curated units',
                'Quality-checked prior to delivery',
            ],
            'image' => '../images/chose/nego.jpeg',
            'alt' => 'Kurasi perangkat elektronik berkualitas Yudindo Elektrik',
            'cta' => [
                'label' => 'Konsultasi Produk Berkualitas',
                'label_en' => 'Consult Quality Products',
                'message' => 'Saya ingin konsultasi rekomendasi produk elektronik berkualitas untuk ruang kerja dan hunian saya.',
                'message_en' => 'I would like to consult on quality electronics recommendations for my home and workspace.',
            ],
        ],
    ],
])

@php
    $stickyOffsets = [
        'top-16 z-10 sm:top-20',
        'top-[76px] z-20 sm:top-[96px]',
        'top-[88px] z-30 sm:top-[112px]',
        'top-[100px] z-40 sm:top-[128px]',
    ];

    $themes = [
        [
            'shell' => 'bg-[#F8F8F6] text-[#112428] transition-colors duration-300 dark:bg-[#0B1215] dark:text-[#F4F4F1]',
            'body' => 'text-[#5C6F73] dark:text-slate-400',
            'accent' => 'text-[#0E8A80]',
            'frame' => 'bg-[#E6F4F2] ring-1 ring-inset ring-[#112428]/10 dark:bg-white/5 dark:ring-white/10',
        ],
        [
            'shell' => 'bg-[#0D262D] text-[#F8F8F6]',
            'body' => 'text-[#F8F8F6]/70',
            'accent' => 'text-[#2DD4BF]',
            'frame' => 'border border-white/10 bg-[#0D262D]',
        ],
        [
            'shell' => 'bg-[#E6F4F2] text-[#112428] transition-colors duration-300 dark:bg-[#112428] dark:text-[#F4F4F1]',
            'body' => 'text-[#5C6F73] dark:text-slate-400',
            'accent' => 'text-[#0E8A80]',
            'frame' => 'bg-[#E2E8F0] ring-1 ring-inset ring-[#112428]/10 dark:bg-white/5 dark:ring-white/10',
        ],
        [
            'shell' => 'bg-[#112428] text-[#F8F8F6]',
            'body' => 'text-[#F8F8F6]/70',
            'accent' => 'text-[#2DD4BF]',
            'frame' => 'border border-white/10 bg-[#0D262D]',
        ],
    ];
@endphp

<section id="mengapa" x-data="whyChooseUs()" aria-labelledby="why-title" class="relative bg-[#09191F]">
    {{-- Fase 1: layar manifesto editorial yang tetap menjadi alas saat kartu naik. --}}
    <div
        data-why-manifesto
        class="sticky top-0 z-0 flex min-h-screen w-full flex-col items-center justify-center overflow-hidden bg-[#09191F] px-6 text-center"
    >
        {{-- Transisi tipis dari kanvas terang Catalog menuju Obsidian Petrol. --}}
        <div
            class="pointer-events-none absolute inset-x-0 top-0 z-10 h-12 bg-gradient-to-b from-[#F8F8F6] via-[#09191F]/20 to-[#09191F]"
            aria-hidden="true"
        ></div>

        <div x-cloak class="relative flex w-full flex-col items-center">
            <div
                class="mb-8 inline-flex items-center gap-3.5 transition duration-[800ms] ease-out"
                :class="revealed ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'"
            >
                <span data-why-logo class="inline-flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-[10px] bg-[#EAE8DF] ring-1 ring-white/15">
                    <img
                        src="{{ asset('images/favicon.png') }}"
                        alt=""
                        width="64"
                        height="64"
                        class="h-full w-full scale-[1.18] object-contain"
                        loading="eager"
                        decoding="async"
                        aria-hidden="true"
                    >
                </span>

                <span class="flex flex-col items-start">
                    <span class="text-sm font-medium leading-tight text-[#EAE8DF] sm:text-base">Yudindo</span>
                    <span class="text-sm font-normal leading-tight text-[#EAE8DF]/80 sm:text-base">Elektrik</span>
                </span>
            </div>

            <h2
                id="why-title"
                class="mx-auto max-w-4xl font-serif text-3xl font-normal leading-[1.16] tracking-tight text-[#EAE8DF] transition delay-100 duration-[800ms] ease-out sm:text-5xl lg:text-[54px]"
                :class="revealed ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'"
            >
                <span class="block" x-text="$store.prefs.t('why.titleLine1')">Kenapa Harus Yudindo Elektrik?</span>
                <span class="inline sm:block" x-text="$store.prefs.t('why.titleLine2')">"Kami tidak pernah meragukan pelanggan</span>
                <span class="inline sm:block" x-text="$store.prefs.t('why.titleLine3')">Meskipun permintaannya aneh aneh".</span>
            </h2>

            <p
                class="mx-auto mt-7 max-w-xl text-xs font-normal leading-relaxed text-[#EAE8DF]/60 transition delay-200 duration-[800ms] ease-out sm:text-[13px]"
                :class="revealed ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'"
                x-text="$store.prefs.t('why.subtitle')"
            >
                Yudindo Elektrik memadukan kurasi perangkat berteknologi tinggi dengan pemahaman mendalam terhadap kebutuhan Anda,beberapa hal yang menjadikan kami pilihan terbaik untuk kebutuhan elektronik Anda.
            </p>
        </div>
    </div>

    {{-- Fase 2: kartu full-bleed yang naik menutupi manifesto dan saling menumpuk. --}}
    <div data-why-stack class="relative z-10 w-full px-0 mx-0">
        <div class="relative w-full">
            @foreach ($cards as $card)
                @php
                    $theme = $themes[$loop->index] ?? $themes[0];
                    $sticky = $stickyOffsets[$loop->index] ?? $stickyOffsets[0];
                @endphp

                <article
                    id="why-card-{{ $loop->iteration }}"
                    data-why-card
                    aria-labelledby="why-card-title-{{ $loop->iteration }}"
                    class="sticky {{ $sticky }} w-full overflow-hidden rounded-t-[28px] rounded-b-none shadow-[0_-14px_34px_rgba(5,12,15,0.14)] lg:rounded-t-[44px] {{ $theme['shell'] }}"
                >
                    <div data-why-card-surface class="w-full origin-top transform-gpu will-change-transform">
                        <div class="mx-auto grid min-h-[460px] w-full max-w-7xl grid-cols-1 items-center gap-6 px-6 py-8 sm:gap-8 sm:px-10 sm:py-14 lg:min-h-[540px] lg:grid-cols-12 lg:gap-12 lg:py-20">
                            <div class="lg:col-span-6">
                                <p
                                    class="font-mono text-[11px] uppercase tracking-[0.18em] {{ $theme['accent'] }}"
                                    x-text="$store.prefs.pick(@js($card['index'] . ' / ' . $card['eyebrow']), @js($card['index'] . ' / ' . ($card['eyebrow_en'] ?? $card['eyebrow'])))"
                                >
                                    {{ $card['index'] }} / {{ $card['eyebrow'] }}
                                </p>

                                <h3
                                    id="why-card-title-{{ $loop->iteration }}"
                                    class="mt-4 max-w-xl text-2xl font-bold leading-[1.08] tracking-tight sm:mt-5 sm:text-4xl lg:text-[44px]"
                                    x-text="$store.prefs.pick(@js($card['title']), @js($card['title_en'] ?? $card['title']))"
                                >
                                    {{ $card['title'] }}
                                </h3>

                                <p
                                    class="mt-4 max-w-lg text-[13px] leading-relaxed sm:mt-5 sm:text-base {{ $theme['body'] }}"
                                    x-text="$store.prefs.pick(@js($card['description']), @js($card['description_en'] ?? $card['description']))"
                                >
                                    {{ $card['description'] }}
                                </p>

                                <ul class="mt-5 grid gap-2.5 sm:mt-7 sm:gap-3">
                                    @foreach ($card['points'] as $pointIndex => $point)
                                        <li class="flex items-start gap-3 text-xs leading-5 sm:text-sm sm:leading-6 {{ $theme['body'] }}">
                                            <svg
                                                viewBox="0 0 20 20"
                                                class="mt-0.5 h-4 w-4 shrink-0 {{ $theme['accent'] }}"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                aria-hidden="true"
                                            >
                                                <circle cx="10" cy="10" r="8.25"></circle>
                                                <path d="m6.5 10.2 2.3 2.3 4.8-5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                            <span x-text="$store.prefs.pick(@js($point), @js($card['points_en'][$pointIndex] ?? $point))">{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                @if (! empty($card['cta']))
                                    <button
                                        type="button"
                                        data-advisor-message="{{ $card['cta']['message'] }}"
                                        class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#0E8A80] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#0E8A80] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2DD4BF] focus-visible:ring-offset-2 focus-visible:ring-offset-[#112428] sm:mt-8 sm:px-6 sm:py-3 sm:text-sm"
                                        @click="$dispatch('advisor:ask', { message: $store.prefs.pick(@js($card['cta']['message']), @js($card['cta']['message_en'] ?? $card['cta']['message'])) })"
                                    >
                                        <span x-text="$store.prefs.pick(@js($card['cta']['label']), @js($card['cta']['label_en'] ?? $card['cta']['label']))">{{ $card['cta']['label'] }}</span>
                                        <span aria-hidden="true">↗</span>
                                    </button>
                                @endif
                            </div>

                            <div class="lg:col-span-6">
                                <div class="relative aspect-[16/10] overflow-hidden rounded-2xl {{ $theme['frame'] }}">
                                    <img
                                        src="{{ $card['image'] }}"
                                        alt="{{ $card['alt'] }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-full w-full object-cover transition-transform duration-700 ease-out hover:scale-[1.03]"
                                        onerror="this.style.display = 'none'"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

@pushOnce('scripts')
    <script>
        const registerWhyChooseUs = () => {
            Alpine.data('whyChooseUs', () => ({
                cards: [],
                frame: 0,
                active: true,
                reduced: false,
                revealed: false,
                observer: null,
                revealObserver: null,
                motionQuery: null,
                manifesto: null,
                stackRoot: null,
                handleScroll: null,
                handleResize: null,
                handleMotion: null,
                handleLenis: null,

                init() {
                    this.cards = Array.from(this.$el.querySelectorAll('[data-why-card]'));
                    this.manifesto = this.$el.querySelector('[data-why-manifesto]');
                    this.stackRoot = this.$el.querySelector('[data-why-stack]');
                    this.motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
                    this.reduced = this.motionQuery.matches;

                    if (this.reduced || ! ('IntersectionObserver' in window) || ! this.manifesto) {
                        this.revealed = true;
                    } else {
                        this.revealObserver = new IntersectionObserver((entries) => {
                            if (entries.some((entry) => entry.isIntersecting)) {
                                this.revealed = true;
                                this.revealObserver.disconnect();
                            }
                        }, { threshold: 0.25 });

                        this.revealObserver.observe(this.manifesto);
                    }

                    if (this.reduced || this.cards.length < 2) {
                        this.reset();

                        return;
                    }

                    this.handleScroll = () => this.schedule();
                    this.handleResize = () => this.schedule();
                    this.handleMotion = (event) => {
                        this.reduced = event.matches;

                        if (this.reduced) {
                            this.revealed = true;
                            this.reset();
                        } else {
                            this.schedule();
                        }
                    };
                    this.handleLenis = () => this.schedule();

                    window.addEventListener('scroll', this.handleScroll, { passive: true });
                    window.addEventListener('resize', this.handleResize, { passive: true });
                    this.motionQuery.addEventListener?.('change', this.handleMotion);
                    window.lenis?.on?.('scroll', this.handleLenis);

                    if ('IntersectionObserver' in window) {
                        this.observer = new IntersectionObserver((entries) => {
                            this.active = entries.some((entry) => entry.isIntersecting);

                            if (this.active) {
                                this.schedule();
                            }
                        }, {
                            rootMargin: '240px 0px 240px 0px',
                        });

                        this.observer.observe(this.stackRoot ?? this.$el);
                    }

                    this.schedule();
                },

                schedule() {
                    if (this.reduced || ! this.active || this.frame) {
                        return;
                    }

                    this.frame = window.requestAnimationFrame(() => this.paint());
                },

                paint() {
                    this.frame = 0;

                    const viewport = window.innerHeight;
                    const range = Math.max(viewport * 0.7, 320);

                    this.cards.forEach((card, index) => {
                        const nextCard = this.cards[index + 1];
                        const surface = card.querySelector('[data-why-card-surface]');

                        if (! surface) {
                            return;
                        }

                        if (! nextCard) {
                            surface.style.transform = '';

                            return;
                        }

                        const cardTop = card.getBoundingClientRect().top;
                        const nextTop = nextCard.getBoundingClientRect().top;
                        const progress = Math.min(1, Math.max(0, 1 - ((nextTop - cardTop) / range)));

                        if (progress < 0.001) {
                            surface.style.transform = '';

                            return;
                        }

                        const scale = 1 - (progress * 0.015);

                        surface.style.transform = `scale(${scale.toFixed(4)})`;
                    });
                },

                reset() {
                    this.cards.forEach((card) => {
                        const surface = card.querySelector('[data-why-card-surface]');

                        if (surface) {
                            surface.style.transform = '';
                        }
                    });
                },

                destroy() {
                    if (this.frame) {
                        window.cancelAnimationFrame(this.frame);
                    }

                    this.observer?.disconnect();
                    this.revealObserver?.disconnect();
                    this.motionQuery?.removeEventListener?.('change', this.handleMotion);

                    if (this.handleScroll) {
                        window.removeEventListener('scroll', this.handleScroll);
                    }

                    if (this.handleResize) {
                        window.removeEventListener('resize', this.handleResize);
                    }

                    if (this.handleLenis) {
                        window.lenis?.off?.('scroll', this.handleLenis);
                    }
                },
            }));
        };

        if (window.Alpine && typeof window.Alpine.data === 'function') {
            registerWhyChooseUs();
        } else {
            document.addEventListener('alpine:init', registerWhyChooseUs);
        }
    </script>
@endPushOnce
