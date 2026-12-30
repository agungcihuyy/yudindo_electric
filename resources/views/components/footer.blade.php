@php
    $brand = config('yudindo.brand', []);
    $whatsapp = $brand['whatsapp'] ?? '6282115668611';
    $whatsappUrl = 'https://wa.me/'.$whatsapp.'?text='.rawurlencode('Halo Yudindo Elektrik, saya ingin berkonsultasi mengenai produk dan instalasi.');
@endphp

<footer
    class="relative isolate overflow-hidden bg-[#09191F] pb-10 pt-20 text-[#F8F8F6] sm:pt-28"
    style="clip-path: ellipse(160% 103% at 50% 103%); -webkit-clip-path: ellipse(160% 103% at 50% 103%);"
>
    {{-- Aksen lengkungan cahaya tipis di sudut kanan atas (gradien radial, tanpa blur berat). --}}
    <div
        class="pointer-events-none absolute -right-24 -top-24 h-[260px] w-[420px] rounded-full bg-[radial-gradient(circle,rgba(14,138,128,0.16)_0%,rgba(45,212,191,0.05)_45%,transparent_72%)]"
        aria-hidden="true"
    ></div>

    <div class="relative z-10 mx-auto max-w-7xl px-6">
        <div class="flex flex-col items-start justify-between gap-12 lg:flex-row lg:gap-10">
            {{-- Kolom brand: logo frameless, tagline, dan sosial media. --}}
            <div class="flex shrink-0 flex-col justify-between lg:w-[270px]">
                <div>
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-2.5 bg-transparent"
                        aria-label="Yudindo Elektrik — beranda"
                    >
                        <img
                            src="{{ asset('images/logo-footer-transparent.png') }}"
                            alt="Yudindo Elektrik"
                            width="1792"
                            height="592"
                            class="h-11 w-auto object-contain"
                            loading="lazy"
                            decoding="async"
                        />
                    </a>

                    <p class="mt-4 max-w-[230px] text-xs leading-relaxed text-white/60 sm:text-[13px]" x-text="$store.prefs.t('footer.tagline')">
                        Perangkat elektronik presisi untuk hunian &amp; ruang kerja modern.
                    </p>
                </div>

                <div class="mt-7 flex items-center gap-4">
                    <a
                        href="https://www.instagram.com/tokoyudindoelectric/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-white/80 transition-colors hover:text-[#2DD4BF]"
                        aria-label="Instagram Yudindo Elektrik"
                    >
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.2" cy="6.8" r="0.9" fill="currentColor" stroke="none" />
                        </svg>
                    </a>

                    <a
                        href="{{ $whatsappUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-white/80 transition-colors hover:text-[#2DD4BF]"
                        aria-label="WhatsApp Yudindo Elektrik"
                    >
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor" aria-hidden="true">
                            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.27-1.38a9.9 9.9 0 0 0 4.77 1.21h.01c5.46 0 9.9-4.45 9.9-9.91C21.95 6.45 17.5 2 12.04 2Zm0 18.15h-.01a8.2 8.2 0 0 1-4.18-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.37c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.83 2.42a8.19 8.19 0 0 1 2.41 5.83c0 4.55-3.7 8.22-8.25 8.22Z" />
                            <path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.47-1.76-1.64-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.49 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35Z" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Garis pemisah vertikal tipis antara brand dan kolom navigasi. --}}
            <div class="mx-2 hidden w-px self-stretch bg-white/12 lg:block" aria-hidden="true"></div>

            {{-- 4 kolom tautan navigasi. --}}
            <nav class="grid w-full flex-1 grid-cols-2 gap-8 sm:grid-cols-4 lg:gap-10" aria-label="Navigasi footer">
                <div>
                    <h2 class="mb-4 text-xs font-semibold text-white sm:text-[13px]" x-text="$store.prefs.t('footer.colProducts')">Produk</h2>
                    <ul>
                        <li><a href="{{ route('shop.index') }}#shop-grid" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.prodKitchen')">Peralatan Dapur</a></li>
                        <li><a href="{{ route('shop.index') }}#shop-grid" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.prodLighting')">Lampu &amp; Pencahayaan</a></li>
                        <li><a href="{{ route('shop.index') }}#shop-grid" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.prodAudioTv')">Home Audio &amp; TV Digital</a></li>
                        <li><a href="{{ route('shop.index') }}#shop-grid" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.prodElectrical')">Kelistrikan &amp; Perkakas</a></li>
                        <li><a href="{{ route('home') }}#produk" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.prodCooling')">Kipas &amp; Pendingin</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="mb-4 text-xs font-semibold text-white sm:text-[13px]" x-text="$store.prefs.t('footer.colServices')">Layanan</h2>
                    <ul>
                        <li><a href="{{ route('home') }}#locations" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.svcDelivery')">Pengiriman Cepat Denpasar</a></li>
                        <li><a href="{{ route('home') }}#locations" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.svcStoreCheck')">Cek &amp; Tes Unit di Gerai</a></li>
                        <li>
                            <button
                                type="button"
                                x-data
                                @click="$dispatch('advisor:open')"
                                class="block w-full cursor-pointer py-1 text-left text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]"
                                x-text="$store.prefs.t('footer.svcAiConsult')"
                            >
                                Konsultasi Produk AI
                            </button>
                        </li>
                        <li><a href="{{ route('legal.warranty') }}" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.svcWarranty')">Garansi Resmi &amp; Tukar Baru</a></li>
                        <li><a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.svcWhatsappOrder')">Pemesanan via WhatsApp</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="mb-4 text-xs font-semibold text-white sm:text-[13px]" x-text="$store.prefs.t('footer.colCompany')">Perusahaan</h2>
                    <ul>
                        <li><a href="#our-story" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.compAbout')">Tentang Kami</a></li>
                        <li>
                            <a href="#penawaran" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]">
                                <span x-text="$store.prefs.t('footer.compOffers')">Penawaran Spesial</span>
                                <span class="ml-1.5 inline-flex items-center rounded-full border border-[#2DD4BF]/30 bg-[#2DD4BF]/20 px-2 py-0.5 text-[10px] font-semibold text-[#2DD4BF]" x-text="$store.prefs.t('footer.compPromoBadge')">Promo</span>
                            </a>
                        </li>
                        <li><a href="#brand-partners" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.compPartners')">Mitra Merek</a></li>
                        <li><a href="#locations" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.compLocations')">Lokasi Gerai</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="mb-4 text-xs font-semibold text-white sm:text-[13px]" x-text="$store.prefs.t('footer.colHelp')">Bantuan</h2>
                    <ul>
                        <li><a href="{{ route('orders.track') }}" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.pick('Lacak Pesanan', 'Track Order')">Lacak Pesanan</a></li>
                        <li><a href="#faq" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.helpFaq')">FAQ</a></li>
                        <li><a href="#reviews" class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]" x-text="$store.prefs.t('footer.helpReviews')">Ulasan Pelanggan</a></li>
                        <li>
                            <button
                                type="button"
                                x-data
                                @click="$dispatch('advisor:open')"
                                class="block w-full py-1 text-left text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]"
                                x-text="$store.prefs.t('footer.helpAi')"
                            >
                                Tanya Gemini AI
                            </button>
                        </li>
                        <li>
                            <a
                                href="{{ $whatsappUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="block py-1 text-xs text-white/60 transition-colors hover:text-white sm:text-[13px]"
                                x-text="$store.prefs.t('footer.helpWhatsapp')"
                            >
                                Hubungi WhatsApp
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        {{-- Garis pemisah horizontal & baris hak cipta. --}}
        <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-white/12 pt-7 text-[11px] text-white/50 sm:mt-16 sm:flex-row sm:text-xs">
            <p>&copy; {{ date('Y') }} <span x-text="$store.prefs.t('footer.copyright')">Yudindo Elektrik. Seluruh hak cipta dilindungi.</span></p>

            <div class="flex items-center gap-6">
                <a href="{{ route('legal.privacy') }}" class="transition-colors hover:text-white" x-text="$store.prefs.t('footer.privacy')">Kebijakan Privasi</a>
                <a href="{{ route('legal.terms') }}" class="transition-colors hover:text-white" x-text="$store.prefs.t('footer.terms')">Syarat &amp; Ketentuan</a>
                <a href="{{ route('legal.warranty') }}" class="transition-colors hover:text-white" x-text="$store.prefs.t('footer.warranty')">Jaminan Garansi</a>
            </div>
        </div>
    </div>
</footer>
