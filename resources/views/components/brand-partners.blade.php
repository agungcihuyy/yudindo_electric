@php
    $rowOne = [
        [
            'name' => 'DAIKIN',
            'accent' => '#0097E0',
            'icon' => '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M8 12h8M12 8v8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
        ],
        [
            'name' => 'LG ELECTRONICS',
            'accent' => '#A50034',
            'icon' => '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M10 8v5h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="15.5" cy="9.5" r="1" fill="currentColor"/>',
        ],
        [
            'name' => 'SAMSUNG',
            'accent' => '#1428A0',
            'icon' => '<ellipse cx="12" cy="12" rx="10" ry="6" transform="rotate(-12 12 12)" stroke="currentColor" stroke-width="1.8"/>',
        ],
        [
            'name' => 'SONY',
            'accent' => '#112428',
            'icon' => '<rect x="4" y="6" width="16" height="12" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 12h8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
        ],
        [
            'name' => 'PANASONIC',
            'accent' => '#004191',
            'icon' => '<path d="M4 16V8h6a3 3 0 0 1 0 6H4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="17" cy="13" r="3" stroke="currentColor" stroke-width="1.8"/>',
        ],
        [
            'name' => 'PHILIPS',
            'accent' => '#0B5ED7',
            'icon' => '<path d="M12 3l2.4 4.8L19.5 9l-3.8 3.7.9 5.3L12 15.4 7.4 18l.9-5.3L4.5 9l5.1-1.2L12 3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>',
        ],
    ];

    $rowTwo = [
        [
            'name' => 'SHARP',
            'accent' => '#E60012',
            'icon' => '<path d="M5 17 12 5l7 12H5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
        ],
        [
            'name' => 'BENQ',
            'accent' => '#5C2D91',
            'icon' => '<rect x="4" y="5" width="16" height="14" rx="4" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3" fill="currentColor"/>',
        ],
        [
            'name' => 'JBL AUDIO',
            'accent' => '#FF5500',
            'icon' => '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3.5" stroke="currentColor" stroke-width="1.8"/>',
        ],
        [
            'name' => 'BOSCH',
            'accent' => '#E20015',
            'icon' => '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M9 8v8M15 8v8M9 12h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
        ],
        [
            'name' => 'ELECTROLUX',
            'accent' => '#041E42',
            'icon' => '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M8 12h6a3 3 0 1 0-3-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
        ],
        [
            'name' => 'MITSUBISHI ELECTRIC',
            'accent' => '#E60012',
            'icon' => '<path d="M12 4 9 9.5 12 15l3-5.5L12 4ZM5.5 17.5h6L12 15H6.5l-1 2.5Zm13 0h-6L12 15h5.5l1 2.5Z" fill="currentColor"/>',
        ],
    ];

    $guarantees = [
        [
            'code' => '01',
            'title' => '01 / UNIT SEGEL PABRIK',
            'description' => 'Seluruh perangkat dikirim dalam kondisi baru tersegel resmi, bukan unit rekondisi atau display.',
        ],
        [
            'code' => '02',
            'title' => '02 / GARANSI RESMI INDONESIA',
            'description' => 'Klaim garansi berlaku di seluruh pusat layanan resmi pabrikan dengan bantuan pendampingan tim kami.',
        ],
        [
            'code' => '03',
            'title' => '03 / DUKUNGAN SPAREPART TERJAMIN',
            'description' => 'Ketersediaan suku cadang dan teknisi tersertifikasi untuk pemakaian jangka panjang.',
        ],
    ];
@endphp

<section
    id="brand-partners"
    aria-labelledby="brand-partners-title"
    class="relative z-50 overflow-hidden border-y border-[#112428]/10 bg-[#F8F8F6] py-16 sm:py-24"
>
    {{-- Header Rata Tengah. --}}
    <div class="mx-auto mb-12 max-w-3xl px-6 text-center">
        <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#5C6F73]">
            MITRA &amp; MEREK RESMI
        </span>

        <h2
            id="brand-partners-title"
            class="mt-3 text-2xl font-bold leading-tight tracking-tight text-[#112428] sm:text-4xl"
        >
            Didukung oleh <span class="font-serif italic font-normal text-[#0E8A80]">ekosistem merek</span> berstandar global.
        </h2>

        <p class="mt-3 text-xs text-[#5C6F73] sm:text-sm">
            Seluruh unit yang kami kurasi berasal langsung dari distributor resmi dengan jaminan keaslian komponen dan suku cadang.
        </p>
    </div>

    {{-- Dual-Row Infinite Smooth Marquee (60fps GPU-Accelerated). --}}
    <div class="relative">
        {{-- Edge Fade Masks. --}}
        <div
            class="pointer-events-none absolute inset-y-0 left-0 z-10 w-16 bg-gradient-to-r from-[#F8F8F6] to-transparent sm:w-32"
            aria-hidden="true"
        ></div>
        <div
            class="pointer-events-none absolute inset-y-0 right-0 z-10 w-16 bg-gradient-to-r from-transparent to-[#F8F8F6] sm:w-32"
            aria-hidden="true"
        ></div>

        {{-- Baris 1: Bergerak ke Kiri. --}}
        <div class="overflow-hidden">
            <div class="brand-marquee-left flex w-max items-center hover:[animation-play-state:paused]">
                @foreach (range(1, 2) as $copy)
                    <div class="flex shrink-0 items-center gap-4 pr-4" aria-hidden="{{ $copy === 2 ? 'true' : 'false' }}">
                        @foreach ($rowOne as $brand)
                            <div class="flex h-20 w-44 shrink-0 items-center justify-center rounded-2xl border border-[#112428]/8 bg-white px-6 opacity-70 grayscale transition-all duration-300 hover:border-[#0E8A80]/40 hover:opacity-100 hover:grayscale-0 sm:w-52">
                                <span class="inline-flex items-center gap-2.5" style="color: {{ $brand['accent'] }};">
                                    <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" aria-hidden="true">
                                        {!! $brand['icon'] !!}
                                    </svg>
                                    <span class="text-center font-heading text-[11px] font-extrabold uppercase tracking-[0.12em] text-[#112428] sm:text-xs">
                                        {{ $brand['name'] }}
                                    </span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Baris 2: Bergerak ke Kanan. --}}
        <div class="mt-4 overflow-hidden">
            <div class="brand-marquee-right flex w-max items-center hover:[animation-play-state:paused]">
                @foreach (range(1, 2) as $copy)
                    <div class="flex shrink-0 items-center gap-4 pr-4" aria-hidden="{{ $copy === 2 ? 'true' : 'false' }}">
                        @foreach ($rowTwo as $brand)
                            <div class="flex h-20 w-44 shrink-0 items-center justify-center rounded-2xl border border-[#112428]/8 bg-white px-6 opacity-70 grayscale transition-all duration-300 hover:border-[#0E8A80]/40 hover:opacity-100 hover:grayscale-0 sm:w-52">
                                <span class="inline-flex items-center gap-2.5" style="color: {{ $brand['accent'] }};">
                                    <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" aria-hidden="true">
                                        {!! $brand['icon'] !!}
                                    </svg>
                                    <span class="text-center font-heading text-[11px] font-extrabold uppercase leading-tight tracking-[0.1em] text-[#112428] sm:text-xs">
                                        {{ $brand['name'] }}
                                    </span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Bar Jaminan Keaslian 3 Kolom di Bawah Marquee. --}}
    <div class="mx-auto mt-12 max-w-6xl border-t border-[#112428]/10 px-6 pt-10">
        <div class="grid grid-cols-1 gap-6 text-left md:grid-cols-3">
            @foreach ($guarantees as $item)
                <div>
                    <span class="font-mono text-[11px] font-semibold tracking-[0.18em] text-[#0E8A80]">
                        {{ $item['code'] }}
                    </span>
                    <h3 class="mt-2 font-mono text-xs font-bold uppercase tracking-[0.12em] text-[#112428]">
                        {{ $item['title'] }}
                    </h3>
                    <p class="mt-2 text-xs leading-relaxed text-[#5C6F73] sm:text-[13px]">
                        {{ $item['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@pushOnce('head')
    <style>
        @keyframes marquee-left {
            0% {
                transform: translate3d(0, 0, 0);
            }
            100% {
                transform: translate3d(-50%, 0, 0);
            }
        }

        @keyframes marquee-right {
            0% {
                transform: translate3d(-50%, 0, 0);
            }
            100% {
                transform: translate3d(0, 0, 0);
            }
        }

        .brand-marquee-left {
            animation: marquee-left 34s linear infinite;
            will-change: transform;
        }

        .brand-marquee-right {
            animation: marquee-right 36s linear infinite;
            will-change: transform;
        }

        @media (prefers-reduced-motion: reduce) {
            .brand-marquee-left,
            .brand-marquee-right {
                animation: none;
            }
        }
    </style>
@endPushOnce

