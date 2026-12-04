@props([
    'deadline' => now()->addDays(2)->addHours(14)->addMinutes(38)->toIso8601String(),
    'whatsapp' => config('yudindo.brand.whatsapp', '6281234567890'),
    'voucher' => 'YUDINDO25',
])

@php
    $acImage = 'data:image/svg+xml;utf8,' . rawurlencode(<<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 420 300" fill="none">
  <defs>
    <linearGradient id="ac-light-shell" x1="210" y1="58" x2="210" y2="188" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFFFFF"/>
      <stop offset="0.7" stop-color="#F1F5F4"/>
      <stop offset="1" stop-color="#D7E2E0"/>
    </linearGradient>
    <linearGradient id="ac-light-vent" x1="210" y1="158" x2="210" y2="180" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#112428"/>
      <stop offset="1" stop-color="#223F46"/>
    </linearGradient>
  </defs>
  <rect x="28" y="58" width="364" height="130" rx="26" fill="url(#ac-light-shell)" stroke="#FFFFFF" stroke-opacity="0.55" stroke-width="2"/>
  <path d="M28 134H392" stroke="#112428" stroke-opacity="0.08" stroke-width="1.5"/>
  <rect x="58" y="88" width="112" height="8" rx="4" fill="#112428" fill-opacity="0.14"/>
  <rect x="308" y="84" width="52" height="18" rx="9" fill="#112428" fill-opacity="0.08"/>
  <circle cx="348" cy="93" r="4" fill="#0E8A80"/>
  <text x="316" y="96.5" fill="#112428" font-family="monospace" font-size="9.5" font-weight="bold">21°C</text>
  <rect x="50" y="158" width="320" height="20" rx="10" fill="url(#ac-light-vent)"/>
  <path d="M64 168H356" stroke="#2DD4BF" stroke-opacity="0.65" stroke-width="2.5" stroke-linecap="round"/>
  <path d="M108 202C98 220 116 234 104 254" stroke="#2DD4BF" stroke-opacity="0.5" stroke-width="3" stroke-linecap="round"/>
  <path d="M210 202C200 222 218 238 206 260" stroke="#2DD4BF" stroke-opacity="0.65" stroke-width="3" stroke-linecap="round"/>
  <path d="M312 202C302 220 320 234 308 254" stroke="#2DD4BF" stroke-opacity="0.5" stroke-width="3" stroke-linecap="round"/>
</svg>
SVG);

    $tvImage = 'data:image/svg+xml;utf8,' . rawurlencode(<<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 420 300" fill="none">
  <defs>
    <linearGradient id="tv-light-screen" x1="48" y1="36" x2="372" y2="226" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#0C242B"/>
      <stop offset="0.55" stop-color="#112428"/>
      <stop offset="1" stop-color="#0E8A80"/>
    </linearGradient>
    <linearGradient id="tv-light-accent" x1="210" y1="54" x2="210" y2="214" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#2DD4BF" stop-opacity="0.38"/>
      <stop offset="1" stop-color="#0E8A80" stop-opacity="0.04"/>
    </linearGradient>
  </defs>
  <rect x="36" y="34" width="348" height="200" rx="16" fill="#182C32" stroke="#FFFFFF" stroke-opacity="0.28" stroke-width="2"/>
  <rect x="46" y="44" width="328" height="180" rx="10" fill="url(#tv-light-screen)"/>
  <circle cx="264" cy="126" r="76" fill="url(#tv-light-accent)"/>
  <path d="M46 184C116 132 178 164 242 118C296 78 336 96 374 74V224H46V184Z" fill="#2DD4BF" fill-opacity="0.18"/>
  <rect x="194" y="234" width="32" height="24" fill="#94A3B8"/>
  <rect x="136" y="258" width="148" height="10" rx="5" fill="#CBD5E1"/>
  <circle cx="210" cy="229" r="3" fill="#2DD4BF"/>
</svg>
SVG);

    $audioImage = 'data:image/svg+xml;utf8,' . rawurlencode(<<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 420 300" fill="none">
  <defs>
    <linearGradient id="audio-light-body" x1="210" y1="34" x2="210" y2="254" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#27272A"/>
      <stop offset="1" stop-color="#09090B"/>
    </linearGradient>
  </defs>
  <rect x="128" y="34" width="164" height="222" rx="32" fill="url(#audio-light-body)" stroke="#FFFFFF" stroke-opacity="0.28" stroke-width="2"/>
  <circle cx="210" cy="102" r="26" fill="#18181B" stroke="#FCA5A5" stroke-opacity="0.7" stroke-width="2.5"/>
  <circle cx="210" cy="102" r="9" fill="#EF4444"/>
  <circle cx="210" cy="186" r="48" fill="#18181B" stroke="#FFFFFF" stroke-opacity="0.2" stroke-width="2.5"/>
  <circle cx="210" cy="186" r="28" stroke="#FCA5A5" stroke-opacity="0.45" stroke-width="2"/>
  <circle cx="210" cy="186" r="11" fill="#09090B" stroke="#EF4444" stroke-width="2.5"/>
  <rect x="180" y="256" width="60" height="7" rx="3.5" fill="#E2E8F0"/>
  <path d="M88 122C72 138 72 166 88 182" stroke="#FCA5A5" stroke-opacity="0.65" stroke-width="3" stroke-linecap="round"/>
  <path d="M332 122C348 138 348 166 332 182" stroke="#FCA5A5" stroke-opacity="0.65" stroke-width="3" stroke-linecap="round"/>
</svg>
SVG);

    $offers = [
        [
            'name' => 'AC Inverter Series X1',
            'titleLine1' => 'AC INVERTER',
            'titleLine2' => 'SERIES X1',
            'watermark' => 'INVERTER',
            'tagline' => 'Sejuk lebih cepat. Hemat daya hingga 45%.',
            'promoPrice' => 4350000,
            'normalPrice' => 5490000,
            'promoFormatted' => 'Rp 4.350.000',
            'normalFormatted' => 'Rp 5.490.000',
            'bgClass' => 'bg-gradient-to-br from-[#17191C] via-[#0B0D10] to-[#050608]',
            'image' => $acImage,
            'alt' => 'Unit AC Inverter Series X1 Yudindo Elektrik',
        ],
        [
            'name' => 'Smart TV OLED 4K',
            'titleLine1' => 'SMART TV',
            'titleLine2' => 'OLED 4K',
            'watermark' => 'OLED 4K',
            'tagline' => 'Hitam pekat sinematik. Bracket rapi tanpa kabel.',
            'promoPrice' => 8490000,
            'normalPrice' => 10290000,
            'promoFormatted' => 'Rp 8.490.000',
            'normalFormatted' => 'Rp 10.290.000',
            'bgClass' => 'bg-gradient-to-br from-[#5A6068] via-[#3E434A] to-[#262A2F]',
            'image' => $tvImage,
            'alt' => 'Smart TV OLED 4K Yudindo Elektrik',
        ],
        [
            'name' => 'Home Audio Pro Set',
            'titleLine1' => 'HOME AUDIO',
            'titleLine2' => 'PRO SET',
            'watermark' => 'AUDIO PRO',
            'tagline' => 'Vokal jernih dan bass bertenaga untuk ruang keluarga.',
            'promoPrice' => 3890000,
            'normalPrice' => 4790000,
            'promoFormatted' => 'Rp 3.890.000',
            'normalFormatted' => 'Rp 4.790.000',
            'bgClass' => 'bg-gradient-to-br from-[#B91C1C] via-[#881313] to-[#450A0A]',
            'image' => $audioImage,
            'alt' => 'Perangkat Home Audio Pro Set Yudindo Elektrik',
        ],
    ];
@endphp

<section
    id="penawaran"
    x-data="specialOffers(@js($offers), @js($deadline), @js($whatsapp), @js($voucher))"
    @keydown.escape.window="closeClaimModal()"
    aria-labelledby="special-offers-title"
    class="relative z-50 isolate overflow-hidden bg-[#0B0D10] py-20 text-[#F8F8F6] sm:py-28"
>
    {{-- Latar belakang geser horizontal: Hitam (item 1) -> Abu (item 2) -> Merah (item 3). --}}
    <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
        <div
            class="flex h-full w-[300%] transform-gpu transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)]"
            :style="`transform: translate3d(-${activeIndex * (100 / offers.length)}%, 0, 0)`"
        >
            <template x-for="offer in offers" :key="'bg-' + offer.name">
                <div class="h-full w-1/3 shrink-0" :class="offer.bgClass"></div>
            </template>
        </div>

        <div class="absolute inset-0 bg-[radial-gradient(circle_at_68%_45%,rgba(255,255,255,0.12),transparent_52%)]"></div>
    </div>

    {{-- Giant Background Watermark Typography. --}}
    <div
        class="pointer-events-none absolute inset-0 z-0 flex select-none items-center justify-center"
        aria-hidden="true"
    >
        <span
            class="whitespace-nowrap text-[84px] font-black uppercase leading-none tracking-tighter text-white/[0.06] transition-all duration-500 sm:text-[150px] lg:text-[215px]"
            x-text="activeOffer.watermark"
        ></span>
    </div>

    {{-- Bar Header Atas. --}}
    <div class="relative z-10 mx-auto mb-10 flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 sm:mb-14">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 font-mono text-[10px] uppercase tracking-[0.18em] text-white backdrop-blur-xs">
            <span class="h-1.5 w-1.5 rounded-full bg-white" aria-hidden="true"></span>
            YUDINDO SPECIAL OFFERS
        </span>

        <div
            class="rounded-full border border-white/15 bg-white/10 px-4 py-1.5 font-mono text-[11px] uppercase tracking-[0.14em] text-white backdrop-blur-xs tabular-nums"
            role="timer"
            aria-label="Sisa waktu penawaran spesial"
        >
            <span x-text="countdownLabel"></span>
        </div>
    </div>

    {{-- Panggung Utama 2 Kolom dengan Animasi Geser Setiap Ganti Item. --}}
    <div
        class="relative z-10 mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 px-6 transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] transform-gpu lg:grid-cols-12 lg:gap-6"
        :class="transitioning ? (slideDirection === 'next' ? '-translate-x-6 opacity-0' : 'translate-x-6 opacity-0') : 'translate-x-0 opacity-100'"
    >
        {{-- Kolom Kiri: Stacked Display Title, Tagline, Harga & Solid CTA. --}}
        <div class="flex flex-col items-start text-left lg:col-span-5">
            <h2
                id="special-offers-title"
                class="text-4xl font-black uppercase leading-[0.96] tracking-tight text-white sm:text-5xl lg:text-[62px]"
            >
                <span class="block" x-text="activeOffer.titleLine1"></span>
                <span class="block" x-text="activeOffer.titleLine2"></span>
            </h2>

            <p
                class="mt-4 max-w-xs text-sm leading-snug text-white/75 sm:text-base"
                x-text="activeOffer.tagline"
            ></p>

            <div class="mt-5 flex items-baseline gap-3 tabular-nums">
                <span
                    class="text-2xl font-extrabold text-white sm:text-3xl"
                    x-text="activeOffer.promoFormatted"
                ></span>
                <span
                    class="text-sm font-medium text-white/45 line-through sm:text-base"
                    x-text="activeOffer.normalFormatted"
                ></span>
            </div>

            <button
                type="button"
                @click="openClaimModal()"
                class="mt-7 inline-flex cursor-pointer items-center gap-3 rounded-lg bg-white px-6 py-3.5 font-mono text-xs font-semibold uppercase tracking-[0.14em] text-[#112428] shadow-[0_12px_26px_rgba(0,0,0,0.28)] transition-all duration-300 hover:bg-[#F8F8F6] active:scale-95"
            >
                <span>KLAIM PROMO</span>
                <span aria-hidden="true">↗</span>
            </button>
        </div>

        {{-- Kolom Kanan: Produk Cutout Besar Melayang + Bayangan Lantai. --}}
        <div class="relative flex flex-col items-center justify-center lg:col-span-7">
            <img
                :src="activeOffer.image"
                :alt="activeOffer.alt"
                class="relative z-10 h-60 w-72 -rotate-3 select-none object-contain drop-shadow-[0_26px_32px_rgba(0,0,0,0.4)] transform-gpu transition-all duration-500 sm:h-72 sm:w-96 lg:h-[340px] lg:w-[440px]"
                draggable="false"
            >

            <div class="mt-2 h-4 w-56 rounded-full bg-black/50 blur-md sm:w-72" aria-hidden="true"></div>
        </div>
    </div>

    {{-- Bottom Product Switcher Dock. --}}
    <div class="relative z-10 mx-auto mt-10 max-w-7xl px-6 sm:mt-14">
        {{-- Baris Kartu Switcher. --}}
        <div class="flex items-center justify-between gap-3 sm:gap-5">
            <button
                type="button"
                @click="prev()"
                aria-label="Promo sebelumnya"
                class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-white/10 text-white shadow-2xs backdrop-blur-xs transition-all hover:bg-white hover:text-[#112428]"
            >
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m14.5 5.5-6.5 6.5 6.5 6.5" />
                </svg>
            </button>

            <div class="grid flex-1 grid-cols-1 gap-3.5 sm:grid-cols-3" role="tablist" aria-label="Pilihan paket penawaran spesial">
                <template x-for="(offer, index) in offers" :key="offer.name">
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="activeIndex === index ? 'true' : 'false'"
                        @click="selectOffer(index)"
                        :class="activeIndex === index
                            ? 'bg-white text-[#112428] border border-white shadow-[0_14px_30px_rgba(0,0,0,0.28)] -translate-y-0.5'
                            : 'bg-white/10 hover:bg-white/18 border border-white/15 text-white opacity-85 hover:opacity-100'"
                        class="flex cursor-pointer items-center gap-3.5 rounded-2xl p-3.5 text-left backdrop-blur-xs transition-all duration-300"
                    >
                        <img
                            :src="offer.image"
                            :alt="offer.alt"
                            class="h-12 w-16 shrink-0 object-contain"
                            draggable="false"
                        >
                        <span
                            class="h-9 w-[1px] shrink-0 transition-colors"
                            :class="activeIndex === index ? 'bg-[#112428]/15' : 'bg-white/20'"
                            aria-hidden="true"
                        ></span>
                        <span class="min-w-0 flex-1">
                            <span
                                class="block line-clamp-1 text-xs font-bold leading-tight sm:text-[13px]"
                                :class="activeIndex === index ? 'text-[#112428]' : 'text-white'"
                                x-text="offer.name"
                            ></span>
                            <span
                                class="mt-1 block text-xs font-semibold tabular-nums"
                                :class="activeIndex === index ? 'text-[#0E8A80]' : 'text-white/80'"
                                x-text="offer.promoFormatted"
                            ></span>
                        </span>
                    </button>
                </template>
            </div>

            <button
                type="button"
                @click="next()"
                aria-label="Promo berikutnya"
                class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-white/10 text-white shadow-2xs backdrop-blur-xs transition-all hover:bg-white hover:text-[#112428]"
            >
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9.5 5.5 6.5 6.5-6.5 6.5" />
                </svg>
            </button>
        </div>

        {{-- Baris Indikator & Voucher di Bawah Kartu. --}}
        <div class="mt-5 flex flex-col items-center justify-between gap-3 sm:flex-row">
            <button
                type="button"
                @click="copyVoucher()"
                class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-dashed border-white/30 bg-white/10 px-3.5 py-1.5 font-mono text-[10px] uppercase tracking-[0.14em] text-white backdrop-blur-xs transition hover:border-white hover:bg-white hover:text-[#112428]"
            >
                <span x-text="voucherCopied ? 'TERSALIN ✓' : 'KODE VOUCHER: ' + voucher"></span>
            </button>

            <div class="flex items-center gap-1.5" aria-label="Indikator promo aktif">
                <template x-for="(offer, index) in offers" :key="'dot-' + offer.name">
                    <button
                        type="button"
                        @click="selectOffer(index)"
                        :aria-label="'Pilih promo ' + offer.name"
                        :class="activeIndex === index
                            ? 'w-4 h-1.5 rounded-full bg-white'
                            : 'w-1.5 h-1.5 rounded-full bg-white/35 hover:bg-white/65'"
                        class="cursor-pointer transition-all duration-300"
                    ></button>
                </template>
            </div>

            <span class="font-mono text-[10px] uppercase tracking-wider text-white/75">
                ✓ Gratis Instalasi &amp; Garansi Resmi
            </span>
        </div>
    </div>

    {{-- Modal Konfirmasi Klaim Promo (Teleport ke body agar bebas dari stacking context). --}}
    <template x-teleport="body">
        <div
            x-cloak
            x-show="claimModalOpen"
            x-transition.opacity.duration.200ms
            class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="claim-offer-modal-title"
        >
            <div class="absolute inset-0 bg-[#09191F]/80 backdrop-blur-sm" @click="closeClaimModal()" aria-hidden="true"></div>

            <div
                x-show="claimModalOpen"
                x-transition:enter="transition duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
                x-transition:enter-start="translate-y-4 scale-[0.98] opacity-0"
                x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                x-transition:leave="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]"
                x-transition:leave-start="translate-y-0 scale-100 opacity-100"
                x-transition:leave-end="translate-y-3 scale-[0.98] opacity-0"
                class="relative w-full max-w-lg overflow-hidden rounded-[28px] border border-[#112428]/10 bg-[#F8F8F6] p-6 text-[#112428] shadow-[0_40px_100px_rgba(9,25,31,0.45)] sm:p-8"
            >
                <button
                    type="button"
                    x-ref="claimModalClose"
                    @click="closeClaimModal()"
                    aria-label="Tutup modal konfirmasi promo"
                    class="absolute right-4 top-4 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 bg-white text-[#112428] transition hover:bg-[#112428] hover:text-white"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>

                <span class="inline-flex items-center gap-2 rounded-full bg-[#E2F1EC] px-3 py-1 font-mono text-[10px] uppercase tracking-[0.16em] text-[#0F766E]">
                    KONFIRMASI PENAWARAN
                </span>

                <h3 id="claim-offer-modal-title" class="mt-4 text-2xl font-black uppercase tracking-tight text-[#112428]" x-text="activeOffer.name"></h3>
                <p class="mt-1 text-sm text-[#5C6F73]" x-text="activeOffer.tagline"></p>

                <div class="mt-6 rounded-2xl border border-[#112428]/10 bg-white p-4">
                    <div class="flex items-baseline justify-between gap-4">
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-[#5C6F73]">Harga Promo</p>
                            <p class="mt-1 text-2xl font-extrabold text-[#112428] tabular-nums" x-text="activeOffer.promoFormatted"></p>
                        </div>
                        <div class="text-right">
                            <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-[#5C6F73]">Harga Normal</p>
                            <p class="mt-1 text-sm text-[#5C6F73]/70 line-through tabular-nums" x-text="activeOffer.normalFormatted"></p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between gap-3 rounded-xl border border-dashed border-[#112428]/20 bg-white/80 px-4 py-3">
                    <div>
                        <span class="block font-mono text-[10px] uppercase tracking-[0.14em] text-[#5C6F73]">Kode Voucher Otomatis</span>
                        <span class="font-mono text-sm font-bold tracking-[0.16em] text-[#0F766E]" x-text="voucher"></span>
                    </div>
                    <button
                        type="button"
                        @click="copyVoucher()"
                        class="cursor-pointer rounded-full border border-[#112428]/15 bg-[#F8F8F6] px-3.5 py-1.5 font-mono text-[10px] uppercase tracking-[0.12em] text-[#112428] transition hover:bg-[#112428] hover:text-white"
                        x-text="voucherCopied ? 'TERSALIN ✓' : 'SALIN KODE'"
                    ></button>
                </div>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg bg-[#112428] px-6 py-3.5 font-mono text-xs font-semibold uppercase tracking-[0.14em] text-white transition hover:bg-[#0E8A80]"
                    >
                        <span>LANJUT KE WHATSAPP</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                    <button
                        type="button"
                        @click="closeClaimModal()"
                        class="cursor-pointer rounded-lg border border-[#112428]/15 bg-white px-6 py-3.5 font-mono text-xs font-semibold uppercase tracking-[0.14em] text-[#112428] transition hover:bg-[#EFEFED]"
                    >
                        TUTUP
                    </button>
                </div>
            </div>
        </div>
    </template>
</section>

@pushOnce('scripts')
    <script>
        const registerSpecialOffers = () => {
            Alpine.data('specialOffers', (offers = [], deadline = null, whatsapp = '6281234567890', voucher = 'YUDINDO25') => ({
                offers,
                deadline,
                whatsapp,
                voucher,
                activeIndex: 0,
                transitioning: false,
                slideDirection: 'next',
                slideTimeout: null,
                claimModalOpen: false,
                voucherCopied: false,
                copiedTimeout: null,
                intervalId: null,
                lastFocused: null,
                remaining: { days: 2, hours: 14, minutes: 38 },

                init() {
                    this.tick();
                    this.intervalId = window.setInterval(() => this.tick(), 30000);
                },

                destroy() {
                    if (this.intervalId) {
                        window.clearInterval(this.intervalId);
                    }

                    if (this.copiedTimeout) {
                        window.clearTimeout(this.copiedTimeout);
                    }

                    if (this.slideTimeout) {
                        window.clearTimeout(this.slideTimeout);
                    }
                },

                get activeOffer() {
                    return this.offers[this.activeIndex] ?? this.offers[0];
                },

                get countdownLabel() {
                    return `BERAKHIR DALAM ${this.pad(this.remaining.days)}H : ${this.pad(this.remaining.hours)}J : ${this.pad(this.remaining.minutes)}M`;
                },

                get whatsappUrl() {
                    const offer = this.activeOffer;
                    const message = `Halo Yudindo Elektrik, saya ingin klaim promo ${offer.name} (${offer.promoFormatted}) dengan kode voucher ${this.voucher}.`;

                    return `https://wa.me/${this.whatsapp}?text=${encodeURIComponent(message)}`;
                },

                selectOffer(index) {
                    if (index === this.activeIndex || ! this.offers.length) {
                        return;
                    }

                    const direction = index > this.activeIndex ? 'next' : 'prev';

                    this.switchTo(index, direction);
                },

                prev() {
                    if (! this.offers.length) {
                        return;
                    }

                    const target = (this.activeIndex - 1 + this.offers.length) % this.offers.length;

                    this.switchTo(target, 'prev');
                },

                next() {
                    if (! this.offers.length) {
                        return;
                    }

                    const target = (this.activeIndex + 1) % this.offers.length;

                    this.switchTo(target, 'next');
                },

                switchTo(targetIndex, direction) {
                    if (this.slideTimeout) {
                        window.clearTimeout(this.slideTimeout);
                    }

                    this.slideDirection = direction;
                    this.transitioning = true;

                    this.slideTimeout = window.setTimeout(() => {
                        this.activeIndex = targetIndex;
                        this.transitioning = false;
                    }, 180);
                },

                openClaimModal() {
                    this.lastFocused = document.activeElement;
                    this.claimModalOpen = true;
                    document.documentElement.classList.add('overflow-hidden');
                    window.lenis?.stop();

                    this.$nextTick(() => this.$refs.claimModalClose?.focus());
                },

                closeClaimModal() {
                    if (! this.claimModalOpen) {
                        return;
                    }

                    this.claimModalOpen = false;
                    document.documentElement.classList.remove('overflow-hidden');
                    window.lenis?.start();

                    this.$nextTick(() => this.lastFocused?.focus?.({ preventScroll: true }));
                },

                pad(value) {
                    return String(value).padStart(2, '0');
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
