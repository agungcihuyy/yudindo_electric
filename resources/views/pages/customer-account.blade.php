@extends('layouts.app')

@section('title', 'Edit Akun — Yudindo Elektrik')
@section('meta_description', 'Kelola foto profil, banner, informasi pribadi, dan keamanan kata sandi akun pelanggan Yudindo Elektrik.')

@section('content')
    <div
        x-data="customerAccountPage({
            customer: @js($customer),
            updateUrl: @js(route('customer.profile.update')),
        })"
        class="min-h-screen pb-16 pt-28 text-[#0E1F22] sm:pt-32"
        style="background-color: #FCFDFC; background-image: radial-gradient(circle at 12% 14%, rgba(14, 138, 128, 0.07), transparent 38%), radial-gradient(circle at 88% 82%, rgba(14, 138, 128, 0.055), transparent 42%), radial-gradient(rgba(17, 36, 40, 0.055) 1px, transparent 1px); background-size: 100% 100%, 100% 100%, 28px 28px;"
    >
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            {{-- Top Page Title Bar --}}
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="font-mono text-[11px] font-bold uppercase tracking-[0.18em] text-[#0E8A80]">Pengaturan Profil</p>
                    <h1 class="mt-1 text-3xl font-black tracking-[-0.03em] text-[#09191F] sm:text-4xl">
                        Edit <span class="font-serif italic font-bold text-[#0B746B]">Akun</span>
                    </h1>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('customer.orders.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-full border-[1.5px] border-[#C5D4D1] bg-white px-4 py-2 text-xs font-bold text-[#0E1F22] shadow-2xs transition-colors hover:border-[#0E8A80] hover:text-[#0E8A80]"
                    >
                        <span>Pesanan Saya</span>
                    </a>
                    <a
                        href="{{ route('shop.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#0B1E22] px-4 py-2 text-xs font-bold text-white shadow-2xs transition-colors hover:bg-[#0E8A80]"
                    >
                        <span>Belanja</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            {{-- Main Profile Surface: Banner + Curved White Sheet + Overlapping Circular Avatar --}}
            <div class="overflow-hidden rounded-[30px] border-[1.5px] border-[#C5D4D1] bg-white shadow-[0_24px_60px_-34px_rgba(11,30,34,0.22)]">
                {{-- 1. Atmospheric Cover Banner --}}
                <div class="relative h-52 w-full overflow-hidden bg-gradient-to-br from-[#09191F] via-[#103037] to-[#0E6A63] sm:h-64">
                    <template x-if="activeBanner">
                        <img
                            :src="activeBanner"
                            alt="Banner Profil"
                            referrerpolicy="no-referrer"
                            class="h-full w-full object-cover transition-transform duration-500"
                        >
                    </template>

                    <template x-if="!activeBanner">
                        <div class="relative h-full w-full overflow-hidden">
                            <div
                                class="absolute inset-0 opacity-40"
                                style="background-image: radial-gradient(circle at 18% 25%, rgba(45, 212, 191, 0.55), transparent 45%), radial-gradient(circle at 82% 75%, rgba(14, 138, 128, 0.5), transparent 50%);"
                            ></div>
                            <div
                                class="absolute inset-0 opacity-15"
                                style="background-image: linear-gradient(to right, rgba(255,255,255,0.24) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.24) 1px, transparent 1px); background-size: 36px 36px;"
                            ></div>
                        </div>
                    </template>

                    {{-- Subtle Vignette Overlay --}}
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/45 via-black/10 to-black/15"></div>

                    {{-- Banner Upload / Remove Controls (Top Right) --}}
                    <div class="absolute right-4 top-4 z-10 flex items-center gap-2 sm:right-6 sm:top-5">
                        <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-white/25 bg-black/45 px-3.5 py-2 text-xs font-semibold text-white backdrop-blur-md transition-all hover:bg-black/65">
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                <circle cx="12" cy="13" r="4" />
                            </svg>
                            <span x-text="activeBanner ? 'Ganti Banner' : 'Upload Banner'">Upload Banner</span>
                            <input
                                type="file"
                                x-ref="bannerInput"
                                accept="image/jpeg,image/png,image/webp"
                                @change="onBannerSelected($event)"
                                class="sr-only"
                            >
                        </label>

                        <button
                            type="button"
                            x-cloak
                            x-show="activeBanner"
                            @click="markRemoveBanner()"
                            class="inline-flex cursor-pointer items-center rounded-full border border-white/20 bg-black/45 px-3 py-2 text-xs font-semibold text-white/90 backdrop-blur-md transition-colors hover:border-rose-400 hover:bg-rose-600 hover:text-white"
                            title="Hapus Banner"
                        >
                            Hapus
                        </button>
                    </div>
                </div>

                {{-- 2. Curved White Sheet Overlapping Banner Bottom --}}
                <div class="relative -mt-10 rounded-t-[32px] bg-white px-6 pb-10 pt-5 sm:px-10 sm:pb-12">
                    {{-- Overlapping Circular Profile Avatar + Identity --}}
                    <div class="flex flex-col justify-between gap-5 border-b-[1.5px] border-[#E3ECEA] pb-7 sm:flex-row sm:items-end">
                        <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-end">
                            {{-- Overlapping Circular Avatar --}}
                            <div class="relative -mt-18 shrink-0 sm:-mt-20">
                                <div class="flex h-28 w-28 items-center justify-center overflow-hidden rounded-full border-[5px] border-white bg-[#0B1E22] text-3xl font-extrabold uppercase text-white shadow-[0_14px_32px_-8px_rgba(11,30,34,0.4)] ring-1 ring-[#C5D4D1] sm:h-32 sm:w-32">
                                    <template x-if="activeAvatar">
                                        <img
                                            :src="activeAvatar"
                                            :alt="profile.name"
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

                                {{-- Camera Overlay Button on Avatar --}}
                                <label
                                    title="Ubah Foto Profil"
                                    class="absolute bottom-1 right-1 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border-2 border-white bg-[#0E8A80] text-white shadow-md transition-transform hover:scale-105 hover:bg-[#0B1E22]"
                                >
                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                        <circle cx="12" cy="13" r="4" />
                                    </svg>
                                    <input
                                        type="file"
                                        x-ref="avatarInput"
                                        accept="image/jpeg,image/png,image/webp"
                                        @change="onAvatarSelected($event)"
                                        class="sr-only"
                                    >
                                </label>
                            </div>

                            {{-- Profile Name & Email --}}
                            <div class="pb-1">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h2 class="text-2xl font-extrabold tracking-tight text-[#09191F]" x-text="profile.name">
                                        {{ $customer['name'] }}
                                    </h2>
                                    <span class="inline-flex items-center rounded-full border border-[#0E8A80]/25 bg-[#E6F5F3] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#0B6D65]">
                                        Pelanggan Aktif
                                    </span>
                                </div>
                                <p class="mt-1 text-xs font-medium text-[#5A7074]">
                                    <span x-text="profile.email">{{ $customer['email'] }}</span>
                                    <template x-if="profile.phone">
                                        <span> &bull; <span x-text="profile.phone"></span></span>
                                    </template>
                                </p>

                                <div class="mt-2.5 flex flex-wrap items-center gap-3">
                                    <button
                                        type="button"
                                        @click="$refs.avatarInput.click()"
                                        class="inline-flex cursor-pointer items-center gap-1 rounded-full border border-[#0E8A80]/30 bg-[#F2FAF8] px-3 py-1 text-[11px] font-bold text-[#0B6D65] transition-colors hover:border-[#0E8A80] hover:bg-[#0E8A80] hover:text-white"
                                    >
                                        <span x-text="activeAvatar ? 'Ganti Foto Profil' : 'Upload Foto Profil'">Foto Profil</span>
                                    </button>
                                    <button
                                        type="button"
                                        x-cloak
                                        x-show="activeAvatar"
                                        @click="markRemoveAvatar()"
                                        class="cursor-pointer text-[11px] font-bold text-rose-600 hover:underline"
                                    >
                                        Hapus Foto
                                    </button>
                                </div>
                            </div>
                        </div>

                        <p class="text-[11px] text-[#6E8285] sm:text-right">
                            Format JPG, PNG, atau WebP.<br class="hidden sm:inline"> Maks. 2 MB untuk foto profil.
                        </p>
                    </div>

                    {{-- Feedback Banners --}}
                    @if (session('status'))
                        <div class="mt-6 rounded-2xl border border-[#0E8A80]/30 bg-[#E3F5F2] px-4 py-3 text-xs font-semibold text-[#0B5F58]">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div
                        x-cloak
                        x-show="feedback !== ''"
                        x-transition
                        class="mt-6 flex items-center justify-between rounded-2xl border border-[#0E8A80]/30 bg-[#E3F5F2] px-4 py-3 text-xs font-semibold text-[#0B5F58]"
                    >
                        <span x-text="feedback"></span>
                        <button type="button" @click="feedback = ''" class="cursor-pointer opacity-70 hover:opacity-100">✕</button>
                    </div>

                    <div
                        x-cloak
                        x-show="errorMsg !== ''"
                        x-transition
                        class="mt-6 flex items-center justify-between rounded-2xl border border-rose-300 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700"
                    >
                        <span x-text="errorMsg"></span>
                        <button type="button" @click="errorMsg = ''" class="cursor-pointer opacity-70 hover:opacity-100">✕</button>
                    </div>

                    {{-- 3. Editorial 2-Column Settings Form --}}
                    <form @submit.prevent="saveProfile()" class="mt-8 space-y-10">
                        {{-- Section 1: Informasi Pribadi --}}
                        <div class="grid gap-6 lg:grid-cols-12 lg:gap-10">
                            <div class="lg:col-span-4">
                                <p class="font-mono text-[11px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">01 &middot; Informasi Pribadi</p>
                                <h3 class="mt-1.5 text-lg font-extrabold text-[#09191F]">Detail Profil Pelanggan</h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-[#5F7377]">
                                    Data ini otomatis mengisi informasi penerima saat Anda melakukan checkout dan pengiriman produk.
                                </p>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2 lg:col-span-8">
                                <div class="sm:col-span-2">
                                    <label for="acc-name" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#33494D]">Nama Lengkap</label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#6F8488]">
                                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="8" r="4" />
                                                <path d="M4 20a8 8 0 0 1 16 0" />
                                            </svg>
                                        </span>
                                        <input
                                            id="acc-name"
                                            type="text"
                                            required
                                            x-model="form.name"
                                            placeholder="Nama lengkap Anda"
                                            class="w-full rounded-xl border-[1.5px] border-[#C5D4D1] bg-white py-3.5 pl-11 pr-4 text-sm font-medium text-[#09191F] shadow-2xs placeholder:text-[#93A5A8] transition-all focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 focus:outline-none"
                                        >
                                    </div>
                                </div>

                                <div>
                                    <label for="acc-email" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#33494D]">Alamat Email</label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#6F8488]">
                                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                                <path d="m3 7 9 6 9-6" />
                                            </svg>
                                        </span>
                                        <input
                                            id="acc-email"
                                            type="email"
                                            required
                                            x-model="form.email"
                                            placeholder="email@contoh.com"
                                            class="w-full rounded-xl border-[1.5px] border-[#C5D4D1] bg-white py-3.5 pl-11 pr-4 text-sm font-medium text-[#09191F] shadow-2xs placeholder:text-[#93A5A8] transition-all focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 focus:outline-none"
                                        >
                                    </div>
                                </div>

                                <div>
                                    <label for="acc-phone" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#33494D]">Nomor WhatsApp / HP</label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#6F8488]">
                                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                            </svg>
                                        </span>
                                        <input
                                            id="acc-phone"
                                            type="text"
                                            x-model="form.phone"
                                            placeholder="081234567890"
                                            class="w-full rounded-xl border-[1.5px] border-[#C5D4D1] bg-white py-3.5 pl-11 pr-4 text-sm font-medium text-[#09191F] shadow-2xs placeholder:text-[#93A5A8] transition-all focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 focus:outline-none"
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 2: Keamanan Akun --}}
                        <div class="grid gap-6 border-t-[1.5px] border-[#E3ECEA] pt-9 lg:grid-cols-12 lg:gap-10">
                            <div class="lg:col-span-4">
                                <p class="font-mono text-[11px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">02 &middot; Keamanan Akun</p>
                                <h3 class="mt-1.5 text-lg font-extrabold text-[#09191F]">Ubah Kata Sandi</h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-[#5F7377]">
                                    Opsional — kosongkan kedua kolom ini jika Anda tidak ingin mengganti kata sandi saat ini.
                                </p>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2 lg:col-span-8">
                                <div>
                                    <label for="acc-password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#33494D]">Password Baru</label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#6F8488]">
                                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="11" width="18" height="11" rx="2" />
                                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                            </svg>
                                        </span>
                                        <input
                                            id="acc-password"
                                            :type="showPassword ? 'text' : 'password'"
                                            autocomplete="new-password"
                                            x-model="form.password"
                                            placeholder="Minimal 6 karakter"
                                            class="w-full rounded-xl border-[1.5px] border-[#C5D4D1] bg-white py-3.5 pl-11 pr-11 text-sm font-medium text-[#09191F] shadow-2xs placeholder:text-[#93A5A8] transition-all focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 focus:outline-none"
                                        >
                                        <button
                                            type="button"
                                            @click="showPassword = ! showPassword"
                                            :aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'"
                                            class="absolute right-3.5 top-1/2 -translate-y-1/2 cursor-pointer text-[#6F8488] transition-colors hover:text-[#09191F]"
                                        >
                                            <svg x-show="!showPassword" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                            <svg x-cloak x-show="showPassword" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="m2 2 20 20" />
                                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                                                <path d="M9.9 4.2A10.6 10.6 0 0 1 12 4c6.5 0 10 8 10 8a17.6 17.6 0 0 1-3.2 4.3" />
                                                <path d="M6.2 6.7A17.6 17.6 0 0 0 2 12s3.5 7 10 7a10.6 10.6 0 0 0 4.1-.8" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <label for="acc-password-confirm" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#33494D]">Konfirmasi Password</label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#6F8488]">
                                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                                <path d="m9 12 2 2 4-4" />
                                            </svg>
                                        </span>
                                        <input
                                            id="acc-password-confirm"
                                            :type="showPasswordConfirm ? 'text' : 'password'"
                                            autocomplete="new-password"
                                            x-model="form.password_confirmation"
                                            placeholder="Ulangi password baru"
                                            class="w-full rounded-xl border-[1.5px] border-[#C5D4D1] bg-white py-3.5 pl-11 pr-11 text-sm font-medium text-[#09191F] shadow-2xs placeholder:text-[#93A5A8] transition-all focus:border-[#0E8A80] focus:ring-2 focus:ring-[#0E8A80]/15 focus:outline-none"
                                        >
                                        <button
                                            type="button"
                                            @click="showPasswordConfirm = ! showPasswordConfirm"
                                            :aria-label="showPasswordConfirm ? 'Sembunyikan konfirmasi password' : 'Lihat konfirmasi password'"
                                            class="absolute right-3.5 top-1/2 -translate-y-1/2 cursor-pointer text-[#6F8488] transition-colors hover:text-[#09191F]"
                                        >
                                            <svg x-show="!showPasswordConfirm" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                            <svg x-cloak x-show="showPasswordConfirm" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

                        {{-- Action Bar --}}
                        <div class="flex flex-wrap items-center justify-end gap-3 border-t-[1.5px] border-[#E3ECEA] pt-7">
                            <a
                                href="{{ route('customer.orders.index') }}"
                                class="rounded-full border-[1.5px] border-[#C5D4D1] bg-white px-6 py-3 text-xs font-bold text-[#4D6367] transition-colors hover:border-[#09191F] hover:text-[#09191F]"
                            >
                                Kembali
                            </a>

                            <button
                                type="submit"
                                :disabled="saving"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-[#0E8A80] px-8 py-3 text-xs font-bold text-white shadow-[0_12px_28px_-10px_rgba(14,138,128,0.55)] transition-all hover:-translate-y-0.5 hover:bg-[#0B1E22] disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <svg x-show="!saving" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                    <polyline points="17 21 17 13 7 13 7 21" />
                                    <polyline points="7 3 7 8 15 8" />
                                </svg>
                                <span x-show="!saving">Simpan Perubahan</span>
                                <span x-cloak x-show="saving">Menyimpan...</span>
                            </button>
                        </div>
                    </form>

                    {{-- Session Logout Strip --}}
                    <div class="mt-8 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-rose-200/80 bg-rose-50/45 px-5 py-4">
                        <div>
                            <p class="text-xs font-bold text-[#09191F]">Sesi Akun</p>
                            <p class="mt-0.5 text-[11px] text-[#5F7377]">Keluar dari akun Anda di perangkat ini kapan saja. Keranjang Anda tetap tersimpan di akun.</p>
                        </div>
                        <form method="POST" action="{{ route('customer.logout') }}">
                            @csrf
                            <input type="hidden" name="redirect" value="{{ route('home') }}">
                            <button
                                type="submit"
                                class="cursor-pointer rounded-full border border-rose-300 bg-white px-5 py-2 text-xs font-bold text-rose-700 shadow-2xs transition-colors hover:bg-rose-600 hover:text-white"
                            >
                                Keluar dari Akun
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const registerCustomerAccountPage = () => {
        Alpine.data('customerAccountPage', ({ customer = {}, updateUrl = '' }) => ({
            updateUrl,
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
                password: '',
                password_confirmation: '',
            },
            showPassword: false,
            showPasswordConfirm: false,
            avatarFile: null,
            avatarPreview: null,
            removeAvatar: false,
            bannerFile: null,
            bannerPreview: null,
            removeBanner: false,
            saving: false,
            feedback: '',
            errorMsg: '',

            get activeAvatar() {
                if (this.avatarPreview) {
                    return this.avatarPreview;
                }
                if (this.removeAvatar) {
                    return null;
                }
                return this.profile.avatar || null;
            },

            get activeBanner() {
                if (this.bannerPreview) {
                    return this.bannerPreview;
                }
                if (this.removeBanner) {
                    return null;
                }
                return this.profile.banner || this.activeAvatar || null;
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

            onBannerSelected(event) {
                const file = event?.target?.files?.[0];
                if (! file) {
                    return;
                }

                if (file.size > 4 * 1024 * 1024) {
                    this.errorMsg = 'Ukuran banner maksimal 4 MB.';
                    event.target.value = '';
                    return;
                }

                this.errorMsg = '';
                this.bannerFile = file;
                this.removeBanner = false;

                if (this.bannerPreview) {
                    URL.revokeObjectURL(this.bannerPreview);
                }
                this.bannerPreview = URL.createObjectURL(file);
            },

            markRemoveBanner() {
                this.bannerFile = null;
                if (this.bannerPreview) {
                    URL.revokeObjectURL(this.bannerPreview);
                    this.bannerPreview = null;
                }
                this.removeBanner = true;
                if (this.$refs.bannerInput) {
                    this.$refs.bannerInput.value = '';
                }
            },

            async saveProfile() {
                if (this.saving || ! this.updateUrl) {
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

                    if (this.form.password) {
                        formData.append('password', this.form.password);
                        formData.append('password_confirmation', this.form.password_confirmation || '');
                    }
                    if (this.avatarFile) {
                        formData.append('avatar', this.avatarFile);
                    }
                    if (this.removeAvatar) {
                        formData.append('remove_avatar', '1');
                    }
                    if (this.bannerFile) {
                        formData.append('banner', this.bannerFile);
                    }
                    if (this.removeBanner) {
                        formData.append('remove_banner', '1');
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

                    this.bannerFile = null;
                    if (this.bannerPreview) {
                        URL.revokeObjectURL(this.bannerPreview);
                        this.bannerPreview = null;
                    }
                    this.removeBanner = false;
                    if (this.$refs.bannerInput) {
                        this.$refs.bannerInput.value = '';
                    }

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
