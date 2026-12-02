@php
    $contact = config('yudindo.brand', []);
@endphp

<footer class="border-t border-[#E2E8F0] bg-white">
    <div x-data="scrollReveal()" data-reveal-group class="container-editorial py-14">
        <div class="grid gap-10 lg:grid-cols-[1.3fr_0.7fr_0.7fr_1fr]">
            <div data-reveal>
                <a href="{{ route('home') }}" class="inline-flex items-center" aria-label="Yudindo Elektrik">
                    <img
                        src="{{ asset('images/yudindo-logo.png') }}"
                        alt="Yudindo Elektrik"
                        width="480"
                        height="156"
                        class="h-12 w-auto object-contain"
                        loading="lazy"
                        decoding="async"
                    >
                </a>
                <p class="mt-4 max-w-xs text-[13px] leading-6 text-[#64748B]">Elektronik untuk hunian dan kerja modern, dengan garansi resmi serta pelayanan yang bisa diandalkan.</p>
                <p class="mt-6 font-mono text-[9px] uppercase tracking-[0.18em] text-[#64748B]">Jakarta · Bandung · Surabaya</p>
            </div>

            <div data-reveal>
                <p class="eyebrow">Jelajahi</p>
                <ul class="mt-4 space-y-2.5 text-[13px] text-[#64748B]">
                    <li><a href="#tentang" class="transition hover:text-[#0F172A]">Tentang Yudindo</a></li>
                    <li><a href="#koleksi" class="transition hover:text-[#0F172A]">Koleksi</a></li>
                    <li><a href="#produk" class="transition hover:text-[#0F172A]">Produk</a></li>
                    <li><a href="#gerai" class="transition hover:text-[#0F172A]">Gerai</a></li>
                </ul>
            </div>

            <div data-reveal>
                <p class="eyebrow">Bantuan</p>
                <ul class="mt-4 space-y-2.5 text-[13px] text-[#64748B]">
                    <li><a href="#b2b" class="transition hover:text-[#0F172A]">Pertanyaan B2B</a></li>
                    <li><a href="https://wa.me/{{ $contact['whatsapp'] ?? '6281234567890' }}" target="_blank" rel="noopener noreferrer" class="transition hover:text-[#0F172A]">WhatsApp</a></li>
                    <li><a href="mailto:{{ $contact['email'] ?? 'hello@yudindoelektrik.co.id' }}" class="transition hover:text-[#0F172A]">{{ $contact['email'] ?? 'hello@yudindoelektrik.co.id' }}</a></li>
                </ul>
            </div>

            <div data-reveal>
                <p class="eyebrow">Kunjungi</p>
                <p class="mt-4 text-[13px] leading-6 text-[#64748B]">Yudindo Elektrik Jakarta Pusat<br>Jl. Gunung Sahari No. 72<br>Jakarta Pusat</p>
                <a href="https://maps.google.com/?q=Gunung+Sahari+Jakarta" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 rounded-full border border-[#E2E8F0] px-4 py-2 text-[11px] font-semibold text-[#0F172A] transition hover:border-[#18181B]">Buka Google Maps <span aria-hidden="true">↗</span></a>
            </div>
        </div>

        <div data-reveal class="mt-12 flex flex-col gap-4 border-t border-[#E2E8F0] pt-6 font-mono text-[9px] uppercase tracking-[0.18em] text-[#64748B] sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} Yudindo Elektrik. Seluruh hak cipta dilindungi.</p>
            <div class="flex gap-5">
                <a href="#main" class="transition hover:text-[#0F172A]">Kebijakan Privasi</a>
                <a href="#main" class="transition hover:text-[#0F172A]">Syarat Layanan</a>
            </div>
        </div>
    </div>
</footer>
