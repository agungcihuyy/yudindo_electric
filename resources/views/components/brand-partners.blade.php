@php
    $brands = [
        ['name' => 'Himel', 'file' => 'logo_himel.png'],
        ['name' => 'Krisbow', 'file' => 'logo_krisbow.png'],
        ['name' => 'Miyako', 'file' => 'logo_miyako.png'],
        ['name' => 'Philips', 'file' => 'logo_philip.png'],
        ['name' => 'Sharp', 'file' => 'logo_sharp.png'],
        ['name' => 'SMC', 'file' => 'logo_smc.png'],
        ['name' => 'Cosmos', 'file' => 'logo_cosmos.png'],
    ];
@endphp

<section
    id="brand-partners"
    aria-labelledby="brand-partners-title"
    x-data="scrollReveal()"
    data-reveal-group
    class="relative z-20 isolate -mt-8 overflow-hidden bg-[#F8F8F6] pt-6 pb-14 transition-colors duration-300 dark:bg-[#0B1215] sm:-mt-12 sm:pt-8 sm:pb-16"
>
    {{-- Header Rata Tengah Minimalis & Elegan. --}}
    <div data-reveal class="mx-auto mb-7 max-w-3xl px-6 text-center sm:mb-9">
        <p class="mb-2 font-mono text-[9.5px] uppercase tracking-[0.26em] text-[#5C6F73] dark:text-slate-400/75" x-text="$store.prefs.t('brands.eyebrow')">
            MITRA &amp; EKOSISTEM RESMI
        </p>

        <h2
            id="brand-partners-title"
            class="text-base font-normal tracking-[-0.015em] text-[#112428] dark:text-[#F4F4F1]/85 sm:text-xl"
        >
            <span x-text="$store.prefs.t('brands.titlePrefix')">Dipercaya sebagai mitra resmi</span>
            <span class="font-serif italic text-[1.15em] font-normal text-[#0E8A80]" x-text="$store.prefs.t('brands.titleAccent')">merek elektronik terkemuka</span>
            <span x-text="$store.prefs.t('brands.titleSuffix')">di Indonesia</span>
        </h2>
    </div>

    {{-- Single-Row Rounded Logo Cards dengan Edge Fade (60fps Pure CSS Marquee, auto-pause offscreen). --}}
    <div
        data-reveal
        x-data="{
            inView: false,
            observer: null,
            init() {
                if (! ('IntersectionObserver' in window)) {
                    this.inView = true;
                    return;
                }
                this.observer = new IntersectionObserver((entries) => {
                    this.inView = entries.some((entry) => entry.isIntersecting);
                }, { rootMargin: '200px 0px' });
                this.observer.observe(this.$el);
            },
            destroy() {
                this.observer?.disconnect();
            }
        }"
        class="brand-marquee-stage relative w-full overflow-hidden -mt-5 -mb-9 pt-8 pb-12 [contain:layout_paint]"
    >
        {{-- Edge Fade Masks. --}}
        <div
            class="pointer-events-none absolute inset-y-0 left-0 z-10 w-24 bg-gradient-to-r from-[#F8F8F6] via-[#F8F8F6]/85 to-transparent dark:from-[#0B1215] dark:via-[#0B1215]/85 sm:w-44 lg:w-60"
            aria-hidden="true"
        ></div>
        <div
            class="pointer-events-none absolute inset-y-0 right-0 z-10 w-24 bg-gradient-to-l from-[#F8F8F6] via-[#F8F8F6]/85 to-transparent dark:from-[#0B1215] dark:via-[#0B1215]/85 sm:w-44 lg:w-60"
            aria-hidden="true"
        ></div>

        <div
            :style="inView ? '' : 'animation-play-state: paused;'"
            class="animate-brand-marquee flex w-max gap-5 pr-5 transform-gpu [backface-visibility:hidden] sm:gap-6 sm:pr-6"
        >
            @foreach (range(1, 2) as $copy)
                <div class="flex shrink-0 items-center gap-5 sm:gap-6" aria-hidden="{{ $copy === 2 ? 'true' : 'false' }}">
                    @foreach ($brands as $brand)
                        <div class="group flex h-24 w-44 shrink-0 items-center justify-center rounded-[20px] border border-[#112428]/[0.05] dark:border-white/10 bg-white dark:bg-[#E8F0F2]/95 p-5 shadow-[0_4px_24px_rgba(17,36,40,0.02)] dark:shadow-[0_8px_24px_rgba(0,0,0,0.3)] transition-[transform,box-shadow,border-color] duration-300 ease-out hover:-translate-y-1 hover:border-[#0E8A80]/25 hover:shadow-[0_10px_30px_rgba(17,36,40,0.06)] dark:hover:shadow-[0_14px_34px_rgba(0,0,0,0.45)] sm:h-28 sm:w-52 sm:p-6">
                            <img
                                src="{{ asset('images/brand/' . $brand['file']) }}"
                                alt="{{ $brand['name'] }}"
                                class="mx-auto max-h-12 w-auto max-w-full object-contain opacity-80 grayscale transition-all duration-300 group-hover:opacity-100 group-hover:grayscale-0 sm:max-h-14"
                                draggable="false"
                                decoding="async"
                            >
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>

@pushOnce('head')
    <style>
        @keyframes brand-marquee {
            0% {
                transform: translate3d(0, 0, 0);
            }
            100% {
                transform: translate3d(-50%, 0, 0);
            }
        }

        .animate-brand-marquee {
            animation: brand-marquee 30s linear infinite;
            will-change: transform;
        }

        .brand-marquee-stage:hover .animate-brand-marquee,
        .animate-brand-marquee:hover {
            animation-play-state: paused;
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-brand-marquee {
                animation: none;
            }
        }
    </style>
@endPushOnce
