@props([
    'deadline' => now()->addDays(2)->addHours(14)->addMinutes(38)->toIso8601String(),
    'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
    'voucher' => 'YUDINDO25',
    'variant' => 'section',
])

@php
    $isShopCard = $variant === 'shop';
    $fanModel = asset('models/kipas-berdiri.glb');
    $fanPoster = asset('images/kipas-stand-3d.png');

    $angles = [
        ['label' => 'Tampak Depan', 'label_en' => 'Front View', 'deg' => 0],
        ['label' => 'Samping Kanan', 'label_en' => 'Right Side', 'deg' => 90],
        ['label' => 'Tampak Belakang', 'label_en' => 'Back View', 'deg' => 180],
        ['label' => 'Samping Kiri', 'label_en' => 'Left Side', 'deg' => 270],
    ];

    $sizes = [
        ['label' => '16 Inch', 'promoPrice' => 890000, 'normalPrice' => 1250000],
        ['label' => '18 Inch', 'promoPrice' => 1090000, 'normalPrice' => 1490000],
        ['label' => '20 Inch', 'promoPrice' => 1290000, 'normalPrice' => 1750000],
    ];
@endphp

<section
    id="penawaran"
    x-data="specialOffers(@js($angles), @js($sizes), @js($deadline), @js($whatsapp), @js($voucher))"
    @keydown.escape.window="closeModal()"
    aria-labelledby="special-offers-title"
    class="{{ $isShopCard
        ? 'relative z-40 mx-auto my-6 w-full max-w-7xl px-4 sm:my-8 sm:px-6 [contain:layout_paint]'
        : 'relative z-50 isolate overflow-hidden bg-gradient-to-b from-[#0C181C] via-[#09191F] to-[#071216] py-20 text-[#F8F8F6] sm:py-28 [contain:layout_paint]' }}"
>
    @if ($isShopCard)
        <div class="relative isolate overflow-hidden rounded-[22px] border border-white/[0.08] bg-gradient-to-b from-[#0C181C] via-[#09191F] to-[#071216] p-4 text-[#F8F8F6] shadow-[0_20px_50px_rgba(17,36,40,0.14)] sm:rounded-[24px] sm:p-5 lg:p-6">
    @endif

    {{-- Pencahayaan studio radial lembut di belakang panggung kanan (pure radial-gradient tanpa blur GPU berat). --}}
    <div
        class="{{ $isShopCard
            ? 'pointer-events-none absolute left-1/2 top-1/2 h-[280px] w-[280px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[radial-gradient(circle,rgba(255,255,255,0.16)_0%,rgba(14,138,128,0.14)_36%,transparent_72%)] lg:left-[68%]'
            : 'pointer-events-none absolute left-1/2 top-1/2 h-[640px] w-[640px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[radial-gradient(circle,rgba(255,255,255,0.18)_0%,rgba(14,138,128,0.15)_36%,transparent_72%)] lg:left-[68%]' }}"
        aria-hidden="true"
    ></div>

    {{-- Tata Letak 2 Kolom: Judul & Info Promo di Kiri, Model 3D & Kontrol di Kanan. --}}
    <div
        x-data="scrollReveal()"
        data-reveal-group
        class="{{ $isShopCard
            ? 'relative z-10 grid grid-cols-1 items-center gap-4 lg:grid-cols-12 lg:gap-5'
            : 'relative z-10 mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 lg:grid-cols-12 lg:gap-10' }}"
    >
        {{-- Kolom Kiri: Judul Editorial, Countdown, Harga & CTA. --}}
        <div data-reveal="slide-left" class="flex flex-col items-start text-left lg:col-span-5">
            <h2
                id="special-offers-title"
                class="{{ $isShopCard
                    ? 'text-lg font-bold leading-[1.12] tracking-tight text-white sm:text-xl lg:text-[24px]'
                    : 'text-3xl font-bold leading-[1.12] tracking-tight text-white sm:text-5xl lg:text-[52px]' }}"
            >
                <span class="block">
                    {{-- Ghost text mengunci lebar & tinggi baris agar efek mengetik tidak menggeser tata letak. --}}
                    <span class="relative inline-grid">
                        <span class="invisible col-start-1 row-start-1 whitespace-nowrap" aria-hidden="true">
                            <span x-text="$store.prefs.t('offers.title1')">Special</span> <span class="font-serif italic font-semibold" x-text="$store.prefs.t('offers.title2')">Offers</span>
                        </span>
                        <span class="col-start-1 row-start-1 whitespace-nowrap" aria-label="Special Offers">
                            <span x-text="typedTitle1">Special</span><span x-show="typedTitleSpace" aria-hidden="true">&nbsp;</span><span class="font-serif italic font-semibold text-[#2DD4BF]" x-text="typedTitle2">Offers</span><span class="ml-0.5 inline-block h-[0.82em] w-[3px] translate-y-[0.06em] animate-pulse rounded-full bg-[#2DD4BF]" aria-hidden="true"></span>
                        </span>
                    </span>
                </span>
                <span class="block"><span x-text="$store.prefs.t('offers.title3')">Untuk</span> <span class="font-serif italic font-semibold" x-text="$store.prefs.t('offers.title4')">Kenyamanan</span> <span x-text="$store.prefs.t('offers.title5')">Ruang.</span></span>
            </h2>

            <p class="{{ $isShopCard
                ? 'mt-1.5 max-w-md text-[11px] font-medium leading-snug text-white/75'
                : 'mt-4 max-w-md text-xs font-medium leading-relaxed text-white/75 sm:text-sm' }}" x-text="$store.prefs.t('offers.description')">
                Krisbow Industiral fan 16 inch berbahan aluminium, Daya 90 watt, tegangan 220 volt.
            </p>

            <div class="{{ $isShopCard ? 'mt-2.5 flex flex-wrap items-center gap-1.5' : 'mt-5 flex flex-wrap items-center gap-3' }}">
                <span class="{{ $isShopCard
                    ? 'inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.06] dark:bg-[#131E24]/[0.06] px-2.5 py-0.5 font-mono text-[9px] uppercase tracking-[0.12em] text-white/85'
                    : 'inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.06] dark:bg-[#131E24]/[0.06] px-3.5 py-1.5 font-mono text-[10px] uppercase tracking-[0.16em] text-white/85' }}" x-text="$store.prefs.t('offers.bundleBadge')">
                    PAKET UNGGULAN • HEMAT RP 360.000
                </span>

                <div
                    class="{{ $isShopCard
                        ? 'rounded-full border border-[#2DD4BF]/30 bg-[#0E8A80]/20 px-2.5 py-0.5 font-mono text-[9px] text-[#2DD4BF] tabular-nums'
                        : 'rounded-full border border-[#2DD4BF]/30 bg-[#0E8A80]/20 px-3.5 py-1.5 font-mono text-[11px] text-[#2DD4BF] tabular-nums' }}"
                    role="timer"
                    aria-label="Sisa waktu penawaran spesial"
                >
                    <span x-text="countdownLabel"></span>
                </div>
            </div>

            <div class="{{ $isShopCard ? 'mt-2.5 flex items-baseline gap-2 tabular-nums' : 'mt-6 flex items-baseline gap-3 tabular-nums' }}">
                <span class="{{ $isShopCard ? 'text-base font-bold text-white sm:text-lg' : 'text-2xl font-bold text-white sm:text-3xl' }}">Rp 890.000</span>
                <span class="{{ $isShopCard ? 'text-[11px] text-white/40 line-through' : 'text-xs text-white/40 line-through sm:text-sm' }}">Rp 1.250.000</span>
            </div>

            <button
                type="button"
                @click="openModal()"
                class="{{ $isShopCard
                    ? 'mt-3 inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-white dark:bg-[#131E24] px-4 py-2 text-[11px] font-semibold text-[#112428] dark:text-[#F4F4F1] shadow-[0_8px_20px_rgba(0,0,0,0.3)] transition-all duration-300 hover:bg-[#F8F8F6] dark:hover:bg-[#0D262D] active:scale-95'
                    : 'mt-6 inline-flex cursor-pointer items-center gap-2 rounded-full bg-white dark:bg-[#131E24] px-7 py-3.5 text-xs font-semibold text-[#112428] dark:text-[#F4F4F1] shadow-[0_10px_24px_rgba(0,0,0,0.35)] transition-all duration-300 hover:bg-[#F8F8F6] dark:hover:bg-[#0D262D] active:scale-95 sm:text-[13px]' }}"
            >
                <span x-text="$store.prefs.t('offers.claimOffer')">Klaim Penawaran Ini</span>
                <span aria-hidden="true">↗</span>
            </button>
        </div>

        {{-- Kolom Kanan: Angle Switcher & Panggung 3D GLB Turntable. --}}
        <div data-reveal="slide-right" class="flex flex-col items-center text-center lg:col-span-7">
            {{-- Dark Capsule Angle Switcher. --}}
            <div
                class="{{ $isShopCard ? 'mb-1.5 p-0.5' : 'mb-6 p-1.5' }} inline-flex flex-wrap items-center justify-center gap-1 rounded-full border border-white/15 bg-white/[0.06] dark:bg-[#131E24]/[0.06] backdrop-blur-xs shadow-[0_8px_24px_rgba(0,0,0,0.28)]"
                role="tablist"
                aria-label="Sudut pandang 360 derajat Kipas Angin Krisbow 3D"
            >
                <template x-for="(angle, index) in angles" :key="angle.label">
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="activeAngleIndex === index ? 'true' : 'false'"
                        @click="setAngle(angle.deg)"
                        :class="activeAngleIndex === index
                            ? '{{ $isShopCard ? 'bg-white dark:bg-[#131E24] text-[#112428] dark:text-[#F4F4F1] font-semibold text-[10px] px-2.5 py-1 rounded-full transition-all cursor-pointer shadow-xs' : 'bg-white dark:bg-[#131E24] text-[#112428] dark:text-[#F4F4F1] font-semibold text-xs px-4 py-1.5 rounded-full transition-all cursor-pointer shadow-xs' }}'
                            : '{{ $isShopCard ? 'text-white/75 hover:text-white text-[10px] px-2.5 py-1 rounded-full transition-colors cursor-pointer' : 'text-white/75 hover:text-white text-xs px-4 py-1.5 rounded-full transition-colors cursor-pointer' }}'"
                        x-text="$store.prefs.pick(angle.label, angle.label_en)"
                    ></button>
                </template>
            </div>

            {{-- Layering Teks Raksasa + Model 3D GLB + Orbit Ring. --}}
            <div class="relative flex w-full select-none flex-col items-center justify-center {{ $isShopCard ? 'py-1' : 'py-2 sm:py-4' }}">
                <div
                    class="{{ $isShopCard
                        ? 'pointer-events-none relative z-0 text-[26px] font-black uppercase leading-none tracking-[0.22em] text-white/[0.08] sm:text-[36px] lg:text-[44px]'
                        : 'pointer-events-none relative z-0 text-[48px] font-black uppercase leading-none tracking-[0.22em] text-white/[0.08] sm:text-[88px] lg:text-[112px]' }}"
                    aria-hidden="true"
                >
                    KRISBOW
                </div>

                {{-- Model 3D Interaktif (.glb) + Tombol Daya di Bawah. --}}
                <div class="{{ $isShopCard
                    ? 'relative z-10 -mt-3 flex items-center justify-center gap-1.5 sm:-mt-5 sm:gap-2 lg:-mt-6'
                    : 'relative z-10 -mt-10 flex items-center justify-center gap-1.5 sm:-mt-16 sm:gap-3 lg:-mt-20 lg:gap-4' }}">
                    <model-viewer
                        x-ref="fanViewer"
                        src="{{ $fanModel }}"
                        poster="{{ $fanPoster }}"
                        alt="Model 3D Kipas Angin Krisbow"
                        camera-controls
                        disable-zoom
                        touch-action="pan-y"
                        interaction-prompt="none"
                        render-scale="1"
                        shadow-intensity="1.15"
                        shadow-softness="0.85"
                        exposure="1.15"
                        camera-orbit="0deg 78deg auto"
                        @camera-change="syncCameraOrbit($event)"
                        @load="handleFanLoad()"
                        class="{{ $isShopCard
                            ? 'h-32 w-32 cursor-grab bg-transparent outline-none active:cursor-grabbing will-change-transform sm:h-36 sm:w-36 lg:h-[160px] lg:w-[160px]'
                            : 'h-64 w-64 cursor-grab bg-transparent outline-none active:cursor-grabbing will-change-transform sm:h-88 sm:w-88 lg:h-[400px] lg:w-[400px]' }}"
                        style="--poster-color: transparent;"
                    ></model-viewer>
                </div>

                {{-- Elliptical Orbit Ring & Interactive 360° Handle. --}}
                <div class="{{ $isShopCard
                    ? 'relative z-20 -mt-2 h-6 w-[150px] sm:-mt-3 sm:h-8 sm:w-[190px] lg:w-[210px]'
                    : 'relative z-20 -mt-6 h-12 w-[280px] sm:-mt-8 sm:h-16 sm:w-[420px] lg:w-[480px]' }}">
                    <div
                        class="h-full w-full rounded-[100%] border border-white/20 bg-gradient-to-b from-transparent to-white/[0.06]"
                        aria-hidden="true"
                    ></div>

                    <div class="absolute -bottom-3.5 left-1/2 flex -translate-x-1/2 items-center gap-1 rounded-full border border-white/20 bg-[#112428] px-2.5 py-1 shadow-lg">
                        <button
                            type="button"
                            @click.stop="prevAngle()"
                            aria-label="Putar ke kiri 90 derajat"
                            class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-full text-white/80 transition hover:bg-white dark:hover:bg-[#0D262D] hover:text-[#112428] dark:hover:text-white"
                        >
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m14.5 6-6 6 6 6" />
                            </svg>
                        </button>

                        <span class="min-w-[44px] px-1 text-center font-mono text-[10px] uppercase tracking-[0.12em] text-[#2DD4BF] tabular-nums" x-text="liveDeg + '°'"></span>

                        <button
                            type="button"
                            @click.stop="nextAngle()"
                            aria-label="Putar ke kanan 90 derajat"
                            class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-full text-white/80 transition hover:bg-white dark:hover:bg-[#0D262D] hover:text-[#112428] dark:hover:text-white"
                        >
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9.5 6 6 6-6 6" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Tombol ON/OFF kipas, diposisikan di bawah model 3D. --}}
                <div class="{{ $isShopCard ? 'mt-4 flex items-center justify-center sm:mt-4 lg:mt-5' : 'mt-4 flex items-center justify-center sm:mt-8 lg:mt-14' }}">
                    <button
                        type="button"
                        @click="toggleFan()"
                        :aria-pressed="fanOn ? 'true' : 'false'"
                        :aria-label="fanOn ? 'Matikan kipas 3D' : 'Hidupkan kipas 3D'"
                        :title="fanOn ? 'Matikan kipas' : 'Hidupkan kipas'"
                        :class="fanOn
                            ? 'border-[#2DD4BF]/70 bg-[#2DD4BF] text-[#071216] shadow-[0_0_28px_rgba(45,212,191,0.55)]'
                            : 'border-white/20 bg-white/[0.06] dark:bg-[#131E24]/[0.06] text-white/60 hover:border-white/40 hover:bg-white/[0.1] dark:hover:bg-white/10 hover:text-white'"
                        class="{{ $isShopCard
                            ? 'flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-full border transition-all duration-300 active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2DD4BF] sm:h-8 sm:w-8'
                            : 'flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-full border transition-all duration-300 active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2DD4BF] sm:h-12 sm:w-12' }}"
                    >
                        {{-- Logo OFF: simbol daya dicoret. --}}
                        <svg
                            x-show="! fanOn"
                            viewBox="0 0 24 24"
                            class="h-4 w-4 sm:h-5 sm:w-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M12 2v4" />
                            <path d="M6.16 6.16a9 9 0 1 0 12.68 12.68" />
                            <path d="M18.36 6.64A9 9 0 0 1 20.77 15" />
                            <path d="m2 2 20 20" />
                        </svg>

                        {{-- Logo ON: simbol daya menyala dengan inti penuh. --}}
                        <svg
                            x-cloak
                            x-show="fanOn"
                            viewBox="0 0 24 24"
                            class="h-4 w-4 sm:h-5 sm:w-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M12 2v10" />
                            <path d="M18.36 6.64a9 9 0 0 1-12.73 0" />
                            <circle cx="12" cy="14" r="1.8" fill="currentColor" stroke="none" />
                        </svg>
                    </button>
                </div>
            </div>

        </div>
    </div>

    {{-- Footer Rule Line Section. --}}
    <div class="{{ $isShopCard
        ? 'relative z-10 mt-4 flex items-center justify-between gap-4 text-[10px] text-white/65 sm:mt-5'
        : 'relative z-10 mx-auto mt-14 flex max-w-7xl items-center justify-between gap-6 px-6 text-[11px] text-white/65 sm:mt-16' }}">
        <span class="shrink-0" x-text="$store.prefs.t('offers.shippingNote')">📍 Denpasar &amp; Pengiriman Nasional</span>
        <span class="h-[1px] flex-1 bg-white/15 dark:bg-[#131E24]/15" aria-hidden="true"></span>
        <button
            type="button"
            @click="copyVoucher()"
            class="shrink-0 cursor-pointer rounded-full border border-white/20 bg-white/[0.06] dark:bg-[#131E24]/[0.06] px-3.5 py-1 font-mono text-[10px] uppercase tracking-[0.14em] text-white transition hover:border-[#2DD4BF] hover:text-[#2DD4BF]"
        >
            <span x-text="voucherCopied ? $store.prefs.t('offers.copied') : $store.prefs.t('offers.codePrefix') + voucher"></span>
        </button>
    </div>

    @if ($isShopCard)
        </div>
    @endif

    {{-- Modal Detail Promo Tunggal 2 Kolom. --}}
    <template x-teleport="body">
        <div
            x-cloak
            x-show="modalOpen"
            x-transition.opacity.duration.200ms
            class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="special-offer-modal-title"
        >
            <div class="absolute inset-0 bg-[#071216]/85 backdrop-blur-sm" @click="closeModal()" aria-hidden="true"></div>

            <div
                x-show="modalOpen"
                x-transition:enter="transition duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
                x-transition:enter-start="translate-y-4 scale-[0.98] opacity-0"
                x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                x-transition:leave="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]"
                x-transition:leave-start="translate-y-0 scale-100 opacity-100"
                x-transition:leave-end="translate-y-3 scale-[0.98] opacity-0"
                data-lenis-prevent
                class="relative max-h-[90vh] w-full max-w-5xl overflow-y-auto rounded-[32px] border border-[#112428]/10 dark:border-white/10 bg-[#F8F8F6] dark:bg-[#0B1215] p-6 text-[#112428] dark:text-[#F4F4F1] shadow-2xl sm:p-10"
            >
                <button
                    type="button"
                    x-ref="modalClose"
                    @click="closeModal()"
                    aria-label="Tutup detail penawaran"
                    class="absolute right-5 top-5 z-10 flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 dark:border-white/15 bg-white dark:bg-[#131E24] text-[#112428] dark:text-[#F4F4F1] transition hover:bg-[#112428] hover:text-white"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>

                <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                    {{-- Kolom Kiri: Kotak Panggung 3D Produk + 4 Thumbnail Sudut Pandang. --}}
                    <div class="lg:col-span-6">
                        <div class="relative flex h-72 flex-col items-center justify-center rounded-3xl border border-[#112428]/10 dark:border-white/10 bg-white dark:bg-[#131E24] p-4 sm:h-80">
                            <span class="absolute left-4 top-4 z-10 rounded-full bg-[#E2F1EC] px-3 py-1 font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-[#0E8A80]" x-text="$store.prefs.t('offers.modalBadge')">
                                ★ Promo Eksklusif Bulan Ini
                            </span>

                            <template x-if="modalOpen">
                                <model-viewer
                                    x-ref="modalFanViewer"
                                    id="special-offer-modal-fan-viewer"
                                    src="{{ $fanModel }}"
                                    poster="{{ $fanPoster }}"
                                    alt="Model 3D Kipas Angin Krisbow"
                                    camera-controls
                                    disable-zoom
                                    interaction-prompt="none"
                                    shadow-intensity="1"
                                    exposure="1.05"
                                    camera-orbit="0deg 78deg auto"
                                    @load="handleModalFanLoad()"
                                    class="h-60 w-full cursor-grab bg-transparent outline-none active:cursor-grabbing sm:h-68"
                                    style="--poster-color: transparent;"
                                ></model-viewer>
                            </template>
                        </div>

                        <div class="mt-3.5 grid grid-cols-4 gap-2.5">
                            <template x-for="(angle, index) in angles" :key="'thumb-' + angle.label">
                                <button
                                    type="button"
                                    @click="setAngle(angle.deg)"
                                    :class="activeAngleIndex === index
                                        ? 'border-[#112428] bg-white dark:bg-[#131E24] shadow-xs'
                                        : 'border-[#112428]/10 dark:border-white/10 bg-white/60 dark:bg-[#131E24]/60 opacity-75 hover:opacity-100'"
                                    class="flex cursor-pointer flex-col items-center gap-1 rounded-2xl border p-2 transition-all"
                                >
                                    <div class="flex h-10 w-full items-center justify-center" style="perspective: 400px;">
                                        <img
                                            src="{{ $fanPoster }}"
                                            :alt="angle.label"
                                            class="h-10 w-full object-contain"
                                            :style="`transform: rotateY(${angle.deg}deg)`"
                                            draggable="false"
                                        >
                                    </div>
                                    <span class="line-clamp-1 font-mono text-[9px] uppercase tracking-wider text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.pick(angle.label, angle.label_en)"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Info Detail, Pemilih Ukuran & Aksi. --}}
                    <div class="lg:col-span-6">
                        <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#0E8A80]" x-text="$store.prefs.t('offers.modalEyebrow')">PAKET SIAP PAKAI • GARANSI RESMI</p>
                        <h3 id="special-offer-modal-title" class="mt-2 text-2xl font-black uppercase tracking-tight text-[#112428] dark:text-[#F4F4F1] sm:text-3xl" x-text="$store.prefs.t('offers.modalTitle')">
                            KIPAS ANGIN KRISBOW
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('offers.modalDesc')">
                            Kipas berdiri 3 bilah aerodinamis dengan 3 tingkat kecepatan, osilasi merata, rangka jaring kokoh, dan garansi motor resmi.
                        </p>

                        <div class="mt-5 flex items-baseline gap-3 tabular-nums">
                            <span class="text-3xl font-extrabold text-[#112428] dark:text-[#F4F4F1]" x-text="formatRupiah(selectedSize.promoPrice)"></span>
                            <span class="text-sm font-medium text-[#5C6F73] dark:text-slate-400/70 line-through" x-text="formatRupiah(selectedSize.normalPrice)"></span>
                        </div>

                        {{-- Pemilih Ukuran Baling-Baling. --}}
                        <div class="mt-6">
                            <p class="mb-2.5 font-mono text-[10px] uppercase tracking-[0.16em] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('offers.selectSize')">Pilih Ukuran Baling-Baling</p>
                            <div class="flex flex-wrap items-center gap-2.5" role="radiogroup" aria-label="Pilih ukuran kipas">
                                <template x-for="(size, sIndex) in sizes" :key="size.label">
                                    <button
                                        type="button"
                                        role="radio"
                                        :aria-checked="activeSize === sIndex ? 'true' : 'false'"
                                        @click="activeSize = sIndex"
                                        :class="activeSize === sIndex
                                            ? 'bg-[#112428] text-white border-[#112428]'
                                            : 'bg-white dark:bg-[#131E24] text-[#112428] dark:text-[#F4F4F1] border-[#112428]/15 dark:border-white/15 hover:border-[#112428]'"
                                        class="cursor-pointer rounded-full border px-5 py-2 font-mono text-xs font-semibold transition-all"
                                        x-text="size.label"
                                    ></button>
                                </template>
                            </div>
                        </div>

                        {{-- 2 Tombol Sejajar. --}}
                        <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                            <a
                                :href="whatsappUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-[#112428] px-6 py-3.5 text-xs font-semibold text-white transition hover:bg-[#0E8A80]"
                            >
                                <span x-text="$store.prefs.t('offers.claimWhatsapp')">Klaim via WhatsApp</span>
                                <span aria-hidden="true">↗</span>
                            </a>

                            <button
                                type="button"
                                @click="askGeminiAi()"
                                class="inline-flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-full border border-[#112428]/20 bg-white dark:bg-[#131E24] px-6 py-3.5 text-xs font-semibold text-[#112428] dark:text-[#F4F4F1] transition hover:border-[#0E8A80] hover:text-[#0E8A80]"
                            >
                                <span x-text="$store.prefs.t('offers.askGemini')">Tanya Gemini AI ♡</span>
                            </button>
                        </div>

                        {{-- Baris Info Jaminan & Ulasan. --}}
                        <div class="mt-6 space-y-2 border-t border-[#112428]/10 dark:border-white/10 pt-5 text-xs text-[#5C6F73] dark:text-slate-400">
                            <div class="flex items-center justify-between">
                                <span x-text="$store.prefs.t('offers.freeInstall')">Gratis Instalasi &amp; Garansi Resmi</span>
                                <span class="font-mono text-[10px] uppercase tracking-wider text-[#0E8A80]" x-text="$store.prefs.t('offers.included')">✓ TERMASUK</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span x-text="$store.prefs.t('offers.customerReviews')">Ulasan Pelanggan (124)</span>
                                <span class="font-semibold text-[#112428] dark:text-[#F4F4F1]">★★★★★</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</section>

@pushOnce('scripts')
    <script>
        const ensureSpecialOffersModelViewer = () => {
            if (window.__yudindoModelViewerLoading || customElements.get('model-viewer')) {
                return;
            }
            window.__yudindoModelViewerLoading = true;
            const script = document.createElement('script');
            script.type = 'module';
            script.src = 'https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js';
            document.head.appendChild(script);
        };

        const specialOffersFanRigs = new WeakMap();

        const fanRigsFor = (component) => {
            if (! specialOffersFanRigs.has(component.$el)) {
                specialOffersFanRigs.set(component.$el, []);
            }

            return specialOffersFanRigs.get(component.$el);
        };

        const applyFanRigAngle = (rig, theta) => {
            const sin = Math.sin(theta);
            const cos = Math.cos(theta);
            const { x: pivotX, y: pivotY } = rig.pivot;

            for (const blade of rig.blades) {
                blade.rotation.z = theta;
                blade.position.x = pivotX - (pivotX * cos - pivotY * sin);
                blade.position.y = pivotY - (pivotX * sin + pivotY * cos);
            }
        };

        const renderFanRig = (rig) => {
            if (rig.scene && typeof rig.scene.queueRender === 'function') {
                rig.scene.queueRender();

                return;
            }

            if (typeof rig.viewer.jumpCameraToGoal === 'function') {
                rig.viewer.jumpCameraToGoal();
            }
        };

        const isFanRigVisible = (rig) => {
            const rect = rig.viewer.getBoundingClientRect();

            if (rect.width === 0 || rect.height === 0) {
                return false;
            }

            return rect.bottom > 0 && rect.right > 0 && rect.top < window.innerHeight && rect.left < window.innerWidth;
        };

        const registerSpecialOffers = () => {
            Alpine.data('specialOffers', (angles = [], sizes = [], deadline = null, whatsapp = '6282115668611', voucher = 'YUDINDO25') => ({
                angles,
                sizes,
                deadline,
                whatsapp,
                voucher,
                rotationDeg: 0,
                liveDeg: 0,
                activeSize: 0,
                modalOpen: false,
                voucherCopied: false,
                copiedTimeout: null,
                intervalId: null,
                lastFocused: null,
                remaining: { days: 2, hours: 14, minutes: 38 },
                fanOn: false,
                fanAngle: 0,
                fanVelocity: 0,
                fanRaf: null,
                fanLast: 0,
                typedTitle1: 'Special',
                typedTitle2: 'Offers',
                typedTitleSpace: true,
                typeTitleTimer: null,
                sectionObserver: null,
                isSectionVisible: false,
                prefersReducedMotion: false,

                init() {
                    this.prefersReducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches === true;
                    this.tick();
                    this.intervalId = window.setInterval(() => this.tick(), 30000);
                    this.$watch('$store.prefs.lang', () => {
                        if (this.isSectionVisible) {
                            this.startTitleTyping();
                        }
                    });

                    if ('IntersectionObserver' in window) {
                        this.sectionObserver = new IntersectionObserver((entries) => {
                            const visible = entries.some((entry) => entry.isIntersecting);
                            this.isSectionVisible = visible;

                            if (visible) {
                                ensureSpecialOffersModelViewer();
                                if (! this.typeTitleTimer) {
                                    this.startTitleTyping();
                                }
                                if ((this.fanOn || this.fanVelocity > 0) && ! this.fanRaf) {
                                    this.fanLast = performance.now();
                                    this.fanRaf = window.requestAnimationFrame((time) => this.fanTick(time));
                                }
                            } else {
                                if (this.typeTitleTimer) {
                                    window.clearTimeout(this.typeTitleTimer);
                                    this.typeTitleTimer = null;
                                }
                                if (! this.modalOpen && this.fanRaf) {
                                    window.cancelAnimationFrame(this.fanRaf);
                                    this.fanRaf = null;
                                }
                            }
                        }, { rootMargin: '500px 0px' });

                        this.sectionObserver.observe(this.$el);
                    } else {
                        this.isSectionVisible = true;
                        ensureSpecialOffersModelViewer();
                        this.startTitleTyping();
                    }
                },

                destroy() {
                    this.sectionObserver?.disconnect();
                    this.sectionObserver = null;

                    if (this.intervalId) {
                        window.clearInterval(this.intervalId);
                    }

                    if (this.typeTitleTimer) {
                        window.clearTimeout(this.typeTitleTimer);
                        this.typeTitleTimer = null;
                    }

                    if (this.copiedTimeout) {
                        window.clearTimeout(this.copiedTimeout);
                    }

                    if (this.fanRaf) {
                        window.cancelAnimationFrame(this.fanRaf);
                        this.fanRaf = null;
                    }

                    specialOffersFanRigs.delete(this.$el);
                },

                get activeAngleIndex() {
                    return Math.round(this.liveDeg / 90) % 4;
                },

                get selectedSize() {
                    return this.sizes[this.activeSize] ?? this.sizes[0] ?? { label: '16 Inch', promoPrice: 890000, normalPrice: 1250000 };
                },

                get countdownLabel() {
                    if (Alpine.store('prefs')?.isEn) {
                        return `ENDS IN ${this.pad(this.remaining.days)}D : ${this.pad(this.remaining.hours)}H : ${this.pad(this.remaining.minutes)}M`;
                    }

                    return `BERAKHIR ${this.pad(this.remaining.days)}H : ${this.pad(this.remaining.hours)}J : ${this.pad(this.remaining.minutes)}M`;
                },

                get whatsappUrl() {
                    const size = this.selectedSize;
                    const message = `Halo Yudindo Elektrik, saya ingin klaim promo Kipas Angin Krisbow (${size.label}) seharga ${this.formatRupiah(size.promoPrice)} dengan kode ${this.voucher}.`;

                    return `https://wa.me/${this.whatsapp}?text=${encodeURIComponent(message)}`;
                },

                applyOrbit(deg) {
                    this.rotationDeg = deg;
                    this.liveDeg = ((Math.round(deg) % 360) + 360) % 360;

                    const orbit = `${this.rotationDeg}deg 78deg auto`;
                    const fanViewer = this.resolveFanViewer('fanViewer');
                    const modalViewer = this.resolveFanViewer('modalFanViewer');

                    if (fanViewer) {
                        fanViewer.cameraOrbit = orbit;
                    }

                    if (modalViewer) {
                        modalViewer.cameraOrbit = orbit;
                    }
                },

                setAngle(deg) {
                    this.applyOrbit(deg);
                },

                prevAngle() {
                    this.applyOrbit(this.rotationDeg - 90);
                },

                nextAngle() {
                    this.applyOrbit(this.rotationDeg + 90);
                },

                syncCameraOrbit(event) {
                    if (event.detail?.source !== 'user-interaction') {
                        return;
                    }

                    const viewer = this.$refs.fanViewer;

                    if (! viewer || typeof viewer.getCameraOrbit !== 'function') {
                        return;
                    }

                    const orbit = viewer.getCameraOrbit();
                    const roundedDeg = Math.round((orbit.theta * 180) / Math.PI);
                    const normalizedDeg = ((roundedDeg % 360) + 360) % 360;

                    if (this.rotationDeg !== roundedDeg) {
                        this.rotationDeg = roundedDeg;
                    }

                    if (this.liveDeg !== normalizedDeg) {
                        this.liveDeg = normalizedDeg;
                    }
                },

                handleFanLoad() {
                    this.attachFanRig('fanViewer');
                },

                handleModalFanLoad() {
                    this.attachFanRig('modalFanViewer');
                },

                /**
                 * Elemen di dalam <template x-teleport> tidak selalu terdaftar di
                 * $refs, jadi modal dicari lewat id sebagai cadangan.
                 */
                resolveFanViewer(refName) {
                    if (this.$refs[refName]) {
                        return this.$refs[refName];
                    }

                    return refName === 'modalFanViewer'
                        ? document.getElementById('special-offer-modal-fan-viewer')
                        : null;
                },

                /**
                 * Temukan bilah baling-baling asli di dalam scene model-viewer dan
                 * simpan poros putarnya agar bisa diputar secara manual.
                 */
                attachFanRig(refName) {
                    const viewer = this.resolveFanViewer(refName);

                    if (! viewer || ! viewer.model) {
                        return;
                    }

                    const hierarchySymbol = Object.getOwnPropertySymbols(viewer.model)
                        .find((symbol) => String(symbol) === 'Symbol(hierarchy)');
                    const hierarchy = hierarchySymbol ? viewer.model[hierarchySymbol] : null;

                    if (! Array.isArray(hierarchy)) {
                        return;
                    }

                    const bladeNames = ['blade0', 'blade1', 'blade2'];
                    const blades = hierarchy
                        .filter((node) => node && bladeNames.includes(node.name) && node.mesh)
                        .map((node) => node.mesh);

                    if (blades.length === 0) {
                        return;
                    }

                    const pivot = { x: 0, y: 1.58 };
                    const hub = hierarchy.find((node) => node && node.name === 'hub' && node.mesh?.geometry);

                    if (hub) {
                        const geometry = hub.mesh.geometry;

                        if (! geometry.boundingBox) {
                            geometry.computeBoundingBox();
                        }

                        if (geometry.boundingBox) {
                            pivot.x = (geometry.boundingBox.min.x + geometry.boundingBox.max.x) / 2;
                            pivot.y = (geometry.boundingBox.min.y + geometry.boundingBox.max.y) / 2;
                        }
                    }

                    const sceneSymbol = Object.getOwnPropertySymbols(viewer)
                        .find((symbol) => String(symbol) === 'Symbol(scene)');
                    const rig = {
                        viewer,
                        blades,
                        pivot,
                        scene: sceneSymbol ? viewer[sceneSymbol] : null,
                    };

                    const rigs = fanRigsFor(this);
                    const existingIndex = rigs.findIndex((item) => item.viewer === viewer);

                    if (existingIndex !== -1) {
                        rigs.splice(existingIndex, 1);
                    }

                    rigs.push(rig);

                    applyFanRigAngle(rig, this.fanAngle);
                    renderFanRig(rig);
                },

                toggleFan() {
                    this.fanOn = ! this.fanOn;

                    if (this.fanOn) {
                        this.syncFanRigs();
                    }

                    if (! this.fanRaf) {
                        this.fanLast = performance.now();
                        this.fanRaf = window.requestAnimationFrame((time) => this.fanTick(time));
                    }
                },

                /**
                 * Viewer di modal baru dimuat saat modal dibuka, jadi rig dicek
                 * ulang setiap frame agar bisa menyusul model yang terlambat.
                 */
                syncFanRigs() {
                    for (const refName of ['fanViewer', 'modalFanViewer']) {
                        const viewer = this.resolveFanViewer(refName);

                        if (! viewer || ! viewer.model) {
                            continue;
                        }

                        if (fanRigsFor(this).some((rig) => rig.viewer === viewer)) {
                            continue;
                        }

                        this.attachFanRig(refName);
                    }
                },

                /**
                 * Putar bilah dengan akselerasi/de-selerasi halus, lalu render
                 * hanya saat ada frame yang perlu digambar.
                 */
                fanTick(time) {
                    this.fanRaf = null;

                    if (document.hidden || (! this.isSectionVisible && ! this.modalOpen)) {
                        return;
                    }

                    const elapsed = Math.max(0, (time - (this.fanLast || time)) / 1000);
                    const delta = Math.min(0.1, elapsed);
                    this.fanLast = time;

                    const targetSpeed = this.fanOn ? (this.prefersReducedMotion ? 5 : 14) : 0;

                    if (this.fanOn) {
                        this.fanVelocity += (targetSpeed - this.fanVelocity) * (1 - Math.exp(-8 * delta));
                    } else {
                        this.fanVelocity *= Math.exp(-4 * delta);

                        if (this.fanVelocity < 0.05) {
                            this.fanVelocity = 0;
                        }
                    }

                    if (this.fanVelocity > 0) {
                        this.fanAngle = (this.fanAngle + this.fanVelocity * delta) % (Math.PI * 2);

                        const rigs = fanRigsFor(this);
                        if (rigs.length === 0 || (this.modalOpen && rigs.length < 2)) {
                            this.syncFanRigs();
                        }

                        for (const rig of rigs) {
                            const isModalRig = rig.viewer?.id === 'special-offer-modal-fan-viewer';
                            if ((isModalRig && ! this.modalOpen) || (! isModalRig && ! this.isSectionVisible)) {
                                continue;
                            }

                            applyFanRigAngle(rig, this.fanAngle);
                            renderFanRig(rig);
                        }
                    }

                    if (this.fanOn || this.fanVelocity > 0) {
                        this.fanRaf = window.requestAnimationFrame((nextTime) => this.fanTick(nextTime));
                    }
                },

                openModal() {
                    this.lastFocused = document.activeElement;
                    this.modalOpen = true;
                    document.documentElement.classList.add('overflow-hidden');
                    window.lenis?.stop();

                    this.$nextTick(() => {
                        const modalViewer = this.resolveFanViewer('modalFanViewer');

                        if (modalViewer) {
                            modalViewer.cameraOrbit = `${this.rotationDeg}deg 78deg auto`;
                            this.attachFanRig('modalFanViewer');
                        }

                        this.$refs.modalClose?.focus();
                    });
                },

                closeModal() {
                    if (! this.modalOpen) {
                        return;
                    }

                    this.modalOpen = false;
                    document.documentElement.classList.remove('overflow-hidden');
                    window.lenis?.start();

                    this.$nextTick(() => this.lastFocused?.focus?.({ preventScroll: true }));
                },

                askGeminiAi() {
                    const size = this.selectedSize;
                    const message = `Saya tertarik dengan promo Kipas Angin Krisbow (${size.label}) seharga ${this.formatRupiah(size.promoPrice)}. Apakah cocok untuk ruangan saya?`;

                    this.closeModal();

                    window.dispatchEvent(new CustomEvent('advisor:ask', {
                        detail: { message },
                    }));
                },

                formatRupiah(value) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value) || 0);
                },

                pad(value) {
                    return String(value).padStart(2, '0');
                },

                startTitleTyping() {
                    if (this.typeTitleTimer) {
                        window.clearTimeout(this.typeTitleTimer);
                        this.typeTitleTimer = null;
                    }

                    const title1 = Alpine.store('prefs')?.t('offers.title1') || 'Special';
                    const title2 = Alpine.store('prefs')?.t('offers.title2') || 'Offers';
                    const fullText = `${title1} ${title2}`;
                    const typeDelay = 85;
                    const holdDelay = 1600;
                    const deleteDelay = 45;
                    const restartDelay = 420;

                    const applySlice = (length) => {
                        const clamped = Math.max(0, Math.min(length, fullText.length));
                        this.typedTitle1 = title1.slice(0, Math.min(clamped, title1.length));
                        this.typedTitleSpace = clamped > title1.length;
                        this.typedTitle2 = clamped > title1.length + 1
                            ? title2.slice(0, clamped - title1.length - 1)
                            : '';
                    };

                    if (window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches === true) {
                        applySlice(fullText.length);

                        return;
                    }

                    let index = 0;
                    let deleting = false;

                    applySlice(0);

                    const step = () => {
                        if (! deleting) {
                            index += 1;
                            applySlice(index);

                            if (index >= fullText.length) {
                                deleting = true;
                                this.typeTitleTimer = window.setTimeout(step, holdDelay);

                                return;
                            }

                            this.typeTitleTimer = window.setTimeout(step, typeDelay);

                            return;
                        }

                        index -= 1;
                        applySlice(index);

                        if (index <= 0) {
                            deleting = false;
                            this.typeTitleTimer = window.setTimeout(step, restartDelay);

                            return;
                        }

                        this.typeTitleTimer = window.setTimeout(step, deleteDelay);
                    };

                    this.typeTitleTimer = window.setTimeout(step, restartDelay);
                },

                tick() {
                    const target = this.deadline ? new Date(this.deadline).getTime() : 0;
                    const distance = Math.max(0, target - Date.now());

                    this.remaining = {
                        days: Math.floor(distance / 86400000),
                        hours: Math.floor(distance / 3600000) % 24,
                        minutes: Math.floor(distance / 60000) % 60,
                    };

                    if (distance === 0 && this.intervalId) {
                        window.clearInterval(this.intervalId);
                        this.intervalId = null;
                    }
                },

                async copyVoucher() {
                    try {
                        if (navigator.clipboard && window.isSecureContext) {
                            await navigator.clipboard.writeText(this.voucher);
                        } else {
                            const field = document.createElement('textarea');
                            field.value = this.voucher;
                            field.setAttribute('readonly', '');
                            field.style.position = 'fixed';
                            field.style.opacity = '0';
                            document.body.appendChild(field);
                            field.select();
                            document.execCommand('copy');
                            document.body.removeChild(field);
                        }
                    } catch {
                        // Ignore clipboard permission errors in restricted contexts.
                    }

                    this.voucherCopied = true;

                    if (this.copiedTimeout) {
                        window.clearTimeout(this.copiedTimeout);
                    }

                    this.copiedTimeout = window.setTimeout(() => {
                        this.voucherCopied = false;
                    }, 2000);
                },
            }));
        };

        if (window.Alpine && typeof window.Alpine.data === 'function') {
            registerSpecialOffers();
        } else {
            document.addEventListener('alpine:init', registerSpecialOffers);
        }
    </script>
@endPushOnce
