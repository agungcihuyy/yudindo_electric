@php
    $brand = config('yudindo.brand', []);
@endphp

<header x-data="{ open: false }" class="fixed inset-x-0 top-0 z-50 border-b border-[#E2E8F0]/80 bg-[#FAFAFA]/90 backdrop-blur-[2px]">
    <div class="container-editorial flex h-[72px] items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="Yudindo Elektrik">
            <img
                src="{{ asset('images/yudindo-logo.png') }}"
                alt="Yudindo Elektrik"
                width="480"
                height="156"
                class="h-10 w-auto object-contain"
                loading="eager"
                decoding="async"
            >
        </a>

        <!-- <a href="#tentang" class="hidden items-center gap-2 rounded-full border border-[#E2E8F0] bg-white px-4 py-1.5 text-[10px] font-medium text-[#64748B] transition hover:border-[#CBD5E1] hover:text-[#0F172A] lg:inline-flex">
            <span class="h-1.5 w-1.5 rounded-full bg-[#2563EB]" aria-hidden="true"></span>
            {{ $brand['announcement'] ?? 'Tanya Rekomendasi Produk via AI' }}
        </a> -->

        <nav class="hidden items-center gap-7 lg:flex" aria-label="Navigasi utama">
            <a href="#tentang" class="text-[11px] font-medium text-[#64748B] transition hover:text-[#0F172A]">Tentang</a>
            <a href="#koleksi" class="text-[11px] font-medium text-[#64748B] transition hover:text-[#0F172A]">Koleksi</a>
            <a href="#produk" class="text-[11px] font-medium text-[#64748B] transition hover:text-[#0F172A]">Produk</a>
            <a href="#nilai" class="text-[11px] font-medium text-[#64748B] transition hover:text-[#0F172A]">Layanan</a>
            <a href="#gerai" class="text-[11px] font-medium text-[#64748B] transition hover:text-[#0F172A]">Gerai</a>
        </nav>

        <div class="flex items-center gap-2">
            <a href="#kontak" class="hidden items-center gap-2 rounded-full bg-[#18181B] px-5 py-2.5 text-[11px] font-semibold text-white transition hover:bg-[#2563EB] sm:inline-flex">
                Hubungi Kami
                <span aria-hidden="true">↗</span>
            </a>
            <button type="button" class="flex h-10 w-10 items-center justify-center rounded-full text-[#0F172A] transition hover:bg-[#F1F5F9] lg:hidden" @click="open = ! open" :aria-expanded="open.toString()" aria-controls="mobile-navigation" aria-label="Buka navigasi">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>
    </div>

    <nav id="mobile-navigation" x-cloak x-show="open" x-transition.opacity.duration.200ms class="border-t border-[#E2E8F0] bg-[#FAFAFA] px-5 pb-6 pt-3 lg:hidden" aria-label="Navigasi mobile">
        <a href="#tentang" class="block border-b border-[#E2E8F0] py-3 text-[13px] font-medium text-[#475569]" @click="open = false">Tentang</a>
        <a href="#koleksi" class="block border-b border-[#E2E8F0] py-3 text-[13px] font-medium text-[#475569]" @click="open = false">Koleksi</a>
        <a href="#produk" class="block border-b border-[#E2E8F0] py-3 text-[13px] font-medium text-[#475569]" @click="open = false">Produk</a>
        <a href="#nilai" class="block border-b border-[#E2E8F0] py-3 text-[13px] font-medium text-[#475569]" @click="open = false">Layanan</a>
        <a href="#gerai" class="block border-b border-[#E2E8F0] py-3 text-[13px] font-medium text-[#475569]" @click="open = false">Gerai</a>
        <a href="#kontak" class="mt-4 flex items-center justify-center gap-2 rounded-full bg-[#18181B] px-5 py-3 text-[12px] font-semibold text-white" @click="open = false">Hubungi Kami <span aria-hidden="true">↗</span></a>
    </nav>
</header>
