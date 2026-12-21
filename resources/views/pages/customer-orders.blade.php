@extends('layouts.app')

@section('title', 'Pesanan Saya — Yudindo Elektrik')
@section('meta_description', 'Pantau status pesanan belum dibayar, sudah dibayar, pengiriman, riwayat transaksi, dan pembatalan pesanan Anda di Yudindo Elektrik.')

@section('content')
    <div
        x-data="customerOrdersPage({
            orders: @js($orders),
            snapUrl: @js($midtransSnapUrl),
            clientKey: @js($midtransClientKey),
            whatsapp: @js($whatsapp),
        })"
        class="min-h-screen bg-[#F8F8F6] pb-20 pt-28 text-[#141414] sm:pt-32"
    >
        <div class="mx-auto max-w-5xl px-5 sm:px-8">
            {{-- Header Profil & Ringkasan --}}
            <div class="flex flex-col justify-between gap-4 rounded-[26px] border border-[#E4E4E7] bg-white p-6 shadow-2xs sm:flex-row sm:items-center sm:p-7">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#112428] text-base font-extrabold uppercase text-white">
                        {{ strtoupper(substr((string) ($customer['name'] ?? 'P'), 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">Riwayat &amp; Status Pesanan</p>
                        <h1 class="mt-0.5 text-xl font-extrabold tracking-[-0.02em] text-[#141414] sm:text-2xl">
                            Pesanan Saya
                        </h1>
                        <p class="text-xs text-[#71717A]">
                            {{ $customer['name'] }} &bull; {{ $customer['email'] }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a
                        href="{{ route('shop.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#112428] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                    >
                        <span>Belanja Lagi</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <form method="POST" action="{{ route('customer.logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#E4E4E7] bg-white px-4 py-2.5 text-xs font-semibold text-[#52525B] transition-colors hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700"
                        >
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Feedback Banner --}}
            @if (session('status'))
                <div class="mt-5 rounded-2xl border border-[#0E8A80]/25 bg-[#E6F4F2] px-4 py-3 text-xs font-semibold text-[#0B5F58]">
                    {{ session('status') }}
                </div>
            @endif

            <div
                x-cloak
                x-show="feedback !== ''"
                class="mt-5 rounded-2xl border border-[#0E8A80]/25 bg-[#E6F4F2] px-4 py-3 text-xs font-semibold text-[#0B5F58]"
                x-text="feedback"
            ></div>

            <div
                x-cloak
                x-show="errorMsg !== ''"
                class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700"
                x-text="errorMsg"
            ></div>

            {{-- 5 Status Tabs --}}
            <div class="mt-6 flex items-center gap-2 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" role="tablist" aria-label="Filter status pesanan">
                <template x-for="tab in tabs" :key="tab.key">
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="(activeTab === tab.key).toString()"
                        @click="activeTab = tab.key"
                        :class="activeTab === tab.key
                            ? 'bg-[#112428] text-white border-[#112428] shadow-xs'
                            : 'bg-white text-[#52525B] border-[#E4E4E7] hover:border-[#112428] hover:text-[#141414]'"
                        class="inline-flex shrink-0 cursor-pointer items-center gap-2 rounded-full border px-4 py-2 text-xs font-semibold transition-all"
                    >
                        <span x-text="tab.label"></span>
                        <span
                            :class="activeTab === tab.key ? 'bg-white/20 text-white' : 'bg-[#F4F4F5] text-[#52525B]'"
                            class="rounded-full px-2 py-0.5 font-mono text-[10px] font-bold tabular-nums"
                            x-text="countByTab(tab.key)"
                        ></span>
                    </button>
                </template>
            </div>

            {{-- Empty State --}}
            <div
                x-cloak
                x-show="filteredOrders.length === 0"
                class="mt-6 rounded-[26px] border border-dashed border-[#D4D4D8] bg-white px-6 py-16 text-center"
            >
                <p class="text-base font-bold text-[#141414]">Belum ada pesanan pada kategori ini</p>
                <p class="mt-1.5 text-xs text-[#71717A]">
                    Semua pesanan Anda — baik yang belum dibayar, sudah dibayar, maupun riwayat sebelumnya — akan tampil di sini.
                </p>
                <a
                    href="{{ route('shop.index') }}"
                    class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#0E8A80] px-6 py-3 text-xs font-bold text-white transition-colors hover:bg-[#112428]"
                >
                    <span>Jelajahi Katalog Produk</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            {{-- Orders List --}}
            <div class="mt-5 space-y-4" x-show="filteredOrders.length > 0">
                <template x-for="order in filteredOrders" :key="order.midtrans_order_id || order.id">
                    <article class="rounded-[24px] border border-[#E4E4E7] bg-white p-5 shadow-2xs transition-colors hover:border-[#0E8A80]/40 sm:p-6">
                        {{-- Card Top Row --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-dashed border-[#E4E4E7] pb-4">
                            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                                <span class="font-mono font-extrabold text-[#141414]" x-text="order.midtrans_order_id || order.id"></span>
                                <span class="text-[#D4D4D8]">&bull;</span>
                                <span class="text-[#71717A]" x-text="(order.date || '-') + (order.time ? ' ' + order.time : '')"></span>
                                <span
                                    class="rounded-full bg-[#F4F4F5] px-2.5 py-0.5 font-mono text-[10px] font-semibold uppercase text-[#52525B]"
                                    x-text="order.payment_method === 'midtrans' ? 'Midtrans' : 'WhatsApp'"
                                ></span>
                            </div>

                            <span
                                :class="badgeClass(order)"
                                class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-[11px] font-bold"
                            >
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                <span x-text="statusLabel(order)"></span>
                            </span>
                        </div>

                        {{-- Order Items --}}
                        <div class="mt-4 space-y-2.5">
                            <template x-for="(item, iIdx) in (order.items || [])" :key="'oi-' + iIdx">
                                <div class="flex items-start justify-between gap-4 text-xs sm:text-sm">
                                    <div class="min-w-0">
                                        <p class="font-bold text-[#141414]" x-text="item.name"></p>
                                        <p class="mt-0.5 text-xs text-[#71717A]" x-text="item.qty + ' × ' + formatRupiah(item.price) + (item.withInstallation ? ' • + Instalasi' : '')"></p>
                                    </div>
                                    <span class="shrink-0 font-bold tabular-nums text-[#141414]" x-text="formatRupiah((Number(item.price) || 0) * (Number(item.qty) || 1))"></span>
                                </div>
                            </template>

                            <template x-if="!order.items || order.items.length === 0">
                                <p class="text-xs font-semibold text-[#141414]" x-text="order.product"></p>
                            </template>
                        </div>

                        {{-- Card Footer: Total + Actions --}}
                        <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-dashed border-[#E4E4E7] pt-4">
                            <div>
                                <p class="text-[11px] text-[#71717A]">Total Pesanan</p>
                                <p class="text-base font-extrabold tabular-nums text-[#141414]" x-text="formatRupiah(order.total)"></p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                {{-- Action for Unpaid Orders: Pay Now + Cancel --}}
                                <template x-if="isUnpaid(order)">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a
                                            x-show="(order.qris || order.midtrans_payment_type === 'qris') && order.midtrans_order_id"
                                            :href="'/pembayaran/' + encodeURIComponent(order.midtrans_order_id) + '/qris'"
                                            class="rounded-full bg-[#0E8A80] px-5 py-2 text-xs font-bold text-white transition-colors hover:bg-[#112428]"
                                        >
                                            Bayar QRIS
                                        </a>

                                        <a
                                            x-show="order.core_payment && !(order.qris || order.midtrans_payment_type === 'qris') && order.midtrans_order_id"
                                            :href="'/pembayaran/' + encodeURIComponent(order.midtrans_order_id) + '/bayar'"
                                            class="rounded-full bg-[#0E8A80] px-5 py-2 text-xs font-bold text-white transition-colors hover:bg-[#112428]"
                                        >
                                            Bayar Sekarang
                                        </a>

                                        <button
                                            type="button"
                                            x-show="order.snap_token && !order.core_payment && !(order.qris || order.midtrans_payment_type === 'qris')"
                                            @click="payNow(order)"
                                            class="cursor-pointer rounded-full bg-[#0E8A80] px-5 py-2 text-xs font-bold text-white transition-colors hover:bg-[#112428]"
                                        >
                                            Bayar Sekarang
                                        </button>

                                        <a
                                            x-show="order.midtrans_order_id"
                                            :href="'/pembayaran/' + encodeURIComponent(order.midtrans_order_id)"
                                            class="rounded-full border border-[#E4E4E7] bg-white px-4 py-2 text-xs font-semibold text-[#141414] transition-colors hover:border-[#141414]"
                                        >
                                            Cek Status
                                        </a>

                                        <button
                                            type="button"
                                            @click="cancelOrder(order)"
                                            :disabled="cancellingId === orderKey(order)"
                                            class="cursor-pointer rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-bold text-rose-700 transition-colors hover:bg-rose-600 hover:text-white disabled:opacity-50"
                                        >
                                            <span x-show="cancellingId !== orderKey(order)">Batalkan Pesanan</span>
                                            <span x-cloak x-show="cancellingId === orderKey(order)">Membatalkan...</span>
                                        </button>
                                    </div>
                                </template>

                                {{-- Action for Paid / Completed / Cancelled Orders --}}
                                <template x-if="!isUnpaid(order)">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a
                                            x-show="order.midtrans_order_id"
                                            :href="'/pembayaran/' + encodeURIComponent(order.midtrans_order_id)"
                                            class="rounded-full border border-[#112428]/20 bg-white px-4 py-2 text-xs font-semibold text-[#141414] transition-colors hover:border-[#112428] hover:bg-[#112428] hover:text-white"
                                        >
                                            Lihat Struk
                                        </a>
                                        <a
                                            href="{{ route('shop.index') }}"
                                            class="rounded-full bg-[#F4F4F5] px-4 py-2 text-xs font-semibold text-[#141414] transition-colors hover:bg-[#112428] hover:text-white"
                                        >
                                            Beli Lagi
                                        </a>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const registerCustomerOrdersPage = () => {
        Alpine.data('customerOrdersPage', ({ orders = [], snapUrl = '', clientKey = '', whatsapp = '' }) => ({
            orders,
            snapUrl,
            clientKey,
            whatsapp,
            activeTab: 'all',
            cancellingId: null,
            feedback: '',
            errorMsg: '',
            tabs: [
                { key: 'all', label: 'Semua Pesanan' },
                { key: 'unpaid', label: 'Belum Dibayar' },
                { key: 'paid', label: 'Sudah Dibayar' },
                { key: 'completed', label: 'Selesai' },
                { key: 'cancelled', label: 'Dibatalkan' },
            ],

            orderKey(order) {
                return order.midtrans_order_id || String(order.id || '').replace(/^#/, '');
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
                if (this.activeTab === 'all') {
                    return this.orders;
                }
                return this.orders.filter((order) => this.classify(order) === this.activeTab);
            },

            statusLabel(order) {
                const bucket = this.classify(order);
                if (bucket === 'unpaid') {
                    return 'Belum Dibayar';
                }
                if (bucket === 'paid') {
                    return order.status === 'Proses Instalasi' ? 'Proses Instalasi' : 'Sudah Dibayar';
                }
                if (bucket === 'completed') {
                    return 'Selesai / Terkirim';
                }
                return 'Dibatalkan';
            },

            badgeClass(order) {
                const bucket = this.classify(order);
                if (bucket === 'unpaid') {
                    return 'border-amber-500/30 bg-amber-500/15 text-amber-800';
                }
                if (bucket === 'paid') {
                    return 'border-emerald-500/30 bg-emerald-500/15 text-emerald-700';
                }
                if (bucket === 'completed') {
                    return 'border-[#0E8A80]/30 bg-[#0E8A80]/15 text-[#0E8A80]';
                }
                return 'border-rose-500/30 bg-rose-500/15 text-rose-700';
            },

            formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value) || 0);
            },

            async cancelOrder(order) {
                const key = this.orderKey(order);
                if (! key || this.cancellingId) {
                    return;
                }

                if (! window.confirm(`Yakin ingin membatalkan pesanan ${order.midtrans_order_id || order.id}?`)) {
                    return;
                }

                this.cancellingId = key;
                this.feedback = '';
                this.errorMsg = '';

                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
                    const response = await fetch(`/pesanan-saya/${encodeURIComponent(key)}/batal`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                    });

                    const data = await response.json().catch(() => ({}));

                    if (! response.ok) {
                        this.errorMsg = data.message || 'Gagal membatalkan pesanan.';
                        return;
                    }

                    order.payment_status = 'cancelled';
                    order.status = 'Dibatalkan';
                    this.feedback = data.message || 'Pesanan berhasil dibatalkan.';
                } catch {
                    this.errorMsg = 'Koneksi bermasalah. Silakan coba lagi.';
                } finally {
                    this.cancellingId = null;
                }
            },

            payNow(order) {
                const token = order.snap_token;
                const statusUrl = order.midtrans_order_id ? `/pembayaran/${encodeURIComponent(order.midtrans_order_id)}` : null;

                if (! token) {
                    if (statusUrl) {
                        window.location.href = statusUrl;
                    }
                    return;
                }

                const openSnap = () => {
                    if (window.snap && typeof window.snap.pay === 'function') {
                        window.snap.pay(token, {
                            onSuccess: () => { if (statusUrl) window.location.href = statusUrl; },
                            onPending: () => { if (statusUrl) window.location.href = statusUrl; },
                            onError: () => { if (statusUrl) window.location.href = statusUrl; },
                            onClose: () => {},
                        });
                    } else if (order.snap_redirect_url) {
                        window.location.href = order.snap_redirect_url;
                    }
                };

                if (window.snap && typeof window.snap.pay === 'function') {
                    openSnap();
                    return;
                }

                const script = document.createElement('script');
                script.src = this.snapUrl;
                script.setAttribute('data-client-key', this.clientKey);
                script.onload = openSnap;
                script.onerror = () => {
                    if (order.snap_redirect_url) {
                        window.location.href = order.snap_redirect_url;
                    }
                };
                document.head.appendChild(script);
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
