@props([
    'deadline' => now()->addDays(7)->toIso8601String(),
    'whatsapp' => config('yudindo.brand.whatsapp', '6281234567890'),
    'voucher' => 'YUDINDO25',
])

<section
    id="penawaran"
    x-data="specialOffers(@js($deadline), @js($voucher))"
    aria-labelledby="special-offers-title"
    class="relative z-40 w-full bg-[#F8F8F6]"
>
    <div class="mx-auto max-w-7xl px-6 py-20 sm:py-28">
        {{-- Header editorial + countdown penawaran. --}}
        <div class="mb-12 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-[#E2F1EC] px-3.5 py-1.5 font-mono text-[10px] uppercase tracking-[0.18em] text-[#0F766E]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#0F766E]" aria-hidden="true"></span>
                    PENAWARAN TERBATAS
                </span>

                <h2
                    id="special-offers-title"
                    class="mt-4 text-3xl font-bold leading-[1.1] tracking-tight text-[#112428] sm:text-5xl"
                >
                    Penawaran <span class="font-serif italic font-normal text-[#0E8A80]">Eksklusif</span> untuk Upgrade Ruang Anda.
                </h2>
            </div>

            <div class="flex flex-col gap-2 lg:items-end">
                <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#5C6F73]">BERAKHIR DALAM</span>

                <div
                    class="flex items-center gap-4 rounded-2xl border border-[#112428]/10 bg-white px-5 py-3.5 shadow-[0_2px_10px_rgba(17,36,40,0.03)]"
                    role="timer"
                    aria-label="Sisa waktu penawaran"
                >
                    <template x-for="unit in units" :key="unit.label">
                        <div class="flex min-w-[42px] flex-col items-center">
                            <span class="font-mono text-xl font-bold tabular-nums text-[#112428] sm:text-2xl" x-text="unit.value"></span>
                            <span class="mt-1 font-mono text-[9px] uppercase tracking-[0.14em] text-[#5C6F73]" x-text="unit.label"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Bento deck: satu kartu flagship gelap + dua kartu promo kontras. --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Kartu 1 — Flagship Bundle. --}}
            <article class="relative flex flex-col justify-between overflow-hidden rounded-[28px] bg-[#0D262D] p-7 text-[#F8F8F6] sm:p-10 lg:col-span-7">
                <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-[#0E8A80]/25 blur-3xl" aria-hidden="true"></div>

                {{-- Ilustrasi cutout perangkat. --}}
                <div class="pointer-events-none absolute right-0 top-20 w-40 opacity-20 sm:right-6 sm:top-28 sm:w-56 sm:opacity-100 lg:w-64" aria-hidden="true">
                    <svg viewBox="0 0 260 320" class="h-auto w-full drop-shadow-[0_16px_24px_rgba(0,0,0,0.35)]" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="promo-ac-body" x1="130" y1="18" x2="130" y2="90" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#FFFFFF" />
                                <stop offset="1" stop-color="#D9E9E5" />
                            </linearGradient>
                            <linearGradient id="promo-purifier-body" x1="130" y1="126" x2="130" y2="294" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#FFFFFF" />
                                <stop offset="1" stop-color="#DCEAE7" />
                            </linearGradient>
                        </defs>

                        <rect x="16" y="18" width="228" height="72" rx="20" fill="url(#promo-ac-body)" />
                        <rect x="16.75" y="18.75" width="226.5" height="70.5" rx="19.25" stroke="#FFFFFF" stroke-opacity=".65" stroke-width="1.5" />
                        <rect x="40" y="40" width="180" height="12" rx="6" fill="#0D262D" fill-opacity=".08" />
                        <path d="M46 60h168" stroke="#0D262D" stroke-opacity=".16" stroke-width="3" stroke-linecap="round" />
                        <path d="M46 72h168" stroke="#0D262D" stroke-opacity=".1" stroke-width="3" stroke-linecap="round" />
                        <circle cx="222" cy="74" r="3.5" fill="#2DD4BF" />

                        <path d="M58 112c-8 11 8 16 0 27" stroke="#2DD4BF" stroke-opacity=".55" stroke-width="3" stroke-linecap="round" />
                        <path d="M202 112c8 11-8 16 0 27" stroke="#2DD4BF" stroke-opacity=".35" stroke-width="3" stroke-linecap="round" />

                        <ellipse cx="130" cy="300" rx="60" ry="10" fill="#000000" fill-opacity=".24" />
                        <rect x="76" y="126" width="108" height="168" rx="26" fill="url(#promo-purifier-body)" />
                        <rect x="76.75" y="126.75" width="106.5" height="166.5" rx="25.25" stroke="#FFFFFF" stroke-opacity=".6" stroke-width="1.5" />
                        <circle cx="130" cy="198" r="38" fill="#0D262D" fill-opacity=".05" />
                        <circle cx="130" cy="198" r="30" stroke="#0D262D" stroke-opacity=".16" stroke-width="3" stroke-dasharray="2 6" stroke-linecap="round" />
                        <circle cx="130" cy="198" r="6" fill="#0E8A80" />
                        <circle cx="130" cy="150" r="3" fill="#2DD4BF" />
                        <rect x="108" y="258" width="44" height="8" rx="4" fill="#0D262D" fill-opacity=".12" />
                    </svg>
                </div>

                <div class="relative z-10">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#2DD4BF]">PAKET BUNDLING UNGGULAN</span>
                        <span class="rounded-full border border-[#2DD4BF]/30 bg-[#0E8A80]/25 px-3 py-1 font-mono text-[10px] text-[#2DD4BF]">HEMAT RP 1.150.000</span>
                    </div>

                    <div class="mt-8 max-w-[22rem] sm:max-w-[58%]">
                        <h3 class="mt-4 text-2xl font-bold leading-tight sm:text-3xl">Paket Ruang Kerja Dingin &amp; Senyap</h3>
                        <p class="mt-3 text-sm leading-6 text-[#F8F8F6]/70">
                            AC Inverter 1 PK + Air Purifier H13 + Gratis Jasa Instalasi &amp; Vakum Pipa.
                        </p>
                    </div>
                </div>

                <div class="relative z-10 mt-8 flex flex-col gap-5 border-t border-white/10 pt-6 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs tabular-nums text-slate-400 line-through">Rp 6.800.000</p>
                        <p class="mt-1 text-2xl font-bold tabular-nums text-white sm:text-3xl">Rp 5.650.000</p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <button
                            type="button"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full border border-dashed border-white/30 bg-white/5 px-4 py-3 font-mono text-[10px] uppercase tracking-[0.14em] text-[#F8F8F6] transition hover:border-[#2DD4BF]/60 hover:bg-white/10"
                            @click="copyVoucher()"
                            :aria-label="voucherCopied ? 'Kode voucher tersalin' : 'Salin kode voucher {{ $voucher }}'"
                        >
                            <span class="min-w-[104px] text-center" x-text="voucherCopied ? 'Kode Tersalin ✓' : 'Salin Kode Voucher'"></span>
                            <span class="rounded-full bg-white/10 px-2.5 py-1 tracking-[0.18em] text-[#2DD4BF]">{{ $voucher }}</span>
                        </button>

                        <a
                            href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Halo Yudindo Elektrik, saya ingin klaim Paket Ruang Kerja Dingin & Senyap (AC Inverter 1 PK + Air Purifier H13) dengan voucher ' . $voucher . '.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0E8A80] px-5 py-3 text-xs font-medium text-white transition-all hover:bg-[#0D9488]"
                        >
                            Klaim Paket via WhatsApp
                            <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </div>

                <span class="sr-only" aria-live="polite" x-text="voucherCopied ? 'Kode voucher berhasil disalin.' : ''"></span>
            </article>

            {{-- Kolom kanan — Kartu 2 & 3. --}}
            <div class="flex flex-col gap-6 lg:col-span-5">
                {{-- Kartu 2 — Crisp White. --}}
                <article class="flex flex-1 flex-col justify-between rounded-[28px] border border-[#112428]/10 bg-white p-7 shadow-[0_2px_10px_rgba(17,36,40,0.03)]">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#0E8A80]">HIBURAN RUMAH</span>
                            <span class="rounded-full bg-[#E2F1EC] px-3 py-1 font-mono text-[10px] text-[#0F766E]">HEMAT RP 650.000</span>
                        </div>

                        <h3 class="mt-4 text-xl font-bold leading-snug text-[#112428] sm:text-2xl">
                            Bundling Smart TV 4K 55" + Home Audio
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#5C6F73]">
                            Gratis Bracket Dinding &amp; Kalibrasi Suara.
                        </p>

                        <div class="mt-5 flex flex-wrap items-end gap-x-3 gap-y-1">
                            <p class="text-2xl font-bold tabular-nums text-[#112428]">Rp 9.490.000</p>
                            <p class="pb-1 text-xs tabular-nums text-[#94A3B8] line-through">Rp 10.140.000</p>
                        </div>
                    </div>

                    <a
                        href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Halo Yudindo Elektrik, saya tertarik dengan Bundling Smart TV 4K 55" + Home Audio (Rp 9.490.000).') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-6 inline-flex items-center justify-center gap-2 rounded-full border border-[#112428]/15 px-5 py-3 text-xs font-semibold text-[#112428] transition hover:border-[#0E8A80] hover:bg-[#0E8A80] hover:text-white"
                    >
                        Ambil Penawaran
                        <span aria-hidden="true">↗</span>
                    </a>
                </article>

                {{-- Kartu 3 — Soft Mint Sage. --}}
                <article class="flex flex-1 flex-col justify-between rounded-[28px] border border-[#0E8A80]/15 bg-[#E5F0EC] p-7">
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#0F766E]">LAYANAN &amp; PERAWATAN</span>

                        <h3 class="mt-4 text-xl font-bold leading-snug text-[#112428] sm:text-2xl">
                            Diskon 30% Servis Berkala &amp; Tukar Tambah
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#5C6F73]">
                            Tukar perangkat lama Anda dengan potongan langsung di tempat. Teknisi kami mengecek kondisi unit, menghitung nilai tukar, dan menyelesaikan penggantian dalam satu kunjungan.
                        </p>
                    </div>

                    <a
                        href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Halo Yudindo Elektrik, saya ingin menjadwalkan teknisi untuk servis berkala / tukar tambah perangkat.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-6 inline-flex items-center justify-center gap-2 rounded-full bg-[#0F766E] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#0E8A80]"
                    >
                        Jadwalkan Teknisi
                        <span aria-hidden="true">→</span>
                    </a>
                </article>
            </div>
        </div>
    </div>
</section>

@pushOnce('scripts')
    <script>
        const registerSpecialOffers = () => {
            Alpine.data('specialOffers', (deadline = null, voucher = 'YUDINDO25') => ({
                deadline,
                voucher,
                remaining: { days: 0, hours: 0, minutes: 0, seconds: 0 },
                intervalId: null,
                voucherCopied: false,
                copiedTimeout: null,

                init() {
                    this.tick();
                    this.intervalId = window.setInterval(() => this.tick(), 1000);
                },

                destroy() {
                    if (this.intervalId) {
                        window.clearInterval(this.intervalId);
                    }

                    if (this.copiedTimeout) {
                        window.clearTimeout(this.copiedTimeout);
                    }
                },

                get units() {
                    return [
                        { label: 'HARI', value: this.pad(this.remaining.days) },
                        { label: 'JAM', value: this.pad(this.remaining.hours) },
                        { label: 'MENIT', value: this.pad(this.remaining.minutes) },
                        { label: 'DETIK', value: this.pad(this.remaining.seconds) },
                    ];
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

                pad(value) {
                    return String(value).padStart(2, '0');
                },

                async copyVoucher() {
                    try {
                        if (navigator.clipboard && window.isSecureContext) {
                            await navigator.clipboard.writeText(this.voucher);
                        } else {
                            this.copyWithFallback(this.voucher);
                        }
                    } catch (error) {
                        this.copyWithFallback(this.voucher);
                    }

                    this.voucherCopied = true;

                    if (this.copiedTimeout) {
                        window.clearTimeout(this.copiedTimeout);
                    }

                    this.copiedTimeout = window.setTimeout(() => {
                        this.voucherCopied = false;
                    }, 2000);
                },

                copyWithFallback(text) {
                    const field = document.createElement('textarea');
                    field.value = text;
                    field.setAttribute('readonly', '');
                    field.style.position = 'fixed';
                    field.style.opacity = '0';
                    document.body.appendChild(field);
                    field.select();
                    document.execCommand('copy');
                    document.body.removeChild(field);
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
