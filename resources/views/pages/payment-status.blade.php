@extends('layouts.app')

@section('title', 'Status Pembayaran — Yudindo Elektrik')
@section('meta_description', 'Ringkasan dan bukti status pembayaran pesanan Yudindo Elektrik.')

@php
    $paymentStatus = (string) ($order['payment_status'] ?? 'pending');
    $midtransOrderId = (string) ($order['midtrans_order_id'] ?? $order['id'] ?? '-');
    $orderCode = (string) ($order['id'] ?? $midtransOrderId);
    $totalAmount = (int) ($order['total'] ?? 0);
    $items = is_array($order['items'] ?? null) ? $order['items'] : [];
    $isPaid = $paymentStatus === 'paid';
    $isPending = $paymentStatus === 'pending';

    $statusLabel = match ($paymentStatus) {
        'paid' => 'Pembayaran Berhasil (Lunas)',
        'pending' => 'Menunggu Pembayaran',
        'expired' => 'Pembayaran Kedaluwarsa',
        'cancelled' => 'Pembayaran Dibatalkan',
        'failed' => 'Pembayaran Gagal',
        'refunded' => 'Dana Dikembalikan',
        default => (string) ($order['status'] ?? 'Diproses'),
    };

    $statusDescription = match ($paymentStatus) {
        'paid' => 'Terima kasih! Pembayaran Anda telah diverifikasi otomatis oleh Midtrans. Pesanan Anda segera kami proses.',
        'pending' => 'Transaksi Anda masih menunggu penyelesaian pembayaran. Anda dapat melanjutkan pembayaran atau memeriksa status terbaru.',
        'expired' => 'Batas waktu pembayaran telah berakhir. Silakan buat pesanan baru bila masih ingin melanjutkan pembelian.',
        'cancelled' => 'Pesanan ini telah dibatalkan. Anda dapat melakukan pemesanan ulang kapan saja.',
        'failed' => 'Pembayaran tidak dapat diproses. Silakan coba kembali dengan metode pembayaran lain.',
        'refunded' => 'Dana transaksi ini telah dikembalikan sesuai kebijakan Midtrans dan Yudindo Elektrik.',
        default => 'Status transaksi Anda sedang diproses.',
    };

    $statusLabelEn = match ($paymentStatus) {
        'paid' => 'Payment Successful (Paid)',
        'pending' => 'Awaiting Payment',
        'expired' => 'Payment Expired',
        'cancelled' => 'Payment Cancelled',
        'failed' => 'Payment Failed',
        'refunded' => 'Refunded',
        default => 'Processing',
    };

    $statusDescriptionEn = match ($paymentStatus) {
        'paid' => 'Thank you! Your payment has been automatically verified by Midtrans. We are preparing your order now.',
        'pending' => 'Your transaction is still awaiting payment completion. You can resume payment or refresh the latest status.',
        'expired' => 'The payment window has expired. Please create a new order if you still wish to purchase.',
        'cancelled' => 'This order has been cancelled. You can reorder anytime from our catalog.',
        'failed' => 'Payment could not be processed. Please try again with another payment method.',
        'refunded' => 'This transaction has been refunded in accordance with Midtrans and Yudindo Elektrik policy.',
        default => 'Your transaction status is being processed.',
    };

    $heroPillClass = match ($paymentStatus) {
        'paid' => 'bg-emerald-50 text-emerald-700',
        'pending' => 'bg-amber-50 text-amber-800',
        default => 'bg-rose-50 text-rose-700',
    };

    $darkStatusPillClass = match ($paymentStatus) {
        'paid' => 'border-emerald-400/30 bg-emerald-500/15 text-emerald-300',
        'pending' => 'border-amber-400/30 bg-amber-400/10 text-amber-300',
        default => 'border-rose-400/30 bg-rose-500/15 text-rose-300',
    };

    $darkStatusDotClass = match ($paymentStatus) {
        'paid' => 'bg-emerald-400',
        'pending' => 'bg-amber-400',
        default => 'bg-rose-400',
    };

    $paymentMethodLabel = ! empty($order['midtrans_payment_type'])
        ? strtoupper(str_replace('_', ' ', (string) $order['midtrans_payment_type']))
        : 'Pembayaran Online';

    $isQrisOrder = ! empty($order['qris']) || (($order['midtrans_payment_type'] ?? '') === 'qris');
    $resumePaymentUrl = $isQrisOrder
        ? route('payment.qris', ['orderId' => $midtransOrderId])
        : route('payment.pay', ['orderId' => $midtransOrderId]);

    $waText = rawurlencode("Halo Yudindo Elektrik, saya ingin mengonfirmasi pesanan Midtrans {$midtransOrderId} atas nama ".($order['customer'] ?? 'Pelanggan').'.');
@endphp

@section('content')
    <div
        class="yudindo-dot-canvas min-h-screen text-[#1D1B1A] transition-colors duration-300 dark:text-[#F4F4F1]"
        x-data="paymentStatusPage({
            statusEndpoint: @js(route('midtrans.status', ['orderId' => $midtransOrderId])),
        })"
    >
        {{-- Single Top Navigation Header (Same as Checkout & QRIS Page — Step 4 Active) --}}
        <header class="border-b border-[#ECEAE6] bg-white transition-colors dark:border-white/10 dark:bg-[#0B1215] print:hidden">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="group flex shrink-0 items-center" aria-label="Yudindo Elektrik — Beranda">
                    <img
                        src="{{ asset('images/yudindo-logo.png') }}"
                        alt="Yudindo Elektrik"
                        width="480"
                        height="156"
                        class="h-9 w-auto object-contain transition-transform duration-300 group-hover:-translate-y-0.5 dark:brightness-0 dark:invert"
                        loading="eager"
                        decoding="async"
                    />
                </a>

                {{-- 4-Step Progress Stepper: Step 3 (Pembayaran) stays active until paid; Step 4 (Orderan Selesai) activates only when paid --}}
                <nav aria-label="Tahap Pembayaran" class="hidden items-center gap-2 text-xs lg:flex">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-[#0E8A80] dark:text-[#2DD4BF]">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#E3F5F2] text-[10px] font-bold dark:bg-[#0E8A80]/20">✓</span>
                        <span x-text="$store.prefs.pick('Keranjang', 'Cart')">Keranjang</span>
                    </span>
                    <span class="h-px w-5 bg-[#CFE4E0] dark:bg-[#0E8A80]/40"></span>
                    <span class="inline-flex items-center gap-1.5 font-semibold text-[#0E8A80] dark:text-[#2DD4BF]">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#E3F5F2] text-[10px] font-bold dark:bg-[#0E8A80]/20">✓</span>
                        <span x-text="$store.prefs.pick('Pengiriman', 'Shipping')">Pengiriman</span>
                    </span>
                    <span class="h-px w-5 bg-[#CFE4E0] dark:bg-[#0E8A80]/40"></span>

                    @if ($isPaid)
                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#0E8A80] dark:text-[#2DD4BF]">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#E3F5F2] text-[10px] font-bold dark:bg-[#0E8A80]/20">✓</span>
                            <span x-text="$store.prefs.pick('Pembayaran', 'Payment')">Pembayaran</span>
                        </span>
                        <span class="h-px w-5 bg-[#CFE4E0] dark:bg-[#0E8A80]/40"></span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#0E8A80] px-3.5 py-1.5 font-bold text-white shadow-xs">
                            <span class="flex h-4 w-4 items-center justify-center rounded-full bg-white/20 text-[10px]">✓</span>
                            <span x-text="$store.prefs.pick('Orderan Selesai', 'Order Complete')">Orderan Selesai</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#0B1E22] px-3.5 py-1.5 font-bold text-white shadow-xs dark:bg-[#0E8A80]">
                            <span class="flex h-4 w-4 items-center justify-center rounded-full bg-white/15 text-[10px]">3</span>
                            <span x-text="$store.prefs.pick('Pembayaran', 'Payment')">Pembayaran</span>
                        </span>
                        <span class="h-px w-5 bg-[#E7E5E0] dark:bg-white/15"></span>
                        <span class="inline-flex items-center gap-1.5 font-medium text-[#8C8781] dark:text-slate-500">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#ECEAE6] text-[10px] font-bold text-[#6B6763] dark:bg-white/10 dark:text-slate-400">4</span>
                            <span x-text="$store.prefs.pick('Orderan Selesai', 'Order Complete')">Orderan Selesai</span>
                        </span>
                    @endif
                </nav>

                <div class="flex items-center justify-end">
                    <x-prefs-toggles :show-theme="false" />
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
            {{-- Page Title Row + Order ID Pill --}}
            <div class="mb-7 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-[#0E1F22] dark:text-[#F4F4F1] sm:text-3xl">
                        <span x-text="$store.prefs.pick('Status Pembayaran', 'Payment Status')">Status Pembayaran</span>
                        <span class="font-serif italic font-normal text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.pick(@js($isPaid ? 'Selesai' : 'Transaksi'), @js($isPaid ? 'Completed' : 'Summary'))">
                            {{ $isPaid ? 'Selesai' : 'Transaksi' }}
                        </span>
                    </h1>
                </div>

                <button
                    type="button"
                    @click="copyText(@js($midtransOrderId), $store.prefs.pick('Order ID berhasil disalin.', 'Order ID copied.'))"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-[#ECEAE6] bg-[#FAF9F7] px-4 py-2 text-xs shadow-2xs transition-colors hover:border-[#0E8A80] dark:border-white/15 dark:bg-[#131E24] dark:hover:border-[#2DD4BF] print:hidden"
                    title="Salin Order ID"
                >
                    <span class="text-[#6B7E82] dark:text-slate-400">Order ID:</span>
                    <span class="font-mono font-bold text-[#0E1F22] dark:text-[#F4F4F1]">{{ $midtransOrderId }}</span>
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                    </svg>
                </button>
            </div>

            {{-- Feedback Toast --}}
            <div
                x-cloak
                x-show="feedbackMessage"
                x-transition
                class="mb-6 flex items-center justify-between rounded-2xl border border-[#0E8A80]/25 bg-[#F4FBF9] px-4 py-3 text-xs font-semibold text-[#0E8A80] dark:border-[#2DD4BF]/30 dark:bg-[#131E24] dark:text-[#2DD4BF] print:hidden"
            >
                <span x-text="feedbackMessage"></span>
                <button type="button" @click="feedbackMessage = ''" class="cursor-pointer opacity-70 hover:opacity-100">✕</button>
            </div>

            {{-- 2-Column Main Layout (Mobile: Harga -> Status & Aksi -> Ringkasan Produk; Desktop: Status Left, Harga + Ringkasan Right) --}}
            <div class="grid gap-7 border-t border-[#ECEAE6] pt-8 dark:border-white/10 lg:grid-cols-12 lg:grid-rows-[auto_1fr] lg:items-start lg:gap-0">
                {{-- 1 (Mobile) / Top-Right (Desktop): Dark Total Pembayaran Banner --}}
                <div class="shrink-0 rounded-2xl bg-[#0B1E22] p-6 text-white dark:border dark:border-white/10 dark:bg-[#131E24] lg:col-span-5 lg:col-start-8 lg:row-start-1 lg:ml-10">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[10px] font-bold tracking-[0.14em] text-[#8DA6AA] uppercase" x-text="$store.prefs.pick('Total Pembayaran', 'Total Payment')">Total Pembayaran</span>
                        <span class="inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-semibold {{ $darkStatusPillClass }}">
                            <span x-text="$store.prefs.pick(@js($isPaid ? 'Lunas' : ($isPending ? 'Menunggu' : 'Selesai')), @js($isPaid ? 'Paid' : ($isPending ? 'Pending' : 'Closed')))">{{ $isPaid ? 'Lunas' : ($isPending ? 'Menunggu' : 'Selesai') }}</span>
                        </span>
                    </div>

                    <p class="mt-4 text-3xl font-extrabold tracking-tight tabular-nums text-white">
                        Rp {{ number_format($totalAmount, 0, ',', '.') }}
                    </p>
                </div>

                {{-- 2 (Mobile) / Full Left Column (Desktop): Status Hero & Transaction Receipt (Cardless) --}}
                <div class="flex flex-col lg:col-span-7 lg:col-start-1 lg:row-span-2 lg:row-start-1 lg:h-full lg:border-r lg:border-[#ECEAE6] lg:pr-10 dark:lg:border-white/10">
                    <section class="flex h-full flex-col justify-between">
                        <div>
                        {{-- Status Hero Box --}}
                        <div class="flex flex-col items-center rounded-2xl border border-[#ECEAE6] bg-[#FAF9F7] px-6 py-8 text-center dark:border-white/10 dark:bg-[#131E24]">
                            @if ($isPaid)
                                <span class="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 ring-8 ring-emerald-50 dark:bg-emerald-500/20 dark:text-emerald-300 dark:ring-emerald-500/10">
                                    <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </span>
                            @elseif ($isPending)
                                <span class="flex h-16 w-16 items-center justify-center rounded-full bg-amber-100 text-amber-600 ring-8 ring-amber-50 dark:bg-amber-500/20 dark:text-amber-300 dark:ring-amber-500/10">
                                    <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                </span>
                            @else
                                <span class="flex h-16 w-16 items-center justify-center rounded-full bg-rose-100 text-rose-600 ring-8 ring-rose-50 dark:bg-rose-500/20 dark:text-rose-300 dark:ring-rose-500/10">
                                    <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m18 6-12 12" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </span>
                            @endif

                            <h2 class="mt-4 text-xl font-extrabold text-[#0E1F22] dark:text-[#F4F4F1]" x-text="$store.prefs.pick(@js($statusLabel), @js($statusLabelEn))">{{ $statusLabel }}</h2>
                            <p class="mt-2 max-w-md text-xs leading-relaxed text-[#6B7E82] dark:text-slate-400" x-text="$store.prefs.pick(@js($statusDescription), @js($statusDescriptionEn))">
                                {{ $statusDescription }}
                            </p>
                        </div>

                        {{-- Transaction Metadata Grid --}}
                        <div class="mt-6 grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                            <div class="rounded-2xl border border-[#ECEAE6] bg-[#FAF9F7] px-4 py-3.5 dark:border-white/10 dark:bg-[#131E24]">
                                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D7872] dark:text-slate-400" x-text="$store.prefs.pick('Metode Pembayaran', 'Payment Method')">Metode Pembayaran</p>
                                <p class="mt-1 text-xs font-extrabold text-[#0E1F22] dark:text-[#F4F4F1]">{{ $paymentMethodLabel }}</p>
                            </div>
                            <div class="rounded-2xl border border-[#ECEAE6] bg-[#FAF9F7] px-4 py-3.5 dark:border-white/10 dark:bg-[#131E24]">
                                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D7872] dark:text-slate-400" x-text="$store.prefs.pick('Tanggal Transaksi', 'Transaction Date')">Tanggal Transaksi</p>
                                <p class="mt-1 text-xs font-extrabold text-[#0E1F22] dark:text-[#F4F4F1]">{{ ($order['date'] ?? '-') }} {{ ($order['time'] ?? '') }}</p>
                            </div>
                            <div class="rounded-2xl border border-[#ECEAE6] bg-[#FAF9F7] px-4 py-3.5 dark:border-white/10 dark:bg-[#131E24]">
                                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D7872] dark:text-slate-400" x-text="$store.prefs.pick('Kode Pesanan', 'Order Code')">Kode Pesanan</p>
                                <p class="mt-1 font-mono text-xs font-bold text-[#0E1F22] dark:text-[#F4F4F1]">{{ $orderCode }}</p>
                            </div>
                            <div class="rounded-2xl border border-[#ECEAE6] bg-[#FAF9F7] px-4 py-3.5 dark:border-white/10 dark:bg-[#131E24]">
                                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D7872] dark:text-slate-400" x-text="$store.prefs.pick('Nomor Referensi', 'Reference ID')">Nomor Referensi</p>
                                <p class="mt-1 truncate font-mono text-xs font-semibold text-[#4D6367] dark:text-slate-300">{{ $order['midtrans_transaction_id'] ?? '-' }}</p>
                            </div>
                            @if (! empty($order['shipping_courier']) || ! empty($order['tracking_number']))
                                <div class="rounded-2xl border border-[#0E8A80]/30 bg-[#F2FAF8] px-4 py-3.5 dark:border-[#2DD4BF]/30 dark:bg-[#0E8A80]/15 sm:col-span-2">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#0B5F58] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('Kurir & Nomor Resi', 'Courier & Tracking Number')">Kurir &amp; Nomor Resi</p>
                                    <p class="mt-1 text-xs font-extrabold text-[#0E1F22] dark:text-[#F4F4F1]">
                                        {{ $order['shipping_courier'] ?: 'Kurir Pengiriman' }}
                                        @if (! empty($order['tracking_number']))
                                            &bull; <span class="font-mono text-[#0B5F58] dark:text-[#2DD4BF]">{{ $order['tracking_number'] }}</span>
                                        @endif
                                    </p>
                                </div>
                            @endif
                            @if (! empty($order['voucher_code']) && (int) ($order['discount_amount'] ?? 0) > 0)
                                <div class="rounded-2xl border border-[#ECEAE6] bg-[#FAF9F7] px-4 py-3.5 dark:border-white/10 dark:bg-[#131E24] sm:col-span-2">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D7872] dark:text-slate-400"><span x-text="$store.prefs.pick('Diskon Voucher', 'Voucher Discount')">Diskon Voucher</span> ({{ $order['voucher_code'] }})</p>
                                    <p class="mt-1 text-xs font-extrabold text-[#0B5F58] dark:text-[#2DD4BF]">-Rp {{ number_format((int) $order['discount_amount'], 0, ',', '.') }}</p>
                                </div>
                            @endif
                        </div>
                        </div>

                        {{-- Action Buttons (Balanced Full-Width Primary + 2-Col Secondary Grid on Mobile, Inline Row on sm+) --}}
                        <div class="mt-6 flex flex-col gap-2.5 sm:flex-row sm:flex-wrap sm:items-center sm:gap-3 print:hidden">
                            @if ($isPending && (! empty($order['core_payment']) || ! empty($order['qris'])))
                                <a
                                    href="{{ $resumePaymentUrl }}"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0E8A80] px-5 py-3 text-xs font-bold text-white transition-colors hover:bg-[#0B1E22] dark:hover:bg-[#14B8A6] sm:w-auto"
                                >
                                    <span x-text="$store.prefs.pick('Lanjutkan Pembayaran', 'Resume Payment')">Lanjutkan Pembayaran</span>
                                </a>
                            @endif

                            @if (! $isPaid)
                                <button
                                    type="button"
                                    @click="refreshStatus()"
                                    :disabled="checking"
                                    class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#0B1E22] px-5 py-3 text-xs font-bold text-white transition-colors hover:bg-[#0E8A80] disabled:opacity-50 dark:bg-[#18262E] dark:hover:bg-[#0E8A80] sm:w-auto"
                                >
                                    <span x-show="!checking" x-text="$store.prefs.pick('Cek Status Pembayaran', 'Check Payment Status')">Cek Status Pembayaran</span>
                                    <span x-cloak x-show="checking" x-text="$store.prefs.pick('Memeriksa...', 'Checking...')">Memeriksa...</span>
                                </button>
                            @else
                                <a
                                    href="{{ route('orders.invoice', ['orderId' => $midtransOrderId]) }}"
                                    class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#0B1E22] px-5 py-3 text-xs font-bold text-white transition-colors hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] sm:w-auto"
                                >
                                    <span x-text="$store.prefs.pick('Cetak Invoice', 'Print Invoice')">Cetak Invoice</span>
                                </a>
                            @endif

                            <div class="grid w-full grid-cols-2 gap-2.5 sm:contents">
                                @if ($customerLoggedIn ?? false)
                                    <a
                                        href="{{ route('customer.orders.index') }}"
                                        class="inline-flex items-center justify-center rounded-xl border border-[#DCE6E4] bg-[#F9FBFB] px-4 py-3 text-xs font-bold text-[#0E1F22] transition-colors hover:border-[#0E1F22] hover:bg-white dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF] sm:px-5"
                                        x-text="$store.prefs.pick('Pesanan Saya', 'My Orders')"
                                    >
                                        Pesanan Saya
                                    </a>
                                @endif

                                <a
                                    href="{{ route('shop.index') }}"
                                    class="{{ ($customerLoggedIn ?? false) ? '' : 'col-span-2' }} inline-flex items-center justify-center rounded-xl border border-[#ECEAE6] bg-white px-4 py-3 text-xs font-semibold text-[#5C5854] transition-colors hover:border-[#0E1F22] hover:text-[#0E1F22] dark:border-white/15 dark:bg-[#0B1215] dark:text-slate-300 dark:hover:border-[#2DD4BF] dark:hover:text-white sm:col-span-1 sm:px-5"
                                    x-text="$store.prefs.pick('Belanja Lagi', 'Shop Again')"
                                >
                                    Belanja Lagi
                                </a>
                            </div>

                            @if ($isPending && ($customerLoggedIn ?? false))
                                <form
                                    method="POST"
                                    action="{{ route('customer.orders.cancel', ['orderId' => $midtransOrderId]) }}"
                                    onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')"
                                    class="w-full sm:w-auto"
                                >
                                    @csrf
                                    <button
                                        type="submit"
                                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-xl border border-rose-200 bg-rose-50 px-5 py-3 text-xs font-bold text-rose-700 transition-colors hover:bg-rose-600 hover:text-white dark:border-rose-500/30 dark:bg-rose-500/15 dark:text-rose-300 dark:hover:bg-rose-600 dark:hover:text-white sm:w-auto"
                                        x-text="$store.prefs.pick('Batalkan Pesanan', 'Cancel Order')"
                                    >
                                        Batalkan Pesanan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </section>
                </div>

                {{-- 3 (Mobile) / Bottom-Right (Desktop): Ringkasan Pesanan & Bantuan --}}
                <aside class="flex h-full flex-col gap-6 lg:col-span-5 lg:col-start-8 lg:row-start-2 lg:pl-10 lg:pt-6">
                    {{-- 2. Ringkasan Pesanan Section (Smart Wheel Scroll) --}}
                    <div class="flex-1 border-t border-[#ECEAE6] pt-6 dark:border-white/10">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-base font-extrabold text-[#0E1F22] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Ringkasan Pesanan', 'Order Summary')">Ringkasan Pesanan</h2>
                            <span class="font-mono text-xs font-semibold text-[#6B7E82] dark:text-slate-400">{{ $orderCode }}</span>
                        </div>

                        <div
                            @wheel="const el = $el; const hasScroll = el.scrollHeight > el.clientHeight + 2; if (!hasScroll) return; const atTop = el.scrollTop <= 1 && $event.deltaY < 0; const atBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 1 && $event.deltaY > 0; if (!atTop && !atBottom) { $event.stopPropagation(); }"
                            class="mt-4 max-h-[340px] divide-y divide-[#F0EFEA] overflow-y-auto pr-2 dark:divide-white/10"
                        >
                            @forelse ($items as $item)
                                <div class="flex items-center justify-between gap-4 py-4 first:pt-1 last:pb-1">
                                    <div class="flex min-w-0 items-center gap-4">
                                        <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-[#ECEAE6] bg-[#FAF9F7] dark:border-white/10 dark:bg-[#131E24]">
                                            @if (! empty($item['image']))
                                                <img
                                                    src="{{ $item['image'] }}"
                                                    alt="{{ $item['name'] ?? 'Produk' }}"
                                                    class="h-full w-full object-cover"
                                                    loading="lazy"
                                                >
                                            @else
                                                <svg viewBox="0 0 24 24" class="h-6 w-6 text-[#0E8A80] dark:text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                                    <path d="M3 6h18" />
                                                    <path d="M16 10a4 4 0 0 1-8 0" />
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="line-clamp-2 text-sm font-bold leading-snug text-[#0E1F22] dark:text-[#F4F4F1]">{{ $item['name'] ?? 'Produk Yudindo' }}</p>
                                            <p class="mt-1 text-xs text-[#6B7E82] dark:text-slate-400">
                                                {{ (int) ($item['qty'] ?? 1) }} &times; Rp {{ number_format((int) ($item['price'] ?? 0), 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                    <p class="shrink-0 text-sm font-extrabold tabular-nums text-[#0E1F22] dark:text-[#F4F4F1]">
                                        Rp {{ number_format(((int) ($item['price'] ?? 0)) * ((int) ($item['qty'] ?? 1)), 0, ',', '.') }}
                                    </p>
                                </div>
                            @empty
                                <p class="py-2 text-sm font-semibold text-[#0E1F22] dark:text-[#F4F4F1]">{{ $order['product'] ?? 'Pesanan Yudindo Elektrik' }}</p>
                            @endforelse
                        </div>

                        {{-- Customer Details --}}
                        <div class="mt-5 space-y-2.5 border-t border-[#ECEAE6] pt-4 text-xs dark:border-white/10">
                            <div class="flex justify-between gap-4">
                                <span class="text-[#6B7E82] dark:text-slate-400" x-text="$store.prefs.pick('Pelanggan', 'Customer')">Pelanggan</span>
                                <span class="text-right font-bold text-[#0E1F22] dark:text-[#F4F4F1]">{{ $order['customer'] ?? '-' }}</span>
                            </div>
                            @if (! empty($order['customer_email']))
                                <div class="flex justify-between gap-4">
                                    <span class="text-[#6B7E82] dark:text-slate-400">Email</span>
                                    <span class="text-right font-medium text-[#0E1F22] dark:text-[#F4F4F1]">{{ $order['customer_email'] }}</span>
                                </div>
                            @endif
                            @if (! empty($order['customer_phone']))
                                <div class="flex justify-between gap-4">
                                    <span class="text-[#6B7E82] dark:text-slate-400">WhatsApp</span>
                                    <span class="text-right font-medium text-[#0E1F22] dark:text-[#F4F4F1]">{{ $order['customer_phone'] }}</span>
                                </div>
                            @endif
                            @if (! empty($order['shipping_address']))
                                <div class="flex justify-between gap-4">
                                    <span class="shrink-0 text-[#6B7E82] dark:text-slate-400" x-text="$store.prefs.pick('Alamat', 'Address')">Alamat</span>
                                    <span class="text-right font-medium text-[#0E1F22] dark:text-[#F4F4F1]">{{ $order['shipping_address'] }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- 3. Butuh Bantuan Section (Cardless) --}}
                    <div class="border-t border-[#ECEAE6] pt-5 dark:border-white/10 print:hidden">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#E3F5F2] text-[#0E8A80] dark:bg-[#0E8A80]/20 dark:text-[#2DD4BF]">
                                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 18v-6a9 9 0 0 1 18 0v6" />
                                    <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z" />
                                    <path d="M3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3Z" />
                                </svg>
                            </span>
                            <p class="text-xs font-extrabold text-[#0E1F22] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Konfirmasi & Bantuan Pesanan', 'Order Confirmation & Support')">Konfirmasi &amp; Bantuan Pesanan</p>
                        </div>
                        <p class="mt-2 text-[11px] leading-relaxed text-[#6B7E82] dark:text-slate-400" x-text="$store.prefs.pick('Butuh jadwal pengiriman atau bantuan terkait transaksi ini? Hubungi admin kami melalui WhatsApp.', 'Need delivery scheduling or help with this transaction? Reach out to our admin via WhatsApp.')">
                            Butuh jadwal pengiriman atau bantuan terkait transaksi ini? Hubungi admin kami melalui WhatsApp.
                        </p>
                        <a
                            href="https://wa.me/{{ $whatsapp }}?text={{ $waText }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-[#0E8A80] hover:underline dark:text-[#2DD4BF]"
                        >
                            <span><span x-text="$store.prefs.pick('Konfirmasi ke Admin WhatsApp', 'Confirm via WhatsApp Admin')">Konfirmasi ke Admin WhatsApp</span> ({{ $whatsappDisplay ?? '082115668611' }})</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </aside>
            </div>
        </main>
    </div>
@endsection

@push('scripts')
<script>
    const registerPaymentStatusPage = () => {
        Alpine.data('paymentStatusPage', ({ statusEndpoint }) => ({
            statusEndpoint,
            checking: false,
            feedbackMessage: '',

            async copyText(value, message) {
                try {
                    await navigator.clipboard.writeText(String(value));
                    this.feedbackMessage = message;
                } catch {
                    this.feedbackMessage = String(value);
                }
            },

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
        }));
    };

    if (window.Alpine && typeof window.Alpine.data === 'function') {
        registerPaymentStatusPage();
    } else {
        document.addEventListener('alpine:init', registerPaymentStatusPage);
    }
</script>
@endpush
