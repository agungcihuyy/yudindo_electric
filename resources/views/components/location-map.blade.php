@php
    $address = 'Jl. Pulau Belitung, Pedungan, Denpasar Selatan, Kota Denpasar, Bali 80222';

    $origins = [
        'gps' => [
            'label' => 'Lokasi Anda Saat Ini',
            'label_en' => 'Your Current Location',
            'eta' => 'Rute Tercepat',
            'eta_en' => 'Fastest Route',
            'approach' => 'M315 245 L350 280',
            'path' => 'M350 280 L430 280 L430 375',
            'startX' => 315,
            'startY' => 245,
        ],
        'renon' => [
            'label' => 'Dari Denpasar / Renon',
            'label_en' => 'From Denpasar / Renon',
            'eta' => '± 12 Menit',
            'eta_en' => '± 12 Mins',
            'approach' => 'M630 190 L600 225',
            'path' => 'M600 225 L430 225 L430 375',
            'startX' => 630,
            'startY' => 190,
        ],
        'kuta' => [
            'label' => 'Dari Kuta & Seminyak',
            'label_en' => 'From Kuta & Seminyak',
            'eta' => '± 18 Menit',
            'eta_en' => '± 18 Mins',
            'approach' => 'M260 330 L300 355',
            'path' => 'M300 355 L360 375 L430 375',
            'startX' => 260,
            'startY' => 330,
        ],
        'bandara' => [
            'label' => 'Dari Bandara Ngurah Rai',
            'label_en' => 'From Ngurah Rai Airport',
            'eta' => '± 15 Menit',
            'eta_en' => '± 15 Mins',
            'approach' => 'M300 490 L350 465',
            'path' => 'M350 465 L455 440 L430 375',
            'startX' => 300,
            'startY' => 490,
        ],
        'sanur' => [
            'label' => 'Dari Sanur & Bypass',
            'label_en' => 'From Sanur & Bypass',
            'eta' => '± 14 Menit',
            'eta_en' => '± 14 Mins',
            'approach' => 'M648 215 L600 255',
            'path' => 'M600 255 L520 370 L430 375',
            'startX' => 648,
            'startY' => 215,
        ],
    ];
@endphp

<section
    id="locations"
    x-data="storeLocator(@js($origins), @js($address))"
    aria-labelledby="locations-title"
    class="relative isolate w-full overflow-hidden bg-[#F8F8F6] pb-0 pt-16 transition-colors duration-300 dark:bg-[#0B1215] lg:flex lg:min-h-[660px] lg:items-center lg:py-28"
>
    {{-- Kolom Konten: Headline, Pencarian Arah & Kartu Info Gerai. --}}
    <div x-data="scrollReveal()" data-reveal-group class="relative z-10 mx-auto w-full max-w-7xl px-6">
        <div data-reveal class="max-w-xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full bg-[#E2F1EC] px-3.5 py-1.5 font-mono text-[10px] uppercase tracking-[0.18em] text-[#0F766E]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#0F766E]" aria-hidden="true"></span>
                <span x-text="$store.prefs.t('locations.badge')">LOKASI GERAI RESMI</span>
            </span>

            <h2
                id="locations-title"
                class="text-4xl font-bold leading-[1.06] tracking-tight text-[#112428] dark:text-[#F1F5F9] sm:text-5xl lg:text-[56px]"
            >
                <span class="block" x-text="$store.prefs.t('locations.titleLine1')">Kunjungi gerai</span>
                <span class="block font-serif italic font-normal text-[#0E8A80]">Yudindo Electric.</span>
            </h2>

            <p class="mt-4 text-xs leading-relaxed text-[#5C6F73] dark:text-slate-400 sm:text-sm" x-text="$store.prefs.t('locations.description')">
                Jl. Pulau Belitung, Pedungan, Denpasar Selatan, Kota Denpasar, Bali 80222 — lihat langsung unit pilihan dan konsultasikan kebutuhan perangkat Anda di tempat.
            </p>

            {{-- Bar Pencari Arah Menuju Toko. --}}
            <div class="mt-7 flex flex-col items-stretch gap-2.5 sm:flex-row sm:items-center">
                {{-- Pill Titik Berangkat + Tombol GPS Instan. --}}
                <div class="flex flex-1 items-center gap-3 rounded-xl bg-[#EFEFED] px-4 py-3.5 transition-colors hover:bg-[#E7E7E4]">
                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#112428] dark:text-[#F1F5F9]" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="8" />
                        <circle cx="12" cy="12" r="3" fill="currentColor" />
                    </svg>

                    <select
                        x-model="originPoint"
                        @change="handleOriginChange()"
                        aria-label="Pilih titik berangkat menuju gerai"
                        class="w-full cursor-pointer bg-transparent text-xs font-medium text-[#112428] dark:text-[#F1F5F9] focus:outline-none sm:text-[13px]"
                    >
                        @foreach ($origins as $key => $origin)
                            <option value="{{ $key }}" x-text="$store.prefs.pick(@js($origin['label']), @js($origin['label_en']))">{{ $origin['label'] }}</option>
                        @endforeach
                    </select>

                    <button
                        type="button"
                        @click="detectCurrentLocation()"
                        :disabled="isLocating"
                        title="Deteksi Lokasi Saya"
                        aria-label="Deteksi Lokasi Saya"
                        class="flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-lg text-[#5C6F73] dark:text-slate-400 transition-colors hover:bg-white dark:hover:bg-[#1A2830] hover:text-[#0E8A80] disabled:cursor-wait disabled:opacity-60"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            class="h-4 w-4"
                            :class="isLocating ? 'animate-spin' : ''"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="12" r="7" />
                            <circle cx="12" cy="12" r="2.4" fill="currentColor" stroke="none" />
                            <path d="M12 2v2.4M12 19.6V22M2 12h2.4M19.6 12H22" />
                        </svg>
                    </button>
                </div>

                {{-- Pill Tujuan Tetap: Lokasi Toko. --}}
                <div class="flex flex-1 items-center justify-between gap-2 rounded-xl border border-[#112428]/[0.06] bg-[#EFEFED] px-4 py-3.5">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#0E8A80]" fill="currentColor" aria-hidden="true">
                            <path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                        </svg>
                        <span class="truncate text-xs font-semibold text-[#112428] dark:text-[#F1F5F9] sm:text-[13px]">
                            Yudindo Electric, Pedungan
                        </span>
                    </div>

                    <button
                        type="button"
                        @click="copyAddress()"
                        title="Salin Alamat"
                        :aria-label="addressCopied ? 'Alamat berhasil disalin' : 'Salin Alamat'"
                        class="flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-lg text-[#5C6F73] dark:text-slate-400 transition-colors hover:bg-white dark:hover:bg-[#1A2830] hover:text-[#112428] dark:hover:text-white"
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
                    class="flex h-12 w-full shrink-0 cursor-pointer items-center justify-center rounded-xl bg-[#EFEFED] text-[#112428] dark:text-[#F1F5F9] transition-colors hover:bg-[#112428] hover:text-white sm:w-12"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9.5 6 6 6-6 6" />
                    </svg>
                </button>
            </div>

            {{-- Pesan Status Kecil (Izin Lokasi / Fallback Rute). --}}
            <p
                x-cloak
                x-show="statusMessage"
                x-text="statusMessage"
                role="status"
                aria-live="polite"
                class="mt-2 text-[11px] text-[#5C6F73] dark:text-slate-400"
            ></p>

            {{-- Kartu Ringkasan Jam Buka, Akses & Tombol Google Maps. --}}
            <div class="mt-10 inline-flex flex-wrap items-center justify-between gap-6 rounded-2xl border border-[#112428]/[0.08] dark:border-white/10 bg-white/90 dark:bg-[#131E24]/90 p-4 shadow-[0_12px_32px_rgba(17,36,40,0.05)] backdrop-blur-md sm:mt-12 sm:gap-8 sm:px-6 sm:py-4">
                <div>
                    <span class="block font-mono text-[10px] uppercase tracking-[0.18em] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('locations.hoursLabel')">JAM BUKA</span>
                    <span class="mt-1 block text-xs font-bold text-[#112428] dark:text-[#F1F5F9] tabular-nums sm:text-sm">16.00 – 23.00 WITA</span>
                    <span class="mt-0.5 block text-[10px] font-medium text-[#0E8A80]" x-text="$store.prefs.t('locations.closedDay')">Kamis Tutup</span>
                </div>

                <div>
                    <span class="block font-mono text-[10px] uppercase tracking-[0.18em] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('locations.accessLabel')">AKSES LOKASI</span>
                    <span x-text="accessText" class="mt-1 block text-xs font-bold text-[#112428] dark:text-[#F1F5F9] sm:text-sm"></span>
                </div>

                <a
                    href="https://maps.app.goo.gl/ogGLnQ7ies8vqHd38"
                    :href="mapsUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="whitespace-nowrap rounded-xl bg-[#112428] px-5 py-3.5 font-mono text-[11px] font-semibold uppercase tracking-[0.15em] text-white transition-colors hover:bg-[#0E8A80]"
                    x-text="$store.prefs.t('locations.openMaps')"
                >
                    BUKA MAPS ↗
                </a>
            </div>
        </div>
    </div>

    {{-- Kontainer Peta Vektor: Selalu Tampil di Semua Breakpoint (Vertikal di Mobile, Menyamping di Desktop). --}}
    <div
        x-data="scrollReveal()"
        data-reveal-group
        class="relative order-2 z-0 mt-8 block h-[340px] w-full pointer-events-none select-none sm:h-[400px] lg:absolute lg:inset-y-0 lg:left-[28%] lg:right-0 lg:order-none lg:mt-0 lg:h-full lg:w-auto"
        aria-hidden="true"
    >
        <svg
            data-reveal
            viewBox="0 0 900 660"
            preserveAspectRatio="xMidYMid slice"
            class="block h-full w-full"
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

            {{-- Label Titik Awal (Menampilkan Jarak Saat GPS Aktif). --}}
            <text
                x-show="startLabel"
                :x="currentOrigin.startX"
                :y="currentOrigin.startY - 20"
                text-anchor="middle"
                fill="#0E8A80"
                font-family="ui-monospace, SFMono-Regular, Menlo, monospace"
                font-size="10"
                font-weight="600"
                letter-spacing="0.08em"
                x-text="startLabel"
            ></text>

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

            {{-- Label Toko (SVG agar ikut skala & tidak terpotong di layar sempit). --}}
            <g transform="translate(430, 306)">
                <rect
                    x="-108"
                    y="-13"
                    width="216"
                    height="26"
                    rx="7"
                    fill="#FFFFFF"
                    stroke="#112428"
                    stroke-opacity="0.08"
                />
                <text
                    x="0"
                    y="1"
                    text-anchor="middle"
                    dominant-baseline="middle"
                    fill="#0E8A80"
                    font-family="ui-monospace, SFMono-Regular, Menlo, monospace"
                    font-size="10"
                    font-weight="600"
                    letter-spacing="0.14em"
                >YUDINDO ELECTRIC • PEDUNGAN</text>
            </g>
        </svg>

        {{-- Masker Gradasi Mobile: Hanya Tipis di Tepi Atas (Tidak Menutupi Peta). --}}
        <div
            class="absolute inset-x-0 top-0 z-10 h-16 bg-gradient-to-b from-[#F8F8F6] via-[#F8F8F6]/50 to-transparent lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Masker Gradasi Desktop: Horizontal Panjang dari Kiri, Khusus Layar Lebar. --}}
        <div
            class="absolute inset-0 z-10 hidden bg-[linear-gradient(to_right,#F8F8F6_0%,#F8F8F6_18%,rgba(248,248,246,0.72)_38%,rgba(248,248,246,0)_65%)] lg:block"
            aria-hidden="true"
        ></div>
    </div>
</section>

@pushOnce('scripts')
    <script>
        const registerStoreLocator = () => {
            Alpine.data('storeLocator', (origins = {}, address = '') => ({
                origins,
                address,
                originPoint: 'gps',
                addressCopied: false,
                copyTimeout: null,
                pulsing: false,
                pulseTimeout: null,
                isLocating: false,
                statusMessage: '',
                userLat: null,
                userLng: null,
                userRoadKm: null,
                userEtaMinutes: null,
                storeCoords: { lat: -8.7068, lng: 115.2156 },

                get currentOrigin() {
                    return this.origins[this.originPoint] ?? Object.values(this.origins)[0];
                },

                get accessText() {
                    const isEn = Alpine.store('prefs')?.isEn;

                    if (this.originPoint === 'gps' && this.userRoadKm !== null) {
                        return isEn
                            ? `${this.userRoadKm.toFixed(1)} KM • ± ${this.userEtaMinutes} Mins`
                            : `${this.userRoadKm.toFixed(1)} KM • ± ${this.userEtaMinutes} Menit`;
                    }

                    return (isEn ? this.currentOrigin?.eta_en : this.currentOrigin?.eta) ?? '';
                },

                get startLabel() {
                    if (this.originPoint !== 'gps') {
                        return '';
                    }

                    const base = Alpine.store('prefs')?.isEn ? 'YOUR LOCATION' : 'LOKASI ANDA';

                    return this.userRoadKm !== null
                        ? `${base} (${this.userRoadKm.toFixed(1)} KM)`
                        : base;
                },

                get mapsUrl() {
                    if (this.userLat !== null && this.userLng !== null) {
                        return `https://www.google.com/maps/dir/?api=1&origin=${this.userLat},${this.userLng}&destination=${this.storeCoords.lat},${this.storeCoords.lng}`;
                    }

                    return 'https://maps.app.goo.gl/ogGLnQ7ies8vqHd38';
                },

                haversineKm(lat1, lng1, lat2, lng2) {
                    const earthRadiusKm = 6371;
                    const toRadians = (degrees) => (degrees * Math.PI) / 180;
                    const dLat = toRadians(lat2 - lat1);
                    const dLng = toRadians(lng2 - lng1);
                    const a = Math.sin(dLat / 2) ** 2
                        + Math.cos(toRadians(lat1)) * Math.cos(toRadians(lat2)) * Math.sin(dLng / 2) ** 2;

                    return 2 * earthRadiusKm * Math.asin(Math.sqrt(a));
                },

                handleOriginChange() {
                    this.statusMessage = '';

                    if (this.originPoint === 'gps') {
                        this.detectCurrentLocation();
                    }
                },

                detectCurrentLocation() {
                    if (! ('geolocation' in navigator)) {
                        this.fallbackToRenon();

                        return;
                    }

                    this.isLocating = true;
                    this.statusMessage = '';

                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            this.isLocating = false;
                            this.userLat = position.coords.latitude;
                            this.userLng = position.coords.longitude;

                            const roadKm = this.haversineKm(
                                this.userLat,
                                this.userLng,
                                this.storeCoords.lat,
                                this.storeCoords.lng,
                            ) * 1.3;

                            this.userRoadKm = roadKm;
                            this.userEtaMinutes = Math.max(4, Math.round((roadKm / 30) * 60));
                            this.originPoint = 'gps';
                        },
                        () => {
                            this.isLocating = false;
                            this.fallbackToRenon();
                        },
                        { enableHighAccuracy: true, timeout: 8000 },
                    );
                },

                fallbackToRenon() {
                    this.originPoint = 'renon';
                    this.userLat = null;
                    this.userLng = null;
                    this.userRoadKm = null;
                    this.userEtaMinutes = null;
                    this.statusMessage = Alpine.store('prefs')?.isEn
                        ? 'Location permission disabled — showing route from Denpasar & Renon'
                        : 'Izin lokasi tidak aktif — menampilkan rute dari Denpasar & Renon';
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
            registerStoreLocator();
        } else {
            document.addEventListener('alpine:init', registerStoreLocator);
        }
    </script>
@endPushOnce
