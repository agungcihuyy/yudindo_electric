@props([
    'whatsapp' => config('yudindo.brand.whatsapp', '6281234567890'),
])

@php
    $faqs = [
        [
            'question' => 'Produk elektronik apa saja yang tersedia di Yudindo Elektrik?',
            'answer' => 'Kami menyediakan kurasi perangkat elektronik untuk hunian dan ruang kerja modern, mulai dari AC Inverter hemat daya, Smart TV 4K/OLED, sistem Home Audio, Air Purifier HEPA-13, hingga monitor kerja dan perlengkapan studio berstandar resmi.',
        ],
        [
            'question' => 'Bagaimana proses kurasi dan pemilihan unit sebelum dijual?',
            'answer' => 'Setiap seri produk melalui pengecekan efisiensi daya, tingkat kebisingan, kualitas komponen, serta ketersediaan suku cadang dan pusat layanan resmi di Indonesia. Kami hanya menghadirkan unit baru tersegel pabrik dari distributor resmi.',
        ],
        [
            'question' => 'Apakah Yudindo Elektrik melayani pengadaan perangkat untuk kantor dan ruang usaha?',
            'answer' => 'Ya. Kami melayani pengadaan untuk kantor, studio kreatif, hotel, kafe, dan proyek komersial lengkap dengan surat penawaran resmi, faktur pajak, penjadwalan instalasi bertahap, serta harga khusus pengadaan.',
        ],
        [
            'question' => 'Apa yang membedakan Yudindo Elektrik dari toko elektronik pada umumnya?',
            'answer' => 'Kami menggabungkan kurasi produk berstandar tinggi dengan konsultasi spesifikasi berbasis kebutuhan ruang, standar instalasi presisi tanpa kabel berantakan, serta pendampingan purna jual langsung yang responsif setelah unit terpasang.',
        ],
        [
            'question' => 'Berapa lama estimasi pengiriman dan jadwal pemasangan unit di lokasi?',
            'answer' => 'Untuk unit ready stock di area layanan utama, pengiriman dan pemasangan oleh teknisi kami dapat dijadwalkan pada hari yang sama atau dalam 1–2 hari kerja. Untuk pengiriman antarkota, estimasi diinformasikan transparan sebelum konfirmasi.',
        ],
        [
            'question' => 'Apakah harga unit sudah termasuk biaya instalasi rapi dan material standar?',
            'answer' => 'Paket bundling dan penawaran spesial tertentu sudah termasuk jasa pemasangan standar dan vakum instalasi. Untuk kebutuhan panjang pipa ekstra, jalur tanam, atau bracket khusus, seluruh rincian biaya kami sampaikan di awal tanpa biaya tersembunyi.',
        ],
        [
            'question' => 'Apakah tersedia pendampingan purna jual dan klaim garansi resmi?',
            'answer' => 'Setiap pembelian dilengkapi garansi resmi pabrikan dan garansi kerapian instalasi dari Yudindo Elektrik. Jika terjadi kendala teknis, tim kami membantu pengecekan awal hingga koordinasi klaim ke service center resmi.',
        ],
        [
            'question' => 'Bagaimana cara memulai konsultasi untuk menentukan spesifikasi yang tepat?',
            'answer' => 'Anda dapat langsung mengklik tombol Konsultasi Advisor untuk berdiskusi dengan Gemini AI Advisor kami mengenai luas ruangan dan kapasitas daya listrik, atau menghubungi tim konsultan kami via WhatsApp.',
        ],
    ];
@endphp

<section
    id="faq"
    x-data="{ activeFaq: 3 }"
    aria-labelledby="faq-title"
    class="relative isolate overflow-hidden bg-[#F8F8F6] py-24 text-[#112428] sm:py-32 lg:pb-44"
>
    {{-- Wireframe menempel di tepi kiri halaman dan memanjang hingga hampir menyentuh isian FAQ. --}}
    <img
        src="{{ asset('images/faq-wireframe-ribbon.png') }}"
        alt=""
        aria-hidden="true"
        draggable="false"
        class="pointer-events-none absolute left-0 top-[300px] z-0 hidden w-[38vw] max-w-[560px] select-none object-contain opacity-85 lg:block xl:top-[290px]"
    >

    <div class="relative z-10 mx-auto grid max-w-7xl grid-cols-1 items-start gap-12 px-6 lg:grid-cols-12 lg:gap-16">
        {{-- Kolom Kiri: Headline Tegas & Dual CTA. --}}
        <div class="lg:col-span-5">
            <h2
                id="faq-title"
                class="text-3xl font-bold leading-[1.12] tracking-tight text-[#112428] sm:text-4xl lg:text-[42px]"
            >
                <span class="block">Pertanyaan yang</span>
                <span class="block">sering diajukan</span>
            </h2>

            <p class="mt-4 max-w-sm text-xs leading-relaxed text-[#5C6F73] sm:text-sm">
                Punya pertanyaan lebih lanjut? Hubungi tim konsultan kami atau jadwalkan diskusi langsung bersama spesialis produk.
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a
                    href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Halo Yudindo Elektrik, saya ingin berkonsultasi mengenai produk dan instalasi.') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-[#0E8A80] px-4 py-2.5 text-xs font-medium text-white shadow-2xs transition-colors hover:bg-[#0D9488]"
                >
                    <span>Hubungi Tim Kami</span>
                    <span aria-hidden="true">›</span>
                </a>

                <button
                    type="button"
                    @click="$dispatch('advisor:ask', { message: 'Halo, bantu saya memilih spesifikasi produk elektronik yang sesuai dengan kebutuhan ruang dan daya listrik saya.' })"
                    class="inline-flex cursor-pointer items-center gap-2.5 rounded-lg border border-[#112428]/12 bg-white py-1.5 pl-1.5 pr-4 text-xs font-medium text-[#112428] shadow-2xs transition-colors hover:bg-[#F3F4F0]"
                >
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#112428] text-[10px] font-bold text-[#2DD4BF]" aria-hidden="true">
                        AI
                    </span>
                    <span>Konsultasi Advisor ›</span>
                </button>
            </div>
        </div>

        {{-- Kolom Kanan: Clean Hairline Accordion. --}}
        <div class="divide-y divide-[#112428]/10 border-b border-[#112428]/10 lg:col-span-7">
            @foreach ($faqs as $index => $faq)
                <div class="py-5 first:pt-1">
                    <button
                        type="button"
                        @click="activeFaq = activeFaq === {{ $index }} ? null : {{ $index }}"
                        :aria-expanded="activeFaq === {{ $index }} ? 'true' : 'false'"
                        aria-controls="faq-answer-{{ $index }}"
                        class="group flex w-full cursor-pointer items-center justify-between gap-6 text-left"
                    >
                        <span class="text-sm font-semibold text-[#112428] transition-colors group-hover:text-[#0E8A80] sm:text-[15px]">
                            {{ $faq['question'] }}
                        </span>

                        <span
                            class="shrink-0 text-lg font-normal leading-none transition-colors"
                            :class="activeFaq === {{ $index }} ? 'text-[#0E8A80]' : 'text-[#112428]/70'"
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
                            <p class="pb-1 pr-8 pt-3 text-xs leading-relaxed text-[#5C6F73] sm:text-sm">
                                {{ $faq['answer'] }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
