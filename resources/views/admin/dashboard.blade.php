@php
    $dashboardUser = $dashboardUser ?? [
        'name' => (string) session('yudindo.admin.name', config('yudindo.admin.name', 'Admin Yudindo')),
        'email' => (string) session('yudindo.admin.email', config('yudindo.admin.email', 'admin@yudindo.id')),
        'role' => (string) session('yudindo.admin.role', 'admin'),
        'is_admin' => ((string) session('yudindo.admin.role', 'admin')) === 'admin',
    ];
    $isAdmin = (bool) ($dashboardUser['is_admin'] ?? true);
    $userName = (string) ($dashboardUser['name'] ?? 'Admin Yudindo');
    $userEmail = (string) ($dashboardUser['email'] ?? 'admin@yudindo.id');
    $userRoleLabel = $isAdmin ? 'Admin' : 'Pegawai';
    $userInitials = collect(explode(' ', trim($userName)))
        ->filter()
        ->take(2)
        ->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))
        ->implode('') ?: ($isAdmin ? 'AY' : 'PY');
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $isAdmin ? 'Admin Dashboard' : 'Dashboard Pegawai' }} — Yudindo Elektrik</title>

        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        {{-- Anti-FOUC: apply the saved theme and language before the stylesheet paints. --}}
        <script>
            (function () {
                try {
                    const saved = localStorage.getItem('yudindo_theme');
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    const isDark = saved ? saved === 'dark' : prefersDark;

                    document.documentElement.classList.toggle('dark', isDark);
                    document.documentElement.setAttribute(
                        'lang',
                        localStorage.getItem('yudindo_lang') === 'en' ? 'en' : 'id'
                    );
                } catch (error) {
                    // localStorage can be unavailable in privacy-restricted contexts.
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
                box-shadow: 0 10px 26px -10px rgba(17, 36, 40, 0.14);
                border-color: rgba(14, 138, 128, 0.45);
            }

            /* Sharper light-mode card framing for higher contrast */
            .dashboard-shell .rounded-2xl.border-\[\#E4E4E7\].bg-white {
                border-color: #CBD5E1;
                box-shadow: 0 2px 10px -2px rgba(17, 36, 40, 0.06);
            }

            .dashboard-shell thead tr {
                background-color: #EEF2F6;
                color: #0D262D;
            }

            .dark .dashboard-shell thead tr {
                background-color: #16232B !important;
                color: #CBD5E1 !important;
            }

            .dark .dashboard-shell .rounded-2xl.border-\[\#E4E4E7\].bg-white {
                border-color: #0D262D;
                box-shadow: 0 4px 16px -4px rgba(0, 0, 0, 0.35);
            }

            /* Smooth dark / light mode fallback transition & silky sidebar width transition */
            .dashboard-shell,
            .dashboard-shell header,
            .dashboard-shell .rounded-2xl,
            .dashboard-shell .rounded-xl,
            .dashboard-shell .rounded-lg,
            .dashboard-shell input,
            .dashboard-shell select,
            .dashboard-shell textarea,
            .dashboard-shell button,
            .dashboard-shell a,
            .dashboard-shell table,
            .dashboard-shell tr,
            .dashboard-shell th,
            .dashboard-shell td {
                transition:
                    background-color 340ms cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 340ms cubic-bezier(0.22, 1, 0.36, 1),
                    color 260ms ease,
                    box-shadow 340ms ease;
            }

            .dashboard-shell aside {
                transition:
                    width 380ms cubic-bezier(0.22, 1, 0.36, 1),
                    transform 340ms cubic-bezier(0.22, 1, 0.36, 1),
                    opacity 260ms ease,
                    background-color 340ms cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 340ms cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 340ms ease;
                will-change: width, transform, opacity;
            }

            /* Modal & add-action animations (explicitly higher specificity than .dashboard-shell .rounded-2xl / button) */
            .dashboard-shell .dash-add-btn {
                transition:
                    transform 180ms cubic-bezier(0.22, 1, 0.36, 1),
                    background-color 220ms ease,
                    box-shadow 220ms ease,
                    color 200ms ease !important;
            }
            .dashboard-shell .dash-add-btn:hover {
                transform: translate3d(0, -1.5px, 0);
                box-shadow: 0 10px 22px -10px rgba(14, 138, 128, 0.5);
            }
            .dashboard-shell .dash-add-btn:active {
                transform: scale(0.96);
            }

            .dashboard-shell .dash-modal-backdrop-enter {
                transition: opacity 220ms cubic-bezier(0.22, 1, 0.36, 1) !important;
            }
            .dashboard-shell .dash-modal-backdrop-leave {
                transition: opacity 160ms ease-in !important;
            }
            .dashboard-shell .dash-modal-panel-enter {
                transition:
                    opacity 260ms cubic-bezier(0.16, 1, 0.3, 1),
                    transform 300ms cubic-bezier(0.16, 1, 0.3, 1) !important;
                will-change: opacity, transform;
            }
            .dashboard-shell .dash-modal-panel-leave {
                transition:
                    opacity 160ms ease-in,
                    transform 180ms cubic-bezier(0.4, 0, 1, 1) !important;
                will-change: opacity, transform;
            }
            .dashboard-shell .dash-modal-panel-from {
                opacity: 0;
                transform: translate3d(0, 18px, 0) scale(0.94);
            }
            .dashboard-shell .dash-modal-panel-to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }

            .dashboard-shell .dash-toast-enter {
                transition:
                    opacity 240ms cubic-bezier(0.16, 1, 0.3, 1),
                    transform 280ms cubic-bezier(0.16, 1, 0.3, 1) !important;
                will-change: opacity, transform;
            }
            .dashboard-shell .dash-toast-leave {
                transition:
                    opacity 180ms ease-in,
                    transform 200ms ease-in !important;
                will-change: opacity, transform;
            }
            .dashboard-shell .dash-toast-from {
                opacity: 0;
                transform: translate3d(0, 14px, 0) scale(0.94);
            }
            .dashboard-shell .dash-toast-to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }

            /* Smooth staggered entrance animations when filtering tables, lists, and tabs */
            @@keyframes dash-filter-enter {
                from {
                    opacity: 0;
                    transform: translate3d(0, 8px, 0);
                }
                to {
                    opacity: 1;
                    transform: translate3d(0, 0, 0);
                }
            }

            .dash-filter-item {
                animation: dash-filter-enter 280ms cubic-bezier(0.22, 1, 0.36, 1) both;
            }

            .dashboard-shell .dash-tab-enter {
                transition:
                    opacity 220ms cubic-bezier(0.22, 1, 0.36, 1),
                    transform 240ms cubic-bezier(0.22, 1, 0.36, 1) !important;
            }
            .dashboard-shell .dash-tab-from {
                opacity: 0;
                transform: translate3d(0, 6px, 0);
            }
            .dashboard-shell .dash-tab-to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }

            .dashboard-shell .dash-filter-pill:active {
                transform: scale(0.96);
            }

            @@media (prefers-reduced-motion: reduce) {
                .dash-rise,
                .dash-filter-item {
                    animation: none !important;
                }
                .dash-card-hover,
                .dash-card-hover:hover,
                .dashboard-shell,
                .dashboard-shell * {
                    transition: none !important;
                    transform: none !important;
                }
            }

            /* Dark mode theme overrides for dashboard surfaces, borders, and typography */
            .dark .dashboard-shell {
                background-color: #09191F;
                color: #F4F4F1;
            }
            .dark .dashboard-shell aside {
                background-color: #112428 !important;
                border-color: #0D262D !important;
            }
            .dark .dashboard-shell header {
                background-color: rgba(15, 23, 27, 0.95) !important;
                border-color: #0D262D !important;
            }
            .dark .dashboard-shell .bg-white {
                background-color: #131E24 !important;
            }
            .dark .dashboard-shell .bg-white\/95,
            .dark .dashboard-shell .bg-white\/80,
            .dark .dashboard-shell .bg-white\/70 {
                background-color: rgba(19, 30, 36, 0.9) !important;
            }
            .dark .dashboard-shell .bg-\[\#FBFBFB\],
            .dark .dashboard-shell .bg-\[\#FAFAFA\],
            .dark .dashboard-shell .bg-\[\#F8F8F6\] {
                background-color: #112428 !important;
            }
            .dark .dashboard-shell .bg-\[\#F4F4F5\],
            .dark .dashboard-shell .bg-\[\#E4E4E7\] {
                background-color: #0D262D !important;
            }
            .dark .dashboard-shell .border-\[\#E4E4E7\],
            .dark .dashboard-shell .border-\[\#CBD5E1\],
            .dark .dashboard-shell .border-\[\#E2E8F0\] {
                border-color: #0D262D !important;
            }
            .dark .dashboard-shell .divide-\[\#E4E4E7\] > :not(:last-child) {
                border-color: #0D262D !important;
            }
            .dark .dashboard-shell .text-\[\#112428\] {
                color: #F4F4F1 !important;
            }
            .dark .dashboard-shell .text-\[\#64748B\] {
                color: #94A3B8 !important;
            }
            .dark .dashboard-shell .hover\:bg-\[\#FAFAFA\]:hover,
            .dark .dashboard-shell .hover\:bg-white\/70:hover {
                background-color: #0D262D !important;
            }
            .dark .dashboard-shell input,
            .dark .dashboard-shell select,
            .dark .dashboard-shell textarea {
                background-color: #112428;
                border-color: #0D262D;
                color: #F4F4F1;
            }
            .dark .dashboard-shell input::placeholder,
            .dark .dashboard-shell textarea::placeholder {
                color: #64748B;
            }
        </style>
    </head>
    <body class="min-h-screen overflow-x-hidden bg-[#F1F5F7] font-sans text-[#112428] antialiased transition-colors duration-300 selection:bg-[#0E8A80] selection:text-white dark:bg-[#0B1215] dark:text-[#F4F4F1]">
        <div
            x-data="adminDashboard()"
            @keydown.window="handleGlobalKeydown($event)"
            class="dashboard-shell flex min-h-screen w-full overflow-x-hidden bg-[#F1F5F7] transition-colors duration-300 dark:bg-[#0B1215]"
        >
            {{-- Mobile Sidebar Backdrop --}}
            <div
                x-cloak
                x-show="mobileSidebarOpen"
                x-transition:enter="transition-opacity duration-300 ease-out"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity duration-200 ease-in"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="mobileSidebarOpen = false"
                @wheel.prevent.stop
                @touchmove.prevent.stop
                class="fixed inset-0 z-40 bg-[#112428]/45 backdrop-blur-xs lg:hidden"
            ></div>

            {{-- Left Sidebar --}}
            <aside
                :class="[
                    sidebarCollapsed ? 'lg:w-[84px]' : 'lg:w-[250px]',
                    mobileSidebarOpen ? '!translate-x-0 !opacity-100 !pointer-events-auto' : ''
                ]"
                class="pointer-events-none fixed inset-y-0 left-0 z-50 flex h-[100dvh] w-[268px] max-w-[85vw] -translate-x-full shrink-0 flex-col overflow-hidden border-r border-[#CBD5E1] bg-white opacity-0 shadow-2xl lg:pointer-events-auto lg:static lg:h-auto lg:max-w-none lg:translate-x-0 lg:opacity-100 lg:shadow-[2px_0_14px_rgba(17,36,40,0.04)]"
            >
                {{-- Header Brand Sidebar --}}
                <div
                    :class="sidebarCollapsed ? 'justify-center gap-1.5 px-2' : 'justify-between px-4'"
                    class="flex h-14 shrink-0 flex-row items-center border-b border-[#E4E4E7] transition-[padding,gap] duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
                >
                    <button
                        type="button"
                        @click="selectMenu('Dashboard')"
                        class="group flex items-center justify-center gap-2.5 overflow-hidden text-left cursor-pointer"
                        aria-label="Kembali ke Dashboard"
                    >
                        <span x-show="!sidebarCollapsed" class="flex items-center">
                            <img
                                src="{{ asset('images/yudindo-logo.png') }}"
                                alt="Yudindo Elektrik"
                                class="h-8 w-auto object-contain transition-transform duration-300 group-hover:scale-105 dark:hidden"
                            >
                            <img
                                src="{{ asset('images/logo-footer-transparent.png') }}"
                                alt="Yudindo Elektrik"
                                class="hidden h-8 w-auto object-contain transition-transform duration-300 group-hover:scale-105 dark:block"
                            >
                        </span>
                        <span x-show="sidebarCollapsed" x-cloak class="flex items-center justify-center">
                            <img
                                src="{{ asset('images/favicon.png') }}"
                                alt="Yudindo Elektrik"
                                class="h-7 w-7 shrink-0 rounded-lg object-contain transition-transform duration-300 group-hover:scale-105 dark:hidden"
                            >
                            <img
                                src="{{ asset('images/footer.png') }}"
                                alt="Yudindo Elektrik"
                                class="hidden h-7 w-7 shrink-0 rounded-lg object-contain transition-transform duration-300 group-hover:scale-105 dark:block"
                            >
                        </span>
                    </button>

                    <button
                        type="button"
                        @click="sidebarCollapsed = !sidebarCollapsed"
                        :class="sidebarCollapsed ? 'h-6 w-6' : 'h-7 w-7'"
                        class="hidden shrink-0 items-center justify-center rounded-lg border border-[#E4E4E7] bg-white text-[#64748B] transition-[width,height,border-color,color,background-color] duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] hover:border-[#0E8A80]/50 hover:text-[#112428] lg:flex cursor-pointer"
                        :title="sidebarCollapsed ? ($store.prefs.isEn ? 'Expand sidebar' : 'Perluas sidebar') : ($store.prefs.isEn ? 'Collapse sidebar' : 'Ciutkan sidebar')"
                        :aria-label="sidebarCollapsed ? ($store.prefs.isEn ? 'Expand sidebar' : 'Perluas sidebar') : ($store.prefs.isEn ? 'Collapse sidebar' : 'Ciutkan sidebar')"
                    >
                        <svg class="h-3.5 w-3.5 transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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
                <div
                    x-show="!sidebarCollapsed"
                    x-transition:enter="transition ease-out duration-250 delay-100"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-120"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="px-3 pt-3 pb-1"
                >
                    <div class="relative flex items-center">
                        <svg class="pointer-events-none absolute left-3 h-3.5 w-3.5 text-[#64748B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            x-ref="sidebarSearchInput"
                            x-model="sidebarSearch"
                            type="text"
                            :placeholder="$store.prefs.pick('Cari menu...', 'Search menu...')"
                            placeholder="Cari menu..."
                            class="w-full rounded-xl border border-[#E4E4E7] bg-white py-1.5 pl-8 pr-11 text-xs text-[#112428] placeholder-[#64748B] focus:border-[#0E8A80] focus:outline-none"
                        >
                        <span class="pointer-events-none absolute right-2 rounded border border-[#E4E4E7] bg-[#FAFAFA] px-1.5 py-0.5 text-[10px] font-medium text-[#64748B]">
                            ⌘K
                        </span>
                    </div>
                </div>

                {{-- Navigation Groups (Scrollable smoothly on mobile & desktop) --}}
                <nav
                    data-lenis-prevent
                    @wheel.stop
                    class="min-h-0 flex-1 space-y-5 overflow-y-auto overflow-x-hidden overscroll-contain px-3 py-3 [-webkit-overflow-scrolling:touch]"
                >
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
                            <li x-show="menuMatches('Manajemen Produk') || menuMatches('Semua Produk') || menuMatches('Stok Menipis')">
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
                                        <span x-show="!sidebarCollapsed" class="truncate" x-text="menuLabel('Manajemen Produk')">Manajemen Produk</span>
                                    </span>
                                    <span x-show="!sidebarCollapsed" class="rounded-md bg-[#F4F4F5] px-1.5 py-0.5 text-[10px] font-semibold tabular-nums text-[#112428]" x-text="products.length"></span>
                                </button>

                                {{-- Tree-line submenu --}}
                                <div
                                    x-show="!sidebarCollapsed"
                                    x-transition:enter="transition ease-out duration-250 delay-100"
                                    x-transition:enter-start="opacity-0 -translate-y-1"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    x-transition:leave="transition ease-in duration-100"
                                    x-transition:leave-start="opacity-100"
                                    x-transition:leave-end="opacity-0"
                                    class="relative ml-4 mt-1.5 space-y-1 border-l border-[#CBD5E1] pl-3 dark:border-[#1E3640]"
                                >
                                    <button
                                        type="button"
                                        @click="selectMenu('Manajemen Produk', 'all')"
                                        :class="activeMenu === 'Manajemen Produk' && productFilterMode === 'all'
                                            ? 'border-[#0E8A80]/30 bg-[#0E8A80]/10 font-semibold text-[#0E8A80] shadow-2xs dark:border-[#2DD4BF]/30 dark:bg-[#0E8A80]/20 dark:text-[#2DD4BF]'
                                            : 'border-transparent text-[#64748B] hover:border-[#E4E4E7] hover:bg-[#F8FAFC] hover:text-[#112428] dark:hover:border-[#1E3640] dark:hover:bg-[#0D262D] dark:hover:text-[#F4F4F1]'"
                                        class="relative flex w-full items-center justify-between rounded-lg border px-2.5 py-1.5 text-[11px] transition-all cursor-pointer"
                                    >
                                        <span class="absolute -left-3 top-1/2 h-px w-2.5 bg-[#CBD5E1] dark:bg-[#1E3640]"></span>
                                        <span class="flex items-center gap-1.5 truncate">
                                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#0E8A80]"></span>
                                            <span class="truncate" x-text="$store.prefs.pick('Semua Produk', 'All Products')">Semua Produk</span>
                                        </span>
                                        <span
                                            :class="activeMenu === 'Manajemen Produk' && productFilterMode === 'all'
                                                ? 'bg-[#0E8A80] text-white'
                                                : 'bg-[#F1F5F7] text-[#475569] dark:bg-[#0D262D] dark:text-slate-300'"
                                            class="ml-2 shrink-0 rounded-md px-1.5 py-0.5 tabular-nums text-[10px] font-semibold"
                                            x-text="products.length"
                                        ></span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="selectMenu('Manajemen Produk', 'low_stock')"
                                        :class="activeMenu === 'Manajemen Produk' && productFilterMode === 'low_stock'
                                            ? 'border-[#F43F5E]/35 bg-[#F43F5E]/10 font-semibold text-[#E11D48] shadow-2xs dark:border-[#FB7185]/35 dark:bg-[#F43F5E]/20 dark:text-[#FDA4AF]'
                                            : 'border-transparent text-[#64748B] hover:border-[#F43F5E]/25 hover:bg-[#FFF1F2] hover:text-[#E11D48] dark:hover:border-[#FB7185]/25 dark:hover:bg-[#F43F5E]/10 dark:hover:text-[#FDA4AF]'"
                                        class="relative flex w-full items-center justify-between rounded-lg border px-2.5 py-1.5 text-[11px] transition-all cursor-pointer"
                                    >
                                        <span class="absolute -left-3 top-1/2 h-px w-2.5 bg-[#CBD5E1] dark:bg-[#1E3640]"></span>
                                        <span class="flex items-center gap-1.5 truncate">
                                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#F43F5E]"></span>
                                            <span class="truncate" x-text="$store.prefs.pick('Stok Menipis', 'Low Stock')">Stok Menipis</span>
                                        </span>
                                        <span
                                            :class="activeMenu === 'Manajemen Produk' && productFilterMode === 'low_stock'
                                                ? 'bg-[#E11D48] text-white'
                                                : 'bg-[#F43F5E]/12 text-[#E11D48] dark:bg-[#F43F5E]/20 dark:text-[#FDA4AF]'"
                                            class="ml-2 shrink-0 rounded-md px-1.5 py-0.5 tabular-nums text-[10px] font-semibold"
                                            x-text="lowStockCount()"
                                        ></span>
                                    </button>
                                </div>
                            </li>

                            @if ($isAdmin)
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
                                    <span x-show="!sidebarCollapsed" class="truncate" x-text="menuLabel('Kategori Produk')">Kategori Produk</span>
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
                                    <span x-show="!sidebarCollapsed" class="truncate" x-text="menuLabel('Brand / Merek')">Brand / Merek</span>
                                </button>
                            </li>

                            @endif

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
                                        <span x-show="!sidebarCollapsed" class="truncate" x-text="menuLabel('Manajemen Stok')">Manajemen Stok</span>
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
                                        <span x-show="!sidebarCollapsed" class="truncate" x-text="menuLabel('Pesanan')">Pesanan</span>
                                    </span>
                                    <span x-show="!sidebarCollapsed" class="flex items-center gap-1">
                                        <span
                                            x-show="pendingAccCount() > 0"
                                            class="rounded-md bg-amber-500 px-1.5 py-0.5 text-[10px] font-bold tabular-nums text-white"
                                            x-text="pendingAccCount() + ' ACC'"
                                        ></span>
                                        <span
                                            x-show="pendingAccCount() === 0"
                                            class="rounded-md bg-[#0E8A80]/15 px-1.5 py-0.5 text-[10px] font-bold tabular-nums text-[#0E8A80]"
                                            x-text="orders.length"
                                        ></span>
                                    </span>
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
                                    <span x-show="!sidebarCollapsed" class="truncate" x-text="menuLabel('Pelanggan')">Pelanggan</span>
                                </button>
                            </li>

                            @if ($isAdmin)
                            {{-- 7b. Pegawai --}}
                            <li x-show="menuMatches('Pegawai') || menuMatches('Manajemen Pegawai')">
                                <button
                                    type="button"
                                    @click="selectMenu('Pegawai')"
                                    :class="activeMenu === 'Pegawai'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <span class="flex items-center gap-2.5 overflow-hidden">
                                        <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Pegawai' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <span x-show="!sidebarCollapsed" class="truncate" x-text="menuLabel('Pegawai')">Pegawai</span>
                                    </span>
                                    <span x-show="!sidebarCollapsed" class="rounded-md bg-[#F4F4F5] px-1.5 py-0.5 text-[10px] font-semibold tabular-nums text-[#112428]" x-text="employees.length"></span>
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
                                    <span x-show="!sidebarCollapsed" class="truncate" x-text="menuLabel('Promo & Diskon')">Promo &amp; Diskon</span>
                                </button>
                            </li>

                            @endif

                            {{-- 9. Ulasan Produk --}}
                            <li x-show="menuMatches('Ulasan Produk')">
                                <button
                                    type="button"
                                    @click="selectMenu('Ulasan Produk')"
                                    :class="activeMenu === 'Ulasan Produk'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <span class="flex items-center gap-2.5 overflow-hidden">
                                        <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Ulasan Produk' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                        </svg>
                                        <span x-show="!sidebarCollapsed" class="truncate" x-text="menuLabel('Ulasan Produk')">Ulasan Produk</span>
                                    </span>
                                    <span x-show="!sidebarCollapsed" class="rounded-md bg-[#F4F4F5] px-1.5 py-0.5 text-[10px] font-semibold tabular-nums text-[#112428]" x-text="reviews.length"></span>
                                </button>
                            </li>

                            @if ($isAdmin)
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
                                    <span x-show="!sidebarCollapsed" class="truncate" x-text="menuLabel('Laporan')">Laporan</span>
                                </button>
                            </li>
                            @endif
                        </ul>
                    </div>

                    @if ($isAdmin)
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
                                    <span x-show="!sidebarCollapsed" class="truncate" x-text="menuLabel('Pengaturan Toko')">Pengaturan Toko</span>
                                </button>
                            </li>
                            {{-- 12. Audit Log Aktivitas --}}
                            <li x-show="menuMatches('Audit Log')">
                                <button
                                    type="button"
                                    @click="selectMenu('Audit Log'); refreshAuditLogs()"
                                    :class="activeMenu === 'Audit Log'
                                        ? 'bg-white border border-[#E4E4E7] shadow-2xs text-[#112428] font-semibold'
                                        : 'border border-transparent text-[#64748B] hover:bg-white/70 hover:text-[#112428]'"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs transition-all cursor-pointer"
                                >
                                    <svg class="h-4 w-4 shrink-0" :class="activeMenu === 'Audit Log' ? 'text-[#0E8A80]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                    </svg>
                                    <span x-show="!sidebarCollapsed" class="truncate" x-text="menuLabel('Audit Log')">Audit Log</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                    @endif
                </nav>

                {{-- Profile Card --}}
                <div class="shrink-0 border-t border-[#E4E4E7] p-3">
                    <div
                        :class="sidebarCollapsed ? 'justify-center p-1.5' : 'gap-2.5 p-2.5'"
                        class="flex items-center rounded-xl border border-[#E4E4E7] bg-white transition-colors"
                    >
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0E8A80] text-xs font-bold text-white">
                            {{ $userInitials }}
                        </div>
                        <div x-show="!sidebarCollapsed" class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5">
                                <p class="truncate text-xs font-semibold text-[#112428]">{{ $userName }}</p>
                                <span class="shrink-0 rounded-md px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider {{ $isAdmin ? 'bg-[#0E8A80]/15 text-[#0E8A80]' : 'bg-amber-500/15 text-amber-700 dark:text-amber-300' }}">{{ $userRoleLabel }}</span>
                            </div>
                            <p class="truncate text-[11px] text-[#64748B]">{{ $userEmail }}</p>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Main Content Area --}}
            <div class="flex min-w-0 flex-1 flex-col overflow-x-hidden">
                {{-- Top Breadcrumb Bar --}}
                <header class="sticky top-0 z-30 flex h-14 items-center justify-between gap-2 border-b border-[#CBD5E1] bg-white/95 px-3 shadow-[0_1px_6px_rgba(17,36,40,0.04)] backdrop-blur-xs sm:px-6">
                    <div class="flex min-w-0 flex-1 items-center gap-2">
                        <button
                            type="button"
                            @click="mobileSidebarOpen = !mobileSidebarOpen"
                            :aria-expanded="mobileSidebarOpen.toString()"
                            class="group flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#E4E4E7] text-[#112428] transition-all duration-200 hover:border-[#0E8A80]/50 hover:text-[#0E8A80] active:scale-90 lg:hidden cursor-pointer"
                            aria-label="Buka menu"
                        >
                            <span class="relative flex h-3.5 w-4 flex-col items-center justify-between" aria-hidden="true">
                                <span
                                    :class="mobileSidebarOpen ? 'translate-y-[6px] rotate-45' : ''"
                                    class="block h-[1.75px] w-4 origin-center rounded-full bg-current transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
                                ></span>
                                <span
                                    :class="mobileSidebarOpen ? 'scale-x-0 opacity-0' : 'scale-x-100 opacity-100'"
                                    class="block h-[1.75px] w-4 origin-center rounded-full bg-current transition-all duration-200 ease-out"
                                ></span>
                                <span
                                    :class="mobileSidebarOpen ? '-translate-y-[6px] -rotate-45' : ''"
                                    class="block h-[1.75px] w-4 origin-center rounded-full bg-current transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
                                ></span>
                            </span>
                        </button>

                        <svg class="hidden h-4 w-4 shrink-0 text-[#64748B] sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <div class="flex min-w-0 items-center gap-1.5 text-xs">
                            <span class="hidden text-[#64748B] sm:inline">Overview</span>
                            <span class="hidden text-[#CBD5E1] sm:inline">/</span>
                            <span class="truncate font-semibold text-[#112428]" x-text="menuLabel(activeMenu)"></span>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
                        {{-- Shared language + dark / light mode controls --}}
                        <x-prefs-toggles />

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
                                class="absolute right-0 mt-2 w-[min(20rem,calc(100vw-1.5rem))] rounded-2xl border border-[#E4E4E7] bg-white p-3 shadow-lg"
                            >
                                <div class="mb-2 flex items-center justify-between px-1">
                                    <span class="text-xs font-semibold text-[#112428]" x-text="$store.prefs.pick('Notifikasi Gerai Pedungan', 'Pedungan Store Notifications')">Notifikasi Gerai Pedungan</span>
                                    <span class="rounded-full bg-[#0E8A80]/10 px-2 py-0.5 text-[10px] font-semibold text-[#0E8A80]">Live</span>
                                </div>
                                <div class="space-y-2">
                                    <template x-for="item in activities.slice(0, 3)" :key="item.id">
                                        <div class="rounded-xl bg-[#FAFAFA] p-2.5 text-xs">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="truncate font-semibold text-[#112428]" x-text="item.title"></span>
                                                <span class="shrink-0 text-[10px] text-[#64748B]" x-text="item.time"></span>
                                            </div>
                                            <p class="mt-0.5 text-[11px] text-[#64748B]" x-text="item.detail"></p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        @if ($isAdmin)
                        {{-- Quick Settings (Desktop) --}}
                        <button
                            type="button"
                            @click="selectMenu('Pengaturan Toko')"
                            class="hidden h-8 w-8 items-center justify-center rounded-xl border border-[#E4E4E7] bg-white text-[#64748B] transition-colors hover:text-[#112428] sm:flex cursor-pointer"
                            title="Pengaturan Toko"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                        @endif

                        {{-- View public site --}}
                        <a
                            href="{{ route('home') }}"
                            class="flex h-8 items-center gap-1.5 rounded-xl border border-[#E4E4E7] bg-white px-2 text-xs font-semibold text-[#112428] transition-all duration-200 hover:border-[#0E8A80]/40 hover:text-[#0E8A80] sm:px-2.5"
                            title="Lihat situs publik Yudindo Elektrik"
                        >
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9S14.5 18.3 12 21c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z" />
                            </svg>
                            <span class="hidden sm:inline" x-text="$store.prefs.t('ui.openSite')">Lihat Situs</span>
                        </a>

                        {{-- Logout --}}
                        <form x-ref="logoutForm" method="POST" action="{{ route('logout') }}" @submit.prevent="confirmLogout()">
                            @csrf
                            <button
                                type="submit"
                                class="flex h-8 items-center gap-1.5 rounded-xl border border-[#E4E4E7] bg-white px-2 text-xs font-semibold text-[#B23A12] transition-all duration-200 hover:border-[#B23A12]/40 hover:bg-[#FDF1EC] dark:hover:bg-[#B23A12]/15 sm:px-2.5 cursor-pointer"
                                title="Keluar ke halaman login"
                            >
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span class="hidden sm:inline" x-text="$store.prefs.t('nav.logout')">Logout</span>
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
                    <div class="dash-rise flex flex-col justify-between gap-4 px-4 pt-5 pb-4 sm:flex-row sm:items-center sm:px-6 sm:pt-6 sm:pb-5">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick(@js('Selamat datang, ' . $userName . ' 👋'), @js('Welcome back, ' . $userName . ' 👋'))">Selamat datang, {{ $userName }} 👋</h1>
                                @if (! $isAdmin)
                                    <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-amber-700 dark:text-amber-300">Akses Pegawai</span>
                                @endif
                            </div>
                            @if ($isAdmin)
                                <p class="mt-1 text-xs text-[#64748B]" x-text="$store.prefs.pick('Berikut ringkasan performa penjualan unit elektronik, ACC pesanan WhatsApp, pegawai aktif, dan stok gerai Pedungan.', 'Here is your overview of electronics sales performance, WhatsApp order approvals, active staff, and Pedungan store stock.')">
                                    Berikut ringkasan performa penjualan unit elektronik, ACC pesanan WhatsApp, pegawai aktif, dan stok gerai Pedungan.
                                </p>
                            @else
                                <p class="mt-1 text-xs text-[#64748B]" x-text="$store.prefs.pick('Pantau pesanan aktif, konfirmasi pesanan WhatsApp, pelanggan, dan ketersediaan stok gerai Pedungan.', 'Monitor active orders, WhatsApp order approvals, customers, and Pedungan store stock availability.')">
                                    Pantau pesanan aktif, konfirmasi pesanan WhatsApp, pelanggan, dan ketersediaan stok gerai Pedungan.
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2.5">
                            <select
                                x-model="dashboardPeriod"
                                class="rounded-xl border border-[#CBD5E1] bg-white px-3 py-2 text-xs font-medium text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                            >
                                <option value="Minggu ini" x-text="$store.prefs.pick('Minggu ini', 'This week')">Minggu ini</option>
                                <option value="Bulan ini" x-text="$store.prefs.pick('Bulan ini', 'This month')">Bulan ini</option>
                                <option value="Hari ini" x-text="$store.prefs.pick('Hari ini', 'Today')">Hari ini</option>
                            </select>

                            @if ($isAdmin)
                                <button
                                    type="button"
                                    @click="openProductModal()"
                                    class="dash-add-btn rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] cursor-pointer"
                                    x-text="$store.prefs.pick('+ Tambah Produk', '+ Add Product')"
                                >
                                    + Tambah Produk
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Asymmetric Main Grid --}}
                    <div class="grid grid-cols-1 gap-5 px-4 pb-8 sm:px-6 xl:grid-cols-12">
                        {{-- Left-Center Column --}}
                        <div class="space-y-5 xl:col-span-8">
                            {{-- KPI Cards with Mini Sparkline SVG --}}
                            <div class="grid grid-cols-1 gap-4 {{ $isAdmin ? 'md:grid-cols-3' : 'md:grid-cols-2' }}">
                                {{-- KPI 1: Total Produk --}}
                                <div class="dash-rise dash-card-hover flex items-center justify-between rounded-2xl border border-[#E4E4E7] border-t-[3px] border-t-[#0E8A80] bg-white p-5 shadow-[0_2px_10px_rgba(17,36,40,0.05)]" style="animation-delay: 60ms">
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]" x-text="$store.prefs.pick('Total Produk', 'Total Products')">Total Produk</p>
                                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#112428]" x-text="products.length + ($store.prefs.isEn ? ' Items' : ' Produk')">{{ count($catalogProducts ?? []) }} Produk</p>
                                        <p class="mt-1.5 text-[11px] font-bold text-[#0E8A80]" x-text="totalStockUnits() + ($store.prefs.isEn ? ' units ready in store' : ' unit stok siap kirim')"></p>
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

                                @if ($isAdmin)
                                {{-- KPI 2: Pendapatan --}}
                                <div class="dash-rise dash-card-hover flex items-center justify-between rounded-2xl border border-[#E4E4E7] border-t-[3px] border-t-[#112428] bg-white p-5 shadow-[0_2px_10px_rgba(17,36,40,0.05)]" style="animation-delay: 120ms">
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]" x-text="revenueHeadingLabel()"></p>
                                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#112428]" x-text="currentPeriodMetrics().revenue"></p>
                                        <p class="mt-1.5 text-[11px] font-semibold" :class="deltaToneClass(currentPeriodMetrics().revenueDeltaTone)" x-text="currentPeriodMetrics().revenueDelta"></p>
                                    </div>
                                    <svg class="h-12 w-20 shrink-0" viewBox="0 0 88 48" fill="none">
                                        <defs>
                                            <linearGradient id="sparkTeal2" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0%" stop-color="#0E8A80" stop-opacity="0.22" />
                                                <stop offset="100%" stop-color="#0E8A80" stop-opacity="0" />
                                            </linearGradient>
                                        </defs>
                                        <path :d="sparklineAreaPath(revenueSparklineValues())" fill="url(#sparkTeal2)" />
                                        <path :d="sparklineLinePath(revenueSparklineValues())" stroke="#0E8A80" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                @endif

                                {{-- KPI 3: Total Pelanggan Bulanan --}}
                                <div class="dash-rise dash-card-hover flex items-center justify-between rounded-2xl border border-[#E4E4E7] border-t-[3px] border-t-[#0E8A80] bg-white p-5 shadow-[0_2px_10px_rgba(17,36,40,0.05)]" style="animation-delay: 180ms">
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]" x-text="$store.prefs.pick('Total Pelanggan Bulanan', 'Monthly Customers')">Total Pelanggan Bulanan</p>
                                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#112428]" x-text="customerKpiMetrics().monthlyCount + ($store.prefs.isEn ? ' Customers' : ' Pelanggan')"></p>
                                        <p class="mt-1.5 text-[11px] font-bold" :class="deltaToneClass(customerKpiMetrics().deltaTone)" x-text="customerKpiMetrics().delta"></p>
                                    </div>
                                    <svg class="h-12 w-20 shrink-0" viewBox="0 0 88 48" fill="none">
                                        <defs>
                                            <linearGradient id="sparkQuality" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0%" stop-color="#0E8A80" stop-opacity="0.22" />
                                                <stop offset="100%" stop-color="#0E8A80" stop-opacity="0" />
                                            </linearGradient>
                                        </defs>
                                        <path :d="sparklineAreaPath(customerSparklineValues())" fill="url(#sparkQuality)" />
                                        <path :d="sparklineLinePath(customerSparklineValues())" stroke="#0E8A80" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>

                            {{-- Middle Card: Tren Volume Penjualan --}}
                            <div class="rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <h2 class="text-sm font-semibold text-[#112428]" x-text="$store.prefs.pick('Tren Volume Penjualan', 'Sales Volume Trend')">Tren Volume Penjualan</h2>
                                        <div class="mt-2 flex flex-wrap items-baseline gap-2.5">
                                            <span class="text-3xl font-extrabold tracking-tight tabular-nums text-[#112428]" x-text="currentPeriodMetrics().totalUnits + ($store.prefs.isEn ? ' Units' : ' Unit')"></span>
                                            <span class="text-xs font-semibold" :class="deltaToneClass(currentPeriodMetrics().unitsDeltaTone)" x-text="currentPeriodMetrics().unitsDelta"></span>
                                            <span class="text-[11px] font-medium text-[#64748B]" x-text="'• ' + currentPeriodMetrics().activeOrders + ($store.prefs.isEn ? ' orders' : ' pesanan')"></span>
                                        </div>
                                    </div>

                                    <select
                                        x-model="dashboardPeriod"
                                        class="rounded-full border border-[#E4E4E7] bg-[#FAFAFA] px-3 py-1.5 text-xs font-medium text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                                    >
                                        <option value="Minggu ini" x-text="$store.prefs.pick('Minggu ini', 'This week')">Minggu ini</option>
                                        <option value="Bulan ini" x-text="$store.prefs.pick('Bulan ini', 'This month')">Bulan ini</option>
                                        <option value="Hari ini" x-text="$store.prefs.pick('Hari ini', 'Today')">Hari ini</option>
                                    </select>
                                </div>

                                {{-- Scrollable / Draggable Date-Based Bar Chart (Real Database Data) --}}
                                <div class="relative mt-6 flex items-stretch gap-3">
                                    {{-- Left/Main Scrollable Bar Area --}}
                                    <div class="relative min-w-0 flex-1 overflow-hidden">
                                        {{-- Subtle Horizontal Background Gridlines --}}
                                        <div class="pointer-events-none absolute inset-x-0 top-4 bottom-8 flex flex-col justify-between">
                                            <div class="border-b border-[#F4F4F1] dark:border-slate-800/70"></div>
                                            <div class="border-b border-[#F4F4F1] dark:border-slate-800/70"></div>
                                            <div class="border-b border-[#F4F4F1] dark:border-slate-800/70"></div>
                                            <div class="border-b border-[#F4F4F1] dark:border-slate-800/70"></div>
                                            <div class="border-b border-[#E2E8F0] dark:border-slate-700/80"></div>
                                        </div>

                                        {{-- Active Bar Horizontal Dashed Reference Line --}}
                                        <div
                                            class="pointer-events-none absolute inset-x-0 z-10 border-t border-dashed border-[#64748B]/75 transition-[bottom] duration-200 dark:border-[#2DD4BF]/60"
                                            :style="'bottom: ' + activeChartLineBottomPx() + 'px'"
                                        ></div>

                                        {{-- Draggable & Horizontally Scrollable Bars --}}
                                        <div
                                            x-ref="chartScroller"
                                            @mousedown="startChartDrag($event)"
                                            @mousemove="moveChartDrag($event)"
                                            @mouseup="endChartDrag()"
                                            @mouseleave="endChartDrag()"
                                            @wheel.prevent="wheelChart($event)"
                                            class="no-scrollbar relative z-20 flex h-56 select-none items-end gap-2.5 overflow-x-auto pb-1 pt-6 sm:gap-3 cursor-grab active:cursor-grabbing"
                                        >
                                            <template x-for="bar in currentChartData()" :key="dashboardPeriod + '-' + bar.date">
                                                <div
                                                    @mouseenter="hoveredChartDay = bar.date"
                                                    @mouseleave="hoveredChartDay = null"
                                                    @click="if (!chartMoved) selectedChartDay = bar.date"
                                                    class="group relative flex h-full min-w-[52px] flex-1 shrink-0 flex-col items-center justify-end sm:min-w-[58px]"
                                                >
                                                    {{-- Bar Track --}}
                                                    <div class="relative flex h-44 w-full items-end justify-center">
                                                        <div
                                                            :style="'height: ' + chartBarHeightPct(bar.units) + '%'"
                                                            :class="activeChartDate() === bar.date
                                                                ? (bar.units > 0
                                                                    ? 'bg-gradient-to-b from-[#0D262D] via-[#112428] to-[#0B171B] shadow-[0_8px_20px_rgba(17,36,40,0.22)] dark:from-[#14B8A6] dark:via-[#0E8A80] dark:to-[#0F766E]'
                                                                    : 'bg-[#112428]/55 dark:bg-[#14B8A6]/60')
                                                                : (bar.units > 0
                                                                    ? 'bg-gradient-to-b from-[#CBD5E1] to-[#E2E8F0]/80 group-hover:from-[#94A3B8] group-hover:to-[#CBD5E1] dark:from-[#1E2F38] dark:to-[#131E24] dark:group-hover:from-[#29404C]'
                                                                    : 'bg-[#E5E7EB]/70 group-hover:bg-[#CBD5E1] dark:bg-[#1E2F38]/55')"
                                                            class="relative w-full rounded-xl transition-all duration-200"
                                                        >
                                                            {{-- Speech-Bubble Tooltip Pill + Active Dot --}}
                                                            <div
                                                                x-show="activeChartDate() === bar.date"
                                                                x-transition.opacity.duration.150ms
                                                                class="pointer-events-none absolute -top-2.5 left-1/2 z-30 -translate-x-1/2 -translate-y-full whitespace-nowrap rounded-lg bg-[#112428] px-2.5 py-1 text-[11px] font-semibold tabular-nums text-white shadow-md dark:bg-[#0E8A80]"
                                                                x-text="formatChartTooltip(bar)"
                                                            ></div>
                                                            <span
                                                                x-show="activeChartDate() === bar.date"
                                                                class="pointer-events-none absolute -top-1 left-1/2 h-2 w-2 -translate-x-1/2 rounded-full bg-[#112428] ring-2 ring-white dark:bg-[#2DD4BF] dark:ring-[#131E24]"
                                                            ></span>
                                                        </div>
                                                    </div>

                                                    {{-- Date Label --}}
                                                    <span
                                                        :class="activeChartDate() === bar.date ? 'font-bold text-[#112428] dark:text-[#2DD4BF]' : 'font-medium text-[#64748B] dark:text-slate-400'"
                                                        class="mt-2.5 whitespace-nowrap text-[10.5px] tabular-nums"
                                                        x-text="bar.date"
                                                    ></span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                    {{-- Right-Side Y-Axis Scale Labels --}}
                                    <div class="flex w-9 shrink-0 flex-col justify-between pt-4 pb-8 text-right text-[10.5px] font-medium tabular-nums text-[#94A3B8] dark:text-slate-500">
                                        <template x-for="tick in chartAxisTicks()" :key="tick">
                                            <span x-text="tick"></span>
                                        </template>
                                    </div>
                                </div>
                                <p class="mt-2 text-right text-[10px] text-[#94A3B8]" x-text="$store.prefs.pick('Geser grafik ke kiri/kanan untuk melihat tanggal lainnya', 'Drag or scroll horizontally to view more dates')">Geser grafik ke kiri/kanan untuk melihat tanggal lainnya</p>
                            </div>
                        </div>

                        {{-- Right Column: Aktivitas Terkini (Matches left column height on desktop, never shifts across tabs) --}}
                        <div class="xl:col-span-4 xl:relative">
                            <div x-data="{ panelTab: 'konfirmasi' }" class="flex h-[520px] flex-col overflow-hidden rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)] xl:absolute xl:inset-0 xl:h-auto">
                                <div class="flex shrink-0 items-center justify-between gap-2">
                                    <div>
                                        <h2 class="text-sm font-semibold text-[#112428]" x-text="$store.prefs.pick('Aktivitas Terkini', 'Recent Activity')">Aktivitas Terkini</h2>
                                        <p class="text-[11px] text-[#64748B]" x-text="$store.prefs.pick('Konfirmasi pesanan & update terbaru gerai', 'Order approvals & latest store updates')">Konfirmasi pesanan &amp; update terbaru gerai</p>
                                    </div>
                                    <span
                                        x-show="pendingAccCount() > 0"
                                        class="inline-flex shrink-0 items-center gap-1 rounded-full bg-amber-500/15 px-2.5 py-0.5 text-[10px] font-bold text-amber-700 dark:text-amber-300"
                                        x-text="pendingAccCount() + ($store.prefs.isEn ? ' Pending' : ' Menunggu ACC')"
                                    ></span>
                                    <span
                                        x-show="pendingAccCount() === 0"
                                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#FAFAFA] text-[#64748B]"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    </span>
                                </div>

                                {{-- Panel Switcher: Konfirmasi Pesanan & Update Terbaru --}}
                                <div class="mt-3 grid shrink-0 grid-cols-2 gap-1.5 rounded-xl bg-[#F4F4F5] p-1">
                                    <button
                                        type="button"
                                        @click="panelTab = 'konfirmasi'"
                                        :class="panelTab === 'konfirmasi' ? 'bg-[#112428] text-white font-semibold' : 'text-[#64748B] hover:text-[#112428]'"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-lg py-1.5 text-xs transition-colors cursor-pointer"
                                    >
                                        <span x-text="$store.prefs.pick('Konfirmasi Pesanan', 'Order Approvals')">Konfirmasi Pesanan</span>
                                        <span
                                            x-show="pendingAccCount() > 0"
                                            class="inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-[#0E8A80] px-1 text-[10px] font-bold text-white tabular-nums"
                                            x-text="pendingAccCount()"
                                        ></span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="panelTab = 'aktivitas'"
                                        :class="panelTab === 'aktivitas' ? 'bg-[#112428] text-white font-semibold' : 'text-[#64748B] hover:text-[#112428]'"
                                        class="rounded-lg py-1.5 text-xs transition-colors cursor-pointer"
                                        x-text="$store.prefs.pick('Update Terbaru', 'Latest Updates')"
                                    >
                                        Update Terbaru
                                    </button>
                                </div>

                                {{-- Tab 1: Persetujuan (ACC) Pesanan WhatsApp --}}
                                <div
                                    x-show="panelTab === 'konfirmasi'"
                                    x-transition:enter="dash-tab-enter"
                                    x-transition:enter-start="dash-tab-from"
                                    x-transition:enter-end="dash-tab-to"
                                    class="mt-3 flex min-h-0 flex-1 flex-col overflow-hidden"
                                >
                                    <div class="flex shrink-0 items-center justify-between gap-2">
                                        <h3 class="text-xs font-bold text-[#112428]" x-text="$store.prefs.pick('Persetujuan (ACC) Pesanan WhatsApp', 'WhatsApp Order Approvals')">Persetujuan (ACC) Pesanan WhatsApp</h3>
                                        <button
                                            type="button"
                                            @click="selectMenu('Pesanan')"
                                            class="text-[11px] font-semibold text-[#0E8A80] hover:underline cursor-pointer"
                                            x-text="$store.prefs.pick('Kelola Semua →', 'Manage All →')"
                                        >
                                            Kelola Semua &rarr;
                                        </button>
                                    </div>

                                    <div x-show="whatsappCheckoutOrders().length === 0" class="mt-3 flex flex-1 items-center justify-center rounded-xl border border-dashed border-[#CBD5E1] bg-[#F8F8F6] px-4 py-8 text-center text-xs text-[#64748B]" x-text="$store.prefs.pick('Belum ada pesanan baru dari Checkout via WhatsApp. Pesanan baru akan muncul di sini untuk di-ACC.', 'No new WhatsApp checkout orders yet. Incoming orders will appear here for approval.')">
                                        Belum ada pesanan baru dari Checkout via WhatsApp. Pesanan baru akan muncul di sini untuk di-ACC.
                                    </div>

                                    <div x-show="whatsappCheckoutOrders().length > 0" class="mt-3 min-h-0 flex-1 space-y-2.5 overflow-y-auto pr-1">
                                        <template x-for="waOrder in whatsappCheckoutOrders().slice(0, 6)" :key="'acc-' + waOrder.id">
                                            <div class="rounded-xl border border-[#E2E8F0] bg-[#F8F8F6] p-3 transition-colors hover:border-[#0E8A80]/45">
                                                <div class="flex items-start justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <div class="flex flex-wrap items-center gap-1.5">
                                                            <span class="font-mono text-[11px] font-extrabold text-[#112428]" x-text="waOrder.id"></span>
                                                            <span
                                                                :class="orderStatusBadge(waOrder.status)"
                                                                class="rounded-full px-2 py-0.5 text-[9.5px] font-bold"
                                                                x-text="waOrder.status"
                                                            ></span>
                                                        </div>
                                                        <p class="mt-1 line-clamp-1 text-xs font-bold text-[#112428]" x-text="waOrder.product"></p>
                                                        <p class="mt-0.5 text-[10.5px] text-[#64748B]" x-text="waOrder.customer + ' • ' + waOrder.date + (waOrder.time ? ' ' + waOrder.time : '')"></p>
                                                    </div>
                                                    <p class="shrink-0 text-xs font-extrabold tabular-nums text-[#0E8A80]" x-text="formatRupiah(waOrder.total)"></p>
                                                </div>

                                                <div class="mt-2.5 flex items-center justify-between gap-2 border-t border-[#E2E8F0] pt-2.5">
                                                    <span class="truncate text-[10px] font-medium text-[#64748B]" x-text="waOrder.with_installation ? '+ Instalasi Rapi' : 'Ambil / Kirim'"></span>
                                                    <div class="flex shrink-0 items-center gap-1.5">
                                                        <button
                                                            type="button"
                                                            @click="approveOrder(waOrder.id)"
                                                            :disabled="waOrder.status === 'Diterima'"
                                                            :class="waOrder.status === 'Diterima'
                                                                ? 'bg-[#0E8A80]/20 text-[#0E8A80] cursor-default'
                                                                : 'bg-[#0E8A80] text-white hover:bg-[#0F766E] cursor-pointer shadow-xs'"
                                                            class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-[10.5px] font-bold transition-colors"
                                                        >
                                                            <span>&#10003;</span>
                                                            <span x-text="waOrder.status === 'Diterima' ? 'Diterima' : 'ACC'"></span>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            @click="rejectOrder(waOrder.id)"
                                                            :disabled="waOrder.status === 'Ditolak'"
                                                            :class="waOrder.status === 'Ditolak'
                                                                ? 'bg-rose-500/20 text-rose-700 dark:text-rose-300 cursor-default'
                                                                : 'border border-rose-300 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white dark:border-rose-500/35 dark:bg-rose-500/15 dark:text-rose-300 dark:hover:bg-rose-600 dark:hover:text-white cursor-pointer'"
                                                            class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-[10.5px] font-bold transition-colors"
                                                        >
                                                            <span>&#10005;</span>
                                                            <span x-text="waOrder.status === 'Ditolak' ? 'Ditolak' : 'Tolak'"></span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                {{-- Tab 2: Update Terbaru Timeline --}}
                                <div
                                    x-cloak
                                    x-show="panelTab === 'aktivitas'"
                                    x-transition:enter="dash-tab-enter"
                                    x-transition:enter-start="dash-tab-from"
                                    x-transition:enter-end="dash-tab-to"
                                    class="mt-3 flex min-h-0 flex-1 flex-col overflow-hidden"
                                >
                                    {{-- 3 Time Filter Tabs --}}
                                    <div class="grid shrink-0 grid-cols-3 gap-1.5 rounded-xl bg-[#F4F4F5] p-1">
                                        <template x-for="tab in ['Hari Ini', 'Kemarin', 'Minggu Ini']" :key="tab">
                                            <button
                                                type="button"
                                                @click="activityTab = tab"
                                                :class="activityTab === tab ? 'bg-[#112428] text-white font-semibold shadow-xs' : 'text-[#64748B] hover:text-[#112428]'"
                                                class="dash-filter-pill rounded-lg py-1.5 text-xs transition-colors cursor-pointer"
                                                x-text="translateActivityTab(tab)"
                                            ></button>
                                        </template>
                                    </div>

                                    {{-- Activity Search --}}
                                    <div class="mt-3 shrink-0">
                                        <input
                                            x-model="activitySearch"
                                            type="text"
                                            :placeholder="$store.prefs.pick('Cari aktivitas...', 'Search activity...')"
                                            placeholder="Cari aktivitas..."
                                            class="w-full rounded-xl border border-[#E4E4E7] bg-[#FAFAFA] px-3 py-2 text-xs text-[#112428] placeholder-[#64748B] focus:border-[#0E8A80] focus:outline-none"
                                        >
                                        <p class="mt-2 text-[11px] font-medium text-[#64748B]">
                                            <span class="tabular-nums font-semibold text-[#112428]" x-text="filteredActivities().length"></span>
                                            <span x-text="activityCountSuffix()"></span>
                                        </p>
                                    </div>

                                    {{-- Vertical Timeline --}}
                                    <div class="mt-3 min-h-0 flex-1 space-y-4 overflow-y-auto pr-1">
                                        <template x-for="(item, idx) in filteredActivities()" :key="`${activityFilterTick}-${item.id}`">
                                            <div class="dash-filter-item flex items-start gap-3" :style="`animation-delay: ${Math.min(idx, 10) * 32}ms`">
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
                                        <div x-show="filteredActivities().length === 0" class="dash-filter-item py-8 text-center text-xs text-[#64748B]">
                                            Tidak ada aktivitas yang cocok.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Full-Width Row: Monitoring Pesanan & Pengiriman --}}
                        <div class="xl:col-span-12">
                            <div class="rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                                    <div>
                                        <h2 class="text-base font-bold text-[#112428]" x-text="$store.prefs.pick('Monitoring Pesanan & Pengiriman', 'Order & Delivery Monitoring')">Monitoring Pesanan &amp; Pengiriman</h2>
                                        <p class="text-xs text-[#64748B]" x-text="$store.prefs.pick('Pantau persetujuan pesanan WhatsApp, pengiriman unit, dan jadwal teknisi Pedungan.', 'Track WhatsApp order approvals, unit deliveries, and Pedungan technician schedules.')">Pantau persetujuan pesanan WhatsApp, pengiriman unit, dan jadwal teknisi Pedungan.</p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <input
                                            x-model="orderSearch"
                                            type="text"
                                            :placeholder="$store.prefs.pick('Cari pesanan...', 'Search orders...')"
                                            placeholder="Cari pesanan..."
                                            class="w-48 rounded-xl border border-[#E4E4E7] bg-[#FAFAFA] px-3 py-1.5 text-xs text-[#112428] placeholder-[#64748B] focus:border-[#0E8A80] focus:outline-none"
                                        >

                                        <select
                                            x-model="orderStatusFilter"
                                            class="rounded-xl border border-[#E4E4E7] bg-white px-3 py-1.5 text-xs font-medium text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                                        >
                                            <option value="all" x-text="$store.prefs.pick('Filter: Semua Status', 'Filter: All Statuses')">Filter: Semua Status</option>
                                            <option value="Menunggu ACC" x-text="$store.prefs.pick('Menunggu ACC', 'Pending Approval')">Menunggu ACC</option>
                                            <option value="Menunggu Pembayaran" x-text="$store.prefs.pick('Menunggu Pembayaran', 'Awaiting Payment')">Menunggu Pembayaran</option>
                                            <option value="Lunas (Midtrans)" x-text="$store.prefs.pick('Lunas (Midtrans)', 'Paid (Midtrans)')">Lunas (Midtrans)</option>
                                            <option value="Diterima" x-text="$store.prefs.pick('Diterima', 'Approved')">Diterima</option>
                                            <option value="Ditolak" x-text="$store.prefs.pick('Ditolak', 'Rejected')">Ditolak</option>
                                            <option value="In Review">In Review</option>
                                            <option value="Proses Instalasi" x-text="$store.prefs.pick('Proses Instalasi', 'Installing')">Proses Instalasi</option>
                                            <option value="Terkirim" x-text="$store.prefs.pick('Terkirim', 'Delivered')">Terkirim</option>
                                        </select>

                                        <a
                                            :href="'{{ route('admin.orders.export') }}' + (orderStatusFilter && orderStatusFilter !== 'all' ? '?status=' + encodeURIComponent(orderStatusFilter) : '')"
                                            class="inline-flex h-8 items-center gap-1.5 rounded-xl border border-[#E4E4E7] bg-white px-3 text-xs font-semibold text-[#112428] transition-colors hover:border-[#0E8A80] hover:text-[#0E8A80]"
                                            title="Unduh laporan pesanan (CSV)"
                                        >
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                                <polyline points="7 10 12 15 17 10" />
                                                <line x1="12" y1="15" x2="12" y2="3" />
                                            </svg>
                                            <span x-text="$store.prefs.pick('Export CSV', 'Export CSV')">Export CSV</span>
                                        </a>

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
                                                <th class="px-3 py-3 cursor-pointer hover:text-[#112428]" @click="sortOrdersBy('priority')">Prioritas ⇅</th>
                                                <th class="px-3 py-3 cursor-pointer hover:text-[#112428]" @click="sortOrdersBy('pic')">PIC / Teknisi ⇅</th>
                                                <th class="px-3 py-3 cursor-pointer hover:text-[#112428]" @click="sortOrdersBy('status')">Status ⇅</th>
                                                <th class="px-3 py-3 cursor-pointer hover:text-[#112428]" @click="sortOrdersBy('date')">Tanggal ⇅</th>
                                                <th class="px-3 py-3 cursor-pointer hover:text-[#112428]" @click="sortOrdersBy('deadline')">Batas Kirim ⇅</th>
                                                <th class="w-12 px-3 py-3 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#E4E4E7]">
                                            <template x-for="(order, idx) in filteredOrders()" :key="`${orderFilterTick}-${order.id}`">
                                                <tr class="dash-filter-item transition-colors hover:bg-[#FAFAFA]" :style="`animation-delay: ${Math.min(idx, 10) * 28}ms`">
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
                                                             class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-semibold"
                                                         >
                                                             <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80" aria-hidden="true"></span>
                                                             <span x-text="order.status"></span>
                                                         </span>
                                                     </td>
                                                     <td class="px-3 py-3.5 tabular-nums text-[#64748B]" x-text="order.date"></td>
                                                     <td class="px-3 py-3.5 tabular-nums text-[#112428]" x-text="order.deadline"></td>
                                                     <td class="px-3 py-3.5 text-right">
                                                         <div class="inline-flex items-center justify-end gap-1.5 whitespace-nowrap">
                                                             <button
                                                                 type="button"
                                                                 x-show="order.status === 'Menunggu ACC' || order.status === 'In Review'"
                                                                 @click="approveOrder(order.id)"
                                                                 class="rounded-lg bg-[#0E8A80] px-2.5 py-1 text-[11px] font-bold text-white transition-colors hover:bg-[#0F766E] cursor-pointer"
                                                             >
                                                                 Terima
                                                             </button>
                                                             <button
                                                                 type="button"
                                                                 x-show="order.status === 'Menunggu ACC' || order.status === 'In Review'"
                                                                 @click="rejectOrder(order.id)"
                                                                 class="rounded-lg border border-rose-300 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700 transition-colors hover:bg-rose-600 hover:text-white dark:border-rose-500/35 dark:bg-rose-500/15 dark:text-rose-300 dark:hover:bg-rose-600 dark:hover:text-white cursor-pointer"
                                                             >
                                                                 Tolak
                                                             </button>
                                                             <select
                                                                 :value="order.status"
                                                                 @change="updateOrderStatus(order.id, $event.target.value)"
                                                                 class="rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-1 text-[11px] font-semibold text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                                                                 aria-label="Ubah status pesanan"
                                                             >
                                                                 <option value="Menunggu ACC">Menunggu ACC</option>
                                                                 <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                                                                 <option value="Lunas (Midtrans)">Lunas (Midtrans)</option>
                                                                 <option value="Diterima">Diterima</option>
                                                                 <option value="Ditolak">Ditolak</option>
                                                                 <option value="In Review">In Review</option>
                                                                 <option value="Proses Instalasi">Proses Instalasi</option>
                                                                 <option value="Terkirim">Terkirim</option>
                                                                 <option value="Dibatalkan">Dibatalkan</option>
                                                             </select>
                                                         </div>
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
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick('Manajemen Produk', 'Product Management')">Manajemen Produk</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Kelola katalog unit elektronik berkualitas Yudindo Elektrik dan ketersediaan stok gerai Pedungan.</p>
                        </div>
                        @if ($isAdmin)
                            <button type="button" @click="openProductModal()" class="dash-add-btn rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] cursor-pointer">
                                + Tambah Produk
                            </button>
                        @endif
                    </div>

                    {{-- Interactive Stat-Filter Boxes: Semua Produk & Stok Menipis --}}
                    <div class="mt-5 grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        <button
                            type="button"
                            @click="productFilterMode = 'all'"
                            :class="productFilterMode === 'all'
                                ? 'border-[#0E8A80] bg-[#0E8A80]/[0.06] ring-2 ring-[#0E8A80]/20 dark:border-[#2DD4BF] dark:bg-[#0E8A80]/15 dark:ring-[#2DD4BF]/20'
                                : 'border-[#CBD5E1] bg-white hover:border-[#0E8A80]/50 dark:border-[#1E3640] dark:bg-[#131E24] dark:hover:border-[#2DD4BF]/40'"
                            class="dash-card-hover flex w-full items-center justify-between gap-4 rounded-2xl border p-4 text-left shadow-[0_2px_10px_-2px_rgba(17,36,40,0.06)] cursor-pointer"
                        >
                            <div class="flex min-w-0 items-center gap-3.5">
                                <div
                                    :class="productFilterMode === 'all'
                                        ? 'bg-[#0E8A80] text-white shadow-xs'
                                        : 'bg-[#0E8A80]/10 text-[#0E8A80] dark:bg-[#0E8A80]/20 dark:text-[#2DD4BF]'"
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-colors"
                                >
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-bold text-[#112428] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Semua Produk', 'All Products')">Semua Produk</span>
                                        <span x-show="productFilterMode === 'all'" class="rounded-full bg-[#0E8A80]/15 px-2 py-0.5 text-[10px] font-semibold text-[#0E8A80] dark:text-[#2DD4BF]">Aktif</span>
                                    </div>
                                    <p class="mt-0.5 truncate text-[11px] text-[#64748B]" x-text="$store.prefs.pick('Seluruh unit aktif di katalog gerai', 'All active units in store catalog')">Seluruh unit aktif di katalog gerai</p>
                                </div>
                            </div>
                            <div class="shrink-0 text-right">
                                <span class="block text-2xl font-extrabold leading-none tabular-nums text-[#112428] dark:text-[#F4F4F1]" x-text="products.length"></span>
                                <span class="mt-1 block text-[10px] font-semibold uppercase tracking-wider text-[#64748B]">SKU</span>
                            </div>
                        </button>

                        <button
                            type="button"
                            @click="productFilterMode = 'low_stock'"
                            :class="productFilterMode === 'low_stock'
                                ? 'border-[#E11D48] bg-[#F43F5E]/[0.07] ring-2 ring-[#F43F5E]/20 dark:border-[#FB7185] dark:bg-[#F43F5E]/15 dark:ring-[#FB7185]/20'
                                : 'border-[#CBD5E1] bg-white hover:border-[#F43F5E]/50 dark:border-[#1E3640] dark:bg-[#131E24] dark:hover:border-[#FB7185]/40'"
                            class="dash-card-hover flex w-full items-center justify-between gap-4 rounded-2xl border p-4 text-left shadow-[0_2px_10px_-2px_rgba(17,36,40,0.06)] cursor-pointer"
                        >
                            <div class="flex min-w-0 items-center gap-3.5">
                                <div
                                    :class="productFilterMode === 'low_stock'
                                        ? 'bg-[#E11D48] text-white shadow-xs'
                                        : 'bg-[#F43F5E]/10 text-[#E11D48] dark:bg-[#F43F5E]/20 dark:text-[#FDA4AF]'"
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-colors"
                                >
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-bold text-[#112428] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Stok Menipis (≤5)', 'Low Stock (≤5)')">Stok Menipis (≤5)</span>
                                        <span x-show="productFilterMode === 'low_stock'" class="rounded-full bg-[#F43F5E]/15 px-2 py-0.5 text-[10px] font-semibold text-[#E11D48] dark:text-[#FDA4AF]">Aktif</span>
                                    </div>
                                    <p class="mt-0.5 truncate text-[11px] text-[#64748B]" x-text="$store.prefs.pick('Unit yang perlu segera direstok', 'Units requiring immediate restock')">Unit yang perlu segera direstok</p>
                                </div>
                            </div>
                            <div class="shrink-0 text-right">
                                <span class="block text-2xl font-extrabold leading-none tabular-nums text-[#E11D48] dark:text-[#FDA4AF]" x-text="lowStockCount()"></span>
                                <span class="mt-1 block text-[10px] font-semibold uppercase tracking-wider text-[#64748B]">Perlu Restok</span>
                            </div>
                        </button>
                    </div>

                    <div class="mt-4 rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                            <p class="text-xs font-medium text-[#64748B]">
                                Menampilkan <span class="font-bold tabular-nums text-[#112428]" x-text="filteredProducts().length"></span>
                                <span x-text="productFilterMode === 'low_stock' ? 'produk dengan stok menipis (≤5 unit)' : 'produk di katalog'"></span>
                            </p>
                            <div class="relative w-full sm:w-72">
                                <svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#64748B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                                </svg>
                                <input x-model="productSearch" type="text" placeholder="Cari SKU, nama produk, brand..." class="w-full rounded-xl border border-[#E4E4E7] bg-[#FAFAFA] py-2 pl-9 pr-3 text-xs focus:border-[#0E8A80] focus:outline-none">
                            </div>
                        </div>

                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full min-w-[720px] text-left text-xs">
                                <thead>
                                    <tr class="border-y border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#64748B]">
                                        <th class="px-3 py-3">SKU</th>
                                        <th class="px-3 py-3">Produk</th>
                                        <th class="px-3 py-3">Kategori</th>
                                        <th class="px-3 py-3">Brand</th>
                                        <th class="px-3 py-3">Harga</th>
                                        <th class="px-3 py-3">Stok Pedungan</th>
                                        <th class="px-3 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E4E4E7]">
                                    <template x-for="(product, idx) in filteredProducts()" :key="`${productFilterTick}-${product.id}`">
                                        <tr class="dash-filter-item hover:bg-[#FAFAFA]" :style="`animation-delay: ${Math.min(idx, 12) * 24}ms`">
                                            <td class="px-3 py-3 font-mono text-[11px] text-[#64748B]" x-text="product.sku"></td>
                                            <td class="px-3 py-3 font-semibold text-[#112428]" x-text="product.name"></td>
                                            <td class="px-3 py-3 text-[#64748B]" x-text="product.category"></td>
                                            <td class="px-3 py-3 text-[#112428]" x-text="product.brand"></td>
                                            <td class="px-3 py-3 font-semibold tabular-nums text-[#112428]" x-text="formatRupiah(product.price)"></td>
                                            <td class="px-3 py-3">
                                                <span :class="product.stock <= 5 ? 'bg-[#F43F5E]/10 text-[#F43F5E]' : 'bg-[#0E8A80]/10 text-[#0E8A80]'" class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold tabular-nums" x-text="product.stock + ' unit'"></span>
                                            </td>
                                            <td class="px-3 py-3 text-right space-x-1.5">
                                                @if ($isAdmin)
                                                    <button type="button" @click="openProductModal(product)" class="rounded-lg border border-[#E4E4E7] px-2.5 py-1 text-[11px] font-medium text-[#112428] hover:bg-[#FAFAFA] cursor-pointer">Edit</button>
                                                    <button type="button" @click="deleteProduct(product.id)" class="rounded-lg border border-[#F43F5E]/30 px-2.5 py-1 text-[11px] font-medium text-[#F43F5E] hover:bg-[#F43F5E]/10 cursor-pointer">Hapus</button>
                                                @else
                                                    <span class="inline-flex rounded-lg bg-[#F1F5F7] px-2.5 py-1 text-[11px] font-medium text-[#64748B] dark:bg-[#0D262D] dark:text-slate-400">Hanya Lihat</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="filteredProducts().length === 0" class="dash-filter-item">
                                        <td colspan="7" class="px-3 py-8 text-center text-xs text-[#64748B]">
                                            Tidak ada produk yang sesuai dengan filter atau pencarian saat ini.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </main>

                @if ($isAdmin)
                {{-- ====================================================== --}}
                {{-- MODULE 3: KATEGORI PRODUK                              --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Kategori Produk'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick('Kategori Produk', 'Product Categories')">Kategori Produk</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Atur pengelompokan unit elektronik untuk etalase Yudindo Elektrik.</p>
                        </div>
                        <button type="button" @click="openCategoryModal()" class="dash-add-btn rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] cursor-pointer">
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
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick('Brand / Merek', 'Brands')">Brand / Merek</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Daftar mitra merek elektronik resmi bergaransi di gerai Pedungan.</p>
                        </div>
                        <button type="button" @click="openBrandModal()" class="dash-add-btn rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] cursor-pointer">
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

                @endif

                {{-- ====================================================== --}}
                {{-- MODULE 5: MANAJEMEN STOK                               --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Manajemen Stok'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick('Manajemen Stok Gerai Pedungan', 'Pedungan Store Inventory')">Manajemen Stok Gerai Pedungan</h1>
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
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick('Pesanan & Jadwal Teknisi', 'Orders & Technician Schedule')">Pesanan &amp; Jadwal Teknisi</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Kelola seluruh pesanan masuk, persetujuan WhatsApp, dan status pengiriman Denpasar.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <a
                                href="{{ route('admin.orders.export') }}"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-[#E4E4E7] bg-white px-4 py-2 text-xs font-semibold text-[#112428] transition-colors hover:border-[#0E8A80] hover:text-[#0E8A80]"
                            >
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" y1="15" x2="12" y2="3" />
                                </svg>
                                <span x-text="$store.prefs.pick('Export CSV', 'Export CSV')">Export CSV</span>
                            </a>
                            <button type="button" @click="openOrderModal()" class="dash-add-btn rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] cursor-pointer">
                                + Tambah Pesanan Manual
                            </button>
                        </div>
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
                                            <td class="px-3 py-3.5">
                                                <span
                                                    :class="orderStatusBadge(order.status)"
                                                    class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-semibold"
                                                >
                                                    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80" aria-hidden="true"></span>
                                                    <span x-text="order.status"></span>
                                                </span>
                                            </td>
                                            <td class="px-3 py-3.5 tabular-nums text-[#64748B]" x-text="order.deadline"></td>
                                            <td class="px-3 py-3.5 text-right">
                                                <div class="inline-flex items-center justify-end gap-1.5 whitespace-nowrap">
                                                    <button
                                                        type="button"
                                                        x-show="order.status === 'Menunggu ACC' || order.status === 'In Review'"
                                                        @click="approveOrder(order.id)"
                                                        class="rounded-lg bg-[#0E8A80] px-2.5 py-1 text-[11px] font-bold text-white transition-colors hover:bg-[#0F766E] cursor-pointer"
                                                    >
                                                        Terima
                                                    </button>
                                                    <button
                                                        type="button"
                                                        x-show="order.status === 'Menunggu ACC' || order.status === 'In Review'"
                                                        @click="rejectOrder(order.id)"
                                                        class="rounded-lg border border-rose-300 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700 transition-colors hover:bg-rose-600 hover:text-white dark:border-rose-500/35 dark:bg-rose-500/15 dark:text-rose-300 dark:hover:bg-rose-600 dark:hover:text-white cursor-pointer"
                                                    >
                                                        Tolak
                                                    </button>
                                                     <select
                                                        :value="order.status"
                                                        @change="updateOrderStatus(order.id, $event.target.value)"
                                                        class="rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-1 text-[11px] font-semibold text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                                                        aria-label="Ubah status pesanan"
                                                    >
                                                        <option value="Menunggu ACC">Menunggu ACC</option>
                                                        <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                                                        <option value="Lunas (Midtrans)">Lunas (Midtrans)</option>
                                                        <option value="Diterima">Diterima</option>
                                                        <option value="Ditolak">Ditolak</option>
                                                        <option value="In Review">In Review</option>
                                                        <option value="Proses Instalasi">Proses Instalasi</option>
                                                        <option value="Terkirim">Terkirim</option>
                                                        <option value="Dibatalkan">Dibatalkan</option>
                                                    </select>
                                                    <button
                                                        type="button"
                                                        @click="openTrackingModal(order)"
                                                        class="rounded-lg border border-[#0E8A80]/35 bg-[#F2FAF8] px-2.5 py-1 text-[11px] font-semibold text-[#0B5F58] transition-colors hover:bg-[#0E8A80] hover:text-white cursor-pointer"
                                                        x-text="order.tracking_number ? 'Resi ✓' : '+ Resi'"
                                                    >+ Resi</button>
                                                    @if ($isAdmin)
                                                        <button type="button" @click="deleteOrder(order.id)" class="ml-1 text-[11px] font-semibold text-[#F43F5E] hover:underline cursor-pointer">Hapus</button>
                                                    @endif
                                                </div>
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
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick('Data Pelanggan Pembeli', 'Purchasing Customers')">Data Pelanggan Pembeli</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Daftar pelanggan yang tercatat otomatis dari transaksi pembelian di Yudindo Elektrik.</p>
                        </div>
                        <span class="self-start rounded-xl border border-[#E4E4E7] bg-white px-3.5 py-2 text-xs font-bold tabular-nums text-[#112428] sm:self-auto">
                            Total Pembeli: <span class="text-[#0E8A80]" x-text="customers.length"></span>
                        </span>
                    </div>

                    <div x-show="customers.length === 0" class="mt-5 rounded-2xl border border-dashed border-[#CBD5E1] bg-white px-6 py-12 text-center text-xs text-[#64748B]">
                        Belum ada pelanggan yang tercatat melakukan pembelian. Pelanggan akan muncul otomatis setelah transaksi pertama masuk.
                    </div>

                    <div x-show="customers.length > 0" class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <template x-for="cust in customers" :key="cust.id">
                            <div class="rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 class="truncate text-sm font-bold text-[#112428]" x-text="cust.name"></h3>
                                        <p class="mt-0.5 truncate text-[11px] text-[#64748B]" x-text="(cust.email || cust.phone || '-') + (cust.email && cust.phone && cust.phone !== '-' ? ' • ' + cust.phone : '')"></p>
                                        <p class="mt-0.5 line-clamp-1 text-[11px] text-[#64748B]" x-text="cust.area"></p>
                                    </div>
                                    <span class="shrink-0 rounded-full bg-[#0E8A80]/10 px-2.5 py-0.5 text-[11px] font-semibold tabular-nums text-[#0E8A80]" x-text="cust.ordersCount + ' order'"></span>
                                </div>
                                <div class="mt-4 border-t border-[#E4E4E7] pt-3">
                                    <p class="text-[11px] text-[#64748B]">Total Belanja (Valid)</p>
                                    <p class="text-sm font-bold tabular-nums text-[#112428]" x-text="formatRupiah(cust.totalSpent)"></p>
                                    <p class="mt-1 truncate text-[11px] text-[#64748B]">Terakhir: <span class="text-[#112428]" x-text="cust.lastProduct"></span></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </main>

                @if ($isAdmin)
                {{-- ====================================================== --}}
                {{-- MODULE 7B: PEGAWAI                                     --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Pegawai'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick('Manajemen Pegawai', 'Staff Management')">Manajemen Pegawai</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Kelola data teknisi instalasi, admin operasional, dan staf gerai Yudindo Elektrik Pedungan.</p>
                        </div>
                        <button type="button" @click="openEmployeeModal()" class="dash-add-btn rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] cursor-pointer">
                            + Tambah Pegawai
                        </button>
                    </div>

                    <div class="mt-5 rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[720px] text-left text-xs">
                                <thead>
                                    <tr class="border-y border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#64748B]">
                                        <th class="px-3 py-3">Nama &amp; Email</th>
                                        <th class="px-3 py-3">Peran Akun</th>
                                        <th class="px-3 py-3">No. HP / WhatsApp</th>
                                        <th class="px-3 py-3">Aktivitas Login</th>
                                        <th class="px-3 py-3">Status</th>
                                        <th class="px-3 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E4E4E7]">
                                    <template x-for="emp in employees" :key="emp.id">
                                        <tr class="hover:bg-[#FAFAFA]">
                                            <td class="px-3 py-3.5">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0E8A80]/15 text-[11px] font-bold text-[#0E8A80]" x-text="(emp.name || 'P').slice(0, 2).toUpperCase()"></span>
                                                    <div>
                                                        <p class="font-semibold text-[#112428]" x-text="emp.name"></p>
                                                        <p class="font-mono text-[10.5px] text-[#64748B]" x-text="emp.email || '-'"></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-3.5 text-[#112428]" x-text="emp.role"></td>
                                            <td class="px-3 py-3.5 font-mono text-[11px] text-[#64748B]" x-text="emp.phone"></td>
                                            <td class="px-3 py-3.5 text-[#64748B]" x-text="emp.shift"></td>
                                            <td class="px-3 py-3.5">
                                                <button
                                                    type="button"
                                                    @click="toggleEmployeeStatus(emp.id)"
                                                    :class="emp.active ? 'bg-[#0E8A80]/15 text-[#0E8A80] dark:text-[#2DD4BF]' : 'bg-[#F4F4F5] text-[#64748B]'"
                                                    class="rounded-full px-2.5 py-0.5 text-[11px] font-bold cursor-pointer"
                                                    x-text="emp.active ? 'Aktif' : 'Nonaktif'"
                                                ></button>
                                            </td>
                                            <td class="px-3 py-3.5 text-right space-x-1.5">
                                                <button type="button" @click="openEmployeeModal(emp)" class="rounded-lg border border-[#E4E4E7] px-2.5 py-1 text-[11px] font-medium text-[#112428] hover:bg-[#FAFAFA] cursor-pointer">Edit</button>
                                                <button type="button" @click="deleteEmployee(emp.id)" class="rounded-lg border border-[#F43F5E]/30 px-2.5 py-1 text-[11px] font-medium text-[#F43F5E] hover:bg-[#F43F5E]/10 cursor-pointer">Hapus</button>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="employees.length === 0">
                                        <td colspan="6" class="px-3 py-8 text-center text-xs text-[#64748B]">
                                            Belum ada akun pegawai atau admin yang tersimpan di database.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 8: PROMO & DISKON                               --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Promo & Diskon'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6 space-y-5">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick('Promo & Diskon', 'Promos & Discounts')">Promo &amp; Diskon</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Kelola kode voucher dan promo spesial untuk pelanggan Yudindo Elektrik.</p>
                        </div>
                        <button type="button" @click="openPromoModal()" class="dash-add-btn rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] cursor-pointer">
                            + Tambah Voucher
                        </button>
                    </div>

                    <div x-show="promos.length === 0" class="rounded-2xl border border-dashed border-[#CBD5E1] bg-white px-6 py-12 text-center text-xs text-[#64748B]">
                        Belum ada voucher atau promo aktif di database. Klik <strong>+ Tambah Voucher</strong> untuk membuat promo baru.
                    </div>

                    <div x-show="promos.length > 0" class="grid grid-cols-1 gap-4 md:grid-cols-3">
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

                @endif

                {{-- ====================================================== --}}
                {{-- MODULE 9: ULASAN & KOMENTAR PRODUK                     --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Ulasan Produk'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 px-4 py-6 sm:px-6">
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick('Ulasan & Komentar Produk', 'Product Reviews & Comments')">Ulasan &amp; Komentar Produk</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Moderasi komentar pembeli dari halaman Shop yang tercatat otomatis ke dashboard admin.</p>
                        </div>
                        <span class="self-start rounded-xl border border-[#E4E4E7] bg-white px-3 py-1.5 text-xs font-bold tabular-nums text-[#112428] sm:self-auto">
                            Total Komentar: <span class="text-[#0E8A80]" x-text="reviews.length"></span>
                        </span>
                    </div>

                    <div x-show="reviews.length === 0" class="mt-5 rounded-2xl border border-dashed border-[#CBD5E1] bg-white px-6 py-12 text-center text-xs text-[#64748B]">
                        Belum ada ulasan produk dari pelanggan. Ulasan yang dikirim dari halaman produk akan muncul otomatis di sini.
                    </div>

                    <div x-show="reviews.length > 0" class="mt-5 space-y-3">
                        <template x-for="review in reviews" :key="review.id">
                            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)] sm:flex-row sm:items-center">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold text-[#112428]" x-text="review.customer"></span>
                                        <span class="text-xs font-semibold text-amber-500" x-text="'★ ' + review.rating + '.0'"></span>
                                        <span
                                            x-show="review.is_server_review"
                                            class="rounded-md bg-[#0E8A80]/15 px-2 py-0.5 text-[10px] font-bold text-[#0E8A80] dark:text-[#2DD4BF]"
                                        >Komentar Shop</span>
                                        <span :class="review.approved ? 'bg-[#0E8A80]/10 text-[#0E8A80] dark:text-[#2DD4BF]' : 'bg-[#F4F4F5] text-[#64748B]'" class="rounded-full px-2 py-0.5 text-[10px] font-semibold" x-text="review.approved ? 'Disetujui' : 'Disembunyikan'"></span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] font-medium text-[#64748B]" x-text="review.product + (review.date ? ' • ' + review.date : '')"></p>
                                    <p class="mt-1.5 text-xs leading-relaxed text-[#112428]" x-text="'&ldquo;' + review.comment + '&rdquo;'"></p>
                                </div>
                                @if ($isAdmin)
                                <div class="flex shrink-0 items-center gap-2">
                                    <button
                                        type="button"
                                        @click="toggleReviewApproval(review.id)"
                                        class="rounded-xl border border-[#E4E4E7] px-3 py-1.5 text-xs font-semibold text-[#112428] hover:bg-[#FAFAFA] cursor-pointer"
                                        x-text="review.approved ? 'Sembunyikan' : 'Setujui'"
                                    ></button>
                                    <button
                                        type="button"
                                        @click="deleteReview(review.id)"
                                        class="rounded-xl border border-rose-300 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-600 hover:text-white dark:border-rose-500/35 dark:bg-rose-500/15 dark:text-rose-300 dark:hover:bg-rose-600 dark:hover:text-white cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </div>
                                @endif
                            </div>
                        </template>
                    </div>
                </main>

                @if ($isAdmin)
                {{-- ====================================================== --}}
                {{-- MODULE 10: LAPORAN PENJUALAN LENGKAP                   --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Laporan'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6 space-y-5">
                    {{-- Header Laporan + Filter Periode & Ekspor --}}
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick('Laporan Penjualan & Kategori', 'Sales & Category Reports')">Laporan Penjualan &amp; Kategori</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Ringkasan omzet, status pesanan WhatsApp &amp; gerai, performa kategori, serta rincian transaksi siap unduh.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select
                                x-model="dashboardPeriod"
                                class="rounded-xl border border-[#CBD5E1] bg-white px-3 py-2 text-xs font-semibold text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                            >
                                <option value="Semua">Periode: Semua</option>
                                <option value="Hari ini">Periode: Hari ini</option>
                                <option value="Minggu ini">Periode: Minggu ini</option>
                                <option value="Bulan ini">Periode: Bulan ini</option>
                            </select>
                            <button type="button" @click="window.print()" class="rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2 text-xs font-semibold text-[#112428] transition-colors hover:border-[#0E8A80] hover:text-[#0E8A80] cursor-pointer">
                                Cetak
                            </button>
                            <button type="button" @click="exportCsvReport()" class="rounded-xl bg-[#0E8A80] px-4 py-2 text-xs font-bold text-white transition-colors hover:bg-[#112428] cursor-pointer">
                                Export CSV
                            </button>
                        </div>
                    </div>

                    {{-- 4 Kartu Ringkasan Utama Penjualan --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <div class="rounded-2xl border border-[#E4E4E7] border-t-[3px] border-t-[#0E8A80] bg-white p-5 shadow-[0_2px_10px_rgba(17,36,40,0.05)]">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">Total Omzet Tercatat</p>
                            <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#112428]" x-text="formatRupiah(reportSummary().grossRevenue)"></p>
                            <p class="mt-1.5 text-[11px] font-semibold text-[#0E8A80]" x-text="'Dari ' + reportSummary().totalCount + ' total transaksi'"></p>
                        </div>

                        <div class="rounded-2xl border border-[#E4E4E7] border-t-[3px] border-t-[#112428] bg-white p-5 shadow-[0_2px_10px_rgba(17,36,40,0.05)]">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">Rata-rata per Pesanan</p>
                            <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#112428]" x-text="formatRupiah(reportSummary().averageOrder)"></p>
                            <p class="mt-1.5 text-[11px] font-semibold text-[#64748B]">Nilai belanja rata-rata (AOV)</p>
                        </div>

                        <div class="rounded-2xl border border-[#E4E4E7] border-t-[3px] border-t-emerald-500 bg-white p-5 shadow-[0_2px_10px_rgba(17,36,40,0.05)]">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">Pesanan Diterima &amp; Selesai</p>
                            <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#112428]" x-text="reportSummary().completedCount + ' Pesanan'"></p>
                            <p class="mt-1.5 text-[11px] font-semibold text-emerald-600 dark:text-emerald-400" x-text="reportSummary().completionRate + '% tingkat keberhasilan'"></p>
                        </div>

                        <div class="rounded-2xl border border-[#E4E4E7] border-t-[3px] border-t-amber-500 bg-white p-5 shadow-[0_2px_10px_rgba(17,36,40,0.05)]">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">Menunggu ACC / Ditolak</p>
                            <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#112428]" x-text="reportSummary().pendingCount + ' Menunggu'"></p>
                            <p class="mt-1.5 text-[11px] font-semibold text-[#64748B]" x-text="reportSummary().rejectedCount + ' pesanan ditolak / dibatalkan'"></p>
                        </div>
                    </div>

                    {{-- Analisis Visual: Pendapatan per Kategori & Distribusi Status --}}
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                        <div class="rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_2px_10px_rgba(17,36,40,0.05)] lg:col-span-7">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h2 class="text-sm font-bold text-[#112428]" x-text="$store.prefs.pick('Ringkasan Pendapatan per Kategori', 'Revenue Summary by Category')">Ringkasan Pendapatan per Kategori</h2>
                                    <p class="mt-0.5 text-[11px] text-[#64748B]" x-text="$store.prefs.pick('Kontribusi pendapatan aktual dari transaksi tercatat per kategori (' + dashboardPeriod + ').', 'Actual revenue contribution from recorded orders per category.')">Kontribusi pendapatan aktual dari transaksi tercatat per kategori.</p>
                                </div>
                                <span class="rounded-full bg-[#0E8A80]/12 px-2.5 py-1 text-[10px] font-bold text-[#0E8A80]" x-text="categoryRevenueSummary().length + ' Kategori'"></span>
                            </div>

                            <div class="mt-4 space-y-3.5">
                                <template x-for="row in categoryRevenueSummary()" :key="row.category">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 text-xs">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="truncate font-semibold text-[#112428]" x-text="row.category"></span>
                                                <span class="shrink-0 rounded-md bg-[#F4F4F5] px-1.5 py-0.5 font-mono text-[10px] font-semibold text-[#64748B]" x-text="row.share + '%'"></span>
                                                <span x-show="row.units > 0" class="shrink-0 text-[10px] font-medium text-[#64748B]" x-text="row.units + ' unit'"></span>
                                            </div>
                                            <span class="shrink-0 font-bold tabular-nums text-[#112428]" x-text="formatRupiah(row.revenue)"></span>
                                        </div>
                                        <div class="mt-1.5 h-2.5 w-full overflow-hidden rounded-full bg-[#F4F4F5]">
                                            <div class="h-full rounded-full bg-[#0E8A80] dark:bg-[#14B8A6] transition-all duration-300" :style="'width:' + row.percent + '%'"></div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_2px_10px_rgba(17,36,40,0.05)] lg:col-span-5">
                            <div>
                                <h2 class="text-sm font-bold text-[#112428]" x-text="$store.prefs.pick('Distribusi Status Pesanan', 'Order Status Distribution')">Distribusi Status Pesanan</h2>
                                <p class="mt-0.5 text-[11px] text-[#64748B]">Perbandingan jumlah &amp; nilai transaksi berdasarkan status saat ini.</p>

                                <div class="mt-4 space-y-2.5">
                                    <template x-for="bucket in reportStatusBreakdown()" :key="bucket.label">
                                        <div class="flex items-center justify-between gap-3 rounded-xl border border-[#E4E4E7] bg-[#F8F8F6] px-3.5 py-2.5">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <span class="h-2.5 w-2.5 shrink-0 rounded-full" :class="bucket.dotClass"></span>
                                                <div class="min-w-0">
                                                    <p class="truncate text-xs font-bold text-[#112428]" x-text="bucket.label"></p>
                                                    <p class="text-[11px] text-[#64748B]" x-text="bucket.count + ' pesanan'"></p>
                                                </div>
                                            </div>
                                            <span class="shrink-0 text-xs font-extrabold tabular-nums text-[#112428]" x-text="formatRupiah(bucket.value)"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 border-t border-[#E4E4E7] pt-3.5 text-center">
                                <div class="rounded-xl bg-[#F8F8F6] p-2">
                                    <p class="text-[10px] font-semibold text-[#64748B]">Pegawai Aktif</p>
                                    <p class="mt-0.5 text-sm font-extrabold tabular-nums text-[#112428]" x-text="activeEmployeesCount() + '/' + employees.length"></p>
                                </div>
                                <div class="rounded-xl bg-[#F8F8F6] p-2">
                                    <p class="text-[10px] font-semibold text-[#64748B]">Pelanggan</p>
                                    <p class="mt-0.5 text-sm font-extrabold tabular-nums text-[#112428]" x-text="customers.length"></p>
                                </div>
                                <div class="rounded-xl bg-[#F8F8F6] p-2">
                                    <p class="text-[10px] font-semibold text-[#64748B]">Stok Menipis</p>
                                    <p class="mt-0.5 text-sm font-extrabold tabular-nums text-[#F43F5E]" x-text="lowStockCount() + ' unit'"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tabel Rincian Transaksi Penjualan --}}
                    <div class="rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_2px_10px_rgba(17,36,40,0.05)]">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                            <div>
                                <h2 class="text-sm font-bold text-[#112428]" x-text="$store.prefs.pick('Rincian Transaksi Penjualan', 'Sales Transaction Details')">Rincian Transaksi Penjualan</h2>
                                <p class="mt-0.5 text-[11px] text-[#64748B]">Daftar lengkap seluruh pesanan masuk beserta sumber dan status akhir.</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input
                                    x-model="reportSearch"
                                    type="text"
                                    placeholder="Cari ID, produk, pelanggan..."
                                    class="w-48 rounded-xl border border-[#E4E4E7] bg-[#FAFAFA] px-3 py-1.5 text-xs text-[#112428] placeholder-[#64748B] focus:border-[#0E8A80] focus:outline-none"
                                >
                                <select
                                    x-model="reportStatusFilter"
                                    class="rounded-xl border border-[#CBD5E1] bg-white px-3 py-1.5 text-xs font-semibold text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                                >
                                    <option value="all">Semua Status</option>
                                    <option value="completed">Diterima &amp; Terkirim</option>
                                    <option value="pending">Menunggu ACC / Review</option>
                                    <option value="rejected">Ditolak / Dibatalkan</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full min-w-[760px] text-left text-xs">
                                <thead>
                                    <tr class="border-y border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#64748B]">
                                        <th class="px-3 py-3">ID Pesanan</th>
                                        <th class="px-3 py-3">Tanggal</th>
                                        <th class="px-3 py-3">Produk &amp; Pelanggan</th>
                                        <th class="px-3 py-3">PIC / Teknisi</th>
                                        <th class="px-3 py-3">Status</th>
                                        <th class="px-3 py-3 text-right">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E4E4E7]">
                                    <template x-for="(row, idx) in reportFilteredOrders()" :key="`${reportFilterTick}-${row.id}`">
                                        <tr class="dash-filter-item hover:bg-[#FAFAFA]" :style="`animation-delay: ${Math.min(idx, 12) * 26}ms`">
                                            <td class="px-3 py-3 font-mono font-bold text-[#112428]">
                                                <span x-text="row.id"></span>
                                                <span
                                                    x-show="row.is_whatsapp_order || String(row.id).startsWith('#WA-')"
                                                    class="ml-1 inline-block rounded bg-[#0E8A80]/15 px-1.5 py-0.5 text-[9.5px] font-bold text-[#0E8A80]"
                                                >WA</span>
                                            </td>
                                            <td class="px-3 py-3 tabular-nums text-[#64748B]" x-text="row.date"></td>
                                            <td class="px-3 py-3">
                                                <p class="font-semibold text-[#112428]" x-text="row.product"></p>
                                                <p class="text-[11px] text-[#64748B]" x-text="row.customer"></p>
                                            </td>
                                            <td class="px-3 py-3 text-[#64748B]" x-text="row.pic"></td>
                                            <td class="px-3 py-3">
                                                <span :class="orderStatusBadge(row.status)" class="inline-flex rounded-full px-2.5 py-0.5 text-[10.5px] font-bold" x-text="row.status"></span>
                                            </td>
                                            <td class="px-3 py-3 text-right font-extrabold tabular-nums text-[#112428]" x-text="formatRupiah(row.total)"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="reportFilteredOrders().length === 0" class="dash-filter-item">
                                        <td colspan="6" class="px-3 py-8 text-center text-xs text-[#64748B]">
                                            Tidak ada transaksi yang cocok dengan filter laporan saat ini.
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr class="border-t-2 border-[#CBD5E1] bg-[#F8F8F6]">
                                        <td colspan="4" class="px-3 py-3 text-xs font-bold text-[#112428]" x-text="'Total Ditampilkan (' + reportFilteredOrders().length + ' transaksi)'"></td>
                                        <td class="px-3 py-3 text-right text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Grand Total</td>
                                        <td class="px-3 py-3 text-right text-sm font-extrabold tabular-nums text-[#0E8A80]" x-text="formatRupiah(reportFilteredOrders().reduce((s, o) => s + Number(o.total || 0), 0))"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 11: PENGATURAN TOKO                             --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Pengaturan Toko'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div class="max-w-3xl space-y-5">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick('Pengaturan Toko', 'Store Settings')">Pengaturan Toko</h1>
                            <p class="mt-1 text-xs text-[#64748B]">Informasi operasional gerai Yudindo Elektrik yang tersimpan permanen di database.</p>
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
                                    @click="saveSettings('Pengaturan toko disimpan')"
                                    class="rounded-xl bg-[#112428] px-5 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer"
                                >
                                    Simpan Pengaturan
                                </button>
                            </div>
                        </div>

                        {{-- Card Status & Uji Pengiriman Email (SMTP) --}}
                        <div class="rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-[0_1px_3px_rgba(17,36,40,0.03)] space-y-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h2 class="text-sm font-bold text-[#112428]">Konfigurasi &amp; Uji Pengiriman Email (SMTP)</h2>
                                    <p class="mt-0.5 text-xs text-[#64748B]">
                                        Digunakan untuk email konfirmasi pesanan, update status pengiriman, verifikasi akun, dan reset password pelanggan.
                                    </p>
                                </div>
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-bold"
                                    :class="mailStatus.is_live_smtp
                                        ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300'
                                        : 'bg-amber-500/15 text-amber-700 dark:text-amber-300'"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                    <span x-text="mailStatus.is_live_smtp ? ('SMTP Aktif (' + mailStatus.mailer + ')') : ('Mode ' + mailStatus.mailer.toUpperCase() + ' (Lokal)')"></span>
                                </span>
                            </div>

                            <div class="grid grid-cols-1 gap-3 rounded-xl border border-[#E4E4E7] bg-[#FAFAFA] p-3.5 text-xs sm:grid-cols-3">
                                <div>
                                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#64748B]">Mailer / Host</span>
                                    <span class="mt-0.5 block font-mono font-semibold text-[#112428]" x-text="mailStatus.mailer + ' • ' + mailStatus.host + ':' + mailStatus.port"></span>
                                </div>
                                <div class="sm:col-span-2">
                                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#64748B]">Alamat Pengirim (MAIL_FROM_ADDRESS)</span>
                                    <span class="mt-0.5 block font-mono font-semibold text-[#112428]" x-text="mailStatus.from_address"></span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                                <input
                                    x-model="testMailEmail"
                                    type="email"
                                    placeholder="Masukkan email tujuan uji coba..."
                                    class="flex-1 rounded-xl border border-[#E4E4E7] px-3 py-2 text-xs focus:border-[#0E8A80] focus:outline-none"
                                >
                                <button
                                    type="button"
                                    :disabled="sendingTestMail"
                                    @click="sendTestMail()"
                                    class="dash-add-btn inline-flex items-center justify-center gap-2 rounded-xl bg-[#0E8A80] px-4 py-2 text-xs font-semibold text-white hover:bg-[#112428] disabled:opacity-50 cursor-pointer"
                                >
                                    <span x-text="sendingTestMail ? 'Mengirim...' : 'Kirim Email Uji'">Kirim Email Uji</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </main>

                {{-- ====================================================== --}}
                {{-- MODULE 12: AUDIT LOG AKTIVITAS ADMIN & PEGAWAI         --}}
                {{-- ====================================================== --}}
                <main x-show="activeMenu === 'Audit Log'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex-1 p-6">
                    <div class="space-y-5">
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div>
                                <h1 class="text-2xl font-bold tracking-tight text-[#112428]" x-text="$store.prefs.pick('Audit Log Aktivitas', 'Activity Audit Log')">Audit Log Aktivitas</h1>
                                <p class="mt-1 text-xs text-[#64748B]">Rekam jejak otomatis siapa dan kapan mengubah stok, status pesanan, produk, voucher, akun, atau pengaturan toko.</p>
                            </div>
                            <button
                                type="button"
                                :disabled="loadingAuditLogs"
                                @click="refreshAuditLogs(true)"
                                class="dash-add-btn inline-flex items-center gap-2 rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] disabled:opacity-50 dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] cursor-pointer"
                            >
                                <span x-text="loadingAuditLogs ? 'Memuat...' : 'Segarkan Log'">Segarkan Log</span>
                            </button>
                        </div>

                        <div class="rounded-2xl border border-[#E4E4E7] bg-white p-5 shadow-[0_1px_3px_rgba(17,36,40,0.03)]">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-xs font-medium text-[#64748B]">
                                    Menampilkan <span class="font-bold tabular-nums text-[#112428]" x-text="filteredAuditLogs().length"></span>
                                    dari <span class="font-bold tabular-nums text-[#112428]" x-text="auditLogs.length"></span> catatan aktivitas terbaru
                                </p>

                                <div class="flex flex-wrap items-center gap-2">
                                    <input
                                        x-model="auditSearch"
                                        type="text"
                                        placeholder="Cari pelaku, aksi, objek..."
                                        class="w-48 rounded-xl border border-[#E4E4E7] bg-[#FAFAFA] px-3 py-1.5 text-xs text-[#112428] placeholder-[#64748B] focus:border-[#0E8A80] focus:outline-none"
                                    >
                                    <select
                                        x-model="auditRoleFilter"
                                        class="rounded-xl border border-[#CBD5E1] bg-white px-3 py-1.5 text-xs font-semibold text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                                    >
                                        <option value="all">Semua Peran</option>
                                        <option value="admin">Admin</option>
                                        <option value="pegawai">Pegawai</option>
                                    </select>
                                    <select
                                        x-model="auditTargetFilter"
                                        class="rounded-xl border border-[#CBD5E1] bg-white px-3 py-1.5 text-xs font-semibold text-[#112428] focus:border-[#0E8A80] focus:outline-none cursor-pointer"
                                    >
                                        <option value="all">Semua Modul</option>
                                        <option value="Produk">Produk</option>
                                        <option value="Pesanan">Pesanan</option>
                                        <option value="Akun">Akun</option>
                                        <option value="Voucher">Voucher</option>
                                        <option value="Kategori">Kategori</option>
                                        <option value="Brand">Brand</option>
                                        <option value="Pengaturan">Pengaturan</option>
                                        <option value="Ulasan">Ulasan</option>
                                        <option value="Login">Login</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-4 overflow-x-auto">
                                <table class="w-full min-w-[780px] text-left text-xs">
                                    <thead>
                                        <tr class="border-y border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#64748B]">
                                            <th class="px-3 py-3">Waktu (WITA)</th>
                                            <th class="px-3 py-3">Pelaku &amp; Peran</th>
                                            <th class="px-3 py-3">Modul / Aksi</th>
                                            <th class="px-3 py-3">Objek</th>
                                            <th class="px-3 py-3">Detail Perubahan</th>
                                            <th class="px-3 py-3 text-right">IP</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#E4E4E7]">
                                        <template x-for="(log, idx) in filteredAuditLogs()" :key="`${auditFilterTick}-${log.id}`">
                                            <tr class="dash-filter-item hover:bg-[#FAFAFA]" :style="`animation-delay: ${Math.min(idx, 12) * 24}ms`">
                                                <td class="whitespace-nowrap px-3 py-3 font-mono text-[11px] tabular-nums text-[#64748B]" x-text="log.created_label"></td>
                                                <td class="px-3 py-3">
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-semibold text-[#112428]" x-text="log.actor_name"></span>
                                                        <span
                                                            :class="log.actor_role === 'admin'
                                                                ? 'bg-[#0E8A80]/15 text-[#0B5F58] dark:text-[#2DD4BF]'
                                                                : 'bg-sky-500/15 text-sky-700 dark:text-sky-300'"
                                                            class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase"
                                                            x-text="log.actor_role"
                                                        ></span>
                                                    </div>
                                                    <p class="text-[10.5px] text-[#64748B]" x-text="log.actor_email || '-'"></p>
                                                </td>
                                                <td class="px-3 py-3">
                                                    <span
                                                        :class="auditActionBadge(log.action)"
                                                        class="inline-flex rounded-full px-2.5 py-0.5 font-mono text-[10px] font-bold"
                                                        x-text="log.action"
                                                    ></span>
                                                </td>
                                                <td class="px-3 py-3 font-semibold text-[#112428]" x-text="log.target_label"></td>
                                                <td class="px-3 py-3 text-[#64748B]" x-text="log.description"></td>
                                                <td class="whitespace-nowrap px-3 py-3 text-right font-mono text-[10.5px] text-[#64748B]" x-text="log.ip_address"></td>
                                            </tr>
                                        </template>
                                        <tr x-show="filteredAuditLogs().length === 0" class="dash-filter-item">
                                            <td colspan="6" class="px-3 py-8 text-center text-xs text-[#64748B]">
                                                Belum ada catatan aktivitas yang cocok dengan filter saat ini.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>
                @endif
            </div>

            {{-- ====================================================== --}}
            {{-- MODALS (PRODUCT, CATEGORY, BRAND, ORDER, CUSTOMER, PROMO) --}}
            {{-- ====================================================== --}}
            {{-- Product Modal --}}
            <div
                x-cloak
                x-show="productModalOpen"
                x-transition:enter="dash-modal-backdrop-enter"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="dash-modal-backdrop-leave"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @keydown.escape.window="productModalOpen = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#09191F]/50 p-4 backdrop-blur-sm"
            >
                <div
                    x-show="productModalOpen"
                    x-transition:enter="dash-modal-panel-enter"
                    x-transition:enter-start="dash-modal-panel-from"
                    x-transition:enter-end="dash-modal-panel-to"
                    x-transition:leave="dash-modal-panel-leave"
                    x-transition:leave-start="dash-modal-panel-to"
                    x-transition:leave-end="dash-modal-panel-from"
                    @click.outside="productModalOpen = false"
                    class="w-full max-w-md rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-2xl"
                >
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
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-[#112428]">Stok Pedungan</label>
                                <input x-model.number="productForm.stock" type="number" min="0" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                            </div>
                            <div>
                                <label class="block font-semibold text-[#112428]">Penempatan</label>
                                <select x-model="productForm.placement" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                                    <option value="shop">Halaman Belanja</option>
                                    <option value="home">Katalog Beranda</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">Ringkasan / Highlight</label>
                            <input x-model="productForm.highlight" type="text" placeholder="Keunggulan singkat produk..." class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">Foto Produk (Opsional)</label>
                            <input x-ref="productImageInput" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-[11px] text-[#64748B] file:mr-2 file:rounded-lg file:border-0 file:bg-[#F2FAF8] file:px-3 file:py-1.5 file:font-semibold file:text-[#0B5F58]">
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" @click="productModalOpen = false" class="rounded-xl border border-[#E4E4E7] px-4 py-2 text-xs font-semibold text-[#64748B] cursor-pointer">Batal</button>
                        <button type="button" :disabled="savingProduct" @click="saveProduct()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] disabled:opacity-50 cursor-pointer" x-text="savingProduct ? 'Menyimpan...' : 'Simpan Produk'">Simpan Produk</button>
                    </div>
                </div>
            </div>

            {{-- Category Modal --}}
            <div
                x-cloak
                x-show="categoryModalOpen"
                x-transition:enter="dash-modal-backdrop-enter"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="dash-modal-backdrop-leave"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @keydown.escape.window="categoryModalOpen = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#09191F]/50 p-4 backdrop-blur-sm"
            >
                <div
                    x-show="categoryModalOpen"
                    x-transition:enter="dash-modal-panel-enter"
                    x-transition:enter-start="dash-modal-panel-from"
                    x-transition:enter-end="dash-modal-panel-to"
                    x-transition:leave="dash-modal-panel-leave"
                    x-transition:leave-start="dash-modal-panel-to"
                    x-transition:leave-end="dash-modal-panel-from"
                    @click.outside="categoryModalOpen = false"
                    class="w-full max-w-sm rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-2xl"
                >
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
            <div
                x-cloak
                x-show="brandModalOpen"
                x-transition:enter="dash-modal-backdrop-enter"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="dash-modal-backdrop-leave"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @keydown.escape.window="brandModalOpen = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#09191F]/50 p-4 backdrop-blur-sm"
            >
                <div
                    x-show="brandModalOpen"
                    x-transition:enter="dash-modal-panel-enter"
                    x-transition:enter-start="dash-modal-panel-from"
                    x-transition:enter-end="dash-modal-panel-to"
                    x-transition:leave="dash-modal-panel-leave"
                    x-transition:leave-start="dash-modal-panel-to"
                    x-transition:leave-end="dash-modal-panel-from"
                    @click.outside="brandModalOpen = false"
                    class="w-full max-w-sm rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-2xl"
                >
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
            <div
                x-cloak
                x-show="orderModalOpen"
                x-transition:enter="dash-modal-backdrop-enter"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="dash-modal-backdrop-leave"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @keydown.escape.window="orderModalOpen = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#09191F]/50 p-4 backdrop-blur-sm"
            >
                <div
                    x-show="orderModalOpen"
                    x-transition:enter="dash-modal-panel-enter"
                    x-transition:enter-start="dash-modal-panel-from"
                    x-transition:enter-end="dash-modal-panel-to"
                    x-transition:leave="dash-modal-panel-leave"
                    x-transition:leave-start="dash-modal-panel-to"
                    x-transition:leave-end="dash-modal-panel-from"
                    @click.outside="orderModalOpen = false"
                    class="w-full max-w-md rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-2xl"
                >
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
            <div
                x-cloak
                x-show="customerModalOpen"
                x-transition:enter="dash-modal-backdrop-enter"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="dash-modal-backdrop-leave"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @keydown.escape.window="customerModalOpen = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#09191F]/50 p-4 backdrop-blur-sm"
            >
                <div
                    x-show="customerModalOpen"
                    x-transition:enter="dash-modal-panel-enter"
                    x-transition:enter-start="dash-modal-panel-from"
                    x-transition:enter-end="dash-modal-panel-to"
                    x-transition:leave="dash-modal-panel-leave"
                    x-transition:leave-start="dash-modal-panel-to"
                    x-transition:leave-end="dash-modal-panel-from"
                    @click.outside="customerModalOpen = false"
                    class="w-full max-w-sm rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-2xl"
                >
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
                            <input x-model="customerForm.phone" type="text" placeholder="082115668611" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" @click="customerModalOpen = false" class="rounded-xl border border-[#E4E4E7] px-4 py-2 text-xs font-semibold text-[#64748B] cursor-pointer">Batal</button>
                        <button type="button" @click="saveCustomer()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">Simpan</button>
                    </div>
                </div>
            </div>

            {{-- Employee Modal (Synced to users table) --}}
            <div
                x-cloak
                x-show="employeeModalOpen"
                x-transition:enter="dash-modal-backdrop-enter"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="dash-modal-backdrop-leave"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @keydown.escape.window="employeeModalOpen = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#09191F]/50 p-4 backdrop-blur-sm"
            >
                <div
                    x-show="employeeModalOpen"
                    x-transition:enter="dash-modal-panel-enter"
                    x-transition:enter-start="dash-modal-panel-from"
                    x-transition:enter-end="dash-modal-panel-to"
                    x-transition:leave="dash-modal-panel-leave"
                    x-transition:leave-start="dash-modal-panel-to"
                    x-transition:leave-end="dash-modal-panel-from"
                    @click.outside="employeeModalOpen = false"
                    class="w-full max-w-sm rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-2xl"
                >
                    <h3 class="text-base font-bold text-[#112428]" x-text="employeeForm.id ? 'Edit Akun Pegawai' : 'Tambah Akun Pegawai'"></h3>
                    <div class="mt-4 space-y-3 text-xs">
                        <div>
                            <label class="block font-semibold text-[#112428]">Nama Lengkap</label>
                            <input x-model="employeeForm.name" type="text" placeholder="Contoh: I Made Santika" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div x-show="! employeeForm.id">
                            <label class="block font-semibold text-[#112428]">Email Login</label>
                            <input x-model="employeeForm.email" type="email" placeholder="pegawai@yudindo.id" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">Peran Akun</label>
                            <select x-model="employeeForm.account_role" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                                <option value="pegawai">Pegawai Operasional</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">No. HP / WhatsApp</label>
                            <input x-model="employeeForm.phone" type="text" placeholder="082115668611" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div x-show="! employeeForm.id">
                            <label class="block font-semibold text-[#112428]">Kata Sandi Awal (min. 8 karakter)</label>
                            <input x-model="employeeForm.password" type="password" placeholder="Minimal 8 karakter" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <label class="flex items-center gap-2 pt-1 font-semibold text-[#112428] cursor-pointer">
                            <input type="checkbox" x-model="employeeForm.active" class="rounded accent-[#0E8A80]">
                            <span>Status Akun Aktif</span>
                        </label>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" @click="employeeModalOpen = false" class="rounded-xl border border-[#E4E4E7] px-4 py-2 text-xs font-semibold text-[#64748B] cursor-pointer">Batal</button>
                        <button type="button" @click="saveEmployee()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] dark:bg-[#0E8A80] cursor-pointer">Simpan Pegawai</button>
                    </div>
                </div>
            </div>

            {{-- Promo / Voucher Modal --}}
            <div
                x-cloak
                x-show="promoModalOpen"
                x-transition:enter="dash-modal-backdrop-enter"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="dash-modal-backdrop-leave"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @keydown.escape.window="promoModalOpen = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#09191F]/50 p-4 backdrop-blur-sm"
            >
                <div
                    x-show="promoModalOpen"
                    x-transition:enter="dash-modal-panel-enter"
                    x-transition:enter-start="dash-modal-panel-from"
                    x-transition:enter-end="dash-modal-panel-to"
                    x-transition:leave="dash-modal-panel-leave"
                    x-transition:leave-start="dash-modal-panel-to"
                    x-transition:leave-end="dash-modal-panel-from"
                    @click.outside="promoModalOpen = false"
                    class="w-full max-w-md rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-2xl"
                >
                    <h3 class="text-base font-bold text-[#112428]">Tambah Kode Voucher</h3>
                    <div class="mt-4 space-y-3 text-xs">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-[#112428]">Kode Voucher</label>
                                <input x-model="promoForm.code" type="text" placeholder="YUDINDO15" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 font-mono uppercase focus:border-[#0E8A80] focus:outline-none">
                            </div>
                            <div>
                                <label class="block font-semibold text-[#112428]">Nama Promo</label>
                                <input x-model="promoForm.name" type="text" placeholder="Promo Akhir Bulan" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-[#112428]">Tipe Potongan</label>
                                <select x-model="promoForm.type" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                                    <option value="fixed">Nominal Tetap (Rp)</option>
                                    <option value="percent">Persentase (%)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-[#112428]" x-text="promoForm.type === 'percent' ? 'Diskon (%)' : 'Nominal Diskon (Rp)'">Nominal Diskon (Rp)</label>
                                <input x-model.number="promoForm.value" type="number" min="1" placeholder="50000" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-[#112428]">Minimal Belanja (Rp)</label>
                                <input x-model.number="promoForm.min_purchase" type="number" min="0" placeholder="200000" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                            </div>
                            <div>
                                <label class="block font-semibold text-[#112428]">Kuota Pemakaian</label>
                                <input x-model.number="promoForm.usage_limit" type="number" min="1" placeholder="100" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">Keterangan</label>
                            <input x-model="promoForm.description" type="text" placeholder="Berlaku untuk pembelian perangkat elektronik" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" @click="promoModalOpen = false" class="rounded-xl border border-[#E4E4E7] px-4 py-2 text-xs font-semibold text-[#64748B] cursor-pointer">Batal</button>
                        <button type="button" @click="savePromo()" class="rounded-xl bg-[#112428] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] cursor-pointer">Simpan Voucher</button>
                    </div>
                </div>
            </div>

            {{-- Order Tracking / Resi Modal --}}
            <div
                x-cloak
                x-show="trackingModalOpen"
                x-transition:enter="dash-modal-backdrop-enter"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="dash-modal-backdrop-leave"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @keydown.escape.window="trackingModalOpen = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#09191F]/50 p-4 backdrop-blur-sm"
            >
                <div
                    x-show="trackingModalOpen"
                    x-transition:enter="dash-modal-panel-enter"
                    x-transition:enter-start="dash-modal-panel-from"
                    x-transition:enter-end="dash-modal-panel-to"
                    x-transition:leave="dash-modal-panel-leave"
                    x-transition:leave-start="dash-modal-panel-to"
                    x-transition:leave-end="dash-modal-panel-from"
                    @click.outside="trackingModalOpen = false"
                    class="w-full max-w-sm rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-2xl"
                >
                    <h3 class="text-base font-bold text-[#112428]">Input Kurir &amp; Nomor Resi</h3>
                    <p class="mt-1 font-mono text-xs text-[#64748B]" x-text="trackingForm.orderId"></p>
                    <div class="mt-4 space-y-3 text-xs">
                        <div>
                            <label class="block font-semibold text-[#112428]">Kurir Pengiriman</label>
                            <input x-model="trackingForm.shipping_courier" type="text" placeholder="Contoh: JNE Reguler / Kurir Yudindo" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">Nomor Resi</label>
                            <input x-model="trackingForm.tracking_number" type="text" placeholder="Contoh: JNE8829104421" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 font-mono uppercase focus:border-[#0E8A80] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#112428]">Status Pesanan</label>
                            <select x-model="trackingForm.status" class="mt-1 w-full rounded-xl border border-[#E4E4E7] px-3 py-2 focus:border-[#0E8A80] focus:outline-none">
                                <option value="Diterima">Diterima</option>
                                <option value="Proses Instalasi">Proses Instalasi</option>
                                <option value="Terkirim">Terkirim</option>
                                <option value="Lunas (Midtrans)">Lunas (Midtrans)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" @click="trackingModalOpen = false" class="rounded-xl border border-[#E4E4E7] px-4 py-2 text-xs font-semibold text-[#64748B] cursor-pointer">Batal</button>
                        <button type="button" @click="saveOrderTracking()" class="rounded-xl bg-[#0E8A80] px-4 py-2 text-xs font-semibold text-white hover:bg-[#112428] cursor-pointer">Simpan Resi</button>
                    </div>
                </div>
            </div>

            {{-- Danger / Vulnerable Action Confirmation Modal --}}
            <div
                x-cloak
                x-show="confirmDialog.open"
                x-transition:enter="dash-modal-backdrop-enter"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="dash-modal-backdrop-leave"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @keydown.escape.window="closeConfirmDialog()"
                class="fixed inset-0 z-[70] flex items-center justify-center bg-[#09191F]/60 p-4 backdrop-blur-sm"
                role="alertdialog"
                aria-modal="true"
                aria-labelledby="confirm-dialog-title"
            >
                <div
                    x-show="confirmDialog.open"
                    @click.outside="closeConfirmDialog()"
                    x-transition:enter="dash-modal-panel-enter"
                    x-transition:enter-start="dash-modal-panel-from"
                    x-transition:enter-end="dash-modal-panel-to"
                    x-transition:leave="dash-modal-panel-leave"
                    x-transition:leave-start="dash-modal-panel-to"
                    x-transition:leave-end="dash-modal-panel-from"
                    class="w-full max-w-md rounded-2xl border border-[#E4E4E7] bg-white p-6 shadow-2xl dark:border-white/15 dark:bg-[#0D262D]"
                >
                    <div class="flex items-start gap-3.5">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"
                            :class="confirmDialog.tone === 'warning'
                                ? 'bg-amber-500/15 text-amber-600 dark:text-amber-400'
                                : 'bg-rose-500/15 text-rose-600 dark:text-rose-400'"
                        >
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                                <line x1="12" y1="9" x2="12" y2="13" />
                                <line x1="12" y1="17" x2="12.01" y2="17" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 id="confirm-dialog-title" class="text-base font-bold text-[#112428] dark:text-[#F4F4F1]" x-text="confirmDialog.title">Konfirmasi Tindakan</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-[#64748B] dark:text-slate-300" x-text="confirmDialog.message"></p>
                        </div>
                    </div>

                    <div x-show="confirmDialog.requireText" class="mt-4">
                        <label class="block text-[11px] font-semibold text-[#112428] dark:text-slate-200">
                            Ketik <span class="rounded bg-rose-500/15 px-1.5 py-0.5 font-mono font-bold text-rose-600 dark:text-rose-400" x-text="confirmDialog.requireText"></span> untuk melanjutkan:
                        </label>
                        <input
                            type="text"
                            x-model="confirmDialog.typedText"
                            :placeholder="confirmDialog.requireText"
                            class="mt-1.5 w-full rounded-xl border border-[#E4E4E7] bg-[#F8F8F6] px-3 py-2 font-mono text-xs uppercase text-[#112428] focus:border-rose-500 focus:bg-white focus:outline-none dark:border-white/15 dark:bg-[#0B1215] dark:text-white"
                        >
                    </div>

                    <div class="mt-6 flex justify-end gap-2">
                        <button
                            type="button"
                            @click="closeConfirmDialog()"
                            class="cursor-pointer rounded-xl border border-[#E4E4E7] px-4 py-2 text-xs font-semibold text-[#64748B] transition-colors hover:bg-[#F4F4F1] dark:border-white/15 dark:text-slate-300 dark:hover:bg-white/5"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            @click="executeConfirmDialog()"
                            :disabled="! canExecuteConfirmDialog()"
                            :class="[
                                confirmDialog.tone === 'warning' ? 'bg-amber-600 hover:bg-amber-700' : 'bg-rose-600 hover:bg-rose-700',
                                ! canExecuteConfirmDialog() ? 'cursor-not-allowed opacity-45' : 'cursor-pointer'
                            ]"
                            class="rounded-xl px-4 py-2 text-xs font-semibold text-white shadow-xs transition-all"
                            x-text="confirmDialog.confirmLabel || 'Ya, Lanjutkan'"
                        ></button>
                    </div>
                </div>
            </div>

            <style>
                #dashboard-root select:not([data-yudindo-select-enhanced]),
                main select:not([data-yudindo-select-enhanced]) {
                    appearance: none;
                    -webkit-appearance: none;
                    padding-right: 2.1rem;
                    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%230E8A80' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
                    background-repeat: no-repeat;
                    background-position: right 0.65rem center;
                    background-size: 0.95rem;
                    transition: border-color 180ms ease, box-shadow 180ms ease, background-color 180ms ease;
                }
                #dashboard-root select:not([data-yudindo-select-enhanced]):hover,
                main select:not([data-yudindo-select-enhanced]):hover {
                    border-color: rgba(14, 138, 128, 0.55);
                }
                #dashboard-root select:not([data-yudindo-select-enhanced]):focus,
                main select:not([data-yudindo-select-enhanced]):focus {
                    border-color: #0E8A80;
                    box-shadow: 0 0 0 3px rgba(14, 138, 128, 0.14);
                    outline: none;
                }
            </style>

            {{-- Toast Notification --}}
            <div
                x-cloak
                x-show="toastMessage"
                x-transition:enter="dash-toast-enter"
                x-transition:enter-start="dash-toast-from"
                x-transition:enter-end="dash-toast-to"
                x-transition:leave="dash-toast-leave"
                x-transition:leave-start="dash-toast-to"
                x-transition:leave-end="dash-toast-from"
                class="fixed bottom-5 right-5 z-[80] flex items-center gap-2.5 rounded-xl border border-white/10 bg-[#112428] px-4 py-2.5 text-xs font-semibold text-white shadow-xl"
            >
                <span class="relative flex h-2.5 w-2.5">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#2DD4BF] opacity-65"></span>
                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-[#0E8A80]"></span>
                </span>
                <span x-text="toastMessage"></span>
            </div>
        </div>

        <script>
            (function () {
                const STORAGE_KEY = 'yudindo_admin_dashboard_v3';
                const SERVER_WHATSAPP_ORDERS = @js($whatsappOrders ?? []);
                const SERVER_PRODUCT_REVIEWS = @js($serverReviews ?? []);
                const SERVER_CATALOG_PRODUCTS = @js($catalogProducts ?? []);
                const SERVER_CATALOG_CATEGORIES = @js($catalogCategories ?? []);
                const SERVER_CATALOG_BRANDS = @js($catalogBrands ?? []);
                const SERVER_DB_VOUCHERS = @js($dbVouchers ?? []);
                const SERVER_REAL_CUSTOMERS = @js($realCustomers ?? []);
                const SERVER_REAL_EMPLOYEES = @js($realEmployees ?? []);
                const SERVER_REAL_ACTIVITIES = @js($realActivities ?? []);
                const SERVER_DASHBOARD_ANALYTICS = @js($dashboardAnalytics ?? null);
                const SERVER_MAIL_STATUS = @js($mailStatus ?? ['mailer' => 'log', 'host' => '127.0.0.1', 'port' => 587, 'from_address' => 'hello@yudindoelektrik.co.id', 'is_live_smtp' => false]);
                const SERVER_STORE_SETTINGS = @js($storeSettings ?? null);
                const SERVER_AUDIT_LOGS = @js($dbAuditLogs ?? []);
                const ADMIN_TEST_MAIL_URL = @js(route('admin.settings.test-mail'));
                const ADMIN_SETTINGS_URL = @js(route('admin.settings.update'));
                const ADMIN_AUDIT_LOGS_URL = @js(route('admin.audit-logs.index'));
                const DASHBOARD_CSRF = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

                function mapVoucherToPromoCard(v) {
                    const discountLabel = v.type === 'percent'
                        ? `Diskon ${v.value}%` + (v.max_discount ? ` (maks. Rp ${Number(v.max_discount).toLocaleString('id-ID')})` : '')
                        : `Potongan Rp ${Number(v.value).toLocaleString('id-ID')}`;
                    return {
                        id: v.id,
                        code: v.code,
                        name: v.name || v.code,
                        type: v.type || 'fixed',
                        value: Number(v.value || 0),
                        min_purchase: Number(v.min_purchase || 0),
                        discount: discountLabel,
                        description: v.description || `Min. belanja Rp ${Number(v.min_purchase || 0).toLocaleString('id-ID')}`,
                        used: Number(v.used_count || 0),
                        active: Boolean(v.is_active),
                        is_server_voucher: true,
                    };
                }

                function mapAccountToEmployee(account) {
                    const accountRole = account.role || 'pegawai';
                    return {
                        id: Number(account.id),
                        name: account.name || 'Pegawai Yudindo',
                        email: account.email || '',
                        account_role: accountRole,
                        role: accountRole === 'admin' ? 'Administrator' : 'Pegawai Operasional',
                        phone: account.phone || '-',
                        shift: 'Baru saja dibuat',
                        active: Boolean(account.is_active ?? true),
                        is_server_account: true,
                    };
                }

                function getDefaultState() {
                    return {
                        settings: SERVER_STORE_SETTINGS ? { ...SERVER_STORE_SETTINGS } : {
                            storeName: 'Yudindo Elektrik — Gerai Pedungan',
                            hours: '16.00–23.00 WITA, Kamis Tutup',
                            address: 'Jl. Pulau Belitung No.10X, Pedungan, Denpasar Selatan',
                            whatsapp: '082115668611',
                            email: 'hello@yudindoelektrik.co.id',
                            maxNego: 20,
                        },
                        categories: SERVER_CATALOG_CATEGORIES,
                        brands: SERVER_CATALOG_BRANDS,
                        products: SERVER_CATALOG_PRODUCTS,
                        orders: SERVER_WHATSAPP_ORDERS.map((o) => ({ ...o })),
                        employees: SERVER_REAL_EMPLOYEES.map((e) => ({ ...e })),
                        customers: SERVER_REAL_CUSTOMERS.map((c) => ({ ...c })),
                        promos: SERVER_DB_VOUCHERS.map(mapVoucherToPromoCard),
                        reviews: SERVER_PRODUCT_REVIEWS.map((r) => ({ ...r })),
                        activities: SERVER_REAL_ACTIVITIES.map((a) => ({ ...a })),
                    };
                }

                window.adminDashboard = function () {
                    const defaults = getDefaultState();

                    return {
                        activeMenu: 'Dashboard',
                        isAdmin: @js($isAdmin),
                        userRole: @js($dashboardUser['role']),
                        allowedMenus: @js($isAdmin
                            ? ['Dashboard', 'Manajemen Produk', 'Kategori Produk', 'Brand / Merek', 'Manajemen Stok', 'Pesanan', 'Pelanggan', 'Pegawai', 'Promo & Diskon', 'Ulasan Produk', 'Laporan', 'Pengaturan Toko', 'Audit Log']
                            : ['Dashboard', 'Manajemen Produk', 'Manajemen Stok', 'Pesanan', 'Pelanggan', 'Ulasan Produk']
                        ),
                        isDark: document.documentElement.classList.contains('dark'),
                        sidebarCollapsed: false,
                        mobileSidebarOpen: false,
                        sidebarSearch: '',
                        savingProduct: false,
                        trackingModalOpen: false,
                        trackingForm: { orderId: '', shipping_courier: '', tracking_number: '', status: 'Terkirim' },
                        notificationsOpen: false,
                        dashboardPeriod: 'Minggu ini',
                        analytics: SERVER_DASHBOARD_ANALYTICS,
                        selectedChartDay: SERVER_DASHBOARD_ANALYTICS?.periods?.['Minggu ini']?.defaultDate ?? '',
                        hoveredChartDay: null,
                        chartDragging: false,
                        chartMoved: false,
                        chartDragStartX: 0,
                        chartScrollStartLeft: 0,
                        activityTab: 'Hari Ini',
                        activitySearch: '',
                        orderSearch: '',
                        orderStatusFilter: 'all',
                        orderSortKey: 'id',
                        orderSortAsc: false,
                        selectedOrderIds: [],
                        productFilterMode: 'all',
                        productSearch: '',
                        reportStatusFilter: 'all',
                        reportSearch: '',
                        orderFilterTick: 0,
                        productFilterTick: 0,
                        activityFilterTick: 0,
                        reportFilterTick: 0,
                        auditFilterTick: 0,
                        auditLogs: SERVER_AUDIT_LOGS,
                        auditSearch: '',
                        auditRoleFilter: 'all',
                        auditTargetFilter: 'all',
                        loadingAuditLogs: false,
                        _filterTickTimers: {},
                        mailStatus: SERVER_MAIL_STATUS,
                        testMailEmail: @js($userEmail),
                        sendingTestMail: false,
                        toastMessage: '',
                        toastTimer: null,

                        // Persisted domain data
                        settings: defaults.settings,
                        categories: defaults.categories,
                        brands: defaults.brands,
                        products: defaults.products,
                        orders: defaults.orders,
                        employees: defaults.employees,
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
                        orderForm: { product: '', customer: '', total: 0, pic: 'Admin Yudindo', priority: 'Sedang' },
                        customerModalOpen: false,
                        customerForm: { name: '', area: '', phone: '' },
                        employeeModalOpen: false,
                        employeeForm: { id: null, name: '', email: '', account_role: 'pegawai', phone: '', password: '', active: true },
                        promoModalOpen: false,
                        promoForm: { code: '', discount: '', description: '' },
                        confirmDialog: {
                            open: false,
                            title: '',
                            message: '',
                            confirmLabel: 'Ya, Lanjutkan',
                            tone: 'danger',
                            requireText: '',
                            typedText: '',
                            onConfirm: null,
                        },

                        init() {
                            try {
                                localStorage.removeItem('yudindo_admin_dashboard_v2');
                                const saved = localStorage.getItem(STORAGE_KEY);
                                if (saved) {
                                    const parsed = JSON.parse(saved);
                                    if (parsed && typeof parsed.settings === 'object') {
                                        this.settings = { ...this.settings, ...parsed.settings };
                                    }
                                }
                            } catch (e) {
                                // Ignore corrupted localStorage and use server defaults
                            }

                            this.$watch('settings', () => this.persist(), { deep: true });
                            this.$watch('dashboardPeriod', () => {
                                this.selectedChartDay = this.currentPeriodData()?.defaultDate ?? '';
                                this.hoveredChartDay = null;
                                this.bumpFilterTick('reportFilterTick');
                                this.$nextTick(() => this.scrollChartToLatest());
                            });
                            this.$watch('orderStatusFilter', () => this.bumpFilterTick('orderFilterTick'));
                            this.$watch('orderSortKey', () => this.bumpFilterTick('orderFilterTick'));
                            this.$watch('orderSortAsc', () => this.bumpFilterTick('orderFilterTick'));
                            this.$watch('orderSearch', () => this.bumpFilterTick('orderFilterTick', 160));
                            this.$watch('productFilterMode', () => this.bumpFilterTick('productFilterTick'));
                            this.$watch('productSearch', () => this.bumpFilterTick('productFilterTick', 160));
                            this.$watch('activityTab', () => this.bumpFilterTick('activityFilterTick'));
                            this.$watch('activitySearch', () => this.bumpFilterTick('activityFilterTick', 160));
                            this.$watch('reportStatusFilter', () => this.bumpFilterTick('reportFilterTick'));
                            this.$watch('reportSearch', () => this.bumpFilterTick('reportFilterTick', 160));
                            this.$watch('auditRoleFilter', () => this.bumpFilterTick('auditFilterTick'));
                            this.$watch('auditTargetFilter', () => this.bumpFilterTick('auditFilterTick'));
                            this.$watch('auditSearch', () => this.bumpFilterTick('auditFilterTick', 160));
                            this.$watch('mobileSidebarOpen', (open) => {
                                if (open && window.innerWidth < 1024) {
                                    if (this.sidebarCollapsed) {
                                        this.sidebarCollapsed = false;
                                    }
                                    document.documentElement.classList.add('overflow-hidden');
                                    document.body.classList.add('overflow-hidden');
                                    window.lenis?.stop();
                                } else {
                                    document.documentElement.classList.remove('overflow-hidden');
                                    document.body.classList.remove('overflow-hidden');
                                    window.lenis?.start();
                                }
                            });
                            window.addEventListener('resize', () => {
                                if (window.innerWidth >= 1024 && this.mobileSidebarOpen) {
                                    this.mobileSidebarOpen = false;
                                }
                            }, { passive: true });
                            this.$nextTick(() => this.scrollChartToLatest());
                        },

                        persist() {
                            try {
                                localStorage.setItem(STORAGE_KEY, JSON.stringify({
                                    settings: this.settings,
                                }));
                            } catch (e) {
                                // Ignore quota errors
                            }
                        },

                        bumpFilterTick(tickKey, debounceMs = 0) {
                            if (this._filterTickTimers[tickKey]) {
                                window.clearTimeout(this._filterTickTimers[tickKey]);
                                delete this._filterTickTimers[tickKey];
                            }
                            if (debounceMs > 0) {
                                this._filterTickTimers[tickKey] = window.setTimeout(() => {
                                    this[tickKey] = (this[tickKey] || 0) + 1;
                                }, debounceMs);
                                return;
                            }
                            this[tickKey] = (this[tickKey] || 0) + 1;
                        },

                        openConfirmDialog({ title, message, confirmLabel = 'Ya, Hapus', tone = 'danger', requireText = '', onConfirm }) {
                            this.confirmDialog = {
                                open: true,
                                title,
                                message,
                                confirmLabel,
                                tone,
                                requireText,
                                typedText: '',
                                onConfirm,
                            };
                        },

                        closeConfirmDialog() {
                            this.confirmDialog.open = false;
                            this.confirmDialog.typedText = '';
                            this.confirmDialog.onConfirm = null;
                        },

                        canExecuteConfirmDialog() {
                            if (! this.confirmDialog.requireText) {
                                return true;
                            }

                            return this.confirmDialog.typedText.trim().toUpperCase() === this.confirmDialog.requireText.toUpperCase();
                        },

                        executeConfirmDialog() {
                            if (! this.canExecuteConfirmDialog()) {
                                return;
                            }

                            const action = this.confirmDialog.onConfirm;
                            this.closeConfirmDialog();

                            if (typeof action === 'function') {
                                action();
                            }
                        },

                        confirmLogout() {
                            this.openConfirmDialog({
                                title: 'Keluar dari Dashboard?',
                                message: 'Sesi admin/pegawai Anda akan diakhiri dan Anda perlu login kembali untuk mengakses dashboard.',
                                confirmLabel: 'Ya, Keluar',
                                tone: 'warning',
                                onConfirm: () => this.$refs.logoutForm?.submit(),
                            });
                        },

                        resetDemoData() {
                            this.openConfirmDialog({
                                title: 'Reset Seluruh Data Demo?',
                                message: 'Tindakan ini akan mengembalikan semua perubahan lokal di dashboard ke kondisi awal dan tidak dapat dibatalkan.',
                                confirmLabel: 'Reset Sekarang',
                                tone: 'danger',
                                requireText: 'RESET',
                                onConfirm: () => {
                                    const fresh = getDefaultState();
                                    this.settings = fresh.settings;
                                    this.categories = fresh.categories;
                                    this.brands = fresh.brands;
                                    this.products = fresh.products;
                                    this.orders = fresh.orders;
                                    this.employees = fresh.employees;
                                    this.customers = fresh.customers;
                                    this.promos = fresh.promos;
                                    this.reviews = fresh.reviews;
                                    this.activities = fresh.activities;
                                    localStorage.removeItem(STORAGE_KEY);
                                    this.persist();
                                    this.showToast('Data demo berhasil direset ke awal');
                                },
                            });
                        },

                        handleGlobalKeydown(event) {
                            if (event.key === 'Escape' && this.mobileSidebarOpen) {
                                this.mobileSidebarOpen = false;
                                return;
                            }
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

                        canAccessMenu(menu) {
                            return this.isAdmin || this.allowedMenus.includes(menu);
                        },

                        menuMatches(label) {
                            const q = this.sidebarSearch.trim().toLowerCase();
                            return !q || label.toLowerCase().includes(q);
                        },

                        selectMenu(menu, productMode = null) {
                            if (!this.canAccessMenu(menu)) {
                                this.showToast('Menu ini hanya dapat diakses oleh Admin.');
                                return;
                            }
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

                        async refreshAnalytics() {
                            try {
                                const res = await fetch('/dashboard/analytics', {
                                    headers: { 'Accept': 'application/json' },
                                });
                                if (res.ok) {
                                    const fresh = await res.json();
                                    if (fresh && fresh.periods) {
                                        this.analytics = fresh;
                                    }
                                }
                            } catch {
                                // Keep existing analytics snapshot if offline.
                            }
                        },

                        currentPeriodData() {
                            const periods = this.analytics?.periods ?? {};
                            return periods[this.dashboardPeriod] ?? periods['Minggu ini'] ?? {
                                activeOrders: 0,
                                revenueRaw: 0,
                                revenue: 'Rp 0',
                                revenueDeltaId: '0% vs minggu lalu',
                                revenueDeltaEn: '0% vs last week',
                                revenueDeltaTone: 'neutral',
                                totalUnits: 0,
                                unitsDeltaId: '0% vs minggu lalu',
                                unitsDeltaEn: '0% vs last week',
                                unitsDeltaTone: 'neutral',
                                defaultDate: '',
                                chart: [],
                            };
                        },

                        currentPeriodMetrics() {
                            const data = this.currentPeriodData();
                            const isEn = Boolean(Alpine.store('prefs')?.isEn);

                            return {
                                activeOrders: Number(data.activeOrders ?? 0),
                                activeOrdersDelta: isEn ? (data.activeOrdersDeltaEn ?? '0%') : (data.activeOrdersDeltaId ?? '0%'),
                                revenueRaw: Number(data.revenueRaw ?? 0),
                                revenue: data.revenue ?? 'Rp 0',
                                revenueDelta: isEn ? (data.revenueDeltaEn ?? '0%') : (data.revenueDeltaId ?? '0%'),
                                revenueDeltaTone: data.revenueDeltaTone ?? 'neutral',
                                totalUnits: Number(data.totalUnits ?? 0),
                                unitsDelta: isEn ? (data.unitsDeltaEn ?? '0%') : (data.unitsDeltaId ?? '0%'),
                                unitsDeltaTone: data.unitsDeltaTone ?? 'neutral',
                            };
                        },

                        customerKpiMetrics() {
                            const c = this.analytics?.customers ?? {};
                            const isEn = Boolean(Alpine.store('prefs')?.isEn);

                            return {
                                monthlyCount: Number(c.monthlyCount ?? 0),
                                totalCount: Number(c.totalCount ?? 0),
                                delta: isEn ? (c.deltaEn ?? '0% vs last month') : (c.deltaId ?? '0% vs bulan lalu'),
                                deltaTone: c.deltaTone ?? 'neutral',
                            };
                        },

                        deltaToneClass(tone) {
                            if (tone === 'negative') {
                                return 'text-rose-600 dark:text-rose-400';
                            }
                            if (tone === 'neutral') {
                                return 'text-[#64748B] dark:text-slate-400';
                            }

                            return 'text-[#0E8A80] dark:text-[#2DD4BF]';
                        },

                        revenueSparklineValues() {
                            const bars = this.currentChartData();
                            if (! Array.isArray(bars) || bars.length === 0) {
                                return [0, 0, 0, 0, 0, 0, 0];
                            }
                            const slice = bars.length > 10 ? bars.slice(-10) : bars;
                            return slice.map((b) => Number(b.revenue || 0));
                        },

                        customerSparklineValues() {
                            const vals = this.analytics?.customers?.sparkline;
                            if (! Array.isArray(vals) || vals.length === 0) {
                                return [0, 0, 0, 0, 0, 0, 0];
                            }
                            return vals.map((v) => Number(v || 0));
                        },

                        sparklineCoords(values) {
                            const list = Array.isArray(values) && values.length > 0 ? values : [0, 0];
                            const max = Math.max(...list, 0);
                            const minX = 2;
                            const maxX = 86;
                            const topY = 8;
                            const bottomY = 40;
                            const stepX = list.length > 1 ? (maxX - minX) / (list.length - 1) : 0;

                            return list.map((val, idx) => {
                                const x = Number((minX + idx * stepX).toFixed(1));
                                const y = max > 0
                                    ? Number((bottomY - (Number(val) / max) * (bottomY - topY)).toFixed(1))
                                    : bottomY;
                                return { x, y };
                            });
                        },

                        sparklineLinePath(values) {
                            const pts = this.sparklineCoords(values);
                            if (pts.length === 0) {
                                return 'M2 40 L86 40';
                            }
                            return pts.map((pt, idx) => `${idx === 0 ? 'M' : 'L'}${pt.x} ${pt.y}`).join(' ');
                        },

                        sparklineAreaPath(values) {
                            const pts = this.sparklineCoords(values);
                            if (pts.length === 0) {
                                return 'M2 40 L86 40 L86 46 L2 46 Z';
                            }
                            const line = pts.map((pt, idx) => `${idx === 0 ? 'M' : 'L'}${pt.x} ${pt.y}`).join(' ');
                            const first = pts[0];
                            const last = pts[pts.length - 1];
                            return `${line} L${last.x} 46 L${first.x} 46 Z`;
                        },

                        currentChartData() {
                            const chart = this.currentPeriodData()?.chart;
                            return Array.isArray(chart) ? chart : [];
                        },

                        formatChartTooltip(bar) {
                            const unitSuffix = Alpine.store('prefs')?.isEn ? ' units' : ' unit';
                            if (Number(bar.revenue || 0) > 0) {
                                return `${bar.date} : ${bar.units}${unitSuffix} • ${this.formatRupiah(bar.revenue)}`;
                            }
                            return `${bar.date} : ${bar.units}${unitSuffix}`;
                        },

                        scrollChartToLatest() {
                            const scroller = this.$refs.chartScroller;
                            if (! scroller) {
                                return;
                            }
                            scroller.scrollLeft = scroller.scrollWidth;
                        },

                        maxChartUnits() {
                            const data = this.currentChartData();
                            if (data.length === 0) {
                                return 0;
                            }
                            return Math.max(...data.map((d) => Number(d.units || 0)), 0);
                        },

                        chartAxisMax() {
                            const max = this.maxChartUnits();
                            if (max <= 4) {
                                return 4;
                            }
                            const step = max <= 12 ? 4 : (max <= 40 ? 8 : (max <= 100 ? 20 : 40));

                            return Math.ceil(max / step) * step;
                        },

                        chartAxisTicks() {
                            const top = this.chartAxisMax();

                            return [top, Math.round(top * 0.75), Math.round(top * 0.5), Math.round(top * 0.25), 0];
                        },

                        chartBarHeightPct(units) {
                            const value = Number(units || 0);
                            if (value <= 0) {
                                return 4;
                            }
                            return Math.max(10, Math.round((value / this.chartAxisMax()) * 100));
                        },

                        activeChartDate() {
                            const data = this.currentChartData();
                            const target = this.hoveredChartDay ?? this.selectedChartDay;

                            if (target && data.some((bar) => bar.date === target)) {
                                return target;
                            }

                            const fallback = this.currentPeriodData()?.defaultDate;
                            if (fallback && data.some((bar) => bar.date === fallback)) {
                                return fallback;
                            }

                            return data[data.length - 1]?.date ?? '';
                        },

                        activeChartLineBottomPx() {
                            const data = this.currentChartData();
                            const active = data.find((bar) => bar.date === this.activeChartDate()) ?? data[0];
                            if (! active) {
                                return 32;
                            }

                            const pct = this.chartBarHeightPct(active.units);

                            return Math.round(32 + (pct / 100) * 176);
                        },

                        startChartDrag(event) {
                            const scroller = this.$refs.chartScroller;
                            if (! scroller) {
                                return;
                            }

                            this.chartDragging = true;
                            this.chartMoved = false;
                            this.chartDragStartX = event.pageX;
                            this.chartScrollStartLeft = scroller.scrollLeft;
                        },

                        moveChartDrag(event) {
                            if (! this.chartDragging) {
                                return;
                            }

                            const scroller = this.$refs.chartScroller;
                            if (! scroller) {
                                return;
                            }

                            const delta = event.pageX - this.chartDragStartX;
                            if (Math.abs(delta) > 4) {
                                this.chartMoved = true;
                                scroller.scrollLeft = this.chartScrollStartLeft - delta;
                            }
                        },

                        endChartDrag() {
                            this.chartDragging = false;
                            window.setTimeout(() => {
                                this.chartMoved = false;
                            }, 50);
                        },

                        wheelChart(event) {
                            const scroller = this.$refs.chartScroller;
                            if (! scroller) {
                                return;
                            }

                            scroller.scrollLeft += Math.abs(event.deltaY) > Math.abs(event.deltaX) ? event.deltaY : event.deltaX;
                        },

                        chartCoords() {
                            const data = this.currentChartData();
                            const max = this.chartAxisMax();
                            const width = 700;
                            const height = 176;
                            const step = width / Math.max(data.length, 1);

                            return data.map((bar, idx) => {
                                const pct = Math.max(12, Math.round((bar.units / max) * 100));
                                const x = Math.round((idx + 0.5) * step);
                                const y = Math.round(height - (pct / 100) * height);
                                return { x, y };
                            });
                        },

                        chartLinePoints() {
                            return this.chartCoords().map((pt) => `${pt.x},${pt.y}`).join(' ');
                        },

                        chartAreaPath() {
                            const pts = this.chartCoords();
                            if (pts.length === 0) {
                                return '';
                            }
                            const line = pts.map((pt, idx) => `${idx === 0 ? 'M' : 'L'} ${pt.x} ${pt.y}`).join(' ');
                            const last = pts[pts.length - 1];
                            const first = pts[0];
                            return `${line} L ${last.x} 176 L ${first.x} 176 Z`;
                        },

                        activeEmployeesCount() {
                            return this.employees.filter((e) => e.active).length;
                        },

                        openEmployeeModal(employee = null) {
                            if (employee) {
                                this.employeeForm = {
                                    id: employee.id,
                                    name: employee.name || '',
                                    email: employee.email || '',
                                    account_role: employee.account_role || 'pegawai',
                                    phone: employee.phone === '-' ? '' : (employee.phone || ''),
                                    password: '',
                                    active: Boolean(employee.active),
                                };
                            } else {
                                this.employeeForm = {
                                    id: null,
                                    name: '',
                                    email: '',
                                    account_role: 'pegawai',
                                    phone: '',
                                    password: '',
                                    active: true,
                                };
                            }
                            this.employeeModalOpen = true;
                        },

                        async saveEmployee() {
                            if (! this.employeeForm.name.trim()) {
                                this.showToast('Nama pegawai wajib diisi');
                                return;
                            }

                            try {
                                if (this.employeeForm.id) {
                                    const res = await fetch(`/dashboard/accounts/${encodeURIComponent(this.employeeForm.id)}`, {
                                        method: 'PATCH',
                                        headers: {
                                            'Accept': 'application/json',
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                        },
                                        body: JSON.stringify({
                                            name: this.employeeForm.name.trim(),
                                            role: this.employeeForm.account_role || 'pegawai',
                                            phone: this.employeeForm.phone.trim() || null,
                                            is_active: Boolean(this.employeeForm.active),
                                        }),
                                    });
                                    const data = await res.json().catch(() => ({}));
                                    if (! res.ok) {
                                        const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                                        this.showToast(firstErr || data.message || 'Gagal memperbarui akun pegawai');
                                        return;
                                    }
                                    const idx = this.employees.findIndex((e) => Number(e.id) === Number(this.employeeForm.id));
                                    if (idx !== -1 && data.account) {
                                        this.employees[idx] = {
                                            ...this.employees[idx],
                                            ...mapAccountToEmployee(data.account),
                                            shift: this.employees[idx].shift,
                                        };
                                    }
                                    this.showToast(data.message || 'Data pegawai diperbarui');
                                } else {
                                    if (! this.employeeForm.email.trim() || (this.employeeForm.password || '').length < 8) {
                                        this.showToast('Email dan kata sandi minimal 8 karakter wajib diisi');
                                        return;
                                    }
                                    const res = await fetch('/dashboard/accounts', {
                                        method: 'POST',
                                        headers: {
                                            'Accept': 'application/json',
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                        },
                                        body: JSON.stringify({
                                            name: this.employeeForm.name.trim(),
                                            email: this.employeeForm.email.trim().toLowerCase(),
                                            role: this.employeeForm.account_role || 'pegawai',
                                            phone: this.employeeForm.phone.trim() || null,
                                            password: this.employeeForm.password,
                                            is_active: Boolean(this.employeeForm.active),
                                        }),
                                    });
                                    const data = await res.json().catch(() => ({}));
                                    if (! res.ok) {
                                        const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                                        this.showToast(firstErr || data.message || 'Gagal menambahkan akun pegawai');
                                        return;
                                    }
                                    if (data.account) {
                                        this.employees.unshift(mapAccountToEmployee(data.account));
                                    }
                                    this.showToast(data.message || 'Akun pegawai baru ditambahkan');
                                }
                                this.employeeModalOpen = false;
                            } catch {
                                this.showToast('Koneksi bermasalah saat menyimpan data pegawai');
                            }
                        },

                        async toggleEmployeeStatus(id) {
                            const emp = this.employees.find((e) => Number(e.id) === Number(id));
                            if (! emp) return;
                            const nextActive = ! emp.active;
                            try {
                                const res = await fetch(`/dashboard/accounts/${encodeURIComponent(id)}`, {
                                    method: 'PATCH',
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                    },
                                    body: JSON.stringify({ is_active: nextActive }),
                                });
                                const data = await res.json().catch(() => ({}));
                                if (! res.ok) {
                                    this.showToast(data.message || 'Gagal mengubah status pegawai');
                                    return;
                                }
                                emp.active = nextActive;
                                this.showToast(`Status ${emp.name} diubah ke ${emp.active ? 'Aktif' : 'Nonaktif'}`);
                            } catch {
                                this.showToast('Koneksi bermasalah saat memperbarui status');
                            }
                        },

                        deleteEmployee(id) {
                            const target = this.employees.find((e) => Number(e.id) === Number(id));
                            this.openConfirmDialog({
                                title: 'Hapus Akun Pegawai?',
                                message: `Akun "${target?.name ?? 'ini'}" (${target?.email ?? '-'}) akan dihapus permanen dari database.`,
                                confirmLabel: 'Hapus Pegawai',
                                onConfirm: async () => {
                                    try {
                                        const res = await fetch(`/dashboard/accounts/${encodeURIComponent(id)}`, {
                                            method: 'DELETE',
                                            headers: {
                                                'Accept': 'application/json',
                                                'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                            },
                                        });
                                        const data = await res.json().catch(() => ({}));
                                        if (! res.ok) {
                                            this.showToast(data.message || 'Tidak dapat menghapus akun ini');
                                            return;
                                        }
                                        this.employees = this.employees.filter((e) => Number(e.id) !== Number(id));
                                        this.showToast(data.message || 'Akun pegawai dihapus');
                                    } catch {
                                        this.showToast('Koneksi bermasalah saat menghapus akun');
                                    }
                                },
                            });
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
                            if (status === 'Menunggu ACC') return 'bg-amber-500/15 text-amber-800 dark:text-amber-300 border border-amber-500/30';
                            if (status === 'Menunggu Pembayaran') return 'bg-sky-500/15 text-sky-800 dark:text-sky-300 border border-sky-500/30';
                            if (status === 'Lunas (Midtrans)') return 'bg-emerald-500/15 text-emerald-800 dark:text-emerald-300 border border-emerald-500/30';
                            if (status === 'Diterima') return 'bg-emerald-500/15 text-emerald-800 dark:text-emerald-300 border border-emerald-500/30';
                            if (status === 'Ditolak') return 'bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/30';
                            if (status === 'Terkirim') return 'bg-[#0E8A80]/15 text-[#0E8A80] dark:text-[#2DD4BF]';
                            if (status === 'Proses Instalasi') return 'bg-sky-500/15 text-sky-700 dark:text-sky-300';
                            if (status.startsWith('Nego')) return 'bg-amber-500/15 text-amber-700 dark:text-amber-300';
                            if (status === 'Dibatalkan') return 'bg-[#F43F5E]/15 text-[#F43F5E] dark:text-rose-300';
                            return 'bg-[#F4F4F5] text-[#112428]';
                        },

                        mergeServerWhatsappOrders() {
                            if (! Array.isArray(SERVER_WHATSAPP_ORDERS) || SERVER_WHATSAPP_ORDERS.length === 0) {
                                return;
                            }

                            const serverIds = new Set(SERVER_WHATSAPP_ORDERS.map((item) => item.id));
                            const localOnly = this.orders.filter((item) => ! serverIds.has(item.id) && ! item.is_whatsapp_order);
                            this.orders = [...SERVER_WHATSAPP_ORDERS, ...localOnly];
                        },

                        mergeServerProductReviews() {
                            if (! Array.isArray(SERVER_PRODUCT_REVIEWS) || SERVER_PRODUCT_REVIEWS.length === 0) {
                                return;
                            }

                            const serverIds = new Set(SERVER_PRODUCT_REVIEWS.map((item) => Number(item.id)));
                            const localOnly = this.reviews.filter((item) => ! serverIds.has(Number(item.id)) && ! item.is_server_review);
                            this.reviews = [...SERVER_PRODUCT_REVIEWS, ...localOnly];
                        },

                        whatsappCheckoutOrders() {
                            return this.orders.filter((order) => order.is_whatsapp_order || String(order.id || '').startsWith('#WA-'));
                        },

                        pendingAccCount() {
                            return this.orders.filter((order) => order.status === 'Menunggu ACC').length;
                        },

                        menuLabel(name) {
                            if (! Alpine.store('prefs')?.isEn) {
                                return name;
                            }

                            const map = {
                                'Dashboard': 'Dashboard',
                                'Manajemen Produk': 'Product Management',
                                'Kategori Produk': 'Categories',
                                'Brand / Merek': 'Brands',
                                'Manajemen Stok': 'Inventory',
                                'Pesanan': 'Orders',
                                'Pelanggan': 'Customers',
                                'Pegawai': 'Staff',
                                'Promo & Diskon': 'Promos & Discounts',
                                'Ulasan Produk': 'Product Reviews',
                                'Laporan': 'Reports',
                                'Pengaturan Toko': 'Store Settings',
                                'Audit Log': 'Audit Log',
                            };

                            return map[name] ?? name;
                        },

                        translateActivityTab(tab) {
                            if (! Alpine.store('prefs')?.isEn) {
                                return tab;
                            }

                            return {
                                'Hari Ini': 'Today',
                                'Kemarin': 'Yesterday',
                                'Minggu Ini': 'This Week',
                            }[tab] ?? tab;
                        },

                        activityCountSuffix() {
                            if (Alpine.store('prefs')?.isEn) {
                                return this.activityTab === 'Hari Ini'
                                    ? ' new activities today'
                                    : (this.activityTab === 'Kemarin' ? ' activities yesterday' : ' activities this week');
                            }

                            return this.activityTab === 'Hari Ini'
                                ? ' aktivitas baru hari ini'
                                : (this.activityTab === 'Kemarin' ? ' aktivitas kemarin' : ' aktivitas minggu ini');
                        },

                        revenueHeadingLabel() {
                            if (Alpine.store('prefs')?.isEn) {
                                return this.dashboardPeriod === 'Bulan ini'
                                    ? 'Monthly Revenue'
                                    : (this.dashboardPeriod === 'Hari ini' ? "Today's Revenue" : 'Weekly Revenue');
                            }

                            return this.dashboardPeriod === 'Bulan ini'
                                ? 'Pendapatan Bulan Ini'
                                : (this.dashboardPeriod === 'Hari ini' ? 'Pendapatan Hari Ini' : 'Pendapatan Minggu Ini');
                        },

                        approveOrder(orderId) {
                            this.updateOrderStatus(orderId, 'Diterima');
                        },

                        rejectOrder(orderId) {
                            const target = this.orders.find((o) => o.id === orderId);
                            this.openConfirmDialog({
                                title: 'Tolak Pesanan Pelanggan?',
                                message: `Pesanan ${orderId} atas nama "${target?.customer ?? 'Pelanggan'}" akan ditandai sebagai Ditolak.`,
                                confirmLabel: 'Ya, Tolak Pesanan',
                                tone: 'warning',
                                onConfirm: () => this.updateOrderStatus(orderId, 'Ditolak'),
                            });
                        },

                        openTrackingModal(order) {
                            this.trackingForm = {
                                orderId: order.id,
                                shipping_courier: order.shipping_courier || 'Kurir Yudindo',
                                tracking_number: order.tracking_number || '',
                                status: order.status === 'Menunggu ACC' ? 'Terkirim' : order.status,
                            };
                            this.trackingModalOpen = true;
                        },

                        async saveOrderTracking() {
                            const { orderId, status, shipping_courier, tracking_number } = this.trackingForm;
                            await this.updateOrderStatus(orderId, status, shipping_courier, tracking_number);
                            this.trackingModalOpen = false;
                        },

                        async updateOrderStatus(orderId, newStatus, shippingCourier = null, trackingNumber = null) {
                            const order = this.orders.find((o) => o.id === orderId);
                            if (! order) {
                                return;
                            }

                            order.status = newStatus;
                            if (shippingCourier !== null) {
                                order.shipping_courier = shippingCourier;
                            }
                            if (trackingNumber !== null) {
                                order.tracking_number = trackingNumber;
                            }

                            this.activities.unshift({
                                id: Date.now(),
                                period: 'Hari Ini',
                                badge: newStatus === 'Diterima' ? 'ACC' : (newStatus === 'Ditolak' ? 'REJ' : 'OR'),
                                tone: newStatus === 'Diterima' ? 'teal' : (newStatus === 'Ditolak' ? 'rose' : 'dark'),
                                title: `Pesanan ${orderId} ${newStatus}`,
                                time: 'Baru saja',
                                detail: `${order.product} (${order.customer}) diperbarui ke status ${newStatus}${trackingNumber ? ` (Resi: ${trackingNumber})` : ''}.`,
                            });

                            if (order.is_whatsapp_order || String(order.id).startsWith('#WA-') || String(order.id).startsWith('#MT-')) {
                                try {
                                    const bodyPayload = { status: newStatus };
                                    if (shippingCourier !== null) {
                                        bodyPayload.shipping_courier = shippingCourier;
                                    }
                                    if (trackingNumber !== null) {
                                        bodyPayload.tracking_number = trackingNumber;
                                    }
                                    const res = await fetch(`/dashboard/orders/${encodeURIComponent(order.id)}/status`, {
                                        method: 'PATCH',
                                        headers: {
                                            'Accept': 'application/json',
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                        },
                                        body: JSON.stringify(bodyPayload),
                                    });
                                    const data = await res.json().catch(() => ({}));
                                    if (res.ok && data.order) {
                                        Object.assign(order, data.order);
                                    }
                                    await this.refreshAnalytics();
                                } catch {
                                    // Keep local UI update even if offline.
                                }
                            }

                            this.showToast(trackingNumber ? `Resi ${orderId} disimpan (${trackingNumber})` : ('Status ' + orderId + ' diubah ke ' + newStatus));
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
                                this.productForm = {
                                    placement: 'shop',
                                    highlight: '',
                                    ...product,
                                };
                            } else {
                                this.productForm = {
                                    id: null,
                                    sku: 'YUD-' + String(Math.floor(1000 + Math.random() * 9000)),
                                    name: '',
                                    category: this.categories[0]?.name ?? 'Peralatan Dapur',
                                    brand: this.brands[0]?.name ?? 'Miyako',
                                    placement: 'shop',
                                    price: 250000,
                                    stock: 10,
                                    negotiable: true,
                                    highlight: '',
                                };
                            }
                            if (this.$refs.productImageInput) {
                                this.$refs.productImageInput.value = '';
                            }
                            this.productModalOpen = true;
                        },

                        async saveProduct() {
                            if (!this.productForm.name.trim()) {
                                this.showToast('Nama produk wajib diisi');
                                return;
                            }

                            this.savingProduct = true;
                            try {
                                const isEditing = Boolean(this.productForm.id);
                                const formData = new FormData();
                                if (isEditing) {
                                    formData.append('_method', 'PATCH');
                                }
                                formData.append('sku', String(this.productForm.sku || '').trim());
                                formData.append('name', String(this.productForm.name || '').trim());
                                formData.append('category', String(this.productForm.category || 'Produk'));
                                formData.append('brand', String(this.productForm.brand || 'Generic'));
                                formData.append('placement', String(this.productForm.placement || 'shop'));
                                formData.append('price', String(Math.max(1000, Number(this.productForm.price) || 0)));
                                formData.append('stock', String(Math.max(0, Number(this.productForm.stock) || 0)));
                                formData.append('negotiable', this.productForm.negotiable ? '1' : '0');
                                formData.append('highlight', String(this.productForm.highlight || ''));

                                const imageFile = this.$refs.productImageInput?.files?.[0];
                                if (imageFile) {
                                    formData.append('image', imageFile);
                                }

                                const url = isEditing
                                    ? `/dashboard/products/${encodeURIComponent(this.productForm.id)}`
                                    : '/dashboard/products';

                                const res = await fetch(url, {
                                    method: 'POST',
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                    },
                                    body: formData,
                                });

                                const data = await res.json().catch(() => ({}));
                                if (!res.ok) {
                                    const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                                    this.showToast(firstErr || data.message || 'Gagal menyimpan produk');
                                    return;
                                }

                                if (isEditing) {
                                    const idx = this.products.findIndex((p) => Number(p.id) === Number(this.productForm.id));
                                    if (idx !== -1) this.products[idx] = data.product;
                                    this.showToast(data.message || 'Produk diperbarui');
                                } else {
                                    this.products.unshift(data.product);
                                    this.showToast(data.message || 'Produk baru ditambahkan');
                                }
                                this.productModalOpen = false;
                            } catch {
                                this.showToast('Koneksi bermasalah saat menyimpan produk');
                            } finally {
                                this.savingProduct = false;
                            }
                        },

                        deleteProduct(id) {
                            const target = this.products.find((p) => Number(p.id) === Number(id));
                            this.openConfirmDialog({
                                title: 'Hapus Produk?',
                                message: `Produk "${target?.name ?? 'ini'}" akan dihapus permanen dari katalog database. Pastikan produk tidak sedang dipesan.`,
                                confirmLabel: 'Hapus Produk',
                                onConfirm: async () => {
                                    try {
                                        const res = await fetch(`/dashboard/products/${encodeURIComponent(id)}`, {
                                            method: 'DELETE',
                                            headers: {
                                                'Accept': 'application/json',
                                                'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                            },
                                        });
                                        if (!res.ok) {
                                            const data = await res.json().catch(() => ({}));
                                            this.showToast(data.message || 'Gagal menghapus produk');
                                            return;
                                        }
                                        this.products = this.products.filter((p) => Number(p.id) !== Number(id));
                                        this.showToast('Produk dihapus dari database');
                                    } catch {
                                        this.showToast('Gagal menghubungi server');
                                    }
                                },
                            });
                        },

                        async toggleProductNegotiable(id) {
                            const p = this.products.find((item) => Number(item.id) === Number(id));
                            if (!p) return;
                            const nextNegotiable = !p.negotiable;
                            p.negotiable = nextNegotiable;
                            try {
                                await fetch(`/dashboard/products/${encodeURIComponent(id)}/stock`, {
                                    method: 'PATCH',
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                    },
                                    body: JSON.stringify({ negotiable: nextNegotiable }),
                                });
                            } catch {}
                            this.showToast('Opsi nego ' + p.name + ' diperbarui');
                        },

                        async adjustStock(id, delta) {
                            const p = this.products.find((item) => Number(item.id) === Number(id));
                            if (!p) return;
                            p.stock = Math.max(0, Number(p.stock) + delta);
                            try {
                                const res = await fetch(`/dashboard/products/${encodeURIComponent(id)}/stock`, {
                                    method: 'PATCH',
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                    },
                                    body: JSON.stringify({ delta }),
                                });
                                const data = await res.json().catch(() => ({}));
                                if (res.ok && data.product) {
                                    p.stock = data.product.stock;
                                }
                            } catch {}
                            this.showToast('Stok ' + p.name + ' menjadi ' + p.stock + ' unit');
                        },

                        countProductsByCategory(name) {
                            return this.products.filter((p) => p.category === name).length;
                        },

                        openCategoryModal(cat = null) {
                            this.categoryForm = cat ? { ...cat } : { id: null, name: '', description: '' };
                            this.categoryModalOpen = true;
                        },

                        async saveCategory() {
                            const name = (this.categoryForm.name || '').trim();
                            if (! name) {
                                this.showToast('Nama kategori wajib diisi');
                                return;
                            }
                            const isEdit = Boolean(this.categoryForm.id);
                            const url = isEdit
                                ? `/dashboard/categories/${encodeURIComponent(this.categoryForm.id)}`
                                : '/dashboard/categories';
                            try {
                                const res = await fetch(url, {
                                    method: isEdit ? 'PATCH' : 'POST',
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                    },
                                    body: JSON.stringify({
                                        name,
                                        description: (this.categoryForm.description || '').trim(),
                                    }),
                                });
                                const data = await res.json().catch(() => ({}));
                                if (! res.ok || ! data.category) {
                                    this.showToast(data.message || 'Gagal menyimpan kategori');
                                    return;
                                }
                                if (isEdit) {
                                    const idx = this.categories.findIndex((c) => Number(c.id) === Number(data.category.id));
                                    if (idx !== -1) this.categories[idx] = data.category;
                                } else {
                                    this.categories.push(data.category);
                                }
                                this.categoryModalOpen = false;
                                this.showToast(data.message || 'Kategori tersimpan di database');
                            } catch {
                                this.showToast('Gagal menghubungi server');
                            }
                        },

                        deleteCategory(id) {
                            const target = this.categories.find((c) => Number(c.id) === Number(id));
                            const linkedCount = target ? this.countProductsByCategory(target.name) : 0;
                            this.openConfirmDialog({
                                title: 'Hapus Kategori Produk?',
                                message: linkedCount > 0
                                    ? `Kategori "${target.name}" masih digunakan oleh ${linkedCount} produk. Yakin ingin menghapus kategori ini?`
                                    : `Kategori "${target?.name ?? 'ini'}" akan dihapus secara permanen dari database.`,
                                confirmLabel: 'Hapus Kategori',
                                onConfirm: async () => {
                                    try {
                                        const res = await fetch(`/dashboard/categories/${encodeURIComponent(id)}`, {
                                            method: 'DELETE',
                                            headers: {
                                                'Accept': 'application/json',
                                                'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                            },
                                        });
                                        const data = await res.json().catch(() => ({}));
                                        if (! res.ok) {
                                            this.showToast(data.message || 'Gagal menghapus kategori');
                                            return;
                                        }
                                        this.categories = this.categories.filter((c) => Number(c.id) !== Number(id));
                                        this.showToast(data.message || 'Kategori dihapus dari database');
                                    } catch {
                                        this.showToast('Gagal menghubungi server');
                                    }
                                },
                            });
                        },

                        countProductsByBrand(name) {
                            return this.products.filter((p) => p.brand === name).length;
                        },

                        openBrandModal(brand = null) {
                            this.brandForm = brand ? { ...brand } : { id: null, name: '', warranty: 'Garansi Resmi 2 Tahun' };
                            this.brandModalOpen = true;
                        },

                        async saveBrand() {
                            const name = (this.brandForm.name || '').trim();
                            if (! name) {
                                this.showToast('Nama brand wajib diisi');
                                return;
                            }
                            const isEdit = Boolean(this.brandForm.id);
                            const url = isEdit
                                ? `/dashboard/brands/${encodeURIComponent(this.brandForm.id)}`
                                : '/dashboard/brands';
                            try {
                                const res = await fetch(url, {
                                    method: isEdit ? 'PATCH' : 'POST',
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                    },
                                    body: JSON.stringify({
                                        name,
                                        warranty: (this.brandForm.warranty || '').trim(),
                                    }),
                                });
                                const data = await res.json().catch(() => ({}));
                                if (! res.ok || ! data.brand) {
                                    this.showToast(data.message || 'Gagal menyimpan brand');
                                    return;
                                }
                                if (isEdit) {
                                    const idx = this.brands.findIndex((b) => Number(b.id) === Number(data.brand.id));
                                    if (idx !== -1) this.brands[idx] = data.brand;
                                } else {
                                    this.brands.push(data.brand);
                                }
                                this.brandModalOpen = false;
                                this.showToast(data.message || 'Brand tersimpan di database');
                            } catch {
                                this.showToast('Gagal menghubungi server');
                            }
                        },

                        deleteBrand(id) {
                            const target = this.brands.find((b) => Number(b.id) === Number(id));
                            const linkedCount = target ? this.countProductsByBrand(target.name) : 0;
                            this.openConfirmDialog({
                                title: 'Hapus Brand / Merek?',
                                message: linkedCount > 0
                                    ? `Brand "${target.name}" masih terhubung dengan ${linkedCount} produk. Yakin ingin menghapus brand ini?`
                                    : `Brand "${target?.name ?? 'ini'}" akan dihapus permanen dari database.`,
                                confirmLabel: 'Hapus Brand',
                                onConfirm: async () => {
                                    try {
                                        const res = await fetch(`/dashboard/brands/${encodeURIComponent(id)}`, {
                                            method: 'DELETE',
                                            headers: {
                                                'Accept': 'application/json',
                                                'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                            },
                                        });
                                        const data = await res.json().catch(() => ({}));
                                        if (! res.ok) {
                                            this.showToast(data.message || 'Gagal menghapus brand');
                                            return;
                                        }
                                        this.brands = this.brands.filter((b) => Number(b.id) !== Number(id));
                                        this.showToast(data.message || 'Brand dihapus dari database');
                                    } catch {
                                        this.showToast('Gagal menghubungi server');
                                    }
                                },
                            });
                        },

                        openOrderModal() {
                            this.orderForm = { product: '', customer: '', total: 0, pic: 'Admin Yudindo', priority: 'Sedang' };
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
                            const target = this.orders.find((o) => o.id === id);
                            this.openConfirmDialog({
                                title: 'Hapus Pesanan Permanen?',
                                message: `Pesanan ${id} (${target?.product ?? 'pesanan'}) akan dihapus permanen dari database dan tidak dapat dipulihkan.`,
                                confirmLabel: 'Hapus Permanen',
                                onConfirm: () => {
                                    this.orders = this.orders.filter((o) => o.id !== id);

                                    if (target && (target.is_whatsapp_order || String(id).startsWith('#WA-') || String(id).startsWith('#MT-'))) {
                                        fetch(`/dashboard/orders/${encodeURIComponent(id)}`, {
                                            method: 'DELETE',
                                            headers: {
                                                'Accept': 'application/json',
                                                'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                            },
                                        }).then(() => this.refreshAnalytics()).catch(() => {
                                            // Keep local deletion even if offline.
                                        });
                                    }

                                    this.showToast('Pesanan ' + id + ' dihapus');
                                },
                            });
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
                            this.promoForm = { code: '', name: '', type: 'fixed', value: 50000, min_purchase: 200000, usage_limit: 100, description: '' };
                            this.promoModalOpen = true;
                        },

                        async savePromo() {
                            if (!this.promoForm.code.trim()) {
                                this.showToast('Kode voucher wajib diisi');
                                return;
                            }
                            try {
                                const res = await fetch('/dashboard/vouchers', {
                                    method: 'POST',
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                    },
                                    body: JSON.stringify({
                                        code: this.promoForm.code.trim().toUpperCase(),
                                        name: (this.promoForm.name || this.promoForm.code).trim(),
                                        type: this.promoForm.type || 'fixed',
                                        value: Number(this.promoForm.value || 10000),
                                        min_purchase: Number(this.promoForm.min_purchase || 0),
                                        usage_limit: this.promoForm.usage_limit ? Number(this.promoForm.usage_limit) : null,
                                        description: this.promoForm.description || '',
                                        is_active: true,
                                    }),
                                });
                                const data = await res.json().catch(() => ({}));
                                if (!res.ok) {
                                    const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                                    this.showToast(firstErr || data.message || 'Gagal membuat voucher');
                                    return;
                                }
                                this.promos.unshift(mapVoucherToPromoCard(data.voucher));
                                this.promoModalOpen = false;
                                this.showToast(data.message || 'Voucher baru ditambahkan');
                            } catch {
                                this.showToast('Koneksi bermasalah saat membuat voucher');
                            }
                        },

                        async togglePromo(id) {
                            const promo = this.promos.find((p) => Number(p.id) === Number(id));
                            if (!promo) return;
                            const nextActive = !promo.active;
                            promo.active = nextActive;
                            if (promo.is_server_voucher) {
                                try {
                                    await fetch(`/dashboard/vouchers/${encodeURIComponent(id)}`, {
                                        method: 'PATCH',
                                        headers: {
                                            'Accept': 'application/json',
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                        },
                                        body: JSON.stringify({ is_active: nextActive }),
                                    });
                                } catch {}
                            }
                            this.showToast('Status voucher ' + promo.code + ' diperbarui');
                        },

                        deletePromo(id) {
                            const target = this.promos.find((p) => Number(p.id) === Number(id));
                            this.openConfirmDialog({
                                title: 'Hapus Kode Voucher?',
                                message: `Voucher "${target?.code ?? 'ini'}" akan dihapus permanen dan tidak dapat digunakan lagi.`,
                                confirmLabel: 'Hapus Voucher',
                                onConfirm: async () => {
                                    if (target?.is_server_voucher) {
                                        try {
                                            await fetch(`/dashboard/vouchers/${encodeURIComponent(id)}`, {
                                                method: 'DELETE',
                                                headers: {
                                                    'Accept': 'application/json',
                                                    'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                                },
                                            });
                                        } catch {}
                                    }
                                    this.promos = this.promos.filter((p) => Number(p.id) !== Number(id));
                                    this.showToast('Voucher dihapus');
                                },
                            });
                        },

                        toggleReviewApproval(id) {
                            const rev = this.reviews.find((r) => Number(r.id) === Number(id));
                            if (! rev) {
                                return;
                            }

                            rev.approved = ! rev.approved;

                            if (rev.is_server_review) {
                                fetch(`/dashboard/reviews/${encodeURIComponent(id)}/toggle`, {
                                    method: 'PATCH',
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                    },
                                }).catch(() => {
                                    // Keep local UI update even if offline.
                                });
                            }

                            this.showToast('Status ulasan diperbarui');
                        },

                        deleteReview(id) {
                            const target = this.reviews.find((r) => Number(r.id) === Number(id));
                            this.openConfirmDialog({
                                title: 'Hapus Ulasan Pelanggan?',
                                message: `Ulasan dari "${target?.customer ?? 'pelanggan'}" akan dihapus permanen dari database dan halaman toko.`,
                                confirmLabel: 'Hapus Ulasan',
                                onConfirm: () => {
                                    this.reviews = this.reviews.filter((r) => Number(r.id) !== Number(id));

                                    if (target && target.is_server_review) {
                                        fetch(`/dashboard/reviews/${encodeURIComponent(id)}`, {
                                            method: 'DELETE',
                                            headers: {
                                                'Accept': 'application/json',
                                                'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                            },
                                        }).catch(() => {
                                            // Keep local deletion even if offline.
                                        });
                                    }

                                    this.showToast('Komentar produk dihapus');
                                },
                            });
                        },

                        totalOrdersValue() {
                            return this.orders.reduce((sum, o) => sum + Number(o.total || 0), 0);
                        },

                        ordersInReportPeriod() {
                            if (this.dashboardPeriod === 'Semua') {
                                return this.orders;
                            }
                            const nowMs = Date.now();
                            const dayMs = 86400000;
                            const windowMs = this.dashboardPeriod === 'Hari ini'
                                ? dayMs
                                : (this.dashboardPeriod === 'Minggu ini' ? 7 * dayMs : 30 * dayMs);

                            return this.orders.filter((order) => {
                                if (! order.created_at) {
                                    return true;
                                }
                                const ts = Date.parse(order.created_at);
                                if (Number.isNaN(ts)) {
                                    return true;
                                }
                                return (nowMs - ts) <= windowMs;
                            });
                        },

                        reportSummary() {
                            const scoped = this.ordersInReportPeriod();
                            const totalCount = scoped.length;
                            const validOrders = scoped.filter((o) => o.status !== 'Ditolak' && o.status !== 'Dibatalkan');
                            const grossRevenue = validOrders.reduce((sum, o) => sum + Number(o.total || 0), 0);
                            const averageOrder = validOrders.length > 0 ? Math.round(grossRevenue / validOrders.length) : 0;
                            const completedCount = scoped.filter((o) => ['Terkirim', 'Diterima', 'Lunas (Midtrans)', 'Selesai', 'Diproses', 'Dikirim'].includes(o.status)).length;
                            const pendingCount = scoped.filter((o) => ['Menunggu ACC', 'Menunggu Pembayaran', 'In Review', 'Proses Instalasi'].includes(o.status)).length;
                            const rejectedCount = scoped.filter((o) => o.status === 'Ditolak' || o.status === 'Dibatalkan').length;
                            const completionRate = totalCount > 0 ? Math.round((completedCount / totalCount) * 100) : 0;

                            return {
                                totalCount,
                                grossRevenue,
                                averageOrder,
                                completedCount,
                                pendingCount,
                                rejectedCount,
                                completionRate,
                            };
                        },

                        reportStatusBreakdown() {
                            const scoped = this.ordersInReportPeriod();
                            const groups = [
                                {
                                    label: 'Lunas, Diterima & Terkirim',
                                    dotClass: 'bg-emerald-500',
                                    items: scoped.filter((o) => ['Diterima', 'Terkirim', 'Lunas (Midtrans)', 'Selesai', 'Diproses', 'Dikirim'].includes(o.status)),
                                },
                                {
                                    label: 'Proses Instalasi & Review',
                                    dotClass: 'bg-sky-500',
                                    items: scoped.filter((o) => o.status === 'Proses Instalasi' || o.status === 'In Review'),
                                },
                                {
                                    label: 'Menunggu ACC / Pembayaran',
                                    dotClass: 'bg-amber-500',
                                    items: scoped.filter((o) => o.status === 'Menunggu ACC' || o.status === 'Menunggu Pembayaran'),
                                },
                                {
                                    label: 'Ditolak / Dibatalkan',
                                    dotClass: 'bg-rose-500',
                                    items: scoped.filter((o) => o.status === 'Ditolak' || o.status === 'Dibatalkan'),
                                },
                            ];

                            return groups.map((g) => ({
                                label: g.label,
                                dotClass: g.dotClass,
                                count: g.items.length,
                                value: g.items.reduce((sum, o) => sum + Number(o.total || 0), 0),
                            }));
                        },

                        reportFilteredOrders() {
                            const q = this.reportSearch.trim().toLowerCase();
                            return this.ordersInReportPeriod().filter((order) => {
                                if (this.reportStatusFilter === 'completed' && ! ['Diterima', 'Terkirim', 'Lunas (Midtrans)', 'Selesai', 'Diproses', 'Dikirim'].includes(order.status)) {
                                    return false;
                                }
                                if (this.reportStatusFilter === 'pending' && ! ['Menunggu ACC', 'Menunggu Pembayaran', 'In Review', 'Proses Instalasi'].includes(order.status)) {
                                    return false;
                                }
                                if (this.reportStatusFilter === 'rejected' && ! ['Ditolak', 'Dibatalkan'].includes(order.status)) {
                                    return false;
                                }
                                if (q !== '') {
                                    const hay = `${order.id} ${order.product} ${order.customer} ${order.pic} ${order.status}`.toLowerCase();
                                    return hay.includes(q);
                                }
                                return true;
                            });
                        },

                        categoryRevenueSummary() {
                            const periodKey = this.dashboardPeriod === 'Semua' ? 'all' : this.dashboardPeriod;
                            const serverByPeriod = this.analytics?.categoryRevenue?.[periodKey]
                                ?? this.analytics?.categoryRevenue?.all;

                            if (Array.isArray(serverByPeriod) && serverByPeriod.length > 0) {
                                return serverByPeriod;
                            }

                            return this.categories.map((cat) => ({
                                category: cat.name,
                                revenue: 0,
                                units: 0,
                                share: 0,
                                percent: 0,
                            }));
                        },

                        exportCsvReport() {
                            window.location.href = '{{ route('admin.orders.export') }}';
                            this.showToast('Mengunduh laporan CSV dari database...');
                        },

                        async saveSettings(message) {
                            this.persist();
                            try {
                                const res = await fetch(ADMIN_SETTINGS_URL, {
                                    method: 'PATCH',
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                    },
                                    body: JSON.stringify({
                                        storeName: this.settings.storeName,
                                        hours: this.settings.hours,
                                        address: this.settings.address,
                                        whatsapp: this.settings.whatsapp,
                                        email: this.settings.email,
                                    }),
                                });
                                const data = await res.json().catch(() => ({}));
                                if (! res.ok) {
                                    this.showToast(data.message || 'Gagal menyimpan pengaturan ke database');
                                    return;
                                }
                                if (data.settings) {
                                    this.settings = { ...this.settings, ...data.settings };
                                    this.persist();
                                }
                                this.showToast(data.message || message || 'Pengaturan disimpan ke database');
                            } catch {
                                this.showToast('Gagal menghubungi server');
                            }
                        },

                        async refreshAuditLogs(showFeedback = false) {
                            if (! this.isAdmin || this.loadingAuditLogs) return;
                            this.loadingAuditLogs = true;
                            try {
                                const res = await fetch(ADMIN_AUDIT_LOGS_URL, {
                                    headers: { 'Accept': 'application/json' },
                                });
                                if (res.ok) {
                                    const data = await res.json();
                                    if (Array.isArray(data.logs)) {
                                        this.auditLogs = data.logs;
                                        this.bumpFilterTick('auditFilterTick');
                                        if (showFeedback) {
                                            this.showToast('Audit log berhasil disegarkan');
                                        }
                                    }
                                }
                            } catch {
                                if (showFeedback) this.showToast('Gagal memuat audit log');
                            } finally {
                                this.loadingAuditLogs = false;
                            }
                        },

                        filteredAuditLogs() {
                            const q = (this.auditSearch || '').trim().toLowerCase();
                            return (this.auditLogs || []).filter((log) => {
                                if (this.auditRoleFilter !== 'all' && log.actor_role !== this.auditRoleFilter) {
                                    return false;
                                }
                                if (this.auditTargetFilter !== 'all' && log.target_type !== this.auditTargetFilter) {
                                    return false;
                                }
                                if (q !== '') {
                                    const haystack = `${log.actor_name} ${log.actor_email || ''} ${log.action} ${log.target_type} ${log.target_label} ${log.description}`.toLowerCase();
                                    return haystack.includes(q);
                                }
                                return true;
                            });
                        },

                        auditActionBadge(action) {
                            const a = String(action || '');
                            if (a.includes('deleted')) return 'bg-rose-500/15 text-rose-700 dark:text-rose-300';
                            if (a.includes('created')) return 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300';
                            if (a.includes('login')) return 'bg-sky-500/15 text-sky-700 dark:text-sky-300';
                            return 'bg-[#0E8A80]/15 text-[#0B5F58] dark:text-[#2DD4BF]';
                        },

                        async sendTestMail() {
                            const email = (this.testMailEmail || '').trim();
                            if (! email) {
                                this.showToast('Masukkan alamat email tujuan terlebih dahulu');
                                return;
                            }
                            this.sendingTestMail = true;
                            try {
                                const res = await fetch(ADMIN_TEST_MAIL_URL, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': DASHBOARD_CSRF,
                                    },
                                    body: JSON.stringify({ email }),
                                });
                                const data = await res.json().catch(() => ({}));
                                this.showToast(data.message || (res.ok ? 'Email uji terkirim' : 'Gagal mengirim email uji'));
                            } catch (e) {
                                this.showToast('Koneksi gagal saat mengirim email uji');
                            } finally {
                                this.sendingTestMail = false;
                            }
                        },
                    };
                };
            })();
        </script>
    </body>
</html>
