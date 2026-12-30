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
    <div x-data="scrollReveal()" data-reveal-group class="relative z-20 mx-auto w-full max-w-7xl px-6">
        <div class="max-w-xl">
            <div data-reveal="slide-left">
                <h2
                    id="locations-title"
                    class="text-4xl font-bold leading-[1.06] tracking-tight text-[#112428] dark:text-[#F4F4F1] sm:text-5xl lg:text-[56px]"
                >
                    <span class="block" x-text="$store.prefs.t('locations.titleLine1')">Kunjungi gerai</span>
                    <span class="block font-serif italic font-normal text-[#0E8A80]">Yudindo Electric.</span>
                </h2>

                <p class="mt-4 text-xs leading-relaxed text-[#5C6F73] dark:text-slate-400 sm:text-sm" x-text="$store.prefs.t('locations.description')">
                    Jl. Pulau Belitung, Pedungan, Denpasar Selatan, Kota Denpasar, Bali 80222 — lihat langsung unit pilihan dan konsultasikan kebutuhan perangkat Anda di tempat.
                </p>
            </div>

            {{-- Bar Pencari Arah Menuju Toko (Custom Dropdown + Elevated Route Cards). --}}
            <div class="relative z-30 mt-7 flex flex-col items-stretch gap-2.5 sm:flex-row sm:items-center">
                {{-- Custom Dropdown Titik Berangkat + Tombol GPS Instan. --}}
                <div
                    @click.outside="originDropdownOpen = false"
                    @keydown.escape.window="originDropdownOpen = false"
                    class="relative flex-1"
                >
                    <div
                        class="flex items-center gap-2 rounded-2xl border bg-white/95 p-1.5 pl-2.5 shadow-[0_6px_18px_-10px_rgba(17,36,40,0.14)] backdrop-blur-md transition-all dark:bg-[#131E24]/95"
                        :class="originDropdownOpen
                            ? 'border-[#0E8A80] ring-2 ring-[#0E8A80]/15 dark:border-[#2DD4BF] dark:ring-[#2DD4BF]/15'
                            : 'border-[#112428]/10 hover:border-[#0E8A80]/50 dark:border-white/12 dark:hover:border-[#2DD4BF]/50'"
                    >
                        <button
                            type="button"
                            @click="originDropdownOpen = ! originDropdownOpen"
                            :aria-expanded="originDropdownOpen.toString()"
                            aria-haspopup="listbox"
                            aria-label="Pilih titik berangkat menuju gerai"
                            class="flex min-w-0 flex-1 cursor-pointer items-center gap-2.5 py-1 text-left focus:outline-none"
                        >
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#E6F4F2] text-[#0E8A80] dark:bg-[#0E8A80]/20 dark:text-[#2DD4BF]" aria-hidden="true">
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="8" />
                                    <circle cx="12" cy="12" r="3" fill="currentColor" />
                                </svg>
                            </span>

                            <span class="min-w-0 flex-1">
                                <span class="block font-mono text-[9px] font-bold uppercase tracking-[0.16em] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.pick('Titik Berangkat', 'Starting Point')">Titik Berangkat</span>
                                <span class="mt-0.5 block truncate text-xs font-bold text-[#112428] dark:text-[#F4F4F1] sm:text-[13px]" x-text="currentOriginLabel">Lokasi Anda Saat Ini</span>
                            </span>

                            <svg
                                viewBox="0 0 24 24"
                                class="mr-0.5 h-4 w-4 shrink-0 text-[#5C6F73] transition-transform duration-200 dark:text-slate-400"
                                :class="originDropdownOpen ? 'rotate-180 text-[#0E8A80] dark:text-[#2DD4BF]' : ''"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </button>

                        <span class="h-6 w-px shrink-0 bg-[#112428]/10 dark:bg-white/10" aria-hidden="true"></span>

                        <button
                            type="button"
                            @click.stop="detectCurrentLocation()"
                            :disabled="isLocating"
                            title="Deteksi Lokasi Saya"
                            aria-label="Deteksi Lokasi Saya"
                            class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-xl text-[#5C6F73] transition-colors hover:bg-[#E6F4F2] hover:text-[#0E8A80] disabled:cursor-wait disabled:opacity-60 dark:text-slate-400 dark:hover:bg-[#0E8A80]/20 dark:hover:text-[#2DD4BF]"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                class="h-4 w-4"
                                :class="isLocating ? 'animate-spin text-[#0E8A80] dark:text-[#2DD4BF]' : ''"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.9"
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

                    {{-- Custom Dropdown Popover Menu --}}
                    <div
                        x-cloak
                        x-show="originDropdownOpen"
                        x-transition:enter="transition ease-out duration-180"
                        x-transition:enter-start="opacity-0 -translate-y-1.5 scale-[0.98]"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-120"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 -translate-y-1.5 scale-[0.98]"
                        role="listbox"
                        aria-label="Daftar titik berangkat"
                        class="absolute inset-x-0 top-full z-50 mt-2 origin-top rounded-2xl border border-[#112428]/12 bg-white/98 p-1.5 shadow-[0_22px_50px_-14px_rgba(17,36,40,0.22)] backdrop-blur-xl dark:border-white/15 dark:bg-[#131E24]"
                    >
                        @foreach ($origins as $key => $origin)
                            <button
                                type="button"
                                role="option"
                                :aria-selected="(originPoint === '{{ $key }}').toString()"
                                @click="selectOrigin('{{ $key }}')"
                                :class="originPoint === '{{ $key }}'
                                    ? 'bg-[#E6F4F2] text-[#0B5F58] dark:bg-[#0E8A80]/25 dark:text-[#2DD4BF]'
                                    : 'text-[#112428] hover:bg-[#F4F7F6] dark:text-slate-200 dark:hover:bg-white/8'"
                                class="flex w-full cursor-pointer items-center justify-between gap-2.5 rounded-xl px-3 py-2.5 text-left transition-colors"
                            >
                                <span class="min-w-0 flex-1">
                                    <span
                                        class="block truncate text-xs font-semibold"
                                        :class="originPoint === '{{ $key }}' ? 'font-bold' : ''"
                                        x-text="$store.prefs.pick(@js($origin['label']), @js($origin['label_en']))"
                                    >{{ $origin['label'] }}</span>
                                </span>
                                <span class="inline-flex shrink-0 items-center gap-1.5">
                                    <span
                                        class="rounded-full px-2 py-0.5 font-mono text-[10px] font-semibold"
                                        :class="originPoint === '{{ $key }}'
                                            ? 'bg-[#0E8A80]/15 text-[#0B5F58] dark:bg-[#2DD4BF]/20 dark:text-[#2DD4BF]'
                                            : 'bg-[#112428]/[0.06] text-[#5C6F73] dark:bg-white/10 dark:text-slate-400'"
                                        x-text="$store.prefs.pick(@js($origin['eta']), @js($origin['eta_en']))"
                                    >{{ $origin['eta'] }}</span>
                                    <svg
                                        x-show="originPoint === '{{ $key }}'"
                                        viewBox="0 0 24 24"
                                        class="h-3.5 w-3.5 shrink-0 text-[#0E8A80] dark:text-[#2DD4BF]"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Pill Tujuan Tetap: Lokasi Toko (Seragam dengan dropdown asal). --}}
                <div class="flex flex-1 items-center justify-between gap-2 rounded-2xl border border-[#112428]/10 bg-white/95 p-1.5 pl-2.5 shadow-[0_6px_18px_-10px_rgba(17,36,40,0.14)] backdrop-blur-md dark:border-white/12 dark:bg-[#131E24]/95">
                    <div class="flex min-w-0 items-center gap-2.5 py-1">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#0E8A80]/12 text-[#0E8A80] dark:bg-[#0E8A80]/20 dark:text-[#2DD4BF]" aria-hidden="true">
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor">
                                <path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <span class="block font-mono text-[9px] font-bold uppercase tracking-[0.16em] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.pick('Tujuan Gerai', 'Store Destination')">Tujuan Gerai</span>
                            <span class="mt-0.5 block truncate text-xs font-bold text-[#112428] dark:text-[#F4F4F1] sm:text-[13px]">
                                Yudindo Electric, Pedungan
                            </span>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="copyAddress()"
                        title="Salin Alamat"
                        :aria-label="addressCopied ? 'Alamat berhasil disalin' : 'Salin Alamat'"
                        class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-xl text-[#5C6F73] transition-colors hover:bg-[#E6F4F2] hover:text-[#112428] dark:text-slate-400 dark:hover:bg-[#0E8A80]/20 dark:hover:text-white"
                    >
                        <span x-show="!addressCopied" class="inline-flex">
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="9" y="9" width="13" height="13" rx="2" />
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                            </svg>
                        </span>
                        <span x-cloak x-show="addressCopied" class="text-xs font-bold text-[#0E8A80] dark:text-[#2DD4BF]">✓</span>
                    </button>
                </div>

                {{-- Tombol Panah Fokus Peta (Desktop/Tablet saja, disembunyikan di mobile). --}}
                <button
                    type="button"
                    @click="highlightStore()"
                    aria-label="Fokuskan ke pin toko di peta"
                    class="hidden h-[52px] w-12 shrink-0 cursor-pointer items-center justify-center rounded-2xl border border-[#112428]/10 bg-white/95 text-[#112428] shadow-[0_6px_18px_-10px_rgba(17,36,40,0.14)] transition-colors hover:border-[#112428] hover:bg-[#112428] hover:text-white dark:border-white/12 dark:bg-[#131E24]/95 dark:text-[#F4F4F1] dark:hover:border-[#0E8A80] dark:hover:bg-[#0E8A80] sm:flex"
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
            <div class="mt-10 flex w-full flex-wrap items-center justify-between gap-5 rounded-2xl border border-[#112428]/[0.08] bg-white/90 p-4 shadow-[0_12px_32px_rgba(17,36,40,0.05)] backdrop-blur-md dark:border-white/10 dark:bg-[#131E24]/90 sm:mt-12 sm:inline-flex sm:w-auto sm:gap-8 sm:px-6 sm:py-4">
                <div>
                    <span class="block font-mono text-[10px] uppercase tracking-[0.18em] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('locations.hoursLabel')">JAM BUKA</span>
                    <span class="mt-1 block text-xs font-bold text-[#112428] dark:text-[#F4F4F1] tabular-nums sm:text-sm">16.00 – 23.00 WITA</span>
                    <span class="mt-0.5 block text-[10px] font-medium text-[#0E8A80]" x-text="$store.prefs.t('locations.closedDay')">Kamis Tutup</span>
                </div>

                <div>
                    <span class="block font-mono text-[10px] uppercase tracking-[0.18em] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('locations.accessLabel')">AKSES LOKASI</span>
                    <span x-text="accessText" class="mt-1 block text-xs font-bold text-[#112428] dark:text-[#F4F4F1] sm:text-sm"></span>
                </div>

                <a
                    href="https://maps.app.goo.gl/ogGLnQ7ies8vqHd38"
                    :href="mapsUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="block w-full whitespace-nowrap rounded-xl bg-[#112428] px-5 py-3.5 text-center font-mono text-[11px] font-semibold uppercase tracking-[0.15em] text-white transition-colors hover:bg-[#0E8A80] sm:w-auto"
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
        class="relative order-2 z-0 mt-8 block h-[430px] w-full pointer-events-none select-none sm:h-[480px] lg:absolute lg:inset-y-0 lg:left-[28%] lg:right-0 lg:order-none lg:mt-0 lg:h-full lg:w-auto"
        aria-hidden="true"
    >
        <svg
            data-reveal="blur-scale"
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
                originDropdownOpen: false,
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

                get currentOriginLabel() {
                    const isEn = Alpine.store('prefs')?.isEn;

                    return (isEn ? this.currentOrigin?.label_en : this.currentOrigin?.label) ?? '';
                },

                selectOrigin(key) {
                    this.originPoint = key;
                    this.originDropdownOpen = false;
                    this.handleOriginChange();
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
