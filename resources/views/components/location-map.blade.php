@php
    $address = 'Jl. Pulau Belitung, Pedungan, Denpasar Selatan, Kota Denpasar, Bali 80222';

    $origins = [
        'gps' => [
            'label' => 'Lokasi Anda Saat Ini',
            'eta' => 'Rute Tercepat',
            'approach' => 'M315 245 L350 280',
            'path' => 'M350 280 L430 280 L430 375',
            'startX' => 315,
            'startY' => 245,
        ],
        'renon' => [
            'label' => 'Dari Denpasar / Renon',
            'eta' => '± 12 Menit',
            'approach' => 'M645 190 L615 225',
            'path' => 'M615 225 L430 225 L430 375',
            'startX' => 645,
            'startY' => 190,
        ],
        'kuta' => [
            'label' => 'Dari Kuta & Seminyak',
            'eta' => '± 18 Menit',
            'approach' => 'M245 315 L290 345',
            'path' => 'M290 345 L355 375 L430 375',
            'startX' => 245,
            'startY' => 315,
        ],
        'bandara' => [
            'label' => 'Dari Bandara Ngurah Rai',
            'eta' => '± 15 Menit',
            'approach' => 'M285 550 L345 520',
            'path' => 'M345 520 L465 460 L430 375',
            'startX' => 285,
            'startY' => 550,
        ],
        'sanur' => [
            'label' => 'Dari Sanur & Bypass',
            'eta' => '± 14 Menit',
            'approach' => 'M765 215 L715 260',
            'path' => 'M715 260 L585 375 L430 375',
            'startX' => 765,
            'startY' => 215,
        ],
    ];
@endphp

<section
    id="locations"
    x-data="locationMap(@js($origins), @js($address))"
    aria-labelledby="locations-title"
    class="relative isolate flex min-h-[600px] w-full items-center overflow-hidden bg-[#F8F8F6] py-20 lg:min-h-[660px] lg:py-28"
>
    {{-- Lapisan Peta Arsitektural Vektor 60fps di Sisi Kanan. --}}
    <div class="pointer-events-none absolute inset-0 z-0 select-none" aria-hidden="true">
        <div class="absolute inset-y-0 right-0 left-0 lg:left-[28%]">
            <svg
                viewBox="0 0 900 660"
                preserveAspectRatio="xMidYMid slice"
                class="h-full w-full"
                fill="none"
            >
                {{-- Jaringan Jalan Sekunder (Grid Kota Denpasar Selatan & Sekitarnya). --}}
                <g stroke="#112428" stroke-opacity="0.06" stroke-width="1.5">
                    <path d="M40 120 H860" />
                    <path d="M40 195 H860" />
                    <path d="M40 265 H860" />
                    <path d="M40 335 H860" />
                    <path d="M40 415 H860" />
                    <path d="M40 495 H860" />
                    <path d="M40 570 H860" />

                    <path d="M120 30 V630" />
                    <path d="M210 30 V630" />
                    <path d="M300 30 V630" />
                    <path d="M385 30 V630" />
                    <path d="M485 30 V630" />
                    <path d="M585 30 V630" />
                    <path d="M685 30 V630" />
                    <path d="M785 30 V630" />

                    <path d="M160 90 L310 240" />
                    <path d="M530 100 L720 290" />
                    <path d="M240 440 L390 590" />
                </g>

                {{-- Jaringan Jalan Utama. --}}
                <g stroke="#112428" stroke-opacity="0.11" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    {{-- Jl. Imam Bonjol --}}
                    <path d="M250 40 L290 220 L270 430" />
                    {{-- Jl. Diponegoro --}}
                    <path d="M430 40 L430 340" />
                    {{-- Jl. Raya Sesetan --}}
                    <path d="M430 340 L490 480 L515 620" />
                    {{-- Jl. Pulau Belitung --}}
                    <path d="M310 375 H560" />
                    {{-- Bypass Ngurah Rai --}}
                    <path d="M180 545 C 340 520, 520 475, 650 320 L840 120" />
                    {{-- Tol Bali Mandara --}}
                    <path d="M475 505 C 585 525, 695 570, 825 615" />
                </g>

                {{-- Label Nama Jalan Miring Tipis. --}}
                <g fill="#112428" fill-opacity="0.34" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" font-size="10" letter-spacing="0.08em">
                    <text x="355" y="366">Jl. Pulau Belitung</text>
                    <text x="442" y="458" transform="rotate(66 442 458)">Jl. Raya Sesetan</text>
                    <text x="580" y="388" transform="rotate(-48 580 388)">Bypass Ngurah Rai</text>
                    <text x="438" y="165" transform="rotate(90 438 165)">Jl. Diponegoro</text>
                    <text x="242" y="185" transform="rotate(78 242 185)">Jl. Imam Bonjol</text>
                    <text x="640" y="545" transform="rotate(19 640 545)">Tol Bali Mandara</text>
                </g>

                {{-- Segmen Pendekatan Bertitik + Jalur Akses Menuju Toko (#0E8A80). --}}
                <path
                    :d="currentOrigin.approach"
                    stroke="#0E8A80"
                    stroke-width="3"
                    stroke-dasharray="5 6"
                    stroke-linecap="round"
                    class="transition-all duration-500"
                />
                <path
                    :d="currentOrigin.path"
                    stroke="#0E8A80"
                    stroke-width="3"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="transition-all duration-500"
                />

                {{-- Titik Awal Akses Dinamis. --}}
                <g
                    class="transition-all duration-500"
                    :transform="`translate(${currentOrigin.startX}, ${currentOrigin.startY})`"
                >
                    <circle r="13" fill="#0E8A80" fill-opacity="0.16" />
                    <circle r="10" fill="#0E8A80" stroke="#FFFFFF" stroke-width="2" />
                    <path d="M-3.5 1.5 L4 -3.5 L0.5 4 L-0.8 0.8 L-3.5 1.5 Z" fill="#FFFFFF" />
                </g>

                {{-- Pin Utama Toko: Yudindo Electric (Jl. Pulau Belitung, Pedungan). --}}
                <g transform="translate(430, 375)">
                    <circle
                        r="38"
                        fill="#0E8A80"
                        fill-opacity="0.12"
                        stroke="#0E8A80"
                        stroke-opacity="0.12"
                        stroke-width="1.5"
                    />
                    <circle
                        r="24"
                        fill="#0E8A80"
                        :fill-opacity="pulsing ? 0.24 : 0.14"
                        stroke="#0E8A80"
                        stroke-opacity="0.25"
                        stroke-width="1.5"
                        :class="pulsing ? 'animate-ping' : ''"
                    />
                    <circle r="13" fill="#0E8A80" stroke="#FFFFFF" stroke-width="2.5" />
                    <circle r="4" fill="#FFFFFF" />
                </g>
            </svg>

            {{-- Kartu Label Putih Mengambang di Samping Pin Utama Toko. --}}
            <div
                class="absolute -translate-y-1/2 translate-x-6 rounded-md border border-[#112428]/8 bg-white px-3 py-1.5 font-mono text-[10px] font-semibold uppercase tracking-[0.16em] text-[#0E8A80] shadow-[0_8px_20px_rgba(17,36,40,0.08)]"
                style="left: 47.7778%; top: 56.8182%;"
            >
                YUDINDO ELECTRIC • PEDUNGAN
            </div>
        </div>

        {{-- Gradasi Penyatuan Kiri, Atas & Bawah agar Menyatu Tanpa Garis Batas. --}}
        <div
            class="absolute inset-0 bg-gradient-to-r from-[#F8F8F6] via-[#F8F8F6]/95 to-transparent lg:bg-[linear-gradient(to_right,#F8F8F6_0%,#F8F8F6_18%,rgba(248,248,246,0.75)_38%,rgba(248,248,246,0)_65%)]"
        ></div>
        <div class="absolute inset-0 bg-gradient-to-b from-[#F8F8F6] via-transparent to-[#F8F8F6]"></div>
    </div>

    {{-- Kolom Kiri: Headline Kunjungan Toko, Titik Arah & Kartu Info Gerai. --}}
    <div class="relative z-10 mx-auto w-full max-w-7xl px-6">
        <div class="max-w-xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full bg-[#E2F1EC] px-3.5 py-1.5 font-mono text-[10px] uppercase tracking-[0.18em] text-[#0F766E]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#0F766E]" aria-hidden="true"></span>
                LOKASI GERAI RESMI
            </span>

            <h2
                id="locations-title"
                class="text-4xl font-bold leading-[1.06] tracking-tight text-[#112428] sm:text-5xl lg:text-[56px]"
            >
                <span class="block">Kunjungi gerai</span>
                <span class="block font-serif italic font-normal text-[#0E8A80]">Yudindo Electric.</span>
            </h2>

            <p class="mt-4 text-xs leading-relaxed text-[#5C6F73] sm:text-sm">
                Jl. Pulau Belitung, Pedungan, Denpasar Selatan, Kota Denpasar, Bali 80222 — lihat langsung unit pilihan dan konsultasikan kebutuhan perangkat Anda di tempat.
            </p>

            {{-- Bar Pencari Arah Menuju Toko. --}}
            <div class="mt-7 flex flex-col items-stretch gap-2.5 sm:flex-row sm:items-center">
                {{-- Pill Titik Berangkat Anda. --}}
                <div class="flex flex-1 items-center gap-3 rounded-xl bg-[#EFEFED] px-4 py-3.5 transition-colors hover:bg-[#E7E7E4]">
                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#112428]" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="8" />
                        <circle cx="12" cy="12" r="3" fill="currentColor" />
                    </svg>
                    <select
                        x-model="originPoint"
                        aria-label="Pilih titik berangkat menuju gerai"
                        class="w-full cursor-pointer bg-transparent text-xs font-medium text-[#112428] focus:outline-none sm:text-[13px]"
                    >
                        @foreach ($origins as $key => $origin)
                            <option value="{{ $key }}">{{ $origin['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Pill Tujuan Tetap: Lokasi Toko. --}}
                <div class="flex flex-1 items-center justify-between gap-2 rounded-xl border border-[#112428]/[0.06] bg-[#EFEFED] px-4 py-3.5">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#0E8A80]" fill="currentColor" aria-hidden="true">
                            <path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                        </svg>
                        <span class="truncate text-xs font-semibold text-[#112428] sm:text-[13px]">
                            Yudindo Electric, Pedungan
                        </span>
                    </div>

                    <button
                        type="button"
                        @click="copyAddress()"
                        title="Salin Alamat"
                        :aria-label="addressCopied ? 'Alamat berhasil disalin' : 'Salin Alamat'"
                        class="flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-lg text-[#5C6F73] transition-colors hover:bg-white hover:text-[#112428]"
                    >
                        <span x-show="!addressCopied" class="inline-flex">
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="9" y="9" width="13" height="13" rx="2" />
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                            </svg>
                        </span>
                        <span x-cloak x-show="addressCopied" class="text-xs font-bold text-[#0E8A80]">✓</span>
                    </button>
                </div>

                {{-- Tombol Panah Fokus Peta. --}}
                <button
                    type="button"
                    @click="highlightStore()"
                    aria-label="Fokuskan ke pin toko di peta"
                    class="flex h-12 w-full shrink-0 cursor-pointer items-center justify-center rounded-xl bg-[#EFEFED] text-[#112428] transition-colors hover:bg-[#112428] hover:text-white sm:w-12"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9.5 6 6 6-6 6" />
                    </svg>
                </button>
            </div>

            {{-- Kartu Ringkasan Jam Buka, Akses & Tombol Google Maps. --}}
            <div class="mt-10 inline-flex flex-wrap items-center justify-between gap-6 rounded-2xl border border-[#112428]/[0.08] bg-white/90 p-4 shadow-[0_12px_32px_rgba(17,36,40,0.05)] backdrop-blur-md sm:mt-12 sm:gap-8 sm:px-6 sm:py-4">
                <div>
                    <span class="block font-mono text-[10px] uppercase tracking-[0.18em] text-[#5C6F73]">JAM BUKA</span>
                    <span class="mt-1 block text-xs font-bold text-[#112428] tabular-nums sm:text-sm">16.00 – 23.00 WITA</span>
                    <span class="mt-0.5 block text-[10px] font-medium text-[#0E8A80]">Kamis Tutup</span>
                </div>

                <div>
                    <span class="block font-mono text-[10px] uppercase tracking-[0.18em] text-[#5C6F73]">AKSES LOKASI</span>
                    <span x-text="currentOrigin.eta" class="mt-1 block text-xs font-bold text-[#112428] sm:text-sm"></span>
                </div>

                <a
                    href="https://maps.app.goo.gl/ogGLnQ7ies8vqHd38"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="whitespace-nowrap rounded-xl bg-[#112428] px-5 py-3.5 font-mono text-[11px] font-semibold uppercase tracking-[0.15em] text-white transition-colors hover:bg-[#0E8A80]"
                >
                    BUKA MAPS ↗
                </a>
            </div>
        </div>
    </div>
</section>

@pushOnce('scripts')
    <script>
        const registerLocationMap = () => {
            Alpine.data('locationMap', (origins = {}, address = '') => ({
                origins,
                address,
                originPoint: 'gps',
                addressCopied: false,
                copyTimeout: null,
                pulsing: false,
                pulseTimeout: null,

                get currentOrigin() {
                    return this.origins[this.originPoint] ?? Object.values(this.origins)[0];
                },

                highlightStore() {
                    this.pulsing = true;

                    if (this.pulseTimeout) {
                        window.clearTimeout(this.pulseTimeout);
                    }

                    this.pulseTimeout = window.setTimeout(() => {
                        this.pulsing = false;
                    }, 900);
                },

                async copyAddress() {
                    try {
                        if (navigator.clipboard && window.isSecureContext) {
                            await navigator.clipboard.writeText(this.address);
                        } else {
                            const field = document.createElement('textarea');
                            field.value = this.address;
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

                    this.addressCopied = true;

                    if (this.copyTimeout) {
                        window.clearTimeout(this.copyTimeout);
                    }

                    this.copyTimeout = window.setTimeout(() => {
                        this.addressCopied = false;
                    }, 2000);
                },
            }));
        };

        if (window.Alpine && typeof window.Alpine.data === 'function') {
            registerLocationMap();
        } else {
            document.addEventListener('alpine:init', registerLocationMap);
        }
    </script>
@endPushOnce
