@extends('layouts.app')

@section('title', 'Pesanan Saya — Yudindo Elektrik')
@section('meta_description', 'Pantau status pesanan belum dibayar, sudah dibayar, pengiriman, riwayat transaksi, dan pengaturan akun Anda di Yudindo Elektrik.')

@push('head')
<style>
    @keyframes yudindoOrderCardIn {
        from {
            opacity: 0;
            transform: translate3d(0, 10px, 0) scale(0.99);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
    }

    @keyframes yudindoOrderDetailIn {
        from {
            opacity: 0;
            transform: translate3d(0, 14px, 0) scale(0.992);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
    }

    .order-card-enter {
        animation: yudindoOrderCardIn 320ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .order-detail-enter {
        animation: yudindoOrderDetailIn 340ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @media (prefers-reduced-motion: reduce) {
        .order-card-enter,
        .order-detail-enter {
            animation: none !important;
        }
    }
</style>
@endpush

@section('content')
    <div
        x-data="customerOrdersPage({
            orders: @js($orders),
            customer: @js($customer),
            profileUpdateUrl: @js(route('customer.profile.update')),
            openAccountPanel: @js(request()->query('tab') === 'akun'),
            snapUrl: @js($midtransSnapUrl),
            clientKey: @js($midtransClientKey),
            whatsapp: @js($whatsapp),
        })"
        class="yudindo-dot-canvas min-h-screen w-full max-w-full overflow-x-clip pb-16 pt-24 text-[#0E1F22] transition-colors duration-300 dark:text-[#F4F4F1] sm:pt-32 lg:pt-36"
    >
        <div class="mx-auto w-full max-w-[1680px] px-4 sm:px-6 lg:px-8 xl:px-10">
            {{-- Top Page Header + Unified Filter Tabs --}}
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div>
                    <h1 class="text-3xl font-black tracking-[-0.03em] text-[#09191F] dark:text-[#F4F4F1] sm:text-4xl">
                        <span x-text="$store.prefs.pick('Pesanan', 'My')">Pesanan</span> <span class="font-serif italic font-bold text-[#0B746B] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('Saya', 'Orders')">Saya</span>
                    </h1>
                </div>

                {{-- Desktop Filter Pill Tabs (Mobile uses compact Search + Status Dropdown below) --}}
                <div
                    class="hidden lg:flex lg:flex-wrap lg:items-center lg:gap-2"
                    role="tablist"
                    aria-label="Filter status pesanan"
                >
                    <template x-for="tab in tabs" :key="tab.key">
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(activeTab === tab.key).toString()"
                            @click="setTab(tab.key)"
                            :class="activeTab === tab.key
                                ? 'bg-[#0B1E22] text-white border-[#0B1E22] shadow-xs dark:bg-[#0E8A80] dark:border-[#0E8A80]'
                                : 'bg-white text-[#4D6367] border-[#C5D4D1] hover:border-[#0E1F22] hover:text-[#0E1F22] dark:bg-[#131E24] dark:text-slate-300 dark:border-white/15 dark:hover:border-[#2DD4BF] dark:hover:text-white'"
                            class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-full border-[1.5px] px-4 py-2 text-xs font-bold transition-all duration-200 active:scale-[0.98]"
                        >
                            <span class="truncate" x-text="$store.prefs.pick(tab.label, tab.label_en)"></span>
                            <span
                                x-show="tab.key === 'all' || countByTab(tab.key) > 0"
                                :class="activeTab === tab.key
                                    ? 'bg-white/18 text-white'
                                    : 'bg-[#112428]/[0.07] text-[#0E1F22] dark:bg-white/10 dark:text-[#F4F4F1]'"
                                class="shrink-0 rounded-full px-1.5 py-0.5 font-mono text-[10px] font-extrabold leading-none tabular-nums"
                                x-text="countByTab(tab.key)"
                            ></span>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Feedback Banners --}}
            @if (session('status'))
                <div class="mt-5 rounded-2xl border border-[#0E8A80]/25 bg-[#E3F5F2] px-4 py-3 text-xs font-semibold text-[#0B5F58] dark:border-[#2DD4BF]/30 dark:bg-[#0E8A80]/20 dark:text-[#2DD4BF]">
                    {{ session('status') }}
                </div>
            @endif

            <div
                x-cloak
                x-show="feedback !== ''"
                class="mt-5 flex items-center justify-between rounded-2xl border border-[#0E8A80]/25 bg-[#E3F5F2] px-4 py-3 text-xs font-semibold text-[#0B5F58] dark:border-[#2DD4BF]/30 dark:bg-[#0E8A80]/20 dark:text-[#2DD4BF]"
            >
                <span x-text="feedback"></span>
                <button type="button" @click="feedback = ''" class="cursor-pointer opacity-70 hover:opacity-100">✕</button>
            </div>

            <div
                x-cloak
                x-show="errorMsg !== ''"
                class="mt-5 flex items-center justify-between rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/15 dark:text-rose-200"
            >
                <span x-text="errorMsg"></span>
                <button type="button" @click="errorMsg = ''" class="cursor-pointer opacity-70 hover:opacity-100">✕</button>
            </div>

            {{-- 2-Column Split Master-Detail Layout (Mobile: List first, Detail on tap; Desktop: Split) --}}
            <div class="mt-6 grid gap-6 border-t-[1.5px] border-[#C5D4D1] pt-6 dark:border-white/12 sm:mt-8 sm:pt-7 lg:grid-cols-12 lg:items-stretch lg:gap-0">
                {{-- LEFT PANEL: Search + Order List --}}
                <aside
                    :class="mobileDetailOpen ? 'hidden lg:flex' : 'flex'"
                    class="min-w-0 max-w-full flex-col lg:col-span-5 lg:h-[calc(100vh-14.5rem)] lg:min-h-[540px] lg:border-r-[1.5px] lg:border-[#C5D4D1] lg:pr-8 dark:lg:border-white/12 xl:col-span-4"
                >
                    {{-- Compact Search Bar + Status Dropdown (Single compact row on mobile/tablet) --}}
                    <div class="relative z-30 flex shrink-0 items-center gap-2">
                        <div class="relative min-w-0 flex-1">
                            <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#7B9094] dark:text-slate-400 sm:left-3.5 sm:h-4 sm:w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                            <input
                                type="search"
                                x-model="searchQuery"
                                :placeholder="$store.prefs.pick('Cari pesanan...', 'Search orders...')"
                                placeholder="Cari pesanan..."
                                class="w-full rounded-xl border-[1.5px] border-[#C5D4D1] bg-white py-2 pl-9 pr-3 text-xs text-[#0E1F22] placeholder-[#7B9094] transition-colors focus:border-[#0E8A80] focus:bg-white focus:outline-none dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-slate-500 dark:focus:border-[#2DD4BF] sm:py-2.5 sm:pl-10 sm:pr-4"
                            >
                        </div>

                        {{-- Mobile & Tablet Status Filter Dropdown --}}
                        <div
                            x-data="{ statusMenuOpen: false }"
                            @click.outside="statusMenuOpen = false"
                            @keydown.escape.window="statusMenuOpen = false"
                            class="relative shrink-0 lg:hidden"
                        >
                            <button
                                type="button"
                                @click="statusMenuOpen = ! statusMenuOpen"
                                :aria-expanded="statusMenuOpen.toString()"
                                aria-haspopup="listbox"
                                aria-label="Filter status pesanan"
                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border-[1.5px] border-[#0B1E22] bg-[#0B1E22] px-3 py-2 text-xs font-bold text-white shadow-2xs transition-colors hover:bg-[#0E8A80] dark:border-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] sm:px-3.5 sm:py-2.5"
                            >
                                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                                </svg>
                                <span
                                    class="max-w-[96px] truncate sm:max-w-[130px]"
                                    x-text="$store.prefs.pick((tabs.find((t) => t.key === activeTab) || tabs[0]).label, (tabs.find((t) => t.key === activeTab) || tabs[0]).label_en)"
                                >Semua</span>
                                <span
                                    class="rounded-full bg-white/18 px-1.5 py-0.5 font-mono text-[10px] font-extrabold leading-none tabular-nums text-white"
                                    x-text="countByTab(activeTab)"
                                ></span>
                                <svg
                                    viewBox="0 0 24 24"
                                    class="h-3.5 w-3.5 shrink-0 transition-transform duration-200"
                                    :class="statusMenuOpen ? 'rotate-180' : ''"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <polyline points="6 9 12 15 18 9" />
                                </svg>
                            </button>

                            <div
                                x-cloak
                                x-show="statusMenuOpen"
                                x-transition:enter="transition ease-out duration-180"
                                x-transition:enter-start="opacity-0 -translate-y-1.5 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="transition ease-in duration-120"
                                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                x-transition:leave-end="opacity-0 -translate-y-1.5 scale-95"
                                role="listbox"
                                class="absolute right-0 top-full z-50 mt-2 w-56 origin-top-right rounded-2xl border border-[#112428]/12 bg-white/98 p-1.5 shadow-[0_20px_48px_-14px_rgba(17,36,40,0.22)] backdrop-blur-xl dark:border-white/15 dark:bg-[#131E24]"
                            >
                                <template x-for="tab in tabs" :key="'mob-tab-' + tab.key">
                                    <button
                                        type="button"
                                        role="option"
                                        :aria-selected="(activeTab === tab.key).toString()"
                                        @click="setTab(tab.key); statusMenuOpen = false"
                                        :class="activeTab === tab.key
                                            ? 'bg-[#E6F4F2] text-[#0B5F58] font-bold dark:bg-[#0E8A80]/25 dark:text-[#2DD4BF]'
                                            : 'text-[#0E1F22] hover:bg-[#F4F7F6] dark:text-slate-200 dark:hover:bg-white/8'"
                                        class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3 py-2.5 text-left text-xs transition-colors"
                                    >
                                        <span x-text="$store.prefs.pick(tab.label, tab.label_en)"></span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <span
                                                :class="activeTab === tab.key
                                                    ? 'bg-[#0E8A80]/15 text-[#0B5F58] dark:bg-[#2DD4BF]/20 dark:text-[#2DD4BF]'
                                                    : 'bg-[#112428]/[0.06] text-[#64787B] dark:bg-white/10 dark:text-slate-300'"
                                                class="rounded-full px-1.5 py-0.5 font-mono text-[10px] font-bold leading-none tabular-nums"
                                                x-text="countByTab(tab.key)"
                                            ></span>
                                            <svg
                                                x-show="activeTab === tab.key"
                                                viewBox="0 0 24 24"
                                                class="h-3.5 w-3.5 shrink-0 text-[#0E8A80] dark:text-[#2DD4BF]"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2.6"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true"
                                            >
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                        </span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- Order Cards (Natural page scroll on mobile; independent wheel scroll on desktop) --}}
                    <div
                        @wheel="if (window.innerWidth < 1024) return; const el = $el; const hasScroll = el.scrollHeight > el.clientHeight + 2; if (!hasScroll) return; const atTop = el.scrollTop <= 1 && $event.deltaY < 0; const atBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 1 && $event.deltaY > 0; if (!atTop && !atBottom) { $event.stopPropagation(); }"
                        class="mt-4 space-y-2.5 lg:min-h-0 lg:flex-1 lg:overflow-y-auto lg:pr-1.5"
                    >
                        <template x-for="(order, idx) in filteredOrders" :key="activeTab + '-' + listAnimTick + '-' + orderKey(order) + '-' + idx">
                            <button
                                type="button"
                                @click="selectOrder(order)"
                                :style="`animation-delay: ${Math.min(idx, 6) * 35}ms`"
                                :class="selectedKey === orderKey(order)
                                    ? 'border-[1.5px] border-[#0E8A80] bg-[#F2FAF8]/80 ring-1 ring-[#0E8A80]/25 dark:border-[#2DD4BF] dark:bg-[#0E8A80]/15 dark:ring-[#2DD4BF]/25'
                                    : 'border-[1.5px] border-[#CFDCD9] bg-white hover:border-[#0E8A80]/60 hover:bg-[#FAFDFC] dark:border-white/12 dark:bg-[#131E24] dark:hover:border-[#2DD4BF]/60 dark:hover:bg-[#18262E]'"
                                class="order-card-enter flex w-full cursor-pointer items-center gap-3.5 rounded-2xl border p-3.5 text-left transition-all duration-200 active:scale-[0.99]"
                            >
                                {{-- Product Thumbnail --}}
                                <div class="flex h-13 w-13 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#C5D4D1] bg-[#F5F8F7] dark:border-white/12 dark:bg-[#0B1215]">
                                    <template x-if="primaryImage(order)">
                                        <img
                                            :src="primaryImage(order)"
                                            :alt="primaryTitle(order)"
                                            class="h-full w-full object-cover"
                                            loading="lazy"
                                        >
                                    </template>
                                    <template x-if="!primaryImage(order)">
                                        <svg viewBox="0 0 24 24" class="h-5 w-5 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                            <path d="M3 6h18" />
                                            <path d="M16 10a4 4 0 0 1-8 0" />
                                        </svg>
                                    </template>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="truncate font-mono text-[10.5px] font-bold text-[#64787B] dark:text-slate-400" x-text="order.id || order.midtrans_order_id"></span>
                                        <span
                                            :class="badgeClass(order)"
                                            class="inline-flex shrink-0 items-center rounded-full border px-2.5 py-0.5 text-[10px] font-bold"
                                        >
                                            <span x-text="statusLabel(order)"></span>
                                        </span>
                                    </div>

                                    <p class="mt-1 truncate text-xs font-extrabold text-[#0E1F22] dark:text-[#F4F4F1]" x-text="primaryTitle(order)"></p>

                                    <div class="mt-1.5 flex items-center justify-between gap-2 text-[11px]">
                                        <span class="text-[#7B9094] dark:text-slate-400" x-text="order.date || '-'"></span>
                                        <span class="font-extrabold tabular-nums text-[#0E1F22] dark:text-[#F4F4F1]" x-text="formatRupiah(order.total)"></span>
                                    </div>
                                </div>
                            </button>
                        </template>

                        {{-- Left Empty State --}}
                        <div
                            x-cloak
                            x-show="filteredOrders.length === 0"
                            class="rounded-2xl border-[1.5px] border-dashed border-[#B8CAC7] bg-[#F9FBFB] px-4 py-12 text-center dark:border-white/15 dark:bg-[#131E24]/70"
                        >
                            <p class="text-xs font-bold text-[#0E1F22] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Belum ada pesanan ditemukan', 'No orders found')">Belum ada pesanan ditemukan</p>
                            <p class="mt-1 text-[11px] text-[#64787B] dark:text-slate-400" x-text="$store.prefs.pick('Coba ubah filter status atau kata kunci pencarian.', 'Try changing the status filter or search keyword.')">Coba ubah filter status atau kata kunci pencarian.</p>
                            <a
                                href="{{ route('shop.index') }}"
                                class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-[#0E8A80] px-4 py-2 text-xs font-bold text-white transition-colors hover:bg-[#0B1E22] dark:hover:bg-[#14B8A6]"
                            >
                                <span x-text="$store.prefs.pick('Belanja Sekarang', 'Shop Now')">Belanja Sekarang</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </aside>

                {{-- RIGHT PANEL: Selected Order Detail (Hidden on mobile until an order is tapped) --}}
                <section
                    :class="mobileDetailOpen ? 'flex' : 'hidden lg:flex'"
                    class="min-w-0 max-w-full flex-col lg:col-span-7 lg:pl-8 xl:col-span-8"
                >
                    <button
                        type="button"
                        @click="closeMobileDetail()"
                        class="mb-4 inline-flex w-fit cursor-pointer items-center gap-2 rounded-full border-[1.5px] border-[#C5D4D1] bg-white px-4 py-2 text-xs font-bold text-[#0E1F22] shadow-2xs transition-colors hover:border-[#0E8A80] hover:text-[#0E8A80] dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF] dark:hover:text-[#2DD4BF] lg:hidden"
                    >
                        <span aria-hidden="true">&larr;</span>
                        <span x-text="$store.prefs.pick('Kembali ke Daftar Pesanan', 'Back to Order List')">Kembali ke Daftar Pesanan</span>
                    </button>

                    <template x-if="selectedOrder">
                        <div :class="detailAnimating ? 'order-detail-enter' : ''">
                            {{-- Mobile-First Total Pembayaran Banner (Harga paling atas, lalu status & detail) --}}
                            <div class="mb-5 rounded-2xl bg-[#0B1E22] p-5 text-white dark:border dark:border-white/10 dark:bg-[#131E24] lg:hidden">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8DA6AA]" x-text="$store.prefs.pick('Total Pembayaran', 'Total Payment')">Total Pembayaran</span>
                                    <span
                                        :class="badgeClass(selectedOrder)"
                                        class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[10.5px] font-bold"
                                    >
                                        <span x-text="statusLabel(selectedOrder)"></span>
                                    </span>
                                </div>
                                <p class="mt-3 text-2xl font-extrabold tracking-tight tabular-nums text-white" x-text="formatRupiah(selectedOrder.total)"></p>
                            </div>

                            {{-- Detail Header --}}
                            <div class="flex flex-wrap items-start justify-between gap-4 border-b-[1.5px] border-[#C5D4D1] pb-5 dark:border-white/12">
                                <div class="min-w-0 flex-1">
                                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('Detail Pesanan', 'Order Details')">Detail Pesanan</p>
                                    <h2 class="mt-1 break-all font-mono text-base font-extrabold tracking-tight text-[#0E1F22] dark:text-[#F4F4F1] sm:text-xl" x-text="selectedOrder.midtrans_order_id || selectedOrder.id"></h2>
                                    <p class="mt-1 text-xs text-[#64787B] dark:text-slate-400">
                                        <span x-text="selectedOrder.date || '-'"></span>
                                        <template x-if="selectedOrder.time">
                                            <span> &bull; <span x-text="selectedOrder.time"></span></span>
                                        </template>
                                        <span> &bull; </span>
                                        <span x-text="paymentTypeLabel(selectedOrder)"></span>
                                        <span> &bull; </span>
                                        <span x-text="selectedOrder.payment_method === 'midtrans' ? 'Midtrans' : 'WhatsApp'"></span>
                                    </p>
                                </div>

                                <span
                                    :class="badgeClass(selectedOrder)"
                                    class="inline-flex items-center rounded-full border px-3.5 py-1.5 text-xs font-bold"
                                >
                                    <span x-text="statusLabel(selectedOrder)"></span>
                                </span>
                            </div>

                            {{-- 4-Segment Progress Bar --}}
                            <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-2.5">
                                <template x-for="(step, sIdx) in progressSteps(selectedOrder)" :key="'st-' + sIdx">
                                    <div>
                                        <div
                                            class="h-1.5 w-full rounded-full transition-colors"
                                            :class="step.barClass"
                                        ></div>
                                        <p class="mt-2 truncate text-[11px]" :class="step.textClass">
                                            <span class="font-mono font-bold" :class="step.numClass" x-text="step.num"></span>
                                            <span class="ml-1" x-text="step.label"></span>
                                        </p>
                                    </div>
                                </template>
                            </div>

                            {{-- Product Item(s) Highlight Box --}}
                            <div class="mt-5 space-y-2.5">
                                <template x-for="(item, iIdx) in (selectedOrder.items || [])" :key="'sel-item-' + iIdx">
                                    <div class="flex items-center justify-between gap-4 rounded-2xl border-[1.5px] border-[#C5D4D1] bg-[#F5F8F7] p-4 dark:border-white/12 dark:bg-[#131E24]">
                                        <div class="flex min-w-0 items-center gap-3.5">
                                            <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#C5D4D1] bg-white shadow-2xs dark:border-white/12 dark:bg-[#0B1215]">
                                                <template x-if="item.image">
                                                    <img :src="item.image" :alt="item.name" class="h-full w-full object-cover" loading="lazy">
                                                </template>
                                                <template x-if="!item.image">
                                                    <svg viewBox="0 0 24 24" class="h-5 w-5 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                                        <path d="M3 6h18" />
                                                        <path d="M16 10a4 4 0 0 1-8 0" />
                                                    </svg>
                                                </template>
                                            </div>
                                            <div class="min-w-0">
                                                <template x-if="item.detail_url">
                                                    <a :href="item.detail_url" class="line-clamp-1 text-sm font-extrabold text-[#0E1F22] transition-colors hover:text-[#0E8A80] dark:text-[#F4F4F1] dark:hover:text-[#2DD4BF]" x-text="item.name"></a>
                                                </template>
                                                <template x-if="!item.detail_url">
                                                    <p class="line-clamp-1 text-sm font-extrabold text-[#0E1F22] dark:text-[#F4F4F1]" x-text="item.name"></p>
                                                </template>
                                                <p class="mt-0.5 text-[11px] text-[#64787B] dark:text-slate-400">
                                                    <template x-if="item.sku">
                                                        <span>SKU: <span class="font-mono" x-text="item.sku"></span> &bull; </span>
                                                    </template>
                                                    <span>Qty: <span x-text="item.qty"></span></span>
                                                    <template x-if="item.withInstallation">
                                                        <span x-text="$store.prefs.pick(' • + Instalasi', ' • + Installation')"> &bull; + Instalasi</span>
                                                    </template>
                                                </p>
                                                <p class="mt-0.5 text-[11px] font-semibold text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('Garansi Resmi Yudindo Elektrik', 'Yudindo Elektrik Official Warranty')">Garansi Resmi Yudindo Elektrik</p>
                                            </div>
                                        </div>
                                        <span class="shrink-0 text-sm font-extrabold tabular-nums text-[#0E1F22] dark:text-[#F4F4F1]" x-text="formatRupiah((Number(item.price) || 0) * (Number(item.qty) || 1))"></span>
                                    </div>
                                </template>

                                <template x-if="!selectedOrder.items || selectedOrder.items.length === 0">
                                    <div class="flex items-center justify-between gap-4 rounded-2xl border-[1.5px] border-[#C5D4D1] bg-[#F5F8F7] p-4 dark:border-white/12 dark:bg-[#131E24]">
                                        <div class="flex min-w-0 items-center gap-3.5">
                                            <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#C5D4D1] bg-white dark:border-white/12 dark:bg-[#0B1215]">
                                                <template x-if="selectedOrder.thumbnail">
                                                    <img :src="selectedOrder.thumbnail" :alt="selectedOrder.product" class="h-full w-full object-cover" loading="lazy">
                                                </template>
                                                <template x-if="!selectedOrder.thumbnail">
                                                    <svg viewBox="0 0 24 24" class="h-5 w-5 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                                        <path d="M3 6h18" />
                                                        <path d="M16 10a4 4 0 0 1-8 0" />
                                                    </svg>
                                                </template>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-extrabold text-[#0E1F22] dark:text-[#F4F4F1]" x-text="selectedOrder.product"></p>
                                                <p class="mt-0.5 text-[11px] font-semibold text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('Garansi Resmi Yudindo Elektrik', 'Yudindo Elektrik Official Warranty')">Garansi Resmi Yudindo Elektrik</p>
                                            </div>
                                        </div>
                                        <span class="shrink-0 text-sm font-extrabold tabular-nums text-[#0E1F22] dark:text-[#F4F4F1]" x-text="formatRupiah(selectedOrder.total)"></span>
                                    </div>
                                </template>
                            </div>

                            {{-- 2-Column Info Grid: Alamat Pengiriman + Price Breakdown --}}
                            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                                <div class="rounded-2xl border-[1.5px] border-[#C5D4D1] bg-white p-4 dark:border-white/12 dark:bg-[#131E24]">
                                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-[#7B9094] dark:text-slate-400" x-text="$store.prefs.pick('Alamat Pengiriman', 'Shipping Address')">Alamat Pengiriman</p>
                                    <p class="mt-1.5 text-xs font-extrabold text-[#0E1F22] dark:text-[#F4F4F1]" x-text="selectedOrder.customer || profile.name"></p>
                                    <p class="mt-1 text-xs leading-relaxed text-[#64787B] dark:text-slate-300" x-text="selectedOrder.shipping_address || $store.prefs.pick('Pengiriman Standar / Ambil di Gerai Pedungan, Denpasar Selatan', 'Standard Delivery / Store Pickup at Pedungan, South Denpasar')"></p>
                                    <template x-if="selectedOrder.customer_phone">
                                        <p class="mt-1 font-mono text-[11px] text-[#7B9094] dark:text-slate-400" x-text="selectedOrder.customer_phone"></p>
                                    </template>
                                    <template x-if="selectedOrder.shipping_courier || selectedOrder.tracking_number">
                                        <div class="mt-2.5 rounded-xl border border-[#0E8A80]/30 bg-[#F2FAF8] px-3 py-2 text-[11px] dark:border-[#2DD4BF]/30 dark:bg-[#0E8A80]/15">
                                            <p class="font-bold text-[#0B5F58] dark:text-[#2DD4BF]" x-text="selectedOrder.shipping_courier || $store.prefs.pick('Kurir Pengiriman', 'Shipping Courier')"></p>
                                            <template x-if="selectedOrder.tracking_number">
                                                <div class="mt-0.5 flex items-center justify-between gap-2">
                                                    <span class="font-mono font-bold text-[#0E1F22] dark:text-[#F4F4F1]" x-text="`${$store.prefs.pick('Resi', 'Tracking')}: ${selectedOrder.tracking_number}`"></span>
                                                    <button
                                                        type="button"
                                                        @click="navigator.clipboard?.writeText(selectedOrder.tracking_number)"
                                                        class="cursor-pointer font-bold text-[#0E8A80] hover:underline dark:text-[#2DD4BF]"
                                                        x-text="$store.prefs.pick('Salin', 'Copy')"
                                                    >Salin</button>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>

                                <div class="rounded-2xl border-[1.5px] border-[#C5D4D1] bg-white p-4 text-xs dark:border-white/12 dark:bg-[#131E24]">
                                    <div class="flex items-center justify-between text-[#64787B] dark:text-slate-400">
                                        <span x-text="$store.prefs.pick('Subtotal Produk', 'Product Subtotal')">Subtotal Produk</span>
                                        <span class="font-bold tabular-nums text-[#0E1F22] dark:text-[#F4F4F1]" x-text="formatRupiah((Number(selectedOrder.total) || 0) + (Number(selectedOrder.discount_amount) || 0) - (Number(selectedOrder.shipping_cost) || 0))"></span>
                                    </div>
                                    <div class="mt-2 flex items-center justify-between text-[#64787B] dark:text-slate-400">
                                        <span x-text="selectedOrder.shipping_courier ? `${$store.prefs.pick('Ongkos Kirim', 'Shipping')} (${selectedOrder.shipping_courier})` : $store.prefs.pick('Ongkos Kirim', 'Shipping')">Ongkos Kirim</span>
                                        <span
                                            class="font-bold tabular-nums"
                                            :class="(Number(selectedOrder.shipping_cost) || 0) > 0 ? 'text-[#0E1F22] dark:text-[#F4F4F1]' : 'text-[#0E8A80] dark:text-[#2DD4BF]'"
                                            x-text="(Number(selectedOrder.shipping_cost) || 0) > 0 ? formatRupiah(selectedOrder.shipping_cost) : $store.prefs.pick('Gratis (Area Denpasar)', 'Free (Denpasar Area)')"
                                        ></span>
                                    </div>
                                    <template x-if="(Number(selectedOrder.discount_amount) || 0) > 0">
                                        <div class="mt-2 flex items-center justify-between text-[#0B5F58] dark:text-[#2DD4BF]">
                                            <span class="font-semibold" x-text="`Voucher (${selectedOrder.voucher_code || 'PROMO'})`"></span>
                                            <span class="font-bold tabular-nums" x-text="'-' + formatRupiah(selectedOrder.discount_amount)"></span>
                                        </div>
                                    </template>
                                    <div class="mt-3.5 flex items-center justify-between border-t-[1.5px] border-[#C5D4D1] pt-3 dark:border-white/12">
                                        <span class="font-extrabold text-[#0E1F22] dark:text-[#F4F4F1]">Total</span>
                                        <span class="text-base font-extrabold tabular-nums text-[#0E1F22] dark:text-[#F4F4F1]" x-text="formatRupiah(selectedOrder.total)"></span>
                                    </div>
                                </div>
                            </div>

                            {{-- Bottom Action Bar (Balanced Responsive Grid on Mobile, Split Row on Desktop) --}}
                            <div class="mt-6 flex flex-col gap-3 border-t-[1.5px] border-[#C5D4D1] pt-5 dark:border-white/12 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                                {{-- Primary CTA: Full-width prominent button first on mobile, right-aligned on sm+ --}}
                                <div class="order-1 w-full sm:order-2 sm:w-auto">
                                    <template x-if="isUnpaid(selectedOrder) && selectedOrder.midtrans_order_id">
                                        <a
                                            :href="paymentPageUrl(selectedOrder)"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#0E8A80] px-6 py-3 text-xs font-bold text-white shadow-xs transition-colors hover:bg-[#0B1E22] dark:hover:bg-[#14B8A6] sm:w-auto sm:py-2.5"
                                        >
                                            <span x-text="$store.prefs.pick('Bayar Sekarang', 'Pay Now')">Bayar Sekarang</span>
                                            <span aria-hidden="true">→</span>
                                        </a>
                                    </template>

                                    <template x-if="!isUnpaid(selectedOrder)">
                                        <a
                                            href="{{ route('shop.index') }}"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#0B1E22] px-6 py-3 text-xs font-bold text-white shadow-xs transition-colors hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] sm:w-auto sm:py-2.5"
                                        >
                                            <span x-text="$store.prefs.pick('Beli Lagi', 'Buy Again')">Beli Lagi</span>
                                            <span aria-hidden="true">→</span>
                                        </a>
                                    </template>
                                </div>

                                {{-- Secondary Actions: Clean 2-col grid on mobile, inline pill group on sm+ --}}
                                <div class="order-2 grid w-full grid-cols-2 gap-2.5 sm:order-1 sm:flex sm:w-auto sm:flex-wrap sm:items-center sm:gap-2">
                                    <a
                                        x-show="selectedOrder.midtrans_order_id"
                                        :href="'/pembayaran/' + encodeURIComponent(selectedOrder.midtrans_order_id)"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-full border-[1.5px] border-[#B8CAC7] bg-white px-4 py-2.5 text-xs font-bold text-[#0E1F22] transition-colors hover:border-[#0E1F22] hover:bg-white dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF] sm:py-2"
                                    >
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                            <path d="M8 7h8" />
                                            <path d="M8 11h8" />
                                            <path d="M8 15h5" />
                                        </svg>
                                        <span x-text="$store.prefs.pick('Lihat Struk', 'View Receipt')">Lihat Struk</span>
                                    </a>

                                    <a
                                        x-show="isPaid(selectedOrder)"
                                        :href="'/pesanan/' + encodeURIComponent(selectedOrder.midtrans_order_id || String(selectedOrder.id || '').replace(/^#/, '')) + '/invoice'"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-full border-[1.5px] border-[#B8CAC7] bg-white px-4 py-2.5 text-xs font-bold text-[#0E1F22] transition-colors hover:border-[#0E1F22] hover:bg-white dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF] sm:py-2"
                                    >
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="6 9 6 2 18 2 18 9" />
                                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                            <rect width="12" height="8" x="6" y="14" />
                                        </svg>
                                        <span x-text="$store.prefs.pick('Cetak Invoice', 'Print Invoice')">Cetak Invoice</span>
                                    </a>

                                    <a
                                        :href="'https://wa.me/' + whatsapp + '?text=' + encodeURIComponent('Halo Yudindo Elektrik, saya butuh bantuan terkait pesanan ' + (selectedOrder.midtrans_order_id || selectedOrder.id))"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-full border-[1.5px] border-[#B8CAC7] bg-white px-4 py-2.5 text-xs font-bold text-[#0E1F22] transition-colors hover:border-[#0E1F22] hover:bg-white dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF] sm:py-2"
                                    >
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 18v-6a9 9 0 0 1 18 0v6" />
                                            <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z" />
                                            <path d="M3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3Z" />
                                        </svg>
                                        <span x-text="$store.prefs.pick('Bantuan', 'Help')">Bantuan</span>
                                    </a>

                                    <button
                                        type="button"
                                        x-show="isUnpaid(selectedOrder)"
                                        @click="cancelOrder(selectedOrder)"
                                        :disabled="cancellingId === orderKey(selectedOrder)"
                                        class="col-span-2 inline-flex cursor-pointer items-center justify-center rounded-full border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-bold text-rose-700 transition-colors hover:bg-rose-600 hover:text-white disabled:opacity-50 dark:border-rose-500/30 dark:bg-rose-500/15 dark:text-rose-300 dark:hover:bg-rose-600 dark:hover:text-white sm:col-span-1 sm:py-2"
                                    >
                                        <span x-show="cancellingId !== orderKey(selectedOrder)" x-text="$store.prefs.pick('Batalkan Pesanan', 'Cancel Order')">Batalkan Pesanan</span>
                                        <span x-cloak x-show="cancellingId === orderKey(selectedOrder)" x-text="$store.prefs.pick('Membatalkan...', 'Cancelling...')">Membatalkan...</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Right Empty State --}}
                    <template x-if="!selectedOrder">
                        <div class="flex min-h-[360px] flex-col items-center justify-center text-center">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F5F8F7] text-[#0E8A80] dark:bg-[#131E24] dark:text-[#2DD4BF]">
                                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                    <path d="M3 6h18" />
                                    <path d="M16 10a4 4 0 0 1-8 0" />
                                </svg>
                            </span>
                            <p class="mt-4 text-sm font-extrabold text-[#0E1F22] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Pilih pesanan untuk melihat detail', 'Select an order to view details')">Pilih pesanan untuk melihat detail</p>
                            <p class="mt-1 max-w-xs text-xs text-[#64787B] dark:text-slate-400" x-text="$store.prefs.pick('Klik salah satu pesanan di sebelah kiri untuk melihat progres, rincian produk, dan struk transaksi.', 'Click any order on the left to inspect its progress, items, and transaction receipt.')">
                                Klik salah satu pesanan di sebelah kiri untuk melihat progres, rincian produk, dan struk transaksi.
                            </p>
                            <a
                                href="{{ route('shop.index') }}"
                                class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#0E8A80] px-5 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#0B1E22] dark:hover:bg-[#14B8A6]"
                            >
                                <span x-text="$store.prefs.pick('Mulai Belanja', 'Start Shopping')">Mulai Belanja</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </template>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const registerCustomerOrdersPage = () => {
        Alpine.data('customerOrdersPage', ({
            orders = [],
            customer = {},
            profileUpdateUrl = '',
            openAccountPanel = false,
            snapUrl = '',
            clientKey = '',
            whatsapp = '',
        }) => ({
            orders,
            profile: {
                name: customer?.name || 'Pelanggan',
                email: customer?.email || '',
                phone: customer?.phone || '',
            },
            profileForm: {
                name: customer?.name || '',
                email: customer?.email || '',
                phone: customer?.phone || '',
                password: '',
                password_confirmation: '',
            },
            profileUpdateUrl,
            accountPanelOpen: Boolean(openAccountPanel),
            savingProfile: false,
            snapUrl,
            clientKey,
            whatsapp,
            searchQuery: '',
            activeTab: 'all',
            selectedKey: null,
            mobileDetailOpen: false,
            cancellingId: null,
            feedback: '',
            errorMsg: '',
            tabs: [
                { key: 'all', label: 'Semua', label_en: 'All' },
                { key: 'unpaid', label: 'Belum Dibayar', label_en: 'Unpaid' },
                { key: 'paid', label: 'Sudah Dibayar', label_en: 'Paid' },
                { key: 'completed', label: 'Selesai', label_en: 'Completed' },
                { key: 'cancelled', label: 'Dibatalkan', label_en: 'Cancelled' },
            ],

            init() {
                if (this.filteredOrders.length > 0) {
                    this.selectedKey = this.orderKey(this.filteredOrders[0]);
                }
            },

            orderKey(order) {
                return order.midtrans_order_id || String(order.id || '').replace(/^#/, '');
            },

            listAnimTick: 0,
            detailAnimating: false,
            detailAnimTimer: null,

            triggerDetailAnimation() {
                this.detailAnimating = false;
                if (this.detailAnimTimer) {
                    window.clearTimeout(this.detailAnimTimer);
                }
                window.requestAnimationFrame(() => {
                    this.detailAnimating = true;
                    this.detailAnimTimer = window.setTimeout(() => {
                        this.detailAnimating = false;
                    }, 380);
                });
            },

            setTab(tabKey) {
                this.activeTab = tabKey;
                this.listAnimTick += 1;
                this.mobileDetailOpen = false;
                const list = this.filteredOrders;
                if (list.length > 0 && ! list.some((o) => this.orderKey(o) === this.selectedKey)) {
                    this.selectedKey = this.orderKey(list[0]);
                } else if (list.length === 0) {
                    this.selectedKey = null;
                }
                this.triggerDetailAnimation();
            },

            selectOrder(order) {
                this.selectedKey = this.orderKey(order);
                this.mobileDetailOpen = true;
                this.triggerDetailAnimation();
                if (window.innerWidth < 1024) {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            },

            closeMobileDetail() {
                this.mobileDetailOpen = false;
                this.listAnimTick += 1;
            },

            get selectedOrder() {
                const list = this.filteredOrders;
                if (list.length === 0) {
                    return null;
                }
                return list.find((o) => this.orderKey(o) === this.selectedKey) || list[0];
            },

            classify(order) {
                const pay = String(order.payment_status || 'unpaid').toLowerCase();
                const status = String(order.status || '');

                if (status === 'Terkirim') {
                    return 'completed';
                }
                if (['cancelled', 'expired', 'failed', 'refunded'].includes(pay) || ['Dibatalkan', 'Ditolak'].includes(status)) {
                    return 'cancelled';
                }
                if (pay === 'paid' || ['Lunas (Midtrans)', 'Diterima', 'Proses Instalasi'].includes(status)) {
                    return 'paid';
                }
                return 'unpaid';
            },

            isUnpaid(order) {
                return this.classify(order) === 'unpaid';
            },

            isPaid(order) {
                const bucket = this.classify(order);

                return bucket === 'paid' || bucket === 'completed';
            },

            countByTab(tabKey) {
                if (tabKey === 'all') {
                    return this.orders.length;
                }
                return this.orders.filter((order) => this.classify(order) === tabKey).length;
            },

            get filteredOrders() {
                const q = this.searchQuery.trim().toLowerCase();

                return this.orders.filter((order) => {
                    if (this.activeTab !== 'all' && this.classify(order) !== this.activeTab) {
                        return false;
                    }
                    if (! q) {
                        return true;
                    }
                    const haystack = [
                        order.midtrans_order_id,
                        order.id,
                        order.product,
                        ...(Array.isArray(order.items) ? order.items.map((i) => i.name) : []),
                    ]
                        .filter(Boolean)
                        .join(' ')
                        .toLowerCase();

                    return haystack.includes(q);
                });
            },

            primaryImage(order) {
                return order.items?.[0]?.image || order.thumbnail || null;
            },

            primaryTitle(order) {
                return order.items?.[0]?.name || order.product || 'Pesanan Yudindo Elektrik';
            },

            paymentTypeLabel(order) {
                const type = String(order.midtrans_payment_type || '').trim();
                if (! type) {
                    return order.qris ? 'QRIS' : 'Core API';
                }
                return type.replace(/_/g, ' ').toUpperCase();
            },

            paymentPageUrl(order) {
                const id = encodeURIComponent(order.midtrans_order_id || '');
                if (order.qris || order.midtrans_payment_type === 'qris') {
                    return `/pembayaran/${id}/qris`;
                }
                return `/pembayaran/${id}/bayar`;
            },

            statusLabel(order) {
                const isEn = Alpine.store('prefs')?.isEn;
                const bucket = this.classify(order);
                if (bucket === 'unpaid') {
                    return isEn ? 'Awaiting Payment' : 'Menunggu Pembayaran';
                }
                if (bucket === 'paid') {
                    if (order.status === 'Proses Instalasi') {
                        return isEn ? 'Installing' : 'Proses Instalasi';
                    }
                    return isEn ? 'Paid' : 'Sudah Dibayar';
                }
                if (bucket === 'completed') {
                    return isEn ? 'Completed' : 'Selesai';
                }
                return isEn ? 'Cancelled' : 'Dibatalkan';
            },

            badgeClass(order) {
                const bucket = this.classify(order);
                if (bucket === 'unpaid') {
                    return 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-400/30 dark:bg-amber-400/15 dark:text-amber-300';
                }
                if (bucket === 'paid' || bucket === 'completed') {
                    return 'border-[#0E8A80]/25 bg-[#E3F5F2] text-[#0B5F58] dark:border-[#2DD4BF]/30 dark:bg-[#0E8A80]/20 dark:text-[#2DD4BF]';
                }
                return 'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/15 dark:text-rose-300';
            },

            progressSteps(order) {
                const isEn = Alpine.store('prefs')?.isEn;
                const bucket = this.classify(order);
                const activeCount = bucket === 'completed' ? 4 : (bucket === 'paid' ? 3 : (bucket === 'unpaid' ? 2 : 1));
                const isCancelled = bucket === 'cancelled';

                const labels = isEn
                    ? [
                        { num: '01', label: 'Order Placed' },
                        { num: '02', label: 'Payment' },
                        { num: '03', label: 'Processing' },
                        { num: '04', label: 'Completed' },
                    ]
                    : [
                        { num: '01', label: 'Pesanan Dibuat' },
                        { num: '02', label: 'Pembayaran' },
                        { num: '03', label: 'Diproses' },
                        { num: '04', label: 'Selesai' },
                    ];

                return labels.map((item, index) => {
                    const reached = (index + 1) <= activeCount;
                    return {
                        ...item,
                        barClass: isCancelled && index === 0
                            ? 'bg-rose-400'
                            : (reached ? 'bg-[#0E8A80] dark:bg-[#2DD4BF]' : 'bg-[#E6ECEB] dark:bg-white/10'),
                        textClass: reached ? 'font-bold text-[#0E1F22] dark:text-[#F4F4F1]' : 'font-medium text-[#92A3A6] dark:text-slate-500',
                        numClass: isCancelled && index === 0
                            ? 'text-rose-500 dark:text-rose-400'
                            : (reached ? 'text-[#0E8A80] dark:text-[#2DD4BF]' : 'text-[#92A3A6] dark:text-slate-500'),
                    };
                });
            },

            formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value) || 0);
            },

            async saveProfile() {
                if (this.savingProfile || ! this.profileUpdateUrl) {
                    return;
                }

                this.savingProfile = true;
                this.feedback = '';
                this.errorMsg = '';

                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
                    const response = await fetch(this.profileUpdateUrl, {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify(this.profileForm),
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

                    this.profileForm.password = '';
                    this.profileForm.password_confirmation = '';
                    this.accountPanelOpen = false;
                    this.feedback = data.message || 'Profil akun berhasil diperbarui.';
                } catch {
                    this.errorMsg = 'Koneksi bermasalah saat menyimpan profil akun.';
                } finally {
                    this.savingProfile = false;
                }
            },

            async cancelOrder(order) {
                const key = this.orderKey(order);
                if (! key || this.cancellingId) {
                    return;
                }

                if (! window.confirm('Yakin ingin membatalkan pesanan ' + key + '?')) {
                    return;
                }

                this.cancellingId = key;
                this.feedback = '';
                this.errorMsg = '';

                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
                    const response = await fetch('/pesanan-saya/' + encodeURIComponent(key) + '/batal', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                    });

                    const data = await response.json().catch(() => ({}));

                    if (! response.ok) {
                        this.errorMsg = data.message || 'Pesanan tidak dapat dibatalkan.';
                        return;
                    }

                    order.payment_status = 'cancelled';
                    order.status = 'Dibatalkan';
                    this.feedback = data.message || 'Pesanan berhasil dibatalkan.';
                } catch {
                    this.errorMsg = 'Koneksi bermasalah saat membatalkan pesanan.';
                } finally {
                    this.cancellingId = null;
                }
            },
        }));
    };

    if (window.Alpine && typeof window.Alpine.data === 'function') {
        registerCustomerOrdersPage();
    } else {
        document.addEventListener('alpine:init', registerCustomerOrdersPage);
    }
</script>
@endpush
