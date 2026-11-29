<header x-data="{ open: false }" class="fixed inset-x-0 top-0 z-50 border-b border-[#E5E5E5]/70 bg-[#FAFAF8]/90 backdrop-blur-[2px]">
    <div class="container-editorial flex h-[72px] items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="group flex shrink-0 items-baseline gap-3" aria-label="AETHER Electronics">
            <span class="text-[17px] font-medium tracking-[-0.05em] text-[#171717]">AETHER<span class="text-[#9A7B5C]">.</span></span>
            <span class="hidden font-mono text-[8px] uppercase tracking-[0.22em] text-[#767676] sm:inline">Curated electronics</span>
        </a>

        <nav class="hidden items-center gap-8 lg:flex" aria-label="Navigasi utama">
            <a href="#tentang" class="text-[12px] text-[#737373] transition hover:text-[#171717]">Tentang</a>
            <a href="#koleksi" class="text-[12px] text-[#737373] transition hover:text-[#171717]">Koleksi</a>
            <a href="#produk" class="text-[12px] text-[#737373] transition hover:text-[#171717]">Produk</a>
            <a href="#nilai" class="text-[12px] text-[#737373] transition hover:text-[#171717]">Layanan</a>
            <a href="#gerai" class="text-[12px] text-[#737373] transition hover:text-[#171717]">Gerai</a>
            <a href="#b2b" class="text-[12px] text-[#737373] transition hover:text-[#171717]">B2B</a>
        </nav>

        <div class="flex items-center gap-2">
            <a href="https://wa.me/6281234567890?text=Halo%20AETHER%2C%20saya%20ingin%20konsultasi%20produk." target="_blank" rel="noopener noreferrer" class="hidden items-center gap-2 text-[11px] font-medium text-[#171717] underline decoration-[#9A7B5C] decoration-1 underline-offset-8 transition hover:decoration-[#171717] sm:inline-flex">
                Konsultasi
                <span aria-hidden="true">↗</span>
            </a>
            <button type="button" class="flex h-10 w-10 items-center justify-center text-[#171717] transition hover:text-[#9A7B5C] lg:hidden" @click="open = ! open" :aria-expanded="open.toString()" aria-controls="mobile-navigation" aria-label="Buka navigasi">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>
    </div>

    <nav id="mobile-navigation" x-cloak x-show="open" x-transition.opacity.duration.200ms class="border-t border-[#E5E5E5]/70 bg-[#FAFAF8] px-5 pb-6 pt-3 lg:hidden" aria-label="Navigasi mobile">
        <a href="#tentang" class="block border-b border-[#E5E5E5]/70 py-3 text-[13px] text-[#525252]" @click="open = false">Tentang</a>
        <a href="#koleksi" class="block border-b border-[#E5E5E5]/70 py-3 text-[13px] text-[#525252]" @click="open = false">Koleksi</a>
        <a href="#produk" class="block border-b border-[#E5E5E5]/70 py-3 text-[13px] text-[#525252]" @click="open = false">Produk</a>
        <a href="#nilai" class="block border-b border-[#E5E5E5]/70 py-3 text-[13px] text-[#525252]" @click="open = false">Layanan</a>
        <a href="#gerai" class="block border-b border-[#E5E5E5]/70 py-3 text-[13px] text-[#525252]" @click="open = false">Gerai</a>
        <a href="#b2b" class="block py-3 text-[13px] text-[#525252]" @click="open = false">B2B</a>
    </nav>
</header>
