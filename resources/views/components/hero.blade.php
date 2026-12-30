@props([
    'prompts' => ['Kipas angin', 'Lampu LED', 'Baterai AA'],
])

<section
    x-data="yudindoHero(@js($prompts))"
    x-ref="root"
    @mousemove="queuePointer($event)"
    @pointermove="queuePointer($event)"
    @touchstart.passive="queueTouch($event)"
    @touchmove.passive="queueTouch($event)"
    @mouseleave="releasePointer()"
    @touchend.passive="releasePointer()"
    @resize.window="placeIdle(true)"
    {{ $attributes->merge([
        'id' => 'tentang',
        'class' => 'relative isolate overflow-hidden bg-[#F8F8F6] pt-[72px] text-[#0D262D] transition-colors duration-300 dark:bg-[#0B1215] dark:text-[#F4F4F1] transition-colors duration-300 dark:bg-[#0B1215] dark:text-[#F4F4F1]',
    ]) }}
>
    {{-- Interactive architectural grid: canvas hover trail + ambient blue spotlight (with scroll parallax depth). --}}
    <div x-data="gridCanvas()" data-hero-scroll-bg class="pointer-events-none absolute inset-0 z-0 will-change-transform" aria-hidden="true">
        <canvas
            x-ref="canvas"
            class="absolute inset-0 z-0 h-full w-full pointer-events-none"
            style="mask-image: radial-gradient(ellipse 80% 75% at 50% 45%, black 50%, transparent 100%); -webkit-mask-image: radial-gradient(ellipse 80% 75% at 50% 45%, black 50%, transparent 100%);"
        ></canvas>

        <div
            x-cloak
            x-show="! staticGrid"
            x-ref="spotlight"
            class="absolute left-0 top-0 h-[360px] w-[360px] rounded-full mix-blend-multiply dark:mix-blend-screen will-change-transform"
            style="background: radial-gradient(circle, rgba(45, 212, 191, 0.24) 0%, rgba(45, 212, 191, 0.10) 40%, rgba(45, 212, 191, 0) 72%);"
        ></div>
    </div>

    {{-- Multi-color cursor aura. Soft radial glows (no per-frame blur filter) keep the prism look without raster cost. --}}
    <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
        <template x-for="(orb, index) in orbs" :key="index">
            <div
                data-hero-orb
                class="absolute left-0 top-0 rounded-full mix-blend-multiply dark:mix-blend-screen dark:opacity-70 will-change-transform"
                :class="{
                    'h-[420px] w-[420px]': index === 0,
                    'h-[380px] w-[380px]': index === 1,
                    'h-[460px] w-[460px]': index === 2,
                }"
                :style="{ backgroundImage: orb.gradient }"
            ></div>
        </template>
    </div>

    {{-- Frameless product cutouts: pointer parallax + gentle float, floating directly above the grid. --}}
    <img
        src="{{ asset('images/hero/power-strip.png') }}"
        alt=""
        aria-hidden="true"
        draggable="false"
        loading="eager"
        decoding="async"
        onerror="this.style.display = 'none'"
        style="--hero-float-delay: -0.4s"
        data-hero-parallax
        class="hero-object pointer-events-none absolute left-6 top-24 z-10 hidden w-28 -rotate-6 select-none transform-gpu md:block lg:left-14 lg:w-40"
    >

    <img
        src="{{ asset('images/hero/screwdriver.png') }}"
        alt=""
        aria-hidden="true"
        draggable="false"
        loading="eager"
        decoding="async"
        onerror="this.style.display = 'none'"
        style="--hero-float-delay: -2.2s"
        data-hero-parallax
        class="hero-object pointer-events-none absolute bottom-16 left-8 z-10 hidden w-28 -rotate-12 select-none transform-gpu md:block lg:left-16 lg:w-36"
    >

    {{-- Lampu LED interaktif: klik untuk mengganti warna palet desain web (Teal <-> Warm Amber) dengan animasi circular reveal. --}}
    <button
        type="button"
        data-hero-lamp-toggle
        data-hero-parallax
        @click="$store.prefs.togglePalette($event)"
        :aria-pressed="$store.prefs.isWarm.toString()"
        :aria-label="$store.prefs.isWarm
            ? $store.prefs.pick('Kembalikan warna desain ke tema Teal', 'Switch color palette back to Teal')
            : $store.prefs.pick('Ubah warna desain web ke tema Warm Amber', 'Switch color palette to Warm Amber')"
        :title="$store.prefs.isWarm
            ? $store.prefs.pick('Klik lampu untuk kembali ke warna Teal', 'Click lamp for Teal palette')
            : $store.prefs.pick('Klik lampu untuk ubah warna desain ke Warm Amber', 'Click lamp for Warm Amber palette')"
        style="--hero-float-delay: -1.3s"
        class="hero-object-lamp group absolute right-8 top-24 z-20 hidden w-24 rotate-12 cursor-pointer select-none rounded-full bg-transparent p-0 transform-gpu focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0E8A80]/60 md:block lg:right-16 lg:w-32"
    >
        {{-- Outer wide ambient bloom --}}
        <span
            aria-hidden="true"
            class="pointer-events-none absolute -inset-10 rounded-full blur-2xl transition-all duration-500"
            :class="$store.prefs.isWarm
                ? 'opacity-95 scale-110 bg-[radial-gradient(circle,rgba(251,191,36,0.52)_0%,rgba(217,119,6,0.22)_45%,transparent_75%)]'
                : 'opacity-55 scale-100 group-hover:opacity-90 group-hover:scale-110 bg-[radial-gradient(circle,rgba(45,212,191,0.38)_0%,rgba(14,138,128,0.16)_45%,transparent_75%)]'"
        ></span>
        {{-- Inner luminous core halo right behind the glass bulb --}}
        <span
            aria-hidden="true"
            class="pointer-events-none absolute -inset-2 rounded-full blur-md transition-all duration-500"
            :class="$store.prefs.isWarm
                ? 'opacity-90 bg-[radial-gradient(circle,rgba(254,243,199,0.85)_0%,rgba(251,191,36,0.35)_50%,transparent_78%)]'
                : 'opacity-40 group-hover:opacity-75 bg-[radial-gradient(circle,rgba(204,251,241,0.75)_0%,rgba(45,212,191,0.25)_50%,transparent_78%)]'"
        ></span>
        <img
            src="{{ asset('images/hero/led-bulb.png') }}"
            alt="Lampu LED Yudindo — klik untuk ubah warna desain"
            draggable="false"
            loading="eager"
            decoding="async"
            onerror="this.parentElement.style.display = 'none'"
            :class="$store.prefs.isWarm
                ? 'drop-shadow-[0_12px_26px_rgba(217,119,6,0.42)]'
                : 'drop-shadow-[0_14px_24px_rgba(14,138,128,0.26)]'"
            class="relative block h-auto w-full transition-all duration-300 ease-out group-hover:scale-110 group-active:scale-95"
        >
    </button>

    {{-- Kanan bawah: kipas angin meja, diletakkan sedikit di atas/kiri widget Tanya Advisor. --}}
    <img
        src="{{ asset('images/hero/desk-fan.png') }}"
        alt=""
        aria-hidden="true"
        draggable="false"
        loading="eager"
        decoding="async"
        onerror="this.style.display = 'none'"
        style="--hero-float-delay: -3.1s"
        data-hero-parallax
        class="hero-object pointer-events-none absolute bottom-14 right-10 z-10 hidden w-28 rotate-6 select-none transform-gpu md:block lg:right-24 lg:w-40"
    >

    <div
        x-data="scrollReveal()"
        data-reveal-group
        data-hero-scroll-content
        class="relative z-10 mx-auto flex min-h-[calc(100svh-72px)] w-full max-w-[1280px] flex-col items-center justify-center px-6 pb-32 pt-16 text-center will-change-transform sm:px-10 lg:px-16"
    >
        <div data-reveal-mask class="w-full pb-1">
            <h1 class="mx-auto max-w-4xl text-[clamp(40px,6.2vw,84px)] font-semibold leading-[1.02] tracking-[-0.055em] text-[#0D262D] dark:text-[#F4F4F1]">
                <span x-text="$store.prefs.t('hero.headlinePrefix')">Solusi</span>
                <span class="font-serif font-normal italic tracking-[-0.02em]" x-text="$store.prefs.t('hero.headlineAccent')">elektronik</span>
                <span x-text="$store.prefs.t('hero.headlineSuffix')">josjis untuk dunia yang modern.</span>
            </h1>
        </div>

        <p data-reveal="clip-up" class="mt-4 max-w-xl text-[14px] leading-6 text-[#0D262D] dark:text-[#F4F4F1]/70 sm:text-[15px]" x-text="$store.prefs.t('hero.subtitle')">
            Dari Kipas angin hingga perangkat kerja, kami bantu memilih yang tepat dengan garansi resmi, instalasi rapi, dan pendampingan setelah pembelian.
        </p>

        <div data-reveal="zoom-pop" class="mt-7 w-full max-w-2xl">
            <form
                @submit.prevent="submit('catalog')"
                class="flex w-full items-center gap-2 rounded-full border border-[#E2F1EC] dark:border-white/15 bg-white/90 dark:bg-[#131E24]/95 p-2 shadow-[0_24px_60px_-32px_rgba(17,36,40,0.35)] dark:shadow-[0_24px_60px_-24px_rgba(0,0,0,0.65)] backdrop-blur"
            >
                <label for="yudindo-hero-search" class="sr-only" x-text="$store.prefs.t('hero.searchLabel')">Cari perangkat elektronik</label>

                <span class="hidden shrink-0 pl-3 font-mono text-[9px] uppercase tracking-[0.14em] text-[#0D262D] dark:text-[#F4F4F1]/40 lg:inline" x-text="$store.prefs.t('hero.searchTag')">
                    cari-produk
                </span>

                <span class="pointer-events-none shrink-0 pl-3 text-[#0E8A80] lg:pl-1" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.5-3.5"></path>
                    </svg>
                </span>

                <input
                    id="yudindo-hero-search"
                    type="search"
                    x-model="query"
                    :placeholder="placeholder"
                    class="min-w-0 flex-1 bg-transparent px-1 py-2 text-[13px] text-[#0D262D] dark:text-[#F4F4F1] outline-none placeholder:text-[#0D262D] dark:placeholder:text-[#F4F4F1]/45"
                >

                <button
                    type="button"
                    @click="submit('ai')"
                    class="hidden shrink-0 items-center gap-1.5 rounded-full px-3 py-2.5 text-[11px] font-semibold text-[#0E8A80] transition duration-300 hover:bg-[#0E8A80]/10 sm:inline-flex"
                    :aria-label="$store.prefs.t('hero.askAiLabel')"
                >
                    <span x-text="$store.prefs.t('hero.askAi')">Tanya AI</span>
                    <span aria-hidden="true">✦</span>
                </button>

                <button
                    type="submit"
                    class="group relative shrink-0 rounded-full bg-gradient-to-r from-[#5EEAD4] via-[#0E8A80] to-[#0F766E] p-[1px] transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_14px_30px_-14px_rgba(14,138,128,0.8)] active:translate-y-0"
                >
                    <span class="flex items-center gap-2 rounded-full bg-[#0E8A80] px-5 py-2.5 text-[11px] font-semibold text-white transition-colors duration-300 group-hover:bg-[#0F766E]">
                        <span x-text="$store.prefs.t('hero.searchBtn')">Cari</span>
                        <span aria-hidden="true">↗</span>
                    </span>
                </button>
            </form>

            <p class="mt-2 font-mono text-[9px] uppercase tracking-[0.14em] text-[#0D262D] dark:text-[#F4F4F1]/40">
                <span x-text="$store.prefs.t('hero.tryLabel')">Coba:</span> <span x-text="activePrompts.join(' · ')"></span>
            </p>
        </div>
    </div>

</section>

{{-- Gentle float for the frameless cutouts. Uses the standalone `translate` property so it composes with the JS pointer parallax transform instead of overriding it. --}}
<style>
    @keyframes hero-object-float {
        0%,
        100% {
            translate: 0 0;
        }

        50% {
            translate: 0 -12px;
        }
    }

    .hero-object {
        animation: hero-object-float 7s ease-in-out infinite;
        animation-delay: var(--hero-float-delay, 0s);
        will-change: transform, translate;
        contain: layout style;
        filter:
            drop-shadow(0 4px 6px rgba(17, 36, 40, 0.08))
            drop-shadow(0 18px 26px rgba(17, 36, 40, 0.18));
    }

    .hero-object-lamp {
        animation: hero-object-float 7s ease-in-out infinite;
        animation-delay: var(--hero-float-delay, 0s);
        will-change: transform, translate;
        contain: layout style;
    }

    @media (prefers-reduced-motion: reduce) {
        .hero-object,
        .hero-object-lamp {
            animation: none;
        }
    }
</style>

@pushOnce('scripts')
    <script>
        const registerYudindoHero = () => {
            Alpine.data('yudindoHero', (prompts = []) => ({
                prompts,
                depths: [0.9, 0.7, 0.8, 0.6],
                scrollSpeeds: [-110, -70, -135, -90],
                query: '',
                placeholderIndex: 0,
                placeholderTimer: 0,
                frame: 0,

                // Staggered lerp: teal is fastest, amber lags, lavender/cyan lags most.
                orbs: [
                    {
                        size: 420,
                        gradient: 'radial-gradient(circle, rgba(45, 212, 191, 0.42) 0%, rgba(45, 212, 191, 0.18) 42%, rgba(45, 212, 191, 0) 70%)',
                        ease: 0.12,
                        offsetX: 0,
                        offsetY: 0,
                        x: 0,
                        y: 0,
                        targetX: 0,
                        targetY: 0,
                    },
                    {
                        size: 380,
                        gradient: 'radial-gradient(circle, rgba(251, 191, 36, 0.36) 0%, rgba(251, 191, 36, 0.16) 42%, rgba(251, 191, 36, 0) 70%)',
                        ease: 0.07,
                        offsetX: 40,
                        offsetY: -30,
                        x: 0,
                        y: 0,
                        targetX: 0,
                        targetY: 0,
                    },
                    {
                        size: 460,
                        gradient: 'radial-gradient(circle, rgba(165, 180, 252, 0.4) 0%, rgba(165, 180, 252, 0.17) 42%, rgba(165, 180, 252, 0) 70%)',
                        ease: 0.04,
                        offsetX: -50,
                        offsetY: 35,
                        x: 0,
                        y: 0,
                        targetX: 0,
                        targetY: 0,
                    },
                ],

                pointerX: 0,
                pointerY: 0,
                pointerTargetX: 0,
                pointerTargetY: 0,
                pointerClientX: 0,
                pointerClientY: 0,
                pointerDirty: false,
                orbElements: [],
                objectElements: [],
                scrollBgEl: null,
                scrollContentEl: null,
                scrollProgress: 0,
                scrollRaf: 0,
                cachedRect: null,
                isVisible: true,
                visibilityObserver: null,
                onScrollRectSync: null,
                reduceMotion: false,
                staticAura: false,

                get activePrompts() {
                    return Alpine.store('prefs')?.isEn
                        ? ['Electric fan', 'LED lamp', 'AA batteries']
                        : this.prompts;
                },

                get placeholder() {
                    const list = this.activePrompts;

                    return list[this.placeholderIndex % list.length]
                        ?? (Alpine.store('prefs')?.isEn ? 'Search electronic devices' : 'Cari perangkat elektronik');
                },

                init() {
                    this.reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    this.staticAura = this.reduceMotion;

                    this.$nextTick(() => {
                        this.cacheElements();
                        this.updateRect();
                        this.placeIdle(true);

                        if ('IntersectionObserver' in window && this.$refs.root) {
                            this.visibilityObserver = new IntersectionObserver((entries) => {
                                this.isVisible = entries.some((entry) => entry.isIntersecting);
                                if (! this.isVisible && this.frame) {
                                    window.cancelAnimationFrame(this.frame);
                                    this.frame = 0;
                                }
                            }, { rootMargin: '120px 0px' });
                            this.visibilityObserver.observe(this.$refs.root);
                        }
                    });

                    this.onScrollRectSync = () => {
                        this.cachedRect = null;
                        this.queueScrollParallax();
                    };
                    window.addEventListener('scroll', this.onScrollRectSync, { passive: true });

                    this.$nextTick(() => this.applyScrollParallax());

                    if (! this.reduceMotion && this.prompts.length > 1) {
                        this.placeholderTimer = window.setInterval(() => {
                            if (this.isVisible && ! document.hidden) {
                                this.placeholderIndex = (this.placeholderIndex + 1) % this.prompts.length;
                            }
                        }, 2600);
                    }
                },

                updateRect() {
                    this.cachedRect = this.$refs.root ? this.$refs.root.getBoundingClientRect() : null;

                    return this.cachedRect;
                },

                cacheElements() {
                    this.orbElements = Array.from(this.$el.querySelectorAll('[data-hero-orb]'));
                    this.objectElements = Array.from(this.$el.querySelectorAll('[data-hero-parallax]'));
                    this.scrollBgEl = this.$el.querySelector('[data-hero-scroll-bg]');
                    this.scrollContentEl = this.$el.querySelector('[data-hero-scroll-content]');
                },

                destroy() {
                    if (this.frame) {
                        window.cancelAnimationFrame(this.frame);
                    }

                    if (this.scrollRaf) {
                        window.cancelAnimationFrame(this.scrollRaf);
                    }

                    if (this.placeholderTimer) {
                        window.clearInterval(this.placeholderTimer);
                    }

                    this.visibilityObserver?.disconnect();

                    if (this.onScrollRectSync) {
                        window.removeEventListener('scroll', this.onScrollRectSync);
                    }
                },

                queueScrollParallax() {
                    if (this.reduceMotion || this.scrollRaf) {
                        return;
                    }

                    this.scrollRaf = window.requestAnimationFrame(() => {
                        this.scrollRaf = 0;
                        this.applyScrollParallax();
                    });
                },

                applyScrollParallax() {
                    if (this.reduceMotion || ! this.$refs.root) {
                        return;
                    }

                    const rect = this.$refs.root.getBoundingClientRect();
                    const height = Math.max(1, rect.height);
                    const progress = this.clamp(-rect.top / height, 0, 1.15);
                    this.scrollProgress = progress;

                    if (! this.scrollBgEl || ! this.scrollContentEl) {
                        this.cacheElements();
                    }

                    if (this.scrollBgEl) {
                        this.scrollBgEl.style.transform = `translate3d(0, ${(progress * 72).toFixed(2)}px, 0)`;
                    }

                    if (this.scrollContentEl) {
                        const contentY = progress * 64;
                        const contentScale = 1 - Math.min(0.045, progress * 0.045);
                        const contentOpacity = Math.max(0.18, 1 - progress * 0.85);
                        this.scrollContentEl.style.transform = `translate3d(0, ${contentY.toFixed(2)}px, 0) scale(${contentScale.toFixed(4)})`;
                        this.scrollContentEl.style.opacity = contentOpacity.toFixed(3);
                    }

                    this.paint(rect);
                },

                clamp(value, min, max) {
                    return Math.min(max, Math.max(min, value));
                },

                placeIdle(immediate = false) {
                    const rect = this.updateRect();

                    if (! rect) {
                        return;
                    }

                    const idleX = rect.width / 2;
                    const idleY = rect.height * 0.38;

                    this.pointerTargetX = idleX;
                    this.pointerTargetY = idleY;
                    this.pointerDirty = false;

                    if (immediate) {
                        this.pointerX = idleX;
                        this.pointerY = idleY;
                    }

                    this.orbs.forEach((orb) => {
                        orb.targetX = idleX + orb.offsetX;
                        orb.targetY = idleY + orb.offsetY;

                        if (immediate) {
                            orb.x = orb.targetX;
                            orb.y = orb.targetY;
                        }
                    });

                    if (immediate) {
                        this.paint(rect);
                    }
                },

                /**
                 * Simpan posisi pointer saja; pembacaan layout & update animasi
                 * dilakukan sekali per frame di tick() agar mousemove tidak
                 * memicu reflow/reaktifitas Alpine di setiap event.
                 */
                queuePointer(event) {
                    if (this.staticAura || ! this.isVisible || ! event || typeof event.clientX !== 'number') {
                        return;
                    }

                    this.pointerClientX = event.clientX;
                    this.pointerClientY = event.clientY;
                    this.pointerDirty = true;
                    this.ensureFrame();
                },

                queueTouch(event) {
                    const touch = event?.touches?.[0];
                    if (touch) {
                        this.queuePointer(touch);
                    }
                },

                releasePointer() {
                    if (this.staticAura) {
                        return;
                    }

                    this.placeIdle(false);
                    this.ensureFrame();
                },

                ensureFrame() {
                    if (! this.frame && this.isVisible) {
                        this.frame = window.requestAnimationFrame(() => this.tick());
                    }
                },

                tick() {
                    this.frame = 0;

                    if (! this.isVisible) {
                        return;
                    }

                    const rect = this.cachedRect || this.updateRect();

                    if (! rect) {
                        return;
                    }

                    if (this.pointerDirty) {
                        this.pointerTargetX = this.clamp(this.pointerClientX - rect.left, 0, rect.width);
                        this.pointerTargetY = this.clamp(this.pointerClientY - rect.top, 0, rect.height);
                        this.pointerDirty = false;

                        this.orbs.forEach((orb) => {
                            orb.targetX = this.pointerTargetX + orb.offsetX;
                            orb.targetY = this.pointerTargetY + orb.offsetY;
                        });
                    }

                    this.pointerX += (this.pointerTargetX - this.pointerX) * 0.12;
                    this.pointerY += (this.pointerTargetY - this.pointerY) * 0.12;

                    this.orbs.forEach((orb) => {
                        orb.x += (orb.targetX - orb.x) * orb.ease;
                        orb.y += (orb.targetY - orb.y) * orb.ease;
                    });

                    this.paint(rect);

                    const orbsSettled = this.orbs.every((orb) => {
                        return Math.hypot(orb.targetX - orb.x, orb.targetY - orb.y) < 0.6;
                    });
                    const pointerSettled = Math.hypot(
                        this.pointerTargetX - this.pointerX,
                        this.pointerTargetY - this.pointerY,
                    ) < 0.6;

                    if (! orbsSettled || ! pointerSettled || this.pointerDirty) {
                        this.ensureFrame();
                    }
                },

                paint(rect) {
                    if (! rect) {
                        return;
                    }

                    if (! this.orbElements.length) {
                        this.cacheElements();
                    }

                    const offsetX = this.pointerX - rect.width / 2;
                    const offsetY = this.pointerY - rect.height * 0.38;

                    // Tulis langsung ke DOM (bukan lewat binding reaktif Alpine)
                    // agar tidak ada diff virtual per frame saat pointer bergerak.
                    this.orbElements.forEach((element, index) => {
                        const orb = this.orbs[index];

                        if (! orb) {
                            return;
                        }

                        element.style.transform = `translate3d(${orb.x - orb.size / 2}px, ${orb.y - orb.size / 2}px, 0)`;
                    });

                    this.objectElements.forEach((element, index) => {
                        const depth = this.depths[index] ?? 0.7;
                        const scrollSpeed = this.scrollSpeeds[index] ?? -85;
                        const px = this.staticAura ? 0 : offsetX * depth * -0.035;
                        const py = (this.staticAura ? 0 : offsetY * depth * -0.035) + (this.reduceMotion ? 0 : this.scrollProgress * scrollSpeed);

                        element.style.transform = `translate3d(${px.toFixed(2)}px, ${py.toFixed(2)}px, 0)`;
                    });
                },

                submit(mode) {
                    const query = this.query.trim();

                    if (mode === 'ai') {
                        window.dispatchEvent(new CustomEvent('advisor:ask', {
                            detail: {
                                message: query || 'Rekomendasikan perangkat elektronik untuk ruang kerja modern saya.',
                            },
                        }));

                        return;
                    }

                    window.dispatchEvent(new CustomEvent('catalog:search', { detail: { query } }));
                    window.yudindoScrollTo?.('#produk');
                },
            }));
        };

        const registerYudindoGridCanvas = () => {
            Alpine.data('gridCanvas', () => ({
                cellSize: 44,
                decay: 0.02,
                ease: 0.1,
                frame: 0,
                context: null,
                gridBuffer: null,
                cachedRect: null,
                isVisible: true,
                visibilityObserver: null,
                width: 0,
                height: 0,
                cells: new Map(),
                lastX: 0,
                lastY: 0,
                hasPointer: false,
                staticGrid: false,
                spotlightX: 0,
                spotlightY: 0,
                spotlightTargetX: 0,
                spotlightTargetY: 0,
                onMove: null,
                onResize: null,
                onScroll: null,

                init() {
                    const canvas = this.$refs.canvas;

                    if (! canvas) {
                        return;
                    }

                    this.context = canvas.getContext('2d', { alpha: true });

                    if (! this.context) {
                        return;
                    }

                    this.staticGrid = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                    this.resize();

                    this.onResize = () => this.resize();
                    window.addEventListener('resize', this.onResize, { passive: true });

                    this.onScroll = () => {
                        this.cachedRect = null;
                    };
                    window.addEventListener('scroll', this.onScroll, { passive: true });

                    if ('IntersectionObserver' in window) {
                        this.visibilityObserver = new IntersectionObserver((entries) => {
                            this.isVisible = entries.some((entry) => entry.isIntersecting);
                            if (! this.isVisible && this.frame) {
                                window.cancelAnimationFrame(this.frame);
                                this.frame = 0;
                            }
                        }, { rootMargin: '120px 0px' });
                        this.visibilityObserver.observe(canvas);
                    }

                    if (! this.staticGrid) {
                        this.onMove = (event) => this.handleMove(event);
                        this.onTouch = (event) => {
                            const touch = event?.touches?.[0];
                            if (touch) {
                                this.handleMove(touch);
                            }
                        };
                        window.addEventListener('pointermove', this.onMove, { passive: true });
                        window.addEventListener('mousemove', this.onMove, { passive: true });
                        window.addEventListener('touchstart', this.onTouch, { passive: true });
                        window.addEventListener('touchmove', this.onTouch, { passive: true });
                        this.ensureFrame();
                    }
                },

                destroy() {
                    if (this.frame) {
                        window.cancelAnimationFrame(this.frame);
                    }

                    if (this.onMove) {
                        window.removeEventListener('pointermove', this.onMove);
                        window.removeEventListener('mousemove', this.onMove);
                    }

                    if (this.onTouch) {
                        window.removeEventListener('touchstart', this.onTouch);
                        window.removeEventListener('touchmove', this.onTouch);
                    }

                    if (this.onResize) {
                        window.removeEventListener('resize', this.onResize);
                    }

                    if (this.onScroll) {
                        window.removeEventListener('scroll', this.onScroll);
                    }

                    this.visibilityObserver?.disconnect();
                },

                resize() {
                    const canvas = this.$refs.canvas;

                    if (! canvas) {
                        return;
                    }

                    const rect = canvas.getBoundingClientRect();
                    this.cachedRect = rect;
                    const ratio = Math.min(window.devicePixelRatio || 1, 2);

                    canvas.width = Math.round(rect.width * ratio);
                    canvas.height = Math.round(rect.height * ratio);
                    this.context.setTransform(ratio, 0, 0, ratio, 0, 0);

                    this.width = rect.width;
                    this.height = rect.height;
                    this.spotlightX = rect.width / 2;
                    this.spotlightY = rect.height / 2;
                    this.spotlightTargetX = rect.width / 2;
                    this.spotlightTargetY = rect.height / 2;

                    // Pre-render static grid lines once onto an offscreen canvas for 60 FPS blitting.
                    const buffer = document.createElement('canvas');
                    buffer.width = canvas.width;
                    buffer.height = canvas.height;
                    const bctx = buffer.getContext('2d');
                    if (bctx) {
                        bctx.setTransform(ratio, 0, 0, ratio, 0, 0);
                        bctx.lineWidth = 1;
                        bctx.strokeStyle = 'rgba(17, 36, 40, 0.045)';
                        bctx.beginPath();

                        for (let x = 0; x <= this.width; x += this.cellSize) {
                            const position = Math.round(x) + 0.5;
                            bctx.moveTo(position, 0);
                            bctx.lineTo(position, this.height);
                        }

                        for (let y = 0; y <= this.height; y += this.cellSize) {
                            const position = Math.round(y) + 0.5;
                            bctx.moveTo(0, position);
                            bctx.lineTo(this.width, position);
                        }

                        bctx.stroke();
                        this.gridBuffer = buffer;
                    }

                    this.draw();
                },

                handleMove(event) {
                    if (! this.isVisible) {
                        return;
                    }

                    const canvas = this.$refs.canvas;

                    if (! canvas) {
                        return;
                    }

                    const rect = this.cachedRect || (this.cachedRect = canvas.getBoundingClientRect());
                    const x = event.clientX - rect.left;
                    const y = event.clientY - rect.top;

                    if (x < 0 || y < 0 || x > rect.width || y > rect.height) {
                        this.hasPointer = false;
                        this.spotlightTargetX = rect.width / 2;
                        this.spotlightTargetY = rect.height / 2;
                        return;
                    }

                    this.spotlightTargetX = x;
                    this.spotlightTargetY = y;

                    if (this.hasPointer) {
                        // Bridge fast pointer jumps so the trail stays continuous.
                        const distance = Math.hypot(x - this.lastX, y - this.lastY);
                        const steps = Math.max(1, Math.ceil(distance / 22));

                        for (let step = 1; step <= steps; step += 1) {
                            this.ignite(
                                this.lastX + (x - this.lastX) * (step / steps),
                                this.lastY + (y - this.lastY) * (step / steps),
                            );
                        }
                    } else {
                        this.ignite(x, y);
                    }

                    this.lastX = x;
                    this.lastY = y;
                    this.hasPointer = true;
                    this.ensureFrame();
                },

                ignite(x, y) {
                    const col = Math.floor(x / this.cellSize);
                    const row = Math.floor(y / this.cellSize);

                    this.cells.set(`${col}:${row}`, { col, row, alpha: 1 });

                    // A few dimmer neighbours soften the leading edge of the trail.
                    [[1, 0], [-1, 0], [0, 1], [0, -1]].forEach(([dx, dy]) => {
                        const key = `${col + dx}:${row + dy}`;
                        const existing = this.cells.get(key);

                        if (! existing || existing.alpha < 0.45) {
                            this.cells.set(key, { col: col + dx, row: row + dy, alpha: 0.45 });
                        }
                    });
                },

                ensureFrame() {
                    if (! this.frame && this.isVisible) {
                        this.frame = window.requestAnimationFrame(() => this.tick());
                    }
                },

                tick() {
                    this.frame = 0;

                    if (! this.isVisible) {
                        return;
                    }

                    this.spotlightX += (this.spotlightTargetX - this.spotlightX) * this.ease;
                    this.spotlightY += (this.spotlightTargetY - this.spotlightY) * this.ease;

                    if (this.$refs.spotlight) {
                        this.$refs.spotlight.style.transform = `translate3d(${(this.spotlightX - 180).toFixed(1)}px, ${(this.spotlightY - 180).toFixed(1)}px, 0)`;
                    }

                    this.cells.forEach((cell, key) => {
                        cell.alpha -= this.decay;

                        if (cell.alpha <= 0) {
                            this.cells.delete(key);
                        }
                    });

                    this.draw();

                    const spotlightSettled = Math.hypot(
                        this.spotlightTargetX - this.spotlightX,
                        this.spotlightTargetY - this.spotlightY,
                    ) < 0.5;

                    if (this.cells.size > 0 || ! spotlightSettled) {
                        this.ensureFrame();
                    }
                },

                draw() {
                    if (! this.context) {
                        return;
                    }

                    const context = this.context;
                    context.clearRect(0, 0, this.width, this.height);

                    if (this.gridBuffer) {
                        context.drawImage(this.gridBuffer, 0, 0, this.width, this.height);
                    }

                    this.cells.forEach((cell) => {
                        const left = cell.col * this.cellSize;
                        const top = cell.row * this.cellSize;

                        context.fillStyle = `rgba(14, 165, 233, ${(0.14 * cell.alpha).toFixed(3)})`;
                        context.strokeStyle = `rgba(14, 138, 128, ${(0.32 * cell.alpha).toFixed(3)})`;
                        context.fillRect(left, top, this.cellSize, this.cellSize);
                        context.strokeRect(left + 0.5, top + 0.5, this.cellSize - 1, this.cellSize - 1);
                    });
                },
            }));
        };

        const registerHeroComponents = () => {
            registerYudindoHero();
            registerYudindoGridCanvas();
        };

        if (window.Alpine && typeof window.Alpine.data === 'function') {
            registerHeroComponents();
        } else {
            document.addEventListener('alpine:init', registerHeroComponents);
        }
    </script>
@endPushOnce
