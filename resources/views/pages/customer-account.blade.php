@extends('layouts.app')

@section('title', 'Akun | Yudindo Elektrik')
@section('meta_description', 'Kelola foto profil, informasi akun, alamat pengiriman, dan keamanan kata sandi pelanggan Yudindo Elektrik.')

@push('head')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    />
@endpush

@section('content')
    <div
        x-data="customerAccountPage({
            customer: @js($customer),
            updateUrl: @js(route('customer.profile.update')),
            forgotPasswordBaseUrl: @js(route('password.request')),
        })"
        class="min-h-screen w-full overflow-x-clip bg-white text-[#09191F] dark:bg-[#0B1215] dark:text-[#F4F4F1]"
    >
        {{-- 1. Atmospheric Misty-Fade Profile Hero --}}
        <section class="relative w-full">
            {{-- Scenic / User Photo Backdrop --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <template x-if="activeBackdrop">
                    <img
                        :src="activeBackdrop"
                        alt=""
                        aria-hidden="true"
                        referrerpolicy="no-referrer"
                        class="h-full w-full scale-105 object-cover object-center opacity-85 blur-[1px]"
                    >
                </template>
                <template x-if="!activeBackdrop">
                    <div
                        class="h-full w-full"
                        style="background: linear-gradient(125deg, #b8c9c4 0%, #5e847b 42%, #244b48 76%, #132c2d 100%);"
                    ></div>
                </template>

                {{-- Silky Multi-Stop Mist Fade into Pure White --}}
                <div
                    class="absolute inset-0 dark:hidden"
                    style="background: linear-gradient(180deg, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0.42) 38%, rgba(255,255,255,0.88) 70%, #ffffff 94%);"
                ></div>
                <div
                    class="absolute inset-0 dark:hidden"
                    style="background: linear-gradient(90deg, rgba(255,255,255,0.68) 0%, rgba(255,255,255,0.28) 45%, rgba(255,255,255,0.02) 100%);"
                ></div>

                {{-- Dark Mode Soft Dissolve --}}
                <div
                    class="absolute inset-0 hidden dark:block"
                    style="background: linear-gradient(180deg, rgba(11,18,21,0.18) 0%, rgba(11,18,21,0.58) 42%, rgba(11,18,21,0.92) 74%, #0B1215 95%);"
                ></div>
                <div
                    class="absolute inset-0 hidden dark:block"
                    style="background: linear-gradient(90deg, rgba(11,18,21,0.72) 0%, rgba(11,18,21,0.3) 50%, rgba(11,18,21,0.05) 100%);"
                ></div>
            </div>

            {{-- Hero Foreground Content --}}
            <div class="relative mx-auto w-full max-w-5xl px-5 pb-8 pt-6 sm:px-8 sm:pt-8">
                {{-- Top Floating Controls Row --}}
                <div class="flex items-center justify-between gap-3">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex min-h-[42px] cursor-pointer items-center gap-2 rounded-full bg-white/90 px-4 py-2 text-xs font-semibold text-[#09191F] shadow-[0_6px_20px_-6px_rgba(9,25,31,0.18)] backdrop-blur-md transition-all hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B6E66] dark:bg-[#131E24]/85 dark:text-[#F4F4F1] dark:hover:bg-[#131E24]"
                    >
                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        <span x-text="$store.prefs.pick('Kembali ke Halaman Utama', 'Back to Home')">Kembali ke Halaman Utama</span>
                    </a>

                    <x-prefs-toggles />
                </div>

                {{-- Profile Identity Block Floating Over the Soft Dissolve --}}
                <div class="mt-14 sm:mt-20">
                    {{-- Circular Avatar with Unified Camera Menu (Ganti / Hapus Foto) --}}
                    <div
                        class="relative inline-block"
                        @click.outside="avatarMenuOpen = false"
                        @keydown.escape.window="avatarMenuOpen = false"
                    >
                        <div class="flex h-22 w-22 items-center justify-center overflow-hidden rounded-full bg-[#11181C] text-2xl font-bold text-white ring-4 ring-white shadow-[0_12px_28px_-8px_rgba(9,25,31,0.28)] dark:bg-[#131E24] dark:ring-[#0B1215] sm:h-26 sm:w-26">
                            <template x-if="activeAvatar">
                                <img
                                    :src="activeAvatar"
                                    :alt="'Foto Profil ' + profile.name"
                                    width="104"
                                    height="104"
                                    fetchpriority="high"
                                    referrerpolicy="no-referrer"
                                    class="h-full w-full object-cover"
                                >
                            </template>
                            <template x-if="!activeAvatar">
                                <span x-text="(form.name || profile.name || 'P').trim().charAt(0).toUpperCase()">
                                    {{ strtoupper(substr((string) ($customer['name'] ?? 'P'), 0, 1)) }}
                                </span>
                            </template>
                        </div>

                        <input
                            type="file"
                            x-ref="avatarInput"
                            accept="image/jpeg,image/png,image/webp"
                            @change="onAvatarSelected($event)"
                            class="sr-only"
                        >

                        <button
                            type="button"
                            @click="onCameraClick()"
                            :aria-expanded="avatarMenuOpen ? 'true' : 'false'"
                            aria-haspopup="menu"
                            title="Ubah atau Hapus Foto Profil"
                            aria-label="Ubah atau Hapus Foto Profil"
                            class="absolute bottom-0 right-0 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border-[2.5px] border-white bg-[#11181C] text-white shadow-md transition-all hover:scale-105 hover:bg-[#0B6E66] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B6E66] dark:border-[#0B1215] dark:bg-white dark:text-[#0B1215] dark:hover:bg-[#2DD4BF]"
                        >
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                <circle cx="12" cy="13" r="4" />
                            </svg>
                        </button>

                        {{-- Camera Dropdown Menu (Ganti Foto / Hapus Foto) --}}
                        <div
                            x-cloak
                            x-show="avatarMenuOpen"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            role="menu"
                            class="absolute left-0 top-full z-30 mt-2.5 w-48 origin-top-left overflow-hidden rounded-2xl border-[1.5px] border-[#C5D4D1] bg-white p-1.5 shadow-[0_18px_40px_-12px_rgba(9,25,31,0.28)] dark:border-white/15 dark:bg-[#131E24]"
                        >
                            <button
                                type="button"
                                role="menuitem"
                                @click="avatarMenuOpen = false; $refs.avatarInput.click()"
                                class="flex min-h-[40px] w-full cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2 text-left text-xs font-semibold text-[#09191F] transition-colors hover:bg-[#F2F7F6] dark:text-[#F4F4F1] dark:hover:bg-white/10"
                            >
                                <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#0B6E66] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                    <circle cx="12" cy="13" r="4" />
                                </svg>
                                <span x-text="$store.prefs.pick('Ganti Foto Profil', 'Change Profile Photo')">Ganti Foto Profil</span>
                            </button>

                            <button
                                type="button"
                                role="menuitem"
                                x-show="activeAvatar"
                                @click="avatarMenuOpen = false; markRemoveAvatar()"
                                class="mt-0.5 flex min-h-[40px] w-full cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2 text-left text-xs font-semibold text-[#B91C1C] transition-colors hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/50"
                            >
                                <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 6h18" />
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                </svg>
                                <span x-text="$store.prefs.pick('Hapus Foto', 'Remove Photo')">Hapus Foto</span>
                            </button>
                        </div>
                    </div>

                    {{-- Name, Meta Info & Right Pill Actions --}}
                    <div class="mt-4 flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                        <div class="min-w-0">
                            <h1
                                class="truncate text-2xl font-bold tracking-tight text-[#09191F] dark:text-[#F4F4F1] sm:text-[30px]"
                                x-text="profile.name"
                            >
                                {{ $customer['name'] }}
                            </h1>
                            <p class="mt-1 text-sm font-medium text-[#3B5155] dark:text-[#B8C7CA]" x-text="profile.email">
                                {{ $customer['email'] }}
                            </p>

                            <div class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs font-medium text-[#5B7074] dark:text-[#9CB0B5]">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 opacity-75" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                    <span x-text="form.city + ', ' + form.province">Kota Denpasar, Bali</span>
                                </span>

                                <template x-if="profile.phone">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 opacity-75" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                        </svg>
                                        <span x-text="profile.phone"></span>
                                    </span>
                                </template>
                            </div>
                        </div>

                        {{-- Sleek Right Pill Actions --}}
                        <div class="flex flex-wrap items-center gap-2.5 sm:justify-end">
                            <a
                                href="{{ route('shop.index') }}"
                                class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-full border-[1.5px] border-[#9EB2AF] bg-white px-5 py-2.5 text-sm font-semibold text-[#09191F] transition-colors hover:border-[#09191F] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B6E66] dark:border-white/25 dark:bg-transparent dark:text-[#F4F4F1] dark:hover:border-white"
                                x-text="$store.prefs.pick('Katalog Produk', 'Product Catalog')"
                            >
                                Katalog Produk
                            </a>
                            <a
                                href="{{ route('customer.orders.index') }}"
                                class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-full bg-[#11181C] px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#0B6E66] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B6E66] dark:bg-white dark:text-[#0B1215] dark:hover:bg-[#2DD4BF]"
                                x-text="$store.prefs.pick('Pesanan Saya', 'My Orders')"
                            >
                                Pesanan Saya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Main Clean White Unified Single-View Settings Area --}}
        <section class="mx-auto w-full max-w-5xl px-5 pb-16 sm:px-8">
            {{-- Feedback & Error Messages --}}
            @if (session('status'))
                <div
                    role="status"
                    class="mb-6 rounded-2xl border-[1.5px] border-[#0B6E66] bg-[#F2FAF8] px-4 py-3 text-sm font-semibold text-[#09191F] dark:border-[#2DD4BF]/50 dark:bg-[#0E2A28] dark:text-[#F4F4F1]"
                >
                    {{ session('status') }}
                </div>
            @endif

            @if (isset($emailVerified) && ! $emailVerified)
                <div class="mb-6 flex flex-col justify-between gap-3 rounded-2xl border-[1.5px] border-amber-400/70 bg-amber-50/90 px-4 py-3.5 text-xs text-amber-950 dark:border-amber-400/35 dark:bg-amber-950/35 dark:text-amber-100 sm:flex-row sm:items-center">
                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-500/20 text-[11px] font-bold text-amber-700 dark:text-amber-300" aria-hidden="true">!</span>
                        <div>
                            <p class="font-bold">Email Anda belum diverifikasi</p>
                            <p class="mt-0.5 text-[11.5px] opacity-85">Verifikasi email agar notifikasi pesanan, invoice, dan reset password selalu terkirim dengan aman.</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('verification.send') }}" class="shrink-0">
                        @csrf
                        <button
                            type="submit"
                            class="w-full cursor-pointer rounded-full bg-amber-600 px-4 py-2 text-xs font-bold text-white transition-colors hover:bg-amber-700 sm:w-auto"
                        >
                            Kirim Ulang Link Verifikasi
                        </button>
                    </form>
                </div>
            @endif

            <div
                x-cloak
                x-show="feedback !== ''"
                role="status"
                aria-live="polite"
                class="mb-6 flex items-center justify-between gap-4 rounded-2xl border-[1.5px] border-[#0B6E66] bg-[#F2FAF8] px-4 py-3 text-sm font-semibold text-[#09191F] dark:border-[#2DD4BF]/50 dark:bg-[#0E2A28] dark:text-[#F4F4F1]"
            >
                <span x-text="feedback"></span>
                <button
                    type="button"
                    @click="feedback = ''"
                    aria-label="Tutup pemberitahuan"
                    class="inline-flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full text-[#09191F] hover:bg-black/5 dark:text-[#F4F4F1] dark:hover:bg-white/10"
                >
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div
                x-cloak
                x-show="errorMsg !== ''"
                role="alert"
                aria-live="assertive"
                class="mb-6 flex items-center justify-between gap-4 rounded-2xl border-[1.5px] border-[#B91C1C] bg-[#FEF2F2] px-4 py-3 text-sm font-semibold text-[#7F1D1D] dark:border-rose-400/60 dark:bg-rose-950/60 dark:text-rose-100"
            >
                <span x-text="errorMsg"></span>
                <button
                    type="button"
                    @click="errorMsg = ''"
                    aria-label="Tutup pesan kesalahan"
                    class="inline-flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full text-[#7F1D1D] hover:bg-black/5 dark:text-rose-100 dark:hover:bg-white/10"
                >
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            {{-- Unified Single-View Form --}}
            <form @submit.prevent="saveProfile()" class="space-y-9 border-t-[1.5px] border-[#C5D4D1] pt-8 dark:border-white/15">
                {{-- Bagian 1: Profil & Kontak --}}
                <div class="space-y-5">
                    <div>
                        <h2 class="text-base font-bold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Profil & Kontak', 'Profile & Contact')">Profil & Kontak</h2>
                        <p class="mt-0.5 text-xs font-medium text-[#475D61] dark:text-[#9CB0B5]" x-text="$store.prefs.pick('Data penerima untuk bukti transaksi dan konfirmasi pesanan. Klik ikon kamera pada foto untuk mengubah Foto Profil.', 'Recipient details for receipts and order confirmations. Click the camera icon on your photo to update your Profile Photo.')">
                            Data penerima untuk bukti transaksi dan konfirmasi pesanan. Klik ikon kamera pada foto untuk mengubah Foto Profil.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="acc-name" class="mb-2 block text-sm font-semibold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Nama Lengkap', 'Full Name')">
                                Nama Lengkap
                            </label>
                            <input
                                id="acc-name"
                                type="text"
                                required
                                autocomplete="name"
                                x-model="form.name"
                                :placeholder="$store.prefs.pick('Nama lengkap Anda', 'Your full name')"
                                placeholder="Nama lengkap Anda"
                                class="min-h-[48px] w-full rounded-xl border-[1.5px] border-[#8FA3A0] bg-white px-4 py-2.5 text-sm font-medium text-[#09191F] shadow-[0_1px_2px_rgba(9,25,31,0.05)] placeholder:text-[#64787B] transition-all hover:border-[#475D61] focus:border-[#0B6E66] focus:ring-2 focus:ring-[#0B6E66]/20 focus:outline-none dark:border-white/30 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-[#8DA1A6] dark:focus:border-[#2DD4BF]"
                            >
                        </div>

                        <div>
                            <label for="acc-phone" class="mb-2 block text-sm font-semibold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Nomor WhatsApp / HP', 'WhatsApp / Phone Number')">
                                Nomor WhatsApp / HP
                            </label>
                            <input
                                id="acc-phone"
                                type="tel"
                                autocomplete="tel"
                                x-model="form.phone"
                                placeholder="08xxxxxxxxxx"
                                class="min-h-[48px] w-full rounded-xl border-[1.5px] border-[#8FA3A0] bg-white px-4 py-2.5 text-sm font-medium text-[#09191F] shadow-[0_1px_2px_rgba(9,25,31,0.05)] placeholder:text-[#64787B] transition-all hover:border-[#475D61] focus:border-[#0B6E66] focus:ring-2 focus:ring-[#0B6E66]/20 focus:outline-none dark:border-white/30 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-[#8DA1A6] dark:focus:border-[#2DD4BF]"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="acc-email" class="mb-2 block text-sm font-semibold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Alamat Email', 'Email Address')">
                            Alamat Email
                        </label>
                        <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                            <input
                                id="acc-email"
                                x-ref="emailInput"
                                type="email"
                                required
                                autocomplete="email"
                                :readonly="!editingEmail"
                                x-model="form.email"
                                placeholder="nama@domain.com"
                                :class="editingEmail
                                    ? 'border-[#0B6E66] bg-white text-[#09191F] ring-2 ring-[#0B6E66]/20 dark:border-[#2DD4BF] dark:bg-[#131E24] dark:text-[#F4F4F1]'
                                    : 'border-[#8FA3A0] bg-[#F4F8F7] text-[#1E3236] dark:border-white/25 dark:bg-[#101A1F] dark:text-[#D1DDE0]'"
                                class="min-h-[48px] w-full rounded-xl border-[1.5px] px-4 py-2.5 text-sm font-medium shadow-[0_1px_2px_rgba(9,25,31,0.05)] transition-all focus:border-[#0B6E66] focus:outline-none sm:max-w-md"
                            >
                            <button
                                type="button"
                                @click="toggleEditEmail()"
                                class="inline-flex min-h-[48px] shrink-0 cursor-pointer items-center justify-center rounded-full border-[1.5px] border-[#8FA3A0] bg-white px-5 py-2 text-sm font-semibold text-[#09191F] transition-colors hover:border-[#09191F] hover:bg-[#F4F8F7] dark:border-white/30 dark:bg-transparent dark:text-[#F4F4F1] dark:hover:border-white"
                                x-text="editingEmail ? $store.prefs.pick('Selesai', 'Done') : $store.prefs.pick('Ubah Email', 'Change Email')"
                            >
                                Ubah Email
                            </button>
                        </div>
                        <p class="mt-1.5 text-xs font-medium text-[#475D61] dark:text-[#9CB0B5]" x-text="$store.prefs.pick('Digunakan untuk masuk ke akun dan menerima bukti pembayaran.', 'Used to sign in to your account and receive payment receipts.')">
                            Digunakan untuk masuk ke akun dan menerima bukti pembayaran.
                        </p>
                    </div>
                </div>

                {{-- Bagian 2: Alamat Pengiriman & Peta Lokasi --}}
                <div class="space-y-5 border-t-[1.5px] border-[#C5D4D1] pt-8 dark:border-white/15">
                    <div>
                        <h2 class="text-base font-bold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Alamat Pengiriman', 'Shipping Address')">Alamat Pengiriman</h2>
                        <p class="mt-0.5 text-xs font-medium text-[#475D61] dark:text-[#9CB0B5]" x-text="$store.prefs.pick('Alamat utama dan titik peta akan otomatis terisi saat Anda melanjutkan pesanan ke halaman checkout.', 'Your primary address and map pin are auto-filled whenever you proceed to checkout.')">
                            Alamat utama dan titik peta akan otomatis terisi saat Anda melanjutkan pesanan ke halaman checkout.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                        <div>
                            <label for="acc-province" class="mb-2 block text-sm font-semibold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Provinsi', 'Province')">
                                Provinsi
                            </label>
                            <select
                                id="acc-province"
                                x-model="form.province"
                                @change="onProvinceChange()"
                                class="min-h-[48px] w-full cursor-pointer rounded-xl border-[1.5px] border-[#8FA3A0] bg-white px-4 py-2.5 text-sm font-medium text-[#09191F] shadow-[0_1px_2px_rgba(9,25,31,0.05)] transition-all hover:border-[#475D61] focus:border-[#0B6E66] focus:ring-2 focus:ring-[#0B6E66]/20 focus:outline-none dark:border-white/30 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:focus:border-[#2DD4BF]"
                            >
                                <template x-for="prov in provinceList" :key="prov">
                                    <option :value="prov" x-text="prov" :selected="form.province === prov"></option>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label for="acc-city" class="mb-2 block text-sm font-semibold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Kota / Kabupaten', 'City / Regency')">
                                Kota / Kabupaten
                            </label>
                            <select
                                id="acc-city"
                                x-model="form.city"
                                class="min-h-[48px] w-full cursor-pointer rounded-xl border-[1.5px] border-[#8FA3A0] bg-white px-4 py-2.5 text-sm font-medium text-[#09191F] shadow-[0_1px_2px_rgba(9,25,31,0.05)] transition-all hover:border-[#475D61] focus:border-[#0B6E66] focus:ring-2 focus:ring-[#0B6E66]/20 focus:outline-none dark:border-white/30 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:focus:border-[#2DD4BF]"
                            >
                                <template x-for="city in availableCities" :key="city">
                                    <option :value="city" x-text="city" :selected="form.city === city"></option>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label for="acc-postal" class="mb-2 block text-sm font-semibold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Kode Pos', 'Postal Code')">
                                Kode Pos
                            </label>
                            <input
                                id="acc-postal"
                                type="text"
                                inputmode="numeric"
                                maxlength="10"
                                x-model="form.postal_code"
                                placeholder="80222"
                                class="min-h-[48px] w-full rounded-xl border-[1.5px] border-[#8FA3A0] bg-white px-4 py-2.5 text-sm font-medium text-[#09191F] shadow-[0_1px_2px_rgba(9,25,31,0.05)] placeholder:text-[#64787B] transition-all hover:border-[#475D61] focus:border-[#0B6E66] focus:ring-2 focus:ring-[#0B6E66]/20 focus:outline-none dark:border-white/30 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-[#8DA1A6] dark:focus:border-[#2DD4BF]"
                            >
                        </div>
                    </div>

                    {{-- Alamat Lengkap + Tombol Peta & GPS --}}
                    <div>
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <label for="acc-address" class="block text-sm font-semibold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Alamat Lengkap Pengiriman', 'Full Shipping Address')">
                                Alamat Lengkap Pengiriman
                            </label>
                            <div class="flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    @click="toggleMapPicker()"
                                    class="inline-flex min-h-[36px] cursor-pointer items-center gap-1.5 rounded-full border-[1.5px] border-[#0B6E66]/50 bg-[#E6F5F3] px-3.5 py-1 text-xs font-bold text-[#0B5F58] transition-colors hover:bg-[#0B6E66] hover:text-white dark:border-[#2DD4BF]/40 dark:bg-[#0E2A28] dark:text-[#2DD4BF] dark:hover:bg-[#2DD4BF] dark:hover:text-[#0B1215]"
                                >
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                    <span x-text="mapOpen ? $store.prefs.pick('Sembunyikan Peta', 'Hide Map') : $store.prefs.pick('Tandai di Maps', 'Pin on Map')">Tandai di Maps</span>
                                </button>

                                <button
                                    type="button"
                                    @click="useCurrentLocation()"
                                    :disabled="locatingMap"
                                    class="inline-flex min-h-[36px] cursor-pointer items-center gap-1.5 rounded-full border-[1.5px] border-[#8FA3A0] bg-white px-3.5 py-1 text-xs font-semibold text-[#09191F] transition-colors hover:border-[#09191F] disabled:opacity-50 dark:border-white/30 dark:bg-transparent dark:text-[#F4F4F1] dark:hover:border-white"
                                >
                                    <span x-text="locatingMap ? $store.prefs.pick('Mencari GPS...', 'Locating GPS...') : $store.prefs.pick('Lokasi Saya', 'My Location')">Lokasi Saya</span>
                                </button>
                            </div>
                        </div>

                        <textarea
                            id="acc-address"
                            rows="2"
                            x-model="form.address"
                            :placeholder="$store.prefs.pick('Nama jalan, nomor rumah, kelurahan, atau patokan lokasi', 'Street name, house number, district, or landmark')"
                            placeholder="Nama jalan, nomor rumah, kelurahan, atau patokan lokasi"
                            class="w-full resize-y rounded-xl border-[1.5px] border-[#8FA3A0] bg-white px-4 py-3 text-sm font-medium leading-relaxed text-[#09191F] shadow-[0_1px_2px_rgba(9,25,31,0.05)] placeholder:text-[#64787B] transition-all hover:border-[#475D61] focus:border-[#0B6E66] focus:ring-2 focus:ring-[#0B6E66]/20 focus:outline-none dark:border-white/30 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-[#8DA1A6] dark:focus:border-[#2DD4BF]"
                        ></textarea>

                        {{-- Pinned Coordinates Bar --}}
                        <div
                            x-cloak
                            x-show="form.lat && form.lng"
                            class="mt-2.5 flex flex-wrap items-center justify-between gap-2 rounded-xl border-[1.5px] border-[#0B6E66]/35 bg-[#F2FAF8] px-3.5 py-2 text-xs dark:border-[#2DD4BF]/35 dark:bg-[#0E2A28]"
                        >
                            <span class="font-medium text-[#0B5F58] dark:text-[#2DD4BF]">
                                <span x-text="$store.prefs.pick('Titik lokasi ditandai:', 'Pinned location:')">Titik lokasi ditandai:</span>
                                <strong class="font-mono" x-text="`${Number(form.lat).toFixed(5)}, ${Number(form.lng).toFixed(5)}`"></strong>
                            </span>
                            <div class="flex items-center gap-3">
                                <a
                                    :href="`https://www.google.com/maps?q=${form.lat},${form.lng}`"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="font-bold text-[#0B6E66] hover:underline dark:text-[#2DD4BF]"
                                    x-text="$store.prefs.pick('Buka Google Maps', 'Open Google Maps')"
                                >
                                    Buka Google Maps
                                </a>
                                <button
                                    type="button"
                                    @click="clearMapPin()"
                                    class="cursor-pointer font-bold text-[#B91C1C] hover:underline dark:text-rose-400"
                                    x-text="$store.prefs.pick('Hapus Pin', 'Remove Pin')"
                                >
                                    Hapus Pin
                                </button>
                            </div>
                        </div>

                        {{-- Interactive Leaflet Map Container with Smooth Expand/Collapse Animation --}}
                        <div
                            class="grid transition-[grid-template-rows,opacity,margin] duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none"
                            :class="mapOpen ? 'mt-3 grid-rows-[1fr] opacity-100' : 'mt-0 grid-rows-[0fr] opacity-0 pointer-events-none'"
                            :aria-hidden="(!mapOpen).toString()"
                        >
                            <div class="overflow-hidden">
                                <div
                                    class="overflow-hidden rounded-2xl border-[1.5px] border-[#8FA3A0] bg-white shadow-sm transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none dark:border-white/25 dark:bg-[#131E24]"
                                    :class="mapOpen ? 'translate-y-0 scale-100' : '-translate-y-2 scale-[0.985]'"
                                >
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#D4DFDD] bg-[#F7FAFA] px-4 py-2 text-xs font-medium text-[#475D61] dark:border-white/10 dark:bg-[#0F191E] dark:text-[#A7B8BC]">
                                        <span x-text="$store.prefs.pick('Klik pada peta atau geser pin untuk menandai lokasi pengiriman Anda.', 'Click the map or drag the pin to set your shipping location.')">Klik pada peta atau geser pin untuk menandai lokasi pengiriman Anda.</span>
                                        <span x-show="geocodingMap" class="font-semibold text-[#0B6E66] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('Mengambil nama alamat...', 'Looking up address...')">Mengambil nama alamat...</span>
                                    </div>
                                    <div
                                        id="account-map-picker"
                                        data-lenis-prevent
                                        @wheel.stop
                                        class="h-64 w-full"
                                        style="z-index: 1;"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bagian 3: Keamanan / Password --}}
                <div class="space-y-5 border-t-[1.5px] border-[#C5D4D1] pt-8 dark:border-white/15">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base font-bold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Keamanan', 'Security')">Keamanan</h2>
                            <p class="mt-0.5 text-xs font-medium text-[#475D61] dark:text-[#9CB0B5]" x-text="$store.prefs.pick('Kosongkan bila tidak ingin mengganti password. Password saat ini diperlukan untuk verifikasi.', 'Leave blank to keep your current password. Your current password is required to change it.')">
                                Kosongkan bila tidak ingin mengganti password. Password saat ini diperlukan untuk verifikasi.
                            </p>
                        </div>
                        <a
                            :href="forgotPasswordUrl"
                            class="text-xs font-bold text-[#0B6E66] underline decoration-[#0B6E66]/40 underline-offset-4 hover:text-[#09191F] dark:text-[#2DD4BF] dark:hover:text-white"
                            x-text="$store.prefs.pick('Lupa password saat ini?', 'Forgot current password?')"
                        >
                            Lupa password saat ini?
                        </a>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                        <div>
                            <label for="acc-current-password" class="mb-2 block text-sm font-semibold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Password Saat Ini', 'Current Password')">
                                Password Saat Ini
                            </label>
                            <div class="relative">
                                <input
                                    id="acc-current-password"
                                    :type="showCurrentPassword ? 'text' : 'password'"
                                    autocomplete="current-password"
                                    x-model="form.current_password"
                                    :placeholder="$store.prefs.pick('Password sekarang', 'Current password')"
                                    placeholder="Password sekarang"
                                    class="min-h-[48px] w-full rounded-xl border-[1.5px] border-[#8FA3A0] bg-white py-2.5 pl-4 pr-12 text-sm font-medium text-[#09191F] shadow-[0_1px_2px_rgba(9,25,31,0.05)] placeholder:text-[#64787B] transition-all hover:border-[#475D61] focus:border-[#0B6E66] focus:ring-2 focus:ring-[#0B6E66]/20 focus:outline-none dark:border-white/30 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-[#8DA1A6] dark:focus:border-[#2DD4BF]"
                                >
                                <button
                                    type="button"
                                    @click="showCurrentPassword = ! showCurrentPassword"
                                    :aria-label="showCurrentPassword ? 'Sembunyikan password saat ini' : 'Lihat password saat ini'"
                                    class="absolute right-1 top-1/2 flex h-10 w-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-lg text-[#475D61] hover:text-[#09191F] dark:text-[#9CB0B5] dark:hover:text-white"
                                >
                                    <svg x-show="!showCurrentPassword" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg x-cloak x-show="showCurrentPassword" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m2 2 20 20" />
                                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                                        <path d="M9.9 4.2A10.6 10.6 0 0 1 12 4c6.5 0 10 8 10 8a17.6 17.6 0 0 1-3.2 4.3" />
                                        <path d="M6.2 6.7A17.6 17.6 0 0 0 2 12s3.5 7 10 7a10.6 10.6 0 0 0 4.1-.8" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="acc-password" class="mb-2 block text-sm font-semibold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Password Baru', 'New Password')">
                                Password Baru
                            </label>
                            <div class="relative">
                                <input
                                    id="acc-password"
                                    :type="showPassword ? 'text' : 'password'"
                                    autocomplete="new-password"
                                    x-model="form.password"
                                    :placeholder="$store.prefs.pick('Minimal 6 karakter', 'Minimum 6 characters')"
                                    placeholder="Minimal 6 karakter"
                                    class="min-h-[48px] w-full rounded-xl border-[1.5px] border-[#8FA3A0] bg-white py-2.5 pl-4 pr-12 text-sm font-medium text-[#09191F] shadow-[0_1px_2px_rgba(9,25,31,0.05)] placeholder:text-[#64787B] transition-all hover:border-[#475D61] focus:border-[#0B6E66] focus:ring-2 focus:ring-[#0B6E66]/20 focus:outline-none dark:border-white/30 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-[#8DA1A6] dark:focus:border-[#2DD4BF]"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = ! showPassword"
                                    :aria-label="showPassword ? 'Sembunyikan password baru' : 'Lihat password baru'"
                                    class="absolute right-1 top-1/2 flex h-10 w-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-lg text-[#475D61] hover:text-[#09191F] dark:text-[#9CB0B5] dark:hover:text-white"
                                >
                                    <svg x-show="!showPassword" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg x-cloak x-show="showPassword" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m2 2 20 20" />
                                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                                        <path d="M9.9 4.2A10.6 10.6 0 0 1 12 4c6.5 0 10 8 10 8a17.6 17.6 0 0 1-3.2 4.3" />
                                        <path d="M6.2 6.7A17.6 17.6 0 0 0 2 12s3.5 7 10 7a10.6 10.6 0 0 0 4.1-.8" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="acc-password-confirm" class="mb-2 block text-sm font-semibold text-[#09191F] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Konfirmasi Password', 'Confirm Password')">
                                Konfirmasi Password
                            </label>
                            <div class="relative">
                                <input
                                    id="acc-password-confirm"
                                    :type="showPasswordConfirm ? 'text' : 'password'"
                                    autocomplete="new-password"
                                    x-model="form.password_confirmation"
                                    :placeholder="$store.prefs.pick('Ulangi password baru', 'Repeat new password')"
                                    placeholder="Ulangi password baru"
                                    class="min-h-[48px] w-full rounded-xl border-[1.5px] border-[#8FA3A0] bg-white py-2.5 pl-4 pr-12 text-sm font-medium text-[#09191F] shadow-[0_1px_2px_rgba(9,25,31,0.05)] placeholder:text-[#64787B] transition-all hover:border-[#475D61] focus:border-[#0B6E66] focus:ring-2 focus:ring-[#0B6E66]/20 focus:outline-none dark:border-white/30 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-[#8DA1A6] dark:focus:border-[#2DD4BF]"
                                >
                                <button
                                    type="button"
                                    @click="showPasswordConfirm = ! showPasswordConfirm"
                                    :aria-label="showPasswordConfirm ? 'Sembunyikan konfirmasi password' : 'Lihat konfirmasi password'"
                                    class="absolute right-1 top-1/2 flex h-10 w-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-lg text-[#475D61] hover:text-[#09191F] dark:text-[#9CB0B5] dark:hover:text-white"
                                >
                                    <svg x-show="!showPasswordConfirm" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg x-cloak x-show="showPasswordConfirm" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m2 2 20 20" />
                                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                                        <path d="M9.9 4.2A10.6 10.6 0 0 1 12 4c6.5 0 10 8 10 8a17.6 17.6 0 0 1-3.2 4.3" />
                                        <path d="M6.2 6.7A17.6 17.6 0 0 0 2 12s3.5 7 10 7a10.6 10.6 0 0 0 4.1-.8" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bottom Action Bar --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-t-[1.5px] border-[#C5D4D1] pt-6 dark:border-white/15">
                    <button
                        type="button"
                        @click="$refs.logoutForm.submit()"
                        class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 rounded-full border-[1.5px] border-[#B91C1C]/45 bg-white px-5 py-2.5 text-sm font-semibold text-[#B91C1C] transition-colors hover:border-[#B91C1C] hover:bg-[#B91C1C] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#B91C1C] dark:border-rose-400/40 dark:bg-transparent dark:text-rose-300 dark:hover:bg-rose-600 dark:hover:text-white"
                    >
                        <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                        <span x-text="$store.prefs.pick('Keluar dari Akun', 'Sign Out')">Keluar dari Akun</span>
                    </button>

                    <div class="flex items-center gap-3">
                        <a
                            href="{{ route('home') }}"
                            class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-full border-[1.5px] border-[#8FA3A0] bg-white px-5 py-2.5 text-sm font-semibold text-[#09191F] transition-colors hover:border-[#09191F] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B6E66] dark:border-white/30 dark:bg-transparent dark:text-[#F4F4F1] dark:hover:border-white"
                            x-text="$store.prefs.pick('Batal', 'Cancel')"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            :disabled="saving"
                            :aria-busy="saving ? 'true' : 'false'"
                            class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-full bg-[#11181C] px-7 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#0B6E66] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B6E66] disabled:cursor-not-allowed disabled:opacity-55 dark:bg-white dark:text-[#0B1215] dark:hover:bg-[#2DD4BF]"
                        >
                            <span x-show="!saving" x-text="$store.prefs.pick('Simpan Perubahan', 'Save Changes')">Simpan Perubahan</span>
                            <span x-cloak x-show="saving" x-text="$store.prefs.pick('Menyimpan...', 'Saving...')">Menyimpan...</span>
                        </button>
                    </div>
                </div>
            </form>

            {{-- Hidden Standalone Logout Form --}}
            <form x-ref="logoutForm" method="POST" action="{{ route('customer.logout') }}" class="hidden">
                @csrf
                <input type="hidden" name="redirect" value="{{ route('home') }}">
            </form>
        </section>
    </div>
@endsection

@push('scripts')
<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin=""
></script>
<script>
    const ACCOUNT_REGIONS = {
        'Bali': ['Kota Denpasar', 'Kabupaten Badung', 'Kabupaten Gianyar', 'Kabupaten Tabanan', 'Kabupaten Klungkung', 'Kabupaten Bangli', 'Kabupaten Karangasem', 'Kabupaten Buleleng', 'Kabupaten Jembrana'],
        'DKI Jakarta': ['Jakarta Selatan', 'Jakarta Pusat', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara', 'Kepulauan Seribu'],
        'Jawa Barat': ['Kota Bandung', 'Kabupaten Bandung', 'Kota Bekasi', 'Kabupaten Bekasi', 'Kota Bogor', 'Kabupaten Bogor', 'Kota Depok', 'Kota Cimahi', 'Kota Cirebon', 'Kota Tasikmalaya', 'Kabupaten Karawang'],
        'Jawa Tengah': ['Kota Semarang', 'Kota Surakarta (Solo)', 'Kota Magelang', 'Kota Pekalongan', 'Kota Tegal', 'Kota Salatiga', 'Kabupaten Banyumas', 'Kabupaten Klaten'],
        'DI Yogyakarta': ['Kota Yogyakarta', 'Kabupaten Sleman', 'Kabupaten Bantul', 'Kabupaten Kulon Progo', 'Kabupaten Gunungkidul'],
        'Jawa Timur': ['Kota Surabaya', 'Kota Malang', 'Kabupaten Malang', 'Kabupaten Sidoarjo', 'Kabupaten Gresik', 'Kota Kediri', 'Kota Batu', 'Kabupaten Banyuwangi', 'Kabupaten Jember'],
        'Banten': ['Kota Tangerang', 'Kota Tangerang Selatan', 'Kabupaten Tangerang', 'Kota Serang', 'Kota Cilegon'],
        'Sumatera Utara': ['Kota Medan', 'Kota Binjai', 'Kabupaten Deli Serdang', 'Kota Pematangsiantar'],
        'Sumatera Barat': ['Kota Padang', 'Kota Bukittinggi', 'Kota Payakumbuh'],
        'Riau': ['Kota Pekanbaru', 'Kota Dumai'],
        'Kepulauan Riau': ['Kota Batam', 'Kota Tanjungpinang'],
        'Sumatera Selatan': ['Kota Palembang', 'Kota Lubuklinggau'],
        'Lampung': ['Kota Bandar Lampung', 'Kota Metro'],
        'Kalimantan Barat': ['Kota Pontianak', 'Kota Singkawang'],
        'Kalimantan Selatan': ['Kota Banjarmasin', 'Kota Banjarbaru'],
        'Kalimantan Timur': ['Kota Balikpapan', 'Kota Samarinda', 'Kota Bontang'],
        'Sulawesi Selatan': ['Kota Makassar', 'Kabupaten Gowa', 'Kota Parepare'],
        'Sulawesi Utara': ['Kota Manado', 'Kota Bitung'],
        'Nusa Tenggara Barat': ['Kota Mataram', 'Kabupaten Lombok Barat', 'Kabupaten Lombok Tengah'],
        'Nusa Tenggara Timur': ['Kota Kupang', 'Kabupaten Manggarai Barat'],
        'Maluku': ['Kota Ambon'],
        'Papua': ['Kota Jayapura'],
    };

    const registerCustomerAccountPage = () => {
        Alpine.data('customerAccountPage', ({ customer = {}, updateUrl = '', forgotPasswordBaseUrl = '/lupa-password' }) => ({
            editingEmail: false,
            avatarMenuOpen: false,
            updateUrl,
            forgotPasswordBaseUrl,
            provinceList: Object.keys(ACCOUNT_REGIONS),
            profile: {
                name: customer?.name || 'Pelanggan',
                email: customer?.email || '',
                phone: customer?.phone || '',
                avatar: customer?.avatar || null,
                banner: customer?.banner || null,
            },
            form: {
                name: customer?.name || '',
                email: customer?.email || '',
                phone: customer?.phone || '',
                province: customer?.shipping_address?.province && ACCOUNT_REGIONS[customer.shipping_address.province]
                    ? customer.shipping_address.province
                    : 'Bali',
                city: customer?.shipping_address?.city || 'Kota Denpasar',
                postal_code: customer?.shipping_address?.postal_code || '',
                address: customer?.shipping_address?.address || '',
                lat: customer?.shipping_address?.lat ?? null,
                lng: customer?.shipping_address?.lng ?? null,
                current_password: '',
                password: '',
                password_confirmation: '',
            },
            mapOpen: true,
            mapInstance: null,
            mapMarker: null,
            locatingMap: false,
            geocodingMap: false,
            showCurrentPassword: false,
            showPassword: false,
            showPasswordConfirm: false,
            avatarFile: null,
            avatarPreview: null,
            removeAvatar: false,
            saving: false,
            feedback: '',
            errorMsg: '',

            init() {
                try {
                    const savedAddr = JSON.parse(window.localStorage.getItem('yudindo_saved_address') || 'null');
                    if (savedAddr && typeof savedAddr === 'object') {
                        if (! this.form.lat && savedAddr.lat) {
                            this.form.lat = Number(savedAddr.lat);
                        }
                        if (! this.form.lng && savedAddr.lng) {
                            this.form.lng = Number(savedAddr.lng);
                        }
                    }
                } catch {
                    // Ignore storage errors.
                }

                this.$nextTick(() => {
                    this.initMap();
                });
            },

            get activeAvatar() {
                if (this.avatarPreview) {
                    return this.avatarPreview;
                }
                if (this.removeAvatar) {
                    return null;
                }
                return this.profile.avatar || null;
            },

            get activeBackdrop() {
                return this.activeAvatar || this.profile.banner || null;
            },

            get availableCities() {
                return ACCOUNT_REGIONS[this.form.province] || ['Kota Denpasar'];
            },

            get forgotPasswordUrl() {
                const email = String(this.form.email || this.profile.email || '').trim();
                return email !== ''
                    ? `${this.forgotPasswordBaseUrl}?email=${encodeURIComponent(email)}`
                    : this.forgotPasswordBaseUrl;
            },

            toggleEditEmail() {
                this.editingEmail = ! this.editingEmail;
                if (this.editingEmail) {
                    this.$nextTick(() => {
                        this.$refs.emailInput?.focus();
                    });
                }
            },

            onProvinceChange() {
                const cities = this.availableCities;
                if (! cities.includes(this.form.city)) {
                    this.form.city = cities[0] || '';
                }
            },

            toggleMapPicker() {
                this.mapOpen = ! this.mapOpen;
                if (this.mapOpen) {
                    this.$nextTick(() => {
                        this.initMap();
                        window.setTimeout(() => {
                            this.mapInstance?.invalidateSize();
                        }, 340);
                    });
                }
            },

            initMap() {
                if (typeof window.L === 'undefined') {
                    return;
                }
                const container = document.getElementById('account-map-picker');
                if (! container) {
                    return;
                }

                const startLat = this.form.lat ? Number(this.form.lat) : -8.670458;
                const startLng = this.form.lng ? Number(this.form.lng) : 115.212629;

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
                }, 220);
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
                    this.errorMsg = 'Browser Anda tidak mendukung deteksi lokasi GPS.';
                    return;
                }

                this.locatingMap = true;
                this.errorMsg = '';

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
                        this.errorMsg = 'Izin lokasi ditolak. Anda bisa menandai langsung di peta secara manual.';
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

            onCameraClick() {
                if (this.activeAvatar) {
                    this.avatarMenuOpen = ! this.avatarMenuOpen;
                } else {
                    this.$refs.avatarInput?.click();
                }
            },

            onAvatarSelected(event) {
                const file = event?.target?.files?.[0];
                if (! file) {
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    this.errorMsg = 'Ukuran foto profil maksimal 2 MB.';
                    event.target.value = '';
                    return;
                }

                this.errorMsg = '';
                this.avatarFile = file;
                this.removeAvatar = false;

                if (this.avatarPreview) {
                    URL.revokeObjectURL(this.avatarPreview);
                }
                this.avatarPreview = URL.createObjectURL(file);
            },

            markRemoveAvatar() {
                this.avatarFile = null;
                if (this.avatarPreview) {
                    URL.revokeObjectURL(this.avatarPreview);
                    this.avatarPreview = null;
                }
                this.removeAvatar = true;
                if (this.$refs.avatarInput) {
                    this.$refs.avatarInput.value = '';
                }
            },

            async saveProfile() {
                if (this.saving || ! this.updateUrl) {
                    return;
                }

                if (this.form.password && ! this.form.current_password) {
                    this.errorMsg = 'Masukkan password saat ini terlebih dahulu untuk mengubah password. Jika lupa, klik "Lupa password saat ini?".';
                    return;
                }

                this.saving = true;
                this.feedback = '';
                this.errorMsg = '';

                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
                    const formData = new FormData();
                    formData.append('_method', 'PATCH');
                    formData.append('name', this.form.name);
                    formData.append('email', this.form.email);
                    formData.append('phone', this.form.phone || '');
                    formData.append('province', this.form.province || '');
                    formData.append('city', this.form.city || '');
                    formData.append('postal_code', this.form.postal_code || '');
                    formData.append('address', this.form.address || '');
                    formData.append('lat', this.form.lat !== null && this.form.lat !== '' ? String(this.form.lat) : '');
                    formData.append('lng', this.form.lng !== null && this.form.lng !== '' ? String(this.form.lng) : '');

                    if (this.form.password) {
                        formData.append('current_password', this.form.current_password || '');
                        formData.append('password', this.form.password);
                        formData.append('password_confirmation', this.form.password_confirmation || '');
                    }
                    if (this.avatarFile) {
                        formData.append('avatar', this.avatarFile);
                    }
                    if (this.removeAvatar) {
                        formData.append('remove_avatar', '1');
                    }

                    const response = await fetch(this.updateUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: formData,
                    });

                    const data = await response.json().catch(() => ({}));

                    if (! response.ok) {
                        const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                        this.errorMsg = firstErr || data.message || 'Gagal memperbarui profil akun.';
                        return;
                    }

                    if (data.customer) {
                        this.profile.name = data.customer.name || this.profile.name;
                        this.profile.email = data.customer.email || this.profile.email;
                        this.profile.phone = data.customer.phone || '';
                        this.profile.avatar = data.customer.avatar || null;
                        this.profile.banner = data.customer.banner || null;
                    }

                    this.avatarFile = null;
                    if (this.avatarPreview) {
                        URL.revokeObjectURL(this.avatarPreview);
                        this.avatarPreview = null;
                    }
                    this.removeAvatar = false;
                    if (this.$refs.avatarInput) {
                        this.$refs.avatarInput.value = '';
                    }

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

                    this.editingEmail = false;
                    this.form.current_password = '';
                    this.form.password = '';
                    this.form.password_confirmation = '';
                    this.feedback = data.message || 'Profil akun berhasil diperbarui.';
                } catch {
                    this.errorMsg = 'Koneksi bermasalah saat menyimpan profil akun.';
                } finally {
                    this.saving = false;
                }
            },
        }));
    };

    if (window.Alpine && typeof window.Alpine.data === 'function') {
        registerCustomerAccountPage();
    } else {
        document.addEventListener('alpine:init', registerCustomerAccountPage);
    }
</script>
@endpush
