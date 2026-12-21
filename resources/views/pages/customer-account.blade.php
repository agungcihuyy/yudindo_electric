@extends('layouts.app')

@section('title', 'Edit Akun — Yudindo Elektrik')
@section('meta_description', 'Kelola informasi profil, email, nomor WhatsApp, dan keamanan kata sandi akun pelanggan Yudindo Elektrik.')

@section('content')
    <div
        x-data="customerAccountPage({
            customer: @js($customer),
            updateUrl: @js(route('customer.profile.update')),
        })"
        class="min-h-screen bg-[#F5F8F7] pb-20 pt-24 text-[#0E1F22] sm:pt-28"
    >
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            {{-- Top Profile Header --}}
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div class="flex items-center gap-3.5">
                    <div class="relative flex h-13 w-13 shrink-0 items-center justify-center rounded-2xl bg-[#0B1E22] text-lg font-extrabold uppercase text-white shadow-xs">
                        <span x-text="(profile.name || 'P').trim().charAt(0).toUpperCase()">
                            {{ strtoupper(substr((string) ($customer['name'] ?? 'P'), 0, 1)) }}
                        </span>
                        <span class="absolute -bottom-0.5 -right-0.5 h-3.5 w-3.5 rounded-full border-2 border-[#F5F8F7] bg-[#0E8A80]"></span>
                    </div>

                    <div>
                        <h1 class="text-2xl font-extrabold tracking-tight text-[#0E1F22] sm:text-[26px]">
                            Edit <span class="font-serif italic font-normal text-[#0E8A80]">Akun</span>
                        </h1>
                        <p class="mt-0.5 text-xs text-[#64787B]">
                            <span x-text="profile.name">{{ $customer['name'] }}</span>
                            &bull;
                            <span x-text="profile.email">{{ $customer['email'] }}</span>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('customer.orders.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#E3ECEA] bg-white px-4 py-2 text-xs font-semibold text-[#0E1F22] shadow-2xs transition-colors hover:border-[#0E8A80] hover:text-[#0E8A80]"
                    >
                        <span>Pesanan Saya</span>
                    </a>
                    <a
                        href="{{ route('shop.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#0B1E22] px-4 py-2 text-xs font-semibold text-white shadow-2xs transition-colors hover:bg-[#0E8A80]"
                    >
                        <span>Belanja</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            {{-- Feedback Banners --}}
            @if (session('status'))
                <div class="mt-5 rounded-2xl border border-[#0E8A80]/25 bg-[#E3F5F2] px-4 py-3 text-xs font-semibold text-[#0B5F58]">
                    {{ session('status') }}
                </div>
            @endif

            <div
                x-cloak
                x-show="feedback !== ''"
                class="mt-5 flex items-center justify-between rounded-2xl border border-[#0E8A80]/25 bg-[#E3F5F2] px-4 py-3 text-xs font-semibold text-[#0B5F58]"
            >
                <span x-text="feedback"></span>
                <button type="button" @click="feedback = ''" class="cursor-pointer opacity-70 hover:opacity-100">✕</button>
            </div>

            <div
                x-cloak
                x-show="errorMsg !== ''"
                class="mt-5 flex items-center justify-between rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700"
            >
                <span x-text="errorMsg"></span>
                <button type="button" @click="errorMsg = ''" class="cursor-pointer opacity-70 hover:opacity-100">✕</button>
            </div>

            {{-- Main Account Customization Form Card --}}
            <section class="mt-6 rounded-[26px] border border-[#E3ECEA] bg-white p-6 shadow-[0_14px_38px_-26px_rgba(11,30,34,0.16)] sm:p-8">
                <form @submit.prevent="saveProfile()" class="space-y-6">
                    <div>
                        <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">Informasi Pribadi</p>
                        <h2 class="mt-1 text-base font-extrabold text-[#0E1F22]">Detail Profil Pelanggan</h2>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="mb-1.5 block text-xs font-semibold text-[#0E1F22]">Nama Lengkap</label>
                                <input
                                    type="text"
                                    required
                                    x-model="form.name"
                                    placeholder="Nama lengkap Anda"
                                    class="w-full rounded-xl border border-[#DCE6E4] bg-[#F7FAFA] px-4 py-2.5 text-xs text-[#0E1F22] transition-colors focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#0E1F22]">Alamat Email</label>
                                <input
                                    type="email"
                                    required
                                    x-model="form.email"
                                    placeholder="email@contoh.com"
                                    class="w-full rounded-xl border border-[#DCE6E4] bg-[#F7FAFA] px-4 py-2.5 text-xs text-[#0E1F22] transition-colors focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#0E1F22]">Nomor WhatsApp / Telepon</label>
                                <input
                                    type="text"
                                    x-model="form.phone"
                                    placeholder="081234567890"
                                    class="w-full rounded-xl border border-[#DCE6E4] bg-[#F7FAFA] px-4 py-2.5 text-xs text-[#0E1F22] transition-colors focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-dashed border-[#E3ECEA] pt-6">
                        <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">Keamanan Akun</p>
                        <h2 class="mt-1 text-base font-extrabold text-[#0E1F22]">Ubah Kata Sandi <span class="text-xs font-normal text-[#64787B]">(opsional)</span></h2>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#0E1F22]">Password Baru</label>
                                <input
                                    type="password"
                                    autocomplete="new-password"
                                    x-model="form.password"
                                    placeholder="Minimal 6 karakter"
                                    class="w-full rounded-xl border border-[#DCE6E4] bg-[#F7FAFA] px-4 py-2.5 text-xs text-[#0E1F22] transition-colors focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                                >
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#0E1F22]">Konfirmasi Password Baru</label>
                                <input
                                    type="password"
                                    autocomplete="new-password"
                                    x-model="form.password_confirmation"
                                    placeholder="Ulangi password baru"
                                    class="w-full rounded-xl border border-[#DCE6E4] bg-[#F7FAFA] px-4 py-2.5 text-xs text-[#0E1F22] transition-colors focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-[#EDF2F1] pt-5">
                        <a
                            href="{{ route('customer.orders.index') }}"
                            class="rounded-full border border-[#DCE6E4] bg-white px-5 py-2.5 text-xs font-semibold text-[#64787B] transition-colors hover:border-[#0E1F22] hover:text-[#0E1F22]"
                        >
                            Kembali
                        </a>

                        <button
                            type="submit"
                            :disabled="saving"
                            class="cursor-pointer rounded-full bg-[#0E8A80] px-7 py-2.5 text-xs font-bold text-white shadow-xs transition-colors hover:bg-[#0B1E22] disabled:opacity-50"
                        >
                            <span x-show="!saving">Simpan Perubahan</span>
                            <span x-cloak x-show="saving">Menyimpan...</span>
                        </button>
                    </div>
                </form>

                <div class="mt-6 flex items-center justify-between gap-3 border-t border-dashed border-[#E3ECEA] pt-5">
                    <div>
                        <p class="text-xs font-bold text-[#0E1F22]">Sesi Akun</p>
                        <p class="text-[11px] text-[#64787B]">Keluar dari perangkat ini kapan saja.</p>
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
            </section>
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
            },
            form: {
                name: customer?.name || '',
                email: customer?.email || '',
                phone: customer?.phone || '',
                password: '',
                password_confirmation: '',
            },
            saving: false,
            feedback: '',
            errorMsg: '',

            async saveProfile() {
                if (this.saving || ! this.updateUrl) {
                    return;
                }

                this.saving = true;
                this.feedback = '';
                this.errorMsg = '';

                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
                    const response = await fetch(this.updateUrl, {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify(this.form),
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
