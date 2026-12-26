@php
    $brand = config('yudindo.brand', []);
    $whatsapp = $brand['whatsapp'] ?? '6282115668611';
    $whatsappUrl = 'https://wa.me/'.$whatsapp.'?text='.rawurlencode('Halo Yudindo Elektrik, saya ingin berkonsultasi mengenai produk dan instalasi.');
    $isHome = request()->routeIs('home', 'company.profile');
    $isShop = request()->routeIs('shop.*');
    $isPublicStorefront = $isHome || $isShop || request()->routeIs('products.show', 'payment.show', 'customer.*');
    $customerSession = session('yudindo.customer');
    $adminSession = session('yudindo.admin');
    $authUser = auth()->user();
    $loggedCustomerName = is_array($customerSession)
        ? ($customerSession['name'] ?? $authUser?->name)
        : (is_array($adminSession) ? ($adminSession['name'] ?? $authUser?->name) : $authUser?->name);
    $loggedCustomerEmail = is_array($customerSession)
        ? ($customerSession['email'] ?? $authUser?->email)
        : (is_array($adminSession) ? ($adminSession['email'] ?? $authUser?->email) : $authUser?->email);
    $rawNavAvatar = (is_array($customerSession) ? ($customerSession['avatar'] ?? null) : null)
        ?? (is_array($adminSession) ? ($adminSession['avatar'] ?? null) : null)
        ?? $authUser?->avatar_path;

    if ((! is_string($rawNavAvatar) || trim($rawNavAvatar) === '') && is_string($loggedCustomerEmail) && trim($loggedCustomerEmail) !== '') {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('users') && \Illuminate\Support\Facades\Schema::hasColumn('users', 'avatar_path')) {
                $rawNavAvatar = \App\Models\User::query()
                    ->whereRaw('LOWER(email) = ?', [strtolower(trim($loggedCustomerEmail))])
                    ->value('avatar_path');
            }
        } catch (\Throwable) {
            $rawNavAvatar = null;
        }
    }

    $loggedCustomerAvatar = null;
    if (is_string($rawNavAvatar) && trim($rawNavAvatar) !== '') {
        $trimmedAvatar = trim($rawNavAvatar);
        if (preg_match('#^https?://#i', $trimmedAvatar) === 1) {
            $parsedPath = parse_url($trimmedAvatar, PHP_URL_PATH);
            $loggedCustomerAvatar = is_string($parsedPath) && str_starts_with($parsedPath, '/storage/')
                ? $parsedPath
                : $trimmedAvatar;
        } elseif (str_starts_with($trimmedAvatar, '/')) {
            $loggedCustomerAvatar = $trimmedAvatar;
        } else {
            $loggedCustomerAvatar = '/'.ltrim($trimmedAvatar, '/');
        }
    }
    $canAccessAdminDashboard = is_array($adminSession)
        || (is_array($customerSession) && in_array($customerSession['role'] ?? '', [\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_STAFF], true))
        || (auth()->check() && auth()->user()?->canAccessDashboard());
    $homeUrl = route('home');

    $links = $isShop
        ? []
        : [
            ['id' => 'our-story', 'key' => 'nav.about', 'label' => 'Tentang', 'href' => $isHome ? '#our-story' : $homeUrl.'#our-story', 'external' => ! $isHome],
            ['id' => 'produk', 'key' => 'nav.shop', 'label' => 'Belanja', 'href' => $isHome ? '#produk' : $homeUrl.'#produk', 'external' => ! $isHome],
            ['id' => 'mengapa', 'key' => 'nav.why', 'label' => 'Keunggulan', 'href' => $isHome ? '#mengapa' : $homeUrl.'#mengapa', 'external' => ! $isHome],
            ['id' => 'reviews', 'key' => 'nav.reviews', 'label' => 'Ulasan', 'href' => $isHome ? '#reviews' : $homeUrl.'#reviews', 'external' => ! $isHome],
            ['id' => 'penawaran', 'key' => 'nav.offers', 'label' => 'Promo', 'href' => $isHome ? '#penawaran' : $homeUrl.'#penawaran', 'external' => ! $isHome],
            ['id' => 'faq', 'key' => 'nav.faq', 'label' => 'FAQ', 'href' => $isHome ? '#faq' : $homeUrl.'#faq', 'external' => ! $isHome],
            ['id' => 'locations', 'key' => 'nav.locations', 'label' => 'Lokasi', 'href' => $isHome ? '#locations' : $homeUrl.'#locations', 'external' => ! $isHome],
        ];

    // Hero tidak punya item menu, tetapi tetap dipantau agar tidak ada pill aktif saat di atas.
    $sectionIds = $isShop
        ? []
        : ($isHome ? array_merge(['tentang'], array_column($links, 'id')) : []);
@endphp

{{--
    Adaptive floating glass navbar.
    z-50 berada di atas seluruh section halaman, tetapi tetap di bawah
    advisor bubble (z-[60]) dan lightbox detail (z-[9999]).
--}}
<header
    x-data="navbarState()"
    @scroll.window.passive="handleScroll()"
    @resize.window.debounce.150ms="measure()"
    @keydown.escape.window="mobileOpen = false"
    @shop:cart-updated.window="cartCount = $event.detail?.count ?? 0"
    data-nav-sections="{{ implode(',', $sectionIds) }}"
    class="pointer-events-none fixed inset-x-0 top-0 z-50 transition-all duration-300"
>
    <nav
        x-ref="nav"
        aria-label="Navigasi utama"
        class="pointer-events-auto relative flex transform-gpu items-center justify-between border transition-all duration-300 will-change-transform"
        :class="{{ request()->routeIs('customer.account.*')
            ? "'mx-auto mt-0 w-full max-w-none rounded-none border-x-0 border-t-0 border-b border-[#E2E8E7] bg-white px-4 py-4 dark:border-white/15 dark:bg-[#0B1215] sm:px-6 lg:px-10 xl:px-14'"
            : "scrolled
                ? 'mx-3 mt-3 max-w-6xl rounded-full border-white/60 bg-white/70 px-4 py-2.5 shadow-[0_12px_34px_rgba(17,36,40,0.10),inset_0_1px_0_rgba(255,255,255,0.85)] backdrop-blur-2xl backdrop-saturate-150 dark:border-white/15 dark:bg-[#0B1215]/75 dark:shadow-[0_12px_34px_rgba(0,0,0,0.45)] sm:mx-auto sm:px-6'
                : '".(request()->routeIs('customer.orders.*') ? 'mx-auto mt-0 w-full max-w-[1680px] rounded-none border-x-0 border-t-0 border-b-[1.5px] border-[#112428]/20 bg-transparent px-4 py-4 sm:px-6 lg:px-8 xl:px-10' : 'mx-auto mt-0 w-full max-w-7xl rounded-none border-transparent bg-transparent px-4 py-4 sm:px-8')."'" }}"
    >
        {{-- Brand logo --}}
        <a
            href="{{ $isHome ? '#tentang' : $homeUrl }}"
            @if ($isHome)
                @click.stop.prevent="navigate('#tentang')"
            @endif
            class="group flex shrink-0 items-center"
            aria-label="Yudindo Elektrik — kembali ke atas"
        >
            <img
                src="{{ asset('images/yudindo-logo.png') }}"
                alt="Yudindo Elektrik"
                width="480"
                height="156"
                class="h-10 w-auto object-contain transition-transform duration-300 group-hover:-translate-y-0.5"
                loading="eager"
                decoding="async"
            />
        </a>

        {{-- Segmented pill menu + automatic scroll-spy --}}
        @if (count($links) > 0)
            <div
                class="hidden items-center gap-1 rounded-full border p-1 transition-colors duration-300 lg:flex"
                :class="scrolled
                    ? 'border-[#112428]/[0.08] bg-[#112428]/[0.05] dark:border-white/10 dark:bg-white/5'
                    : 'border-[#112428]/10 bg-white/85 shadow-xs backdrop-blur-md dark:border-white/10 dark:bg-white/5'"
                aria-label="Navigasi section"
            >
                @foreach ($links as $link)
                    <a
                        href="{{ $link['href'] }}"
                        data-nav-link="{{ $link['id'] }}"
                        @if (! $link['external'])
                            @click.stop.prevent="navigate('{{ $link['href'] }}')"
                        @endif
                        :aria-current="active === '{{ $link['id'] }}' ? 'location' : 'false'"
                        class="rounded-full px-3.5 py-1.5 text-xs font-medium transition-all duration-200"
                        :class="active === '{{ $link['id'] }}'
                            ? (scrolled ? 'bg-white font-semibold text-[#112428] shadow-2xs dark:bg-white dark:text-[#112428]' : 'bg-[#112428] font-semibold text-white shadow-2xs dark:bg-[#0E8A80]')
                            : 'text-[#112428]/80 hover:text-[#112428] dark:text-slate-300 dark:hover:text-white'"
                        x-text="$store.prefs.t('{{ $link['key'] }}')"
                    >{{ $link['label'] }}</a>
                @endforeach
            </div>
        @endif

        {{-- Quick search, cart, primary CTA, mobile toggle --}}
        <div class="flex items-center gap-2">
            @if ($isShop)
                <form
                    @submit.prevent="submitNavSearch()"
                    class="hidden items-center gap-1.5 rounded-full border border-[#112428]/15 bg-white/90 py-1 pl-3.5 pr-1.5 shadow-2xs backdrop-blur-md transition-colors focus-within:border-[#0E8A80] dark:border-white/10 dark:bg-white/5 md:flex"
                >
                    <label for="navbar-product-search" class="sr-only">Cari produk elektronik</label>
                    <input
                        id="navbar-product-search"
                        type="search"
                        x-model="navSearchQuery"
                        @input="dispatchNavSearch()"
                        placeholder="Cari produk…"
                        class="w-36 bg-transparent text-xs text-[#112428] outline-none placeholder:text-[#5C6F73] dark:text-white dark:placeholder:text-slate-500 lg:w-48"
                    >
                    <button
                        type="submit"
                        title="Cari Produk"
                        aria-label="Cari Produk"
                        class="flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#112428] text-white transition-colors hover:bg-[#0E8A80]"
                    >
                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="6.5"></circle>
                            <path d="m20 20-3.4-3.4"></path>
                        </svg>
                    </button>
                </form>

                <button
                    type="button"
                    @click="toggleMobileSearch()"
                    :aria-expanded="mobileSearchOpen.toString()"
                    title="Cari Produk"
                    aria-label="Cari Produk"
                    class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#112428]/10 bg-white/85 text-[#112428] transition-colors hover:bg-white dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:bg-white/10 md:hidden"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="6.5"></circle>
                        <path d="m20 20-3.4-3.4"></path>
                    </svg>
                </button>
            @else
                <button
                    type="button"
                    @click="focusSearch()"
                    title="Cari Produk"
                    aria-label="Cari Produk"
                    class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#112428]/10 bg-white/85 text-[#112428] transition-colors hover:bg-white dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:bg-white/10"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="6.5"></circle>
                        <path d="m20 20-3.4-3.4"></path>
                    </svg>
                </button>
            @endif

            <button
                type="button"
                @click="window.dispatchEvent(new CustomEvent('shop:open-cart'))"
                title="Buka Keranjang Belanja"
                aria-label="Buka Keranjang Belanja"
                class="relative flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#112428]/10 bg-white/85 text-[#112428] transition-colors hover:bg-white"
            >
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <span
                    x-cloak
                    x-show="cartCount > 0"
                    class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#0E8A80] px-1 text-[9px] font-bold text-white ring-2 ring-[#F8F8F6] dark:ring-[#09191F]"
                    x-text="cartCount"
                ></span>
            </button>

            <x-prefs-toggles :show-theme="! $isPublicStorefront" class="hidden sm:flex" />

            {{-- Ikon / Logo Akun & Login Pelanggan --}}
            @if ($loggedCustomerName)
                <div class="relative" x-data="{ accountOpen: false }" @click.outside="accountOpen = false" @keydown.escape.window="accountOpen = false">
                    <button
                        type="button"
                        @click="accountOpen = ! accountOpen"
                        :aria-expanded="accountOpen.toString()"
                        title="Akun & Pesanan Saya ({{ $loggedCustomerName }})"
                        aria-label="Akun dan Pesanan Saya"
                        class="relative flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 bg-white/90 p-0 text-[#112428] transition-colors hover:border-[#0E8A80] hover:bg-white hover:text-[#0E8A80]"
                    >
                        <span class="flex h-full w-full items-center justify-center overflow-hidden rounded-full">
                            @if ($loggedCustomerAvatar)
                                <img
                                    src="{{ $loggedCustomerAvatar }}"
                                    alt="{{ $loggedCustomerName }}"
                                    referrerpolicy="no-referrer"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M4 20a8 8 0 0 1 16 0" />
                                </svg>
                            @endif
                        </span>
                        <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full bg-[#0E8A80] ring-2 ring-[#F8F8F6]" aria-hidden="true"></span>
                    </button>

                    <div
                        x-cloak
                        x-show="accountOpen"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
                        class="absolute right-0 top-full z-50 mt-2 w-56 origin-top-right overflow-hidden rounded-2xl border border-[#112428]/12 bg-white p-1.5 shadow-[0_20px_44px_-12px_rgba(17,36,40,0.22)]"
                    >
                        <div class="border-b border-[#112428]/8 px-3 py-2.5">
                            <p class="truncate text-xs font-bold text-[#112428]">{{ $loggedCustomerName }}</p>
                            @if ($loggedCustomerEmail)
                                <p class="truncate text-[11px] text-[#5C6F73]">{{ $loggedCustomerEmail }}</p>
                            @endif
                        </div>

                        <div class="mt-1 space-y-0.5">
                            @if ($canAccessAdminDashboard)
                                <a
                                    href="{{ route('admin.dashboard') }}"
                                    @click="accountOpen = false"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-[#112428] transition-colors hover:bg-[#F4F6F6] hover:text-[#0E8A80]"
                                >
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#0E8A80]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                                    </svg>
                                    <span x-text="$store.prefs.t('nav.dashboard')">Dashboard</span>
                                </a>
                            @endif

                            <a
                                href="{{ route('customer.orders.index') }}"
                                @click="accountOpen = false"
                                class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-[#112428] transition-colors hover:bg-[#F4F6F6] hover:text-[#0E8A80]"
                            >
                                <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#0E8A80]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                    <path d="M3 6h18" />
                                    <path d="M16 10a4 4 0 0 1-8 0" />
                                </svg>
                                <span>Pesanan Saya</span>
                            </a>

                            <a
                                href="{{ route('customer.account.edit') }}"
                                @click="accountOpen = false"
                                class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-[#112428] transition-colors hover:bg-[#F4F6F6] hover:text-[#0E8A80]"
                            >
                                <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#0E8A80]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                </svg>
                                <span>Edit Akun</span>
                            </a>

                            <form method="POST" action="{{ route('customer.logout') }}">
                                @csrf
                                <input type="hidden" name="redirect" value="{{ request()->fullUrl() }}">
                                <button
                                    type="submit"
                                    class="flex w-full cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2 text-left text-xs font-semibold text-rose-600 transition-colors hover:bg-rose-50"
                                >
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                        <polyline points="16 17 21 12 16 7" />
                                        <line x1="21" y1="12" x2="9" y2="12" />
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a
                    href="{{ route('customer.login', ['redirect' => request()->fullUrl()]) }}"
                    title="Masuk / Daftar Pelanggan"
                    aria-label="Masuk Pelanggan"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#112428]/10 bg-white/85 text-[#112428] transition-colors hover:border-[#0E8A80] hover:bg-white hover:text-[#0E8A80]"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 20a8 8 0 0 1 16 0" />
                    </svg>
                </a>
            @endif

            <a
                href="{{ $whatsappUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="hidden items-center gap-1.5 rounded-full bg-[#112428] px-5 py-2.5 text-xs font-medium text-white shadow-2xs transition-colors duration-300 hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#0F766E] sm:inline-flex"
            >
                <span x-text="$store.prefs.t('nav.contact')">Hubungi Kami</span> <span aria-hidden="true">&#8599;</span>
            </a>

            <button
                type="button"
                @click="mobileOpen = ! mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="navbar-mobile-menu"
                aria-label="Buka menu navigasi"
                class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#112428]/10 bg-white/85 text-[#112428] transition-colors hover:bg-white dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:bg-white/10 lg:hidden"
            >
                <span class="relative block h-4 w-4" aria-hidden="true">
                    <svg
                        x-show="! mobileOpen"
                        x-transition.opacity.duration.150ms
                        viewBox="0 0 24 24"
                        class="absolute inset-0 h-4 w-4"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.6"
                        stroke-linecap="round"
                    >
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg
                        x-cloak
                        x-show="mobileOpen"
                        x-transition.opacity.duration.150ms
                        viewBox="0 0 24 24"
                        class="absolute inset-0 h-4 w-4"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.6"
                        stroke-linecap="round"
                    >
                        <path d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </span>
            </button>
        </div>
    </nav>

    {{-- Mobile search bar on Shop page (< md) --}}
    @if ($isShop)
        <div
            x-cloak
            x-show="mobileSearchOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="pointer-events-auto mx-3 mt-2 md:hidden"
        >
            <form
                @submit.prevent="submitNavSearch(); mobileSearchOpen = false"
                class="flex items-center gap-2 rounded-full border border-[#112428]/15 bg-[#F8F8F6]/95 py-1.5 pl-4 pr-1.5 shadow-lg backdrop-blur-xl focus-within:border-[#0E8A80] dark:border-white/10 dark:bg-[#112428]/95"
            >
                <label for="navbar-mobile-product-search" class="sr-only">Cari produk elektronik</label>
                <input
                    id="navbar-mobile-product-search"
                    x-ref="mobileNavSearchInput"
                    type="search"
                    x-model="navSearchQuery"
                    @input="dispatchNavSearch()"
                    placeholder="Cari produk, brand, atau kategori…"
                    class="w-full bg-transparent text-xs text-[#112428] outline-none placeholder:text-[#5C6F73] dark:text-white dark:placeholder:text-slate-500"
                >
                <button
                    type="submit"
                    aria-label="Cari Produk"
                    class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#112428] text-white transition-colors hover:bg-[#0E8A80]"
                >
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="6.5"></circle>
                        <path d="m20 20-3.4-3.4"></path>
                    </svg>
                </button>
            </form>
        </div>
    @endif

    {{-- Mobile / tablet drawer --}}
    <nav
        id="navbar-mobile-menu"
        x-cloak
        x-show="mobileOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98]"
        aria-label="Navigasi seluler"
        class="pointer-events-auto mx-3 mt-2 max-w-6xl overflow-hidden rounded-[26px] border-[1.5px] border-[#112428]/14 bg-white/95 p-4 shadow-[0_24px_56px_-16px_rgba(11,30,34,0.28)] backdrop-blur-2xl dark:border-white/15 dark:bg-[#0D1A20]/96 dark:shadow-[0_24px_56px_-16px_rgba(0,0,0,0.65)] sm:mx-auto sm:p-5 lg:hidden"
    >
        {{-- Top Quick Preferences Row: Language + Icon-Only Lightbulb Theme Toggle --}}
        <div class="flex items-center justify-between gap-3 border-b border-[#112428]/10 pb-3.5 dark:border-white/10">
            <div class="flex items-center gap-2">
                <x-prefs-toggles :show-theme="! $isPublicStorefront" class="sm:hidden" />
                <span class="hidden text-xs font-semibold tracking-tight text-[#475D61] dark:text-slate-300 sm:inline">Menu Navigasi</span>
            </div>

            @if ($isHome)
                <button
                    type="button"
                    data-navbar-palette-toggle
                    @click="$store.prefs.togglePalette($event)"
                    :aria-pressed="$store.prefs.isWarm.toString()"
                    :aria-label="$store.prefs.isWarm ? 'Kembali ke tema default' : 'Ubah warna tema hangat'"
                    :title="$store.prefs.isWarm ? 'Tema: Warm Amber' : 'Ubah Warna Tema'"
                    :class="$store.prefs.isWarm
                        ? 'border-amber-400/70 bg-amber-50 text-amber-600 shadow-[0_0_16px_-4px_rgba(245,158,11,0.5)] dark:border-amber-400/50 dark:bg-amber-500/20 dark:text-amber-300'
                        : 'border-[#112428]/15 bg-[#F4F7F6] text-[#112428] hover:border-[#0E8A80] hover:text-[#0E8A80] dark:border-white/15 dark:bg-white/8 dark:text-white'"
                    class="inline-flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-full border transition-all active:scale-95 md:hidden"
                >
                    <svg viewBox="0 0 24 24" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 18h6" />
                        <path d="M10 22h4" />
                        <path d="M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2Z" />
                    </svg>
                </button>
            @endif
        </div>

        {{-- Navigation Links Grid --}}
        @if (count($links) > 0)
            <div class="mt-3.5 grid grid-cols-2 gap-2">
                @foreach ($links as $link)
                    <a
                        href="{{ $link['href'] }}"
                        @if (! $link['external'])
                            @click.stop.prevent="navigate('{{ $link['href'] }}')"
                        @else
                            @click="mobileOpen = false"
                        @endif
                        :aria-current="active === '{{ $link['id'] }}' ? 'location' : 'false'"
                        class="flex min-h-[44px] items-center justify-between rounded-2xl border px-3.5 py-2.5 text-xs font-semibold transition-all"
                        :class="active === '{{ $link['id'] }}'
                            ? 'border-[#112428] bg-[#112428] text-white shadow-xs dark:border-[#0E8A80] dark:bg-[#0E8A80] dark:text-white'
                            : 'border-[#112428]/10 bg-[#F7FAF9] text-[#112428] hover:border-[#0E8A80]/40 hover:bg-white dark:border-white/10 dark:bg-white/5 dark:text-slate-200 dark:hover:bg-white/10'"
                    >
                        <span x-text="$store.prefs.t('{{ $link['key'] }}')">{{ $link['label'] }}</span>
                        <span
                            aria-hidden="true"
                            class="text-[11px] opacity-45"
                            :class="active === '{{ $link['id'] }}' ? 'opacity-80' : ''"
                        >&rsaquo;</span>
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Store Location & Hours Card --}}
        <div class="mt-3.5 flex items-center gap-3 rounded-2xl border border-[#112428]/10 bg-[#F7FAF9] px-3.5 py-3 dark:border-white/10 dark:bg-white/5">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#0E8A80]/12 text-[#0B6E66] dark:bg-[#0E8A80]/20 dark:text-[#2DD4BF]" aria-hidden="true">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-xs font-bold text-[#112428] dark:text-white">Pedungan, Denpasar Selatan</p>
                <p class="mt-0.5 truncate text-[11px] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('ui.openHoursShort')">Buka 16.00&ndash;23.00 WITA</p>
            </div>
        </div>

        {{-- Account Shortcuts (When Logged In) --}}
        @if ($loggedCustomerName)
            <div class="mt-3.5 space-y-2 border-t border-[#112428]/10 pt-3.5 dark:border-white/10">
                <div class="flex items-center justify-between gap-2 rounded-2xl border border-[#112428]/10 bg-[#F7FAF9] px-3 py-2.5 dark:border-white/10 dark:bg-white/5">
                    <div class="flex min-w-0 items-center gap-2.5">
                        @if ($loggedCustomerAvatar)
                            <img
                                src="{{ $loggedCustomerAvatar }}"
                                alt="{{ $loggedCustomerName }}"
                                referrerpolicy="no-referrer"
                                class="h-8 w-8 shrink-0 rounded-full object-cover ring-1 ring-[#112428]/15"
                            >
                        @else
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#112428] text-xs font-bold text-white dark:bg-[#0E8A80]">
                                {{ strtoupper(substr((string) $loggedCustomerName, 0, 1)) }}
                            </span>
                        @endif
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-[#112428] dark:text-white">{{ $loggedCustomerName }}</p>
                            @if ($loggedCustomerEmail)
                                <p class="truncate text-[10.5px] text-[#5C6F73] dark:text-slate-400">{{ $loggedCustomerEmail }}</p>
                            @endif
                        </div>
                    </div>

                    <a
                        href="{{ route('customer.account.edit') }}"
                        @click="mobileOpen = false"
                        class="shrink-0 rounded-full border border-[#112428]/15 bg-white px-3 py-1.5 text-[11px] font-semibold text-[#112428] transition-colors hover:border-[#0E8A80] hover:text-[#0E8A80] dark:border-white/15 dark:bg-white/10 dark:text-white"
                    >
                        Akun
                    </a>
                </div>

                @if ($canAccessAdminDashboard)
                    <a
                        href="{{ route('admin.dashboard') }}"
                        @click="mobileOpen = false"
                        class="flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-[#112428] py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                    >
                        <span x-text="$store.prefs.t('nav.dashboard')">Dashboard</span>
                    </a>
                @endif

                <div class="grid grid-cols-2 gap-2">
                    <a
                        href="{{ route('customer.orders.index') }}"
                        @click="mobileOpen = false"
                        class="flex min-h-[42px] items-center justify-center gap-1.5 rounded-full border border-[#0E8A80]/35 bg-[#E6F4F2] py-2 text-xs font-semibold text-[#0B6E66] transition-colors hover:bg-[#0E8A80] hover:text-white dark:border-[#2DD4BF]/30 dark:bg-[#0E8A80]/15 dark:text-[#2DD4BF]"
                    >
                        <span>Pesanan Saya</span>
                    </a>
                    <form method="POST" action="{{ route('customer.logout') }}">
                        @csrf
                        <input type="hidden" name="redirect" value="{{ request()->fullUrl() }}">
                        <button
                            type="submit"
                            class="flex min-h-[42px] w-full cursor-pointer items-center justify-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 py-2 text-xs font-semibold text-rose-700 transition-colors hover:bg-rose-600 hover:text-white dark:border-rose-400/30 dark:bg-rose-950/40 dark:text-rose-300"
                        >
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Primary WhatsApp CTA --}}
        <a
            href="{{ $whatsappUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            @click="mobileOpen = false"
            class="mt-3.5 flex min-h-[46px] w-full items-center justify-center gap-1.5 rounded-full bg-[#112428] py-3 text-xs font-bold text-white shadow-sm transition-colors hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#0F766E]"
        >
            <span x-text="$store.prefs.t('nav.contact')">Hubungi Kami</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    </nav>
</header>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        if (window.__yudindoNavbarReady) {
            return;
        }

        window.__yudindoNavbarReady = true;

        Alpine.data('navbarState', () => ({
            scrolled: false,
            mobileOpen: false,
            mobileSearchOpen: false,
            cartCount: 0,
            navSearchQuery: '',
            active: 'tentang',
            ticking: false,
            navHeight: 72,
            sections: [],
            lenisHandler: null,

            init() {
                try {
                    const saved = window.yudindoCart
                        ? window.yudindoCart.load()
                        : JSON.parse(window.localStorage.getItem('yudindo_cart') || '[]');
                    if (Array.isArray(saved)) {
                        this.cartCount = saved.reduce((sum, item) => sum + (Number(item.qty) || 0), 0);
                    }
                } catch {
                    this.cartCount = 0;
                }

                this.$nextTick(() => {
                    this.measure();
                    this.handleScroll();
                });

                this.lenisHandler = () => this.handleScroll();
                window.lenis?.on?.('scroll', this.lenisHandler);
            },

            destroy() {
                if (this.lenisHandler) {
                    window.lenis?.off?.('scroll', this.lenisHandler);
                }
            },

            measure() {
                this.navHeight = this.$refs.nav?.offsetHeight || 72;

                if (window.innerWidth >= 1024) {
                    this.mobileOpen = false;
                }

                const ids = (this.$el.dataset.navSections || '').split(',').filter(Boolean);

                this.sections = ids
                    .map((id) => {
                        const element = document.getElementById(id);

                        return element ? { id, element } : null;
                    })
                    .filter(Boolean);

                this.handleScroll();
            },

            handleScroll() {
                if (this.ticking) {
                    return;
                }

                this.ticking = true;

                window.requestAnimationFrame(() => {
                    this.ticking = false;
                    this.scrolled = window.scrollY > 36;
                    this.updateActive();
                });
            },

            updateActive() {
                if (! this.sections.length) {
                    return;
                }

                const threshold = this.navHeight + 48;
                let current = this.sections[0].id;

                for (const section of this.sections) {
                    if (section.element.getBoundingClientRect().top <= threshold) {
                        current = section.id;
                    } else {
                        break;
                    }
                }

                const atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;

                if (atBottom) {
                    current = this.sections[this.sections.length - 1].id;
                }

                this.active = current;
            },

            navigate(href) {
                this.mobileOpen = false;

                const target = document.querySelector(href);

                if (! target) {
                    return;
                }

                if (window.lenis) {
                    window.lenis.scrollTo(target, { offset: 0, duration: 1.15 });
                } else {
                    target.scrollIntoView({
                        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                        block: 'start',
                    });
                }

                if (window.location.hash !== href) {
                    window.history.pushState(null, '', href);
                }
            },

            dispatchNavSearch() {
                window.dispatchEvent(new CustomEvent('shop:search', {
                    detail: { query: this.navSearchQuery },
                }));
            },

            submitNavSearch() {
                this.dispatchNavSearch();
                this.navigate('#shop-grid');
            },

            toggleMobileSearch() {
                this.mobileOpen = false;
                this.mobileSearchOpen = ! this.mobileSearchOpen;

                if (this.mobileSearchOpen) {
                    this.$nextTick(() => {
                        this.$refs.mobileNavSearchInput?.focus({ preventScroll: true });
                    });
                }
            },

            focusSearch() {
                this.mobileOpen = false;

                const shopSearch = document.getElementById('shop-search');

                if (shopSearch) {
                    shopSearch.focus({ preventScroll: false });
                    return;
                }

                const target = document.getElementById('produk');

                if (! target) {
                    window.location.href = '{{ route('shop.index') }}';
                    return;
                }

                const focusInput = () => {
                    document.getElementById('product-search')?.focus({ preventScroll: true });
                };

                if (window.lenis) {
                    window.lenis.scrollTo(target, {
                        offset: 0,
                        duration: 1.15,
                        onComplete: focusInput,
                    });
                } else {
                    target.scrollIntoView({
                        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                        block: 'start',
                    });
                }

                // Fallback bila onComplete tidak terpanggil karena target sudah tercapai.
                window.setTimeout(focusInput, 1300);
            },
        }));
    });
</script>
@endpush
