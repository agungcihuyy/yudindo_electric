@props([
    'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
])

@php
    $faqs = [
        [
            'question' => 'Produk elektronik apa saja yang tersedia di Yudindo Elektrik?',
            'question_en' => 'What electronic products are available at Yudindo Elektrik?',
            'answer' => 'Kami menyediakan kurasi perangkat elektronik untuk hunian dan ruang kerja modern, mulai dari Kipas Angin hemat daya, Perlengkapan Listrik, sistem Home Audio, Lampu LED, hingga TV dan perlengkapan elektrik berstandar resmi.',
            'answer_en' => 'We offer curated electronics for modern homes and workspaces, from energy-saving fans, electrical gear, home audio, and LED lighting to TVs and certified accessories.',
        ],
        [
            'question' => 'Bagaimana proses kurasi dan pemilihan unit sebelum dijual?',
            'question_en' => 'How do you curate and inspect units before selling them?',
            'answer' => 'Setiap seri produk melalui pengecekan efisiensi daya, tingkat kebisingan, kualitas komponen, serta ketersediaan suku cadang dan pusat layanan resmi di Indonesia. Kami hanya menghadirkan unit baru tersegel pabrik dari distributor resmi.',
            'answer_en' => 'Every product line is evaluated for energy efficiency, noise levels, build quality, and official service center availability in Indonesia. We only carry factory-sealed units from authorized distributors.',
        ],
        [
            'question' => 'Bagaimana kualitas produk elektronik di Yudindo Elektrik?',
            'question_en' => 'What is the quality standard of electronics at Yudindo Elektrik?',
            'answer' => 'Semua produk yang kami jual merupakan unit baru 100% original dari merek terpercaya, hemat daya, dan telah melalui pengecekan kualitas sebelum dikirim ke lokasi Anda.',
            'answer_en' => 'All products we sell are 100% original, brand-new units from trusted brands, energy-efficient, and quality-checked before shipping to your location.',
        ],
        [
            'question' => 'Apa yang membedakan Yudindo Elektrik dari toko elektronik pada umumnya?',
            'question_en' => 'What sets Yudindo Elektrik apart from typical electronics stores?',
            'answer' => 'Kami menekankan pengalaman konsultasi dan layanan purna jual. Setiap pembelian dilengkapi garansi resmi pabrikan, garansi kerapian instalasi, serta pendampingan teknis untuk klaim garansi. Tim kami siap membantu pemilihan spesifikasi yang sesuai dengan kebutuhan ruang dan kapasitas daya listrik.',
            'answer_en' => 'We prioritize consultation and after-sales care. Every purchase includes official manufacturer warranty, installation neatness guarantee, and technical assistance for warranty claims. Our team helps match specs to your room and power capacity.',
        ],
        [
            'question' => 'Berapa lama estimasi pengiriman dan jadwal pemasangan unit di lokasi?',
            'question_en' => 'How long does delivery and on-site installation take?',
            'answer' => 'Untuk unit ready stock di area layanan utama, pengiriman dan pemasangan oleh teknisi kami dapat dijadwalkan pada hari yang sama atau dalam 1–2 hari kerja. Untuk pengiriman antarkota, estimasi diinformasikan transparan sebelum konfirmasi.',
            'answer_en' => 'For ready-stock units in our primary coverage area, delivery and technician installation can be scheduled same-day or within 1–2 business days. For intercity shipping, estimates are shared transparently before confirmation.',
        ],
        [
            'question' => 'Apakah harga unit sudah termasuk biaya instalasi rapi dan material standar?',
            'question_en' => 'Does the unit price include neat installation and standard materials?',
            'answer' => 'Paket bundling dan penawaran spesial tertentu sudah termasuk jasa pemasangan standar dan vakum instalasi. Untuk kebutuhan panjang pipa ekstra, jalur tanam, atau bracket khusus, seluruh rincian biaya kami sampaikan di awal tanpa biaya tersembunyi.',
            'answer_en' => 'Selected bundles and special offers include standard installation. For extra cable/pipe lengths, concealed routing, or custom brackets, all costs are quoted upfront with zero hidden fees.',
        ],
        [
            'question' => 'Apakah tersedia pendampingan purna jual dan klaim garansi resmi?',
            'question_en' => 'Do you provide after-sales support and official warranty claim assistance?',
            'answer' => 'Setiap pembelian dilengkapi garansi resmi pabrikan dan garansi kerapian instalasi dari Yudindo Elektrik. Jika terjadi kendala teknis, tim kami membantu pengecekan awal hingga koordinasi klaim ke service center resmi.',
            'answer_en' => 'Every purchase comes with official manufacturer warranty and Yudindo Elektrik’s installation guarantee. If any issue arises, our team assists with initial checks through official service center coordination.',
        ],
        [
            'question' => 'Bagaimana cara memulai konsultasi untuk menentukan spesifikasi yang tepat?',
            'question_en' => 'How do I start a consultation to find the right specifications?',
            'answer' => 'Anda dapat langsung mengklik tombol Konsultasi Advisor untuk berdiskusi dengan Gemini AI Advisor kami mengenai luas ruangan dan kapasitas daya listrik, atau menghubungi tim konsultan kami via WhatsApp.',
            'answer_en' => 'Click the Consult Advisor button to chat with our Gemini AI Advisor about your room size and power capacity, or reach our consultant team directly via WhatsApp.',
        ],
    ];
@endphp

<section
    id="faq"
    x-data="{ activeFaq: 3 }"
    aria-labelledby="faq-title"
    class="relative isolate overflow-hidden bg-[#F8F8F6] py-24 text-[#112428] transition-colors duration-300 dark:bg-[#0B1215] dark:text-[#F4F4F1] sm:py-32 lg:pb-44"
>
    {{-- Wireframe menempel di tepi kiri halaman dan memanjang hingga hampir menyentuh isian FAQ. --}}
    <img
        src="{{ asset('images/faq-wireframe-ribbon.png') }}"
        alt=""
        aria-hidden="true"
        draggable="false"
        class="pointer-events-none absolute left-0 top-[300px] z-0 hidden w-[38vw] max-w-[560px] select-none object-contain opacity-85 lg:block xl:top-[290px]"
    >

    <div x-data="scrollReveal()" data-reveal-group class="relative z-10 mx-auto grid max-w-7xl grid-cols-1 items-start gap-12 px-6 lg:grid-cols-12 lg:gap-16">
        {{-- Kolom Kiri: Headline Tegas & Dual CTA. --}}
        <div data-reveal="slide-left" class="lg:col-span-5">
            <h2
                id="faq-title"
                class="text-3xl font-bold leading-[1.12] tracking-tight text-[#112428] dark:text-[#F4F4F1] sm:text-4xl lg:text-[42px]"
            >
                <span class="block" x-text="$store.prefs.t('faq.titleLine1')">Pertanyaan yang</span>
                <span class="block">
                    <span x-show="$store.prefs.t('faq.titleLine2Prefix')" x-text="$store.prefs.t('faq.titleLine2Prefix')">sering</span>
                    <span class="font-serif text-[1.08em] font-normal italic tracking-[-0.02em] text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.t('faq.titleLine2Accent')">diajukan</span>
                </span>
            </h2>

            <p class="mt-4 max-w-sm text-xs leading-relaxed text-[#5C6F73] dark:text-slate-400 sm:text-sm" x-text="$store.prefs.t('faq.subtitle')">
                Punya pertanyaan lebih lanjut? Hubungi tim konsultan kami atau jadwalkan diskusi langsung bersama spesialis produk.
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a
                    href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Halo Yudindo Elektrik, saya ingin berkonsultasi mengenai produk dan instalasi.') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-[#0E8A80] px-4 py-2.5 text-xs font-medium text-white shadow-2xs transition-colors hover:bg-[#0E8A80]"
                >
                    <span x-text="$store.prefs.t('faq.contactTeam')">Hubungi Tim Kami</span>
                    <span aria-hidden="true">›</span>
                </a>

                <button
                    type="button"
                    @click="$dispatch('advisor:ask', { message: $store.prefs.isEn ? 'Hi, please help me pick electronic product specs that fit my room and power capacity.' : 'Halo, bantu saya memilih spesifikasi produk elektronik yang sesuai dengan kebutuhan ruang dan daya listrik saya.' })"
                    class="inline-flex cursor-pointer items-center gap-2.5 rounded-lg border border-[#112428]/12 dark:border-white/15 bg-white dark:bg-[#131E24] py-1.5 pl-1.5 pr-4 text-xs font-medium text-[#112428] dark:text-[#F4F4F1] shadow-2xs transition-colors hover:bg-[#F4F4F1] dark:hover:bg-[#1A2A32]"
                >
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="faq-gemini-logo" x1="2" y1="2" x2="22" y2="22" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#4E8CFF"></stop>
                                    <stop offset="0.5" stop-color="#9B72CB"></stop>
                                    <stop offset="1" stop-color="#E8710A"></stop>
                                </linearGradient>
                            </defs>
                            <path d="M12 0C12 6.627 6.627 12 0 12c6.627 0 12 5.373 12 12 0-6.627 5.373-12 12-12-6.627 0-12-5.373-12-12Z" fill="url(#faq-gemini-logo)"></path>
                        </svg>
                    </span>
                    <span x-text="$store.prefs.t('faq.consultAdvisor')">Konsultasi Advisor ›</span>
                </button>
            </div>
        </div>

        {{-- Kolom Kanan: Clean Hairline Accordion. --}}
        <div class="divide-y divide-[#112428]/10 border-b border-[#112428]/10 dark:border-white/10 lg:col-span-7">
            @foreach ($faqs as $index => $faq)
                <div data-reveal="slide-right" class="py-5 first:pt-1">
                    <button
                        type="button"
                        @click="activeFaq = activeFaq === {{ $index }} ? null : {{ $index }}"
                        :aria-expanded="activeFaq === {{ $index }} ? 'true' : 'false'"
                        aria-controls="faq-answer-{{ $index }}"
                        class="group flex w-full cursor-pointer items-center justify-between gap-6 text-left"
                    >
                        <span
                            class="text-sm font-semibold text-[#112428] dark:text-[#F4F4F1] transition-colors group-hover:text-[#0E8A80] sm:text-[15px]"
                            x-text="$store.prefs.pick(@js($faq['question']), @js($faq['question_en']))"
                        >
                            {{ $faq['question'] }}
                        </span>

                        <span
                            class="shrink-0 text-lg font-normal leading-none transition-colors"
                            :class="activeFaq === {{ $index }} ? 'text-[#0E8A80]' : 'text-[#112428] dark:text-[#F4F4F1]/70'"
                            x-text="activeFaq === {{ $index }} ? '−' : '+'"
                            aria-hidden="true"
                        ></span>
                    </button>

                    <div
                        id="faq-answer-{{ $index }}"
                        class="grid transition-[grid-template-rows] duration-300 ease-out"
                        :class="activeFaq === {{ $index }} ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'"
                    >
                        <div class="overflow-hidden">
                            <p
                                class="pb-1 pr-8 pt-3 text-xs leading-relaxed text-[#5C6F73] dark:text-slate-400 sm:text-sm"
                                x-text="$store.prefs.pick(@js($faq['answer']), @js($faq['answer_en']))"
                            >
                                {{ $faq['answer'] }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
