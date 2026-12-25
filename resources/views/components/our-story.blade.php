@props([
    'timeline' => [
        [
            'id' => 'riset-konsep',
            'card_phase' => 'JAN 2024 • RISET',
            'card_phase_en' => 'JAN 2024 • RESEARCH',
            'card_title' => 'Riset & Konsep Kurasi',
            'card_title_en' => 'Research & Curation Concept',
            'phase' => 'Awal 2025 • Fase Perintisan',
            'phase_en' => 'Early 2025 • Pioneering Phase',
            'title' => 'LAHIRNYA YUDINDO ELEKTRIK',
            'title_en' => 'THE BIRTH OF YUDINDO ELEKTRIK',
            'description' => 'Ide Yudindo Elektrik dimulai dari satu pertanyaan sederhana: bagaimana memilih perangkat kerja yang benar-benar sesuai kebutuhan? Kami meriset ruang kerja, memetakan merek yang punya dukungan resmi, lalu menyusun prinsip kurasi yang jujur dan mudah dipahami.',
            'description_en' => 'Yudindo Elektrik began with one simple question: how do you choose work devices that truly fit your needs? We researched workspaces, mapped brands with official support, and built an honest, easy-to-understand curation standard.',
            'detail' => 'Catatan awal kurasi: daftar merek, standar garansi, dan kriteria uji durabilitas yang menjadi fondasi Yudindo Elektrik.',
            'detail_en' => 'Early curation notes: partner brand list, warranty standards, and durability testing criteria that form Yudindo Elektrik’s foundation.',
            'image' => asset('images/gambaran.webp'),
            'card_image' => asset('images/gambaran.webp'),
            'alt' => 'Suasana showroom perangkat elektronik saat fase riset Yudindo Elektrik',
        ],
        [
            'id' => 'gerai-perdana',
            'card_phase' => 'MEI 2024 • PEMBUKAAN',
            'card_phase_en' => 'MAY 2024 • GRAND OPENING',
            'card_title' => 'Pembukaan Gerai Perdana',
            'card_title_en' => 'First Store Opening',
            'phase' => 'Maret 2025 • Fase Pembukaan',
            'phase_en' => 'March 2025 • Opening Phase',
            'title' => 'GERAI PERTAMA DIBUKA',
            'title_en' => 'FIRST STORE OPENED',
            'description' => 'Setelah bulanan riset, gerai pertama Yudindo Elektrik membuka pintu dengan satu komitmen: setiap rekomendasi harus bisa dipertanggungjawabkan. Pelanggan datang bukan hanya untuk melihat harga, tetapi untuk berdiskusi dan membandingkan pilihan dengan tenang.',
            'description_en' => 'After months of research, the first Yudindo Elektrik store opened with one commitment: every recommendation must be accountable. Customers visit not only to check prices, but to discuss and compare options comfortably.',
            'detail' => 'Dokumentasi hari pertama gerai: rak produk yang dirapikan, area konsultasi, dan tim yang siap menyambut pelanggan.',
            'detail_en' => 'First-day store documentation: organized display shelves, consultation area, and a team ready to welcome customers.',
            'image' => asset('images/perdana.jpg'),
            'card_image' => asset('images/perdana.jpg'),
            'alt' => 'Suasana gerai elektronik saat pembukaan pertama Yudindo Elektrik',
        ],
        [
            'id' => 'standar-instalasi',
            'card_phase' => 'JUN 2024 • OPERASIONAL',
            'card_phase_en' => 'JUN 2024 • OPERATIONS',
            'card_title' => 'Karyawan Pertama',
            'card_title_en' => 'First Team Members',
            'phase' => 'Juni 2025 • Fase Operasional',
            'phase_en' => 'June 2025 • Operational Phase',
            'title' => 'KARYAWAN PERTAMA',
            'title_en' => 'FIRST TEAM MEMBERS',
            'description' => 'Tim Yudindo Elektrik kini lengkap dengan teknisi yang terlatih. Setiap instalasi dilakukan dengan standar presisi: penempatan perangkat yang ergonomis, kerapian kabel, uji fungsi menyeluruh, dan edukasi pelanggan agar bisa memanfaatkan perangkat secara optimal.',
            'description_en' => 'Yudindo Elektrik grew with trained technicians on board. Every installation follows strict precision standards: ergonomic placement, neat cabling, full functional testing, and customer walkthroughs.',
            'detail' => 'Checklist instalasi Yudindo Elektrik: penempatan perangkat, kerapian kabel, uji fungsi, dan edukasi pelanggan.',
            'detail_en' => 'Yudindo Elektrik installation checklist: device placement, cable neatness, functional testing, and customer guidance.',
            'image' => asset('images/karyawan.png'),
            'card_image' => asset('images/karyawan.png'),
            'alt' => 'Teknisi Yudindo Elektrik melakukan instalasi perangkat di ruang kerja',
        ],
    ],
])

<section
    x-cloak
    x-data="timelineStory(@js($timeline))"
    x-effect="document.body.style.overflow = lightboxOpen ? 'hidden' : ''"
    {{ $attributes->merge([
        'id' => 'our-story',
        'class' => 'relative z-20 isolate transform-gpu mt-0 flex min-h-[680px] overflow-hidden bg-[#112428] pt-16 pb-48 text-[#F8F8F6] sm:pt-20 sm:pb-60 lg:min-h-[760px]',
    ]) }}
    style="clip-path: ellipse(160% 103% at 50% 103%); -webkit-clip-path: ellipse(160% 103% at 50% 103%);"
    @scroll.window.passive="handlePageScroll()"
    @resize.window.passive="handleResize()"
    @pointermove.window="drag($event)"
    @pointerup.window="endDrag($event)"
    @pointercancel.window="endDrag($event)"
>
    <span id="cerita" class="sr-only" aria-hidden="true"></span>

    {{-- Full-bleed background with smooth crossfade transition --}}
    <div x-cloak class="pointer-events-none absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
        <template x-for="(item, index) in items" :key="item.id">
            <img
                data-timeline-image
                :src="item.image"
                :alt="item.alt"
                decoding="async"
                draggable="false"
                class="pointer-events-none absolute inset-0 h-full w-full select-none object-cover transform-gpu transition-opacity duration-500"
                :class="index === activeIndex ? 'opacity-100' : 'opacity-0'"
            >
        </template>

        <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#0B191E]/95 via-[#112428]/75 to-[#112428]/45"></div>
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#0B191E]/75 via-transparent to-[#112428]/60 shadow-[inset_0_16px_32px_rgba(5,12,15,0.65)]"></div>
    </div>

    {{-- Multi-stop smoky mist: progressive blur, soft grey haze, then a warm alabaster dissolve. --}}
    <div
        class="pointer-events-none absolute inset-x-0 -bottom-2 z-10 h-64 transform-gpu backdrop-blur-[6px] sm:h-80"
        style="-webkit-mask-image: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.15) 35%, rgba(0,0,0,0.55) 68%, black 100%); mask-image: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.15) 35%, rgba(0,0,0,0.55) 68%, black 100%);"
    ></div>

    <div
        class="pointer-events-none absolute inset-x-0 -bottom-1 z-10 h-56 sm:h-72"
        style="background: linear-gradient(to bottom, transparent 0%, rgba(201,209,206,0.06) 18%, rgba(178,190,187,0.14) 38%, rgba(196,204,201,0.28) 56%, rgba(222,226,221,0.52) 72%, rgba(240,241,237,0.82) 86%, rgba(248,248,246,0.97) 96%, #F8F8F6 100%);"
    ></div>

    {{-- Final alabaster cap: guarantees a borderless join with the catalog canvas. --}}
    <div class="pointer-events-none absolute inset-x-0 bottom-0 z-10 h-20 bg-gradient-to-b from-transparent to-[#F8F8F6]"></div>

    {{-- Dark-mode cap overrides the light dissolve so the story joins the dark canvas. --}}
    <div class="pointer-events-none absolute inset-x-0 bottom-0 z-10 hidden h-64 bg-gradient-to-b from-transparent via-[#09191F]/80 to-[#09191F] dark:block"></div>

    <div
        x-data="scrollReveal()"
        data-reveal-group
        class="container-editorial relative z-10 flex flex-1 flex-col justify-center pb-16 sm:pb-20 lg:pb-24"
    >
        <div data-reveal="clip-left" class="mb-10 font-mono text-xs uppercase tracking-[0.2em] text-[#2DD4BF] sm:mb-12" x-text="$store.prefs.t('story.eyebrow')">
            OUR STORY — PERJALANAN YUDINDO ELEKTRIK
        </div>

        <div class="grid flex-1 gap-10 lg:grid-cols-12 lg:items-stretch lg:gap-12">
            {{-- Active milestone detail --}}
            <div class="lg:col-span-5">
                <div data-reveal="slide-left" class="relative min-h-[300px] sm:min-h-[330px] lg:min-h-[380px]">
                    <template x-for="(item, index) in items" :key="item.id">
                        <div
                            data-timeline-detail
                            x-show="index === activeIndex"
                            x-transition.opacity.duration.500ms
                            class="absolute inset-0 flex flex-col justify-center"
                        >
                            <div class="mb-4 h-1 w-10 rounded-full bg-[#2DD4BF]" aria-hidden="true"></div>

                            <p class="font-mono text-[11px] uppercase tracking-[0.18em] text-[#CBD5E1]" x-text="$store.prefs.pick(item.phase, item.phase_en)"></p>

                            <h2
                                class="mt-4 text-4xl font-extrabold uppercase leading-[1.05] tracking-tight text-[#F8F8F6] sm:text-5xl lg:text-6xl"
                                x-text="$store.prefs.pick(item.title, item.title_en)"
                            ></h2>

                            <p class="mt-5 max-w-md text-sm leading-relaxed text-slate-300 sm:text-base" x-text="$store.prefs.pick(item.description, item.description_en)"></p>

                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                <button
                                    type="button"
                                    class="flex h-11 w-11 items-center justify-center rounded-full bg-[#0E8A80] text-white transition hover:bg-[#0F766E]"
                                    :aria-label="`${$store.prefs.t('story.viewFullPhoto')}: ${$store.prefs.pick(item.title, item.title_en)}`"
                                    @click="openLightbox()"
                                >
                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                        <circle cx="8.5" cy="9" r="1.5"></circle>
                                        <path d="m5 17 4.5-4.5 3 3L16 12l3 3"></path>
                                    </svg>
                                </button>

                                <button
                                    type="button"
                                    class="rounded-full border border-white/30 px-5 py-2.5 text-xs uppercase tracking-widest text-[#F8F8F6] transition hover:border-[#2DD4BF] hover:text-[#2DD4BF]"
                                    @click="openLightbox()"
                                    x-text="$store.prefs.t('story.viewFullPhoto')"
                                >
                                    Lihat Foto Penuh
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Draggable timeline cards --}}
            <div class="flex flex-col justify-end lg:col-span-7">
                <div data-reveal="slide-right">
                    <div
                        x-ref="track"
                        @pointerdown="startDrag($event)"
                        @dragstart.prevent
                        class="relative touch-pan-y overflow-hidden pb-6 pt-3"
                        :class="{ 'pointer-events-none': isPageScrolling, 'cursor-grabbing': isDragging, 'cursor-grab': ! isDragging }"
                    >
                        <div
                            x-ref="row"
                            class="flex w-full select-none gap-4 will-change-transform transform-gpu"
                            :class="! isDragging && ! reduceMotion ? 'transition-transform duration-500 ease-out' : ''"
                            :style="`transform: translate3d(${translateX}px, 0, 0)`"
                        >
                            <template x-for="(item, index) in items" :key="item.id">
                                <button
                                    type="button"
                                    data-timeline-card
                                    class="group relative h-[330px] w-[85%] shrink-0 overflow-hidden rounded-2xl border border-white/10 text-left shadow-[0_14px_34px_rgba(5,12,15,0.45)] transition-all duration-300 will-change-transform transform-gpu hover:-translate-y-1.5 hover:border-[#2DD4BF] sm:w-[calc(50%_-_0.5rem)] lg:w-[calc(33.333%_-_0.6667rem)]"
                                    :class="index === activeIndex ? '-translate-y-2 border-[#2DD4BF]' : ''"
                                    :aria-label="`Milestone ${formatIndex(index)}: ${item.card_title}. Klik untuk ${index === activeIndex ? 'membuka foto penuh' : 'melihat detail'}`"
                                    @click="handleCardClick(index)"
                                >
                                    <img
                                        draggable="false"
                                        decoding="async"
                                        class="pointer-events-none absolute inset-0 h-full w-full select-none object-cover transform-gpu transition-transform duration-500 ease-out group-hover:scale-105"
                                        :src="item.card_image || item.image"
                                        :alt="item.alt"
                                        loading="lazy"
                                    >

                                    <div class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>

                                    {{-- Direct zoom trigger on every card so any photo can be zoomed immediately --}}
                                    <span
                                        role="button"
                                        tabindex="0"
                                        @click.stop="openLightbox(index)"
                                        @keydown.enter.stop.prevent="openLightbox(index)"
                                        :aria-label="`Perbesar foto: ${$store.prefs.pick(item.card_title, item.card_title_en)}`"
                                        class="absolute right-3 top-3 z-20 flex h-9 w-9 items-center justify-center rounded-full border border-white/25 bg-[#09191F]/70 text-white/90 backdrop-blur-sm transition-all duration-200 hover:scale-110 hover:border-[#2DD4BF] hover:bg-[#0E8A80] hover:text-white"
                                    >
                                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="11" cy="11" r="7" />
                                            <path d="m21 21-4.35-4.35" />
                                            <path d="M11 8v6M8 11h6" />
                                        </svg>
                                    </span>

                                    <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5">
                                        <div
                                            class="h-px w-10 rounded-full transition-colors duration-500"
                                            :class="index === activeIndex ? 'bg-[#2DD4BF]' : 'bg-white/70 dark:bg-[#131E24]/70'"
                                            aria-hidden="true"
                                        ></div>

                                        <p class="mt-3 font-mono text-[11px] uppercase tracking-[0.14em] text-slate-300" x-text="$store.prefs.pick(item.card_phase, item.card_phase_en)"></p>
                                        <p class="mt-1 text-base font-bold uppercase leading-tight text-white sm:text-lg md:text-base lg:text-lg" x-text="$store.prefs.pick(item.card_title, item.card_title_en)"></p>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="relative z-20 mt-8 flex items-center gap-3 sm:gap-5">
                        <button
                            type="button"
                            class="flex h-11 w-11 items-center justify-center rounded-full border border-white/25 text-[#F8F8F6] transition-all hover:border-[#0E8A80] hover:bg-[#0E8A80]"
                            aria-label="Milestone sebelumnya"
                            @click="go(-1)"
                        >
                            <span aria-hidden="true">&lt;</span>
                        </button>

                        <div
                            class="relative h-[2px] flex-1 bg-white/20 dark:bg-[#131E24]/20"
                            role="progressbar"
                            aria-label="Progres timeline Our Story"
                            aria-valuemin="1"
                            :aria-valuemax="items.length"
                            :aria-valuenow="activeIndex + 1"
                        >
                            <div
                                data-timeline-progress
                                class="absolute inset-y-0 left-0 bg-[#2DD4BF] transition-[width] duration-500 ease-out"
                                :style="`width: ${progress}%`"
                            ></div>
                        </div>

                        <button
                            type="button"
                            class="flex h-11 w-11 items-center justify-center rounded-full border border-white/25 text-[#F8F8F6] transition-all hover:border-[#0E8A80] hover:bg-[#0E8A80]"
                            aria-label="Milestone berikutnya"
                            @click="go(1)"
                        >
                            <span aria-hidden="true">&gt;</span>
                        </button>

                        <span class="text-4xl font-extrabold tabular-nums text-[#F8F8F6] sm:text-5xl" x-text="formatIndex(activeIndex)"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Photo lightbox: teleported to body so clipping, overflow, and navbar stacking cannot crop it. --}}
    <template x-teleport="body">
        <div
            x-cloak
            x-show="lightboxOpen"
            x-transition.opacity.duration.200ms
            class="fixed inset-0 z-[9999] flex items-center justify-center bg-[#09191F]/90 p-4 backdrop-blur-md sm:p-8"
            role="dialog"
            aria-modal="true"
            aria-labelledby="timeline-lightbox-title"
            @keydown.escape.window="closeLightbox()"
            @keydown.arrow-left.window="if (lightboxOpen) go(-1)"
            @keydown.arrow-right.window="if (lightboxOpen) go(1)"
            @click.self="closeLightbox()"
        >
            <template x-if="lightboxOpen">
                <div
                    data-lenis-prevent
                    x-transition:enter="transition duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
                    x-transition:enter-start="translate-y-4 scale-[0.98] opacity-0"
                    x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                    x-transition:leave="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]"
                    x-transition:leave-start="translate-y-0 scale-100 opacity-100"
                    x-transition:leave-end="translate-y-3 scale-[0.98] opacity-0"
                    class="relative flex max-h-[88vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl border border-white/15 bg-[#0D262D] shadow-2xl"
                >
                    <button
                        x-ref="lightboxClose"
                        type="button"
                        class="absolute right-3 top-3 z-30 flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-[#09191F]/90 text-white shadow-lg transition-colors hover:bg-[#0E8A80]"
                        aria-label="Tutup foto penuh"
                        @click="closeLightbox()"
                    >
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18"></path>
                        </svg>
                    </button>

                    <div class="relative flex items-center justify-center bg-black/50">
                        <button
                            type="button"
                            class="absolute left-3 top-1/2 z-20 flex h-10 w-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-[#09191F]/85 text-white shadow-lg transition-colors hover:border-[#2DD4BF] hover:bg-[#0E8A80]"
                            aria-label="Foto sebelumnya"
                            @click="go(-1)"
                        >
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>

                        <img
                            draggable="false"
                            class="max-h-[58vh] w-full select-none object-contain transform-gpu sm:max-h-[64vh]"
                            :src="activeItem.image"
                            :alt="activeItem.alt"
                        >

                        <button
                            type="button"
                            class="absolute right-3 top-1/2 z-20 flex h-10 w-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-[#09191F]/85 text-white shadow-lg transition-colors hover:border-[#2DD4BF] hover:bg-[#0E8A80]"
                            aria-label="Foto berikutnya"
                            @click="go(1)"
                        >
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                    </div>

                    <div class="shrink-0 p-5 sm:p-6">
                        <p class="font-mono text-[11px] uppercase tracking-[0.18em] text-[#2DD4BF]" x-text="$store.prefs.pick(activeItem.card_phase, activeItem.card_phase_en)"></p>
                        <h3 id="timeline-lightbox-title" class="mt-2 text-2xl font-extrabold uppercase leading-tight text-[#F8F8F6] sm:text-3xl" x-text="$store.prefs.pick(activeItem.title, activeItem.title_en)"></h3>
                        <p class="mt-3 max-w-3xl text-sm leading-relaxed text-slate-300 sm:text-base" x-text="$store.prefs.pick(activeItem.detail, activeItem.detail_en)"></p>
                    </div>
                </div>
            </template>
        </div>
    </template>
</section>

@pushOnce('scripts')
    <script>
        const registerTimelineStory = () => {
            Alpine.data('timelineStory', (items = []) => ({
                items,
                activeIndex: 0,
                isDragging: false,
                hasDragged: false,
                dragStartX: 0,
                dragStartTranslate: 0,
                dragTranslate: 0,
                translateX: 0,
                dragFrame: null,
                isPageScrolling: false,
                pageScrollTimeout: null,
                resizeTimeout: null,
                lightboxOpen: false,
                reduceMotion: false,
                lastActiveElement: null,

                get activeItem() {
                    return this.items[this.activeIndex] ?? {};
                },

                get progress() {
                    return this.items.length ? ((this.activeIndex + 1) / this.items.length) * 100 : 0;
                },

                init() {
                    this.reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                    this.$watch('activeIndex', () => this.syncTrackPosition());
                    this.$nextTick(() => this.syncTrackPosition());
                },

                destroy() {
                    if (this.dragFrame !== null) {
                        window.cancelAnimationFrame(this.dragFrame);
                        this.dragFrame = null;
                    }

                    window.clearTimeout(this.pageScrollTimeout);
                    window.clearTimeout(this.resizeTimeout);

                    if (this.lightboxOpen) {
                        document.documentElement.classList.remove('overflow-hidden');
                        document.body.style.overflow = '';
                        window.lenis?.start();
                    }
                },

                handlePageScroll() {
                    this.isPageScrolling = true;
                    window.clearTimeout(this.pageScrollTimeout);
                    this.pageScrollTimeout = window.setTimeout(() => {
                        this.isPageScrolling = false;
                    }, 100);
                },

                handleResize() {
                    // Tunggu sampai breakpoint & lebar kartu stabil sebelum menghitung ulang posisi.
                    window.clearTimeout(this.resizeTimeout);
                    this.resizeTimeout = window.setTimeout(() => {
                        this.syncTrackPosition();
                    }, 150);
                },

                formatIndex(index) {
                    return String(index + 1).padStart(2, '0');
                },

                getVisibleCards() {
                    if (window.innerWidth >= 1024) {
                        return 3;
                    }

                    if (window.innerWidth >= 640) {
                        return 2;
                    }

                    return 1;
                },

                getMaxIndex() {
                    return Math.max(0, this.items.length - this.getVisibleCards());
                },

                storyRoot() {
                    return this.$el?.closest('section') ?? document.getElementById('our-story');
                },

                getTrackEl() {
                    return this.storyRoot()?.querySelector('[x-ref="track"]') ?? null;
                },

                getRowEl() {
                    return this.storyRoot()?.querySelector('[x-ref="row"]') ?? null;
                },

                getStepSize() {
                    const card = this.getRowEl()?.querySelector('[data-timeline-card]');

                    if (! card) {
                        return 0;
                    }

                    return card.offsetWidth + 16;
                },

                select(index) {
                    if (index < 0 || index >= this.items.length || index === this.activeIndex) {
                        return;
                    }

                    this.activeIndex = index;
                },

                go(direction) {
                    if (! this.items.length) {
                        return;
                    }

                    this.select((this.activeIndex + direction + this.items.length) % this.items.length);
                },

                handleCardClick(index) {
                    if (this.hasDragged) {
                        this.hasDragged = false;

                        return;
                    }

                    if (index === this.activeIndex) {
                        this.openLightbox();

                        return;
                    }

                    this.select(index);
                },

                startDrag(event) {
                    if ((event.button !== undefined && event.button !== 0) || event.isPrimary === false || ! this.getTrackEl() || ! this.getRowEl() || this.items.length < 2) {
                        return;
                    }

                    if (this.dragFrame !== null) {
                        window.cancelAnimationFrame(this.dragFrame);
                        this.dragFrame = null;
                    }

                    this.isDragging = true;
                    this.hasDragged = false;
                    this.dragStartX = event.clientX;
                    this.dragStartTranslate = this.translateX;
                    this.dragTranslate = this.translateX;
                },

                drag(event) {
                    if (! this.isDragging || ! this.getTrackEl() || ! this.getRowEl()) {
                        return;
                    }

                    if (event.isPrimary === false) {
                        return;
                    }

                    const distance = event.clientX - this.dragStartX;

                    if (Math.abs(distance) > 8) {
                        this.hasDragged = true;
                    }

                    this.dragTranslate = this.clampTranslate(this.dragStartTranslate + distance);

                    if (this.dragFrame !== null) {
                        return;
                    }

                    this.dragFrame = window.requestAnimationFrame(() => {
                        this.dragFrame = null;
                        this.translateX = this.dragTranslate;
                    });
                },

                endDrag() {
                    if (! this.isDragging) {
                        return;
                    }

                    this.isDragging = false;

                    if (this.dragFrame !== null) {
                        window.cancelAnimationFrame(this.dragFrame);
                        this.dragFrame = null;
                        this.translateX = this.dragTranslate;
                    }

                    if (! this.hasDragged) {
                        return;
                    }

                    const step = this.getStepSize();

                    if (step > 0) {
                        const maxIndex = this.getMaxIndex();
                        const snappedIndex = Math.min(maxIndex, Math.max(0, Math.round(Math.abs(this.translateX) / step)));

                        this.activeIndex = snappedIndex;
                        this.translateX = -(snappedIndex * step);
                    }
                },

                clampTranslate(value) {
                    const step = this.getStepSize();

                    if (step <= 0) {
                        return 0;
                    }

                    const minTranslate = -(this.getMaxIndex() * step);

                    return Math.min(0, Math.max(minTranslate, value));
                },

                syncTrackPosition() {
                    this.$nextTick(() => {
                        const step = this.getStepSize();

                        if (step <= 0) {
                            this.translateX = 0;

                            return;
                        }

                        const targetIndex = Math.min(this.activeIndex, this.getMaxIndex());

                        this.translateX = -(targetIndex * step);
                    });
                },

                openLightbox(index = null) {
                    if (typeof index === 'number' && index >= 0 && index < this.items.length) {
                        this.activeIndex = index;
                    }

                    this.lastActiveElement = document.activeElement;
                    this.lightboxOpen = true;
                    document.documentElement.classList.add('overflow-hidden');
                    window.lenis?.stop();

                    this.$nextTick(() => this.$refs.lightboxClose?.focus());
                },

                closeLightbox() {
                    if (! this.lightboxOpen) {
                        return;
                    }

                    this.lightboxOpen = false;
                    document.documentElement.classList.remove('overflow-hidden');
                    window.lenis?.start();

                    this.$nextTick(() => this.lastActiveElement?.focus?.());
                },
            }));
        };

        if (window.Alpine && typeof window.Alpine.data === 'function') {
            registerTimelineStory();
        } else {
            document.addEventListener('alpine:init', registerTimelineStory);
        }
    </script>
@endPushOnce
