@props([
    'deadline' => now()->addDays(2)->addHours(14)->addMinutes(38)->toIso8601String(),
    'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
    'voucher' => 'YUDINDO25',
    'variant' => 'section',
])

@php
    $fanModel = asset('models/kipas-krisbow.glb');
    $fanPoster = asset('images/belanja/krisbow-industrial-fan.jpg');
    $motorXrayPreview = asset('images/offers/krisbow-motor-xray.jpg');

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

    $stages = [
        [
            'key' => 'full',
            'side' => 'left',
            'indexLabel' => '01 · TAMPILAN UTUH',
            'indexLabel_en' => '01 · FULL SILHOUETTE',
            'titleMain' => 'Siluet proporsional,',
            'titleMain_en' => 'Balanced silhouette,',
            'titleAccent' => 'siap untuk ruang modern.',
            'titleAccent_en' => 'built for modern spaces.',
            'lead' => 'Krisbow Industrial Fan 16 inci',
            'lead_en' => 'The Krisbow 16-inch Industrial Fan',
            'rest' => ' menyatukan rangka jaring baja matte-black, tiang chrome kokoh, dan kaki pemberat 5-jari dalam desain tegas yang bertenaga.',
            'rest_en' => ' unites a matte-black steel guard, chrome column, and weighted 5-spoke base into a clean, powerful industrial form.',
            'stat' => '16 Inch · Matte Black & Chrome · Garansi Resmi',
            'stat_en' => '16 Inch · Matte Black & Chrome · Official Warranty',
            'showMotorCard' => false,
        ],
        [
            'key' => 'top',
            'side' => 'right',
            'indexLabel' => '02 · KEPALA & 3 BILAH ALUMINIUM',
            'indexLabel_en' => '02 · HEAD & 3 ALUMINUM BLADES',
            'titleMain' => 'Tiga bilah aluminium',
            'titleMain_en' => 'Three aluminum blades',
            'titleAccent' => 'berputar presisi.',
            'titleAccent_en' => 'in balanced motion.',
            'lead' => 'Bilah aluminium 16 inci di bagian atas',
            'lead_en' => 'Precision 16-inch aluminum blades up top',
            'rest' => ' berputar seimbang di balik jaring baja rapat, mendorong hembusan angin kencang hingga 8 meter dengan getaran yang sangat halus.',
            'rest_en' => ' spin smoothly behind a dense steel safety cage, projecting brisk cooling airflow up to 8 meters with minimal vibration.',
            'stat' => '3 Bilah Aluminium · Rangka Baja · Osilasi 90°',
            'stat_en' => '3 Aluminum Blades · Steel Guard · 90° Oscillation',
            'showMotorCard' => false,
        ],
        [
            'key' => 'exploded',
            'side' => 'left',
            'indexLabel' => '03 · BONGKARAN MESIN 3D',
            'indexLabel_en' => '03 · 3D MOTOR TEARDOWN',
            'titleMain' => 'Inti motor tembaga',
            'titleMain_en' => 'Pure copper motor',
            'titleAccent' => '90W bertenaga.',
            'titleAccent_en' => '90W core inside.',
            'lead' => 'Struktur bongkaran 3D memperlihatkan mesin motor 90W',
            'lead_en' => 'An exploded 3D teardown reveals the 90W copper motor',
            'rest' => ' berinti tembaga murni dengan thermal fuse pelindung panas — mudah dirawat, awet, dan tangguh bekerja berjam-jam.',
            'rest_en' => ' with pure copper windings and thermal fuse protection — engineered for easy upkeep and reliable all-day operation.',
            'stat' => 'Motor Tembaga 90W · 220V · Thermal Fuse',
            'stat_en' => '90W Copper Motor · 220V · Thermal Fuse',
            'showMotorCard' => true,
        ],
        [
            'key' => 'control',
            'side' => 'right',
            'indexLabel' => '04 · KONTROL KECEPATAN',
            'indexLabel_en' => '04 · SPEED CONTROL PANEL',
            'titleMain' => 'Tiga tingkat',
            'titleMain_en' => 'Three tactile',
            'titleAccent' => 'kecepatan presisi.',
            'titleAccent_en' => 'speed presets.',
            'lead' => 'Panel tombol taktil 3 kecepatan pada bodi tengah',
            'lead_en' => 'The tactile 3-speed button panel on the mid-column',
            'rest' => ' dirancang ergonomis dan responsif, memudahkan Anda mengatur hembusan angin dari sejuk lembut hingga maksimal dalam satu tekan.',
            'rest_en' => ' is positioned within easy reach, letting you shift cleanly from a gentle breeze to full industrial airflow in one press.',
            'stat' => '3 Tingkat Kecepatan · Tombol Taktil · Akses Ergonomis',
            'stat_en' => '3 Speed Levels · Tactile Switches · Ergonomic Reach',
            'showMotorCard' => false,
        ],
        [
            'key' => 'body-base',
            'side' => 'left',
            'indexLabel' => '05 · BODY & PENAHAN KOKOH',
            'indexLabel_en' => '05 · STURDY BODY & WEIGHTED BASE',
            'titleMain' => 'Body & penahan',
            'titleMain_en' => 'Solid column &',
            'titleAccent' => 'ekstra kokoh.',
            'titleAccent_en' => 'anchored base.',
            'lead' => 'Tiang baja berlapis chrome & kaki pemberat 5-jari',
            'lead_en' => 'A reinforced steel-chrome column & 5-spoke weighted base',
            'rest' => ' menopang keseluruhan bodi dengan stabil tanpa goyang di kecepatan tertinggi, dilengkapi pengunci ketinggian yang presisi.',
            'rest_en' => ' keep the entire body rock-solid and wobble-free at peak speed, complete with a precision telescoping height collar.',
            'stat' => 'Tiang Baja Chrome · Kaki Pemberat 5-Jari · Anti-Goyang',
            'stat_en' => 'Steel Chrome Pole · Weighted 5-Spoke Base · Anti-Wobble',
            'showMotorCard' => false,
        ],
    ];
@endphp

@pushOnce('head')
<link rel="preconnect" href="https://ajax.googleapis.com" crossorigin>
<link rel="modulepreload" href="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js" crossorigin>
<link rel="preload" href="{{ $fanModel }}" as="fetch" crossorigin fetchpriority="low">
<style>
    /* Clean 3D callout hotspots: model-viewer already centers slots at (-50%, -50%), so offset by ±(50% - 5px) to anchor the dot center directly onto the 3D surface point */
    model-viewer .fan-callout {
        display: inline-flex;
        align-items: center;
        gap: 0;
        border: 0;
        background: transparent;
        padding: 0;
        cursor: pointer;
        pointer-events: auto;
        opacity: 0;
        font-family: var(--font-sans);
        transform-origin: 5px 50%;
        transform: translate(calc(50% - 5px), 0) scale(0.92);
        transition: opacity 280ms ease, transform 280ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    model-viewer .fan-callout.is-visible[data-visible] {
        opacity: 1;
        transform: translate(calc(50% - 5px), 0) scale(1);
    }

    model-viewer .fan-callout.fan-callout--left {
        flex-direction: row-reverse;
        transform-origin: calc(100% - 5px) 50%;
        transform: translate(calc(-50% + 5px), 0) scale(0.92);
    }

    model-viewer .fan-callout.fan-callout--left.is-visible[data-visible] {
        opacity: 1;
        transform: translate(calc(-50% + 5px), 0) scale(1);
    }

    /* Elbow callout rising upward then flat horizontally so label sits cleanly above nearby parts */
    model-viewer .fan-callout.fan-callout--up {
        align-items: flex-start;
        transform-origin: 5px calc(100% - 5px);
        transform: translate(calc(50% - 5px), calc(-50% + 5px)) scale(0.92);
    }

    model-viewer .fan-callout.fan-callout--up.is-visible[data-visible] {
        opacity: 1;
        transform: translate(calc(50% - 5px), calc(-50% + 5px)) scale(1);
    }

    model-viewer .fan-callout.fan-callout--up .fan-callout-dot {
        align-self: flex-end;
    }

    model-viewer .fan-callout-elbow {
        width: 44px;
        height: 58px;
        margin-left: -4px;
        flex-shrink: 0;
        overflow: visible;
    }

    model-viewer .fan-callout:not([data-visible]) {
        opacity: 0 !important;
        pointer-events: none;
    }

    model-viewer .fan-callout-dot {
        width: 10px;
        height: 10px;
        flex-shrink: 0;
        border-radius: 9999px;
        border: 2px solid #ffffff;
        background: #0E8A80;
        box-shadow: 0 0 0 5px rgba(14, 138, 128, 0.22), 0 2px 8px rgba(0, 0, 0, 0.22);
    }

    .dark model-viewer .fan-callout-dot {
        border-color: #0B1215;
        background: #2DD4BF;
        box-shadow: 0 0 0 5px rgba(45, 212, 191, 0.22), 0 2px 10px rgba(0, 0, 0, 0.45);
    }

    model-viewer .fan-callout-stem {
        width: 24px;
        height: 1.5px;
        flex-shrink: 0;
        background: rgba(14, 138, 128, 0.65);
    }

    .dark model-viewer .fan-callout-stem {
        background: rgba(45, 212, 191, 0.65);
    }

    model-viewer .fan-callout-label {
        white-space: nowrap;
        border-radius: 9999px;
        border: 1px solid rgba(17, 36, 40, 0.14);
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        padding: 4px 11px;
        font-family: var(--font-mono);
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #112428;
        box-shadow: 0 8px 20px rgba(17, 36, 40, 0.12);
    }

    .dark model-viewer .fan-callout-label {
        border-color: rgba(45, 212, 191, 0.30);
        background: rgba(11, 24, 29, 0.90);
        color: #F5F5F7;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45);
    }

    /* Hide <model-viewer> default top loading hairline so entering the section stays completely clean */
    model-viewer::part(default-progress-bar) {
        display: none !important;
        opacity: 0 !important;
        height: 0 !important;
    }
</style>
@endPushOnce

<section
    id="penawaran"
    x-data="specialOffers(@js($angles), @js($sizes), @js($deadline), @js($whatsapp), @js($voucher), @js($stages))"
    @offers:gsap-update="handleGsapUpdate($event.detail)"
    @keydown.escape.window="closeModal()"
    aria-labelledby="special-offers-title"
    class="relative z-50 isolate overflow-x-clip bg-[#F8F8F6] text-[#112428] transition-colors duration-300 dark:bg-[#0B1215] dark:text-[#F5F5F7]"
>
    {{-- ======================================================================= --}}
    {{-- 1. CLEAN EDITORIAL HEADER (YUDINDO TYPOGRAPHY & CANVAS PARITY)          --}}
    {{-- ======================================================================= --}}
    <div class="relative z-10 mx-auto max-w-4xl px-6 pt-20 pb-8 text-center sm:pt-28 sm:pb-12">
        <p
            data-offers-header-item
            class="inline-flex items-center gap-2.5 font-mono text-[10.5px] font-semibold uppercase tracking-[0.24em] text-[#0E8A80] dark:text-[#2DD4BF] sm:text-[11px]"
        >
            <span data-offers-header-rule class="h-px w-6 origin-right bg-[#0E8A80]/45 dark:bg-[#2DD4BF]/45" aria-hidden="true"></span>
            <span class="relative inline-grid">
                <span class="invisible col-start-1 row-start-1 whitespace-nowrap" aria-hidden="true">
                    <span x-text="$store.prefs.t('offers.title1')">Special</span> <span x-text="$store.prefs.t('offers.title2')">Offers</span>
                </span>
                <span class="col-start-1 row-start-1 whitespace-nowrap" aria-label="Special Offers">
                    <span x-text="typedTitle1">Special</span><span x-show="typedTitleSpace" aria-hidden="true">&nbsp;</span><span x-text="typedTitle2">Offers</span>
                </span>
            </span>
            <span data-offers-header-rule class="h-px w-6 origin-left bg-[#0E8A80]/45 dark:bg-[#2DD4BF]/45" aria-hidden="true"></span>
        </p>

        <h2
            id="special-offers-title"
            class="mt-3.5 font-sans text-[42px] font-bold leading-[1.03] tracking-[-0.045em] text-[#112428] dark:text-[#F5F5F7] sm:mt-4 sm:text-[64px] lg:text-[80px]"
        >
            <span class="block overflow-hidden pb-1">
                <span data-offers-title-line class="block will-change-transform" x-text="$store.prefs.pick('Sains di balik', 'The science of')">Sains di balik</span>
            </span>
            <span class="block overflow-hidden pb-1.5">
                <span
                    data-offers-title-line
                    class="block font-serif text-[1.06em] font-normal italic tracking-[-0.02em] text-[#0E8A80] dark:text-[#2DD4BF] will-change-transform"
                    x-text="$store.prefs.pick('hembusan sejuk.', 'pure airflow.')"
                >hembusan sejuk.</span>
            </span>
        </h2>

        <p
            data-offers-header-item
            class="mx-auto mt-5 max-w-2xl font-sans text-[15px] font-normal leading-[1.65] tracking-[-0.01em] text-[#52696D] dark:text-slate-400 sm:mt-6 sm:text-[17.5px]"
            x-text="$store.prefs.pick('Ditenagai motor tembaga murni 90 watt, Krisbow Industrial Fan 16 inch menghadirkan arsitektur aliran udara presisi — gulir ke bawah untuk melihat bilah, bongkaran mesin 3D, kontrol kecepatan, hingga kaki pemberat kokoh.', 'Powered by a pure copper 90-watt motor, the Krisbow 16-inch Industrial Fan delivers precision airflow — scroll down to inspect the blades, live 3D motor teardown, speed panel, and weighted base.')"
        >
            Ditenagai motor tembaga murni 90 watt, Krisbow Industrial Fan 16 inch menghadirkan arsitektur aliran udara presisi — gulir ke bawah untuk melihat bilah, bongkaran mesin 3D, kontrol kecepatan, hingga kaki pemberat kokoh.
        </p>
    </div>

    {{-- ======================================================================= --}}
    {{-- 2. ULTRA-SMOOTH NATIVE STICKY + GSAP SCROLLTRIGGER 3D EXPLODED TRACK    --}}
    {{-- ======================================================================= --}}
    <div
        data-offers-gsap-track
        class="relative h-[420vh] sm:h-[470vh] lg:h-[520vh]"
    >
        <div class="sticky top-0 flex h-[100svh] w-full flex-col justify-between overflow-hidden px-4 pt-18 pb-4 sm:px-8 sm:pt-20 sm:pb-5">
            {{-- Concentric Architectural Studio Rings + Soft Radial Halo Behind 3D Model --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute left-1/2 top-1/2 flex h-[560px] w-[560px] -translate-x-1/2 -translate-y-1/2 items-center justify-center will-change-transform sm:h-[740px] sm:w-[740px]"
                :style="desktopStageTransform"
            >
                <div data-offers-halo class="absolute inset-0 rounded-full bg-[radial-gradient(circle,rgba(255,255,255,0.92)_0%,rgba(14,138,128,0.10)_44%,transparent_72%)] will-change-transform dark:bg-[radial-gradient(circle,rgba(45,212,191,0.18)_0%,rgba(14,138,128,0.08)_42%,transparent_72%)]"></div>
                <svg
                    data-offers-orbit-rings
                    viewBox="0 0 600 600"
                    fill="none"
                    class="h-full w-full opacity-60 will-change-transform dark:opacity-45"
                >
                    <g data-offers-orbit-outer style="transform-origin: 300px 300px;">
                        <circle cx="300" cy="300" r="180" stroke="#0E8A80" stroke-opacity="0.25" stroke-width="1.1" class="dark:stroke-[#2DD4BF]" />
                        <circle cx="300" cy="300" r="288" stroke="#112428" stroke-opacity="0.10" stroke-width="1" class="dark:stroke-white/15" />
                    </g>
                    <g data-offers-orbit-dash style="transform-origin: 300px 300px;">
                        <circle cx="300" cy="300" r="236" stroke="#0E8A80" stroke-opacity="0.20" stroke-width="1" stroke-dasharray="4 8" class="dark:stroke-[#2DD4BF]" />
                    </g>
                </svg>
            </div>

            {{-- EDGE-TO-EDGE UNCLIPPED FULL-SCREEN 3D MODEL VIEWER (BIGGER & 100% UNCROPPED) --}}
            <div
                class="pointer-events-auto absolute inset-0 z-10 flex items-center justify-center pt-10 pb-26 will-change-transform sm:pt-12 sm:pb-30 lg:py-4"
                :style="desktopStageTransform"
            >
                <div data-offers-stage-viewer class="relative flex h-full w-full items-center justify-center will-change-transform">
                    <div
                        x-show="!fanLoaded"
                        x-transition.opacity.duration.300ms
                        aria-hidden="true"
                        class="pointer-events-none absolute inset-0 flex items-center justify-center"
                    >
                        <span class="h-10 w-10 animate-spin rounded-full border-2 border-[#0E8A80]/20 border-t-[#0E8A80] dark:border-[#2DD4BF]/20 dark:border-t-[#2DD4BF]"></span>
                    </div>
                <model-viewer
                    x-ref="fanViewer"
                    src="{{ $fanModel }}"
                    loading="eager"
                    reveal="auto"
                    alt="Model 3D Krisbow Industrial Fan"
                    camera-controls
                    disable-zoom
                    disable-pan
                    touch-action="pan-y"
                    interaction-prompt="none"
                    interpolation-decay="65"
                    environment-image="neutral"
                    shadow-intensity="0.58"
                    shadow-softness="0.72"
                    exposure="1.12"
                    min-camera-orbit="auto auto 1.8m"
                    max-camera-orbit="auto auto 10m"
                    min-field-of-view="24deg"
                    max-field-of-view="50deg"
                    camera-orbit="0deg 81deg 3.78m"
                    camera-target="0m 0.98m -0.08m"
                    field-of-view="35deg"
                    @pointerdown="handleViewerPointerDown($event)"
                    @pointerup="handleViewerPointerUp($event)"
                    @pointercancel="viewerPointerDown = null"
                    @camera-change="syncCameraOrbit($event)"
                    @load="handleFanLoad()"
                    :class="fanLoaded ? 'opacity-100' : 'opacity-0'"
                    class="h-full w-full cursor-grab bg-transparent outline-none transition-opacity duration-500 ease-out active:cursor-grabbing"
                    style="--poster-color: transparent; --progress-bar-height: 0px; --progress-bar-color: transparent; --progress-mask: transparent;"
                >
                    <div slot="progress-bar" class="hidden" aria-hidden="true"></div>
                    {{-- 3D Callout 1: Bilah Aluminium (dot touches upper-left blade surface, label extends cleanly left) --}}
                    <button
                        type="button"
                        slot="hotspot-blades"
                        data-position="-0.20m 1.72m 0.06m"
                        data-normal="0m 0m 1m"
                        data-visibility-attribute="visible"
                        @click.stop="jumpToStage(1)"
                        :class="activeStageIndex === 1 ? 'is-visible' : ''"
                        class="fan-callout fan-callout--left"
                        aria-label="3 Bilah Aluminium 16 Inch"
                    >
                        <span class="fan-callout-dot"></span>
                        <span class="fan-callout-stem" aria-hidden="true"></span>
                        <span class="fan-callout-label" x-text="$store.prefs.pick('3 Bilah Aluminium 16&quot;', '3 Aluminum Blades 16&quot;')">3 Bilah Aluminium 16&quot;</span>
                    </button>

                    {{-- 3D Callout 2: Mesin Motor 90W (dot touches top of exposed motor, elbow line rises upward then flat horizontally above rear housing) --}}
                    <button
                        type="button"
                        slot="hotspot-motor"
                        data-position="0m 1.66m -0.12m"
                        data-normal="1m 0m 0m"
                        data-visibility-attribute="visible"
                        @click.stop="jumpToStage(2)"
                        :class="activeStageIndex === 2 ? 'is-visible' : ''"
                        class="fan-callout fan-callout--up"
                        aria-label="Mesin Motor Tembaga 90W"
                    >
                        <span class="fan-callout-dot !bg-amber-500"></span>
                        <svg viewBox="0 0 44 58" fill="none" class="fan-callout-elbow" aria-hidden="true">
                            <path
                                d="M 1 53 L 22 12 L 44 12"
                                stroke="rgba(245, 158, 11, 0.8)"
                                stroke-width="1.6"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        <span class="fan-callout-label" x-text="$store.prefs.pick('Mesin Motor 90W', '90W Copper Motor')">Mesin Motor 90W</span>
                    </button>

                    {{-- 3D Callout 3: Housing Belakang (dot touches exploded rear vent housing, label extends right) --}}
                    <button
                        type="button"
                        slot="hotspot-cap"
                        data-position="0m 1.56m -0.41m"
                        data-normal="1m 0m 0m"
                        data-visibility-attribute="visible"
                        @click.stop="jumpToStage(2)"
                        :class="activeStageIndex === 2 ? 'is-visible' : ''"
                        class="fan-callout"
                        aria-label="Penutup Motor Belakang"
                    >
                        <span class="fan-callout-dot"></span>
                        <span class="fan-callout-stem" aria-hidden="true"></span>
                        <span class="fan-callout-label" x-text="$store.prefs.pick('Housing Belakang', 'Rear Housing')">Housing Belakang</span>
                    </button>

                    {{-- 3D Callout 4: Panel 3 Kecepatan — dot touches left edge of kotak_kontrol, label extends left so tombol_1..3 stay 100% uncovered --}}
                    <button
                        type="button"
                        slot="hotspot-control"
                        data-position="-0.052m 1.10m -0.115m"
                        data-normal="-0.3m 0m 1m"
                        data-visibility-attribute="visible"
                        @click.stop="jumpToStage(3)"
                        :class="activeStageIndex === 3 ? 'is-visible' : ''"
                        class="fan-callout fan-callout--left"
                        aria-label="Panel 3 Kecepatan"
                    >
                        <span class="fan-callout-dot"></span>
                        <span class="fan-callout-stem" aria-hidden="true"></span>
                        <span class="fan-callout-label" x-text="$store.prefs.pick('Panel 3 Kecepatan', '3-Speed Panel')">Panel 3 Kecepatan</span>
                    </button>

                    {{-- 3D Callout 5A: Tiang Baja & Chrome (dot touches right edge of tiang_bawah, label extends right) --}}
                    <button
                        type="button"
                        slot="hotspot-pole"
                        data-position="0.024m 0.62m -0.15m"
                        data-normal="0m 0m 1m"
                        data-visibility-attribute="visible"
                        @click.stop="jumpToStage(4)"
                        :class="activeStageIndex === 4 ? 'is-visible' : ''"
                        class="fan-callout"
                        aria-label="Tiang Baja Chrome"
                    >
                        <span class="fan-callout-dot"></span>
                        <span class="fan-callout-stem" aria-hidden="true"></span>
                        <span class="fan-callout-label" x-text="$store.prefs.pick('Tiang Baja Chrome', 'Steel Chrome Pole')">Tiang Baja Chrome</span>
                    </button>

                    {{-- 3D Callout 5B: Kaki Pemberat 5-Jari (dot touches outer front-right rim of alas_cincin, label extends right) --}}
                    <button
                        type="button"
                        slot="hotspot-base"
                        data-position="0.34m 0.075m 0.01m"
                        data-normal="0m 0.5m 1m"
                        data-visibility-attribute="visible"
                        @click.stop="jumpToStage(4)"
                        :class="activeStageIndex === 4 ? 'is-visible' : ''"
                        class="fan-callout"
                        aria-label="Kaki Pemberat 5-Jari"
                    >
                        <span class="fan-callout-dot"></span>
                        <span class="fan-callout-stem" aria-hidden="true"></span>
                        <span class="fan-callout-label" x-text="$store.prefs.pick('Kaki Pemberat 5-Jari', 'Weighted 5-Spoke Base')">Kaki Pemberat 5-Jari</span>
                    </button>
                </model-viewer>
                </div>
            </div>

            {{-- Top Subtle Stage Header Bar --}}
            <div data-offers-stage-intro class="pointer-events-none relative z-30 mx-auto flex w-full max-w-6xl items-center justify-between text-[11px] font-medium text-[#52696D] dark:text-slate-400">
                <span class="font-sans font-semibold tracking-[-0.015em] text-[#112428] dark:text-white/90">
                    Krisbow Industrial Fan <span class="font-serif text-[13px] font-normal italic text-[#0E8A80] dark:text-[#2DD4BF]">16&quot;</span>
                </span>
                <div class="flex items-center gap-3">
                    <span
                        class="hidden font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0E8A80] dark:text-[#2DD4BF] sm:inline"
                        x-text="$store.prefs.pick(activeStage.indexLabel, activeStage.indexLabel_en)"
                    >
                        01 · TAMPILAN UTUH
                    </span>
                    <span
                        class="font-mono text-[11px] tabular-nums text-[#112428]/60 dark:text-white/55"
                        x-text="String(activeStageIndex + 1).padStart(2, '0') + ' / ' + String(stages.length).padStart(2, '0')"
                    >
                        01 / 05
                    </span>
                </div>
            </div>

            {{-- Floating Unboxed Two-Tone Editorial Copy (Alternating Left / Right on Desktop, Clean Strip on Mobile) --}}
            <div class="pointer-events-none relative z-20 mx-auto flex min-h-0 w-full max-w-6xl flex-1 flex-col justify-end lg:justify-center">
                {{-- DESKTOP: Pure Two-Tone Copy Alternating Left / Right with Yudindo Typography --}}
                <div class="relative hidden h-full w-full lg:block">
                    @foreach ($stages as $idx => $stage)
                        <div
                            data-offers-copy-desktop
                            data-stage-side="{{ $stage['side'] }}"
                            class="absolute top-1/2 w-[315px] -translate-y-1/2 will-change-transform xl:w-[350px] {{ $stage['side'] === 'left' ? 'left-0 xl:left-2' : 'right-0 xl:right-2' }}"
                            style="{{ $idx === 0 ? 'opacity: 1;' : 'opacity: 0; visibility: hidden;' }}"
                        >
                            <p
                                data-copy-part
                                class="mb-2.5 font-mono text-[10px] font-semibold uppercase tracking-[0.2em] text-[#0E8A80] dark:text-[#2DD4BF]"
                                x-text="$store.prefs.pick(@js($stage['indexLabel']), @js($stage['indexLabel_en']))"
                            >
                                {{ $stage['indexLabel'] }}
                            </p>
                            <h3 data-copy-part class="mb-3 font-sans text-[26px] font-bold leading-[1.1] tracking-[-0.035em] text-[#112428] dark:text-[#F5F5F7] xl:text-[31px]">
                                <span class="block" x-text="$store.prefs.pick(@js($stage['titleMain']), @js($stage['titleMain_en']))">{{ $stage['titleMain'] }}</span>
                                <span
                                    class="block font-serif text-[1.08em] font-normal italic tracking-[-0.015em] text-[#0E8A80] dark:text-[#2DD4BF]"
                                    x-text="$store.prefs.pick(@js($stage['titleAccent']), @js($stage['titleAccent_en']))"
                                >{{ $stage['titleAccent'] }}</span>
                            </h3>
                            <p data-copy-part class="font-sans text-[15px] font-normal leading-[1.6] tracking-[-0.01em] text-[#52696D] dark:text-slate-400 xl:text-[16px]">
                                <strong
                                    class="font-semibold text-[#112428] dark:text-[#F5F5F7]"
                                    x-text="$store.prefs.pick(@js($stage['lead']), @js($stage['lead_en']))"
                                >{{ $stage['lead'] }}</strong><span x-text="$store.prefs.pick(@js($stage['rest']), @js($stage['rest_en']))">{{ $stage['rest'] }}</span>
                            </p>

                            @if ($stage['showMotorCard'])
                                <div data-copy-part class="mt-4 flex items-center gap-3 rounded-2xl border border-[#112428]/10 bg-white/85 p-2.5 shadow-[0_8px_24px_rgba(17,36,40,0.06)] backdrop-blur-md dark:border-white/12 dark:bg-white/[0.06] dark:shadow-[0_12px_32px_rgba(0,0,0,0.35)]">
                                    <img
                                        src="{{ $motorXrayPreview }}"
                                        alt="Ilustrasi X-ray kumparan motor tembaga 90W"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-14 w-14 shrink-0 rounded-xl bg-[#F5F5F7] object-cover dark:bg-[#0D1E24]"
                                    >
                                    <div class="min-w-0">
                                        <p class="font-sans text-[11.5px] font-bold text-[#112428] dark:text-white" x-text="$store.prefs.pick('Inti Kumparan Tembaga 90W', '90W Pure Copper Winding')">Inti Kumparan Tembaga 90W</p>
                                        <p class="mt-0.5 font-sans text-[10.5px] leading-snug text-[#52696D] dark:text-slate-400" x-text="$store.prefs.pick('Dilengkapi thermal fuse anti-overheat & gear osilasi presisi.', 'Equipped with anti-overheat thermal fuse & precision oscillation gear.')">Dilengkapi thermal fuse anti-overheat &amp; gear osilasi presisi.</p>
                                    </div>
                                </div>
                            @endif

                            <p
                                data-copy-part
                                class="mt-4 border-t border-[#112428]/10 pt-3 font-mono text-[10.5px] font-medium tracking-[0.06em] text-[#112428]/70 dark:border-white/12 dark:text-white/65"
                                x-text="$store.prefs.pick(@js($stage['stat']), @js($stage['stat_en']))"
                            >
                                {{ $stage['stat'] }}
                            </p>
                        </div>
                    @endforeach
                </div>

                {{-- MOBILE / TABLET: Clean Frosted Bottom Editorial Caption --}}
                <div class="relative mb-2 h-[120px] w-full max-w-md self-center sm:h-[126px] lg:hidden">
                    @foreach ($stages as $idx => $stage)
                        <div
                            data-offers-copy-mobile
                            class="absolute inset-x-0 bottom-0 rounded-2xl border border-[#112428]/10 bg-white/88 px-4 py-3 text-left backdrop-blur-md dark:border-white/12 dark:bg-[#0D1A20]/88 will-change-transform"
                            style="{{ $idx === 0 ? 'opacity: 1;' : 'opacity: 0; visibility: hidden;' }}"
                        >
                            <p
                                class="mb-1 font-mono text-[9.5px] font-semibold uppercase tracking-[0.16em] text-[#0E8A80] dark:text-[#2DD4BF]"
                                x-text="$store.prefs.pick(@js($stage['indexLabel']), @js($stage['indexLabel_en']))"
                            >
                                {{ $stage['indexLabel'] }}
                            </p>
                            <p class="font-sans text-[13px] font-normal leading-[1.42] tracking-[-0.01em] text-[#52696D] dark:text-slate-300 sm:text-[14.5px]">
                                <strong
                                    class="font-semibold text-[#112428] dark:text-[#F5F5F7]"
                                    x-text="$store.prefs.pick(@js($stage['lead']), @js($stage['lead_en']))"
                                >{{ $stage['lead'] }}</strong><span x-text="$store.prefs.pick(@js($stage['rest']), @js($stage['rest_en']))">{{ $stage['rest'] }}</span>
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Clean Subtle GSAP Scroll Progress Line Only --}}
            <div class="pointer-events-none relative z-30 mx-auto flex w-full max-w-6xl items-center justify-center pb-1">
                <div class="h-[2.5px] w-40 overflow-hidden rounded-full bg-[#112428]/12 dark:bg-white/15 sm:w-56" aria-hidden="true">
                    <div
                        data-offers-progress-bar
                        class="h-full w-full origin-left rounded-full bg-[#0E8A80] dark:bg-[#2DD4BF]"
                        style="transform: scaleX(0.05);"
                    ></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ======================================================================= --}}
    {{-- 3. CLEAN CLOSING OFFER BAND (MATCHING WEBSITE CANVAS, MINIMALIST TIMER) --}}
    {{-- ======================================================================= --}}
    <div data-offers-closing class="relative z-10 mx-auto max-w-4xl px-6 pt-12 pb-24 text-center sm:pt-16 sm:pb-28">
        <div
            data-offers-closing-rule
            aria-hidden="true"
            class="mx-auto mb-10 h-px w-28 origin-center bg-gradient-to-r from-transparent via-[#0E8A80]/45 to-transparent dark:via-[#2DD4BF]/45"
        ></div>
        {{-- Minimalist Unboxed Editorial Countdown --}}
        <div
            data-offers-closing-item
            class="inline-flex flex-wrap items-center justify-center gap-x-3 gap-y-1.5"
            role="timer"
            aria-label="Sisa waktu penawaran spesial"
        >
            <span class="sr-only" x-text="countdownLabel"></span>
            <span class="inline-flex items-center gap-2 font-mono text-[10.5px] font-medium uppercase tracking-[0.2em] text-[#52696D] dark:text-slate-400">
                <span class="h-1.5 w-1.5 rounded-full bg-[#0E8A80] dark:bg-[#2DD4BF]" aria-hidden="true"></span>
                <span x-text="$store.prefs.pick('Berakhir dalam', 'Ends in')">Berakhir dalam</span>
            </span>

            <span class="hidden h-3 w-px bg-[#112428]/18 dark:bg-white/20 sm:inline-block" aria-hidden="true"></span>

            <div class="inline-flex items-baseline gap-2 font-mono text-[13px] font-semibold tracking-[0.04em] text-[#112428] tabular-nums dark:text-[#F5F5F7] sm:text-[14px]">
                <span><span x-text="pad(remaining.days)">02</span><span class="ml-0.5 text-[10px] font-medium text-[#52696D] dark:text-slate-400" x-text="$store.prefs.pick('h', 'd')">h</span></span>
                <span class="text-[#112428]/25 dark:text-white/25" aria-hidden="true">/</span>
                <span><span x-text="pad(remaining.hours)">14</span><span class="ml-0.5 text-[10px] font-medium text-[#52696D] dark:text-slate-400" x-text="$store.prefs.pick('j', 'h')">j</span></span>
                <span class="text-[#112428]/25 dark:text-white/25" aria-hidden="true">/</span>
                <span><span x-text="pad(remaining.minutes)">38</span><span class="ml-0.5 text-[10px] font-medium text-[#52696D] dark:text-slate-400">m</span></span>
                <span class="text-[#112428]/25 dark:text-white/25" aria-hidden="true">/</span>
                <span class="text-[#0E8A80] dark:text-[#2DD4BF]"><span x-text="pad(remaining.seconds)">00</span><span class="ml-0.5 text-[10px] font-medium opacity-80" x-text="$store.prefs.pick('d', 's')">d</span></span>
            </div>
        </div>

        <h3 data-offers-closing-item class="mt-5 font-sans text-[32px] font-bold leading-[1.06] tracking-[-0.04em] text-[#112428] dark:text-[#F5F5F7] sm:text-[48px]">
            Krisbow <span class="font-serif text-[1.08em] font-normal italic tracking-[-0.02em] text-[#0E8A80] dark:text-[#2DD4BF]">Industrial</span> Fan
        </h3>
        <p data-offers-closing-item class="mt-1 font-serif text-[21px] font-normal italic tracking-[-0.015em] text-[#0E8A80] dark:text-[#2DD4BF] sm:text-[26px]" x-text="$store.prefs.pick('Edisi Industrial 16 Inch · Motor Tembaga 90W', '16-Inch Industrial Edition · 90W Copper Motor')">
            Edisi Industrial 16 Inch · Motor Tembaga 90W
        </p>
        <p data-offers-closing-item class="mx-auto mt-2.5 max-w-xl font-sans text-sm font-normal leading-relaxed text-[#52696D] dark:text-slate-400 sm:text-[15.5px]" x-text="$store.prefs.t('offers.description')">
            Krisbow Industrial Fan 16 inch berbahan aluminium, Daya 90 watt, tegangan 220 volt.
        </p>

        <div data-offers-closing-item class="mt-6 flex items-baseline justify-center gap-3 tabular-nums">
            <span class="font-sans text-3xl font-bold tracking-[-0.03em] text-[#112428] dark:text-white sm:text-4xl">Rp 890.000</span>
            <span class="font-mono text-xs font-medium text-[#52696D]/70 line-through dark:text-slate-400/70 sm:text-sm">Rp 1.250.000</span>
        </div>

        <div data-offers-closing-item class="mt-7 flex flex-wrap items-center justify-center gap-3">
            <button
                type="button"
                @click="openModal()"
                class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-[#112428] px-7 py-3.5 font-sans text-xs font-semibold text-white shadow-[0_10px_24px_rgba(17,36,40,0.18)] transition-all duration-300 hover:bg-[#0E8A80] active:scale-95 dark:bg-white dark:text-[#112428] dark:hover:bg-[#2DD4BF] sm:text-[13.5px]"
            >
                <span x-text="$store.prefs.t('offers.claimOffer')">Klaim Penawaran Ini</span>
                <span aria-hidden="true">↗</span>
            </button>

            <button
                type="button"
                @click="copyVoucher()"
                class="cursor-pointer rounded-full border border-[#112428]/15 bg-white px-5 py-3.5 font-mono text-[11px] font-semibold uppercase tracking-[0.14em] text-[#112428] transition hover:border-[#0E8A80] hover:text-[#0E8A80] dark:border-white/20 dark:bg-white/[0.06] dark:text-white dark:hover:border-[#2DD4BF] dark:hover:text-[#2DD4BF]"
            >
                <span x-text="voucherCopied ? $store.prefs.t('offers.copied') : $store.prefs.t('offers.codePrefix') + voucher">KODE: YUDINDO25</span>
            </button>
        </div>

        <p data-offers-closing-item class="mt-8 font-mono text-[11px] tracking-[0.04em] text-[#52696D] dark:text-white/60" x-text="$store.prefs.t('offers.shippingNote')">
            📍 Denpasar &amp; Pengiriman Nasional
        </p>
    </div>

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
                class="relative max-h-[90vh] w-full max-w-5xl overflow-y-auto rounded-[32px] border border-[#112428]/10 bg-[#F8F8F6] p-6 text-[#112428] shadow-2xl dark:border-white/10 dark:bg-[#0B1215] dark:text-[#F4F4F1] sm:p-10"
            >
                <button
                    type="button"
                    x-ref="modalClose"
                    @click="closeModal()"
                    aria-label="Tutup detail penawaran"
                    class="absolute right-5 top-5 z-10 flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 bg-white text-[#112428] transition hover:bg-[#112428] hover:text-white dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1]"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>

                <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                    {{-- Kolom Kiri: Kotak Panggung 3D Produk + 4 Thumbnail Sudut Pandang. --}}
                    <div class="lg:col-span-6">
                        <div class="relative flex h-72 flex-col items-center justify-center rounded-3xl border border-[#112428]/10 bg-white p-4 dark:border-white/10 dark:bg-[#131E24] sm:h-80">
                            <span class="absolute left-4 top-4 z-10 rounded-full bg-[#E2F1EC] px-3 py-1 font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-[#0E8A80]" x-text="$store.prefs.t('offers.modalBadge')">
                                ★ Promo Eksklusif Bulan Ini
                            </span>

                            <button
                                type="button"
                                @click="toggleFan()"
                                :aria-pressed="fanOn ? 'true' : 'false'"
                                :aria-label="fanOn ? 'Matikan kipas 3D' : 'Hidupkan kipas 3D'"
                                :title="fanOn ? 'Matikan kipas' : 'Hidupkan kipas'"
                                :class="fanOn
                                    ? 'bg-[#112428] text-white border-[#112428] shadow-[0_6px_18px_rgba(17,36,40,0.24)] hover:bg-rose-600 hover:border-rose-600 dark:bg-[#0E8A80] dark:border-[#0E8A80] dark:hover:bg-rose-600 dark:hover:border-rose-600'
                                    : 'bg-[#F4F9F8] text-[#0E8A80] border-[#0E8A80]/30 hover:bg-[#0E8A80] hover:text-white hover:border-[#0E8A80] dark:bg-white/10 dark:text-[#2DD4BF] dark:border-[#2DD4BF]/30 dark:hover:bg-[#0E8A80] dark:hover:text-white'"
                                class="absolute bottom-3.5 right-3.5 z-10 inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border transition-all duration-200 active:scale-95"
                            >
                                {{-- Logo ON (Hidupkan kipas) --}}
                                <svg
                                    x-show="!fanOn"
                                    viewBox="0 0 24 24"
                                    class="h-[18px] w-[18px]"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.1"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="M12 2v10" />
                                    <path d="M18.4 6.6a9 9 0 1 1-12.77.04" />
                                </svg>

                                {{-- Logo OFF (Matikan kipas) --}}
                                <svg
                                    x-cloak
                                    x-show="fanOn"
                                    viewBox="0 0 24 24"
                                    class="h-[18px] w-[18px]"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.1"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="M18.36 6.64A9 9 0 0 1 20.77 15" />
                                    <path d="M6.16 6.16a9 9 0 1 0 12.68 12.68" />
                                    <path d="M12 2v4" />
                                    <path d="m2 2 20 20" />
                                </svg>

                                <span
                                    x-cloak
                                    x-show="fanOn"
                                    aria-hidden="true"
                                    class="absolute -right-0.5 -top-0.5 flex h-2.5 w-2.5"
                                >
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#2DD4BF] opacity-75"></span>
                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full border border-white bg-[#2DD4BF] dark:border-[#131E24]"></span>
                                </span>
                            </button>

                            <template x-if="modalOpen">
                                <model-viewer
                                    x-ref="modalFanViewer"
                                    id="special-offer-modal-fan-viewer"
                                    src="{{ $fanModel }}"
                                    loading="eager"
                                    reveal="auto"
                                    alt="Model 3D Krisbow Industrial Fan"
                                    camera-controls
                                    disable-zoom
                                    interaction-prompt="none"
                                    environment-image="neutral"
                                    shadow-intensity="0.58"
                                    shadow-softness="0.72"
                                    exposure="1.08"
                                    camera-orbit="0deg 78deg auto"
                                    camera-target="0m 0.98m -0.08m"
                                    @load="handleModalFanLoad()"
                                    :class="modalFanLoaded ? 'opacity-100' : 'opacity-0'"
                                    class="h-60 w-full cursor-grab bg-transparent outline-none transition-opacity duration-300 active:cursor-grabbing sm:h-68"
                                    style="--poster-color: transparent; --progress-bar-height: 0px; --progress-bar-color: transparent;"
                                >
                                    <div slot="progress-bar" class="hidden" aria-hidden="true"></div>
                                </model-viewer>
                            </template>
                        </div>

                        <div class="mt-3.5 grid grid-cols-4 gap-2.5">
                            <template x-for="(angle, index) in angles" :key="'thumb-' + angle.label">
                                <button
                                    type="button"
                                    @click="setAngle(angle.deg)"
                                    :class="activeAngleIndex === index
                                        ? 'border-[#112428] bg-white dark:border-[#2DD4BF] dark:bg-[#131E24] shadow-xs'
                                        : 'border-[#112428]/10 dark:border-white/10 bg-white/60 dark:bg-[#131E24]/60 opacity-85 hover:opacity-100'"
                                    class="flex cursor-pointer flex-col items-center gap-1.5 rounded-2xl border p-2 transition-all"
                                >
                                    <div class="relative flex h-14 w-full items-center justify-center overflow-hidden rounded-xl bg-[#F4F7F6] dark:bg-[#0D1A20]">
                                        <template x-if="modalOpen && modalThumbsReady">
                                            <model-viewer
                                                src="{{ $fanModel }}"
                                                loading="eager"
                                                reveal="auto"
                                                :alt="angle.label"
                                                :camera-orbit="`${angle.deg}deg 78deg 4.15m`"
                                                camera-target="0m 0.98m -0.08m"
                                                field-of-view="34deg"
                                                disable-zoom
                                                disable-pan
                                                interaction-prompt="none"
                                                environment-image="neutral"
                                                exposure="1.12"
                                                shadow-intensity="0"
                                                class="pointer-events-none h-14 w-full bg-transparent"
                                                style="--poster-color: transparent; --progress-bar-height: 0px; --progress-bar-color: transparent;"
                                            >
                                                <div slot="progress-bar" class="hidden" aria-hidden="true"></div>
                                            </model-viewer>
                                        </template>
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
                            KRISBOW INDUSTRIAL FAN
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('offers.modalDesc')">
                            Kipas berdiri 3 bilah aerodinamis dengan 3 tingkat kecepatan, osilasi merata, rangka jaring kokoh, dan garansi motor resmi.
                        </p>

                        <div class="mt-5 flex items-baseline gap-3 tabular-nums">
                            <span class="text-3xl font-extrabold text-[#112428] dark:text-[#F4F4F1]" x-text="formatRupiah(selectedSize.promoPrice)"></span>
                            <span class="text-sm font-medium text-[#5C6F73]/70 line-through dark:text-slate-400/70" x-text="formatRupiah(selectedSize.normalPrice)"></span>
                        </div>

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

                        <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                            <button
                                type="button"
                                @click="checkoutSpecialOffer()"
                                class="inline-flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-full bg-[#112428] px-6 py-3.5 text-xs font-semibold text-white transition hover:bg-[#0E8A80]"
                            >
                                <span x-text="$store.prefs.pick('Checkout', 'Checkout')">Checkout</span>
                                <span aria-hidden="true">↗</span>
                            </button>

                            <a
                                href="{{ route('products.show', ['slug' => 'krisbow-industrial-fan']) }}"
                                @click="closeModal()"
                                class="inline-flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-full border border-[#112428]/20 bg-white px-6 py-3.5 text-xs font-semibold text-[#112428] transition hover:border-[#0E8A80] hover:text-[#0E8A80] dark:bg-[#131E24] dark:text-[#F4F4F1]"
                            >
                                <span x-text="$store.prefs.pick('Lihat Detail Produk', 'View Product Details')">Lihat Detail Produk</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>

                        <div class="mt-6 space-y-2 border-t border-[#112428]/10 pt-5 text-xs text-[#5C6F73] dark:border-white/10 dark:text-slate-400">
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
            if (customElements.get('model-viewer')) {
                const mvCtor = customElements.get('model-viewer');
                if (mvCtor && typeof mvCtor.minimumRenderScale === 'number') {
                    mvCtor.minimumRenderScale = 0.75;
                }

                return;
            }
            if (window.__yudindoModelViewerLoading) {
                return;
            }
            window.__yudindoModelViewerLoading = true;
            const script = document.createElement('script');
            script.type = 'module';
            script.crossOrigin = 'anonymous';
            script.src = 'https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js';
            document.head.appendChild(script);

            customElements.whenDefined('model-viewer').then(() => {
                const mvCtor = customElements.get('model-viewer');
                if (mvCtor && typeof mvCtor.minimumRenderScale === 'number') {
                    mvCtor.minimumRenderScale = 0.75;
                }
            }).catch(() => {});
        };

        const specialOffersFanRigs = new WeakMap();

        const EXPLODE_Z_OFFSETS = {
            // kipas-krisbow.glb (local Z offsets in meters inside kepala / bilah_putar)
            logo_krisbow: 0.56,
            lencana: 0.54,
            pelindung_depan: 0.42,
            bingkai_depan: 0.36,
            sabuk_bingkai: 0.34,
            klip0: 0.34,
            klip1: 0.34,
            klip2: 0.34,
            klip3: 0.34,
            mur_bilah: 0.07,
            pelindung_belakang: 0.08,
            bingkai_belakang: 0.08,
            ventilasi0: -0.22,
            ventilasi1: -0.22,
            ventilasi2: -0.22,
            ventilasi3: -0.22,
            ventilasi4: -0.22,
            ventilasi5: -0.22,
            tombol_geleng: -0.20,
            // Legacy fallback
            rim_front: 0.46,
            guard_wires: 0.30,
            hub_logo: 0.24,
            hub: 0.17,
            blade0: 0.17,
            blade1: 0.17,
            blade2: 0.17,
            rim_rear: -0.07,
            motor_cap: -0.44,
        };

        const fanRigsFor = (component) => {
            if (! specialOffersFanRigs.has(component.$el)) {
                specialOffersFanRigs.set(component.$el, []);
            }

            return specialOffersFanRigs.get(component.$el);
        };

        const applyFanRigState = (rig, theta, explodeAmount) => {
            const sin = Math.sin(theta);
            const cos = Math.cos(theta);
            const { x: pivotX, y: pivotY } = rig.pivot;
            const exp = Math.max(0, Math.min(1, Number(explodeAmount) || 0));

            if (rig.rotorGroup) {
                rig.rotorGroup.obj.rotation.z = -theta;
                rig.rotorGroup.obj.position.z = rig.rotorGroup.baseZ + (rig.rotorGroup.zOffset * exp);
            }

            for (const entry of rig.parts) {
                const { mesh, base, zOffset, isBlade } = entry;
                if (isBlade && ! rig.rotorGroup) {
                    mesh.rotation.z = theta;
                    mesh.position.x = base.x + (pivotX - (pivotX * cos - pivotY * sin));
                    mesh.position.y = base.y + (pivotY - (pivotX * sin + pivotY * cos));
                }
                if (zOffset !== 0) {
                    mesh.position.z = base.z + (zOffset * exp);
                }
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

        const registerSpecialOffers = () => {
            Alpine.data('specialOffers', (angles = [], sizes = [], deadline = null, whatsapp = '6282115668611', voucher = 'YUDINDO25', stages = []) => ({
                angles,
                sizes,
                deadline,
                whatsapp,
                voucher,
                stages,
                activeStageIndex: 0,
                rotationDeg: 0,
                liveDeg: 0,
                activeSize: 0,
                modalOpen: false,
                voucherCopied: false,
                copiedTimeout: null,
                intervalId: null,
                lastFocused: null,
                remaining: { days: 2, hours: 14, minutes: 38, seconds: 0 },
                fanOn: false,
                fanLoaded: false,
                modalFanLoaded: false,
                modalThumbsReady: false,
                modalThumbsTimer: null,
                idlePreloadHandle: null,
                lastOrbitStr: '',
                lastTargetStr: '',
                lastFovStr: '',
                lastAppliedExplode: -1,
                userToggledFan: false,
                fanAngle: 0,
                fanVelocity: 0,
                fanRaf: null,
                fanLast: 0,
                explodeFactor: 0,
                manualOverride: false,
                viewerPointerDown: null,
                ignoreManualUntil: 0,
                stageOffsetX: 12,
                isDesktopViewport: false,
                lastPose: { theta: 0, phi: 81, radius: 3.78, tx: 0, ty: 0.98, tz: -0.08, fov: 35, explode: 0, offsetX: 12 },
                typedTitle1: 'Special',
                typedTitle2: 'Offers',
                typedTitleSpace: true,
                typeTitleTimer: null,
                sectionObserver: null,
                isSectionVisible: false,
                prefersReducedMotion: false,
                resizeHandler: null,

                init() {
                    this.prefersReducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches === true;
                    this.isDesktopViewport = window.innerWidth >= 1024;
                    this.tick();
                    this.intervalId = window.setInterval(() => {
                        if (! document.hidden) {
                            this.tick();
                        }
                    }, 1000);
                    this.$watch('$store.prefs.lang', () => {
                        if (this.isSectionVisible) {
                            this.startTitleTyping();
                        }
                    });

                    this.resizeHandler = () => {
                        this.isDesktopViewport = window.innerWidth >= 1024;
                        this.applyPoseToViewer(this.lastPose);
                    };
                    window.addEventListener('resize', this.resizeHandler, { passive: true });

                    // Warm up <model-viewer> & GLB during browser idle time after initial Hero paint
                    this.$nextTick(() => {
                        if (this.$refs.fanViewer?.loaded) {
                            this.handleFanLoad();
                        }
                    });

                    if ('requestIdleCallback' in window) {
                        this.idlePreloadHandle = window.requestIdleCallback(() => {
                            ensureSpecialOffersModelViewer();
                        }, { timeout: 1200 });
                    } else {
                        this.idlePreloadHandle = window.setTimeout(() => {
                            ensureSpecialOffersModelViewer();
                        }, 650);
                    }

                    if ('IntersectionObserver' in window) {
                        this.sectionObserver = new IntersectionObserver((entries) => {
                            const visible = entries.some((entry) => entry.isIntersecting);
                            this.isSectionVisible = visible;

                            if (visible) {
                                ensureSpecialOffersModelViewer();
                                if (! this.typeTitleTimer) {
                                    this.startTitleTyping();
                                }
                                if ((this.shouldSpinFan() || this.fanVelocity > 0) && ! this.fanRaf) {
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
                        }, { rootMargin: '1600px 0px' });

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

                    if (this.idlePreloadHandle) {
                        if ('cancelIdleCallback' in window) {
                            window.cancelIdleCallback(this.idlePreloadHandle);
                        } else {
                            window.clearTimeout(this.idlePreloadHandle);
                        }
                        this.idlePreloadHandle = null;
                    }

                    if (this.modalThumbsTimer) {
                        window.clearTimeout(this.modalThumbsTimer);
                        this.modalThumbsTimer = null;
                    }

                    if (this.resizeHandler) {
                        window.removeEventListener('resize', this.resizeHandler);
                    }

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

                get activeStage() {
                    return this.stages[this.activeStageIndex] ?? this.stages[0] ?? {
                        key: 'full',
                        indexLabel: '01 · TAMPILAN UTUH',
                        indexLabel_en: '01 · FULL SILHOUETTE',
                    };
                },

                get desktopStageTransform() {
                    if (! this.isDesktopViewport) {
                        return 'transform: translate3d(0, 0, 0);';
                    }

                    return `transform: translate3d(${Number(this.stageOffsetX || 0).toFixed(2)}%, 0, 0);`;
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
                    const message = `Halo Yudindo Elektrik, saya ingin klaim promo Krisbow Industrial Fan (${size.label}) seharga ${this.formatRupiah(size.promoPrice)} dengan kode ${this.voucher}.`;

                    return `https://wa.me/${this.whatsapp}?text=${encodeURIComponent(message)}`;
                },

                shouldSpinFan() {
                    if (this.fanOn) {
                        return true;
                    }

                    return ! this.userToggledFan && this.activeStageIndex === 1;
                },

                handleGsapUpdate(detail) {
                    if (! detail || ! detail.pose) {
                        return;
                    }

                    const prevStage = this.activeStageIndex;
                    this.activeStageIndex = Number(detail.activeIndex ?? 0);
                    this.manualOverride = false;
                    this.lastPose = detail.pose;

                    if (prevStage !== this.activeStageIndex && this.shouldSpinFan() && ! this.fanRaf) {
                        this.fanLast = performance.now();
                        this.fanRaf = window.requestAnimationFrame((time) => this.fanTick(time));
                    }

                    this.applyPoseToViewer(detail.pose);
                },

                applyPoseToViewer(pose) {
                    if (! pose) {
                        return;
                    }

                    this.stageOffsetX = this.isDesktopViewport ? Number(pose.offsetX ?? 0) : 0;
                    const nextExplode = Number(pose.explode ?? 0);
                    this.explodeFactor = nextExplode;

                    if (Math.abs(nextExplode - this.lastAppliedExplode) > 0.0004) {
                        this.lastAppliedExplode = nextExplode;
                        const rigs = fanRigsFor(this);
                        for (const rig of rigs) {
                            if (rig.viewer?.id === 'special-offer-modal-fan-viewer') {
                                continue;
                            }
                            applyFanRigState(rig, this.fanAngle, this.explodeFactor);
                            renderFanRig(rig);
                        }
                    }

                    if (this.manualOverride) {
                        return;
                    }

                    const theta = Number(pose.theta ?? 0);
                    const phi = Number(pose.phi ?? 81);
                    const mobileBoost = this.isDesktopViewport ? 0 : 0.62;
                    const radius = Number(pose.radius ?? 3.78) + mobileBoost;
                    const tx = Number(pose.tx ?? 0);
                    const ty = Number(pose.ty ?? 0.99);
                    const tz = Number(pose.tz ?? 0);
                    const fov = Number(pose.fov ?? 35);

                    this.rotationDeg = Math.round(theta);
                    this.liveDeg = ((Math.round(theta) % 360) + 360) % 360;

                    const viewer = this.resolveFanViewer('fanViewer');
                    if (viewer) {
                        const orbitStr = `${theta.toFixed(2)}deg ${phi.toFixed(2)}deg ${radius.toFixed(3)}m`;
                        const targetStr = `${tx.toFixed(3)}m ${ty.toFixed(3)}m ${tz.toFixed(3)}m`;
                        const fovStr = `${fov.toFixed(2)}deg`;

                        if (orbitStr !== this.lastOrbitStr) {
                            this.lastOrbitStr = orbitStr;
                            viewer.cameraOrbit = orbitStr;
                        }
                        if (targetStr !== this.lastTargetStr) {
                            this.lastTargetStr = targetStr;
                            viewer.cameraTarget = targetStr;
                        }
                        if (fovStr !== this.lastFovStr) {
                            this.lastFovStr = fovStr;
                            viewer.fieldOfView = fovStr;
                        }
                    }
                },

                jumpToStage(index) {
                    this.manualOverride = false;
                    if (typeof window.__yudindoJumpOffersStage === 'function') {
                        window.__yudindoJumpOffersStage(index);
                    }
                },

                setAngle(deg) {
                    this.manualOverride = true;
                    this.rotationDeg = deg;
                    this.liveDeg = ((Math.round(deg) % 360) + 360) % 360;

                    const modalViewer = this.resolveFanViewer('modalFanViewer');
                    if (modalViewer) {
                        modalViewer.cameraOrbit = `${this.rotationDeg}deg 78deg auto`;
                    }
                },

                handleViewerPointerDown(event) {
                    if (event.pointerType === 'mouse' && event.button !== 0) {
                        return;
                    }

                    if (event.target?.closest?.('button')) {
                        this.viewerPointerDown = null;

                        return;
                    }

                    this.viewerPointerDown = {
                        x: event.clientX,
                        y: event.clientY,
                        time: performance.now(),
                    };
                },

                handleViewerPointerUp(event) {
                    if (! this.viewerPointerDown) {
                        return;
                    }

                    const down = this.viewerPointerDown;
                    this.viewerPointerDown = null;

                    if (event.target?.closest?.('button')) {
                        return;
                    }

                    const distance = Math.hypot(event.clientX - down.x, event.clientY - down.y);
                    const elapsed = performance.now() - down.time;

                    if (distance <= 8 && elapsed <= 400) {
                        this.resetFanCamera();
                    }
                },

                resetFanCamera() {
                    this.manualOverride = false;
                    this.ignoreManualUntil = performance.now() + 250;
                    this.lastOrbitStr = '';
                    this.lastTargetStr = '';
                    this.lastFovStr = '';

                    const viewer = this.resolveFanViewer('fanViewer');
                    if (! viewer) {
                        return;
                    }

                    if (typeof viewer.getCameraOrbit === 'function') {
                        const current = viewer.getCameraOrbit();
                        const curTheta = (current.theta * 180) / Math.PI;
                        const curPhi = (current.phi * 180) / Math.PI;
                        viewer.cameraOrbit = `${curTheta.toFixed(2)}deg ${curPhi.toFixed(2)}deg ${current.radius.toFixed(3)}m`;
                    }

                    if (typeof viewer.getCameraTarget === 'function') {
                        const curTarget = viewer.getCameraTarget();
                        viewer.cameraTarget = `${curTarget.x.toFixed(3)}m ${curTarget.y.toFixed(3)}m ${curTarget.z.toFixed(3)}m`;
                    }

                    window.requestAnimationFrame(() => {
                        this.manualOverride = false;
                        this.applyPoseToViewer(this.lastPose);
                    });
                },

                syncCameraOrbit(event) {
                    if (event.detail?.source !== 'user-interaction' || performance.now() < this.ignoreManualUntil) {
                        return;
                    }

                    this.manualOverride = true;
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
                    this.fanLoaded = true;
                    this.lastOrbitStr = '';
                    this.lastTargetStr = '';
                    this.lastFovStr = '';
                    this.lastAppliedExplode = -1;
                    this.attachFanRig('fanViewer');
                    this.applyPoseToViewer(this.lastPose);
                },

                handleModalFanLoad() {
                    this.modalFanLoaded = true;
                    this.attachFanRig('modalFanViewer');
                },

                resolveFanViewer(refName) {
                    if (this.$refs[refName]) {
                        return this.$refs[refName];
                    }

                    return refName === 'modalFanViewer'
                        ? document.getElementById('special-offer-modal-fan-viewer')
                        : null;
                },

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

                    const bladeNames = ['blade0', 'blade1', 'blade2', 'bilah0', 'bilah1', 'bilah2'];
                    const parts = [];
                    let rotorGroup = null;

                    for (const node of hierarchy) {
                        if (! node || ! node.mesh) {
                            continue;
                        }

                        if (! rotorGroup && (node.name === 'bilah0' || node.name === 'tutup_bilah')) {
                            let cursor = node.mesh.parent;
                            while (cursor && cursor.name !== 'bilah_putar') {
                                cursor = cursor.parent;
                            }
                            if (cursor && cursor.name === 'bilah_putar') {
                                rotorGroup = {
                                    obj: cursor,
                                    baseZ: cursor.position.z,
                                    zOffset: 0.22,
                                };
                            }
                        }

                        const isBlade = bladeNames.includes(node.name);
                        const zOffset = EXPLODE_Z_OFFSETS[node.name] ?? 0;

                        if (! isBlade && zOffset === 0) {
                            continue;
                        }

                        parts.push({
                            name: node.name,
                            mesh: node.mesh,
                            base: {
                                x: node.mesh.position.x,
                                y: node.mesh.position.y,
                                z: node.mesh.position.z,
                            },
                            zOffset,
                            isBlade,
                        });
                    }

                    if (parts.length === 0 && ! rotorGroup) {
                        return;
                    }

                    const pivot = { x: 0, y: 1.58 };
                    const hub = hierarchy.find((node) => node && (node.name === 'hub' || node.name === 'tutup_bilah') && node.mesh?.geometry);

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
                        parts,
                        rotorGroup,
                        pivot,
                        scene: sceneSymbol ? viewer[sceneSymbol] : null,
                    };

                    const rigs = fanRigsFor(this);
                    const existingIndex = rigs.findIndex((item) => item.viewer === viewer);

                    if (existingIndex !== -1) {
                        rigs.splice(existingIndex, 1);
                    }

                    rigs.push(rig);

                    const exp = viewer.id === 'special-offer-modal-fan-viewer' ? 0 : this.explodeFactor;
                    applyFanRigState(rig, this.fanAngle, exp);
                    renderFanRig(rig);
                },

                toggleFan() {
                    this.userToggledFan = true;
                    this.fanOn = ! this.fanOn;

                    if (this.fanOn) {
                        this.syncFanRigs();
                    }

                    if (! this.fanRaf) {
                        this.fanLast = performance.now();
                        this.fanRaf = window.requestAnimationFrame((time) => this.fanTick(time));
                    }
                },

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

                fanTick(time) {
                    this.fanRaf = null;

                    if (document.hidden || (! this.isSectionVisible && ! this.modalOpen)) {
                        return;
                    }

                    const elapsed = Math.max(0, (time - (this.fanLast || time)) / 1000);
                    const delta = Math.min(0.1, elapsed);
                    this.fanLast = time;

                    const spinning = this.shouldSpinFan();
                    const targetSpeed = this.fanOn
                        ? (this.prefersReducedMotion ? 5 : 14)
                        : (spinning ? (this.prefersReducedMotion ? 2.5 : 8) : 0);

                    if (spinning) {
                        this.fanVelocity += (targetSpeed - this.fanVelocity) * (1 - Math.exp(-7 * delta));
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

                            applyFanRigState(rig, this.fanAngle, isModalRig ? 0 : this.explodeFactor);
                            renderFanRig(rig);
                        }
                    }

                    if (spinning || this.fanVelocity > 0) {
                        this.fanRaf = window.requestAnimationFrame((nextTime) => this.fanTick(nextTime));
                    }
                },

                openModal() {
                    ensureSpecialOffersModelViewer();
                    this.lastFocused = document.activeElement;
                    this.modalFanLoaded = false;
                    this.modalThumbsReady = false;
                    this.modalOpen = true;
                    document.documentElement.classList.add('overflow-hidden');
                    window.lenis?.stop();

                    if (this.modalThumbsTimer) {
                        window.clearTimeout(this.modalThumbsTimer);
                    }
                    this.modalThumbsTimer = window.setTimeout(() => {
                        if (this.modalOpen) {
                            this.modalThumbsReady = true;
                        }
                    }, 120);

                    this.$nextTick(() => {
                        const modalViewer = this.resolveFanViewer('modalFanViewer');

                        if (modalViewer) {
                            modalViewer.cameraOrbit = `${this.rotationDeg}deg 78deg auto`;
                            if (modalViewer.loaded) {
                                this.handleModalFanLoad();
                            } else {
                                this.attachFanRig('modalFanViewer');
                            }
                        }

                        this.$refs.modalClose?.focus();
                    });
                },

                closeModal() {
                    if (! this.modalOpen) {
                        return;
                    }

                    if (this.modalThumbsTimer) {
                        window.clearTimeout(this.modalThumbsTimer);
                        this.modalThumbsTimer = null;
                    }
                    this.modalThumbsReady = false;
                    this.modalOpen = false;
                    document.documentElement.classList.remove('overflow-hidden');
                    window.lenis?.start();

                    this.$nextTick(() => this.lastFocused?.focus?.({ preventScroll: true }));
                },

                checkoutSpecialOffer() {
                    const size = this.selectedSize;
                    const item = {
                        id: 19,
                        sku: 'YUD-FAN-019',
                        slug: 'krisbow-industrial-fan',
                        name: `Krisbow Industrial Fan (${size.label})`,
                        variant: size.label,
                        price: Number(size.promoPrice) || 890000,
                        qty: 1,
                        image: @js($fanPoster),
                        withInstallation: true,
                        whatsappOnly: true,
                    };

                    try {
                        window.sessionStorage.setItem('yudindo_checkout_items', JSON.stringify([item]));
                    } catch {
                        // Ignore storage restrictions.
                    }

                    this.closeModal();
                    window.location.href = @js(route('checkout.index'));
                },

                askGeminiAi() {
                    const size = this.selectedSize;
                    const message = `Saya tertarik dengan promo Krisbow Industrial Fan (${size.label}) seharga ${this.formatRupiah(size.promoPrice)}. Apakah cocok untuk ruangan saya?`;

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
                        seconds: Math.floor(distance / 1000) % 60,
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
