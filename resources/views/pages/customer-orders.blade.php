@extends('layouts.app')

@section('title', 'Pesanan Saya — Yudindo Elektrik')
@section('meta_description', 'Pantau status pesanan belum dibayar, sudah dibayar, pengiriman, riwayat transaksi, dan pengaturan akun Anda di Yudindo Elektrik.')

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
        class="min-h-screen bg-[#F5F8F7] pb-12 pt-24 text-[#0E1F22] sm:pt-26"
    >
        <div class="mx-auto w-full max-w-[1680px] px-4 sm:px-6 lg:px-8 xl:px-10">
            {{-- Top Profile Header + Compact Stat Pills --}}
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div class="flex items-center gap-3.5">
                    <div class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#0B1E22] text-base font-extrabold uppercase text-white shadow-xs">
                        <span x-text="(profile.name || 'P').trim().charAt(0).toUpperCase()">
                            {{ strtoupper(substr((string) ($customer['name'] ?? 'P'), 0, 1)) }}
                        </span>
                        <span class="absolute -bottom-0.5 -right-0.5 h-3.5 w-3.5 rounded-full border-2 border-[#F5F8F7] bg-[#0E8A80]"></span>
                    </div>

                    <div>
                        <h1 class="text-2xl font-extrabold tracking-tight text-[#0E1F22] sm:text-[26px]">
                            Pesanan <span class="font-serif italic font-normal text-[#0E8A80]">Saya</span>
                        </h1>
                        <p class="mt-0.5 text-xs text-[#64787B]">
                            <span x-text="profile.name">{{ $customer['name'] }}</span>
                            &bull;
                            <span x-text="profile.email">{{ $customer['email'] }}</span>
                            <template x-if="profile.phone">
                                <span> &bull; <span x-text="profile.phone"></span></span>
                            </template>
                        </p>
                    </div>
                </div>

                {{-- Right Summary Stat Pills + Edit Akun + Keluar --}}
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        @click="setTab('all')"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-[#E3ECEA] bg-white px-3.5 py-2 text-xs font-medium text-[#4D6367] shadow-2xs transition-colors hover:border-[#0E1F22]"
                    >
                        <span class="h-1.5 w-1.5 rounded-full bg-[#0E1F22]"></span>
                        <span>Total</span>
                        <strong class="font-extrabold tabular-nums text-[#0E1F22]" x-text="orders.length">0</strong>
                    </button>

                    <button
                        type="button"
                        @click="setTab('unpaid')"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-[#E3ECEA] bg-white px-3.5 py-2 text-xs font-medium text-[#4D6367] shadow-2xs transition-colors hover:border-amber-400"
                    >
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                        <span>Menunggu</span>
                        <strong class="font-extrabold tabular-nums text-[#0E1F22]" x-text="countByTab('unpaid')">0</strong>
                    </button>

                    <button
                        type="button"
                        @click="setTab('completed')"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-[#E3ECEA] bg-white px-3.5 py-2 text-xs font-medium text-[#4D6367] shadow-2xs transition-colors hover:border-[#0E8A80]"
                    >
                        <span class="h-1.5 w-1.5 rounded-full bg-[#0E8A80]"></span>
                        <span>Selesai</span>
                        <strong class="font-extrabold tabular-nums text-[#0E1F22]" x-text="countByTab('completed') + countByTab('paid')">0</strong>
                    </button>

                    <form method="POST" action="{{ route('customer.logout') }}">
                        @csrf
                        <input type="hidden" name="redirect" value="{{ route('home') }}">
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center rounded-full border border-[#E3ECEA] bg-white px-4 py-2 text-xs font-semibold text-[#4D6367] shadow-2xs transition-colors hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700"
                        >
                            Keluar
                        </button>
                    </form>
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

            {{-- 2-Column Split Master-Detail Layout (Full-Viewport Height on Desktop) --}}
            <div class="mt-6 grid gap-6 lg:grid-cols-12 lg:items-stretch">
                {{-- LEFT PANEL: Search + Filter Tabs + Wheel-Scrollable Order List --}}
                <aside class="flex flex-col rounded-[26px] border border-[#E3ECEA] bg-white p-4 shadow-[0_14px_38px_-26px_rgba(11,30,34,0.16)] sm:p-5 lg:col-span-5 lg:h-[calc(100vh-12.5rem)] lg:min-h-[540px] xl:col-span-4">
                    {{-- Search Bar --}}
                    <div class="relative shrink-0">
                        <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7B9094]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        <input
                            type="search"
                            x-model="searchQuery"
                            placeholder="Cari Order ID atau nama produk..."
                            class="w-full rounded-xl border border-[#E3ECEA] bg-[#F5F8F7] py-2.5 pl-10 pr-4 text-xs text-[#0E1F22] placeholder-[#7B9094] transition-colors focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                        >
                    </div>

                    {{-- Filter Pill Tabs --}}
                    <div class="mt-3.5 flex shrink-0 flex-wrap items-center gap-1.5" role="tablist" aria-label="Filter status pesanan">
                        <template x-for="tab in tabs" :key="tab.key">
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="(activeTab === tab.key).toString()"
                                @click="setTab(tab.key)"
                                :class="activeTab === tab.key
                                    ? 'bg-[#0B1E22] text-white border-[#0B1E22]'
                                    : 'bg-[#F5F8F7] text-[#4D6367] border-transparent hover:border-[#DCE6E4] hover:text-[#0E1F22]'"
                                class="inline-flex cursor-pointer items-center gap-1 rounded-full border px-3 py-1.5 text-[11px] font-bold transition-all"
                            >
                                <span x-text="tab.label"></span>
                                <span
                                    x-show="tab.key === 'all' || countByTab(tab.key) > 0"
                                    class="font-mono text-[10px] opacity-80"
                                    x-text="'(' + countByTab(tab.key) + ')'"
                                ></span>
                            </button>
                        </template>
                    </div>

                    {{-- Wheel-Scrollable Order Cards (Lenis-prevented so cursor wheel scrolls smoothly) --}}
                    <div
                        data-lenis-prevent
                        @wheel.stop
                        @touchmove.stop
                        class="mt-4 min-h-0 flex-1 space-y-2.5 overflow-y-auto overscroll-contain pr-1.5"
                    >
                        <template x-for="(order, idx) in filteredOrders" :key="orderKey(order) + '-' + idx">
                            <button
                                type="button"
                                @click="selectOrder(order)"
                                :class="selectedKey === orderKey(order)
                                    ? 'border-[#0E8A80] bg-[#F2FAF8]/75 ring-1 ring-[#0E8A80]/25'
                                    : 'border-[#EAF0EF] bg-white hover:border-[#CFE0DD] hover:bg-[#FAFDFC]'"
                                class="flex w-full cursor-pointer items-center gap-3.5 rounded-2xl border p-3.5 text-left transition-all"
                            >
                                {{-- Product Thumbnail --}}
                                <div class="flex h-13 w-13 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#E3ECEA] bg-[#F5F8F7]">
                                    <template x-if="primaryImage(order)">
                                        <img
                                            :src="primaryImage(order)"
                                            :alt="primaryTitle(order)"
                                            class="h-full w-full object-cover"
                                            loading="lazy"
                                        >
                                    </template>
                                    <template x-if="!primaryImage(order)">
                                        <svg viewBox="0 0 24 24" class="h-5 w-5 text-[#0E8A80]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                            <path d="M3 6h18" />
                                            <path d="M16 10a4 4 0 0 1-8 0" />
                                        </svg>
                                    </template>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="truncate font-mono text-[10.5px] font-bold text-[#64787B]" x-text="order.id || order.midtrans_order_id"></span>
                                        <span
                                            :class="badgeClass(order)"
                                            class="inline-flex shrink-0 items-center gap-1 rounded-full border px-2 py-0.5 text-[10px] font-bold"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                            <span x-text="statusLabel(order)"></span>
                                        </span>
                                    </div>

                                    <p class="mt-1 truncate text-xs font-extrabold text-[#0E1F22]" x-text="primaryTitle(order)"></p>

                                    <div class="mt-1.5 flex items-center justify-between gap-2 text-[11px]">
                                        <span class="text-[#7B9094]" x-text="order.date || '-'"></span>
                                        <span class="font-extrabold tabular-nums text-[#0E1F22]" x-text="formatRupiah(order.total)"></span>
                                    </div>
                                </div>
                            </button>
                        </template>

                        {{-- Left Empty State --}}
                        <div
                            x-cloak
                            x-show="filteredOrders.length === 0"
                            class="rounded-2xl border border-dashed border-[#DCE6E4] bg-[#F9FBFB] px-4 py-12 text-center"
                        >
                            <p class="text-xs font-bold text-[#0E1F22]">Belum ada pesanan ditemukan</p>
                            <p class="mt-1 text-[11px] text-[#64787B]">Coba ubah filter status atau kata kunci pencarian.</p>
                            <a
                                href="{{ route('shop.index') }}"
                                class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-[#0E8A80] px-4 py-2 text-xs font-bold text-white transition-colors hover:bg-[#0B1E22]"
                            >
                                <span>Belanja Sekarang</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </aside>

                {{-- RIGHT PANEL: Selected Order Detail Card --}}
                <section
                    data-lenis-prevent
                    @wheel.stop
                    @touchmove.stop
                    class="flex flex-col overflow-y-auto overscroll-contain rounded-[26px] border border-[#E3ECEA] bg-white p-6 shadow-[0_14px_38px_-26px_rgba(11,30,34,0.16)] sm:p-7 lg:col-span-7 lg:h-[calc(100vh-12.5rem)] lg:min-h-[540px] xl:col-span-8"
                >
                    <template x-if="selectedOrder">
                        <div>
                            {{-- Detail Header --}}
                            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#EDF2F1] pb-5">
                                <div>
                                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">Detail Pesanan</p>
                                    <h2 class="mt-1 font-mono text-lg font-extrabold tracking-tight text-[#0E1F22] sm:text-xl" x-text="selectedOrder.midtrans_order_id || selectedOrder.id"></h2>
                                    <p class="mt-1 text-xs text-[#64787B]">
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
                                    class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-bold"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                    <span x-text="statusLabel(selectedOrder)"></span>
                                </span>
                            </div>

                            {{-- 4-Segment Progress Bar --}}
                            <div class="mt-5 grid grid-cols-4 gap-2.5">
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
                                    <div class="flex items-center justify-between gap-4 rounded-2xl border border-[#EAF0EF] bg-[#F5F8F7] p-4">
                                        <div class="flex min-w-0 items-center gap-3.5">
                                            <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#E3ECEA] bg-white shadow-2xs">
                                                <template x-if="item.image">
                                                    <img :src="item.image" :alt="item.name" class="h-full w-full object-cover" loading="lazy">
                                                </template>
                                                <template x-if="!item.image">
                                                    <svg viewBox="0 0 24 24" class="h-5 w-5 text-[#0E8A80]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                                        <path d="M3 6h18" />
                                                        <path d="M16 10a4 4 0 0 1-8 0" />
                                                    </svg>
                                                </template>
                                            </div>
                                            <div class="min-w-0">
                                                <template x-if="item.detail_url">
                                                    <a :href="item.detail_url" class="line-clamp-1 text-sm font-extrabold text-[#0E1F22] transition-colors hover:text-[#0E8A80]" x-text="item.name"></a>
                                                </template>
                                                <template x-if="!item.detail_url">
                                                    <p class="line-clamp-1 text-sm font-extrabold text-[#0E1F22]" x-text="item.name"></p>
                                                </template>
                                                <p class="mt-0.5 text-[11px] text-[#64787B]">
                                                    <template x-if="item.sku">
                                                        <span>SKU: <span class="font-mono" x-text="item.sku"></span> &bull; </span>
                                                    </template>
                                                    <span>Qty: <span x-text="item.qty"></span></span>
                                                    <template x-if="item.withInstallation">
                                                        <span> &bull; + Instalasi</span>
                                                    </template>
                                                </p>
                                                <p class="mt-0.5 text-[11px] font-semibold text-[#0E8A80]">Garansi Resmi Yudindo Elektrik</p>
                                            </div>
                                        </div>
                                        <span class="shrink-0 text-sm font-extrabold tabular-nums text-[#0E1F22]" x-text="formatRupiah((Number(item.price) || 0) * (Number(item.qty) || 1))"></span>
                                    </div>
                                </template>

                                <template x-if="!selectedOrder.items || selectedOrder.items.length === 0">
                                    <div class="flex items-center justify-between gap-4 rounded-2xl border border-[#EAF0EF] bg-[#F5F8F7] p-4">
                                        <div class="flex min-w-0 items-center gap-3.5">
                                            <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#E3ECEA] bg-white">
                                                <template x-if="selectedOrder.thumbnail">
                                                    <img :src="selectedOrder.thumbnail" :alt="selectedOrder.product" class="h-full w-full object-cover" loading="lazy">
                                                </template>
                                                <template x-if="!selectedOrder.thumbnail">
                                                    <svg viewBox="0 0 24 24" class="h-5 w-5 text-[#0E8A80]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                                        <path d="M3 6h18" />
                                                        <path d="M16 10a4 4 0 0 1-8 0" />
                                                    </svg>
                                                </template>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-extrabold text-[#0E1F22]" x-text="selectedOrder.product"></p>
                                                <p class="mt-0.5 text-[11px] font-semibold text-[#0E8A80]">Garansi Resmi Yudindo Elektrik</p>
                                            </div>
                                        </div>
                                        <span class="shrink-0 text-sm font-extrabold tabular-nums text-[#0E1F22]" x-text="formatRupiah(selectedOrder.total)"></span>
                                    </div>
                                </template>
                            </div>

                            {{-- 2-Column Info Grid: Alamat Pengiriman + Price Breakdown --}}
                            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                                <div class="rounded-2xl border border-[#E3ECEA] bg-white p-4">
                                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-[#7B9094]">Alamat Pengiriman</p>
                                    <p class="mt-1.5 text-xs font-extrabold text-[#0E1F22]" x-text="selectedOrder.customer || profile.name"></p>
                                    <p class="mt-1 text-xs leading-relaxed text-[#64787B]" x-text="selectedOrder.shipping_address || 'Pengiriman Standar / Ambil di Gerai Pedungan, Denpasar Selatan'"></p>
                                    <template x-if="selectedOrder.customer_phone">
                                        <p class="mt-1 font-mono text-[11px] text-[#7B9094]" x-text="selectedOrder.customer_phone"></p>
                                    </template>
                                </div>

                                <div class="rounded-2xl border border-[#E3ECEA] bg-white p-4 text-xs">
                                    <div class="flex items-center justify-between text-[#64787B]">
                                        <span>Subtotal Produk</span>
                                        <span class="font-bold tabular-nums text-[#0E1F22]" x-text="formatRupiah(selectedOrder.total)"></span>
                                    </div>
                                    <div class="mt-2 flex items-center justify-between text-[#64787B]">
                                        <span>Ongkos Kirim</span>
                                        <span class="font-bold text-[#0E8A80]">Gratis (Area Denpasar)</span>
                                    </div>
                                    <div class="mt-3.5 flex items-center justify-between border-t border-[#EDF2F1] pt-3">
                                        <span class="font-extrabold text-[#0E1F22]">Total</span>
                                        <span class="text-base font-extrabold tabular-nums text-[#0E1F22]" x-text="formatRupiah(selectedOrder.total)"></span>
                                    </div>
                                </div>
                            </div>

                            {{-- Bottom Action Bar --}}
                            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-[#EDF2F1] pt-5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a
                                        x-show="selectedOrder.midtrans_order_id"
                                        :href="'/pembayaran/' + encodeURIComponent(selectedOrder.midtrans_order_id)"
                                        class="inline-flex items-center gap-1.5 rounded-full border border-[#DCE6E4] bg-[#F9FBFB] px-4 py-2 text-xs font-bold text-[#0E1F22] transition-colors hover:border-[#0E1F22] hover:bg-white"
                                    >
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 text-[#0E8A80]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                            <path d="M8 7h8" />
                                            <path d="M8 11h8" />
                                            <path d="M8 15h5" />
                                        </svg>
                                        <span>Lihat Struk</span>
                                    </a>

                                    <a
                                        :href="'https://wa.me/' + whatsapp + '?text=' + encodeURIComponent('Halo Yudindo Elektrik, saya butuh bantuan terkait pesanan ' + (selectedOrder.midtrans_order_id || selectedOrder.id))"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-full border border-[#DCE6E4] bg-[#F9FBFB] px-4 py-2 text-xs font-bold text-[#0E1F22] transition-colors hover:border-[#0E1F22] hover:bg-white"
                                    >
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 text-[#0E8A80]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 18v-6a9 9 0 0 1 18 0v6" />
                                            <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z" />
                                            <path d="M3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3Z" />
                                        </svg>
                                        <span>Bantuan</span>
                                    </a>

                                    <button
                                        type="button"
                                        x-show="isUnpaid(selectedOrder)"
                                        @click="cancelOrder(selectedOrder)"
                                        :disabled="cancellingId === orderKey(selectedOrder)"
                                        class="inline-flex cursor-pointer items-center rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-bold text-rose-700 transition-colors hover:bg-rose-600 hover:text-white disabled:opacity-50"
                                    >
                                        <span x-show="cancellingId !== orderKey(selectedOrder)">Batalkan Pesanan</span>
                                        <span x-cloak x-show="cancellingId === orderKey(selectedOrder)">Membatalkan...</span>
                                    </button>
                                </div>

                                {{-- Primary Right CTA --}}
                                <div>
                                    <template x-if="isUnpaid(selectedOrder) && selectedOrder.midtrans_order_id">
                                        <a
                                            :href="paymentPageUrl(selectedOrder)"
                                            class="inline-flex items-center gap-2 rounded-full bg-[#0E8A80] px-6 py-2.5 text-xs font-bold text-white shadow-xs transition-colors hover:bg-[#0B1E22]"
                                        >
                                            <span>Bayar Sekarang</span>
                                            <span aria-hidden="true">→</span>
                                        </a>
                                    </template>

                                    <template x-if="!isUnpaid(selectedOrder)">
                                        <a
                                            href="{{ route('shop.index') }}"
                                            class="inline-flex items-center gap-2 rounded-full bg-[#0B1E22] px-6 py-2.5 text-xs font-bold text-white shadow-xs transition-colors hover:bg-[#0E8A80]"
                                        >
                                            <span>Beli Lagi</span>
                                            <span aria-hidden="true">→</span>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Right Empty State --}}
                    <template x-if="!selectedOrder">
                        <div class="flex min-h-[360px] flex-col items-center justify-center text-center">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F5F8F7] text-[#0E8A80]">
                                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                    <path d="M3 6h18" />
                                    <path d="M16 10a4 4 0 0 1-8 0" />
                                </svg>
                            </span>
                            <p class="mt-4 text-sm font-extrabold text-[#0E1F22]">Pilih pesanan untuk melihat detail</p>
                            <p class="mt-1 max-w-xs text-xs text-[#64787B]">
                                Klik salah satu pesanan di sebelah kiri untuk melihat progres, rincian produk, dan struk transaksi.
                            </p>
                            <a
                                href="{{ route('shop.index') }}"
                                class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#0E8A80] px-5 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#0B1E22]"
                            >
                                <span>Mulai Belanja</span>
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
            cancellingId: null,
            feedback: '',
            errorMsg: '',
            tabs: [
                { key: 'all', label: 'Semua' },
                { key: 'unpaid', label: 'Belum Dibayar' },
                { key: 'paid', label: 'Sudah Dibayar' },
                { key: 'completed', label: 'Selesai' },
                { key: 'cancelled', label: 'Dibatalkan' },
            ],

            init() {
                if (this.filteredOrders.length > 0) {
                    this.selectedKey = this.orderKey(this.filteredOrders[0]);
                }
            },

            orderKey(order) {
                return order.midtrans_order_id || String(order.id || '').replace(/^#/, '');
            },

            setTab(tabKey) {
                this.activeTab = tabKey;
                const list = this.filteredOrders;
                if (list.length > 0 && ! list.some((o) => this.orderKey(o) === this.selectedKey)) {
                    this.selectedKey = this.orderKey(list[0]);
                } else if (list.length === 0) {
                    this.selectedKey = null;
                }
            },

            selectOrder(order) {
                this.selectedKey = this.orderKey(order);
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
                const bucket = this.classify(order);
                if (bucket === 'unpaid') {
                    return 'Menunggu Pembayaran';
                }
                if (bucket === 'paid') {
                    return order.status === 'Proses Instalasi' ? 'Proses Instalasi' : 'Sudah Dibayar';
                }
                if (bucket === 'completed') {
                    return 'Selesai';
                }
                return 'Dibatalkan';
            },

            badgeClass(order) {
                const bucket = this.classify(order);
                if (bucket === 'unpaid') {
                    return 'border-amber-200 bg-amber-50 text-amber-800';
                }
                if (bucket === 'paid' || bucket === 'completed') {
                    return 'border-[#0E8A80]/25 bg-[#E3F5F2] text-[#0B5F58]';
                }
                return 'border-rose-200 bg-rose-50 text-rose-700';
            },

            progressSteps(order) {
                const bucket = this.classify(order);
                const activeCount = bucket === 'completed' ? 4 : (bucket === 'paid' ? 3 : (bucket === 'unpaid' ? 2 : 1));
                const isCancelled = bucket === 'cancelled';

                const labels = [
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
                            : (reached ? 'bg-[#0E8A80]' : 'bg-[#E6ECEB]'),
                        textClass: reached ? 'font-bold text-[#0E1F22]' : 'font-medium text-[#92A3A6]',
                        numClass: isCancelled && index === 0
                            ? 'text-rose-500'
                            : (reached ? 'text-[#0E8A80]' : 'text-[#92A3A6]'),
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
