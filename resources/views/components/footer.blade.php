@php
    $contact = config('yudindo.brand', []);
@endphp

<footer
    class="relative z-50 -mt-8 overflow-hidden bg-gradient-to-b from-[#0C181C] via-[#09191F] to-[#071216] pt-20 pb-12 text-[#F8F8F6] sm:-mt-10 sm:pt-24 sm:pb-14"
    style="clip-path: ellipse(160% 103% at 50% 103%); -webkit-clip-path: ellipse(160% 103% at 50% 103%);"
>
    {{-- Pendaran lembut di lengkungan atas footer agar transisi dari kanvas terang terasa halus. --}}
    <div
        class="pointer-events-none absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-[#2DD4BF]/10 via-white/[0.02] to-transparent"
        aria-hidden="true"
    ></div>

    <div x-data="scrollReveal()" data-reveal-group class="container-editorial relative z-10">
        <div class="grid gap-10 lg:grid-cols-[1.3fr_0.7fr_0.7fr_1fr]">
            <div data-reveal>
                <a href="{{ route('home') }}" class="inline-flex items-center rounded-xl bg-white/95 px-3.5 py-2 shadow-xs" aria-label="Yudindo Elektrik">
                    <img
                        src="{{ asset('images/yudindo-logo.png') }}"
                        alt="Yudindo Elektrik"
                        width="480"
                        height="156"
                        class="h-10 w-auto object-contain"
                        loading="lazy"
                        decoding="async"
                    >
                </a>
                <p class="mt-5 max-w-xs text-[13px] leading-6 text-white/65">
                    Elektronik untuk hunian dan kerja modern, dengan garansi resmi serta pelayanan yang bisa diandalkan.
                </p>
                <p class="mt-6 font-mono text-[9.5px] uppercase tracking-[0.18em] text-[#2DD4BF]">
                    Denpasar Selatan · Bali · Indonesia
                </p>
            </div>

            <div data-reveal>
                <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.2em] text-white/45">Jelajahi</p>
                <ul class="mt-4 space-y-2.5 text-[13px] text-white/70">
                    <li><a href="#our-story" class="transition hover:text-[#2DD4BF]">Tentang Yudindo</a></li>
                    <li><a href="#produk" class="transition hover:text-[#2DD4BF]">Koleksi Produk</a></li>
                    <li><a href="#penawaran" class="transition hover:text-[#2DD4BF]">Special Offers</a></li>
                    <li><a href="#faq" class="transition hover:text-[#2DD4BF]">FAQ</a></li>
                    <li><a href="#locations" class="transition hover:text-[#2DD4BF]">Lokasi Gerai</a></li>
                </ul>
            </div>

            <div data-reveal>
                <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.2em] text-white/45">Bantuan</p>
                <ul class="mt-4 space-y-2.5 text-[13px] text-white/70">
                    <li><a href="#faq" class="transition hover:text-[#2DD4BF]">Pusat Bantuan</a></li>
                    <li><a href="https://wa.me/{{ $contact['whatsapp'] ?? '6281234567890' }}" target="_blank" rel="noopener noreferrer" class="transition hover:text-[#2DD4BF]">WhatsApp</a></li>
                    <li><a href="mailto:{{ $contact['email'] ?? 'hello@yudindoelektrik.co.id' }}" class="transition hover:text-[#2DD4BF]">{{ $contact['email'] ?? 'hello@yudindoelektrik.co.id' }}</a></li>
                </ul>
            </div>

            <div data-reveal>
                <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.2em] text-white/45">Kunjungi</p>
                <p class="mt-4 text-[13px] leading-6 text-white/70">
                    Yudindo Electric Pedungan<br>
                    Jl. Pulau Belitung, Pedungan<br>
                    Denpasar Selatan, Bali 80222
                </p>
                <a
                    href="https://maps.app.goo.gl/ogGLnQ7ies8vqHd38"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/[0.06] px-4 py-2 text-[11px] font-semibold text-white transition hover:border-[#2DD4BF] hover:bg-[#0E8A80]"
                >
                    <span>Buka Google Maps</span>
                    <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>

        <div data-reveal class="mt-12 flex flex-col gap-4 border-t border-white/10 pt-6 font-mono text-[9px] uppercase tracking-[0.18em] text-white/45 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} Yudindo Elektrik. Seluruh hak cipta dilindungi.</p>
            <div class="flex gap-5">
                <a href="#main" class="transition hover:text-white">Kebijakan Privasi</a>
                <a href="#main" class="transition hover:text-white">Syarat Layanan</a>
            </div>
        </div>
    </div>
</footer>
