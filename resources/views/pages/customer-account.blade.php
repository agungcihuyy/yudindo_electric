@extends('layouts.app')

@section('title', 'Edit Akun — Yudindo Elektrik')
@section('meta_description', 'Kelola foto profil, banner, informasi pribadi, dan keamanan kata sandi akun pelanggan Yudindo Elektrik.')

@section('content')
    <div
        x-data="customerAccountPage({
            customer: @js($customer),
            updateUrl: @js(route('customer.profile.update')),
        })"
        class="min-h-screen bg-[#F5F8F7] pb-20 pt-28 text-[#0E1F22] sm:pt-32"
    >
        <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-10">
            {{-- Main Profile Card: Banner + Curved White Sheet + Overlapping Circular Avatar --}}
            <div class="overflow-hidden rounded-[32px] border border-[#E3ECEA] bg-white shadow-[0_24px_60px_-32px_rgba(11,30,34,0.22)]">
                {{-- 1. Atmospheric Cover Banner --}}
                <div class="relative h-60 w-full overflow-hidden bg-gradient-to-br from-[#0B1E22] via-[#12333A] to-[#0E6A63] sm:h-72">
                    <template x-if="activeBanner">
                        <img
                            :src="activeBanner"
                            alt="Banner Profil"
                            class="h-full w-full object-cover"
                        >
                    </template>

                    <template x-if="!activeBanner">
                        <div class="relative h-full w-full overflow-hidden">
                            <div
                                class="absolute inset-0 opacity-30"
                                style="background-image: radial-gradient(circle at 20% 25%, rgba(45, 212, 191, 0.5), transparent 45%), radial-gradient(circle at 82% 75%, rgba(14, 138, 128, 0.45), transparent 50%);"
                            ></div>
                            <div
                                class="absolute inset-0 opacity-15"
                                style="background-image: linear-gradient(to right, rgba(255,255,255,0.2) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.2) 1px, transparent 1px); background-size: 36px 36px;"
                            ></div>
                        </div>
                    </template>

                    {{-- Subtle Dark Gradient Overlay for Legibility --}}
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/10"></div>

                    {{-- Banner Upload / Remove Controls (Top Right) --}}
                    <div class="absolute right-4 top-4 z-10 flex items-center gap-2 sm:right-6 sm:top-5">
                        <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-black/45 px-3.5 py-2 text-xs font-semibold text-white backdrop-blur-md transition-colors hover:bg-black/65">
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
                            class="inline-flex cursor-pointer items-center rounded-full bg-black/45 px-3 py-2 text-xs font-semibold text-white/90 backdrop-blur-md transition-colors hover:bg-rose-600 hover:text-white"
                            title="Hapus Banner"
                        >
                            Hapus
                        </button>
                    </div>
                </div>

                {{-- 2. Curved White Sheet Overlapping Banner Bottom --}}
                <div class="relative -mt-12 rounded-t-[36px] bg-white px-6 pb-12 pt-5 sm:px-12 sm:pb-14">
                    {{-- Overlapping Circular Profile Avatar + Identity + Quick Actions --}}
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-end">
                            {{-- Overlapping Circular Avatar --}}
                            <div class="relative -mt-18 shrink-0 sm:-mt-22">
                                <div class="flex h-28 w-28 items-center justify-center overflow-hidden rounded-full border-[5px] border-white bg-[#0B1E22] text-3xl font-extrabold uppercase text-white shadow-[0_12px_30px_-8px_rgba(11,30,34,0.38)] sm:h-34 sm:w-34">
                                    <template x-if="activeAvatar">
                                        <img :src="activeAvatar" :alt="profile.name" class="h-full w-full object-cover">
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
                                <h1 class="text-xl font-extrabold tracking-tight text-[#0E1F22] sm:text-2xl" x-text="profile.name">
                                    {{ $customer['name'] }}
                                </h1>
                                <p class="mt-0.5 text-xs text-[#64787B]">
                                    <span x-text="profile.email">{{ $customer['email'] }}</span>
                                    <template x-if="profile.phone">
                                        <span> &bull; <span x-text="profile.phone"></span></span>
                                    </template>
                                </p>

                                <div class="mt-2 flex flex-wrap items-center gap-2">
                                    <button
                                        type="button"
                                        @click="$refs.avatarInput.click()"
                                        class="cursor-pointer text-[11px] font-bold text-[#0E8A80] hover:underline"
                                    >
                                        <span x-text="activeAvatar ? 'Ganti Foto Profil' : 'Upload Foto Profil'">Foto Profil</span>
                                    </button>
                                    <template x-if="activeAvatar">
                                        <span class="text-[#D4DFDD]">&bull;</span>
                                    </template>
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

                        {{-- Right Quick Navigation Pills --}}
                        <div class="flex flex-wrap items-center gap-2 pb-1">
                            <a
                                href="{{ route('customer.orders.index') }}"
                                class="inline-flex items-center rounded-full border border-[#DCE6E4] bg-[#F7FAFA] px-4 py-2 text-xs font-semibold text-[#0E1F22] transition-colors hover:border-[#0E8A80] hover:bg-white hover:text-[#0E8A80]"
                            >
                                Pesanan Saya
                            </a>
                            <a
                                href="{{ route('shop.index') }}"
                                class="inline-flex items-center gap-1.5 rounded-full bg-[#0B1E22] px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                            >
                                <span>Belanja</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>

                    {{-- Feedback Banners --}}
                    @if (session('status'))
                        <div class="mt-6 rounded-2xl border border-[#0E8A80]/25 bg-[#E3F5F2] px-4 py-3 text-xs font-semibold text-[#0B5F58]">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div
                        x-cloak
                        x-show="feedback !== ''"
                        class="mt-6 flex items-center justify-between rounded-2xl border border-[#0E8A80]/25 bg-[#E3F5F2] px-4 py-3 text-xs font-semibold text-[#0B5F58]"
                    >
                        <span x-text="feedback"></span>
                        <button type="button" @click="feedback = ''" class="cursor-pointer opacity-70 hover:opacity-100">✕</button>
                    </div>

                    <div
                        x-cloak
                        x-show="errorMsg !== ''"
                        class="mt-6 flex items-center justify-between rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700"
                    >
                        <span x-text="errorMsg"></span>
                        <button type="button" @click="errorMsg = ''" class="cursor-pointer opacity-70 hover:opacity-100">✕</button>
                    </div>

                    {{-- 3. Profile Form Fields Inside the White Sheet --}}
                    <form @submit.prevent="saveProfile()" class="mt-9 space-y-9 border-t border-[#EDF2F1] pt-9">
                        <div>
                            <p class="font-mono text-xs font-bold uppercase tracking-[0.16em] text-[#0E8A80]">Informasi Pribadi</p>
                            <h2 class="mt-1 text-xl font-extrabold text-[#0E1F22]">Detail Profil Pelanggan</h2>

                            <div class="mt-6 grid gap-6 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label class="mb-2 block text-[15px] font-semibold text-[#0E1F22]">Nama Lengkap</label>
                                    <input
                                        type="text"
                                        required
                                        x-model="form.name"
                                        placeholder="Nama lengkap Anda"
                                        class="w-full rounded-2xl border border-[#DCE6E4] bg-[#F7FAFA] px-5 py-4 text-base text-[#0E1F22] transition-colors focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                                    >
                                </div>

                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#0E1F22]">Alamat Email</label>
                                    <input
                                        type="email"
                                        required
                                        x-model="form.email"
                                        placeholder="email@contoh.com"
                                        class="w-full rounded-2xl border border-[#DCE6E4] bg-[#F7FAFA] px-5 py-4 text-base text-[#0E1F22] transition-colors focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                                    >
                                </div>

                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#0E1F22]">Nomor WhatsApp / Telepon</label>
                                    <input
                                        type="text"
                                        x-model="form.phone"
                                        placeholder="081234567890"
                                        class="w-full rounded-2xl border border-[#DCE6E4] bg-[#F7FAFA] px-5 py-4 text-base text-[#0E1F22] transition-colors focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-dashed border-[#E3ECEA] pt-8">
                            <p class="font-mono text-xs font-bold uppercase tracking-[0.16em] text-[#0E8A80]">Keamanan Akun</p>
                            <h2 class="mt-1 text-xl font-extrabold text-[#0E1F22]">Ubah Kata Sandi <span class="text-sm font-normal text-[#64787B]">(opsional)</span></h2>

                            <div class="mt-6 grid gap-6 sm:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#0E1F22]">Password Baru</label>
                                    <input
                                        type="password"
                                        autocomplete="new-password"
                                        x-model="form.password"
                                        placeholder="Minimal 6 karakter"
                                        class="w-full rounded-2xl border border-[#DCE6E4] bg-[#F7FAFA] px-5 py-4 text-base text-[#0E1F22] transition-colors focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#0E1F22]">Konfirmasi Password Baru</label>
                                    <input
                                        type="password"
                                        autocomplete="new-password"
                                        x-model="form.password_confirmation"
                                        placeholder="Ulangi password baru"
                                        class="w-full rounded-2xl border border-[#DCE6E4] bg-[#F7FAFA] px-5 py-4 text-base text-[#0E1F22] transition-colors focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-3.5 border-t border-[#EDF2F1] pt-7">
                            <a
                                href="{{ route('customer.orders.index') }}"
                                class="rounded-full border border-[#DCE6E4] bg-white px-7 py-3.5 text-sm font-semibold text-[#64787B] transition-colors hover:border-[#0E1F22] hover:text-[#0E1F22]"
                            >
                                Kembali
                            </a>

                            <button
                                type="submit"
                                :disabled="saving"
                                class="cursor-pointer rounded-full bg-[#0E8A80] px-9 py-3.5 text-sm font-bold text-white shadow-xs transition-colors hover:bg-[#0B1E22] disabled:opacity-50"
                            >
                                <span x-show="!saving">Simpan Perubahan</span>
                                <span x-cloak x-show="saving">Menyimpan...</span>
                            </button>
                        </div>
                    </form>

                    {{-- Session Logout Strip --}}
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-dashed border-[#E3ECEA] pt-5">
                        <div>
                            <p class="text-xs font-bold text-[#0E1F22]">Sesi Akun</p>
                            <p class="text-[11px] text-[#64787B]">Keluar dari akun Anda di perangkat ini kapan saja.</p>
                        </div>
                        <form method="POST" action="{{ route('customer.logout') }}">
                            @csrf
                            <input type="hidden" name="redirect" value="{{ route('home') }}">
                            <button
                                type="submit"
                                class="cursor-pointer rounded-full border border-rose-200 bg-rose-50 px-5 py-2 text-xs font-bold text-rose-700 transition-colors hover:bg-rose-600 hover:text-white"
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
