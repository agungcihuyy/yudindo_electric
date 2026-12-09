<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Admin Dashboard — Yudindo Elektrik</title>

        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <script>
            (function () {
                const savedTheme = localStorage.getItem('yudindo_theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            })();
        </script>

        <style>
            @@keyframes dash-rise {
                from {
                    opacity: 0;
                    transform: translate3d(0, 14px, 0);
                }
                to {
                    opacity: 1;
                    transform: translate3d(0, 0, 0);
                }
            }

            .dash-rise {
                animation: dash-rise 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
            }

            .dash-card-hover {
                transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 220ms ease, border-color 220ms ease, background-color 220ms ease;
            }

            .dash-card-hover:hover {
                transform: translateY(-2px);
            }

            @@media (prefers-reduced-motion: reduce) {
                .dash-rise {
                    animation: none !important;
                }
                .dash-card-hover,
                .dash-card-hover:hover {
                    transition: none !important;
                    transform: none !important;
                }
            }

            /* Dark mode theme overrides for dashboard surfaces, borders, and typography */
            .dark .dashboard-shell {
                background-color: #0B1215;
                color: #F1F5F9;
            }
            .dark .dashboard-shell aside {
                background-color: #0F171B;
                border-color: #1E293B;
            }
            .dark .dashboard-shell header {
                background-color: #0F171B;
                border-color: #1E293B;
            }
            .dark .dashboard-shell .bg-white {
                background-color: #131E24 !important;
            }
            .dark .dashboard-shell .bg-white\/80,
            .dark .dashboard-shell .bg-white\/70 {
                background-color: rgba(19, 30, 36, 0.85) !important;
            }
            .dark .dashboard-shell .bg-\[\#FBFBFB\],
            .dark .dashboard-shell .bg-\[\#FAFAFA\] {
                background-color: #0F171B !important;
            }
            .dark .dashboard-shell .bg-\[\#F4F4F5\] {
                background-color: #1E293B !important;
            }
            .dark .dashboard-shell .border-\[\#E4E4E7\] {
                border-color: #1E293B !important;
            }
            .dark .dashboard-shell .text-\[\#112428\] {
                color: #F1F5F9 !important;
            }
            .dark .dashboard-shell .text-\[\#64748B\] {
                color: #94A3B8 !important;
            }
            .dark .dashboard-shell .hover\:bg-\[\#FAFAFA\]:hover,
            .dark .dashboard-shell .hover\:bg-white\/70:hover {
                background-color: #1A2830 !important;
            }
            .dark .dashboard-shell input,
            .dark .dashboard-shell select,
            .dark .dashboard-shell textarea {
                background-color: #0F171B;
                border-color: #1E293B;
                color: #F1F5F9;
            }
            .dark .dashboard-shell input::placeholder,
            .dark .dashboard-shell textarea::placeholder {
                color: #64748B;
            }
        </style>
    </head>
    <body class="min-h-screen bg-[#FBFBFB] font-sans text-[#112428] antialiased transition-colors duration-300 selection:bg-[#0E8A80] selection:text-white dark:bg-[#0B1215] dark:text-[#F1F5F9]">
        <div
            x-data="adminDashboard()"
            @keydown.window="handleGlobalKeydown($event)"
            class="dashboard-shell flex min-h-screen bg-[#FBFBFB] transition-colors duration-300 dark:bg-[#0B1215]"
        >
            {{-- Mobile Sidebar Backdrop --}}
            <div
                x-cloak
                x-show="mobileSidebarOpen"
                x-transition.opacity
                @click="mobileSidebarOpen = false"
                class="fixed inset-0 z-40 bg-[#112428]/40 backdrop-blur-xs lg:hidden"
            ></div>

            {{-- Left Sidebar --}}
            <aside
                :class="[
                    sidebarCollapsed ? 'lg:w-[76px]' : 'lg:w-[250px]',
                    mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
                ]"
                class="fixed inset-y-0 left-0 z-50 flex w-[250px] shrink-0 flex-col border-r border-[#E4E4E7] bg-[#FAFAFA] transition-all duration-200 lg:static"
            >
                {{-- Header Brand Sidebar --}}
                <div class="flex h-14 items-center justify-between border-b border-[#E4E4E7] px-4">
                    <button
                        type="button"
                        @click="selectMenu('Dashboard')"
                        class="group flex items-center gap-2.5 overflow-hidden text-left cursor-pointer"
                        aria-label="Kembali ke Dashboard"
                    >
                        <img
                            x-show="!sidebarCollapsed"
                            src="{{ asset('images/yudindo-logo.png') }}"
                            alt="Yudindo Elektrik"
                            class="h-8 w-auto object-contain transition-transform duration-300 group-hover:scale-105 dark:rounded-lg dark:bg-white/95 dark:px-2 dark:py-0.5"
                        >
                        <img
                            x-show="sidebarCollapsed"
                            x-cloak
                            src="{{ asset('images/favicon.png') }}"
                            alt="Yudindo Elektrik"
                            class="h-8 w-8 shrink-0 rounded-lg object-contain transition-transform duration-300 group-hover:scale-105"
                        >
                    </button>

                    <button
                        type="button"
                        @click="sidebarCollapsed = !sidebarCollapsed"
                        class="hidden h-7 w-7 items-center justify-center rounded-lg border border-[#E4E4E7] bg-white text-[#64748B] transition-colors hover:text-[#112428] lg:flex cursor-pointer"
                        :title="sidebarCollapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"
                    >
                        <svg class="h-3.5 w-3.5 transition-transform" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <button
                        type="button"
                        @click="mobileSidebarOpen = false"
                        class="flex h-7 w-7 items-center justify-center rounded-lg border border-[#E4E4E7] bg-white text-[#64748B] lg:hidden cursor-pointer"
                        aria-label="Tutup menu"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Quick Search Sidebar --}}
                <div x-show="!sidebarCollapsed" class="px-3 pt-3 pb-1">
                    <div class="relative flex items-center">
                        <svg class="pointer-events-none absolute left-3 h-3.5 w-3.5 text-[#64748B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            x-ref="sidebarSearchInput"
                            x-model="sidebarSearch"
                            type="text"
                            placeholder="Cari menu..."
                            class="w-full rounded-xl border border-[#E4E4E7] bg-white py-1.5 pl-8 pr-11 text-xs text-[#112428] placeholder-[#64748B] focus:border-[#0E8A80] focus:outline-none"
                        >
                        <span class="pointer-events-none absolute right-2 rounded border border-[#E4E4E7] bg-[#FAFAFA] px-1.5 py-0.5 text-[10px] font-medium text-[#64748B]">
                            ⌘K
                        </span>
                    </div>
                </div>

                {{-- Navigation Groups --}}
                <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-3">
                    {{-- MAIN NAVIGATION --}}
                    <div>
                        <p x-show="!sidebarCollapsed" class="mb-2 px-2 text-[10px] font-semibold tracking-wider text-[#64748B] uppercase">
                            Main Navigation
                        </p>
                        <ul class="space-y-1">
                            {{-- 1. Dashboard --}}
                            <li x-show="menuMatches('Dashboard')">
                                <button
                                    type="button"
                                    @click="selectMenu('Dashboard')"
                                    :class="activeMenu === 'Dashboard'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Dashboard' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    <span x-show="!sidebarCollapsed" class="truncate">Dashboard</span>
                                </button>
                            </li>

                            {{-- 2. Manajemen Produk + Tree-line Submenu --}}
                            <li x-show="menuMatches('Manajemen Produk') || menuMatches('Semua Produk') || menuMatches('Stok Menipis') || menuMatches('Bisa Nego 20%')">
                                <button
                                    type="button"
                                    @click="selectMenu('Manajemen Produk', 'all')"
                                    :class="activeMenu === 'Manajemen Produk'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <span class="flex items-center gap-2.5 overflow-hidden">
                                        <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Manajemen Produk' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                                        </svg>
                                        <span x-show="!sidebarCollapsed" class="truncate">Manajemen Produk</span>
                                    </span>
                                    <span x-show="!sidebarCollapsed" class="rounded-md bg-[#F4F4F5] px-1.5 py-0.5 text-[10px] font-semibold tabular-nums text-[#112428]" x-text="products.length"></span>
                                </button>

                                {{-- Tree-line submenu --}}
                                <div x-show="!sidebarCollapsed" class="relative ml-4 mt-1 space-y-0.5 border-l border-[#E4E4E7] pl-3">
                                    <button
                                        type="button"
                                        @click="selectMenu('Manajemen Produk', 'all')"
                                        :class="activeMenu === 'Manajemen Produk' && productFilterMode === 'all' ? 'text-[#112428] font-semibold bg-white/80' : 'text-[#64748B] hover:text-[#112428]'"
                                        class="relative flex w-full items-center justify-between rounded-lg px-2 py-1.5 text-[11px] transition-colors cursor-pointer"
                                    >
                                        <span class="absolute -left-3 top-1/2 h-px w-2.5 bg-[#E4E4E7]"></span>
                                        <span>Semua Produk</span>
                                        <span class="tabular-nums text-[10px] text-[#64748B]" x-text="products.length"></span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="selectMenu('Manajemen Produk', 'low_stock')"
                                        :class="activeMenu === 'Manajemen Produk' && productFilterMode === 'low_stock' ? 'text-[#112428] font-semibold bg-white/80' : 'text-[#64748B] hover:text-[#112428]'"
                                        class="relative flex w-full items-center justify-between rounded-lg px-2 py-1.5 text-[11px] transition-colors cursor-pointer"
                                    >
                                        <span class="absolute -left-3 top-1/2 h-px w-2.5 bg-[#E4E4E7]"></span>
                                        <span>Stok Menipis</span>
                                        <span class="rounded bg-[#F43F5E]/10 px-1.5 py-0.2 tabular-nums text-[10px] font-semibold text-[#F43F5E]" x-text="lowStockCount()"></span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="selectMenu('Manajemen Produk', 'negotiable')"
                                        :class="activeMenu === 'Manajemen Produk' && productFilterMode === 'negotiable' ? 'text-[#112428] font-semibold bg-white/80' : 'text-[#64748B] hover:text-[#112428]'"
                                        class="relative flex w-full items-center justify-between rounded-lg px-2 py-1.5 text-[11px] transition-colors cursor-pointer"
                                    >
                                        <span class="absolute -left-3 top-1/2 h-px w-2.5 bg-[#E4E4E7]"></span>
                                        <span>Bisa Nego 20%</span>
                                        <span class="rounded bg-[#0E8A80]/10 px-1.5 py-0.2 tabular-nums text-[10px] font-semibold text-[#0E8A80]" x-text="negotiableCount()"></span>
                                    </button>
                                </div>
                            </li>

                            {{-- 3. Kategori Produk --}}
                            <li x-show="menuMatches('Kategori Produk')">
                                <button
                                    type="button"
                                    @click="selectMenu('Kategori Produk')"
                                    :class="activeMenu === 'Kategori Produk'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Kategori Produk' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    <span x-show="!sidebarCollapsed" class="truncate">Kategori Produk</span>
                                </button>
                            </li>

                            {{-- 4. Brand / Merek --}}
                            <li x-show="menuMatches('Brand / Merek')">
                                <button
                                    type="button"
                                    @click="selectMenu('Brand / Merek')"
                                    :class="activeMenu === 'Brand / Merek'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Brand / Merek' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    <span x-show="!sidebarCollapsed" class="truncate">Brand / Merek</span>
                                </button>
                            </li>

                            {{-- 5. Manajemen Stok --}}
                            <li x-show="menuMatches('Manajemen Stok')">
                                <button
                                    type="button"
                                    @click="selectMenu('Manajemen Stok')"
                                    :class="activeMenu === 'Manajemen Stok'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <span class="flex items-center gap-2.5 overflow-hidden">
                                        <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Manajemen Stok' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                        </svg>
                                        <span x-show="!sidebarCollapsed" class="truncate">Manajemen Stok</span>
                                    </span>
                                    <span x-show="!sidebarCollapsed && lowStockCount() > 0" class="h-2 w-2 rounded-full bg-[#F43F5E]"></span>
                                </button>
                            </li>

                            {{-- 6. Pesanan --}}
                            <li x-show="menuMatches('Pesanan')">
                                <button
                                    type="button"
                                    @click="selectMenu('Pesanan')"
                                    :class="activeMenu === 'Pesanan'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <span class="flex items-center gap-2.5 overflow-hidden">
                                        <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Pesanan' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                        <span x-show="!sidebarCollapsed" class="truncate">Pesanan</span>
                                    </span>
                                    <span x-show="!sidebarCollapsed" class="rounded-md bg-[#0E8A80]/10 px-1.5 py-0.5 text-[10px] font-semibold tabular-nums text-[#0E8A80]" x-text="orders.length"></span>
                                </button>
                            </li>
                        </ul>
                    </div>

                    {{-- ANALYTICS & INSIGHTS --}}
                    <div>
                        <p x-show="!sidebarCollapsed" class="mb-2 px-2 text-[10px] font-semibold tracking-wider text-[#64748B] uppercase">
                            Analytics &amp; Insights
                        </p>
                        <ul class="space-y-1">
                            {{-- 7. Pelanggan --}}
                            <li x-show="menuMatches('Pelanggan')">
                                <button
                                    type="button"
                                    @click="selectMenu('Pelanggan')"
                                    :class="activeMenu === 'Pelanggan'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Pelanggan' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span x-show="!sidebarCollapsed" class="truncate">Pelanggan</span>
                                </button>
                            </li>

                            {{-- 8. Promo & Diskon --}}
                            <li x-show="menuMatches('Promo & Diskon')">
                                <button
                                    type="button"
                                    @click="selectMenu('Promo & Diskon')"
                                    :class="activeMenu === 'Promo & Diskon'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Promo & Diskon' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                    </svg>
                                    <span x-show="!sidebarCollapsed" class="truncate">Promo &amp; Diskon</span>
                                </button>
                            </li>

                            {{-- 9. Ulasan Produk --}}
                            <li x-show="menuMatches('Ulasan Produk')">
                                <button
                                    type="button"
                                    @click="selectMenu('Ulasan Produk')"
                                    :class="activeMenu === 'Ulasan Produk'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Ulasan Produk' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                    </svg>
                                    <span x-show="!sidebarCollapsed" class="truncate">Ulasan Produk</span>
                                </button>
                            </li>

                            {{-- 10. Laporan --}}
                            <li x-show="menuMatches('Laporan')">
                                <button
                                    type="button"
                                    @click="selectMenu('Laporan')"
                                    :class="activeMenu === 'Laporan'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Laporan' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                    <span x-show="!sidebarCollapsed" class="truncate">Laporan</span>
                                </button>
                            </li>
                        </ul>
                    </div>

                    {{-- SUPPORT & SYSTEM --}}
                    <div>
                        <p x-show="!sidebarCollapsed" class="mb-2 px-2 text-[10px] font-semibold tracking-wider text-[#64748B] uppercase">
                            Support &amp; System
                        </p>
                        <ul class="space-y-1">
                            {{-- 11. Pengaturan Toko --}}
                            <li x-show="menuMatches('Pengaturan Toko')">
                                <button
                                    type="button"
                                    @click="selectMenu('Pengaturan Toko')"
                                    :class="activeMenu === 'Pengaturan Toko'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Pengaturan Toko' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span x-show="!sidebarCollapsed" class="truncate">Pengaturan Toko</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </nav>

                {{-- Admin Profile Card --}}
                <div class="border-t border-[#E4E4E7] p-3">
                    <div class="flex items-center gap-2.5 rounded-xl border border-[#E4E4E7] bg-white p-2.5 transition-colors">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0E8A80] text-xs font-bold text-white">
                            {{ strtoupper(substr(session('yudindo.admin.name', 'Y'), 0, 2)) }}
                        </div>
                        <div x-show="!sidebarCollapsed" class="min-w-0 flex-1">
                            <p class="truncate text-xs font-semibold text-[#112428]">{{ session('yudindo.admin.name', 'Admin Yudindo') }}</p>
                            <p class="truncate text-[11px] text-[#64748B]">{{ session('yudindo.admin.email', 'admin@yudindo.id') }}</p>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Main Content Area --}}
            <div class="flex min-w-0 flex-1 flex-col">
                {{-- Top Breadcrumb Bar --}}
                <header class="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-[#E4E4E7] bg-white px-4 sm:px-6">
                    <div class="flex items-center gap-2.5">
                        <button
                            type="button"
                            @click="mobileSidebarOpen = true"
                            class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#E4E4E7] text-[#112428] lg:hidden cursor-pointer"
                            aria-label="Buka menu"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <svg class="h-4 w-4 text-[#64748B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <div class="flex items-center gap-1.5 text-xs">
                            <span class="text-[#64748B]">Overview</span>
                            <span class="text-[#CBD5E1]">/</span>
                            <span class="font-semibold text-[#112428]" x-text="activeMenu"></span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        {{-- Dark / Light Mode Toggle --}}
                        <button
                            type="button"
                            @click="toggleTheme()"
                            class="flex h-8 items-center gap-1.5 rounded-xl border border-[#E4E4E7] bg-white px-2.5 text-xs font-medium text-[#64748B] transition-all duration-200 hover:border-[#0E8A80]/40 hover:text-[#112428] cursor-pointer"
                            :aria-label="isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                            :title="isDark ? 'Mode Terang' : 'Mode Gelap'"
                        >
                            <svg x-show="!isDark" class="h-3.5 w-3.5 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                            </svg>
                            <svg x-show="isDark" x-cloak class="h-3.5 w-3.5 text-amber-400 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="4" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
                            </svg>
                            <span class="hidden sm:inline" x-text="isDark ? 'Terang' : 'Gelap'"></span>
                        </button>

                        {{-- Notification Bell --}}
                        <div class="relative">
                            <button
                                type="button"
                                @click="notificationsOpen = !notificationsOpen"
                                class="relative flex h-8 w-8 items-center justify-center rounded-xl border border-[#E4E4E7] bg-white text-[#64748B] transition-colors hover:text-[#112428] cursor-pointer"
                                aria-label="Notifikasi"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-[#0E8A80] ring-2 ring-white"></span>
                            </button>

                            <div
                                x-cloak
                                x-show="notificationsOpen"
                                @click.outside="notificationsOpen = false"
                                x-transition
                                class="absolute right-0 mt-2 w-80 rounded-2xl border border-[#E4E4E7] bg-white p-3 shadow-lg"
                            >
                                <div class="mb-2 flex items-center justify-between px-1">
                                    <span class="text-xs font-semibold text-[#112428]">Notifikasi Gerai Pedungan</span>
                                    <span class="rounded-full bg-[#0E8A80]/10 px-2 py-0.5 text-[10px] font-semibold text-[#0E8A80]">Live</span>
                                </div>
                                <div class="space-y-2">
                                    <template x-for="item in activities.slice(0, 3)" :key="item.id">
                                        <div class="rounded-xl bg-[#FAFAFA] p-2.5 text-xs">
                                            <div class="flex items-center justify-between">
                                                <span class="font-semibold text-[#112428]" x-text="item.title"></span>
                                                <span class="text-[10px] text-[#64748B]" x-text="item.time"></span>
                                            </div>
                                            <p class="mt-0.5 text-[11px] text-[#64748B]" x-text="item.detail"></p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Quick Settings --}}
                        <button
                            type="button"
                            @click="selectMenu('Pengaturan Toko')"
                            class="flex h-8 w-8 items-center justify-center rounded-xl border border-[#E4E4E7] bg-white text-[#64748B] transition-colors hover:text-[#112428] cursor-pointer"
                            title="Pengaturan Toko"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>

                        {{-- Logout --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="flex h-8 items-center gap-1.5 rounded-xl border border-[#E4E4E7] bg-white px-2.5 text-xs font-semibold text-[#B23A12] transition-all duration-200 hover:border-[#B23A12]/40 hover:bg-[#FDF1EC] dark:hover:bg-[#B23A12]/15 cursor-pointer"
                                title="Keluar ke halaman login"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span class="hidden sm:inline">Logout</span>
                            </button>
                        </form>
                    </div>
                </header>

                {{-- ====================================================== --}}
                {{-- MODULE 1: DASHBOARD                                    --}}
                {{-- ====================================================== --}}
                <main
                    x-show="activeMenu === 'Dashboard'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="flex-1"
                >
                    {{-- Greeting Header --}}
                    <div class="dash-rise flex flex-col justify-between gap-4 px-6 pt-6 pb-5 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]">Selamat datang, {{ session('yudindo.admin.name', 'Admin Yudindo') }} 👋</h1>
                            <p class="mt-1 text-xs text-[#64748B]">
                                Berikut ringkasan performa penjualan unit elektronik, deal negosiasi AI, dan stok gerai Pedungan.
                            </p>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <select
                                x-model="dashboardPeriod"
                                class="rounded-xl border border-[#E4E4E7] bg-white px-3 py-2 text-xs font-medium text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                            >
                                <option value="Minggu ini">Minggu ini</option>
                                <option value="Bulan ini">Bulan ini</option>
                                <option value="Hari ini">Hari ini</option>
                            </select>

                            <button
                                type="button"
                                @click="openProductModal()"
                                class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80] cursor-pointer"
                            >
                                + Tambah Produk
                            </button>
                        </div>
                    </div>

                    {{-- Asymmetric Main Grid --}}
                    <div class="grid grid-cols-1 gap-5 px-6 pb-8 xl:grid-cols-12">
                        {{-- Left-Center Column --}}
                        <div class="space-y-5 xl:col-span-8">
                            {{-- 3 KPI Cards with Mini Sparkline SVG --}}
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                {{-- KPI 1: Pesanan Aktif --}}
                                <div class="dash-rise dash-card-hover flex items-center justify-between rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]" style="animation-delay: 60ms">
                                    <div>
                                        <p class="text-xs font-medium text-[#64748B]">Pesanan Aktif</p>
                                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#112428]" x-text="currentPeriodMetrics().activeOrders"></p>
                                        <p class="mt-1.5 text-[11px] font-semibold text-[#0E8A80]" x-text="currentPeriodMetrics().activeOrdersDelta"></p>
                                    </div>
                                    <svg class="h-12 w-20 shrink-0" viewBox="0 0 88 48" fill="none">
                                        <defs>
                                            <linearGradient id="sparkTeal1" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0%" stop-color="#0E8A80" stop-opacity="0.22" />
                                                <stop offset="100%" stop-color="#0E8A80" stop-opacity="0" />
                                            </linearGradient>
                                        </defs>
                                        <path d="M2 38 C14 34, 20 22, 32 25 C44 28, 52 14, 64 16 C74 18, 80 8, 86 6 L86 46 L2 46 Z" fill="url(#sparkTeal1)" />
                                        <path d="M2 38 C14 34, 20 22, 32 25 C44 28, 52 14, 64 16 C74 18, 80 8, 86 6" stroke="#0E8A80" stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                </div>

                                {{-- KPI 2: Pendapatan Minggu Ini --}}
                                <div class="dash-rise dash-card-hover flex items-center justify-between rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]" style="animation-delay: 120ms">
                                    <div>
                                        <p class="text-xs font-medium text-[#64748B]" x-text="dashboardPeriod === 'Bulan ini' ? 'Pendapatan Bulan Ini' : (dashboardPeriod === 'Hari ini' ? 'Pendapatan Hari Ini' : 'Pendapatan Minggu Ini')"></p>
                                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#112428]" x-text="currentPeriodMetrics().revenue"></p>
                                        <p class="mt-1.5 text-[11px] font-semibold text-[#0E8A80]" x-text="currentPeriodMetrics().revenueDelta"></p>
                                    </div>
                                    <svg class="h-12 w-20 shrink-0" viewBox="0 0 88 48" fill="none">
                                        <defs>
                                            <linearGradient id="sparkTeal2" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0%" stop-color="#0E8A80" stop-opacity="0.22" />
                                                <stop offset="100%" stop-color="#0E8A80" stop-opacity="0" />
                                            </linearGradient>
                                        </defs>
                                        <path d="M2 40 C16 36, 22 30, 34 26 C46 22, 54 24, 66 14 C74 8, 80 10, 86 5 L86 46 L2 46 Z" fill="url(#sparkTeal2)" />
                                        <path d="M2 40 C16 36, 22 30, 34 26 C46 22, 54 24, 66 14 C74 8, 80 10, 86 5" stroke="#0E8A80" stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                </div>

                                {{-- KPI 3: Konversi Nego AI (<=20%) --}}
                                <div class="flex items-center justify-between rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                                    <div>
                                        <p class="text-xs font-medium text-[#64748B]" x-text="'Konversi Nego AI (≤' + settings.maxNego + '%)'"></p>
                                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#112428]" x-text="currentPeriodMetrics().conversion"></p>
                                        <p class="mt-1.5 text-[11px] font-semibold text-[#F43F5E]" x-text="currentPeriodMetrics().conversionDelta"></p>
                                    </div>
                                    <svg class="h-12 w-20 shrink-0" viewBox="0 0 88 48" fill="none">
                                        <defs>
                                            <linearGradient id="sparkRose" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0%" stop-color="#F43F5E" stop-opacity="0.2" />
                                                <stop offset="100%" stop-color="#F43F5E" stop-opacity="0" />
                                            </linearGradient>
                                        </defs>
                                        <path d="M2 14 C14 16, 24 22, 34 18 C46 14, 56 28, 68 30 C76 32, 82 36, 86 38 L86 46 L2 46 Z" fill="url(#sparkRose)" />
                                        <path d="M2 14 C14 16, 24 22, 34 18 C46 14, 56 28, 68 30 C76 32, 82 36, 86 38" stroke="#F43F5E" stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                </div>
                            </div>

                            {{-- Middle Card: Tren Volume Penjualan --}}
                            <div class="rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <h2 class="text-sm font-semibold text-[#112428]">Tren Volume Penjualan</h2>
                                        <div class="mt-2 flex items-baseline gap-2.5">
                                            <span class="text-3xl font-extrabold tracking-tight tabular-nums text-[#112428]" x-text="currentPeriodMetrics().totalUnits + ' Unit'"></span>
                                            <span class="text-xs font-semibold text-[#0E8A80]" x-text="currentPeriodMetrics().unitsDelta"></span>
                                        </div>
                                    </div>

                                    <select
                                        x-model="dashboardPeriod"
                                        class="rounded-full border border-[#E4E4E7] bg-[#FAFAFA] px-3 py-1.5 text-xs font-medium text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                                    >
                                        <option value="Minggu ini">Minggu ini</option>
                                        <option value="Bulan ini">Bulan ini</option>
                                        <option value="Hari ini">Hari ini</option>
                                    </select>
                                </div>

                                {{-- Interactive Vertical Rounded Bar Chart --}}
                                <div class="relative mt-8 pt-8">
                                    {{-- Dashed Horizontal Gridlines --}}
                                    <div class="pointer-events-none absolute inset-x-0 top-8 bottom-7 flex flex-col justify-between">
                                        <div class="border-b border-dashed border-[#E4E4E7]"></div>
                                        <div class="border-b border-dashed border-[#E4E4E7]"></div>
                                        <div class="border-b border-dashed border-[#E4E4E7]"></div>
                                        <div class="border-b border-dashed border-[#E4E4E7]"></div>
                                    </div>

                                    <div class="relative grid h-52 grid-cols-7 items-end gap-2.5 sm:gap-4">
                                        <template x-for="bar in currentChartData()" :key="bar.day">
                                            <div
                                                @mouseenter="hoveredChartDay = bar.day"
                                                @mouseleave="hoveredChartDay = null"
                                                @click="selectedChartDay = bar.day"
                                                class="group relative flex h-full flex-col items-center justify-end cursor-pointer"
                                            >
                                                {{-- Dark Floating Tooltip Pill --}}
                                                <div
                                                    x-show="(hoveredChartDay ?? selectedChartDay) === bar.day"
                                                    x-transition.opacity.duration.150ms
                                                    class="absolute -top-8 z-10 whitespace-nowrap rounded-lg bg-[#112428] px-2.5 py-1 text-[11px] font-semibold tabular-nums text-white shadow-md"
                                                    x-text="bar.day + ' : ' + bar.units + ' Unit'"
                                                ></div>

                                                {{-- Bar Track --}}
                                                <div class="relative flex h-44 w-full items-end justify-center">
                                                    <div
                                                        :style="'height: ' + Math.max(14, Math.round((bar.units / maxChartUnits()) * 100)) + '%'"
                                                        :class="(hoveredChartDay ?? selectedChartDay) === bar.day
                                                            ? 'bg-[#112428]'
                                                            : 'bg-[#F1F1F2] group-hover:bg-[#E2E8F0]'"
                                                        class="relative w-full max-w-[44px] rounded-t-xl transition-all duration-200"
                                                    >
                                                        {{-- White indicator dot with dark border --}}
                                                        <span
                                                            x-show="(hoveredChartDay ?? selectedChartDay) === bar.day"
                                                            class="absolute -top-1.5 left-1/2 h-3 w-3 -translate-x-1/2 rounded-full border-2 border-[#112428] bg-white"
                                                        ></span>
                                                    </div>
                                                </div>

                                                {{-- Day Label --}}
                                                <span
                                                    :class="(hoveredChartDay ?? selectedChartDay) === bar.day ? 'font-bold text-[#112428]' : 'font-medium text-[#64748B]'"
                                                    class="mt-2.5 text-[11px]"
                                                    x-text="bar.day"
                                                ></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Right Column: Update Terbaru --}}
                        <div class="xl:col-span-4">
                            <div class="flex h-full flex-col rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-sm font-semibold text-[#112428]">Update Terbaru</h2>
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FAFAFA] text-[#64748B]">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    </span>
                                </div>

                                {{-- 3 Time Filter Tabs --}}
                                <div class="mt-3 grid grid-cols-3 gap-1.5 rounded-xl bg-[#F4F4F5] p-1">
                                    <template x-for="tab in ['Hari Ini', 'Kemarin', 'Minggu Ini']" :key="tab">
                                        <button
                                            type="button"
                                            @click="activityTab = tab"
                                            :class="activityTab === tab ? 'bg-[#112428] text-white font-semibold' : 'text-[#64748B] hover:text-[#112428]'"
                                            class="rounded-lg py-1.5 text-xs transition-colors cursor-pointer"
                                            x-text="tab"
                                        ></button>
                                    </template>
                                </div>

                                {{-- Activity Search --}}
                                <div class="mt-3">
                                    <input
                                        x-model="activitySearch"
                                        type="text"
                                        placeholder="Cari aktivitas..."
                                        class="w-full rounded-xl border border-[#E4E4E7] bg-[#FAFAFA] px-3 py-2 text-xs text-[#112428] placeholder-[#64748B] focus:border-[#0E8A80] focus:outline-none"
                                    >
                                    <p class="mt-2 text-[11px] font-medium text-[#64748B]">
                                        <span class="tabular-nums font-semibold text-[#112428]" x-text="filteredActivities().length"></span>
                                        <span x-text="activityTab === 'Hari Ini' ? ' aktivitas baru hari ini' : (activityTab === 'Kemarin' ? ' aktivitas kemarin' : ' aktivitas minggu ini')"></span>
                                    </p>
                                </div>

                                {{-- Vertical Timeline --}}
                                <div class="mt-4 max-h-[360px] flex-1 space-y-4 overflow-y-auto pr-1">
                                    <template x-for="item in filteredActivities()" :key="item.id">
                                        <div class="flex items-start gap-3">
                                            <span
                                                :class="item.tone === 'teal'
                                                    ? 'bg-[#0E8A80]/10 text-[#0E8A80]'
                                                    : (item.tone === 'rose' ? 'bg-[#F43F5E]/10 text-[#F43F5E]' : 'bg-[#112428]/8 text-[#112428]')"
                                                class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[11px] font-bold"
                                                x-text="item.badge"
                                            ></span>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center justify-between gap-2">
                                                    <p class="truncate text-xs font-semibold text-[#112428]" x-text="item.title"></p>
                                                    <span class="shrink-0 text-[10px] tabular-nums text-[#64748B]" x-text="item.time"></span>
                                                </div>
                                                <p class="mt-0.5 text-[11px] leading-relaxed text-[#64748B]" x-text="item.detail"></p>
                                            </div>
                                        </div>
                                    </template>
                                    <div x-show="filteredActivities().length === 0" class="py-8 text-center text-xs text-[#64748B]">
                                        Tidak ada aktivitas yang cocok.
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Full-Width Row: Monitoring Pesanan & Nego --}}
                        <div class="xl:col-span-12">
                            <div class="rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                                    <div>
                                        <h2 class="text-base font-bold text-[#112428]">Monitoring Pesanan &amp; Nego</h2>
                                        <p class="text-xs text-[#64748B]">Pantau status negosiasi AI, pengiriman unit, dan jadwal teknisi Pedungan.</p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <input
                                            x-model="orderSearch"
                                            type="text"
                                            placeholder="Cari pesanan..."
                                            class="w-48 rounded-xl border border-[#E4E4E7] bg-[#FAFAFA] px-3 py-1.5 text-xs text-[#112428] placeholder-[#64748B] focus:border-[#0E8A80] focus:outline-none"
                                        >

                                        <select
                                            x-model="orderStatusFilter"
                                            class="rounded-xl border border-[#E4E4E7] bg-white px-3 py-1.5 text-xs font-medium text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                                        >
                                            <option value="all">Filter: Semua Status</option>
                                            <option value="In Review">In Review</option>
                                            <option value="Nego -18%">Nego -18%</option>
                                            <option value="Proses Instalasi">Proses Instalasi</option>
                                            <option value="Terkirim">Terkirim</option>
                                        </select>

                                        <button
                                            type="button"
                                            @click="selectMenu('Pesanan')"
                                            class="flex h-8 w-8 items-center justify-center rounded-xl border border-[#E4E4E7] bg-white text-[#64748B] hover:text-[#112428] cursor-pointer"
                                            title="Kelola semua pesanan"
                                        >
                                            ⋮
                                        </button>
                                    </div>
                                </div>

                                <div class="mt-4 overflow-x-auto">
                                    <table class="w-full min-w-[820px] border-collapse text-left text-xs">
                                        <thead>
                                            <tr class="border-y border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#64748B]">
                                                <th class="w-10 px-3 py-3">
                                                    <input type="checkbox" @change="toggleAllOrders($event.target.checked)" class="rounded border-[#E4E4E7] accent-[#112428]">
                                                </th>
                                                <th class="px-3 py-3 cursor-pointer hover:text-[#112428]" @click="sortOrdersBy('id')">ID Pesanan ⇅</th>
                                                <th class="px-3 py-3 cursor-pointer hover:text-[#112428]" @click="sortOrdersBy('product')">Produk &amp; Pelanggan ⇅</th>
                                                <th class="px-3 py-3 cursor-pointer hover:text-[#112428]" @click="sortOrdersBy('priority')">Prioritas / Nego ⇅</th>
                                                <th class="px-3 py-3 cursor-pointer hover:text-[#112428]" @click="sortOrdersBy('pic')">PIC / Teknisi ⇅</th>
                                                <th class="px-3 py-3 cursor-pointer hover:text-[#112428]" @click="sortOrdersBy('status')">Status ⇅</th>
                                                <th class="px-3 py-3 cursor-pointer hover:text-[#112428]" @click="sortOrdersBy('date')">Tanggal ⇅</th>
                                                <th class="px-3 py-3 cursor-pointer hover:text-[#112428]" @click="sortOrdersBy('deadline')">Batas Kirim ⇅</th>
                                                <th class="w-12 px-3 py-3 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#E4E4E7]">
                                            <template x-for="order in filteredOrders()" :key="order.id">
                                                <tr class="transition-colors hover:bg-[#FAFAFA]">
                                                    <td class="px-3 py-3.5">
                                                        <input type="checkbox" x-model="selectedOrderIds" :value="order.id" class="rounded border-[#E4E4E7] accent-[#112428]">
                                                    </td>
                                                    <td class="px-3 py-3.5 font-semibold tabular-nums text-[#112428]" x-text="order.id"></td>
                                                    <td class="px-3 py-3.5">
                                                        <p class="font-semibold text-[#112428]" x-text="order.product"></p>
                                                        <p class="text-[11px] text-[#64748B]" x-text="order.customer + ' • ' + formatRupiah(order.total)"></p>
                                                    </td>
                                                    <td class="px-3 py-3.5">
                                                        <span class="inline-flex items-center gap-1.5 font-medium" :class="priorityClass(order.priority)">
                                                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="currentColor">
                                                                <rect x="1" y="10" width="3" height="5" rx="0.75" />
                                                                <rect x="6" y="6" width="3" height="9" rx="0.75" :opacity="order.priority === 'Normal' ? 0.25 : 1" />
                                                                <rect x="11" y="2" width="3" height="13" rx="0.75" :opacity="order.priority === 'Tinggi' ? 1 : 0.25" />
                                                            </svg>
                                                            <span x-text="order.priority"></span>
                                                        </span>
                                                    </td>
                                                    <td class="px-3 py-3.5 text-[#112428]" x-text="order.pic"></td>
                                                    <td class="px-3 py-3.5">
                                                        <span
                                                            :class="orderStatusBadge(order.status)"
                                                            class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold"
                                                            x-text="order.status"
                                                        ></span>
                                                    </td>
                                                    <td class="px-3 py-3.5 tabular-nums text-[#64748B]" x-text="order.date"></td>
                                                    <td class="px-3 py-3.5 tabular-nums text-[#112428]" x-text="order.deadline"></td>
                                                    <td class="px-3 py-3.5 text-right">
                                                        <select
                                                            :value="order.status"
                                                            @change="updateOrderStatus(order.id, $event.target.value)"
                                                            class="rounded-lg border border-[#E4E4E7] bg-white px-2 py-1 text-[11px] font-medium text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                                                            aria-label="Ubah status pesanan"
                                                        >
                                                            <option value="In Review">In Review</option>
                                                            <option value="Nego -18%">Nego -18%</option>
                                                            <option value="Proses Instalasi">Proses Instalasi</option>
                                                            <option value="Terkirim">Terkirim</option>
                                                            <option value="Dibatalkan">Dibatalkan</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 2: MANAJEMEN PRODUK                             --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Manajemen Produk'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]">Manajemen Produk</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Kelola katalog unit elektronik Yudindo Elektrik, status stok, dan opsi negosiasi AI maksimal <span class="font-semibold text-[#112428]" x-text="settings.maxNego + '%'"></span>.</p>
                        </div>
                        <button type="button" @click="openProductModal()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">
                            + Tambah Produk
                        </button>
                    </div>

                    <div class="mt-5 rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-1.5 rounded-xl bg-[#F4F4F5] p-1">
                                <button type="button" @click="productFilterMode = 'all'" :class="productFilterMode === 'all' ? 'bg-[#112428] text-white' : 'text-[#64748B]'" class="rounded-lg px-3 py-1.5 text-xs font-semibold cursor-pointer">Semua Produk</button>
                                <button type="button" @click="productFilterMode = 'low_stock'" :class="productFilterMode === 'low_stock' ? 'bg-[#112428] text-white' : 'text-[#64748B]'" class="rounded-lg px-3 py-1.5 text-xs font-semibold cursor-pointer">Stok Menipis (≤5)</button>
                                <button type="button" @click="productFilterMode = 'negotiable'" :class="productFilterMode === 'negotiable' ? 'bg-[#112428] text-white' : 'text-[#64748B]'" class="rounded-lg px-3 py-1.5 text-xs font-semibold cursor-pointer">Bisa Nego 20%</button>
                            </div>
                            <input x-model="productSearch" type="text" placeholder="Cari SKU, nama produk, brand..." class="w-full rounded-xl border border-[#E4E4E7] bg-[#FAFAFA] px-3 py-2 text-xs sm:w-64 focus:border-[#0E8A80] focus:outline-none">
                        </div>

                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full min-w-[760px] text-left text-xs">
                                <thead>
                                    <tr class="border-y border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#64748B]">
                                        <th class="px-3 py-3">SKU</th>
                                        <th class="px-3 py-3">Produk</th>
                                        <th class="px-3 py-3">Kategori</th>
                                        <th class="px-3 py-3">Brand</th>
                                        <th class="px-3 py-3">Harga</th>
                                        <th class="px-3 py-3">Stok Pedungan</th>
                                        <th class="px-3 py-3">Bisa Nego 20%</th>
                                        <th class="px-3 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E4E4E7]">
                                    <template x-for="product in filteredProducts()" :key="product.id">
                                        <tr class="hover:bg-[#FAFAFA]">
                                            <td class="px-3 py-3 font-mono text-[11px] text-[#64748B]" x-text="product.sku"></td>
                                            <td class="px-3 py-3 font-semibold text-[#112428]" x-text="product.name"></td>
                                            <td class="px-3 py-3 text-[#64748B]" x-text="product.category"></td>
                                            <td class="px-3 py-3 text-[#112428]" x-text="product.brand"></td>
                                            <td class="px-3 py-3 font-semibold tabular-nums text-[#112428]" x-text="formatRupiah(product.price)"></td>
                                            <td class="px-3 py-3">
                                                <span :class="product.stock <= 5 ? 'bg-[#F43F5E]/10 text-[#F43F5E]' : 'bg-[#0E8A80]/10 text-[#0E8A80]'" class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold tabular-nums" x-text="product.stock + ' unit'"></span>
                                            </td>
                                            <td class="px-3 py-3">
                                                <button
                                                    type="button"
                                                    @click="toggleProductNegotiable(product.id)"
                                                    :class="product.negotiable ? 'bg-[#0E8A80] text-white' : 'bg-[#E4E4E7] text-[#64748B]'"
                                                    class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold transition-colors cursor-pointer"
                                                    x-text="product.negotiable ? 'Aktif (≤20%)' : 'Nonaktif'"
                                                ></button>
                                            </td>
                                            <td class="px-3 py-3 text-right space-x-1.5">
                                                <button type="button" @click="openProductModal(product)" class="rounded-lg border border-[#E4E4E7] px-2.5 py-1 text-[11px] font-medium text-[#112428] hover:bg-[#FAFAFA] cursor-pointer">Edit</button>
                                                <button type="button" @click="deleteProduct(product.id)" class="rounded-lg border border-[#F43F5E]/30 px-2.5 py-1 text-[11px] font-medium text-[#F43F5E] hover:bg-[#F43F5E]/10 cursor-pointer">Hapus</button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 3: KATEGORI PRODUK                              --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Kategori Produk'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]">Kategori Produk</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Atur pengelompokan unit elektronik untuk etalase Yudindo Elektrik.</p>
                        </div>
                        <button type="button" @click="openCategoryModal()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">
                            + Tambah Kategori
                        </button>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <template x-for="cat in categories" :key="cat.id">
                            <div class="flex flex-col justify-between rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="rounded-lg bg-[#0E8A80]/10 px-2.5 py-1 text-[11px] font-semibold tabular-nums text-[#0E8A80]" x-text="countProductsByCategory(cat.name) + ' Produk'"></span>
                                        <div class="space-x-1">
                                            <button type="button" @click="openCategoryModal(cat)" class="text-[11px] font-medium text-[#64748B] hover:text-[#112428] cursor-pointer">Edit</button>
                                            <button type="button" @click="deleteCategory(cat.id)" class="text-[11px] font-medium text-[#F43F5E] cursor-pointer">Hapus</button>
                                        </div>
                                    </div>
                                    <h3 class="mt-3 text-base font-bold text-[#112428]" x-text="cat.name"></h3>
                                    <p class="mt-1 text-xs text-[#64748B]" x-text="cat.description"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 4: BRAND / MEREK                                --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Brand / Merek'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]">Brand / Merek</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Daftar mitra merek elektronik resmi bergaransi di gerai Pedungan.</p>
                        </div>
                        <button type="button" @click="openBrandModal()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">
                            + Tambah Brand
                        </button>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <template x-for="brand in brands" :key="brand.id">
                            <div class="rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                                <div class="flex items-center justify-between">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#112428] text-xs font-bold text-white" x-text="brand.name.slice(0, 2).toUpperCase()"></span>
                                    <div class="space-x-1.5">
                                        <button type="button" @click="openBrandModal(brand)" class="text-[11px] font-medium text-[#64748B] hover:text-[#112428] cursor-pointer">Edit</button>
                                        <button type="button" @click="deleteBrand(brand.id)" class="text-[11px] font-medium text-[#F43F5E] cursor-pointer">Hapus</button>
                                    </div>
                                </div>
                                <h3 class="mt-3 text-sm font-bold text-[#112428]" x-text="brand.name"></h3>
                                <p class="mt-0.5 text-[11px] text-[#64748B]" x-text="brand.warranty"></p>
                                <p class="mt-3 text-xs font-semibold tabular-nums text-[#0E8A80]" x-text="countProductsByBrand(brand.name) + ' unit terdaftar'"></p>
                            </div>
                        </template>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 5: MANAJEMEN STOK                               --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Manajemen Stok'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]">Manajemen Stok Gerai Pedungan</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Pantau ketersediaan unit dan lakukan restok cepat untuk barang menipis.</p>
                        </div>
                        <span class="rounded-xl border border-[#E4E4E7] bg-white px-3 py-2 text-xs font-semibold tabular-nums text-[#112428]">
                            Total Unit Tersedia: <span class="text-[#0E8A80]" x-text="totalStockUnits()"></span>
                        </span>
                    </div>

                    <div class="mt-5 rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[680px] text-left text-xs">
                                <thead>
                                    <tr class="border-y border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#64748B]">
                                        <th class="px-3 py-3">SKU</th>
                                        <th class="px-3 py-3">Nama Produk</th>
                                        <th class="px-3 py-3">Kategori</th>
                                        <th class="px-3 py-3">Stok Saat Ini</th>
                                        <th class="px-3 py-3">Status</th>
                                        <th class="px-3 py-3 text-right">Penyesuaian Cepat</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E4E4E7]">
                                    <template x-for="product in products" :key="product.id">
                                        <tr class="hover:bg-[#FAFAFA]">
                                            <td class="px-3 py-3 font-mono text-[11px] text-[#64748B]" x-text="product.sku"></td>
                                            <td class="px-3 py-3 font-semibold text-[#112428]" x-text="product.name"></td>
                                            <td class="px-3 py-3 text-[#64748B]" x-text="product.category"></td>
                                            <td class="px-3 py-3 font-bold tabular-nums text-[#112428]" x-text="product.stock + ' unit'"></td>
                                            <td class="px-3 py-3">
                                                <span :class="product.stock <= 5 ? 'bg-[#F43F5E]/10 text-[#F43F5E]' : 'bg-[#0E8A80]/10 text-[#0E8A80]'" class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold" x-text="product.stock <= 5 ? 'Stok Menipis' : 'Aman'"></span>
                                            </td>
                                            <td class="px-3 py-3 text-right space-x-1.5">
                                                <button type="button" @click="adjustStock(product.id, -1)" class="rounded-lg border border-[#E4E4E7] px-2.5 py-1 text-[11px] font-semibold text-[#112428] hover:bg-[#FAFAFA] cursor-pointer">-1</button>
                                                <button type="button" @click="adjustStock(product.id, 5)" class="rounded-lg bg-[#0E8A80] px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-[#112428] cursor-pointer">+ Restok (+5)</button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 6: PESANAN                                      --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Pesanan'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]">Pesanan &amp; Jadwal Teknisi</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Kelola seluruh pesanan masuk, deal negosiasi, dan status pengiriman Denpasar.</p>
                        </div>
                        <button type="button" @click="openOrderModal()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">
                            + Tambah Pesanan Manual
                        </button>
                    </div>

                    <div class="mt-5 rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[780px] text-left text-xs">
                                <thead>
                                    <tr class="border-y border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#64748B]">
                                        <th class="px-3 py-3">ID</th>
                                        <th class="px-3 py-3">Produk &amp; Pelanggan</th>
                                        <th class="px-3 py-3">Total</th>
                                        <th class="px-3 py-3">PIC / Teknisi</th>
                                        <th class="px-3 py-3">Status</th>
                                        <th class="px-3 py-3">Batas Kirim</th>
                                        <th class="px-3 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E4E4E7]">
                                    <template x-for="order in orders" :key="order.id">
                                        <tr class="hover:bg-[#FAFAFA]">
                                            <td class="px-3 py-3 font-semibold tabular-nums text-[#112428]" x-text="order.id"></td>
                                            <td class="px-3 py-3">
                                                <p class="font-semibold text-[#112428]" x-text="order.product"></p>
                                                <p class="text-[11px] text-[#64748B]" x-text="order.customer"></p>
                                            </td>
                                            <td class="px-3 py-3 font-semibold tabular-nums text-[#112428]" x-text="formatRupiah(order.total)"></td>
                                            <td class="px-3 py-3 text-[#64748B]" x-text="order.pic"></td>
                                            <td class="px-3 py-3">
                                                <select :value="order.status" @change="updateOrderStatus(order.id, $event.target.value)" class="rounded-lg border border-[#E4E4E7] bg-white px-2 py-1 text-[11px] font-semibold text-[#112428] cursor-pointer">
                                                    <option value="In Review">In Review</option>
                                                    <option value="Nego -18%">Nego -18%</option>
                                                    <option value="Proses Instalasi">Proses Instalasi</option>
                                                    <option value="Terkirim">Terkirim</option>
                                                    <option value="Dibatalkan">Dibatalkan</option>
                                                </select>
                                            </td>
                                            <td class="px-3 py-3 tabular-nums text-[#64748B]" x-text="order.deadline"></td>
                                            <td class="px-3 py-3 text-right">
                                                <button type="button" @click="deleteOrder(order.id)" class="text-[11px] font-medium text-[#F43F5E] cursor-pointer">Hapus</button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 7: PELANGGAN                                    --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Pelanggan'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]">Data Pelanggan Denpasar</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Riwayat transaksi dan kontak pelanggan aktif Yudindo Elektrik.</p>
                        </div>
                        <button type="button" @click="openCustomerModal()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">
                            + Tambah Pelanggan
                        </button>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <template x-for="cust in customers" :key="cust.id">
                            <div class="rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-[#112428]" x-text="cust.name"></h3>
                                        <p class="mt-0.5 text-[11px] text-[#64748B]" x-text="cust.area + ' • ' + cust.phone"></p>
                                    </div>
                                    <span class="rounded-full bg-[#0E8A80]/10 px-2.5 py-0.5 text-[11px] font-semibold tabular-nums text-[#0E8A80]" x-text="cust.ordersCount + ' order'"></span>
                                </div>
                                <div class="mt-4 border-t border-[#E4E4E7] pt-3">
                                    <p class="text-[11px] text-[#64748B]">Total Belanja</p>
                                    <p class="text-sm font-bold tabular-nums text-[#112428]" x-text="formatRupiah(cust.totalSpent)"></p>
                                    <p class="mt-1 text-[11px] text-[#64748B]">Terakhir: <span class="text-[#112428]" x-text="cust.lastProduct"></span></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 8: PROMO & DISKON                               --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Promo & Diskon'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6 space-y-5">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]">Promo &amp; Diskon</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Kelola kode voucher dan batas maksimal negosiasi AI Advisor.</p>
                        </div>
                        <button type="button" @click="openPromoModal()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">
                            + Tambah Voucher
                        </button>
                    </div>

                    {{-- AI Nego Limit Card --}}
                    <div class="rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div>
                                <h2 class="text-sm font-bold text-[#112428]">Aturan Negosiasi AI Advisor</h2>
                                <p class="mt-0.5 text-xs text-[#64748B]">Batas potongan harga maksimal yang diizinkan saat pelanggan bernegosiasi.</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <input type="range" min="5" max="30" x-model.number="settings.maxNego" @change="saveSettings('Batas nego AI diperbarui ke ' + settings.maxNego + '%')" class="accent-[#0E8A80] cursor-pointer">
                                <span class="rounded-xl bg-[#112428] px-3 py-1.5 text-xs font-bold tabular-nums text-white" x-text="'Maks ' + settings.maxNego + '%'"></span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <template x-for="promo in promos" :key="promo.id">
                            <div class="rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                                <div class="flex items-center justify-between">
                                    <span class="rounded-lg border border-dashed border-[#0E8A80] bg-[#0E8A80]/10 px-2.5 py-1 font-mono text-xs font-bold text-[#0E8A80]" x-text="promo.code"></span>
                                    <button
                                        type="button"
                                        @click="togglePromo(promo.id)"
                                        :class="promo.active ? 'bg-[#0E8A80] text-white' : 'bg-[#E4E4E7] text-[#64748B]'"
                                        class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold cursor-pointer"
                                        x-text="promo.active ? 'Aktif' : 'Nonaktif'"
                                    ></button>
                                </div>
                                <p class="mt-3 text-lg font-extrabold tabular-nums text-[#112428]" x-text="promo.discount"></p>
                                <p class="mt-1 text-xs text-[#64748B]" x-text="promo.description"></p>
                                <div class="mt-4 flex items-center justify-between border-t border-[#E4E4E7] pt-3 text-[11px] text-[#64748B]">
                                    <span class="tabular-nums" x-text="'Dipakai ' + promo.used + 'x'"></span>
                                    <button type="button" @click="deletePromo(promo.id)" class="font-medium text-[#F43F5E] cursor-pointer">Hapus</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 9: ULASAN PRODUK                                --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Ulasan Produk'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-[#112428]">Ulasan Produk</h1>
                        <p class="mt-1 text-xs text-[#64748B]">Moderasi ulasan pelanggan yang tampil di halaman utama Yudindo Elektrik.</p>
                    </div>

                    <div class="mt-5 space-y-3">
                        <template x-for="review in reviews" :key="review.id">
                            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)] sm:flex-row sm:items-center">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-bold text-[#112428]" x-text="review.customer"></span>
                                        <span class="text-xs font-semibold text-amber-500" x-text="'★ ' + review.rating + '.0'"></span>
                                        <span :class="review.approved ? 'bg-[#0E8A80]/10 text-[#0E8A80]' : 'bg-[#F4F4F5] text-[#64748B]'" class="rounded-full px-2 py-0.5 text-[10px] font-semibold" x-text="review.approved ? 'Disetujui' : 'Disembunyikan'"></span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] font-medium text-[#64748B]" x-text="review.product"></p>
                                    <p class="mt-1.5 text-xs text-[#112428]" x-text="'&ldquo;' + review.comment + '&rdquo;'"></p>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    <button
                                        type="button"
                                        @click="toggleReviewApproval(review.id)"
                                        class="rounded-xl border border-[#E4E4E7] px-3 py-1.5 text-xs font-semibold text-[#112428] hover:bg-[#FAFAFA] cursor-pointer"
                                        x-text="review.approved ? 'Sembunyikan' : 'Setujui'"
                                    ></button>
                                </div>
                            </div>
                        </template>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 10: LAPORAN                                     --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Laporan'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6 space-y-5">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]">Laporan Penjualan &amp; Kategori</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Ringkasan pendapatan per kategori unit dan ekspor CSV langsung dari browser.</p>
                        </div>
                        <button type="button" @click="exportCsvReport()" class="rounded-xl bg-[#0E8A80] px-4 py-2 text-xs font-semibold text-white hover:bg-[#112428] cursor-pointer">
                            Export CSV
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                            <h2 class="text-sm font-bold text-[#112428]">Ringkasan Pendapatan per Kategori</h2>
                            <div class="mt-4 space-y-3">
                                <template x-for="row in categoryRevenueSummary()" :key="row.category">
                                    <div>
                                        <div class="flex justify-between text-xs">
                                            <span class="font-medium text-[#112428]" x-text="row.category"></span>
                                            <span class="font-bold tabular-nums text-[#112428]" x-text="formatRupiah(row.revenue)"></span>
                                        </div>
                                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-[#F4F4F5]">
                                            <div class="h-full rounded-full bg-[#0E8A80]" :style="'width:' + row.percent + '%'"></div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                            <h2 class="text-sm font-bold text-[#112428]">Ringkasan Operasional Gerai</h2>
                            <dl class="mt-4 space-y-3 text-xs">
                                <div class="flex justify-between border-b border-[#E4E4E7] pb-2">
                                    <dt class="text-[#64748B]">Total Pesanan Tercatat</dt>
                                    <dd class="font-bold tabular-nums text-[#112428]" x-text="orders.length"></dd>
                                </div>
                                <div class="flex justify-between border-b border-[#E4E4E7] pb-2">
                                    <dt class="text-[#64748B]">Total Nilai Pesanan</dt>
                                    <dd class="font-bold tabular-nums text-[#0E8A80]" x-text="formatRupiah(totalOrdersValue())"></dd>
                                </div>
                                <div class="flex justify-between border-b border-[#E4E4E7] pb-2">
                                    <dt class="text-[#64748B]">Produk Bisa Nego (≤<span x-text="settings.maxNego"></span>%)</dt>
                                    <dd class="font-bold tabular-nums text-[#112428]" x-text="negotiableCount() + ' / ' + products.length"></dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-[#64748B]">Total Pelanggan Terdaftar</dt>
                                    <dd class="font-bold tabular-nums text-[#112428]" x-text="customers.length"></dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 11: PENGATURAN TOKO                             --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Pengaturan Toko'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div class="max-w-3xl space-y-5">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]">Pengaturan Toko</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Informasi operasional gerai Yudindo Elektrik yang tersimpan di browser Anda.</p>
                        </div>

                        <div class="rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-[0_1px_3px_rgba(17,36,40,0.03)] space-y-4">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs font-semibold text-[#112428]">Nama Gerai</label>
                                    <input x-model="settings.storeName" type="text" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 text-xs focus:border-[#0E8A80] focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#112428]">Jam Operasional</label>
                                    <input x-model="settings.hours" type="text" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 text-xs focus:border-[#0E8A80] focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#112428]">Alamat Gerai</label>
                                <input x-model="settings.address" type="text" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 text-xs focus:border-[#0E8A80] focus:outline-none">
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs font-semibold text-[#112428]">WhatsApp Admin</label>
                                    <input x-model="settings.whatsapp" type="text" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 text-xs focus:border-[#0E8A80] focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#112428]">Email Resmi</label>
                                    <input x-model="settings.email" type="email" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 text-xs focus:border-[#0E8A80] focus:outline-none">
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#E4E4E7] pt-4">
                                <button
                                    type="button"
                                    @click="resetDemoData()"
                                    class="rounded-xl border border-[#F43F5E]/40 bg-[#F43F5E]/5 px-4 py-2 text-xs font-semibold text-[#F43F5E] hover:bg-[#F43F5E]/10 cursor-pointer"
                                >
                                    Reset Data Demo
                                </button>

                                <button
                                    type="button"
                                    @click="saveSettings('Pengaturan toko disimpan ke localStorage')"
                                    class="rounded-xl bg-[#112428] px-5 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer"
                                >
                                    Simpan Pengaturan
                                </button>
                            </div>
                        </div>
                    </div>
                </main>
            </div>

            {{-- ====================================================== --}}
            {{-- MODALS (PRODUCT, CATEGORY, BRAND, ORDER, CUSTOMER, PROMO) --}}
            {{-- ====================================================== --}}
            {{-- Product Modal --}}
            <div x-cloak x-show="productModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-[#112428]/40 p-4 backdrop-blur-xs">
                <div @click.outside="productModalOpen = false" class="w-full max-w-md rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-xl">
                    <h3 class="text-base font-bold text-[#112428]" x-text="productForm.id ? 'Edit Produk' : 'Tambah Produk Baru'"></h3>
                    <div class="mt-4 space-y-3 text-xs">
                        <div>
                            <label class="block font-semibold text-[#112428]">Nama Produk</label>
                            <input x-model="productForm.name" type="text" placeholder="Contoh: Daikin Inverter 1 PK" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-[#112428]">SKU</label>
                                <input x-model="productForm.sku" type="text" placeholder="YD-AC-001" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                            </div>
                            <div>
                                <label class="block font-semibold text-[#112428]">Harga (Rp)</label>
                                <input x-model.number="productForm.price" type="number" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-[#112428]">Kategori</label>
                                <select x-model="productForm.category" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                                    <template x-for="cat in categories" :key="cat.id">
                                        <option :value="cat.name" x-text="cat.name"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-[#112428]">Brand</label>
                                <select x-model="productForm.brand" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                                    <template x-for="b in brands" :key="b.id">
                                        <option :value="b.name" x-text="b.name"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 items-center">
                            <div>
                                <label class="block font-semibold text-[#112428]">Stok Pedungan</label>
                                <input x-model.number="productForm.stock" type="number" min="0" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                            </div>
                            <label class="mt-5 flex items-center gap-2 font-semibold text-[#112428] cursor-pointer">
                                <input type="checkbox" x-model="productForm.negotiable" class="rounded accent-[#0E8A80]">
                                <span>Bisa Nego 20%</span>
                            </label>
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" @click="productModalOpen = false" class="rounded-xl border border-[#E4E4E7] px-4 py-2 text-xs font-semibold text-[#64748B] cursor-pointer">Batal</button>
                        <button type="button" @click="saveProduct()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">Simpan Produk</button>
                    </div>
                </div>
            </div>

            {{-- Category Modal --}}
            <div x-cloak x-show="categoryModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-[#112428]/40 p-4 backdrop-blur-xs">
                <div @click.outside="categoryModalOpen = false" class="w-full max-w-sm rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-xl">
                    <h3 class="text-base font-bold text-[#112428]" x-text="categoryForm.id ? 'Edit Kategori' : 'Tambah Kategori'"></h3>
                    <div class="mt-4 space-y-3 text-xs">
                        <div>
                            <label class="block font-semibold text-[#112428]">Nama Kategori</label>
                            <input x-model="categoryForm.name" type="text" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">Deskripsi</label>
                            <textarea x-model="categoryForm.description" rows="2" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none"></textarea>
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" @click="categoryModalOpen = false" class="rounded-xl border border-[#E4E4E7] px-4 py-2 text-xs font-semibold text-[#64748B] cursor-pointer">Batal</button>
                        <button type="button" @click="saveCategory()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">Simpan</button>
                    </div>
                </div>
            </div>

            {{-- Brand Modal --}}
            <div x-cloak x-show="brandModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-[#112428]/40 p-4 backdrop-blur-xs">
                <div @click.outside="brandModalOpen = false" class="w-full max-w-sm rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-xl">
                    <h3 class="text-base font-bold text-[#112428]" x-text="brandForm.id ? 'Edit Brand' : 'Tambah Brand'"></h3>
                    <div class="mt-4 space-y-3 text-xs">
                        <div>
                            <label class="block font-semibold text-[#112428]">Nama Brand</label>
                            <input x-model="brandForm.name" type="text" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">Info Garansi</label>
                            <input x-model="brandForm.warranty" type="text" placeholder="Garansi Resmi 3 Tahun" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" @click="brandModalOpen = false" class="rounded-xl border border-[#E4E4E7] px-4 py-2 text-xs font-semibold text-[#64748B] cursor-pointer">Batal</button>
                        <button type="button" @click="saveBrand()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">Simpan</button>
                    </div>
                </div>
            </div>

            {{-- Order Modal --}}
            <div x-cloak x-show="orderModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-[#112428]/40 p-4 backdrop-blur-xs">
                <div @click.outside="orderModalOpen = false" class="w-full max-w-md rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-xl">
                    <h3 class="text-base font-bold text-[#112428]">Tambah Pesanan Manual</h3>
                    <div class="mt-4 space-y-3 text-xs">
                        <div>
                            <label class="block font-semibold text-[#112428]">Produk</label>
                            <input x-model="orderForm.product" type="text" placeholder="Samsung 55&quot; Crystal UHD 4K" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-[#112428]">Pelanggan</label>
                                <input x-model="orderForm.customer" type="text" placeholder="Made Wirawan" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                            </div>
                            <div>
                                <label class="block font-semibold text-[#112428]">Total (Rp)</label>
                                <input x-model.number="orderForm.total" type="number" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-[#112428]">PIC / Teknisi</label>
                                <input x-model="orderForm.pic" type="text" placeholder="Bli Komang" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                            </div>
                            <div>
                                <label class="block font-semibold text-[#112428]">Prioritas</label>
                                <select x-model="orderForm.priority" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                                    <option value="Tinggi">Tinggi</option>
                                    <option value="Sedang">Sedang</option>
                                    <option value="Normal">Normal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" @click="orderModalOpen = false" class="rounded-xl border border-[#E4E4E7] px-4 py-2 text-xs font-semibold text-[#64748B] cursor-pointer">Batal</button>
                        <button type="button" @click="saveOrder()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">Simpan Pesanan</button>
                    </div>
                </div>
            </div>

            {{-- Customer Modal --}}
            <div x-cloak x-show="customerModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-[#112428]/40 p-4 backdrop-blur-xs">
                <div @click.outside="customerModalOpen = false" class="w-full max-w-sm rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-xl">
                    <h3 class="text-base font-bold text-[#112428]">Tambah Pelanggan</h3>
                    <div class="mt-4 space-y-3 text-xs">
                        <div>
                            <label class="block font-semibold text-[#112428]">Nama Lengkap</label>
                            <input x-model="customerForm.name" type="text" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">Wilayah Denpasar</label>
                            <input x-model="customerForm.area" type="text" placeholder="Pedungan, Denpasar Selatan" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">No. WhatsApp</label>
                            <input x-model="customerForm.phone" type="text" placeholder="0812-3456-7890" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" @click="customerModalOpen = false" class="rounded-xl border border-[#E4E4E7] px-4 py-2 text-xs font-semibold text-[#64748B] cursor-pointer">Batal</button>
                        <button type="button" @click="saveCustomer()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">Simpan</button>
                    </div>
                </div>
            </div>

            {{-- Promo Modal --}}
            <div x-cloak x-show="promoModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-[#112428]/40 p-4 backdrop-blur-xs">
                <div @click.outside="promoModalOpen = false" class="w-full max-w-sm rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-xl">
                    <h3 class="text-base font-bold text-[#112428]">Tambah Kode Voucher</h3>
                    <div class="mt-4 space-y-3 text-xs">
                        <div>
                            <label class="block font-semibold text-[#112428]">Kode Voucher</label>
                            <input x-model="promoForm.code" type="text" placeholder="HEMATDENPASAR" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 uppercase focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">Potongan</label>
                            <input x-model="promoForm.discount" type="text" placeholder="Diskon Rp 250.000" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">Keterangan</label>
                            <input x-model="promoForm.description" type="text" placeholder="Berlaku untuk pembelian AC & Kulkas" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" @click="promoModalOpen = false" class="rounded-xl border border-[#E4E4E7] px-4 py-2 text-xs font-semibold text-[#64748B] cursor-pointer">Batal</button>
                        <button type="button" @click="savePromo()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">Simpan</button>
                    </div>
                </div>
            </div>

            {{-- Toast Notification --}}
            <div
                x-cloak
                x-show="toastMessage"
                x-transition
                class="fixed bottom-5 right-5 z-50 flex items-center gap-2 rounded-xl bg-[#112428] px-4 py-2.5 text-xs font-semibold text-white shadow-lg"
            >
                <span class="h-2 w-2 rounded-full bg-[#0E8A80]"></span>
                <span x-text="toastMessage"></span>
            </div>
        </div>

        <script>
            (function () {
                const STORAGE_KEY = 'yudindo_admin_dashboard_v1';

                function getDefaultState() {
                    return {
                        settings: {
                            storeName: 'Yudindo Elektrik — Gerai Pedungan',
                            hours: '16.00–23.00 WITA, Kamis Tutup',
                            address: 'Jl. Pulau Belitung, Pedungan, Denpasar Selatan',
                            whatsapp: '0819-9941-2026',
                            email: 'admin@yudindo.id',
                            maxNego: 20,
                        },
                        categories: [
                            { id: 1, name: 'Pendingin Ruangan', description: 'AC Inverter, AC Split, dan Air Cooler hemat daya.' },
                            { id: 2, name: 'Televisi & Audio', description: 'Smart TV 4K, Soundbar, dan Home Theater.' },
                            { id: 3, name: 'Kulkas & Dapur', description: 'Kulkas Side-by-Side, Freezer, dan Rice Cooker.' },
                            { id: 4, name: 'Mesin Cuci', description: 'Front Loading & Top Loading hemat air.' },
                            { id: 5, name: 'Kipas & Sirkulasi', description: 'Standing Fan, Exhaust Fan, dan Air Purifier.' },
                        ],
                        brands: [
                            { id: 1, name: 'Daikin', warranty: 'Garansi Kompresor 3 Tahun' },
                            { id: 2, name: 'Samsung', warranty: 'Garansi Resmi 2 Tahun' },
                            { id: 3, name: 'LG', warranty: 'Garansi Smart Inverter 10 Tahun' },
                            { id: 4, name: 'Krisbow', warranty: 'Garansi Resmi 1 Tahun' },
                            { id: 5, name: 'Polytron', warranty: 'Garansi Resmi 5 Tahun' },
                            { id: 6, name: 'Sharp', warranty: 'Garansi Resmi 3 Tahun' },
                        ],
                        products: [
                            { id: 1, sku: 'YD-AC-101', name: 'Daikin Inverter 1 PK', category: 'Pendingin Ruangan', brand: 'Daikin', price: 5450000, stock: 14, negotiable: true },
                            { id: 2, sku: 'YD-TV-204', name: 'Samsung 55" Crystal UHD 4K', category: 'Televisi & Audio', brand: 'Samsung', price: 7850000, stock: 8, negotiable: true },
                            { id: 3, sku: 'YD-KL-302', name: 'LG Kulkas 2 Pintu Smart Inverter', category: 'Kulkas & Dapur', brand: 'LG', price: 4650000, stock: 4, negotiable: true },
                            { id: 4, sku: 'YD-KP-401', name: 'Krisbow Fan 16" Standing', category: 'Kipas & Sirkulasi', brand: 'Krisbow', price: 485000, stock: 3, negotiable: false },
                            { id: 5, sku: 'YD-MC-502', name: 'Sharp Mesin Cuci Front Load 8 Kg', category: 'Mesin Cuci', brand: 'Sharp', price: 4290000, stock: 9, negotiable: true },
                            { id: 6, sku: 'YD-TV-209', name: 'Polytron Cinemax Soundbar 43"', category: 'Televisi & Audio', brand: 'Polytron', price: 3750000, stock: 5, negotiable: true },
                            { id: 7, sku: 'YD-AC-108', name: 'LG Dualcool Eco 0.5 PK', category: 'Pendingin Ruangan', brand: 'LG', price: 3890000, stock: 11, negotiable: true },
                        ],
                        orders: [
                            { id: '#YD-2320', product: 'Daikin Inverter 1 PK', customer: 'Made Wirawan', total: 4469000, priority: 'Tinggi', pic: 'Bli Komang', status: 'Nego -18%', date: '09 Des 2026', deadline: 'Hari Ini, 19:00' },
                            { id: '#YD-2319', product: 'Samsung 55" Crystal UHD 4K', customer: 'Ni Luh Sari', total: 7850000, priority: 'Tinggi', pic: 'Gus De', status: 'Proses Instalasi', date: '09 Des 2026', deadline: 'Hari Ini, 20:30' },
                            { id: '#YD-2318', product: 'LG Kulkas 2 Pintu Smart Inverter', customer: 'Putu Adi', total: 4650000, priority: 'Sedang', pic: 'Bli Komang', status: 'In Review', date: '09 Des 2026', deadline: 'Besok, 17:00' },
                            { id: '#YD-2317', product: 'Sharp Mesin Cuci Front Load 8 Kg', customer: 'Kadek Ayu', total: 4290000, priority: 'Normal', pic: 'Wayan Eka', status: 'Terkirim', date: '08 Des 2026', deadline: '08 Des 2026' },
                            { id: '#YD-2316', product: 'Polytron Cinemax Soundbar 43"', customer: 'Rama Pratama', total: 3562500, priority: 'Sedang', pic: 'Gus De', status: 'Terkirim', date: '08 Des 2026', deadline: '08 Des 2026' },
                        ],
                        customers: [
                            { id: 1, name: 'Made Wirawan', area: 'Pedungan, Denpasar Selatan', phone: '0812-3849-1102', ordersCount: 3, totalSpent: 12450000, lastProduct: 'Daikin Inverter 1 PK' },
                            { id: 2, name: 'Ni Luh Sari', area: 'Sesetan, Denpasar Selatan', phone: '0813-5520-9081', ordersCount: 2, totalSpent: 10900000, lastProduct: 'Samsung 55" Crystal UHD 4K' },
                            { id: 3, name: 'Putu Adi', area: 'Sanur, Denpasar Selatan', phone: '0857-9210-3341', ordersCount: 1, totalSpent: 4650000, lastProduct: 'LG Kulkas 2 Pintu Smart Inverter' },
                            { id: 4, name: 'Kadek Ayu', area: 'Renon, Denpasar Timur', phone: '0819-3301-7742', ordersCount: 2, totalSpent: 6420000, lastProduct: 'Sharp Mesin Cuci Front Load 8 Kg' },
                        ],
                        promos: [
                            { id: 1, code: 'YUDINDO25', discount: 'Diskon Rp 250.000', description: 'Potongan langsung unit AC & TV min. belanja Rp 3 Jt.', used: 18, active: true },
                            { id: 2, code: 'PEDUNGANFREE', discount: 'Gratis Ongkir & Pasang', description: 'Khusus area Denpasar Selatan radius 10 km.', used: 31, active: true },
                            { id: 3, code: 'WEEKEND10', discount: 'Cashback 10%', description: 'Promo akhir pekan untuk semua kipas & kulkas.', used: 7, active: false },
                        ],
                        reviews: [
                            { id: 1, customer: 'Made Wirawan', product: 'Daikin Inverter 1 PK', rating: 5, comment: 'Pengiriman cepat & instalasi sangat rapi!', approved: true },
                            { id: 2, customer: 'Ni Luh Sari', product: 'Samsung 55" Crystal UHD 4K', rating: 5, comment: 'Harga bisa nego lewat AI Advisor, teknisi ramah banget.', approved: true },
                            { id: 3, customer: 'Putu Adi', product: 'LG Kulkas 2 Pintu Smart Inverter', rating: 4, comment: 'Unit dingin maksimal dan hemat listrik di kos.', approved: true },
                        ],
                        activities: [
                            { id: 1, period: 'Hari Ini', badge: 'AI', tone: 'teal', title: 'Deal Nego AI Disetujui', time: '16:20 WITA', detail: 'Daikin Inverter 1 PK nego -18% disetujui otomatis.' },
                            { id: 2, period: 'Hari Ini', badge: 'OR', tone: 'dark', title: 'Pesanan Baru Masuk', time: '16:45 WITA', detail: 'Samsung 55" Crystal UHD 4K oleh Ni Luh Sari.' },
                            { id: 3, period: 'Hari Ini', badge: 'TK', tone: 'teal', title: 'Jadwal Instalasi Teknisi', time: '17:10 WITA', detail: 'Unit #YD-2320 dijadwalkan sore ini bersama Bli Komang.' },
                            { id: 4, period: 'Hari Ini', badge: 'ST', tone: 'rose', title: 'Stok Menipis', time: '17:35 WITA', detail: 'Krisbow Fan 16" tersisa 3 unit di gerai Pedungan.' },
                            { id: 5, period: 'Hari Ini', badge: 'VC', tone: 'teal', title: 'Voucher Diklaim', time: '18:05 WITA', detail: 'Kode YUDINDO25 dipakai pelanggan area Sesetan.' },
                            { id: 6, period: 'Hari Ini', badge: 'UL', tone: 'dark', title: 'Ulasan Baru', time: '18:30 WITA', detail: '"Pengiriman cepat & instalasi sangat rapi!" — Made Wirawan.' },
                            { id: 7, period: 'Hari Ini', badge: 'ST', tone: 'rose', title: 'Alert Stok Kulkas', time: '19:00 WITA', detail: 'LG Kulkas 2 Pintu tersisa 4 unit, perlu restok mingguan.' },
                            { id: 8, period: 'Hari Ini', badge: 'AI', tone: 'teal', title: 'Sesi Nego Aktif', time: '19:15 WITA', detail: 'Pelanggan Sanur menawar Polytron Soundbar (-12%).' },
                            { id: 9, period: 'Kemarin', badge: 'TK', tone: 'teal', title: 'Instalasi Selesai', time: '20:10 WITA', detail: 'Sharp Mesin Cuci #YD-2317 terpasang di Renon.' },
                            { id: 10, period: 'Kemarin', badge: 'OR', tone: 'dark', title: 'Pembayaran Lunas', time: '18:40 WITA', detail: 'Transfer BCA untuk pesanan #YD-2316 terverifikasi.' },
                            { id: 11, period: 'Minggu Ini', badge: 'RP', tone: 'teal', title: 'Rekap Penjualan Mingguan', time: '07 Des', detail: 'Total 142 unit terjual dengan konversi nego AI 92%.' },
                        ],
                    };
                }

                window.adminDashboard = function () {
                    const defaults = getDefaultState();

                    return {
                        activeMenu: 'Dashboard',
                        isDark: document.documentElement.classList.contains('dark'),
                        sidebarCollapsed: false,
                        mobileSidebarOpen: false,
                        sidebarSearch: '',
                        notificationsOpen: false,
                        dashboardPeriod: 'Minggu ini',
                        selectedChartDay: 'Sel',
                        hoveredChartDay: null,
                        activityTab: 'Hari Ini',
                        activitySearch: '',
                        orderSearch: '',
                        orderStatusFilter: 'all',
                        orderSortKey: 'id',
                        orderSortAsc: false,
                        selectedOrderIds: [],
                        productFilterMode: 'all',
                        productSearch: '',
                        toastMessage: '',
                        toastTimer: null,

                        // Persisted domain data
                        settings: defaults.settings,
                        categories: defaults.categories,
                        brands: defaults.brands,
                        products: defaults.products,
                        orders: defaults.orders,
                        customers: defaults.customers,
                        promos: defaults.promos,
                        reviews: defaults.reviews,
                        activities: defaults.activities,

                        // Modal states
                        productModalOpen: false,
                        productForm: { id: null, sku: '', name: '', category: '', brand: '', price: 0, stock: 1, negotiable: true },
                        categoryModalOpen: false,
                        categoryForm: { id: null, name: '', description: '' },
                        brandModalOpen: false,
                        brandForm: { id: null, name: '', warranty: '' },
                        orderModalOpen: false,
                        orderForm: { product: '', customer: '', total: 0, pic: 'Bli Komang', priority: 'Sedang' },
                        customerModalOpen: false,
                        customerForm: { name: '', area: '', phone: '' },
                        promoModalOpen: false,
                        promoForm: { code: '', discount: '', description: '' },

                        init() {
                            try {
                                const saved = localStorage.getItem(STORAGE_KEY);
                                if (saved) {
                                    const parsed = JSON.parse(saved);
                                    for (const key of ['settings', 'categories', 'brands', 'products', 'orders', 'customers', 'promos', 'reviews', 'activities']) {
                                        if (parsed[key] !== undefined) {
                                            this[key] = parsed[key];
                                        }
                                    }
                                }
                            } catch (e) {
                                // Ignore corrupted localStorage and fall back to defaults
                            }

                            this.$watch('settings', () => this.persist(), { deep: true });
                            this.$watch('categories', () => this.persist(), { deep: true });
                            this.$watch('brands', () => this.persist(), { deep: true });
                            this.$watch('products', () => this.persist(), { deep: true });
                            this.$watch('orders', () => this.persist(), { deep: true });
                            this.$watch('customers', () => this.persist(), { deep: true });
                            this.$watch('promos', () => this.persist(), { deep: true });
                            this.$watch('reviews', () => this.persist(), { deep: true });
                        },

                        persist() {
                            try {
                                localStorage.setItem(STORAGE_KEY, JSON.stringify({
                                    settings: this.settings,
                                    categories: this.categories,
                                    brands: this.brands,
                                    products: this.products,
                                    orders: this.orders,
                                    customers: this.customers,
                                    promos: this.promos,
                                    reviews: this.reviews,
                                    activities: this.activities,
                                }));
                            } catch (e) {
                                // Ignore quota errors
                            }
                        },

                        resetDemoData() {
                            const fresh = getDefaultState();
                            this.settings = fresh.settings;
                            this.categories = fresh.categories;
                            this.brands = fresh.brands;
                            this.products = fresh.products;
                            this.orders = fresh.orders;
                            this.customers = fresh.customers;
                            this.promos = fresh.promos;
                            this.reviews = fresh.reviews;
                            this.activities = fresh.activities;
                            localStorage.removeItem(STORAGE_KEY);
                            this.persist();
                            this.showToast('Data demo berhasil direset ke awal');
                        },

                        handleGlobalKeydown(event) {
                            if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
                                event.preventDefault();
                                this.sidebarCollapsed = false;
                                this.$nextTick(() => this.$refs.sidebarSearchInput?.focus());
                            }
                        },

                        toggleTheme() {
                            this.isDark = !this.isDark;
                            document.documentElement.classList.toggle('dark', this.isDark);
                            try {
                                localStorage.setItem('yudindo_theme', this.isDark ? 'dark' : 'light');
                            } catch (e) {
                                // Ignore storage errors
                            }
                            this.showToast(this.isDark ? 'Mode gelap diaktifkan' : 'Mode terang diaktifkan');
                        },

                        menuMatches(label) {
                            const q = this.sidebarSearch.trim().toLowerCase();
                            return !q || label.toLowerCase().includes(q);
                        },

                        selectMenu(menu, productMode = null) {
                            this.activeMenu = menu;
                            if (productMode) {
                                this.productFilterMode = productMode;
                            }
                            this.mobileSidebarOpen = false;
                        },

                        showToast(msg) {
                            this.toastMessage = msg;
                            clearTimeout(this.toastTimer);
                            this.toastTimer = setTimeout(() => {
                                this.toastMessage = '';
                            }, 2800);
                        },

                        formatRupiah(value) {
                            return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
                        },

                        currentPeriodMetrics() {
                            const map = {
                                'Minggu ini': {
                                    activeOrders: 24,
                                    activeOrdersDelta: '+12% vs minggu lalu',
                                    revenue: 'Rp 48,7 Jt',
                                    revenueDelta: '+14% vs minggu lalu',
                                    conversion: '92%',
                                    conversionDelta: '-1,3% vs minggu lalu',
                                    totalUnits: 142,
                                    unitsDelta: '+8% vs minggu lalu',
                                },
                                'Bulan ini': {
                                    activeOrders: 96,
                                    activeOrdersDelta: '+18% vs bulan lalu',
                                    revenue: 'Rp 194,2 Jt',
                                    revenueDelta: '+21% vs bulan lalu',
                                    conversion: '94%',
                                    conversionDelta: '-0,6% vs bulan lalu',
                                    totalUnits: 548,
                                    unitsDelta: '+15% vs bulan lalu',
                                },
                                'Hari ini': {
                                    activeOrders: 6,
                                    activeOrdersDelta: '+9% vs kemarin',
                                    revenue: 'Rp 12,4 Jt',
                                    revenueDelta: '+11% vs kemarin',
                                    conversion: '90%',
                                    conversionDelta: '-1,8% vs kemarin',
                                    totalUnits: 28,
                                    unitsDelta: '+6% vs kemarin',
                                },
                            };
                            return map[this.dashboardPeriod] ?? map['Minggu ini'];
                        },

                        currentChartData() {
                            const datasets = {
                                'Minggu ini': [
                                    { day: 'Min', units: 14 },
                                    { day: 'Sen', units: 19 },
                                    { day: 'Sel', units: 28 },
                                    { day: 'Rab', units: 22 },
                                    { day: 'Kam', units: 9 },
                                    { day: 'Jum', units: 24 },
                                    { day: 'Sab', units: 26 },
                                ],
                                'Bulan ini': [
                                    { day: 'Min', units: 58 },
                                    { day: 'Sen', units: 74 },
                                    { day: 'Sel', units: 96 },
                                    { day: 'Rab', units: 82 },
                                    { day: 'Kam', units: 41 },
                                    { day: 'Jum', units: 92 },
                                    { day: 'Sab', units: 105 },
                                ],
                                'Hari ini': [
                                    { day: 'Min', units: 2 },
                                    { day: 'Sen', units: 4 },
                                    { day: 'Sel', units: 7 },
                                    { day: 'Rab', units: 5 },
                                    { day: 'Kam', units: 1 },
                                    { day: 'Jum', units: 4 },
                                    { day: 'Sab', units: 5 },
                                ],
                            };
                            return datasets[this.dashboardPeriod] ?? datasets['Minggu ini'];
                        },

                        maxChartUnits() {
                            return Math.max(...this.currentChartData().map((d) => d.units), 1);
                        },

                        filteredActivities() {
                            const q = this.activitySearch.trim().toLowerCase();
                            return this.activities.filter((item) => {
                                const matchesTab = this.activityTab === 'Minggu Ini' ? true : item.period === this.activityTab;
                                const matchesQuery = !q || item.title.toLowerCase().includes(q) || item.detail.toLowerCase().includes(q);
                                return matchesTab && matchesQuery;
                            });
                        },

                        filteredOrders() {
                            const q = this.orderSearch.trim().toLowerCase();
                            const list = this.orders.filter((order) => {
                                const matchesStatus = this.orderStatusFilter === 'all' || order.status === this.orderStatusFilter;
                                const matchesQuery = !q
                                    || order.id.toLowerCase().includes(q)
                                    || order.product.toLowerCase().includes(q)
                                    || order.customer.toLowerCase().includes(q)
                                    || order.pic.toLowerCase().includes(q);
                                return matchesStatus && matchesQuery;
                            });

                            return list.sort((a, b) => {
                                const valA = String(a[this.orderSortKey] ?? '');
                                const valB = String(b[this.orderSortKey] ?? '');
                                return this.orderSortAsc ? valA.localeCompare(valB) : valB.localeCompare(valA);
                            });
                        },

                        sortOrdersBy(key) {
                            if (this.orderSortKey === key) {
                                this.orderSortAsc = !this.orderSortAsc;
                            } else {
                                this.orderSortKey = key;
                                this.orderSortAsc = true;
                            }
                        },

                        toggleAllOrders(checked) {
                            this.selectedOrderIds = checked ? this.filteredOrders().map((o) => o.id) : [];
                        },

                        priorityClass(priority) {
                            if (priority === 'Tinggi') return 'text-[#F43F5E]';
                            if (priority === 'Sedang') return 'text-amber-600';
                            return 'text-[#0E8A80]';
                        },

                        orderStatusBadge(status) {
                            if (status === 'Terkirim') return 'bg-[#0E8A80]/10 text-[#0E8A80]';
                            if (status === 'Proses Instalasi') return 'bg-sky-500/10 text-sky-700';
                            if (status.startsWith('Nego')) return 'bg-amber-500/10 text-amber-700';
                            if (status === 'Dibatalkan') return 'bg-[#F43F5E]/10 text-[#F43F5E]';
                            return 'bg-[#F4F4F5] text-[#112428]';
                        },

                        updateOrderStatus(orderId, newStatus) {
                            const order = this.orders.find((o) => o.id === orderId);
                            if (order) {
                                order.status = newStatus;
                                this.showToast('Status ' + orderId + ' diubah ke ' + newStatus);
                            }
                        },

                        lowStockCount() {
                            return this.products.filter((p) => p.stock <= 5).length;
                        },

                        negotiableCount() {
                            return this.products.filter((p) => p.negotiable).length;
                        },

                        totalStockUnits() {
                            return this.products.reduce((sum, p) => sum + Number(p.stock || 0), 0);
                        },

                        filteredProducts() {
                            const q = this.productSearch.trim().toLowerCase();
                            return this.products.filter((p) => {
                                if (this.productFilterMode === 'low_stock' && p.stock > 5) return false;
                                if (this.productFilterMode === 'negotiable' && !p.negotiable) return false;
                                return !q || p.name.toLowerCase().includes(q) || p.sku.toLowerCase().includes(q) || p.brand.toLowerCase().includes(q);
                            });
                        },

                        openProductModal(product = null) {
                            if (product) {
                                this.productForm = { ...product };
                            } else {
                                this.productForm = {
                                    id: null,
                                    sku: 'YD-EL-' + String(Math.floor(100 + Math.random() * 900)),
                                    name: '',
                                    category: this.categories[0]?.name ?? 'Pendingin Ruangan',
                                    brand: this.brands[0]?.name ?? 'Daikin',
                                    price: 2500000,
                                    stock: 10,
                                    negotiable: true,
                                };
                            }
                            this.productModalOpen = true;
                        },

                        saveProduct() {
                            if (!this.productForm.name.trim()) {
                                this.showToast('Nama produk wajib diisi');
                                return;
                            }
                            if (this.productForm.id) {
                                const idx = this.products.findIndex((p) => p.id === this.productForm.id);
                                if (idx !== -1) this.products[idx] = { ...this.productForm };
                                this.showToast('Produk diperbarui');
                            } else {
                                this.products.unshift({ ...this.productForm, id: Date.now() });
                                this.showToast('Produk baru ditambahkan');
                            }
                            this.productModalOpen = false;
                        },

                        deleteProduct(id) {
                            this.products = this.products.filter((p) => p.id !== id);
                            this.showToast('Produk dihapus');
                        },

                        toggleProductNegotiable(id) {
                            const p = this.products.find((item) => item.id === id);
                            if (p) {
                                p.negotiable = !p.negotiable;
                                this.showToast('Opsi nego ' + p.name + ' diperbarui');
                            }
                        },

                        adjustStock(id, delta) {
                            const p = this.products.find((item) => item.id === id);
                            if (p) {
                                p.stock = Math.max(0, Number(p.stock) + delta);
                                this.showToast('Stok ' + p.name + ' menjadi ' + p.stock + ' unit');
                            }
                        },

                        countProductsByCategory(name) {
                            return this.products.filter((p) => p.category === name).length;
                        },

                        openCategoryModal(cat = null) {
                            this.categoryForm = cat ? { ...cat } : { id: null, name: '', description: '' };
                            this.categoryModalOpen = true;
                        },

                        saveCategory() {
                            if (!this.categoryForm.name.trim()) return;
                            if (this.categoryForm.id) {
                                const idx = this.categories.findIndex((c) => c.id === this.categoryForm.id);
                                if (idx !== -1) this.categories[idx] = { ...this.categoryForm };
                                this.showToast('Kategori diperbarui');
                            } else {
                                this.categories.push({ ...this.categoryForm, id: Date.now() });
                                this.showToast('Kategori ditambahkan');
                            }
                            this.categoryModalOpen = false;
                        },

                        deleteCategory(id) {
                            this.categories = this.categories.filter((c) => c.id !== id);
                            this.showToast('Kategori dihapus');
                        },

                        countProductsByBrand(name) {
                            return this.products.filter((p) => p.brand === name).length;
                        },

                        openBrandModal(brand = null) {
                            this.brandForm = brand ? { ...brand } : { id: null, name: '', warranty: 'Garansi Resmi 2 Tahun' };
                            this.brandModalOpen = true;
                        },

                        saveBrand() {
                            if (!this.brandForm.name.trim()) return;
                            if (this.brandForm.id) {
                                const idx = this.brands.findIndex((b) => b.id === this.brandForm.id);
                                if (idx !== -1) this.brands[idx] = { ...this.brandForm };
                                this.showToast('Brand diperbarui');
                            } else {
                                this.brands.push({ ...this.brandForm, id: Date.now() });
                                this.showToast('Brand ditambahkan');
                            }
                            this.brandModalOpen = false;
                        },

                        deleteBrand(id) {
                            this.brands = this.brands.filter((b) => b.id !== id);
                            this.showToast('Brand dihapus');
                        },

                        openOrderModal() {
                            this.orderForm = { product: '', customer: '', total: 3500000, pic: 'Bli Komang', priority: 'Sedang' };
                            this.orderModalOpen = true;
                        },

                        saveOrder() {
                            if (!this.orderForm.product.trim() || !this.orderForm.customer.trim()) {
                                this.showToast('Lengkapi produk dan nama pelanggan');
                                return;
                            }
                            this.orders.unshift({
                                id: '#YD-' + String(Math.floor(2321 + Math.random() * 600)),
                                product: this.orderForm.product,
                                customer: this.orderForm.customer,
                                total: Number(this.orderForm.total) || 0,
                                priority: this.orderForm.priority,
                                pic: this.orderForm.pic,
                                status: 'In Review',
                                date: '09 Des 2026',
                                deadline: 'Besok, 18:00',
                            });
                            this.orderModalOpen = false;
                            this.showToast('Pesanan manual ditambahkan');
                        },

                        deleteOrder(id) {
                            this.orders = this.orders.filter((o) => o.id !== id);
                            this.showToast('Pesanan ' + id + ' dihapus');
                        },

                        openCustomerModal() {
                            this.customerForm = { name: '', area: 'Pedungan, Denpasar Selatan', phone: '' };
                            this.customerModalOpen = true;
                        },

                        saveCustomer() {
                            if (!this.customerForm.name.trim()) return;
                            this.customers.unshift({
                                id: Date.now(),
                                name: this.customerForm.name,
                                area: this.customerForm.area,
                                phone: this.customerForm.phone || '0812-0000-0000',
                                ordersCount: 0,
                                totalSpent: 0,
                                lastProduct: '-',
                            });
                            this.customerModalOpen = false;
                            this.showToast('Pelanggan baru disimpan');
                        },

                        openPromoModal() {
                            this.promoForm = { code: '', discount: '', description: '' };
                            this.promoModalOpen = true;
                        },

                        savePromo() {
                            if (!this.promoForm.code.trim()) return;
                            this.promos.unshift({
                                id: Date.now(),
                                code: this.promoForm.code.toUpperCase(),
                                discount: this.promoForm.discount || 'Diskon Khusus',
                                description: this.promoForm.description || 'Promo resmi Yudindo Elektrik.',
                                used: 0,
                                active: true,
                            });
                            this.promoModalOpen = false;
                            this.showToast('Voucher baru ditambahkan');
                        },

                        togglePromo(id) {
                            const promo = this.promos.find((p) => p.id === id);
                            if (promo) {
                                promo.active = !promo.active;
                                this.showToast('Status voucher ' + promo.code + ' diperbarui');
                            }
                        },

                        deletePromo(id) {
                            this.promos = this.promos.filter((p) => p.id !== id);
                            this.showToast('Voucher dihapus');
                        },

                        toggleReviewApproval(id) {
                            const rev = this.reviews.find((r) => r.id === id);
                            if (rev) {
                                rev.approved = !rev.approved;
                                this.showToast('Status ulasan diperbarui');
                            }
                        },

                        totalOrdersValue() {
                            return this.orders.reduce((sum, o) => sum + Number(o.total || 0), 0);
                        },

                        categoryRevenueSummary() {
                            const totals = this.categories.map((cat) => {
                                const revenue = this.products
                                    .filter((p) => p.category === cat.name)
                                    .reduce((sum, p) => sum + p.price * Math.max(1, Math.floor(p.stock / 2)), 0);
                                return { category: cat.name, revenue };
                            });
                            const max = Math.max(...totals.map((t) => t.revenue), 1);
                            return totals.map((t) => ({
                                ...t,
                                percent: Math.max(10, Math.round((t.revenue / max) * 100)),
                            }));
                        },

                        exportCsvReport() {
                            const rows = [
                                ['ID Pesanan', 'Produk', 'Pelanggan', 'Total', 'Status', 'PIC', 'Tanggal'],
                                ...this.orders.map((o) => [o.id, o.product, o.customer, o.total, o.status, o.pic, o.date]),
                            ];
                            const csv = rows.map((r) => r.map((cell) => '"' + String(cell).replace(/"/g, '""') + '"').join(',')).join('\n');
                            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                            const url = URL.createObjectURL(blob);
                            const link = document.createElement('a');
                            link.href = url;
                            link.download = 'laporan-yudindo-elektrik.csv';
                            link.click();
                            URL.revokeObjectURL(url);
                            this.showToast('Laporan CSV berhasil diunduh');
                        },

                        saveSettings(message) {
                            this.persist();
                            this.showToast(message || 'Pengaturan disimpan');
                        },
                    };
                };
            })();
        </script>
    </body>
</html>
