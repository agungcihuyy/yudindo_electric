@extends('layouts.app')

@section('title', 'Checkout — Yudindo Elektrik')
@section('meta_description', 'Halaman pembayaran aman Yudindo Elektrik dengan pemilihan metode pengiriman dan metode pembayaran Midtrans langsung di tempat.')

@push('head')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    />
@endpush

@section('content')
    @php
        $fullName = trim((string) ($customer['name'] ?? ''));
        $nameParts = $fullName !== '' ? preg_split('/\s+/', $fullName, 2) : ['', ''];
        $firstName = $nameParts[0] ?? '';
        $lastName = $nameParts[1] ?? '';

        $checkoutConfig = [
            'configured' => $midtransConfigured,
            'isProduction' => $midtransIsProduction,
            'clientKey' => $midtransClientKey,
            'core3dsUrl' => $midtrans3dsUrl,
            'checkoutUrl' => route('checkout.midtrans.store'),
            'whatsappCheckoutUrl' => route('checkout.whatsapp.store'),
            'voucherValidateUrl' => route('vouchers.validate'),
            'shippingEstimateUrl' => route('shipping.estimate'),
            'shopUrl' => route('shop.index'),
            'whatsapp' => $whatsapp,
            'customer' => [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => (string) ($customer['email'] ?? ''),
                'phone' => (string) ($customer['phone'] ?? ''),
                'shipping_address' => is_array($customer['shipping_address'] ?? null) ? $customer['shipping_address'] : null,
            ],
        ];
    @endphp

    <div
        x-data="secureCheckoutPage(@js($checkoutConfig))"
        class="yudindo-dot-canvas min-h-screen text-[#1D1B1A] transition-colors duration-300 dark:text-[#F4F4F1]"
    >
        {{-- 1. Top Checkout Header with Existing Brand Logo, Inline 4-Step Stepper & Live Account --}}
        <header class="border-b border-[#ECEAE6] bg-white transition-colors dark:border-white/10 dark:bg-[#0B1215]">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="group flex shrink-0 items-center" aria-label="Yudindo Elektrik — Beranda">
                    <img
                        src="{{ asset('images/yudindo-logo.png') }}"
                        alt="Yudindo Elektrik"
                        width="480"
                        height="156"
                        class="h-9 w-auto object-contain transition-transform duration-300 group-hover:-translate-y-0.5 dark:brightness-0 dark:invert"
                        loading="eager"
                        decoding="async"
                    />
                </a>

                {{-- Inline 4-Step Progress Stepper (Identical to QRIS & Status Page) --}}
                <nav aria-label="Tahap Checkout" class="hidden items-center gap-2 text-xs lg:flex">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-[#0E8A80] dark:text-[#2DD4BF]">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#E3F5F2] text-[10px] font-bold dark:bg-[#0E8A80]/20">✓</span>
                        <span x-text="$store.prefs.pick('Keranjang', 'Cart')">Keranjang</span>
                    </span>
                    <span class="h-px w-5 bg-[#CFE4E0] dark:bg-[#0E8A80]/40"></span>

                    <span
                        :class="step >= 3
                            ? 'inline-flex items-center gap-1.5 font-semibold text-[#0E8A80] dark:text-[#2DD4BF]'
                            : 'inline-flex items-center gap-1.5 rounded-full bg-[#0B1E22] px-3.5 py-1.5 font-bold text-white shadow-xs dark:bg-[#0E8A80]'"
                    >
                        <span
                            :class="step >= 3
                                ? 'flex h-5 w-5 items-center justify-center rounded-full bg-[#E3F5F2] text-[10px] font-bold dark:bg-[#0E8A80]/20'
                                : 'flex h-4 w-4 items-center justify-center rounded-full bg-white/15 text-[10px]'"
                            x-text="step >= 3 ? '✓' : '2'"
                        >2</span>
                        <span x-text="$store.prefs.pick('Pengiriman', 'Shipping')">Pengiriman</span>
                    </span>
                    <span class="h-px w-5" :class="step >= 3 ? 'bg-[#CFE4E0] dark:bg-[#0E8A80]/40' : 'bg-[#E7E5E0] dark:bg-white/15'"></span>

                    <span
                        :class="step >= 3
                            ? 'inline-flex items-center gap-1.5 rounded-full bg-[#0B1E22] px-3.5 py-1.5 font-bold text-white shadow-xs dark:bg-[#0E8A80]'
                            : 'inline-flex items-center gap-1.5 font-medium text-[#8C8781] dark:text-slate-500'"
                    >
                        <span
                            :class="step >= 3
                                ? 'flex h-4 w-4 items-center justify-center rounded-full bg-white/15 text-[10px]'
                                : 'flex h-5 w-5 items-center justify-center rounded-full bg-[#ECEAE6] text-[10px] font-bold text-[#6B6763] dark:bg-white/10 dark:text-slate-400'"
                        >3</span>
                        <span x-text="$store.prefs.pick('Pembayaran', 'Payment')">Pembayaran</span>
                    </span>
                    <span class="h-px w-5 bg-[#E7E5E0] dark:bg-white/15"></span>

                    <span class="inline-flex items-center gap-1.5 font-medium text-[#8C8781] dark:text-slate-500">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#ECEAE6] text-[10px] font-bold text-[#6B6763] dark:bg-white/10 dark:text-slate-400">4</span>
                        <span x-text="$store.prefs.pick('Orderan Selesai', 'Order Complete')">Orderan Selesai</span>
                    </span>
                </nav>

                <div class="flex items-center gap-2.5">
                    <x-prefs-toggles :show-theme="false" class="hidden sm:flex" />
                    <a
                        href="{{ route('customer.orders.index') }}"
                        class="flex items-center gap-2.5 rounded-full border border-[#ECEAE6] bg-[#FAF9F7] py-1 pl-1.5 pr-3.5 text-xs text-[#6B6763] transition-colors hover:border-[#0E8A80] hover:bg-white hover:text-[#1D1B1A] dark:border-white/15 dark:bg-[#131E24] dark:text-slate-300 dark:hover:border-[#2DD4BF] dark:hover:text-white"
                    >
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#0B1E22] text-[11px] font-bold uppercase text-white dark:bg-[#0E8A80]">
                            @if (! empty($customer['avatar']))
                                <img src="{{ $customer['avatar'] }}" alt="{{ $fullName ?: 'Pelanggan' }}" class="h-full w-full object-cover">
                            @else
                                {{ strtoupper(substr($fullName ?: 'P', 0, 1)) }}
                            @endif
                        </span>
                        <span class="max-w-[140px] truncate font-semibold text-[#1D1B1A] dark:text-[#F4F4F1]">{{ $fullName ?: ($customer['email'] ?? 'Pelanggan') }}</span>
                    </a>
                </div>
            </div>
        </header>

        {{-- 2. Main 2-Column Checkout Body --}}
        <div class="mx-auto max-w-6xl px-5 pb-28 pt-8 sm:px-8 sm:pt-10 lg:pb-10">
            {{-- Empty Cart State --}}
            <div
                x-cloak
                x-show="items.length === 0"
                class="mx-auto max-w-lg rounded-2xl border border-dashed border-[#D6D3CD] bg-[#FAF9F7] px-6 py-14 text-center dark:border-white/15 dark:bg-[#131E24]"
            >
                <p class="text-base font-bold text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Keranjang Checkout Masih Kosong', 'Your Checkout Cart is Empty')">Keranjang Checkout Masih Kosong</p>
                <p class="mt-1.5 text-xs text-[#6B6763] dark:text-slate-400" x-text="$store.prefs.pick('Pilih produk elektronik terlebih dahulu dari halaman katalog atau detail produk untuk melanjutkan pembayaran.', 'Select electronic products from our catalog or product detail page first to proceed to payment.')">
                    Pilih produk elektronik terlebih dahulu dari halaman katalog atau detail produk untuk melanjutkan pembayaran.
                </p>
                <a
                    href="{{ route('shop.index') }}"
                    class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#221F1D] px-6 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6]"
                >
                    <span x-text="$store.prefs.pick('Mulai Belanja', 'Start Shopping')">Mulai Belanja</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <form
                x-show="items.length > 0"
                @submit.prevent="placeOrder()"
                class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10"
            >
                {{-- MOBILE-ONLY TOP ITEMS SUMMARY (Items above Form, Payment below Form on < lg) --}}
                <section class="border-b-[1.5px] border-[#C9C5BE] pb-7 dark:border-white/12 lg:hidden">
                    <div class="flex items-center justify-between gap-2 border-b-[1.5px] border-[#C9C5BE] pb-3 dark:border-white/12">
                        <h2 class="text-base font-extrabold tracking-[-0.02em] text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Ringkasan Pesanan', 'Order Summary')">Ringkasan Pesanan</h2>
                        <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#6B6763] underline underline-offset-4 transition-colors hover:text-[#1D1B1A] dark:text-slate-400 dark:hover:text-white" x-text="$store.prefs.pick('Ubah keranjang', 'Edit cart')">
                            Ubah keranjang
                        </a>
                    </div>

                    <div class="mt-3 divide-y divide-[#D6D3CD] dark:divide-white/10">
                        <template x-for="(item, idx) in items" :key="'co-mobile-item-' + idx">
                            <div class="flex items-center gap-3.5 py-3.5 first:pt-1 last:pb-1">
                                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-2xl border border-[#ECEAE6] bg-[#FAF9F7] dark:border-white/10 dark:bg-[#131E24]">
                                    <img
                                        :src="item.image || '{{ asset('images/yudindo-logo.png') }}'"
                                        :alt="item.name"
                                        class="h-full w-full object-cover"
                                        x-on:error="$event.target.src = 'https://placehold.co/120x120/F5F5F5/141414?text=Yudindo'"
                                    >
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="line-clamp-2 text-sm font-bold leading-snug text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="item.name"></p>
                                    <p class="mt-0.5 text-xs text-[#6B6763] dark:text-slate-400" x-text="(item.variant ? item.variant + ' • ' : '') + 'Qty: ' + item.qty"></p>
                                    <div class="mt-2 flex items-center gap-2">
                                        <button
                                            type="button"
                                            @click="updateItemQty(idx, -1)"
                                            class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-[#E5E2DC] bg-[#FAF9F7] text-xs font-bold text-[#1D1B1A] transition-colors hover:border-[#1D1B1A] hover:bg-[#1D1B1A] hover:text-white dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#0E8A80] dark:hover:bg-[#0E8A80]"
                                        >&minus;</button>
                                        <span class="min-w-6 text-center text-xs font-bold tabular-nums dark:text-[#F4F4F1]" x-text="item.qty"></span>
                                        <button
                                            type="button"
                                            @click="updateItemQty(idx, 1)"
                                            class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-[#E5E2DC] bg-[#FAF9F7] text-xs font-bold text-[#1D1B1A] transition-colors hover:border-[#1D1B1A] hover:bg-[#1D1B1A] hover:text-white dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#0E8A80] dark:hover:bg-[#0E8A80]"
                                        >+</button>
                                    </div>
                                </div>
                                <span class="shrink-0 text-sm font-extrabold tabular-nums text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="formatRupiah(item.price * item.qty)"></span>
                            </div>
                        </template>
                    </div>

                    {{-- Proteksi Pengiriman (5% dari Subtotal Produk) - Mobile --}}
                    <label
                        :class="shippingProtection
                            ? 'border-[#0E8A80] bg-[#F2FAF8] ring-1 ring-[#0E8A80]/20 dark:border-[#2DD4BF] dark:bg-[#0E8A80]/15 dark:ring-[#2DD4BF]/25'
                            : 'border-[#C9C5BE] bg-white hover:border-[#0E8A80]/60 dark:border-white/15 dark:bg-[#131E24] dark:hover:border-[#2DD4BF]/60'"
                        class="mt-4 flex cursor-pointer items-start justify-between gap-3 rounded-xl border-[1.5px] p-3.5 transition-all"
                    >
                        <div class="flex items-start gap-2.5">
                            <input
                                type="checkbox"
                                x-model="shippingProtection"
                                class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer rounded border-[#C9C5BE] accent-[#0E8A80] dark:border-white/20"
                            >
                            <div>
                                <p class="flex items-center gap-1.5 text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                    <span x-text="$store.prefs.pick('Proteksi Pengiriman (5%)', 'Shipping Protection (5%)')">Proteksi Pengiriman (5%)</span>
                                </p>
                                <p class="mt-0.5 text-[11px] leading-snug text-[#6B6763] dark:text-slate-400" x-text="$store.prefs.pick('Lindungi barang dari kerusakan atau kehilangan selama pengiriman.', 'Protect your items against damage or loss during transit.')">
                                    Lindungi barang dari kerusakan atau kehilangan selama pengiriman.
                                </p>
                            </div>
                        </div>
                        <span class="shrink-0 text-xs font-extrabold tabular-nums text-[#0E8A80] dark:text-[#2DD4BF]" x-text="formatRupiah(protectionFee)"></span>
                    </label>
                </section>

                {{-- LEFT COLUMN: Shipping Information + Delivery Method + Payment Method (Inline) --}}
                <div class="space-y-8 lg:col-span-7">
                    {{-- Shipping Information --}}
                    <section>
                        <div class="border-b border-[#ECEAE6] pb-3 dark:border-white/10">
                            <h1 class="text-lg font-extrabold tracking-[-0.02em] text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Informasi Pengiriman', 'Shipping Information')">Informasi Pengiriman</h1>
                            <p class="mt-0.5 text-xs text-[#6B6763] dark:text-slate-400" x-text="$store.prefs.pick('Lengkapi data penerima dan tandai titik alamat pengiriman Anda.', 'Complete recipient details and pin your delivery location.')">Lengkapi data penerima dan tandai titik alamat pengiriman Anda.</p>
                        </div>

                        <div class="mt-5 space-y-4">
                            {{-- Locked Country Field --}}
                            <div>
                                <label for="co-country" class="block text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Negara / Wilayah', 'Country / Region')">Negara / Wilayah</label>
                                <div class="relative mt-1.5">
                                    <input
                                        id="co-country"
                                        type="text"
                                        value="Indonesia"
                                        readonly
                                        disabled
                                        aria-readonly="true"
                                        class="w-full cursor-not-allowed rounded-xl border-[1.5px] border-[#D8D4CE] bg-[#F2F1ED] py-3 pl-4 pr-24 text-sm font-semibold text-[#5C5854] select-none focus:outline-none dark:border-white/10 dark:bg-[#131E24]/70 dark:text-slate-400"
                                    >
                                    <span class="pointer-events-none absolute right-3 top-1/2 inline-flex -translate-y-1/2 items-center gap-1 rounded-full bg-white/80 px-2.5 py-1 text-[10px] font-bold text-[#6B6763] ring-1 ring-[#D8D4CE] dark:bg-white/10 dark:text-slate-300 dark:ring-white/15">
                                        <svg viewBox="0 0 24 24" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                        </svg>
                                        <span x-text="$store.prefs.pick('Tetap', 'Fixed')">Tetap</span>
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="co-first-name" class="block text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]"><span x-text="$store.prefs.pick('Nama Depan', 'First Name')">Nama Depan</span> <span class="text-rose-600 dark:text-rose-400">*</span></label>
                                    <input
                                        id="co-first-name"
                                        type="text"
                                        x-model="form.first_name"
                                        required
                                        :placeholder="$store.prefs.pick('Nama depan', 'First name')"
                                        placeholder="Nama depan"
                                        class="mt-1.5 w-full rounded-xl border-[1.5px] border-[#C9C5BE] bg-white px-4 py-3 text-sm text-[#1D1B1A] shadow-2xs placeholder:text-[#9A958E] transition-colors focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/20 focus:outline-none dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-slate-500 dark:focus:border-[#2DD4BF]"
                                    >
                                </div>
                                <div>
                                    <label for="co-last-name" class="block text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Nama Belakang', 'Last Name')">Nama Belakang</label>
                                    <input
                                        id="co-last-name"
                                        type="text"
                                        x-model="form.last_name"
                                        :placeholder="$store.prefs.pick('Nama belakang (opsional)', 'Last name (optional)')"
                                        placeholder="Nama belakang (opsional)"
                                        class="mt-1.5 w-full rounded-xl border-[1.5px] border-[#C9C5BE] bg-white px-4 py-3 text-sm text-[#1D1B1A] shadow-2xs placeholder:text-[#9A958E] transition-colors focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/20 focus:outline-none dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-slate-500 dark:focus:border-[#2DD4BF]"
                                    >
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="co-email" class="block text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]"><span x-text="$store.prefs.pick('Alamat Email', 'Email Address')">Alamat Email</span> <span class="text-rose-600 dark:text-rose-400">*</span></label>
                                    <input
                                        id="co-email"
                                        type="email"
                                        x-model="form.email"
                                        required
                                        placeholder="nama@email.com"
                                        class="mt-1.5 w-full rounded-xl border-[1.5px] border-[#C9C5BE] bg-white px-4 py-3 text-sm text-[#1D1B1A] shadow-2xs placeholder:text-[#9A958E] transition-colors focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/20 focus:outline-none dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-slate-500 dark:focus:border-[#2DD4BF]"
                                    >
                                </div>
                                <div>
                                    <label for="co-phone" class="block text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]"><span x-text="$store.prefs.pick('Nomor WhatsApp / HP', 'WhatsApp / Phone Number')">Nomor WhatsApp / HP</span> <span class="text-rose-600 dark:text-rose-400">*</span></label>
                                    <input
                                        id="co-phone"
                                        type="tel"
                                        x-model="form.phone"
                                        required
                                        placeholder="081234567890"
                                        class="mt-1.5 w-full rounded-xl border-[1.5px] border-[#C9C5BE] bg-white px-4 py-3 text-sm text-[#1D1B1A] shadow-2xs placeholder:text-[#9A958E] transition-colors focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/20 focus:outline-none dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-slate-500 dark:focus:border-[#2DD4BF]"
                                    >
                                </div>
                            </div>

                            {{-- Cascading Searchable Provinsi -> Kota/Kabupaten + Kode Pos --}}
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                {{-- Custom Searchable Provinsi Dropdown (Always Opens Downward) --}}
                                <div class="relative" @click.outside="provinceOpen = false" @keydown.escape.window="provinceOpen = false">
                                    <label for="co-province-btn" class="block text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]"><span x-text="$store.prefs.pick('Provinsi', 'Province')">Provinsi</span> <span class="text-rose-600 dark:text-rose-400">*</span></label>
                                    <button
                                        id="co-province-btn"
                                        type="button"
                                        @click="toggleProvinceDropdown()"
                                        :aria-expanded="provinceOpen.toString()"
                                        :class="provinceOpen ? 'border-[#0E8A80] ring-2 ring-[#0E8A80]/20 dark:border-[#2DD4BF]' : 'border-[#C9C5BE] hover:border-[#1D1B1A] dark:border-white/15 dark:hover:border-[#2DD4BF]'"
                                        class="mt-1.5 flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl border-[1.5px] bg-white px-4 py-3 text-left text-sm font-medium text-[#1D1B1A] shadow-2xs transition-all focus:outline-none dark:bg-[#131E24] dark:text-[#F4F4F1]"
                                    >
                                        <span class="truncate" x-text="form.province || $store.prefs.pick('Pilih Provinsi', 'Select Province')">Bali</span>
                                        <svg
                                            viewBox="0 0 24 24"
                                            class="h-4 w-4 shrink-0 text-[#6B6763] transition-transform duration-200 dark:text-slate-400"
                                            :class="provinceOpen ? 'rotate-180 text-[#0E8A80] dark:text-[#2DD4BF]' : ''"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <polyline points="6 9 12 15 18 9" />
                                        </svg>
                                    </button>

                                    <div
                                        x-cloak
                                        x-show="provinceOpen"
                                        x-transition:enter="transition ease-out duration-150"
                                        x-transition:enter-start="opacity-0 -translate-y-1"
                                        x-transition:enter-end="opacity-100 translate-y-0"
                                        x-transition:leave="transition ease-in duration-100"
                                        x-transition:leave-start="opacity-100 translate-y-0"
                                        x-transition:leave-end="opacity-0 -translate-y-1"
                                        class="absolute left-0 right-0 top-full z-40 mt-1.5 overflow-hidden rounded-2xl border border-[#DCE6E4] bg-white shadow-[0_18px_40px_-14px_rgba(11,30,34,0.24)] dark:border-white/15 dark:bg-[#131E24]"
                                    >
                                        <div class="border-b border-[#EDF2F1] bg-[#FAFDFC] p-2 dark:border-white/10 dark:bg-[#0B1215]">
                                            <div class="relative">
                                                <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#7B9094]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <circle cx="11" cy="11" r="8" />
                                                    <path d="m21 21-4.3-4.3" />
                                                </svg>
                                                <input
                                                    type="text"
                                                    x-ref="provinceSearchInput"
                                                    x-model="provinceQuery"
                                                    @keydown.enter.prevent="if (filteredProvinces.length > 0) selectProvince(filteredProvinces[0])"
                                                    :placeholder="$store.prefs.pick('Ketik provinsi...', 'Search province...')"
                                                    placeholder="Ketik provinsi..."
                                                    class="w-full rounded-xl border border-[#DCE6E4] bg-white py-2 pl-8 pr-3 text-xs text-[#1D1B1A] placeholder:text-[#9A958E] focus:border-[#0E8A80] focus:outline-none dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-slate-500"
                                                >
                                            </div>
                                        </div>

                                        <div
                                            data-lenis-prevent
                                            @wheel.stop
                                            @touchmove.stop
                                            class="max-h-56 overflow-y-auto overscroll-contain p-1.5"
                                        >
                                            <template x-for="prov in filteredProvinces" :key="prov">
                                                <button
                                                    type="button"
                                                    @click="selectProvince(prov)"
                                                    :class="form.province === prov
                                                        ? 'bg-[#E3F5F2] font-bold text-[#0B5F58] dark:bg-[#0E8A80]/25 dark:text-[#2DD4BF]'
                                                        : 'font-medium text-[#1D1B1A] hover:bg-[#F5F8F7] dark:text-slate-200 dark:hover:bg-white/10'"
                                                    class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-xs transition-colors"
                                                >
                                                    <span class="truncate" x-text="prov"></span>
                                                    <svg x-show="form.province === prov" viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <polyline points="20 6 9 17 4 12" />
                                                    </svg>
                                                </button>
                                            </template>
                                            <p x-show="filteredProvinces.length === 0" class="px-3 py-4 text-center text-xs text-[#7B9094] dark:text-slate-400" x-text="$store.prefs.pick('Provinsi tidak ditemukan', 'Province not found')">
                                                Provinsi tidak ditemukan
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Custom Searchable Kota / Kabupaten Dropdown (Always Opens Downward) --}}
                                <div class="relative" @click.outside="cityOpen = false" @keydown.escape.window="cityOpen = false">
                                    <label for="co-city-btn" class="block text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]"><span x-text="$store.prefs.pick('Kota / Kabupaten', 'City / Regency')">Kota / Kabupaten</span> <span class="text-rose-600 dark:text-rose-400">*</span></label>
                                    <button
                                        id="co-city-btn"
                                        type="button"
                                        @click="toggleCityDropdown()"
                                        :aria-expanded="cityOpen.toString()"
                                        :class="cityOpen ? 'border-[#0E8A80] ring-2 ring-[#0E8A80]/20 dark:border-[#2DD4BF]' : 'border-[#C9C5BE] hover:border-[#1D1B1A] dark:border-white/15 dark:hover:border-[#2DD4BF]'"
                                        class="mt-1.5 flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl border-[1.5px] bg-white px-4 py-3 text-left text-sm font-medium text-[#1D1B1A] shadow-2xs transition-all focus:outline-none dark:bg-[#131E24] dark:text-[#F4F4F1]"
                                    >
                                        <span class="truncate" x-text="form.city || $store.prefs.pick('Pilih Kota / Kab', 'Select City')">Kota Denpasar</span>
                                        <svg
                                            viewBox="0 0 24 24"
                                            class="h-4 w-4 shrink-0 text-[#6B6763] transition-transform duration-200 dark:text-slate-400"
                                            :class="cityOpen ? 'rotate-180 text-[#0E8A80] dark:text-[#2DD4BF]' : ''"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <polyline points="6 9 12 15 18 9" />
                                        </svg>
                                    </button>

                                    <div
                                        x-cloak
                                        x-show="cityOpen"
                                        x-transition:enter="transition ease-out duration-150"
                                        x-transition:enter-start="opacity-0 -translate-y-1"
                                        x-transition:enter-end="opacity-100 translate-y-0"
                                        x-transition:leave="transition ease-in duration-100"
                                        x-transition:leave-start="opacity-100 translate-y-0"
                                        x-transition:leave-end="opacity-0 -translate-y-1"
                                        class="absolute left-0 right-0 top-full z-40 mt-1.5 overflow-hidden rounded-2xl border border-[#DCE6E4] bg-white shadow-[0_18px_40px_-14px_rgba(11,30,34,0.24)] dark:border-white/15 dark:bg-[#131E24]"
                                    >
                                        <div class="border-b border-[#EDF2F1] bg-[#FAFDFC] p-2 dark:border-white/10 dark:bg-[#0B1215]">
                                            <div class="relative">
                                                <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#7B9094]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <circle cx="11" cy="11" r="8" />
                                                    <path d="m21 21-4.3-4.3" />
                                                </svg>
                                                <input
                                                    type="text"
                                                    x-ref="citySearchInput"
                                                    x-model="cityQuery"
                                                    @keydown.enter.prevent="if (filteredCities.length > 0) selectCity(filteredCities[0])"
                                                    :placeholder="$store.prefs.pick('Ketik kota/kab...', 'Search city...')"
                                                    placeholder="Ketik kota/kab..."
                                                    class="w-full rounded-xl border border-[#DCE6E4] bg-white py-2 pl-8 pr-3 text-xs text-[#1D1B1A] placeholder:text-[#9A958E] focus:border-[#0E8A80] focus:outline-none dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-slate-500"
                                                >
                                            </div>
                                        </div>

                                        <div
                                            data-lenis-prevent
                                            @wheel.stop
                                            @touchmove.stop
                                            class="max-h-56 overflow-y-auto overscroll-contain p-1.5"
                                        >
                                            <template x-for="cityName in filteredCities" :key="cityName">
                                                <button
                                                    type="button"
                                                    @click="selectCity(cityName)"
                                                    :class="form.city === cityName
                                                        ? 'bg-[#E3F5F2] font-bold text-[#0B5F58] dark:bg-[#0E8A80]/25 dark:text-[#2DD4BF]'
                                                        : 'font-medium text-[#1D1B1A] hover:bg-[#F5F8F7] dark:text-slate-200 dark:hover:bg-white/10'"
                                                    class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-xs transition-colors"
                                                >
                                                    <span class="truncate" x-text="cityName"></span>
                                                    <svg x-show="form.city === cityName" viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <polyline points="20 6 9 17 4 12" />
                                                    </svg>
                                                </button>
                                            </template>
                                            <p x-show="filteredCities.length === 0" class="px-3 py-4 text-center text-xs text-[#7B9094] dark:text-slate-400" x-text="$store.prefs.pick('Kota / Kabupaten tidak ditemukan', 'City not found')">
                                                Kota / Kabupaten tidak ditemukan
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="co-postal" class="block text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Kode Pos', 'Postal Code')">Kode Pos</label>
                                    <input
                                        id="co-postal"
                                        type="text"
                                        inputmode="numeric"
                                        maxlength="10"
                                        x-model="form.postal_code"
                                        placeholder="80222"
                                        class="mt-1.5 w-full rounded-xl border-[1.5px] border-[#C9C5BE] bg-white px-4 py-3 text-sm text-[#1D1B1A] shadow-2xs placeholder:text-[#9A958E] transition-colors focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/20 focus:outline-none dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-slate-500 dark:focus:border-[#2DD4BF]"
                                    >
                                </div>
                            </div>

                            {{-- Full Address + Interactive Map Pin Picker --}}
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <label for="co-address" class="block text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]"><span x-text="$store.prefs.pick('Alamat Lengkap (Jalan, No. Rumah, Patokan)', 'Full Address (Street, House No., Landmark)')">Alamat Lengkap (Jalan, No. Rumah, Patokan)</span> <span class="text-rose-600 dark:text-rose-400">*</span></label>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <button
                                            type="button"
                                            @click="toggleMapPicker()"
                                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#0E8A80]/40 bg-[#E3F5F2] px-3 py-1 text-[11px] font-bold text-[#0B5F58] transition-colors hover:bg-[#0E8A80] hover:text-white dark:border-[#2DD4BF]/35 dark:bg-[#0E8A80]/20 dark:text-[#2DD4BF] dark:hover:bg-[#0E8A80] dark:hover:text-white"
                                        >
                                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                                <circle cx="12" cy="10" r="3" />
                                            </svg>
                                            <span x-text="mapOpen ? $store.prefs.pick('Tutup Peta', 'Close Map') : $store.prefs.pick('Tandai di Maps', 'Pin on Map')">Tandai di Maps</span>
                                        </button>

                                        <button
                                            type="button"
                                            @click="useCurrentLocation()"
                                            :disabled="locatingMap"
                                            class="inline-flex cursor-pointer items-center gap-1 rounded-full border border-[#C9C5BE] bg-white px-3 py-1 text-[11px] font-semibold text-[#1D1B1A] transition-colors hover:border-[#1D1B1A] disabled:opacity-50 dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF]"
                                        >
                                            <span x-text="locatingMap ? $store.prefs.pick('Mencari GPS...', 'Locating GPS...') : $store.prefs.pick('Lokasi Saya', 'My Location')">Lokasi Saya</span>
                                        </button>
                                    </div>
                                </div>

                                <input
                                    id="co-address"
                                    type="text"
                                    x-model="form.address"
                                    required
                                    :placeholder="$store.prefs.pick('Contoh: Jl. Pulau Belitung No. 18, Pedungan', 'Example: Jl. Pulau Belitung No. 18, Pedungan')"
                                    placeholder="Contoh: Jl. Pulau Belitung No. 18, Pedungan"
                                    class="mt-1.5 w-full rounded-xl border-[1.5px] border-[#C9C5BE] bg-white px-4 py-3 text-sm text-[#1D1B1A] shadow-2xs placeholder:text-[#9A958E] transition-colors focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/20 focus:outline-none dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-slate-500 dark:focus:border-[#2DD4BF]"
                                >

                                {{-- Pinned Coordinates Indicator --}}
                                <div x-cloak x-show="form.lat && form.lng" class="mt-2 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#0E8A80]/25 bg-[#F2FAF8] px-3.5 py-2 text-[11px] dark:border-[#2DD4BF]/30 dark:bg-[#0E8A80]/15">
                                    <span class="font-medium text-[#0B5F58] dark:text-[#2DD4BF]">
                                        <span x-text="$store.prefs.pick('Titik Maps ditandai:', 'Map pin set:')">Titik Maps ditandai:</span>
                                        <strong class="font-mono" x-text="`${Number(form.lat).toFixed(5)}, ${Number(form.lng).toFixed(5)}`"></strong>
                                    </span>
                                    <div class="flex items-center gap-3">
                                        <a
                                            :href="`https://www.google.com/maps?q=${form.lat},${form.lng}`"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="font-bold text-[#0E8A80] hover:underline dark:text-[#2DD4BF]"
                                            x-text="$store.prefs.pick('Buka Google Maps ↗', 'Open Google Maps ↗')"
                                        >
                                            Buka Google Maps ↗
                                        </a>
                                        <button
                                            type="button"
                                            @click="clearMapPin()"
                                            class="cursor-pointer font-bold text-rose-600 hover:underline dark:text-rose-400"
                                            x-text="$store.prefs.pick('Hapus Pin', 'Remove Pin')"
                                        >
                                            Hapus Pin
                                        </button>
                                    </div>
                                </div>

                                {{-- Interactive Leaflet Map Box --}}
                                <div
                                    x-cloak
                                    x-show="mapOpen"
                                    x-transition
                                    class="mt-3 overflow-hidden rounded-2xl border-[1.5px] border-[#C9C5BE] bg-white shadow-sm dark:border-white/15 dark:bg-[#131E24]"
                                >
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#ECEAE6] bg-[#FAF9F7] px-3.5 py-2 text-[11px] text-[#5C5854] dark:border-white/10 dark:bg-[#0B1215] dark:text-slate-300">
                                        <span x-text="$store.prefs.pick('Klik pada peta atau geser pin untuk menandai lokasi pengiriman Anda.', 'Click the map or drag the pin to mark your delivery location.')">Klik pada peta atau geser pin untuk menandai lokasi pengiriman Anda.</span>
                                        <span x-show="geocodingMap" class="font-semibold text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('Mengambil nama alamat...', 'Looking up address...')">Mengambil nama alamat...</span>
                                    </div>
                                    <div
                                        id="checkout-map-picker"
                                        data-lenis-prevent
                                        @wheel.stop
                                        @touchmove.stop
                                        class="h-64 w-full z-0"
                                    ></div>
                                </div>
                            </div>

                            <label class="inline-flex cursor-pointer items-center gap-2.5 pt-1 text-xs font-medium text-[#4A4744] dark:text-slate-300">
                                <input type="checkbox" x-model="saveAddress" class="h-4 w-4 rounded border-[#C9C5BE] accent-[#0E8A80] dark:border-white/20">
                                <span x-text="$store.prefs.pick('Simpan alamat ini untuk pesanan berikutnya.', 'Save this address for future orders.')">Simpan alamat ini untuk pesanan berikutnya.</span>
                            </label>
                        </div>
                    </section>

                    {{-- Delivery Method (Dynamic Regional Rates) --}}
                    <section>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="text-base font-bold tracking-[-0.02em] text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Metode Pengiriman', 'Shipping Method')">Metode Pengiriman</h2>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span
                                    class="rounded-full border border-[#1D1B1A]/12 bg-[#F5F4F1] px-2.5 py-0.5 font-mono text-[10px] font-bold text-[#4A4744] dark:border-white/15 dark:bg-white/8 dark:text-slate-300"
                                    x-text="`${(estimatedWeightGrams / 1000).toFixed(1)} kg`"
                                >1.0 kg</span>
                                <span
                                    class="rounded-full border border-[#0E8A80]/30 bg-[#E6F5F3] px-2.5 py-0.5 text-[10.5px] font-bold text-[#0B5F58] dark:border-[#2DD4BF]/30 dark:bg-[#0E8A80]/20 dark:text-[#2DD4BF]"
                                    x-text="shippingQuote.zone_label"
                                >Area Denpasar &amp; Badung</span>
                            </div>
                        </div>

                        <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <button
                                type="button"
                                @click="deliveryMethod = 'standard'"
                                :class="deliveryMethod === 'standard'
                                    ? 'border-[#1D1B1A] bg-[#F7F6F4] ring-1 ring-[#1D1B1A] dark:border-[#2DD4BF] dark:bg-[#0E8A80]/15 dark:ring-[#2DD4BF]'
                                    : 'border-[#E5E2DC] bg-white hover:border-[#1D1B1A]/40 dark:border-white/15 dark:bg-[#131E24] dark:hover:border-[#2DD4BF]/60'"
                                class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border p-4 text-left transition-all"
                            >
                                <div class="flex items-start gap-3">
                                    <span
                                        class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full border"
                                        :class="deliveryMethod === 'standard' ? 'border-[#1D1B1A] dark:border-[#2DD4BF]' : 'border-[#C7C3BC] dark:border-white/30'"
                                    >
                                        <span x-show="deliveryMethod === 'standard'" class="h-2 w-2 rounded-full bg-[#1D1B1A] dark:bg-[#2DD4BF]"></span>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="shippingQuote.options.standard.service">Pengiriman Standar / Ambil Gerai</p>
                                        <p class="mt-0.5 text-[11px] text-[#6B6763] dark:text-slate-400" x-text="`${shippingQuote.options.standard.courier} • ${shippingQuote.options.standard.eta}`">Kurir Yudindo • 1-2 hari kerja</p>
                                    </div>
                                </div>
                                <span
                                    class="shrink-0 text-xs font-bold tabular-nums text-[#1D1B1A] dark:text-[#F4F4F1]"
                                    x-text="shippingQuote.options.standard.cost > 0 ? formatRupiah(shippingQuote.options.standard.cost) : $store.prefs.pick('GRATIS', 'FREE')"
                                >GRATIS</span>
                            </button>

                            <button
                                type="button"
                                @click="deliveryMethod = 'express'"
                                :class="deliveryMethod === 'express'
                                    ? 'border-[#1D1B1A] bg-[#F7F6F4] ring-1 ring-[#1D1B1A] dark:border-[#2DD4BF] dark:bg-[#0E8A80]/15 dark:ring-[#2DD4BF]'
                                    : 'border-[#E5E2DC] bg-white hover:border-[#1D1B1A]/40 dark:border-white/15 dark:bg-[#131E24] dark:hover:border-[#2DD4BF]/60'"
                                class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border p-4 text-left transition-all"
                            >
                                <div class="flex items-start gap-3">
                                    <span
                                        class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full border"
                                        :class="deliveryMethod === 'express' ? 'border-[#1D1B1A] dark:border-[#2DD4BF]' : 'border-[#C7C3BC] dark:border-white/30'"
                                    >
                                        <span x-show="deliveryMethod === 'express'" class="h-2 w-2 rounded-full bg-[#1D1B1A] dark:bg-[#2DD4BF]"></span>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="shippingQuote.options.express.service">Express + Instalasi Teknisi</p>
                                        <p class="mt-0.5 text-[11px] text-[#6B6763] dark:text-slate-400" x-text="`${shippingQuote.options.express.courier} • ${shippingQuote.options.express.eta}`">Kurir Yudindo Express • Same-day</p>
                                    </div>
                                </div>
                                <span
                                    class="shrink-0 text-xs font-bold tabular-nums text-[#1D1B1A] dark:text-[#F4F4F1]"
                                    x-text="formatRupiah(shippingQuote.options.express.cost)"
                                >Rp 50.000</span>
                            </button>
                        </div>
                    </section>

                    {{-- Payment Method — Inline Selection Directly on This Page (AERA Style) --}}
                    <section>
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-base font-bold tracking-[-0.02em] text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Metode Pembayaran', 'Payment Method')">Metode Pembayaran</h2>
                            <span
                                class="font-mono text-[10px] font-semibold uppercase tracking-[0.14em]"
                                :class="paymentGroup === 'whatsapp' ? 'text-[#16A34A] dark:text-emerald-400' : 'text-[#0E8A80] dark:text-[#2DD4BF]'"
                                x-text="paymentGroup === 'whatsapp' ? $store.prefs.pick('Konfirmasi Admin WA', 'WhatsApp Admin Confirmation') : 'Midtrans {{ $midtransIsProduction ? 'Live' : 'Sandbox' }}'"
                            ></span>
                        </div>

                        <div
                            x-cloak
                            x-show="isWhatsappOnlyCheckout"
                            class="mt-3 flex items-start gap-2.5 rounded-xl border border-[#16A34A]/30 bg-[#F0FDF4] px-3.5 py-2.5 text-xs text-[#166534] dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200"
                        >
                            <svg viewBox="0 0 24 24" class="mt-0.5 h-4 w-4 shrink-0 text-[#16A34A] dark:text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <p class="leading-relaxed" x-text="$store.prefs.pick('Khusus pembelian promo Krisbow Industrial Fan, metode pembayaran Midtrans lainnya dikunci sementara — silakan selesaikan pemesanan melalui WhatsApp.', 'For the Krisbow Industrial Fan promo, other Midtrans methods are temporarily locked — please complete your order via WhatsApp.')">
                                Khusus pembelian promo <strong>Krisbow Industrial Fan</strong>, metode pembayaran Midtrans lainnya dikunci sementara — silakan selesaikan pemesanan melalui <strong>WhatsApp</strong>.
                            </p>
                        </div>

                        <div class="mt-3.5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                            {{-- Option 1: QRIS / GoPay --}}
                            <button
                                type="button"
                                :disabled="isWhatsappOnlyCheckout"
                                @click="selectPaymentGroup('qris')"
                                :class="isWhatsappOnlyCheckout
                                    ? 'cursor-not-allowed border-[#E5E2DC] bg-[#F3F2EF] text-[#8E8A84] opacity-60 dark:border-white/10 dark:bg-[#131E24]/50 dark:text-slate-500'
                                    : (paymentGroup === 'qris'
                                        ? 'cursor-pointer border-[#1D1B1A] bg-[#F7F6F4] text-[#1D1B1A] ring-1 ring-[#1D1B1A] dark:border-[#2DD4BF] dark:bg-[#0E8A80]/15 dark:text-white dark:ring-[#2DD4BF]'
                                        : 'cursor-pointer border-[#E5E2DC] bg-white text-[#1D1B1A] hover:border-[#1D1B1A]/40 dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF]/60')"
                                class="relative flex flex-col items-center justify-center gap-1 rounded-xl border px-3.5 py-3 text-xs font-bold transition-all"
                            >
                                <span class="flex items-center gap-2">
                                    <svg x-show="!isWhatsappOnlyCheckout" viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="7" height="7" rx="1" />
                                        <rect x="14" y="3" width="7" height="7" rx="1" />
                                        <rect x="3" y="14" width="7" height="7" rx="1" />
                                        <path d="M14 14h3v3h-3zM20 14v3h-3M14 20h7" />
                                    </svg>
                                    <svg x-cloak x-show="isWhatsappOnlyCheckout" viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 text-[#8E8A84] dark:text-slate-500" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                    </svg>
                                    <span>QRIS / GoPay</span>
                                </span>
                                <span x-cloak x-show="isWhatsappOnlyCheckout" class="font-mono text-[9px] font-semibold uppercase tracking-wider text-[#8E8A84] dark:text-slate-500" x-text="$store.prefs.pick('Terkunci', 'Locked')">Terkunci</span>
                            </button>

                            {{-- Option 2: Virtual Account --}}
                            <button
                                type="button"
                                :disabled="isWhatsappOnlyCheckout"
                                @click="selectPaymentGroup('va')"
                                :class="isWhatsappOnlyCheckout
                                    ? 'cursor-not-allowed border-[#E5E2DC] bg-[#F3F2EF] text-[#8E8A84] opacity-60 dark:border-white/10 dark:bg-[#131E24]/50 dark:text-slate-500'
                                    : (paymentGroup === 'va'
                                        ? 'cursor-pointer border-[#1D1B1A] bg-[#F7F6F4] text-[#1D1B1A] ring-1 ring-[#1D1B1A] dark:border-[#2DD4BF] dark:bg-[#0E8A80]/15 dark:text-white dark:ring-[#2DD4BF]'
                                        : 'cursor-pointer border-[#E5E2DC] bg-white text-[#1D1B1A] hover:border-[#1D1B1A]/40 dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF]/60')"
                                class="relative flex flex-col items-center justify-center gap-1 rounded-xl border px-3.5 py-3 text-xs font-bold transition-all"
                            >
                                <span class="flex items-center gap-2">
                                    <svg x-show="!isWhatsappOnlyCheckout" viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#1D1B1A] dark:text-[#F4F4F1]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11M20 10v11M8 14v3M12 14v3M16 14v3" />
                                    </svg>
                                    <svg x-cloak x-show="isWhatsappOnlyCheckout" viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 text-[#8E8A84] dark:text-slate-500" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                    </svg>
                                    <span>Virtual Account</span>
                                </span>
                                <span x-cloak x-show="isWhatsappOnlyCheckout" class="font-mono text-[9px] font-semibold uppercase tracking-wider text-[#8E8A84] dark:text-slate-500" x-text="$store.prefs.pick('Terkunci', 'Locked')">Terkunci</span>
                            </button>

                            {{-- Option 3: Credit / Debit Card --}}
                            <button
                                type="button"
                                :disabled="isWhatsappOnlyCheckout"
                                @click="selectPaymentGroup('card')"
                                :class="isWhatsappOnlyCheckout
                                    ? 'cursor-not-allowed border-[#E5E2DC] bg-[#F3F2EF] text-[#8E8A84] opacity-60 dark:border-white/10 dark:bg-[#131E24]/50 dark:text-slate-500'
                                    : (paymentGroup === 'card'
                                        ? 'cursor-pointer border-[#1D1B1A] bg-[#F7F6F4] text-[#1D1B1A] ring-1 ring-[#1D1B1A] dark:border-[#2DD4BF] dark:bg-[#0E8A80]/15 dark:text-white dark:ring-[#2DD4BF]'
                                        : 'cursor-pointer border-[#E5E2DC] bg-white text-[#1D1B1A] hover:border-[#1D1B1A]/40 dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF]/60')"
                                class="relative flex flex-col items-center justify-center gap-1 rounded-xl border px-3.5 py-3 text-xs font-bold transition-all"
                            >
                                <span class="flex items-center gap-2">
                                    <svg x-show="!isWhatsappOnlyCheckout" viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#1D1B1A] dark:text-[#F4F4F1]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="2" y="5" width="20" height="14" rx="2" />
                                        <line x1="2" y1="10" x2="22" y2="10" />
                                    </svg>
                                    <svg x-cloak x-show="isWhatsappOnlyCheckout" viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 text-[#8E8A84] dark:text-slate-500" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                    </svg>
                                    <span x-text="$store.prefs.pick('Kartu Kredit', 'Credit Card')">Kartu Kredit</span>
                                </span>
                                <span x-cloak x-show="isWhatsappOnlyCheckout" class="font-mono text-[9px] font-semibold uppercase tracking-wider text-[#8E8A84] dark:text-slate-500" x-text="$store.prefs.pick('Terkunci', 'Locked')">Terkunci</span>
                            </button>

                            {{-- Option 4: WhatsApp --}}
                            <button
                                type="button"
                                @click="selectPaymentGroup('whatsapp')"
                                :class="paymentGroup === 'whatsapp'
                                    ? 'border-[#16A34A] bg-[#F0FDF4] ring-1 ring-[#16A34A] dark:border-emerald-400 dark:bg-emerald-500/15 dark:ring-emerald-400'
                                    : 'border-[#E5E2DC] bg-white hover:border-[#16A34A]/50 dark:border-white/15 dark:bg-[#131E24] dark:hover:border-emerald-400/60'"
                                class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border px-3.5 py-3.5 text-xs font-bold text-[#1D1B1A] transition-all dark:text-[#F4F4F1]"
                            >
                                <svg viewBox="0 0 32 32" class="h-4 w-4 shrink-0 fill-[#25D366]" aria-hidden="true">
                                    <path d="M16.002 3C8.832 3 3 8.832 3 16c0 2.29.6 4.524 1.74 6.494L3 29l6.688-1.714A12.95 12.95 0 0 0 16.002 29C23.17 29 29 23.168 29 16S23.17 3 16.002 3zm0 23.62c-2.01 0-3.98-.54-5.7-1.56l-.41-.24-3.97 1.02 1.06-3.87-.27-.42A10.56 10.56 0 0 1 5.38 16c0-5.856 4.764-10.62 10.622-10.62 5.856 0 10.618 4.764 10.618 10.62 0 5.856-4.762 10.62-10.618 10.62zm5.826-7.95c-.32-.16-1.89-.93-2.18-1.04-.29-.11-.5-.16-.72.16-.21.32-.82 1.04-1.01 1.25-.18.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.58-.95-.85-1.59-1.89-1.78-2.21-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66 0 1.57 1.14 3.09 1.3 3.3.16.21 2.25 3.43 5.45 4.81.76.33 1.36.53 1.82.68.76.24 1.46.21 2.01.13.61-.09 1.89-.77 2.15-1.52.27-.74.27-1.38.19-1.52-.08-.13-.29-.21-.61-.37z" />
                                </svg>
                                <span>WhatsApp</span>
                            </button>
                        </div>

                        {{-- Inline Dynamic Sub-Panel for Selected Payment Method --}}
                        <div class="mt-3.5 rounded-xl border border-[#E7E5E0] bg-[#FAF9F7] p-4 text-xs dark:border-white/10 dark:bg-[#131E24]">
                            <template x-if="paymentGroup === 'qris'">
                                <div>
                                    <p class="font-bold text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Pilih Channel QR / e-Wallet (Langsung Muncul QR):', 'Select QR / e-Wallet Channel (Instant QR):')">Pilih Channel QR / e-Wallet (Langsung Muncul QR):</p>
                                    <div class="mt-2.5 flex flex-wrap gap-2">
                                        <template x-for="wallet in qrisChannels" :key="wallet.channel">
                                            <button
                                                type="button"
                                                @click="selectedQrisChannel = wallet.channel"
                                                :class="selectedQrisChannel === wallet.channel
                                                    ? 'border-[#1D1B1A] bg-[#1D1B1A] text-white dark:border-[#0E8A80] dark:bg-[#0E8A80]'
                                                    : 'border-[#D6D3CD] bg-white text-[#1D1B1A] hover:border-[#1D1B1A] dark:border-white/15 dark:bg-[#0B1215] dark:text-slate-200 dark:hover:border-[#2DD4BF]'"
                                                class="cursor-pointer rounded-lg border px-3.5 py-1.5 text-xs font-semibold transition-colors"
                                                x-text="wallet.label"
                                            ></button>
                                        </template>
                                    </div>
                                    <p class="mt-2.5 text-[#6B6763] dark:text-slate-400" x-text="$store.prefs.pick('Setelah Anda klik Bayar Sekarang, kode QR langsung tampil tanpa layar pemilihan ulang.', 'Once you click Pay Now, your QR code appears immediately with no extra steps.')">
                                        Setelah Anda klik <strong>Bayar Sekarang</strong>, kode QR langsung tampil tanpa layar pemilihan ulang.
                                    </p>
                                </div>
                            </template>

                            <template x-if="paymentGroup === 'va'">
                                <div>
                                    <p class="font-bold text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Pilih Bank Virtual Account (Langsung Muncul Nomor VA):', 'Choose Virtual Account Bank (Instant VA Number):')">Pilih Bank Virtual Account (Langsung Muncul Nomor VA):</p>
                                    <div class="mt-2.5 flex flex-wrap gap-2">
                                        <template x-for="bank in vaBanks" :key="bank.channel">
                                            <button
                                                type="button"
                                                @click="selectedVaChannel = bank.channel"
                                                :class="selectedVaChannel === bank.channel
                                                    ? 'border-[#1D1B1A] bg-[#1D1B1A] text-white dark:border-[#0E8A80] dark:bg-[#0E8A80]'
                                                    : 'border-[#D6D3CD] bg-white text-[#1D1B1A] hover:border-[#1D1B1A] dark:border-white/15 dark:bg-[#0B1215] dark:text-slate-200 dark:hover:border-[#2DD4BF]'"
                                                class="cursor-pointer rounded-lg border px-3.5 py-1.5 text-xs font-semibold transition-colors"
                                                x-text="bank.label"
                                            ></button>
                                        </template>
                                    </div>
                                    <p class="mt-2.5 text-[#6B6763] dark:text-slate-400" x-text="$store.prefs.pick('Nomor Virtual Account bank pilihan Anda langsung terbit tanpa memilih ulang.', 'Your chosen bank Virtual Account number is generated right away.')">
                                        Nomor Virtual Account bank pilihan Anda langsung terbit tanpa memilih ulang.
                                    </p>
                                </div>
                            </template>

                            <template x-if="paymentGroup === 'card'">
                                <div class="space-y-3">
                                    <p class="font-bold text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Kartu Kredit / Debit (Visa, Mastercard, JCB — Midtrans Core API 3DS)', 'Credit / Debit Card (Visa, Mastercard, JCB — Midtrans Core API 3DS)')">Kartu Kredit / Debit (Visa, Mastercard, JCB — Midtrans Core API 3DS)</p>
                                    <div class="grid gap-3 sm:grid-cols-12">
                                        <div class="sm:col-span-6">
                                            <label class="mb-1 block text-[11px] font-semibold text-[#5C5854] dark:text-slate-300" x-text="$store.prefs.pick('Nomor Kartu', 'Card Number')">Nomor Kartu</label>
                                            <input
                                                type="text"
                                                inputmode="numeric"
                                                autocomplete="cc-number"
                                                x-model="card.number"
                                                placeholder="4811 1111 1111 1114"
                                                maxlength="19"
                                                class="w-full rounded-lg border border-[#D6D3CD] bg-white px-3 py-2 text-xs font-mono text-[#1D1B1A] focus:border-[#0E8A80] focus:outline-none dark:border-white/15 dark:bg-[#0B1215] dark:text-[#F4F4F1] dark:focus:border-[#2DD4BF]"
                                            >
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="mb-1 block text-[11px] font-semibold text-[#5C5854] dark:text-slate-300" x-text="$store.prefs.pick('Bulan', 'Month')">Bulan</label>
                                            <input
                                                type="text"
                                                inputmode="numeric"
                                                autocomplete="cc-exp-month"
                                                x-model="card.exp_month"
                                                placeholder="12"
                                                maxlength="2"
                                                class="w-full rounded-lg border border-[#D6D3CD] bg-white px-3 py-2 text-xs font-mono text-[#1D1B1A] focus:border-[#0E8A80] focus:outline-none dark:border-white/15 dark:bg-[#0B1215] dark:text-[#F4F4F1] dark:focus:border-[#2DD4BF]"
                                            >
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="mb-1 block text-[11px] font-semibold text-[#5C5854] dark:text-slate-300" x-text="$store.prefs.pick('Tahun', 'Year')">Tahun</label>
                                            <input
                                                type="text"
                                                inputmode="numeric"
                                                autocomplete="cc-exp-year"
                                                x-model="card.exp_year"
                                                placeholder="2028"
                                                maxlength="4"
                                                class="w-full rounded-lg border border-[#D6D3CD] bg-white px-3 py-2 text-xs font-mono text-[#1D1B1A] focus:border-[#0E8A80] focus:outline-none dark:border-white/15 dark:bg-[#0B1215] dark:text-[#F4F4F1] dark:focus:border-[#2DD4BF]"
                                            >
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="mb-1 block text-[11px] font-semibold text-[#5C5854] dark:text-slate-300">CVV</label>
                                            <input
                                                type="password"
                                                inputmode="numeric"
                                                autocomplete="cc-csc"
                                                x-model="card.cvv"
                                                placeholder="123"
                                                maxlength="4"
                                                class="w-full rounded-lg border border-[#D6D3CD] bg-white px-3 py-2 text-xs font-mono text-[#1D1B1A] focus:border-[#0E8A80] focus:outline-none dark:border-white/15 dark:bg-[#0B1215] dark:text-[#F4F4F1] dark:focus:border-[#2DD4BF]"
                                            >
                                        </div>
                                    </div>
                                    <p class="text-[11px] text-[#6B6763] dark:text-slate-400" x-text="$store.prefs.pick('Data kartu dienkripsi langsung ke Midtrans Core API (PCI-DSS & 3DS) dan tidak pernah disimpan di server kami.', 'Card data is encrypted directly to Midtrans Core API (PCI-DSS & 3DS) and never stored on our servers.')">
                                        Data kartu dienkripsi langsung ke Midtrans Core API (PCI-DSS &amp; 3DS) dan tidak pernah disimpan di server kami.
                                    </p>
                                </div>
                            </template>

                            <template x-if="paymentGroup === 'whatsapp'">
                                <div class="space-y-1.5">
                                    <p class="font-bold text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Pembayaran & Konfirmasi via WhatsApp Admin', 'Payment & Confirmation via WhatsApp Admin')">Pembayaran &amp; Konfirmasi via WhatsApp Admin</p>
                                    <p class="leading-relaxed text-[#5C5854] dark:text-slate-300" x-text="$store.prefs.pick('Pesanan Anda akan tercatat otomatis lalu langsung membuka WhatsApp Admin Yudindo Elektrik ({{ $whatsappDisplay }}) lengkap dengan rincian produk, alamat pengiriman, dan total tagihan untuk konfirmasi transfer bank atau COD.', 'Your order will be recorded automatically and open Yudindo Elektrik WhatsApp Admin ({{ $whatsappDisplay }}) with full product details, shipping address, and total bill for bank transfer or COD confirmation.')">
                                        Pesanan Anda akan tercatat otomatis lalu langsung membuka WhatsApp Admin Yudindo Elektrik (<strong class="text-[#1D1B1A] dark:text-white">{{ $whatsappDisplay }}</strong>) lengkap dengan rincian produk, alamat pengiriman, dan total tagihan untuk konfirmasi transfer bank atau COD.
                                    </p>
                                </div>
                            </template>
                        </div>

                        @if (! $midtransConfigured)
                            <div class="mt-3 rounded-xl border border-amber-300/70 bg-amber-50 px-4 py-3 text-xs text-amber-900 dark:border-amber-400/30 dark:bg-amber-400/10 dark:text-amber-200">
                                <strong>Info Konfigurasi:</strong> Isi <code>MIDTRANS_SERVER_KEY</code> &amp; <code>MIDTRANS_CLIENT_KEY</code> di file <code>.env</code> untuk mengaktifkan Midtrans Core API.
                            </div>
                        @endif

                        <div
                            x-cloak
                            x-show="errorMessage !== ''"
                            class="mt-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/15 dark:text-rose-200"
                            x-text="errorMessage"
                        ></div>
                    </section>
                </div>

                {{-- RIGHT COLUMN: Minimalist Order Summary (Desktop: Full Sticky; Mobile: Totals & Pay below Form) --}}
                <aside class="space-y-6 lg:col-span-5 lg:border-l lg:border-[#ECEAE6] lg:pl-10 dark:lg:border-white/10 lg:sticky lg:top-8">
                    <div>
                        <div class="hidden lg:block">
                            <div class="flex items-center justify-between gap-2 pb-4 border-b border-[#ECEAE6] dark:border-white/10">
                                <h2 class="text-base font-extrabold tracking-[-0.02em] text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Ringkasan Pesanan', 'Order Summary')">Ringkasan Pesanan</h2>
                                <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#6B6763] underline underline-offset-4 transition-colors hover:text-[#1D1B1A] dark:text-slate-400 dark:hover:text-white" x-text="$store.prefs.pick('Ubah keranjang', 'Edit cart')">
                                    Ubah keranjang
                                </a>
                            </div>

                            {{-- Itemized Products (Larger & Wheel-Scrollable on Desktop) --}}
                            <div
                                @wheel="const el = $el; const hasScroll = el.scrollHeight > el.clientHeight + 2; if (!hasScroll) return; const atTop = el.scrollTop <= 1 && $event.deltaY < 0; const atBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 1 && $event.deltaY > 0; if (!atTop && !atBottom) { $event.stopPropagation(); }"
                                class="mt-4 max-h-[360px] divide-y divide-[#D6D3CD] overflow-y-auto pr-2 dark:divide-white/10"
                            >
                                <template x-for="(item, idx) in items" :key="'co-item-' + idx">
                                    <div class="flex items-center gap-4 py-4 first:pt-1 last:pb-1">
                                        <div class="h-18 w-18 shrink-0 overflow-hidden rounded-2xl border border-[#ECEAE6] bg-[#FAF9F7] dark:border-white/10 dark:bg-[#131E24]">
                                            <img
                                                :src="item.image || '{{ asset('images/yudindo-logo.png') }}'"
                                                :alt="item.name"
                                                class="h-full w-full object-cover"
                                                x-on:error="$event.target.src = 'https://placehold.co/120x120/F5F5F5/141414?text=Yudindo'"
                                            >
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="line-clamp-2 text-sm font-bold leading-snug text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="item.name"></p>
                                            <p class="mt-1 text-xs text-[#6B6763] dark:text-slate-400" x-text="(item.variant ? item.variant + ' • ' : '') + 'Qty: ' + item.qty"></p>
                                            <div class="mt-2.5 flex items-center gap-2">
                                                <button
                                                    type="button"
                                                    @click="updateItemQty(idx, -1)"
                                                    class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-[#E5E2DC] bg-[#FAF9F7] text-xs font-bold text-[#1D1B1A] transition-colors hover:border-[#1D1B1A] hover:bg-[#1D1B1A] hover:text-white dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#0E8A80] dark:hover:bg-[#0E8A80]"
                                                >&minus;</button>
                                                <span class="min-w-6 text-center text-xs font-bold tabular-nums dark:text-[#F4F4F1]" x-text="item.qty"></span>
                                                <button
                                                    type="button"
                                                    @click="updateItemQty(idx, 1)"
                                                    class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-[#E5E2DC] bg-[#FAF9F7] text-xs font-bold text-[#1D1B1A] transition-colors hover:border-[#1D1B1A] hover:bg-[#1D1B1A] hover:text-white dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#0E8A80] dark:hover:bg-[#0E8A80]"
                                                >+</button>
                                            </div>
                                        </div>
                                        <span class="shrink-0 text-sm font-extrabold tabular-nums text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="formatRupiah(item.price * item.qty)"></span>
                                    </div>
                                </template>
                            </div>

                            {{-- Proteksi Pengiriman (5% dari Subtotal Produk) - Desktop --}}
                            <label
                                :class="shippingProtection
                                    ? 'border-[#0E8A80] bg-[#F2FAF8] ring-1 ring-[#0E8A80]/20 dark:border-[#2DD4BF] dark:bg-[#0E8A80]/15 dark:ring-[#2DD4BF]/25'
                                    : 'border-[#C9C5BE] bg-white hover:border-[#0E8A80]/60 dark:border-white/15 dark:bg-[#131E24] dark:hover:border-[#2DD4BF]/60'"
                                class="mt-4 flex cursor-pointer items-start justify-between gap-3 rounded-xl border-[1.5px] p-3.5 transition-all"
                            >
                                <div class="flex items-start gap-2.5">
                                    <input
                                        type="checkbox"
                                        x-model="shippingProtection"
                                        class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer rounded border-[#C9C5BE] accent-[#0E8A80] dark:border-white/20"
                                    >
                                    <div>
                                        <p class="flex items-center gap-1.5 text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]">
                                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                                <path d="m9 12 2 2 4-4" />
                                            </svg>
                                            <span x-text="$store.prefs.pick('Proteksi Pengiriman (5%)', 'Shipping Protection (5%)')">Proteksi Pengiriman (5%)</span>
                                        </p>
                                        <p class="mt-0.5 text-[11px] leading-snug text-[#6B6763] dark:text-slate-400" x-text="$store.prefs.pick('Lindungi barang dari kerusakan atau kehilangan selama pengiriman.', 'Protect your items against damage or loss during transit.')">
                                            Lindungi barang dari kerusakan atau kehilangan selama pengiriman.
                                        </p>
                                    </div>
                                </div>
                                <span class="shrink-0 text-xs font-extrabold tabular-nums text-[#0E8A80] dark:text-[#2DD4BF]" x-text="formatRupiah(protectionFee)"></span>
                            </label>
                        </div>

                        {{-- Kode Voucher / Promo --}}
                        <div class="mt-4">
                            <label for="co-voucher" class="block text-[11px] font-bold uppercase tracking-[0.1em] text-[#5C5854] dark:text-slate-400" x-text="$store.prefs.pick('Kode Voucher / Promo', 'Voucher / Promo Code')">Kode Voucher / Promo</label>
                            <div class="mt-1.5 flex items-center gap-2">
                                <input
                                    id="co-voucher"
                                    type="text"
                                    x-model="voucherInput"
                                    :disabled="Boolean(appliedVoucher)"
                                    @keydown.enter.prevent="applyVoucher()"
                                    :placeholder="$store.prefs.pick('Contoh: YUDINDO10', 'Example: YUDINDO10')"
                                    placeholder="Contoh: YUDINDO10"
                                    class="w-full rounded-xl border-[1.5px] border-[#C9C5BE] bg-white px-3.5 py-2.5 font-mono text-xs font-semibold uppercase text-[#1D1B1A] placeholder:font-sans placeholder:normal-case placeholder:text-[#9A958E] focus:border-[#0E8A80] focus:outline-none disabled:bg-[#F5F4F1] dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-slate-500 dark:disabled:bg-white/5"
                                >
                                <button
                                    type="button"
                                    x-show="!appliedVoucher"
                                    @click="applyVoucher()"
                                    :disabled="voucherLoading || !voucherInput.trim()"
                                    class="shrink-0 cursor-pointer rounded-xl bg-[#1D1B1A] px-4 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#0E8A80] disabled:cursor-not-allowed disabled:opacity-45 dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6]"
                                    x-text="voucherLoading ? $store.prefs.pick('Cek...', 'Checking...') : $store.prefs.pick('Pakai', 'Apply')"
                                >Pakai</button>
                                <button
                                    type="button"
                                    x-cloak
                                    x-show="appliedVoucher"
                                    @click="removeVoucher()"
                                    class="shrink-0 cursor-pointer rounded-xl border border-rose-300 bg-rose-50 px-3.5 py-2.5 text-xs font-bold text-rose-700 transition-colors hover:bg-rose-600 hover:text-white dark:border-rose-500/30 dark:bg-rose-500/15 dark:text-rose-300"
                                    x-text="$store.prefs.pick('Hapus', 'Remove')"
                                >Hapus</button>
                            </div>
                            <p x-cloak x-show="voucherMessage" class="mt-1.5 text-[11px] font-semibold text-[#0B5F58] dark:text-[#2DD4BF]" x-text="voucherMessage"></p>
                            <p x-cloak x-show="voucherError" class="mt-1.5 text-[11px] font-semibold text-rose-600 dark:text-rose-400" x-text="voucherError"></p>
                        </div>

                        <div class="border-t-[1.5px] border-[#C9C5BE] pt-6 dark:border-white/12 lg:border-t-0 lg:pt-0">
                            <h2 class="mb-3 text-base font-extrabold tracking-[-0.02em] text-[#1D1B1A] dark:text-[#F4F4F1] lg:hidden" x-text="$store.prefs.pick('Ringkasan Pembayaran', 'Payment Summary')">Ringkasan Pembayaran</h2>

                            {{-- Totals Breakdown --}}
                            <div class="space-y-2.5 border-t border-[#ECEAE6] pt-4 text-xs dark:border-white/10 lg:mt-5">
                            <div class="flex items-center justify-between text-[#6B6763] dark:text-slate-400">
                                <span>Subtotal</span>
                                <span class="font-semibold tabular-nums text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="formatRupiah(subtotalAmount)"></span>
                            </div>
                            <div class="flex items-center justify-between text-[#6B6763] dark:text-slate-400">
                                <span x-text="`${$store.prefs.pick('Pengiriman', 'Shipping')} (${activeShippingOption.courier})`">Pengiriman</span>
                                <span class="font-semibold tabular-nums text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="shippingCost > 0 ? formatRupiah(shippingCost) : $store.prefs.pick('GRATIS', 'FREE')"></span>
                            </div>
                            <div x-cloak x-show="shippingProtection && protectionCost > 0" class="flex items-center justify-between text-[#6B6763] dark:text-slate-400">
                                <span x-text="$store.prefs.pick('Proteksi Pengiriman (5%)', 'Shipping Protection (5%)')">Proteksi Pengiriman (5%)</span>
                                <span class="font-semibold tabular-nums text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="formatRupiah(protectionCost)"></span>
                            </div>
                            <div x-cloak x-show="voucherDiscount > 0" class="flex items-center justify-between text-[#0B5F58] dark:text-[#2DD4BF]">
                                <span class="font-semibold" x-text="`${$store.prefs.pick('Diskon Voucher', 'Voucher Discount')} (${appliedVoucher?.code || ''})`">Diskon Voucher</span>
                                <span class="font-bold tabular-nums" x-text="`- ${formatRupiah(voucherDiscount)}`"></span>
                            </div>
                            <div class="flex items-center justify-between text-[#6B6763] dark:text-slate-400">
                                <span x-text="$store.prefs.pick('Biaya Layanan / PPN', 'Service Fee / Tax')">Biaya Layanan / PPN</span>
                                <span class="font-semibold text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('Termasuk', 'Included')">Termasuk</span>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-[#ECEAE6] pt-4 dark:border-white/10">
                            <span class="text-sm font-bold text-[#1D1B1A] dark:text-[#F4F4F1]">Total</span>
                            <span class="text-xl font-extrabold tabular-nums text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="formatRupiah(grandTotal)"></span>
                        </div>

                        {{-- Primary Place Order Button (Desktop inline; Mobile uses sticky bottom bar) --}}
                        <button
                            type="submit"
                            :disabled="submitting || items.length === 0"
                            :class="paymentGroup === 'whatsapp'
                                ? 'bg-[#16A34A] hover:bg-[#15803D]'
                                : 'bg-[#221F1D] hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6]'"
                            class="mt-5 hidden w-full cursor-pointer items-center justify-center gap-2 rounded-xl px-6 py-4 text-sm font-bold text-white shadow-xs transition-colors disabled:cursor-not-allowed disabled:opacity-50 lg:flex"
                        >
                            <svg x-show="!submitting && paymentGroup !== 'whatsapp'" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                            <svg x-cloak x-show="!submitting && paymentGroup === 'whatsapp'" viewBox="0 0 32 32" class="h-4 w-4 fill-current" aria-hidden="true">
                                <path d="M16.002 3C8.832 3 3 8.832 3 16c0 2.29.6 4.524 1.74 6.494L3 29l6.688-1.714A12.95 12.95 0 0 0 16.002 29C23.17 29 29 23.168 29 16S23.17 3 16.002 3zm0 23.62c-2.01 0-3.98-.54-5.7-1.56l-.41-.24-3.97 1.02 1.06-3.87-.27-.42A10.56 10.56 0 0 1 5.38 16c0-5.856 4.764-10.62 10.622-10.62 5.856 0 10.618 4.764 10.618 10.62 0 5.856-4.762 10.62-10.618 10.62zm5.826-7.95c-.32-.16-1.89-.93-2.18-1.04-.29-.11-.5-.16-.72.16-.21.32-.82 1.04-1.01 1.25-.18.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.58-.95-.85-1.59-1.89-1.78-2.21-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66 0 1.57 1.14 3.09 1.3 3.3.16.21 2.25 3.43 5.45 4.81.76.33 1.36.53 1.82.68.76.24 1.46.21 2.01.13.61-.09 1.89-.77 2.15-1.52.27-.74.27-1.38.19-1.52-.08-.13-.29-.21-.61-.37z" />
                            </svg>
                            <span
                                x-show="!submitting"
                                x-text="paymentGroup === 'whatsapp' ? `${$store.prefs.pick('Pesan via WhatsApp', 'Order via WhatsApp')} — ${formatRupiah(grandTotal)}` : `${$store.prefs.pick('Bayar Sekarang', 'Pay Now')} — ${formatRupiah(grandTotal)}`"
                            >Bayar Sekarang</span>
                            <span
                                x-cloak
                                x-show="submitting"
                                x-text="paymentGroup === 'whatsapp' ? $store.prefs.pick('Membuka WhatsApp...', 'Opening WhatsApp...') : $store.prefs.pick('Memproses Pembayaran...', 'Processing Payment...')"
                            >Memproses Pembayaran...</span>
                        </button>

                        <p class="mt-3 text-[11px] leading-relaxed text-[#7D7872] dark:text-slate-400">
                            <span x-text="$store.prefs.pick('Dengan melakukan pemesanan, Anda menyetujui', 'By placing an order, you agree to our')">Dengan melakukan pemesanan, Anda menyetujui</span>
                            <a href="{{ route('home') }}#faq" class="underline underline-offset-2 hover:text-[#1D1B1A] dark:hover:text-white" x-text="$store.prefs.pick('Syarat & Ketentuan', 'Terms & Conditions')">Syarat &amp; Ketentuan</a>
                            <span x-text="$store.prefs.pick('serta Garansi Resmi Yudindo Elektrik.', 'and Yudindo Elektrik Official Warranty.')">serta Garansi Resmi Yudindo Elektrik.</span>
                        </p>
                        </div>
                    </div>

                    {{-- Minimalist Need Help Strip — Gemini AI & WhatsApp Logos Only --}}
                    <div class="flex items-center justify-between border-t border-[#ECEAE6] pt-5 dark:border-white/10">
                        <h3 class="text-xs font-bold text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Butuh Bantuan?', 'Need Help?')">Butuh Bantuan?</h3>
                        <div class="flex items-center gap-2.5">
                            <button
                                type="button"
                                @click="window.dispatchEvent(new CustomEvent('advisor:open'))"
                                aria-label="Tanya AI Gemini"
                                title="Tanya AI Gemini"
                                class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-xl border border-[#E5E2DC] bg-white shadow-2xs transition-all hover:-translate-y-0.5 hover:border-[#4285F4]/50 hover:shadow-sm dark:border-white/15 dark:bg-[#131E24]"
                            >
                                <svg viewBox="0 0 28 28" class="h-6 w-6" fill="none" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="checkout-gemini-grad" x1="2" y1="2" x2="26" y2="26" gradientUnits="userSpaceOnUse">
                                            <stop offset="0%" stop-color="#4285F4" />
                                            <stop offset="52%" stop-color="#9B72CB" />
                                            <stop offset="100%" stop-color="#D96570" />
                                        </linearGradient>
                                    </defs>
                                    <path
                                        d="M14 2C14 8.627 19.373 14 26 14C19.373 14 14 19.373 14 26C14 19.373 8.627 14 2 14C8.627 14 14 8.627 14 2Z"
                                        fill="url(#checkout-gemini-grad)"
                                    />
                                </svg>
                            </button>

                            <a
                                href="https://wa.me/{{ $whatsapp }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="Hubungi WhatsApp"
                                title="Hubungi WhatsApp"
                                class="flex h-11 w-11 items-center justify-center rounded-xl border border-[#E5E2DC] bg-white shadow-2xs transition-all hover:-translate-y-0.5 hover:border-[#25D366]/60 hover:shadow-sm dark:border-white/15 dark:bg-[#131E24]"
                            >
                                <svg viewBox="0 0 32 32" class="h-6 w-6 fill-[#25D366]" aria-hidden="true">
                                    <path d="M16.002 3C8.832 3 3 8.832 3 16c0 2.29.6 4.524 1.74 6.494L3 29l6.688-1.714A12.95 12.95 0 0 0 16.002 29C23.17 29 29 23.168 29 16S23.17 3 16.002 3zm0 23.62c-2.01 0-3.98-.54-5.7-1.56l-.41-.24-3.97 1.02 1.06-3.87-.27-.42A10.56 10.56 0 0 1 5.38 16c0-5.856 4.764-10.62 10.622-10.62 5.856 0 10.618 4.764 10.618 10.62 0 5.856-4.762 10.62-10.618 10.62zm5.826-7.95c-.32-.16-1.89-.93-2.18-1.04-.29-.11-.5-.16-.72.16-.21.32-.82 1.04-1.01 1.25-.18.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.58-.95-.85-1.59-1.89-1.78-2.21-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66 0 1.57 1.14 3.09 1.3 3.3.16.21 2.25 3.43 5.45 4.81.76.33 1.36.53 1.82.68.76.24 1.46.21 2.01.13.61-.09 1.89-.77 2.15-1.52.27-.74.27-1.38.19-1.52-.08-.13-.29-.21-.61-.37z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </aside>

                {{-- MOBILE STICKY BOTTOM PAYMENT BAR (Follows scroll on responsive < lg) --}}
                <div class="fixed inset-x-0 bottom-0 z-50 border-t-[1.5px] border-[#C9C5BE] bg-white/95 px-4 py-3 shadow-[0_-12px_32px_-12px_rgba(17,36,40,0.2)] backdrop-blur-md dark:border-white/12 dark:bg-[#0B1215]/95 lg:hidden">
                    <div class="mx-auto flex max-w-2xl items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#6B6763] dark:text-slate-400">
                                <span x-text="$store.prefs.pick('Total Bayar', 'Total Due')">Total Bayar</span>
                                <span x-cloak x-show="shippingProtection" class="rounded bg-[#E3F5F2] px-1.5 py-0.5 text-[9px] font-bold text-[#0E8A80] dark:bg-[#0E8A80]/25 dark:text-[#2DD4BF]" x-text="$store.prefs.pick('+Proteksi', '+Protected')">+Proteksi</span>
                            </p>
                            <p class="truncate text-lg font-extrabold tabular-nums text-[#1D1B1A] dark:text-[#F4F4F1]" x-text="formatRupiah(grandTotal)"></p>
                        </div>

                        <button
                            type="submit"
                            :disabled="submitting || items.length === 0"
                            :class="paymentGroup === 'whatsapp'
                                ? 'bg-[#16A34A] hover:bg-[#15803D]'
                                : 'bg-[#221F1D] hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6]'"
                            class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl px-5 py-3.5 text-xs font-bold text-white shadow-xs transition-colors disabled:cursor-not-allowed disabled:opacity-50 sm:px-6 sm:text-sm"
                        >
                            <svg x-show="!submitting && paymentGroup !== 'whatsapp'" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                            <svg x-cloak x-show="!submitting && paymentGroup === 'whatsapp'" viewBox="0 0 32 32" class="h-4 w-4 fill-current" aria-hidden="true">
                                <path d="M16.002 3C8.832 3 3 8.832 3 16c0 2.29.6 4.524 1.74 6.494L3 29l6.688-1.714A12.95 12.95 0 0 0 16.002 29C23.17 29 29 23.168 29 16S23.17 3 16.002 3zm0 23.62c-2.01 0-3.98-.54-5.7-1.56l-.41-.24-3.97 1.02 1.06-3.87-.27-.42A10.56 10.56 0 0 1 5.38 16c0-5.856 4.764-10.62 10.622-10.62 5.856 0 10.618 4.764 10.618 10.62 0 5.856-4.762 10.62-10.618 10.62zm5.826-7.95c-.32-.16-1.89-.93-2.18-1.04-.29-.11-.5-.16-.72.16-.21.32-.82 1.04-1.01 1.25-.18.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.58-.95-.85-1.59-1.89-1.78-2.21-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66 0 1.57 1.14 3.09 1.3 3.3.16.21 2.25 3.43 5.45 4.81.76.33 1.36.53 1.82.68.76.24 1.46.21 2.01.13.61-.09 1.89-.77 2.15-1.52.27-.74.27-1.38.19-1.52-.08-.13-.29-.21-.61-.37z" />
                            </svg>
                            <span
                                x-show="!submitting"
                                x-text="paymentGroup === 'whatsapp' ? $store.prefs.pick('Pesan WhatsApp', 'Order WhatsApp') : $store.prefs.pick('Bayar Sekarang', 'Pay Now')"
                            >Bayar Sekarang</span>
                            <span
                                x-cloak
                                x-show="submitting"
                                x-text="paymentGroup === 'whatsapp' ? $store.prefs.pick('Membuka WA...', 'Opening WA...') : $store.prefs.pick('Memproses...', 'Processing...')"
                            >Memproses...</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin=""
></script>
<script>
    const INDONESIA_REGIONS = {
        'Bali': ['Kota Denpasar', 'Kabupaten Badung', 'Kabupaten Gianyar', 'Kabupaten Tabanan', 'Kabupaten Klungkung', 'Kabupaten Bangli', 'Kabupaten Karangasem', 'Kabupaten Buleleng', 'Kabupaten Jembrana'],
        'DKI Jakarta': ['Jakarta Selatan', 'Jakarta Pusat', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara', 'Kepulauan Seribu'],
        'Jawa Barat': ['Kota Bandung', 'Kabupaten Bandung', 'Kota Bekasi', 'Kabupaten Bekasi', 'Kota Bogor', 'Kabupaten Bogor', 'Kota Depok', 'Kota Cimahi', 'Kota Cirebon', 'Kota Sukabumi', 'Kota Tasikmalaya', 'Kabupaten Karawang', 'Kabupaten Garut', 'Kabupaten Purwakarta'],
        'Jawa Tengah': ['Kota Semarang', 'Kota Surakarta (Solo)', 'Kota Magelang', 'Kota Pekalongan', 'Kota Tegal', 'Kota Salatiga', 'Kabupaten Banyumas', 'Kabupaten Cilacap', 'Kabupaten Klaten', 'Kabupaten Kudus', 'Kabupaten Sleman', 'Kabupaten Jepara'],
        'DI Yogyakarta': ['Kota Yogyakarta', 'Kabupaten Sleman', 'Kabupaten Bantul', 'Kabupaten Kulon Progo', 'Kabupaten Gunungkidul'],
        'Jawa Timur': ['Kota Surabaya', 'Kota Malang', 'Kabupaten Malang', 'Kabupaten Sidoarjo', 'Kabupaten Gresik', 'Kota Kediri', 'Kota Batu', 'Kota Madiun', 'Kota Mojokerto', 'Kota Pasuruan', 'Kota Probolinggo', 'Kabupaten Banyuwangi', 'Kabupaten Jember'],
        'Banten': ['Kota Tangerang', 'Kota Tangerang Selatan', 'Kabupaten Tangerang', 'Kota Serang', 'Kabupaten Serang', 'Kota Cilegon', 'Kabupaten Lebak', 'Kabupaten Pandeglang'],
        'Aceh': ['Kota Banda Aceh', 'Kota Lhokseumawe', 'Kota Sabang', 'Kota Langsa', 'Kabupaten Aceh Besar', 'Kabupaten Pidie'],
        'Sumatera Utara': ['Kota Medan', 'Kota Binjai', 'Kota Pematangsiantar', 'Kota Tebing Tinggi', 'Kabupaten Deli Serdang', 'Kabupaten Karo', 'Kabupaten Simalungun'],
        'Sumatera Barat': ['Kota Padang', 'Kota Bukittinggi', 'Kota Payakumbuh', 'Kota Pariaman', 'Kota Solok', 'Kabupaten Agam', 'Kabupaten Tanah Datar'],
        'Riau': ['Kota Pekanbaru', 'Kota Dumai', 'Kabupaten Kampar', 'Kabupaten Siak', 'Kabupaten Bengkalis'],
        'Kepulauan Riau': ['Kota Batam', 'Kota Tanjungpinang', 'Kabupaten Bintan', 'Kabupaten Karimun'],
        'Jambi': ['Kota Jambi', 'Kota Sungai Penuh', 'Kabupaten Muaro Jambi', 'Kabupaten Bungo'],
        'Sumatera Selatan': ['Kota Palembang', 'Kota Lubuklinggau', 'Kota Prabumulih', 'Kota Pagar Alam', 'Kabupaten Banyuasin', 'Kabupaten Muara Enim'],
        'Bengkulu': ['Kota Bengkulu', 'Kabupaten Rejang Lebong', 'Kabupaten Bengkulu Tengah'],
        'Lampung': ['Kota Bandar Lampung', 'Kota Metro', 'Kabupaten Lampung Selatan', 'Kabupaten Lampung Tengah', 'Kabupaten Pesawaran'],
        'Kepulauan Bangka Belitung': ['Kota Pangkalpinang', 'Kabupaten Bangka', 'Kabupaten Belitung'],
        'Nusa Tenggara Barat': ['Kota Mataram', 'Kota Bima', 'Kabupaten Lombok Barat', 'Kabupaten Lombok Tengah', 'Kabupaten Lombok Timur', 'Kabupaten Lombok Utara', 'Kabupaten Sumbawa'],
        'Nusa Tenggara Timur': ['Kota Kupang', 'Kabupaten Manggarai Barat (Labuan Bajo)', 'Kabupaten Sikka', 'Kabupaten Ende', 'Kabupaten Sumba Timur'],
        'Kalimantan Barat': ['Kota Pontianak', 'Kota Singkawang', 'Kabupaten Kubu Raya', 'Kabupaten Sambas', 'Kabupaten Ketapang'],
        'Kalimantan Tengah': ['Kota Palangka Raya', 'Kabupaten Kotawaringin Barat', 'Kabupaten Kotawaringin Timur', 'Kabupaten Kapuas'],
        'Kalimantan Selatan': ['Kota Banjarmasin', 'Kota Banjarbaru', 'Kabupaten Banjar', 'Kabupaten Tanah Laut'],
        'Kalimantan Timur': ['Kota Samarinda', 'Kota Balikpapan', 'Kota Bontang', 'Kabupaten Kutai Kartanegara', 'Kabupaten Penajam Paser Utara'],
        'Kalimantan Utara': ['Kota Tarakan', 'Kabupaten Bulungan', 'Kabupaten Nunukan'],
        'Sulawesi Utara': ['Kota Manado', 'Kota Bitung', 'Kota Tomohon', 'Kota Kotamobagu', 'Kabupaten Minahasa'],
        'Sulawesi Tengah': ['Kota Palu', 'Kabupaten Donggala', 'Kabupaten Poso', 'Kabupaten Morowali'],
        'Sulawesi Selatan': ['Kota Makassar', 'Kota Parepare', 'Kota Palopo', 'Kabupaten Gowa', 'Kabupaten Maros', 'Kabupaten Bone'],
        'Sulawesi Tenggara': ['Kota Kendari', 'Kota Baubau', 'Kabupaten Konawe', 'Kabupaten Kolaka'],
        'Gorontalo': ['Kota Gorontalo', 'Kabupaten Gorontalo', 'Kabupaten Bone Bolango'],
        'Sulawesi Barat': ['Kabupaten Mamuju', 'Kabupaten Polewali Mandar', 'Kabupaten Majene'],
        'Maluku': ['Kota Ambon', 'Kota Tual', 'Kabupaten Maluku Tengah'],
        'Maluku Utara': ['Kota Ternate', 'Kota Tidore Kepulauan', 'Kabupaten Halmahera Utara'],
        'Papua': ['Kota Jayapura', 'Kabupaten Jayapura', 'Kabupaten Biak Numfor'],
        'Papua Barat': ['Kabupaten Manokwari', 'Kabupaten Fakfak', 'Kabupaten Kaimana'],
        'Papua Barat Daya': ['Kota Sorong', 'Kabupaten Sorong', 'Kabupaten Raja Ampat'],
        'Papua Selatan': ['Kabupaten Merauke', 'Kabupaten Asmat'],
        'Papua Tengah': ['Kabupaten Mimika', 'Kabupaten Nabire'],
        'Papua Pegunungan': ['Kabupaten Jayawijaya', 'Kabupaten Yahukimo'],
    };

    const PROVINCE_CENTERS = {
        'Bali': [-8.6705, 115.2126],
        'DKI Jakarta': [-6.2088, 106.8456],
        'Jawa Barat': [-6.9175, 107.6191],
        'Jawa Tengah': [-6.9667, 110.4167],
        'DI Yogyakarta': [-7.7956, 110.3695],
        'Jawa Timur': [-7.2575, 112.7521],
        'Banten': [-6.1200, 106.1503],
        'Nusa Tenggara Barat': [-8.5833, 116.1167],
        'Sumatera Utara': [3.5952, 98.6722],
        'Sulawesi Selatan': [-5.1477, 119.4327],
        'Kalimantan Timur': [-1.2379, 116.8529],
    };

    const registerSecureCheckoutPage = () => {
        Alpine.data('secureCheckoutPage', (config) => ({
            config,
            step: 2,
            items: [],
            isDirectCheckout: false,
            deliveryMethod: 'standard',
            paymentGroup: 'qris',
            selectedQrisChannel: 'qris',
            qrisChannels: [
                { channel: 'qris', label: 'QRIS (Semua E-Wallet & Bank)' },
                { channel: 'gopay', label: 'GoPay' },
                { channel: 'shopeepay', label: 'ShopeePay' },
            ],
            selectedVaChannel: 'bca_va',
            vaBanks: [
                { channel: 'bca_va', label: 'BCA VA' },
                { channel: 'bri_va', label: 'BRI VA' },
                { channel: 'bni_va', label: 'BNI VA' },
                { channel: 'echannel', label: 'Mandiri Bill' },
            ],
            provinceList: Object.keys(INDONESIA_REGIONS),
            provinceOpen: false,
            provinceQuery: '',
            cityOpen: false,
            cityQuery: '',
            mapOpen: false,
            locatingMap: false,
            geocodingMap: false,
            mapInstance: null,
            mapMarker: null,
            saveAddress: true,
            submitting: false,
            errorMessage: '',
            shippingProtection: false,
            voucherInput: '',
            voucherLoading: false,
            voucherMessage: '',
            voucherError: '',
            appliedVoucher: null,
            voucherDiscount: 0,
            shippingQuote: {
                zone: 'bali_metro',
                zone_label: 'Area Denpasar & Badung',
                options: {
                    standard: { method: 'standard', courier: 'Kurir Yudindo', service: 'Pengiriman Standar / Ambil Gerai', cost: 0, eta: '1-2 hari kerja' },
                    express: { method: 'express', courier: 'Kurir Yudindo Express', service: 'Express + Instalasi Teknisi', cost: 50000, eta: 'Same-day area Denpasar & Badung' },
                },
            },
            card: {
                number: '',
                exp_month: '',
                exp_year: '',
                cvv: '',
            },
            form: {
                country: 'Indonesia',
                first_name: config.customer?.first_name || '',
                last_name: config.customer?.last_name || '',
                email: config.customer?.email || '',
                phone: config.customer?.phone || '',
                address: config.customer?.shipping_address?.address || '',
                city: config.customer?.shipping_address?.city || 'Kota Denpasar',
                postal_code: config.customer?.shipping_address?.postal_code || '80222',
                province: config.customer?.shipping_address?.province || 'Bali',
                lat: null,
                lng: null,
            },

            get availableCities() {
                return INDONESIA_REGIONS[this.form.province] || ['Kota Denpasar'];
            },

            get filteredProvinces() {
                const q = this.provinceQuery.trim().toLowerCase();
                if (! q) {
                    return this.provinceList;
                }
                return this.provinceList.filter((p) => p.toLowerCase().includes(q));
            },

            get filteredCities() {
                const q = this.cityQuery.trim().toLowerCase();
                if (! q) {
                    return this.availableCities;
                }
                return this.availableCities.filter((c) => c.toLowerCase().includes(q));
            },

            toggleProvinceDropdown() {
                this.cityOpen = false;
                this.provinceOpen = ! this.provinceOpen;
                if (this.provinceOpen) {
                    this.provinceQuery = '';
                    this.$nextTick(() => this.$refs.provinceSearchInput?.focus({ preventScroll: true }));
                }
            },

            selectProvince(prov) {
                this.form.province = prov;
                this.provinceOpen = false;
                this.provinceQuery = '';
                this.onProvinceChange();
            },

            toggleCityDropdown() {
                this.provinceOpen = false;
                this.cityOpen = ! this.cityOpen;
                if (this.cityOpen) {
                    this.cityQuery = '';
                    this.$nextTick(() => this.$refs.citySearchInput?.focus({ preventScroll: true }));
                }
            },

            selectCity(cityName) {
                this.form.city = cityName;
                this.cityOpen = false;
                this.cityQuery = '';
                this.refreshShippingQuote();
            },

            onProvinceChange() {
                const cities = this.availableCities;
                if (! cities.includes(this.form.city)) {
                    this.form.city = cities[0] || '';
                }

                if (this.mapInstance && PROVINCE_CENTERS[this.form.province]) {
                    const [lat, lng] = PROVINCE_CENTERS[this.form.province];
                    this.mapInstance.setView([lat, lng], 11);
                }

                this.refreshShippingQuote();
            },

            get estimatedWeightGrams() {
                let total = 0;
                for (const item of this.items || []) {
                    const qty = Math.max(1, Number(item.qty || 1));
                    const name = String(item.name || '').toLowerCase();
                    let unit = 750;
                    if (name.includes('industrial fan') || name.includes('kipas')) unit = 4200;
                    else if (name.includes('kabel') || name.includes('cable') || name.includes('50m')) unit = 3200;
                    else if (name.includes('rice cooker') || name.includes('magic com') || name.includes('blender') || name.includes('bor cordless')) unit = 2200;
                    else if (name.includes('speaker') || name.includes('subwoofer') || name.includes('solar 200w')) unit = 1800;
                    else if (name.includes('regulator') || name.includes('jet shower') || name.includes('set top box') || name.includes('antena')) unit = 900;
                    else if (name.includes('seal tape') || name.includes('baterai') || name.includes('fitting') || name.includes('steker') || name.includes('mcb') || name.includes('kanebo')) unit = 300;
                    total += unit * qty;
                }
                return Math.max(500, total);
            },

            async refreshShippingQuote() {
                if (! this.config.shippingEstimateUrl) {
                    return;
                }
                try {
                    const params = new URLSearchParams({
                        province: this.form.province || 'Bali',
                        city: this.form.city || 'Kota Denpasar',
                        weight: String(this.estimatedWeightGrams),
                        postal_code: this.form.postal_code || '',
                    });
                    const response = await fetch(`${this.config.shippingEstimateUrl}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (response.ok) {
                        const data = await response.json();
                        if (data && data.options) {
                            this.shippingQuote = data;
                        }
                    }
                } catch {
                    // Keep existing shipping quote if offline.
                }
            },

            async applyVoucher() {
                const code = this.voucherInput.trim().toUpperCase();
                if (! code || this.voucherLoading) {
                    return;
                }

                this.voucherLoading = true;
                this.voucherError = '';
                this.voucherMessage = '';

                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
                    const response = await fetch(this.config.voucherValidateUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({
                            code,
                            subtotal: Math.round(this.subtotalAmount + this.protectionCost),
                        }),
                    });

                    const data = await response.json().catch(() => ({}));
                    if (! response.ok || ! data.valid) {
                        this.appliedVoucher = null;
                        this.voucherDiscount = 0;
                        this.voucherError = data.message || 'Kode voucher tidak valid.';
                        return;
                    }

                    this.appliedVoucher = data.voucher;
                    this.voucherDiscount = Number(data.discount) || 0;
                    this.voucherInput = data.voucher?.code || code;
                    this.voucherMessage = data.message || 'Voucher berhasil diterapkan.';
                } catch {
                    this.voucherError = 'Gagal memeriksa kode voucher. Coba lagi.';
                } finally {
                    this.voucherLoading = false;
                }
            },

            removeVoucher() {
                this.appliedVoucher = null;
                this.voucherDiscount = 0;
                this.voucherInput = '';
                this.voucherMessage = '';
                this.voucherError = '';
            },

            toggleMapPicker() {
                this.mapOpen = ! this.mapOpen;
                if (this.mapOpen) {
                    this.$nextTick(() => this.initMap());
                }
            },

            initMap() {
                if (typeof window.L === 'undefined') {
                    this.errorMessage = 'Peta belum siap dimuat. Pastikan koneksi internet aktif lalu coba lagi.';
                    return;
                }

                const container = document.getElementById('checkout-map-picker');
                if (! container) {
                    return;
                }

                const defaultCenter = PROVINCE_CENTERS[this.form.province] || [-8.6705, 115.2126];
                const startLat = this.form.lat ? Number(this.form.lat) : defaultCenter[0];
                const startLng = this.form.lng ? Number(this.form.lng) : defaultCenter[1];

                if (! this.mapInstance) {
                    this.mapInstance = window.L.map(container).setView([startLat, startLng], this.form.lat ? 16 : 12);
                    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap',
                    }).addTo(this.mapInstance);

                    this.mapInstance.on('click', (e) => {
                        this.setMapPin(e.latlng.lat, e.latlng.lng, true);
                    });

                    if (this.form.lat && this.form.lng) {
                        this.setMapPin(startLat, startLng, false);
                    }
                } else {
                    this.mapInstance.invalidateSize();
                }

                window.setTimeout(() => {
                    this.mapInstance?.invalidateSize();
                }, 200);
            },

            setMapPin(lat, lng, shouldReverseGeocode = true) {
                this.form.lat = Number(lat);
                this.form.lng = Number(lng);

                if (this.mapInstance && typeof window.L !== 'undefined') {
                    if (this.mapMarker) {
                        this.mapMarker.setLatLng([this.form.lat, this.form.lng]);
                    } else {
                        this.mapMarker = window.L.marker([this.form.lat, this.form.lng], { draggable: true }).addTo(this.mapInstance);
                        this.mapMarker.on('dragend', () => {
                            const pos = this.mapMarker.getLatLng();
                            this.setMapPin(pos.lat, pos.lng, true);
                        });
                    }
                    this.mapInstance.panTo([this.form.lat, this.form.lng]);
                }

                if (shouldReverseGeocode) {
                    this.reverseGeocode(this.form.lat, this.form.lng);
                }
            },

            async reverseGeocode(lat, lng) {
                this.geocodingMap = true;
                try {
                    const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&accept-language=id`;
                    const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    const data = await response.json().catch(() => null);
                    if (data && data.display_name) {
                        const addr = data.address || {};
                        const road = [addr.road, addr.house_number, addr.suburb || addr.village || addr.neighbourhood].filter(Boolean).join(', ');
                        this.form.address = road || data.display_name.split(',').slice(0, 3).join(', ').trim();
                        if (addr.postcode) {
                            this.form.postal_code = String(addr.postcode);
                        }
                    }
                } catch {
                    // Keep coordinates even if reverse geocoding is offline.
                } finally {
                    this.geocodingMap = false;
                }
            },

            useCurrentLocation() {
                if (! navigator.geolocation) {
                    this.errorMessage = 'Browser Anda tidak mendukung deteksi lokasi GPS.';
                    return;
                }

                this.locatingMap = true;
                this.errorMessage = '';

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        this.locatingMap = false;
                        this.mapOpen = true;
                        this.$nextTick(() => {
                            this.initMap();
                            this.setMapPin(position.coords.latitude, position.coords.longitude, true);
                            this.mapInstance?.setView([position.coords.latitude, position.coords.longitude], 16);
                        });
                    },
                    () => {
                        this.locatingMap = false;
                        this.errorMessage = 'Izin lokasi ditolak. Anda bisa menandai langsung di peta secara manual.';
                        this.mapOpen = true;
                        this.$nextTick(() => this.initMap());
                    },
                    { enableHighAccuracy: true, timeout: 10000 },
                );
            },

            clearMapPin() {
                this.form.lat = null;
                this.form.lng = null;
                if (this.mapMarker && this.mapInstance) {
                    this.mapInstance.removeLayer(this.mapMarker);
                    this.mapMarker = null;
                }
            },

            init() {
                try {
                    const savedAddr = JSON.parse(window.localStorage.getItem('yudindo_saved_address') || 'null');
                    if (savedAddr && typeof savedAddr === 'object') {
                        this.form.address = savedAddr.address || this.form.address;
                        this.form.postal_code = savedAddr.postal_code || this.form.postal_code;
                        if (savedAddr.province && INDONESIA_REGIONS[savedAddr.province]) {
                            this.form.province = savedAddr.province;
                        }
                        const cities = this.availableCities;
                        if (savedAddr.city && cities.includes(savedAddr.city)) {
                            this.form.city = savedAddr.city;
                        } else {
                            this.form.city = cities[0] || this.form.city;
                        }
                        if (savedAddr.lat && savedAddr.lng) {
                            this.form.lat = Number(savedAddr.lat);
                            this.form.lng = Number(savedAddr.lng);
                        }
                    }
                } catch {
                    // Ignore storage restrictions.
                }

                // Load regional shipping quote immediately for saved/default province & city.
                this.refreshShippingQuote();

                // Prefer direct checkout items (from "Bayar Sekarang") if present, otherwise use cart.
                try {
                    const direct = JSON.parse(window.sessionStorage.getItem('yudindo_checkout_items') || 'null');
                    if (Array.isArray(direct) && direct.length > 0) {
                        this.items = direct;
                        this.isDirectCheckout = true;
                        if (this.isWhatsappOnlyCheckout) {
                            this.paymentGroup = 'whatsapp';
                        }
                        return;
                    }
                } catch {
                    // Ignore sessionStorage errors.
                }

                try {
                    const cart = window.yudindoCart
                        ? window.yudindoCart.load()
                        : JSON.parse(window.localStorage.getItem('yudindo_cart') || '[]');
                    if (Array.isArray(cart)) {
                        this.items = cart;
                    }
                } catch {
                    this.items = [];
                }

                if (this.isWhatsappOnlyCheckout) {
                    this.paymentGroup = 'whatsapp';
                }
            },

            get isWhatsappOnlyCheckout() {
                return this.items.some((item) => {
                    if (! item) {
                        return false;
                    }
                    const sku = String(item.sku || '').toUpperCase();
                    const name = String(item.name || '').toLowerCase();

                    return Boolean(item.whatsappOnly)
                        || sku === 'YUD-FAN-019'
                        || sku === 'YD-OFFER-FAN'
                        || name.includes('krisbow industrial fan');
                });
            },

            selectPaymentGroup(group) {
                if (this.isWhatsappOnlyCheckout && group !== 'whatsapp') {
                    this.paymentGroup = 'whatsapp';
                    return;
                }
                this.paymentGroup = group;
                this.step = 3;
            },

            get activePaymentChannel() {
                if (this.paymentGroup === 'qris') {
                    return this.selectedQrisChannel || 'qris';
                }
                if (this.paymentGroup === 'va') {
                    return this.selectedVaChannel || 'bca_va';
                }
                if (this.paymentGroup === 'card') {
                    return 'credit_card';
                }
                if (this.paymentGroup === 'whatsapp') {
                    return 'whatsapp';
                }
                return 'qris';
            },

            get subtotalAmount() {
                return this.items.reduce((sum, item) => sum + ((Number(item.price) || 0) * (Number(item.qty) || 1)), 0);
            },

            get activeShippingOption() {
                return this.deliveryMethod === 'express'
                    ? this.shippingQuote.options.express
                    : this.shippingQuote.options.standard;
            },

            get shippingCost() {
                return Number(this.activeShippingOption?.cost) || 0;
            },

            get protectionFee() {
                return Math.round(this.subtotalAmount * 0.05);
            },

            get protectionCost() {
                return this.shippingProtection ? this.protectionFee : 0;
            },

            get grandTotal() {
                return Math.max(1, this.subtotalAmount + this.shippingCost + this.protectionCost - this.voucherDiscount);
            },

            formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value) || 0);
            },

            updateItemQty(index, delta) {
                const item = this.items[index];
                if (! item) {
                    return;
                }
                item.qty = (Number(item.qty) || 1) + delta;
                if (item.qty <= 0) {
                    this.items.splice(index, 1);
                }
                this.syncStorage();
            },

            syncStorage() {
                try {
                    if (this.isDirectCheckout) {
                        window.sessionStorage.setItem('yudindo_checkout_items', JSON.stringify(this.items));
                    } else if (window.yudindoCart) {
                        window.yudindoCart.save(this.items);
                    } else {
                        window.localStorage.setItem('yudindo_cart', JSON.stringify(this.items));
                    }
                } catch {
                    // Ignore storage errors.
                }
            },

            ensureMidtrans3dsLoaded() {
                return new Promise((resolve, reject) => {
                    if (window.MidtransNew3ds && typeof window.MidtransNew3ds.getCardToken === 'function') {
                        resolve(window.MidtransNew3ds);
                        return;
                    }

                    const existing = document.querySelector('script[data-yudindo-midtrans-3ds]');
                    if (existing) {
                        existing.addEventListener('load', () => resolve(window.MidtransNew3ds), { once: true });
                        existing.addEventListener('error', () => reject(new Error('Gagal memuat Midtrans 3DS')), { once: true });
                        return;
                    }

                    const script = document.createElement('script');
                    script.id = 'midtrans-script';
                    script.type = 'text/javascript';
                    script.src = this.config.core3dsUrl;
                    script.setAttribute('data-environment', this.config.isProduction ? 'production' : 'sandbox');
                    script.setAttribute('data-client-key', this.config.clientKey);
                    script.setAttribute('data-yudindo-midtrans-3ds', '1');
                    script.async = true;
                    script.onload = () => resolve(window.MidtransNew3ds);
                    script.onerror = () => reject(new Error('Gagal memuat Midtrans Core API 3DS script'));
                    document.head.appendChild(script);
                });
            },

            async tokenizeCreditCard() {
                const number = this.card.number.replace(/\D/g, '');
                const expMonth = this.card.exp_month.replace(/\D/g, '').padStart(2, '0');
                const expYearRaw = this.card.exp_year.replace(/\D/g, '');
                const expYear = expYearRaw.length === 2 ? `20${expYearRaw}` : expYearRaw;
                const cvv = this.card.cvv.replace(/\D/g, '');

                if (number.length < 13 || expMonth.length !== 2 || expYear.length !== 4 || cvv.length < 3) {
                    throw new Error('Lengkapi Nomor Kartu, Bulan, Tahun, dan CVV dengan benar.');
                }

                const midtrans3ds = await this.ensureMidtrans3dsLoaded();

                return new Promise((resolve, reject) => {
                    midtrans3ds.getCardToken(
                        {
                            card_number: number,
                            card_exp_month: expMonth,
                            card_exp_year: expYear,
                            card_cvv: cvv,
                        },
                        {
                            onSuccess: (response) => {
                                if (response && response.token_id) {
                                    resolve(response.token_id);
                                } else {
                                    reject(new Error('Midtrans tidak mengembalikan token kartu yang valid.'));
                                }
                            },
                            onFailure: (response) => {
                                reject(new Error(response?.status_message || 'Data kartu ditolak oleh Midtrans.'));
                            },
                        },
                    );
                });
            },

            clearAfterPayment() {
                try {
                    const source = window.sessionStorage.getItem('yudindo_checkout_source');
                    if (this.isDirectCheckout && source === 'cart_selection') {
                        const existingCart = window.yudindoCart
                            ? window.yudindoCart.load()
                            : JSON.parse(window.localStorage.getItem('yudindo_cart') || '[]');
                        const purchasedKeys = new Set(
                            this.items.map((item) => `${item.sku || ''}::${item.variant || ''}::${Boolean(item.withInstallation)}::${item.name || ''}`)
                        );
                        const remaining = Array.isArray(existingCart)
                            ? existingCart.filter((item) => ! purchasedKeys.has(`${item.sku || ''}::${item.variant || ''}::${Boolean(item.withInstallation)}::${item.name || ''}`))
                            : [];
                        window.sessionStorage.removeItem('yudindo_checkout_items');
                        window.sessionStorage.removeItem('yudindo_checkout_source');
                        if (window.yudindoCart) {
                            window.yudindoCart.save(remaining, true);
                        } else {
                            window.localStorage.setItem('yudindo_cart', JSON.stringify(remaining));
                        }
                        return;
                    }

                    if (this.isDirectCheckout) {
                        window.sessionStorage.removeItem('yudindo_checkout_items');
                        window.sessionStorage.removeItem('yudindo_checkout_source');
                    } else if (window.yudindoCart) {
                        window.yudindoCart.save([], true);
                    } else {
                        window.localStorage.setItem('yudindo_cart', '[]');
                    }
                } catch {
                    // Ignore storage errors.
                }
            },

            async placeOrder() {
                if (this.submitting || this.items.length === 0) {
                    return;
                }

                this.step = 3;
                this.submitting = true;
                this.errorMessage = '';

                const fullName = `${this.form.first_name} ${this.form.last_name}`.trim();
                const pinNote = (this.form.lat && this.form.lng)
                    ? `(Maps: ${Number(this.form.lat).toFixed(5)}, ${Number(this.form.lng).toFixed(5)})`
                    : '';
                const fullAddress = [
                    this.form.address.trim(),
                    this.form.city.trim(),
                    this.form.province.trim(),
                    this.form.postal_code.trim(),
                    pinNote,
                ].filter(Boolean).join(', ');

                if (this.saveAddress) {
                    try {
                        window.localStorage.setItem('yudindo_saved_address', JSON.stringify({
                            address: this.form.address.trim(),
                            city: this.form.city.trim(),
                            postal_code: this.form.postal_code.trim(),
                            province: this.form.province.trim(),
                            lat: this.form.lat,
                            lng: this.form.lng,
                        }));
                    } catch {
                        // Ignore storage errors.
                    }
                }

                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
                    const normalizedItems = this.items.map((item) => ({
                        name: String(item.name || 'Produk Yudindo'),
                        sku: item.sku ? String(item.sku) : null,
                        price: Math.max(1, Math.round(Number(item.price) || 0)),
                        qty: Math.max(1, Math.round(Number(item.qty) || 1)),
                        withInstallation: Boolean(item.withInstallation || this.deliveryMethod === 'express'),
                    }));

                    if (this.shippingProtection && this.protectionCost > 0) {
                        normalizedItems.push({
                            name: 'Proteksi Pengiriman (5%)',
                            sku: 'PROT-SHIP-5',
                            price: Math.max(1, Math.round(this.protectionCost)),
                            qty: 1,
                            withInstallation: false,
                        });
                    }

                    if (this.paymentGroup === 'whatsapp') {
                        const waResponse = await fetch(this.config.whatsappCheckoutUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                            },
                            body: JSON.stringify({
                                items: normalizedItems,
                                total: Math.max(0, Math.round(this.grandTotal)),
                                customer: fullName || this.form.email.trim(),
                                customer_email: this.form.email.trim(),
                                customer_phone: this.form.phone.trim(),
                                shipping_address: fullAddress,
                                province: this.form.province,
                                city: this.form.city,
                                delivery_method: this.deliveryMethod,
                                voucher_code: this.appliedVoucher?.code || null,
                                source: 'checkout_whatsapp',
                            }),
                        });

                        const waData = await waResponse.json().catch(() => ({}));
                        if (! waResponse.ok) {
                            const firstValidation = waData?.errors ? Object.values(waData.errors)[0]?.[0] : null;
                            this.errorMessage = firstValidation || waData.message || 'Gagal mencatat pesanan WhatsApp. Silakan coba lagi.';
                            return;
                        }

                        const orderCode = waData?.order?.code ? `*Kode Pesanan:* ${waData.order.code}\n` : '';
                        const deliveryLabel = this.deliveryMethod === 'express'
                            ? 'Express + Instalasi Teknisi (Rp 50.000)'
                            : 'Pengiriman Standar / Ambil Gerai (GRATIS)';
                        const mapsLink = (this.form.lat && this.form.lng)
                            ? `\n*Lokasi Maps:* https://www.google.com/maps?q=${this.form.lat},${this.form.lng}`
                            : '';
                        const itemLines = normalizedItems
                            .map((item, idx) => `${idx + 1}. ${item.name} (${item.qty}x) — ${this.formatRupiah(item.price * item.qty)}`)
                            .join('\n');

                        const message = [
                            'Halo Admin Yudindo Elektrik, saya ingin memesan dan menyelesaikan pembayaran via WhatsApp:',
                            '',
                            `${orderCode}*Nama:* ${fullName}`,
                            `*No. HP:* ${this.form.phone.trim()}`,
                            `*Email:* ${this.form.email.trim()}`,
                            `*Pengiriman:* ${deliveryLabel}`,
                            `*Alamat:* ${fullAddress}${mapsLink}`,
                            '',
                            '*Rincian Pesanan:*',
                            itemLines,
                            '',
                            `*Total Pembayaran:* ${this.formatRupiah(this.grandTotal)}`,
                            '',
                            'Mohon info rekening transfer / konfirmasi pesanan ini. Terima kasih!',
                        ].join('\n');

                        this.clearAfterPayment();
                        window.location.href = `https://wa.me/${this.config.whatsapp}?text=${encodeURIComponent(message)}`;
                        return;
                    }

                    let cardTokenId = null;
                    if (this.activePaymentChannel === 'credit_card') {
                        cardTokenId = await this.tokenizeCreditCard();
                    }

                    const response = await fetch(this.config.checkoutUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({
                            customer_name: fullName,
                            customer_email: this.form.email.trim(),
                            customer_phone: this.form.phone.trim(),
                            shipping_address: fullAddress,
                            province: this.form.province,
                            city: this.form.city,
                            delivery_method: this.deliveryMethod,
                            shipping_cost: this.shippingCost,
                            voucher_code: this.appliedVoucher?.code || null,
                            payment_channel: this.activePaymentChannel,
                            card_token_id: cardTokenId,
                            items: normalizedItems,
                            source: 'secure_checkout_midtrans',
                        }),
                    });

                    const data = await response.json().catch(() => ({}));

                    if (response.status === 401 && data.redirect) {
                        window.location.href = data.redirect;
                        return;
                    }

                    if (! response.ok) {
                        const firstValidation = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                        this.errorMessage = firstValidation || data.message || 'Gagal memulai pembayaran Midtrans Core API. Silakan coba lagi.';
                        return;
                    }

                    const destinationUrl = data.payment_page_url || data.qris_page_url || data.redirect_url || data.status_url;
                    if (destinationUrl) {
                        this.clearAfterPayment();
                        window.location.href = destinationUrl;
                        return;
                    }
                } catch (err) {
                    this.errorMessage = err?.message || 'Koneksi bermasalah saat menghubungi Midtrans Core API. Silakan coba beberapa saat lagi.';
                } finally {
                    this.submitting = false;
                }
            },
        }));
    };

    if (window.Alpine && typeof window.Alpine.data === 'function') {
        registerSecureCheckoutPage();
    } else {
        document.addEventListener('alpine:init', registerSecureCheckoutPage);
    }
</script>
@endpush
