@extends('layouts.app')

@section('title', 'Checkout — Yudindo Elektrik')
@section('meta_description', 'Halaman pembayaran aman Yudindo Elektrik dengan pemilihan metode pengiriman dan metode pembayaran Midtrans langsung di tempat.')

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
            'shopUrl' => route('shop.index'),
            'whatsapp' => $whatsapp,
            'customer' => [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => (string) ($customer['email'] ?? ''),
                'phone' => (string) ($customer['phone'] ?? ''),
            ],
        ];
    @endphp

    <div
        x-data="secureCheckoutPage(@js($checkoutConfig))"
        class="min-h-screen bg-white text-[#1D1B1A]"
    >
        {{-- 1. Top Checkout Header with Existing Brand Logo, Inline 4-Step Stepper & Live Account --}}
        <header class="border-b border-[#ECEAE6] bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="group flex shrink-0 items-center" aria-label="Yudindo Elektrik — Beranda">
                    <img
                        src="{{ asset('images/yudindo-logo.png') }}"
                        alt="Yudindo Elektrik"
                        width="480"
                        height="156"
                        class="h-9 w-auto object-contain transition-transform duration-300 group-hover:-translate-y-0.5"
                        loading="eager"
                        decoding="async"
                    />
                </a>

                {{-- Inline 4-Step Progress Stepper (Identical to QRIS & Status Page) --}}
                <nav aria-label="Tahap Checkout" class="hidden items-center gap-2 text-xs lg:flex">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-[#0E8A80]">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#E3F5F2] text-[10px] font-bold">✓</span>
                        <span>Keranjang</span>
                    </span>
                    <span class="h-px w-5 bg-[#CFE4E0]"></span>

                    <span
                        :class="step >= 3
                            ? 'inline-flex items-center gap-1.5 font-semibold text-[#0E8A80]'
                            : 'inline-flex items-center gap-1.5 rounded-full bg-[#0B1E22] px-3.5 py-1.5 font-bold text-white shadow-xs'"
                    >
                        <span
                            :class="step >= 3
                                ? 'flex h-5 w-5 items-center justify-center rounded-full bg-[#E3F5F2] text-[10px] font-bold'
                                : 'flex h-4 w-4 items-center justify-center rounded-full bg-white/15 text-[10px]'"
                            x-text="step >= 3 ? '✓' : '2'"
                        >2</span>
                        <span>Pengiriman</span>
                    </span>
                    <span class="h-px w-5" :class="step >= 3 ? 'bg-[#CFE4E0]' : 'bg-[#E7E5E0]'"></span>

                    <span
                        :class="step >= 3
                            ? 'inline-flex items-center gap-1.5 rounded-full bg-[#0B1E22] px-3.5 py-1.5 font-bold text-white shadow-xs'
                            : 'inline-flex items-center gap-1.5 font-medium text-[#8C8781]'"
                    >
                        <span
                            :class="step >= 3
                                ? 'flex h-4 w-4 items-center justify-center rounded-full bg-white/15 text-[10px]'
                                : 'flex h-5 w-5 items-center justify-center rounded-full bg-[#ECEAE6] text-[10px] font-bold text-[#6B6763]'"
                        >3</span>
                        <span>Pembayaran</span>
                    </span>
                    <span class="h-px w-5 bg-[#E7E5E0]"></span>

                    <span class="inline-flex items-center gap-1.5 font-medium text-[#8C8781]">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#ECEAE6] text-[10px] font-bold text-[#6B6763]">4</span>
                        <span>Orderan Selesai</span>
                    </span>
                </nav>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('customer.orders.index') }}"
                        class="flex items-center gap-2.5 rounded-full border border-[#ECEAE6] bg-[#FAF9F7] py-1 pl-1.5 pr-3.5 text-xs text-[#6B6763] transition-colors hover:border-[#0E8A80] hover:bg-white hover:text-[#1D1B1A]"
                    >
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#0B1E22] text-[11px] font-bold uppercase text-white">
                            @if (! empty($customer['avatar']))
                                <img src="{{ $customer['avatar'] }}" alt="{{ $fullName ?: 'Pelanggan' }}" class="h-full w-full object-cover">
                            @else
                                {{ strtoupper(substr($fullName ?: 'P', 0, 1)) }}
                            @endif
                        </span>
                        <span class="max-w-[160px] truncate font-semibold text-[#1D1B1A]">{{ $fullName ?: ($customer['email'] ?? 'Pelanggan') }}</span>
                    </a>
                </div>
            </div>
        </header>

        {{-- 2. Main 2-Column Checkout Body --}}
        <div class="mx-auto max-w-6xl px-5 py-8 sm:px-8 sm:py-10">
            {{-- Empty Cart State --}}
            <div
                x-cloak
                x-show="items.length === 0"
                class="mx-auto max-w-lg rounded-2xl border border-dashed border-[#D6D3CD] bg-[#FAF9F7] px-6 py-14 text-center"
            >
                <p class="text-base font-bold text-[#1D1B1A]">Keranjang Checkout Masih Kosong</p>
                <p class="mt-1.5 text-xs text-[#6B6763]">
                    Pilih produk elektronik terlebih dahulu dari halaman katalog atau detail produk untuk melanjutkan pembayaran.
                </p>
                <a
                    href="{{ route('shop.index') }}"
                    class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#221F1D] px-6 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                >
                    <span>Mulai Belanja</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <form
                x-show="items.length > 0"
                @submit.prevent="placeOrder()"
                class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10"
            >
                {{-- LEFT COLUMN: Shipping Information + Delivery Method + Payment Method (Inline) --}}
                <div class="space-y-8 lg:col-span-7">
                    {{-- Shipping Information --}}
                    <section>
                        <h1 class="text-lg font-bold tracking-[-0.02em] text-[#1D1B1A]">Informasi Pengiriman</h1>

                        <div class="mt-4 space-y-4">
                            <div>
                                <label for="co-country" class="block text-xs font-medium text-[#6B6763]">Negara / Wilayah</label>
                                <input
                                    id="co-country"
                                    type="text"
                                    x-model="form.country"
                                    readonly
                                    class="mt-1.5 w-full rounded-lg border border-[#E5E2DC] bg-[#FAF9F7] px-3.5 py-2.5 text-xs font-medium text-[#1D1B1A] focus:outline-none"
                                >
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="co-first-name" class="block text-xs font-medium text-[#6B6763]">Nama Depan *</label>
                                    <input
                                        id="co-first-name"
                                        type="text"
                                        x-model="form.first_name"
                                        required
                                        placeholder="Nama depan"
                                        class="mt-1.5 w-full rounded-lg border border-[#E5E2DC] bg-white px-3.5 py-2.5 text-xs text-[#1D1B1A] placeholder:text-[#A8A39D] focus:border-[#1D1B1A] focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label for="co-last-name" class="block text-xs font-medium text-[#6B6763]">Nama Belakang</label>
                                    <input
                                        id="co-last-name"
                                        type="text"
                                        x-model="form.last_name"
                                        placeholder="Nama belakang (opsional)"
                                        class="mt-1.5 w-full rounded-lg border border-[#E5E2DC] bg-white px-3.5 py-2.5 text-xs text-[#1D1B1A] placeholder:text-[#A8A39D] focus:border-[#1D1B1A] focus:outline-none"
                                    >
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="co-email" class="block text-xs font-medium text-[#6B6763]">Alamat Email *</label>
                                    <input
                                        id="co-email"
                                        type="email"
                                        x-model="form.email"
                                        required
                                        placeholder="nama@email.com"
                                        class="mt-1.5 w-full rounded-lg border border-[#E5E2DC] bg-white px-3.5 py-2.5 text-xs text-[#1D1B1A] placeholder:text-[#A8A39D] focus:border-[#1D1B1A] focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label for="co-phone" class="block text-xs font-medium text-[#6B6763]">Nomor WhatsApp / HP *</label>
                                    <input
                                        id="co-phone"
                                        type="tel"
                                        x-model="form.phone"
                                        required
                                        placeholder="081234567890"
                                        class="mt-1.5 w-full rounded-lg border border-[#E5E2DC] bg-white px-3.5 py-2.5 text-xs text-[#1D1B1A] placeholder:text-[#A8A39D] focus:border-[#1D1B1A] focus:outline-none"
                                    >
                                </div>
                            </div>

                            <div>
                                <label for="co-address" class="block text-xs font-medium text-[#6B6763]">Alamat Lengkap (Jalan, No. Rumah, Patokan) *</label>
                                <input
                                    id="co-address"
                                    type="text"
                                    x-model="form.address"
                                    required
                                    placeholder="Contoh: Jl. Pulau Belitung No. 18, Pedungan"
                                    class="mt-1.5 w-full rounded-lg border border-[#E5E2DC] bg-white px-3.5 py-2.5 text-xs text-[#1D1B1A] placeholder:text-[#A8A39D] focus:border-[#1D1B1A] focus:outline-none"
                                >
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <div>
                                    <label for="co-city" class="block text-xs font-medium text-[#6B6763]">Kota / Kabupaten *</label>
                                    <input
                                        id="co-city"
                                        type="text"
                                        x-model="form.city"
                                        required
                                        placeholder="Denpasar"
                                        class="mt-1.5 w-full rounded-lg border border-[#E5E2DC] bg-white px-3.5 py-2.5 text-xs text-[#1D1B1A] placeholder:text-[#A8A39D] focus:border-[#1D1B1A] focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label for="co-postal" class="block text-xs font-medium text-[#6B6763]">Kode Pos</label>
                                    <input
                                        id="co-postal"
                                        type="text"
                                        x-model="form.postal_code"
                                        placeholder="80222"
                                        class="mt-1.5 w-full rounded-lg border border-[#E5E2DC] bg-white px-3.5 py-2.5 text-xs text-[#1D1B1A] placeholder:text-[#A8A39D] focus:border-[#1D1B1A] focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label for="co-province" class="block text-xs font-medium text-[#6B6763]">Provinsi</label>
                                    <select
                                        id="co-province"
                                        x-model="form.province"
                                        class="mt-1.5 w-full rounded-lg border border-[#E5E2DC] bg-white px-3.5 py-2.5 text-xs text-[#1D1B1A] focus:border-[#1D1B1A] focus:outline-none"
                                    >
                                        <option value="Bali">Bali</option>
                                        <option value="DKI Jakarta">DKI Jakarta</option>
                                        <option value="Jawa Barat">Jawa Barat</option>
                                        <option value="Jawa Tengah">Jawa Tengah</option>
                                        <option value="Jawa Timur">Jawa Timur</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>

                            <label class="inline-flex cursor-pointer items-center gap-2.5 pt-1 text-xs text-[#52504D]">
                                <input type="checkbox" x-model="saveAddress" class="h-4 w-4 rounded border-[#D6D3CD] accent-[#221F1D]">
                                <span>Simpan alamat ini untuk pesanan berikutnya.</span>
                            </label>
                        </div>
                    </section>

                    {{-- Delivery Method (AERA 2-Card Radio Layout) --}}
                    <section>
                        <h2 class="text-base font-bold tracking-[-0.02em] text-[#1D1B1A]">Metode Pengiriman</h2>

                        <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <button
                                type="button"
                                @click="deliveryMethod = 'standard'"
                                :class="deliveryMethod === 'standard'
                                    ? 'border-[#1D1B1A] bg-[#F7F6F4] ring-1 ring-[#1D1B1A]'
                                    : 'border-[#E5E2DC] bg-white hover:border-[#1D1B1A]/40'"
                                class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border p-4 text-left transition-all"
                            >
                                <div class="flex items-start gap-3">
                                    <span
                                        class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full border"
                                        :class="deliveryMethod === 'standard' ? 'border-[#1D1B1A]' : 'border-[#C7C3BC]'"
                                    >
                                        <span x-show="deliveryMethod === 'standard'" class="h-2 w-2 rounded-full bg-[#1D1B1A]"></span>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold text-[#1D1B1A]">Pengiriman Standar / Ambil Gerai</p>
                                        <p class="mt-0.5 text-[11px] text-[#6B6763]">Estimasi 1–2 hari kerja</p>
                                    </div>
                                </div>
                                <span class="shrink-0 text-xs font-bold text-[#1D1B1A]">GRATIS</span>
                            </button>

                            <button
                                type="button"
                                @click="deliveryMethod = 'express'"
                                :class="deliveryMethod === 'express'
                                    ? 'border-[#1D1B1A] bg-[#F7F6F4] ring-1 ring-[#1D1B1A]'
                                    : 'border-[#E5E2DC] bg-white hover:border-[#1D1B1A]/40'"
                                class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border p-4 text-left transition-all"
                            >
                                <div class="flex items-start gap-3">
                                    <span
                                        class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full border"
                                        :class="deliveryMethod === 'express' ? 'border-[#1D1B1A]' : 'border-[#C7C3BC]'"
                                    >
                                        <span x-show="deliveryMethod === 'express'" class="h-2 w-2 rounded-full bg-[#1D1B1A]"></span>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold text-[#1D1B1A]">Express + Instalasi Teknisi</p>
                                        <p class="mt-0.5 text-[11px] text-[#6B6763]">Same-day area Denpasar</p>
                                    </div>
                                </div>
                                <span class="shrink-0 text-xs font-bold tabular-nums text-[#1D1B1A]">Rp 50.000</span>
                            </button>
                        </div>
                    </section>

                    {{-- Payment Method — Inline Selection Directly on This Page (AERA Style) --}}
                    <section>
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-base font-bold tracking-[-0.02em] text-[#1D1B1A]">Metode Pembayaran</h2>
                            <span class="font-mono text-[10px] font-semibold uppercase tracking-[0.14em] text-[#0E8A80]">
                                Midtrans {{ $midtransIsProduction ? 'Live' : 'Sandbox' }}
                            </span>
                        </div>

                        <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            {{-- Option 1: QRIS / GoPay --}}
                            <button
                                type="button"
                                @click="selectPaymentGroup('qris')"
                                :class="paymentGroup === 'qris'
                                    ? 'border-[#1D1B1A] bg-[#F7F6F4] ring-1 ring-[#1D1B1A]'
                                    : 'border-[#E5E2DC] bg-white hover:border-[#1D1B1A]/40'"
                                class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border px-4 py-3.5 text-xs font-bold text-[#1D1B1A] transition-all"
                            >
                                <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#0E8A80]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="7" height="7" rx="1" />
                                    <rect x="14" y="3" width="7" height="7" rx="1" />
                                    <rect x="3" y="14" width="7" height="7" rx="1" />
                                    <path d="M14 14h3v3h-3zM20 14v3h-3M14 20h7" />
                                </svg>
                                <span>QRIS / GoPay</span>
                            </button>

                            {{-- Option 2: Virtual Account --}}
                            <button
                                type="button"
                                @click="selectPaymentGroup('va')"
                                :class="paymentGroup === 'va'
                                    ? 'border-[#1D1B1A] bg-[#F7F6F4] ring-1 ring-[#1D1B1A]'
                                    : 'border-[#E5E2DC] bg-white hover:border-[#1D1B1A]/40'"
                                class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border px-4 py-3.5 text-xs font-bold text-[#1D1B1A] transition-all"
                            >
                                <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#1D1B1A]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11M20 10v11M8 14v3M12 14v3M16 14v3" />
                                </svg>
                                <span>Virtual Account</span>
                            </button>

                            {{-- Option 3: Credit / Debit Card --}}
                            <button
                                type="button"
                                @click="selectPaymentGroup('card')"
                                :class="paymentGroup === 'card'
                                    ? 'border-[#1D1B1A] bg-[#F7F6F4] ring-1 ring-[#1D1B1A]'
                                    : 'border-[#E5E2DC] bg-white hover:border-[#1D1B1A]/40'"
                                class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border px-4 py-3.5 text-xs font-bold text-[#1D1B1A] transition-all"
                            >
                                <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#1D1B1A]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="5" width="20" height="14" rx="2" />
                                    <line x1="2" y1="10" x2="22" y2="10" />
                                </svg>
                                <span>Kartu Kredit / Debit</span>
                            </button>
                        </div>

                        {{-- Inline Dynamic Sub-Panel for Selected Payment Method --}}
                        <div class="mt-3.5 rounded-xl border border-[#E7E5E0] bg-[#FAF9F7] p-4 text-xs">
                            <template x-if="paymentGroup === 'qris'">
                                <div>
                                    <p class="font-bold text-[#1D1B1A]">Pilih Channel QR / e-Wallet (Langsung Muncul QR):</p>
                                    <div class="mt-2.5 flex flex-wrap gap-2">
                                        <template x-for="wallet in qrisChannels" :key="wallet.channel">
                                            <button
                                                type="button"
                                                @click="selectedQrisChannel = wallet.channel"
                                                :class="selectedQrisChannel === wallet.channel
                                                    ? 'border-[#1D1B1A] bg-[#1D1B1A] text-white'
                                                    : 'border-[#D6D3CD] bg-white text-[#1D1B1A] hover:border-[#1D1B1A]'"
                                                class="cursor-pointer rounded-lg border px-3.5 py-1.5 text-xs font-semibold transition-colors"
                                                x-text="wallet.label"
                                            ></button>
                                        </template>
                                    </div>
                                    <p class="mt-2.5 text-[#6B6763]">
                                        Setelah Anda klik <strong>Bayar Sekarang</strong>, kode QR langsung tampil tanpa layar pemilihan ulang.
                                    </p>
                                </div>
                            </template>

                            <template x-if="paymentGroup === 'va'">
                                <div>
                                    <p class="font-bold text-[#1D1B1A]">Pilih Bank Virtual Account (Langsung Muncul Nomor VA):</p>
                                    <div class="mt-2.5 flex flex-wrap gap-2">
                                        <template x-for="bank in vaBanks" :key="bank.channel">
                                            <button
                                                type="button"
                                                @click="selectedVaChannel = bank.channel"
                                                :class="selectedVaChannel === bank.channel
                                                    ? 'border-[#1D1B1A] bg-[#1D1B1A] text-white'
                                                    : 'border-[#D6D3CD] bg-white text-[#1D1B1A] hover:border-[#1D1B1A]'"
                                                class="cursor-pointer rounded-lg border px-3.5 py-1.5 text-xs font-semibold transition-colors"
                                                x-text="bank.label"
                                            ></button>
                                        </template>
                                    </div>
                                    <p class="mt-2.5 text-[#6B6763]">
                                        Nomor Virtual Account bank pilihan Anda langsung terbit tanpa memilih ulang.
                                    </p>
                                </div>
                            </template>

                            <template x-if="paymentGroup === 'card'">
                                <div class="space-y-3">
                                    <p class="font-bold text-[#1D1B1A]">Kartu Kredit / Debit (Visa, Mastercard, JCB — Midtrans Core API 3DS)</p>
                                    <div class="grid gap-3 sm:grid-cols-12">
                                        <div class="sm:col-span-6">
                                            <label class="mb-1 block text-[11px] font-semibold text-[#5C5854]">Nomor Kartu</label>
                                            <input
                                                type="text"
                                                inputmode="numeric"
                                                autocomplete="cc-number"
                                                x-model="card.number"
                                                placeholder="4811 1111 1111 1114"
                                                maxlength="19"
                                                class="w-full rounded-lg border border-[#D6D3CD] bg-white px-3 py-2 text-xs font-mono text-[#1D1B1A] focus:border-[#0E8A80] focus:outline-none"
                                            >
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="mb-1 block text-[11px] font-semibold text-[#5C5854]">Bulan</label>
                                            <input
                                                type="text"
                                                inputmode="numeric"
                                                autocomplete="cc-exp-month"
                                                x-model="card.exp_month"
                                                placeholder="12"
                                                maxlength="2"
                                                class="w-full rounded-lg border border-[#D6D3CD] bg-white px-3 py-2 text-xs font-mono text-[#1D1B1A] focus:border-[#0E8A80] focus:outline-none"
                                            >
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="mb-1 block text-[11px] font-semibold text-[#5C5854]">Tahun</label>
                                            <input
                                                type="text"
                                                inputmode="numeric"
                                                autocomplete="cc-exp-year"
                                                x-model="card.exp_year"
                                                placeholder="2028"
                                                maxlength="4"
                                                class="w-full rounded-lg border border-[#D6D3CD] bg-white px-3 py-2 text-xs font-mono text-[#1D1B1A] focus:border-[#0E8A80] focus:outline-none"
                                            >
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="mb-1 block text-[11px] font-semibold text-[#5C5854]">CVV</label>
                                            <input
                                                type="password"
                                                inputmode="numeric"
                                                autocomplete="cc-csc"
                                                x-model="card.cvv"
                                                placeholder="123"
                                                maxlength="4"
                                                class="w-full rounded-lg border border-[#D6D3CD] bg-white px-3 py-2 text-xs font-mono text-[#1D1B1A] focus:border-[#0E8A80] focus:outline-none"
                                            >
                                        </div>
                                    </div>
                                    <p class="text-[11px] text-[#6B6763]">
                                        Data kartu dienkripsi langsung ke Midtrans Core API (PCI-DSS &amp; 3DS) dan tidak pernah disimpan di server kami.
                                    </p>
                                </div>
                            </template>
                        </div>

                        @if (! $midtransConfigured)
                            <div class="mt-3 rounded-xl border border-amber-300/70 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                                <strong>Info Konfigurasi:</strong> Isi <code>MIDTRANS_SERVER_KEY</code> &amp; <code>MIDTRANS_CLIENT_KEY</code> di file <code>.env</code> untuk mengaktifkan Midtrans Core API.
                            </div>
                        @endif

                        <div
                            x-cloak
                            x-show="errorMessage !== ''"
                            class="mt-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700"
                            x-text="errorMessage"
                        ></div>
                    </section>
                </div>

                {{-- RIGHT COLUMN: Order Summary Card + Need Help Card (AERA Style) --}}
                <aside class="space-y-4 lg:col-span-5 lg:sticky lg:top-8">
                    {{-- Order Summary Box --}}
                    <div class="rounded-2xl border border-[#ECEAE6] bg-[#F7F6F4] p-6">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-base font-bold tracking-[-0.02em] text-[#1D1B1A]">Ringkasan Pesanan</h2>
                            <a href="{{ route('shop.index') }}" class="text-xs font-medium text-[#6B6763] underline underline-offset-4 hover:text-[#1D1B1A]">
                                Ubah keranjang
                            </a>
                        </div>

                        {{-- Itemized Products --}}
                        <div class="mt-4 max-h-72 space-y-3 overflow-y-auto pr-1">
                            <template x-for="(item, idx) in items" :key="'co-item-' + idx">
                                <div class="flex items-start gap-3.5 rounded-xl bg-white p-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                                    <div class="h-14 w-14 shrink-0 overflow-hidden rounded-lg bg-[#F5F5F5]">
                                        <img
                                            :src="item.image || '{{ asset('images/yudindo-logo.png') }}'"
                                            :alt="item.name"
                                            class="h-full w-full object-cover"
                                            x-on:error="$event.target.src = 'https://placehold.co/120x120/F5F5F5/141414?text=Yudindo'"
                                        >
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="line-clamp-1 text-xs font-bold text-[#1D1B1A]" x-text="item.name"></p>
                                        <p class="mt-0.5 text-[11px] text-[#6B6763]" x-text="(item.variant ? item.variant + ' • ' : '') + 'Qty: ' + item.qty"></p>
                                        <div class="mt-2 flex items-center gap-1.5">
                                            <button
                                                type="button"
                                                @click="updateItemQty(idx, -1)"
                                                class="flex h-6 w-6 cursor-pointer items-center justify-center rounded border border-[#E5E2DC] bg-[#FAF9F7] text-xs font-bold text-[#1D1B1A] hover:bg-[#1D1B1A] hover:text-white"
                                            >&minus;</button>
                                            <span class="min-w-5 text-center text-[11px] font-bold tabular-nums" x-text="item.qty"></span>
                                            <button
                                                type="button"
                                                @click="updateItemQty(idx, 1)"
                                                class="flex h-6 w-6 cursor-pointer items-center justify-center rounded border border-[#E5E2DC] bg-[#FAF9F7] text-xs font-bold text-[#1D1B1A] hover:bg-[#1D1B1A] hover:text-white"
                                            >+</button>
                                        </div>
                                    </div>
                                    <span class="shrink-0 text-xs font-bold tabular-nums text-[#1D1B1A]" x-text="formatRupiah(item.price * item.qty)"></span>
                                </div>
                            </template>
                        </div>

                        {{-- Totals Breakdown --}}
                        <div class="mt-5 space-y-2 border-t border-[#E5E2DC] pt-4 text-xs">
                            <div class="flex items-center justify-between text-[#6B6763]">
                                <span>Subtotal</span>
                                <span class="font-semibold tabular-nums text-[#1D1B1A]" x-text="formatRupiah(subtotalAmount)"></span>
                            </div>
                            <div class="flex items-center justify-between text-[#6B6763]">
                                <span>Pengiriman</span>
                                <span class="font-semibold tabular-nums text-[#1D1B1A]" x-text="shippingCost > 0 ? formatRupiah(shippingCost) : 'GRATIS'"></span>
                            </div>
                            <div class="flex items-center justify-between text-[#6B6763]">
                                <span>Biaya Layanan / PPN</span>
                                <span class="font-medium text-[#0E8A80]">Termasuk</span>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-[#E5E2DC] pt-4">
                            <span class="text-sm font-bold text-[#1D1B1A]">Total</span>
                            <span class="text-lg font-extrabold tabular-nums text-[#1D1B1A]" x-text="formatRupiah(grandTotal)"></span>
                        </div>

                        {{-- Primary Place Order Button (Exact AERA Charcoal Button) --}}
                        <button
                            type="submit"
                            :disabled="submitting || items.length === 0"
                            class="mt-5 flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#221F1D] px-6 py-3.5 text-xs font-bold text-white shadow-sm transition-colors hover:bg-[#0E8A80] disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            <svg x-show="!submitting" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                            <span x-show="!submitting" x-text="`Bayar Sekarang — ${formatRupiah(grandTotal)}`">Bayar Sekarang</span>
                            <span x-cloak x-show="submitting">Memproses Midtrans...</span>
                        </button>

                        <p class="mt-3 text-[11px] leading-relaxed text-[#7D7872]">
                            Dengan melakukan pemesanan, Anda menyetujui
                            <a href="{{ route('home') }}#faq" class="underline underline-offset-2 hover:text-[#1D1B1A]">Syarat &amp; Ketentuan</a>
                            serta Garansi Resmi Yudindo Elektrik.
                        </p>
                    </div>

                    {{-- Need Help? Card (AERA 3-Column Mini Support Box) --}}
                    <div class="rounded-2xl border border-[#ECEAE6] bg-[#F7F6F4] p-5">
                        <h3 class="text-xs font-bold text-[#1D1B1A]">Butuh Bantuan?</h3>
                        <div class="mt-3 grid grid-cols-3 gap-2 text-[11px]">
                            <button
                                type="button"
                                @click="window.dispatchEvent(new CustomEvent('advisor:open'))"
                                class="flex cursor-pointer flex-col items-start rounded-lg p-1.5 text-left transition-colors hover:bg-white"
                            >
                                <span class="font-semibold text-[#1D1B1A]">Live Chat AI</span>
                                <span class="mt-0.5 text-[10px] text-[#6B6763]">Tanya produk</span>
                            </button>

                            <a
                                href="mailto:{{ $supportEmail }}"
                                class="flex flex-col items-start rounded-lg p-1.5 transition-colors hover:bg-white"
                            >
                                <span class="font-semibold text-[#1D1B1A]">Email Kami</span>
                                <span class="mt-0.5 line-clamp-1 text-[10px] text-[#6B6763]">{{ $supportEmail }}</span>
                            </a>

                            <a
                                href="https://wa.me/{{ $whatsapp }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex flex-col items-start rounded-lg p-1.5 transition-colors hover:bg-white"
                            >
                                <span class="font-semibold text-[#1D1B1A]">WhatsApp</span>
                                <span class="mt-0.5 text-[10px] text-[#6B6763]">{{ $whatsappDisplay }}</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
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
            saveAddress: true,
            submitting: false,
            errorMessage: '',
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
                address: '',
                city: 'Denpasar',
                postal_code: '80222',
                province: 'Bali',
            },

            init() {
                try {
                    const savedAddr = JSON.parse(window.localStorage.getItem('yudindo_saved_address') || 'null');
                    if (savedAddr && typeof savedAddr === 'object') {
                        this.form.address = savedAddr.address || this.form.address;
                        this.form.city = savedAddr.city || this.form.city;
                        this.form.postal_code = savedAddr.postal_code || this.form.postal_code;
                        this.form.province = savedAddr.province || this.form.province;
                    }
                } catch {
                    // Ignore storage restrictions.
                }

                // Prefer direct checkout items (from "Bayar Sekarang") if present, otherwise use cart.
                try {
                    const direct = JSON.parse(window.sessionStorage.getItem('yudindo_checkout_items') || 'null');
                    if (Array.isArray(direct) && direct.length > 0) {
                        this.items = direct;
                        this.isDirectCheckout = true;
                        return;
                    }
                } catch {
                    // Ignore sessionStorage errors.
                }

                try {
                    const cart = JSON.parse(window.localStorage.getItem('yudindo_cart') || '[]');
                    if (Array.isArray(cart)) {
                        this.items = cart;
                    }
                } catch {
                    this.items = [];
                }
            },

            selectPaymentGroup(group) {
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
                return 'qris';
            },

            get subtotalAmount() {
                return this.items.reduce((sum, item) => sum + ((Number(item.price) || 0) * (Number(item.qty) || 1)), 0);
            },

            get shippingCost() {
                return this.deliveryMethod === 'express' ? 50000 : 0;
            },

            get grandTotal() {
                return this.subtotalAmount + this.shippingCost;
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
                    if (this.isDirectCheckout) {
                        window.sessionStorage.removeItem('yudindo_checkout_items');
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
                const fullAddress = [
                    this.form.address.trim(),
                    this.form.city.trim(),
                    this.form.province.trim(),
                    this.form.postal_code.trim(),
                ].filter(Boolean).join(', ');

                if (this.saveAddress) {
                    try {
                        window.localStorage.setItem('yudindo_saved_address', JSON.stringify({
                            address: this.form.address.trim(),
                            city: this.form.city.trim(),
                            postal_code: this.form.postal_code.trim(),
                            province: this.form.province.trim(),
                        }));
                    } catch {
                        // Ignore storage errors.
                    }
                }

                try {
                    let cardTokenId = null;
                    if (this.activePaymentChannel === 'credit_card') {
                        cardTokenId = await this.tokenizeCreditCard();
                    }

                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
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
                            delivery_method: this.deliveryMethod,
                            shipping_cost: this.shippingCost,
                            payment_channel: this.activePaymentChannel,
                            card_token_id: cardTokenId,
                            items: this.items.map((item) => ({
                                name: String(item.name || 'Produk Yudindo'),
                                sku: item.sku ? String(item.sku) : null,
                                price: Math.max(1, Math.round(Number(item.price) || 0)),
                                qty: Math.max(1, Math.round(Number(item.qty) || 1)),
                                withInstallation: Boolean(item.withInstallation || this.deliveryMethod === 'express'),
                            })),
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
