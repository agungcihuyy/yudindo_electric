@props([
    'whatsapp' => config('yudindo.brand.whatsapp', '6281234567890'),
])

@php
    $categories = [
        'Semua',
        'Produk & Garansi',
        'Instalasi & Teknis',
        'Pembayaran & Promo',
    ];

    $faqs = [
        [
            'index' => '01',
            'category' => 'Produk & Garansi',
            'question' => 'Apakah semua produk di Yudindo Elektrik bergaransi resmi pabrik?',
            'answer' => 'Ya. Seluruh unit berasal langsung dari prinsipal atau distributor resmi Indonesia dalam kondisi baru tersegel pabrik, lengkap dengan kartu garansi resmi pabrikan dan faktur pembelian yang sah.',
        ],
        [
            'index' => '02',
            'category' => 'Instalasi & Teknis',
            'question' => 'Apakah pembelian AC atau Smart TV sudah termasuk jasa instalasi rapi?',
            'answer' => 'Paket promo dan bundling tertentu sudah mencakup jasa pasang standar, vakum pipa AC, atau pemasangan bracket TV dinding dengan perapihan kabel. Untuk kebutuhan jalur tanam atau material tambahan, estimasi biaya kami sampaikan transparan sebelum pengerjaan.',
        ],
        [
            'index' => '03',
            'category' => 'Instalasi & Teknis',
            'question' => 'Bagaimana cara memastikan kapasitas daya (Watt / PK) sesuai dengan listrik rumah atau kantor saya?',
            'answer' => 'Anda dapat menggunakan widget Gemini AI Advisor atau berkonsultasi langsung dengan tim teknis kami. Cukup informasikan luas ruangan dan kapasitas MCB listrik Anda agar kami rekomendasikan unit inverter atau perangkat berdaya efisien tanpa risiko turun daya.',
        ],
        [
            'index' => '04',
            'category' => 'Instalasi & Teknis',
            'question' => 'Berapa lama proses pengiriman dan jadwal pemasangan setelah pemesanan?',
            'answer' => 'Untuk area dalam kota dengan stok tersedia, pengiriman dan penjadwalan teknisi dapat dilakukan pada hari yang sama atau maksimal 1–2 hari kerja. Untuk pengiriman antarkota, estimasi disesuaikan dengan rute armada dan ekspedisi rekanan.',
        ],
        [
            'index' => '05',
            'category' => 'Pembayaran & Promo',
            'question' => 'Apakah tersedia opsi pembayaran cicilan 0% atau pengadaan untuk kantor/instansi?',
            'answer' => 'Tersedia. Kami mendukung pembayaran cicilan 0% melalui kartu kredit rekanan serta menyediakan faktur pajak, surat penawaran resmi (PO/Invoice), dan harga khusus proyek untuk pengadaan kantor, hotel, maupun instansi.',
        ],
        [
            'index' => '06',
            'category' => 'Produk & Garansi',
            'question' => 'Bagaimana prosedur klaim jika terjadi kendala teknis setelah pemasangan?',
            'answer' => 'Anda cukup menghubungi tim purna jual kami via WhatsApp dengan menyertakan nomor invoice. Teknisi kami akan melakukan pengecekan awal, memproses garansi instalasi Yudindo, atau mendampingi klaim garansi resmi ke service center pabrikan.',
        ],
    ];
@endphp

<section
    id="faq"
    x-data="faqSection(@js($faqs))"
    aria-labelledby="faq-title"
    class="relative z-50 bg-[#F8F8F6] text-[#112428]"
>
    <div class="mx-auto max-w-7xl px-6 py-20 sm:py-28">
        <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-16">
            {{-- Kolom Kiri: Sticky Header & Mini Support Card. --}}
            <div class="lg:sticky lg:top-28 lg:col-span-5">
                <span class="inline-flex items-center gap-2 rounded-full bg-[#EFECE6] px-3.5 py-1.5 font-mono text-[10px] uppercase tracking-[0.18em] text-[#5C6F73]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#0E8A80]" aria-hidden="true"></span>
                    PUSAT BANTUAN &amp; FAQ
                </span>

                <h2
                    id="faq-title"
                    class="mt-4 text-3xl font-bold leading-[1.1] tracking-tight text-[#112428] sm:text-5xl"
                >
                    Pertanyaan yang <span class="font-serif italic font-normal text-[#0E8A80]">Sering</span> Diajukan.
                </h2>

                <p class="mt-4 text-sm leading-relaxed text-[#5C6F73]">
                    Jawaban transparan seputar pemilihan spesifikasi, standar instalasi, hingga jaminan purna jual di Yudindo Elektrik.
                </p>

                {{-- Mini Support Card. --}}
                <div class="mt-8 rounded-[24px] bg-[#0D262D] p-6 text-[#F8F8F6] sm:p-7">
                    <span class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#2DD4BF]">
                        BUTUH REKOMENDASI CEPAT?
                    </span>

                    <p class="mt-3 text-sm leading-relaxed text-[#F8F8F6]/85">
                        Hitung kebutuhan PK AC, kapasitas daya listrik, atau bandingkan dua perangkat langsung bersama asisten kami.
                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        <button
                            type="button"
                            @click="openAdvisor()"
                            class="cursor-pointer rounded-full bg-[#0E8A80] px-4 py-2.5 text-xs font-medium text-white transition-colors hover:bg-[#0D9488]"
                        >
                            Tanya Gemini AI
                        </button>

                        <a
                            href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Halo Yudindo Elektrik, saya ingin berkonsultasi mengenai spesifikasi produk dan instalasi.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="rounded-full border border-white/20 px-4 py-2.5 text-xs font-medium text-white transition-colors hover:border-white"
                        >
                            Chat WhatsApp ↗
                        </a>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Filter Kategori & Accordion Interaktif. --}}
            <div class="lg:col-span-7">
                {{-- Barisan Filter Topik Ringkas. --}}
                <div class="mb-6 flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter topik FAQ">
                    @foreach ($categories as $category)
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="activeCategory === @js($category) ? 'true' : 'false'"
                            @click="selectCategory(@js($category))"
                            :class="activeCategory === @js($category)
                                ? 'bg-[#112428] text-white border-[#112428]'
                                : 'bg-white border-[#112428]/12 text-[#5C6F73] hover:text-[#112428]'"
                            class="cursor-pointer rounded-full border px-4 py-2 text-xs font-medium transition-colors"
                        >
                            {{ $category }}
                        </button>
                    @endforeach
                </div>

                {{-- Daftar Pertanyaan Accordion. --}}
                <div class="space-y-3.5">
                    <template x-for="item in filteredFaqs" :key="item.index">
                        <article
                            class="rounded-2xl border bg-white px-6 py-5 transition-colors"
                            :class="openIndex === item.index ? 'border-[#0E8A80]/40' : 'border-[#112428]/8'"
                        >
                            <button
                                type="button"
                                @click="toggle(item.index)"
                                :aria-expanded="openIndex === item.index ? 'true' : 'false'"
                                :aria-controls="'faq-panel-' + item.index"
                                class="flex w-full cursor-pointer items-center justify-between gap-4 text-left"
                            >
                                <span class="flex items-start gap-3.5">
                                    <span class="mt-0.5 shrink-0 font-mono text-xs font-semibold text-[#0E8A80]" x-text="item.index"></span>
                                    <span class="text-sm font-bold leading-snug text-[#112428] sm:text-base" x-text="item.question"></span>
                                </span>

                                <span
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#112428]/10 bg-[#F8F8F6] text-[#112428] transition-transform duration-300"
                                    :class="openIndex === item.index ? 'rotate-45' : 'rotate-0'"
                                    aria-hidden="true"
                                >
                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                        <path d="M12 5v14M5 12h14" />
                                    </svg>
                                </span>
                            </button>

                            <div
                                :id="'faq-panel-' + item.index"
                                class="grid transition-[grid-template-rows] duration-300 ease-out"
                                :class="openIndex === item.index ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'"
                            >
                                <div class="overflow-hidden">
                                    <p class="pt-3.5 pl-8 text-xs leading-relaxed text-[#5C6F73] sm:text-sm" x-text="item.answer"></p>
                                </div>
                            </div>
                        </article>
                    </template>
                </div>
            </div>
        </div>
    </div>
</section>

@pushOnce('scripts')
    <script>
        const registerFaqSection = () => {
            Alpine.data('faqSection', (faqs = []) => ({
                faqs,
                activeCategory: 'Semua',
                openIndex: faqs[0]?.index ?? null,

                get filteredFaqs() {
                    if (this.activeCategory === 'Semua') {
                        return this.faqs;
                    }

                    return this.faqs.filter((item) => item.category === this.activeCategory);
                },

                selectCategory(category) {
                    this.activeCategory = category;

                    const visible = this.filteredFaqs;

                    if (! visible.some((item) => item.index === this.openIndex)) {
                        this.openIndex = visible[0]?.index ?? null;
                    }
                },

                toggle(index) {
                    this.openIndex = this.openIndex === index ? null : index;
                },

                openAdvisor() {
                    window.dispatchEvent(new CustomEvent('advisor:ask', {
                        detail: {
                            message: 'Halo, bantu saya menghitung kebutuhan PK AC, kapasitas daya listrik, atau membandingkan dua perangkat elektronik.',
                        },
                    }));
                },
            }));
        };

        if (window.Alpine && typeof window.Alpine.data === 'function') {
            registerFaqSection();
        } else {
            document.addEventListener('alpine:init', registerFaqSection);
        }
    </script>
@endPushOnce
