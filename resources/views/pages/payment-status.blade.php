@extends('layouts.app')

@section('title', 'Status Pembayaran Midtrans — Yudindo Elektrik')
@section('meta_description', 'Ringkasan dan status pembayaran transaksi Midtrans Yudindo Elektrik.')

@section('content')
    @php
        $paymentStatus = (string) ($order['payment_status'] ?? 'pending');
        $orderCode = (string) ($order['midtrans_order_id'] ?? $order['id'] ?? '-');
        $statusLabel = match ($paymentStatus) {
            'paid' => 'Pembayaran Berhasil (Lunas)',
            'pending' => 'Menunggu Pembayaran',
            'expired' => 'Pembayaran Kedaluwarsa',
            'cancelled' => 'Pembayaran Dibatalkan',
            'failed' => 'Pembayaran Gagal',
            'refunded' => 'Dana Dikembalikan',
            default => (string) ($order['status'] ?? 'Diproses'),
        };
        $badgeClass = match ($paymentStatus) {
            'paid' => 'bg-emerald-500/15 text-emerald-700 border-emerald-500/30',
            'pending' => 'bg-amber-500/15 text-amber-800 border-amber-500/30',
            default => 'bg-rose-500/15 text-rose-700 border-rose-500/30',
        };
        $waText = rawurlencode("Halo Yudindo Elektrik, saya ingin mengonfirmasi pesanan Midtrans {$orderCode} atas nama ".($order['customer'] ?? 'Pelanggan').'.');
    @endphp

    <div
        x-data="paymentStatusPage({
            order: @js($order),
            snapUrl: @js($midtransSnapUrl),
            clientKey: @js($midtransClientKey),
            statusEndpoint: @js(route('midtrans.status', ['orderId' => $orderCode])),
        })"
        class="bg-[#F8F8F6] pb-20 pt-28 text-[#112428] sm:pt-32"
    >
        <div class="mx-auto max-w-3xl px-5 sm:px-8">
            <div class="rounded-[30px] border border-[#112428]/10 bg-white p-6 shadow-[0_18px_45px_-22px_rgba(17,36,40,0.12)] sm:p-10">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#112428]/10 pb-6">
                    <div>
                        <p class="font-mono text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">
                            Midtrans Payment Receipt
                        </p>
                        <h1 class="mt-2 text-2xl font-extrabold tracking-[-0.03em] text-[#112428] sm:text-3xl">
                            Status Pembayaran
                        </h1>
                        <p class="mt-1 font-mono text-xs text-[#5C6F73]">
                            Order ID: <strong class="text-[#112428]">{{ $orderCode }}</strong>
                            @if (! empty($order['id']))
                                &bull; Kode: <strong class="text-[#112428]">{{ $order['id'] }}</strong>
                            @endif
                        </p>
                    </div>

                    <span class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-xs font-bold {{ $badgeClass }}">
                        <span class="h-2 w-2 rounded-full bg-current"></span>
                        <span>{{ $statusLabel }}</span>
                    </span>
                </div>

                {{-- Customer & Payment Meta --}}
                <div class="mt-6 grid grid-cols-1 gap-4 rounded-2xl border border-[#112428]/8 bg-[#F8F8F6] p-5 text-xs sm:grid-cols-2">
                    <div>
                        <p class="font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-[#5C6F73]">Pelanggan</p>
                        <p class="mt-1 text-sm font-bold text-[#112428]">{{ $order['customer'] ?? '-' }}</p>
                        @if (! empty($order['customer_email']))
                            <p class="mt-0.5 text-[#5C6F73]">{{ $order['customer_email'] }}</p>
                        @endif
                        @if (! empty($order['customer_phone']))
                            <p class="mt-0.5 text-[#5C6F73]">{{ $order['customer_phone'] }}</p>
                        @endif
                    </div>

                    <div>
                        <p class="font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-[#5C6F73]">Detail Transaksi</p>
                        <p class="mt-1 font-semibold text-[#112428]">
                            Metode: {{ ! empty($order['midtrans_payment_type']) ? strtoupper(str_replace('_', ' ', $order['midtrans_payment_type'])) : 'Midtrans Snap' }}
                        </p>
                        <p class="mt-0.5 text-[#5C6F73]">Tanggal: {{ ($order['date'] ?? '-') }} {{ ($order['time'] ?? '') }}</p>
                        @if (! empty($order['midtrans_transaction_id']))
                            <p class="mt-0.5 font-mono text-[11px] text-[#5C6F73]">Ref: {{ $order['midtrans_transaction_id'] }}</p>
                        @endif
                    </div>
                </div>

                {{-- Ordered Items --}}
                <div class="mt-6">
                    <h2 class="font-mono text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#5C6F73]">Rincian Produk</h2>
                    <div class="mt-3 divide-y divide-[#112428]/8 rounded-2xl border border-[#112428]/10 bg-white px-4">
                        @foreach (($order['items'] ?? []) as $item)
                            <div class="flex items-start justify-between gap-4 py-3.5 text-xs sm:text-sm">
                                <div>
                                    <p class="font-bold text-[#112428]">{{ $item['name'] ?? 'Produk' }}</p>
                                    <p class="mt-0.5 text-xs text-[#5C6F73]">
                                        {{ (int) ($item['qty'] ?? 1) }} &times; Rp {{ number_format((int) ($item['price'] ?? 0), 0, ',', '.') }}
                                        @if (! empty($item['withInstallation']))
                                            &bull; + Jasa Instalasi Rapi
                                        @endif
                                    </p>
                                </div>
                                <span class="shrink-0 font-extrabold tabular-nums text-[#112428]">
                                    Rp {{ number_format(((int) ($item['price'] ?? 0)) * ((int) ($item['qty'] ?? 1)), 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 flex items-center justify-between rounded-2xl bg-[#112428] px-5 py-4 text-white">
                        <span class="text-xs font-semibold uppercase tracking-[0.12em] text-white/75">Total Pembayaran</span>
                        <span class="text-xl font-extrabold tabular-nums">Rp {{ number_format((int) ($order['total'] ?? 0), 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    @if ($paymentStatus === 'pending' && ! empty($order['snap_token']))
                        <button
                            type="button"
                            @click="resumeSnapPayment()"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-[#0E8A80] px-6 py-3 text-xs font-bold text-white transition-colors hover:bg-[#112428]"
                        >
                            <span>Lanjutkan Pembayaran Midtrans</span>
                        </button>
                    @endif

                    @if ($paymentStatus !== 'paid')
                        <button
                            type="button"
                            @click="refreshStatus()"
                            :disabled="checking"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full border border-[#112428]/18 bg-white px-5 py-3 text-xs font-bold text-[#112428] transition-colors hover:border-[#0E8A80] hover:text-[#0E8A80] disabled:opacity-50"
                        >
                            <span x-show="!checking">Cek Status Pembayaran</span>
                            <span x-cloak x-show="checking">Memeriksa...</span>
                        </button>
                    @endif

                    @if ($paymentStatus === 'pending' && (session()->has('yudindo.customer') || auth()->check()))
                        <form
                            method="POST"
                            action="{{ route('customer.orders.cancel', ['orderId' => $orderCode]) }}"
                            onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')"
                        >
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full border border-rose-200 bg-rose-50 px-5 py-3 text-xs font-bold text-rose-700 transition-colors hover:bg-rose-600 hover:text-white"
                            >
                                <span>Batalkan Pesanan</span>
                            </button>
                        </form>
                    @endif

                    @if (session()->has('yudindo.customer') || auth()->check())
                        <a
                            href="{{ route('customer.orders.index') }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-full border border-[#112428]/18 bg-white px-5 py-3 text-xs font-bold text-[#112428] transition-colors hover:border-[#112428]"
                        >
                            <span>Pesanan Saya</span>
                        </a>
                    @endif

                    <a
                        href="https://wa.me/{{ $whatsapp }}?text={{ $waText }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-[#112428] px-5 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                    >
                        <span>Konfirmasi ke Admin WhatsApp</span>
                        <span aria-hidden="true">&#8599;</span>
                    </a>

                    <a
                        href="{{ route('shop.index') }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-full border border-[#112428]/15 px-5 py-3 text-xs font-semibold text-[#5C6F73] transition-colors hover:border-[#112428] hover:text-[#112428]"
                    >
                        <span>Belanja Lagi</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const registerPaymentStatusPage = () => {
        Alpine.data('paymentStatusPage', ({ order, snapUrl, clientKey, statusEndpoint }) => ({
            order,
            snapUrl,
            clientKey,
            statusEndpoint,
            checking: false,

            async refreshStatus() {
                if (this.checking) {
                    return;
                }
                this.checking = true;
                try {
                    await fetch(this.statusEndpoint, { headers: { 'Accept': 'application/json' } });
                    window.location.reload();
                } finally {
                    this.checking = false;
                }
            },

            resumeSnapPayment() {
                const token = this.order?.snap_token;
                if (! token) {
                    return;
                }

                const openSnap = () => {
                    if (window.snap && typeof window.snap.pay === 'function') {
                        window.snap.pay(token, {
                            onSuccess: () => window.location.reload(),
                            onPending: () => window.location.reload(),
                            onError: () => window.location.reload(),
                            onClose: () => {},
                        });
                    } else if (this.order?.snap_redirect_url) {
                        window.location.href = this.order.snap_redirect_url;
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
                    if (this.order?.snap_redirect_url) {
                        window.location.href = this.order.snap_redirect_url;
                    }
                };
                document.head.appendChild(script);
            },
        }));
    };

    if (window.Alpine && typeof window.Alpine.data === 'function') {
        registerPaymentStatusPage();
    } else {
        document.addEventListener('alpine:init', registerPaymentStatusPage);
    }
</script>
@endpush
