@props([
    'headline' => 'Our Story',
    'watermark' => 'our story',
    'paragraphs' => [
        'Yudindo Elektrik berdiri dengan misi menghadirkan perangkat elektronik terkurasi yang andal untuk rumah dan ruang kerja. Setiap produk kami pilih berdasarkan performa, durabilitas, dan garansi resmi yang jelas — bukan sekadar yang paling laris di rak.',
        'Kami percaya spesifikasi tidak boleh terasa seperti teka-teki. Karena itu kami menerjemahkan detail teknis ke bahasa yang jujur dan mudah dipahami, lalu mendampingi Anda dari pemilihan perangkat, instalasi, hingga dukungan purna jual.',
    ],
    'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1000&q=85',
    'imageAlt' => 'Meja kerja modern dengan perangkat elektronik terkurasi',
    'typeSpeed' => 110,
    'eraseSpeed' => 60,
])

<style>
    @keyframes yudindo-caret-blink {
        0%, 49% { opacity: 1; }
        50%, 100% { opacity: 0; }
    }

    .yudindo-caret {
        animation: yudindo-caret-blink 1s step-end infinite;
    }

    .yudindo-story-photo {
        -webkit-mask-image: linear-gradient(to bottom, black 55%, transparent 100%);
        mask-image: linear-gradient(to bottom, black 55%, transparent 100%);
    }

    @media (min-width: 1024px) {
        .yudindo-story-photo {
            -webkit-mask-image: linear-gradient(to right, black 50%, transparent 100%);
            mask-image: linear-gradient(to right, black 50%, transparent 100%);
        }
    }
</style>

{{-- No top margin or border: the Hero arch is already filled with #09191F. --}}
<section
    x-data="yudindoStoryTyping(@js($headline), @js($paragraphs), @js($typeSpeed), @js($eraseSpeed))"
    x-ref="root"
    {{ $attributes->merge([
        'id' => 'cerita',
        'class' => 'relative isolate overflow-hidden bg-[#09191F] py-20 text-[#F8F8F6] sm:py-24 lg:py-28',
    ]) }}
>
    {{-- Outlined repeating watermark, clipped at the section edges. --}}
    <div class="pointer-events-none absolute inset-x-0 top-8 overflow-hidden select-none" aria-hidden="true">
        <p
            class="whitespace-nowrap text-6xl font-bold lowercase leading-none sm:text-8xl"
            style="color: transparent; -webkit-text-stroke: 1.5px rgba(226, 232, 240, 0.25);"
        >{{ str_repeat($watermark, 8) }}</p>
    </div>

    <div class="container-editorial relative z-10">
        {{-- Headline sits slightly on top of the watermark's lower-left edge. --}}
        <div class="relative -mt-5 sm:-mt-8">
            <h2 class="relative w-fit text-4xl font-bold tracking-[-0.04em] text-[#2DD4BF] sm:text-5xl">
                <span class="invisible" aria-hidden="true">{{ $headline }}</span>
                <span class="absolute inset-0" aria-hidden="true"><span x-text="typed"></span><span x-show="caretVisible" class="yudindo-caret">|</span></span>
                <span class="sr-only">{{ $headline }}</span>
            </h2>
        </div>

        <div class="mt-14 grid items-center gap-12 lg:mt-20 lg:grid-cols-[1fr_1.05fr] lg:gap-20">
            {{-- Fade moves from the right edge on desktop to the bottom edge on mobile. --}}
            <figure class="relative overflow-hidden rounded-3xl border border-white/10 bg-[#0D262D]">
                <img
                    src="{{ $image }}"
                    alt="{{ $imageAlt }}"
                    width="1000"
                    height="1250"
                    loading="lazy"
                    class="yudindo-story-photo aspect-[4/5] w-full object-cover"
                >
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#09191F] via-[#09191F]/30 to-transparent lg:hidden" aria-hidden="true"></div>
                <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-2/3 bg-gradient-to-r from-transparent via-[#09191F]/30 to-[#09191F] lg:block" aria-hidden="true"></div>
            </figure>

            <div class="space-y-6">
                @foreach ($paragraphs as $index => $paragraph)
                    {{-- Invisible copy locks the height while the visible copy fades in. --}}
                    <div class="relative">
                        <p class="invisible text-[15px] leading-relaxed text-[#CBD5E1]" aria-hidden="true">{{ $paragraph }}</p>
                        <p
                            class="absolute inset-0 text-[15px] leading-relaxed text-[#CBD5E1] transition-[opacity,transform] duration-700 ease-out motion-reduce:transition-none"
                            :class="paragraphsReady ? 'translate-y-0 opacity-100' : 'translate-y-2 opacity-0'"
                            :style="{ transitionDelay: '{{ $index * 180 }}ms' }"
                            aria-hidden="true"
                        >{{ $paragraph }}</p>
                        <span class="sr-only">{{ $paragraph }}</span>
                    </div>
                @endforeach

                <div class="flex items-center gap-3 pt-2">
                    <span class="h-px w-10 bg-[#FBBF24]/70" aria-hidden="true"></span>
                    <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#8FA6AC]">
                        Yudindo Elektrik · Sejak {{ config('yudindo.brand.founded', '1996') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

@pushOnce('scripts')
    <script>
        const registerYudindoStoryTyping = () => {
            Alpine.data('yudindoStoryTyping', (headline = 'Our Story', paragraphs = [], typeSpeed = 110, eraseSpeed = 60) => ({
                headline,
                typed: '',
                phase: 'idle',
                paragraphsReady: false,
                timer: 0,
                observer: null,

                init() {
                    const skipTyping = window.matchMedia('(prefers-reduced-motion: reduce)').matches
                        || ! ('IntersectionObserver' in window);

                    if (skipTyping) {
                        this.typed = this.headline;
                        this.phase = 'done';
                        this.paragraphsReady = true;
                        return;
                    }

                    this.observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (! entry.isIntersecting || this.phase !== 'idle') {
                                return;
                            }

                            this.observer.disconnect();
                            this.paragraphsReady = true;
                            this.phase = 'typing';
                            this.typeStep();
                        });
                    }, {
                        threshold: 0.25,
                        rootMargin: '0px 0px -10% 0px',
                    });

                    this.observer.observe(this.$el);
                },

                destroy() {
                    if (this.timer) {
                        window.clearTimeout(this.timer);
                    }

                    if (this.observer) {
                        this.observer.disconnect();
                    }
                },

                get caretVisible() {
                    return this.phase !== 'idle' && this.phase !== 'done';
                },

                typeStep() {
                    if (this.phase !== 'typing') {
                        return;
                    }

                    if (this.typed.length < this.headline.length) {
                        this.typed = this.headline.slice(0, this.typed.length + 1);
                        this.timer = window.setTimeout(() => this.typeStep(), this.typeSpeed);
                        return;
                    }

                    this.phase = 'pausing';
                    this.timer = window.setTimeout(() => {
                        this.phase = 'erasing';
                        this.eraseStep();
                    }, 2500);
                },

                eraseStep() {
                    if (this.phase !== 'erasing') {
                        return;
                    }

                    // Always leave the first character ("O") behind before retyping.
                    if (this.typed.length > 1) {
                        this.typed = this.headline.slice(0, this.typed.length - 1);
                        this.timer = window.setTimeout(() => this.eraseStep(), this.eraseSpeed);
                        return;
                    }

                    this.phase = 'typing';
                    this.timer = window.setTimeout(() => this.typeStep(), 400);
                },
            }));
        };

        if (window.Alpine && typeof window.Alpine.data === 'function') {
            registerYudindoStoryTyping();
        } else {
            document.addEventListener('alpine:init', registerYudindoStoryTyping);
        }
    </script>
@endPushOnce
