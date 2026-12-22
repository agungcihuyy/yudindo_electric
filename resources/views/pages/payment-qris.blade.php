@extends('layouts.app')

@section('title', 'Pembayaran QRIS — Yudindo Elektrik')
@section('meta_description', 'Selesaikan pembayaran pesanan Yudindo Elektrik secara instan menggunakan QRIS.')

@php
    $midtransOrderId = (string) ($order['midtrans_order_id'] ?? $order['id'] ?? '');
    $orderCode = (string) ($order['id'] ?? $midtransOrderId);
    $paymentStatus = (string) ($order['payment_status'] ?? 'pending');
    $totalAmount = (int) ($order['total'] ?? 0);
    $core = is_array($corePayment ?? null) && $corePayment !== [] ? $corePayment : (is_array($qris ?? null) ? $qris : []);
    $coreMode = (string) ($core['mode'] ?? (! empty($core['va_number']) ? 'va' : (! empty($core['bill_key']) ? 'echannel' : 'qris')));
    $qrCodeUrl = trim((string) ($core['qr_code_url'] ?? $qris['qr_code_url'] ?? ''));
    $vaNumber = trim((string) ($core['va_number'] ?? ''));
    $billerCode = trim((string) ($core['biller_code'] ?? ''));
    $billKey = trim((string) ($core['bill_key'] ?? ''));
    $bankCode = strtoupper(trim((string) ($core['bank'] ?? '')));
    $qrisChannel = (string) ($core['channel'] ?? $qris['channel'] ?? 'qris');
    $expiryRaw = trim((string) ($core['expiry_time'] ?? $qris['expiry_time'] ?? ''));
    $expiryCarbon = null;

    if ($expiryRaw !== '') {
        try {
            $expiryCarbon = \Illuminate\Support\Carbon::parse($expiryRaw, 'Asia/Jakarta')->timezone('Asia/Makassar');
        } catch (\Throwable) {
            $expiryCarbon = null;
        }
    }

    if ($expiryCarbon === null) {
        $expiryCarbon = now('Asia/Makassar')->addMinutes($coreMode === 'qris' ? 15 : 1440);
    }

    $expiryIso = $expiryCarbon->toIso8601String();
    $acquirerLabel = match ($coreMode) {
        'va' => ($bankCode !== '' ? $bankCode : 'Bank').' Virtual Account',
        'echannel' => 'Mandiri Bill Payment',
        default => 'QRIS Pembayaran Instan',
    };
    $methodBadge = match ($coreMode) {
        'va' => ($bankCode !== '' ? $bankCode.' VA' : 'VA'),
        'echannel' => 'MANDIRI',
        default => 'QRIS',
    };
    $headlineAccent = match ($coreMode) {
        'va' => ($bankCode !== '' ? $bankCode.' VA' : 'Virtual Account'),
        'echannel' => 'Mandiri Bill',
        default => 'QRIS',
    };
    $stepLabel = match ($coreMode) {
        'va' => 'Pembayaran VA',
        'echannel' => 'Mandiri Bill',
        default => 'Pembayaran QRIS',
    };
    $items = is_array($order['items'] ?? null) ? $order['items'] : [];
    $isTerminal = in_array($paymentStatus, ['cancelled', 'expired', 'failed', 'refunded'], true);
@endphp

@section('content')
    <div
        class="min-h-screen text-[#1D1B1A]"
        style="background-color: #FCFDFC; background-image: radial-gradient(circle at 12% 14%, rgba(14, 138, 128, 0.07), transparent 38%), radial-gradient(circle at 88% 82%, rgba(14, 138, 128, 0.055), transparent 42%), radial-gradient(rgba(17, 36, 40, 0.055) 1px, transparent 1px); background-size: 100% 100%, 100% 100%, 28px 28px;"
        x-data="qrisPaymentPage({
            orderId: @js($midtransOrderId),
            totalAmount: @js($totalAmount),
            paymentStatus: @js($paymentStatus),
            expiryIso: @js($expiryIso),
            statusApiUrl: @js(route('midtrans.status', ['orderId' => $midtransOrderId])),
            receiptUrl: @js(route('payment.show', ['orderId' => $midtransOrderId])),
            cancelUrl: @js(route('customer.orders.cancel', ['orderId' => $midtransOrderId])),
        })"
    >
        {{-- Single Top Navigation Header with Existing Brand Logo & 4-Step Stepper --}}
        <header class="border-b border-[#ECEAE6] bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
                {{-- Existing Yudindo Logo --}}
                <a href="{{ route('home') }}" class="group flex shrink-0 items-center" aria-label="Yudindo Elektrik — Beranda">
                    <img
                        src="{{ asset('images/yudindo-logo.png') }}"
                        alt="Yudindo Elektrik"
                        width="480"
                        height="156"
                        class="h-9 w-auto object-contain transition-transform duration-300 group-hover:-translate-y-0.5"
                        loading="eager"
                        decoding="async"
                    />
                </a>

                {{-- Inline 4-Step Checkout Stepper --}}
                <nav aria-label="Tahap Pembayaran" class="hidden items-center gap-2 text-xs lg:flex">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-[#0E8A80]">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#E3F5F2] text-[10px] font-bold">✓</span>
                        <span>Keranjang</span>
                    </span>
                    <span class="h-px w-5 bg-[#CFE4E0]"></span>
                    <span class="inline-flex items-center gap-1.5 font-semibold text-[#0E8A80]">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#E3F5F2] text-[10px] font-bold">✓</span>
                        <span>Pengiriman</span>
                    </span>
                    <span class="h-px w-5 bg-[#CFE4E0]"></span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#0B1E22] px-3.5 py-1.5 font-bold text-white shadow-xs">
                        <span class="flex h-4 w-4 items-center justify-center rounded-full bg-white/15 text-[10px]">3</span>
                        <span>{{ $stepLabel }}</span>
                    </span>
                    <span class="h-px w-5 bg-[#E7E5E0]"></span>
                    <span class="inline-flex items-center gap-1.5 font-medium text-[#8C8781]">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#ECEAE6] text-[10px] font-bold text-[#6B6763]">4</span>
                        <span>Orderan Selesai</span>
                    </span>
                </nav>

                {{-- Right Security Indicator --}}
                <div class="inline-flex items-center gap-1.5 text-xs font-medium text-[#4D6367]">
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 text-[#0E8A80]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                    <span>Transaksi Terenkripsi</span>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
            {{-- Page Title Row + Order ID Pill --}}
            <div class="mb-7 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-[#0E1F22] sm:text-3xl">
                        Selesaikan Pembayaran
                        <span class="font-serif italic font-normal text-[#0E8A80]">{{ $headlineAccent }}</span>
                    </h1>
                </div>

                {{-- Floating Order ID Pill --}}
                <button
                    type="button"
                    @click="copyText(@js($midtransOrderId), 'Order ID berhasil disalin.')"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-[#DDE8E6] bg-white px-4 py-2 text-xs shadow-xs transition-colors hover:border-[#0E8A80]"
                    title="Salin Order ID"
                >
                    <span class="text-[#6B7E82]">Order ID:</span>
                    <span class="font-mono font-bold text-[#0E1F22]">{{ $midtransOrderId }}</span>
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 text-[#0E8A80]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                    </svg>
                </button>
            </div>

            {{-- Terminal Status Alert --}}
            @if ($isTerminal)
                <div class="mb-6 flex flex-col items-start justify-between gap-4 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-bold text-rose-900">Transaksi {{ $paymentStatus === 'expired' ? 'Kedaluwarsa' : 'Dibatalkan' }}</p>
                        <p class="text-xs text-rose-700">Kode QRIS ini sudah tidak aktif. Silakan buat pesanan baru untuk melanjutkan.</p>
                    </div>
                    <a href="{{ route('shop.index') }}" class="rounded-xl bg-[#0B1E22] px-4 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#0E8A80]">
                        Belanja Lagi
                    </a>
                </div>
            @endif

            {{-- Live Feedback Toast --}}
            <div
                x-cloak
                x-show="feedbackMessage"
                x-transition
                class="mb-6 flex items-center justify-between rounded-2xl border px-4 py-3 text-xs font-semibold"
                :class="feedbackType === 'error'
                    ? 'border-rose-200 bg-rose-50 text-rose-700'
                    : (feedbackType === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-[#0E8A80]/25 bg-white text-[#0E8A80]')"
            >
                <span x-text="feedbackMessage"></span>
                <button type="button" @click="feedbackMessage = ''" class="cursor-pointer opacity-70 hover:opacity-100">✕</button>
            </div>

            {{-- 2-Column Main Layout (Cardless Clean Editorial Split) --}}
            <div class="grid gap-10 border-t border-[#ECEAE6] pt-8 lg:grid-cols-12 lg:items-stretch lg:gap-0">
                {{-- LEFT COLUMN: Large QRIS / VA Section (Cardless) --}}
                <div class="flex flex-col lg:col-span-7 lg:border-r lg:border-[#ECEAE6] lg:pr-10">
                    <section class="flex h-full flex-col justify-between">
                        <div>
                        {{-- Card Header: Merchant + Countdown Pill --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-5">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center rounded-lg bg-[#0B1E22] px-2.5 py-1.5 text-[11px] font-black tracking-wider text-white">
                                    {{ $methodBadge }}
                                </span>
                                <div>
                                    <p class="text-sm font-extrabold text-[#0E1F22]">Yudindo Elektrik</p>
                                    <p class="text-[11px] text-[#6B7E82]">{{ $acquirerLabel }}</p>
                                </div>
                            </div>

                            <div
                                class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-xs font-semibold"
                                :class="isExpired ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-[#F7DFB0] bg-[#FFF8EA] text-[#9A5B09]'"
                            >
                                <span x-text="isExpired ? 'Kedaluwarsa' : 'Bayar dalam'">Bayar dalam</span>
                                <span x-show="!isExpired" class="font-mono font-extrabold tabular-nums text-[#0E1F22]" x-text="countdownText">15:00</span>
                            </div>
                        </div>

                        {{-- Soft Tinted Container: Pure Core API QRIS / VA / Mandiri Bill --}}
                        <div class="flex flex-col items-center justify-center rounded-2xl border border-[#EAF0EF] bg-[#F5F8F8] px-5 py-8 sm:py-10">
                            @if ($coreMode === 'qris' && $qrCodeUrl !== '')
                                <div class="relative rounded-3xl bg-white p-5 shadow-[0_16px_40px_-18px_rgba(11,30,34,0.22)] ring-1 ring-[#E3ECEA]">
                                    <span class="pointer-events-none absolute left-3.5 top-3.5 h-5 w-5 rounded-tl-lg border-l-2 border-t-2 border-[#0E8A80]"></span>
                                    <span class="pointer-events-none absolute right-3.5 top-3.5 h-5 w-5 rounded-tr-lg border-r-2 border-t-2 border-[#0E8A80]"></span>
                                    <span class="pointer-events-none absolute bottom-3.5 left-3.5 h-5 w-5 rounded-bl-lg border-b-2 border-l-2 border-[#0E8A80]"></span>
                                    <span class="pointer-events-none absolute bottom-3.5 right-3.5 h-5 w-5 rounded-br-lg border-b-2 border-r-2 border-[#0E8A80]"></span>

                                    <img
                                        src="{{ $qrCodeUrl }}"
                                        alt="Kode QRIS Pembayaran Yudindo Elektrik {{ $midtransOrderId }}"
                                        class="h-64 w-64 rounded-xl bg-white object-contain sm:h-76 sm:w-76"
                                        :class="isExpired ? 'opacity-25 grayscale' : ''"
                                    >
                                </div>

                                <p class="mt-5 text-center text-xs font-medium text-[#6B7E82]">
                                    Pindai dengan aplikasi pembayaran favorit Anda
                                </p>

                                <div class="mt-3 flex flex-wrap items-center justify-center gap-1.5">
                                    @foreach (['GoPay', 'OVO', 'DANA', 'ShopeePay', 'BCA Mobile', "Livin'"] as $wallet)
                                        <span class="rounded-lg border border-[#E3ECEA] bg-white px-2.5 py-1 text-[10px] font-bold text-[#4D6367] shadow-2xs">
                                            {{ $wallet }}
                                        </span>
                                    @endforeach
                                </div>
                            @elseif ($coreMode === 'va' && $vaNumber !== '')
                                <div class="w-full max-w-md rounded-3xl bg-white p-6 text-center shadow-[0_16px_40px_-18px_rgba(11,30,34,0.18)] ring-1 ring-[#E3ECEA]">
                                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#6B7E82]">
                                        Nomor Virtual Account {{ $bankCode }}
                                    </p>
                                    <p class="mt-3 break-all font-mono text-2xl font-extrabold tracking-wider text-[#0E1F22] sm:text-3xl">
                                        {{ $vaNumber }}
                                    </p>
                                    <button
                                        type="button"
                                        @click="copyText(@js($vaNumber), 'Nomor Virtual Account berhasil disalin.')"
                                        class="mt-5 inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#0E8A80]/30 bg-[#E3F5F2] px-4 py-2 text-xs font-bold text-[#0E8A80] transition-colors hover:bg-[#0E8A80] hover:text-white"
                                    >
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />
                                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                                        </svg>
                                        <span>Salin Nomor VA</span>
                                    </button>
                                </div>
                            @elseif ($coreMode === 'echannel' && $billKey !== '')
                                <div class="w-full max-w-md space-y-4 rounded-3xl bg-white p-6 shadow-[0_16px_40px_-18px_rgba(11,30,34,0.18)] ring-1 ring-[#E3ECEA]">
                                    <div class="flex items-center justify-between gap-3 rounded-2xl bg-[#F5F8F8] px-4 py-3">
                                        <div>
                                            <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#6B7E82]">Kode Perusahaan (Biller Code)</p>
                                            <p class="mt-1 font-mono text-xl font-extrabold text-[#0E1F22]">{{ $billerCode }}</p>
                                        </div>
                                        <button
                                            type="button"
                                            @click="copyText(@js($billerCode), 'Kode Perusahaan berhasil disalin.')"
                                            class="cursor-pointer rounded-lg border border-[#DCE6E4] bg-white px-3 py-1.5 text-[11px] font-bold text-[#0E1F22] hover:border-[#0E8A80] hover:text-[#0E8A80]"
                                        >
                                            Salin
                                        </button>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 rounded-2xl bg-[#F5F8F8] px-4 py-3">
                                        <div>
                                            <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#6B7E82]">Kode Pembayaran (Bill Key)</p>
                                            <p class="mt-1 font-mono text-xl font-extrabold text-[#0E1F22]">{{ $billKey }}</p>
                                        </div>
                                        <button
                                            type="button"
                                            @click="copyText(@js($billKey), 'Kode Pembayaran berhasil disalin.')"
                                            class="cursor-pointer rounded-lg border border-[#DCE6E4] bg-white px-3 py-1.5 text-[11px] font-bold text-[#0E1F22] hover:border-[#0E8A80] hover:text-[#0E8A80]"
                                        >
                                            Salin
                                        </button>
                                    </div>
                                </div>
                            @else
                                <div class="py-10 text-center">
                                    <p class="text-sm font-bold text-[#0E1F22]">Data pembayaran Core API tidak tersedia</p>
                                </div>
                            @endif
                        </div>

                        <div>
                        {{-- Separated Action Buttons Below Payment Box --}}
                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            @if ($coreMode === 'qris' && $qrCodeUrl !== '')
                                <a
                                    href="{{ route('payment.qris.download', ['orderId' => $midtransOrderId]) }}"
                                    class="flex items-center justify-center gap-2 rounded-xl border border-[#DCE6E4] bg-[#F9FBFB] px-5 py-3 text-xs font-bold text-[#0E1F22] transition-colors hover:border-[#0E1F22] hover:bg-white"
                                >
                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                        <polyline points="7 10 12 15 17 10" />
                                        <line x1="12" y1="15" x2="12" y2="3" />
                                    </svg>
                                    <span>Unduh Kode QRIS</span>
                                </a>
                            @elseif ($coreMode === 'va' && $vaNumber !== '')
                                <button
                                    type="button"
                                    @click="copyText(@js($vaNumber), 'Nomor Virtual Account berhasil disalin.')"
                                    class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#DCE6E4] bg-[#F9FBFB] px-5 py-3 text-xs font-bold text-[#0E1F22] transition-colors hover:border-[#0E1F22] hover:bg-white"
                                >
                                    <span>Salin Nomor VA</span>
                                </button>
                            @else
                                <a
                                    href="{{ route('payment.show', ['orderId' => $midtransOrderId]) }}"
                                    class="flex items-center justify-center gap-2 rounded-xl border border-[#DCE6E4] bg-[#F9FBFB] px-5 py-3 text-xs font-bold text-[#0E1F22] transition-colors hover:border-[#0E1F22] hover:bg-white"
                                >
                                    <span>Lihat Halaman Struk</span>
                                </a>
                            @endif

                            <button
                                type="button"
                                @click="checkStatus(true)"
                                :disabled="checkingStatus"
                                class="flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#0B1E22] px-5 py-3 text-xs font-bold text-white transition-colors hover:bg-[#0E8A80] disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    class="h-4 w-4"
                                    :class="checkingStatus ? 'animate-spin' : ''"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="M21 12a9 9 0 1 1-6.219-8.56" />
                                </svg>
                                <span x-text="checkingStatus ? 'Memeriksa...' : 'Cek Status Pembayaran'">Cek Status Pembayaran</span>
                            </button>
                        </div>

                        {{-- How To Pay: Always expanded on Desktop (lg+), Collapsible Accordion on Mobile/Responsive --}}
                        <div class="mt-4 overflow-hidden rounded-2xl border border-[#E3ECEA] bg-[#F9FBFB]">
                            <button
                                type="button"
                                @click="if (window.innerWidth < 1024) { guideOpen = !guideOpen; }"
                                :aria-expanded="guideOpen.toString()"
                                class="flex w-full cursor-pointer items-center justify-between gap-3 px-4 py-3.5 text-left text-xs font-bold text-[#0E1F22] transition-colors hover:bg-[#F1F6F5] lg:cursor-default lg:hover:bg-transparent"
                            >
                                <span class="inline-flex items-center gap-2.5">
                                    <span class="flex h-5 w-5 items-center justify-center rounded-full border border-[#0E8A80]/30 bg-[#E3F5F2] text-[11px] font-extrabold text-[#0E8A80]">?</span>
                                    <span>
                                        @if ($coreMode === 'qris')
                                            Cara Membayar dengan QRIS
                                        @elseif ($coreMode === 'echannel')
                                            Cara Membayar dengan Mandiri Bill
                                        @else
                                            Cara Membayar dengan Virtual Account {{ $bankCode }}
                                        @endif
                                    </span>
                                </span>
                                <svg
                                    viewBox="0 0 24 24"
                                    class="h-4 w-4 text-[#6B7E82] transition-transform duration-200 lg:hidden"
                                    :class="guideOpen ? 'rotate-180' : ''"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <polyline points="6 9 12 15 18 9" />
                                </svg>
                            </button>

                            <div
                                :class="guideOpen ? 'block' : 'hidden lg:block'"
                                class="border-t border-[#E3ECEA] bg-white px-5 py-4"
                            >
                                @if ($coreMode === 'qris')
                                    <ol class="space-y-2.5 text-xs leading-relaxed text-[#4D6367]">
                                        <li class="flex gap-2.5">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E3F5F2] text-[11px] font-bold text-[#0E8A80]">1</span>
                                            <span>Buka aplikasi <strong>GoPay, OVO, DANA, ShopeePay</strong>, atau <strong>Mobile Banking</strong> Anda.</span>
                                        </li>
                                        <li class="flex gap-2.5">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E3F5F2] text-[11px] font-bold text-[#0E8A80]">2</span>
                                            <span>Pilih menu <strong>Scan / Bayar QRIS</strong>, lalu arahkan kamera ke kode QR di atas (atau klik <strong>Unduh Kode QRIS</strong> dan upload dari galeri).</span>
                                        </li>
                                        <li class="flex gap-2.5">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E3F5F2] text-[11px] font-bold text-[#0E8A80]">3</span>
                                            <span>Periksa nama merchant <strong>Yudindo Elektrik</strong> dan nominal <strong>Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong>, lalu konfirmasi dengan PIN Anda.</span>
                                        </li>
                                        <li class="flex gap-2.5">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E3F5F2] text-[11px] font-bold text-[#0E8A80]">4</span>
                                            <span>Status pesanan otomatis berubah menjadi <strong>Lunas</strong> dalam beberapa detik setelah pembayaran berhasil.</span>
                                        </li>
                                    </ol>
                                @elseif ($coreMode === 'echannel')
                                    <ol class="space-y-2.5 text-xs leading-relaxed text-[#4D6367]">
                                        <li class="flex gap-2.5">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E3F5F2] text-[11px] font-bold text-[#0E8A80]">1</span>
                                            <span>Buka aplikasi <strong>Livin' by Mandiri</strong> atau ATM Mandiri, lalu pilih menu <strong>Bayar → Multipayment</strong>.</span>
                                        </li>
                                        <li class="flex gap-2.5">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E3F5F2] text-[11px] font-bold text-[#0E8A80]">2</span>
                                            <span>Masukkan <strong>Kode Perusahaan</strong> <code>{{ $billerCode }}</code> dan <strong>Kode Pembayaran</strong> <code>{{ $billKey }}</code>.</span>
                                        </li>
                                        <li class="flex gap-2.5">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E3F5F2] text-[11px] font-bold text-[#0E8A80]">3</span>
                                            <span>Pastikan total tagihan <strong>Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong> sesuai, lalu selesaikan pembayaran.</span>
                                        </li>
                                    </ol>
                                @else
                                    <ol class="space-y-2.5 text-xs leading-relaxed text-[#4D6367]">
                                        <li class="flex gap-2.5">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E3F5F2] text-[11px] font-bold text-[#0E8A80]">1</span>
                                            <span>Buka aplikasi <strong>Mobile Banking / Internet Banking / ATM {{ $bankCode }}</strong> Anda.</span>
                                        </li>
                                        <li class="flex gap-2.5">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E3F5F2] text-[11px] font-bold text-[#0E8A80]">2</span>
                                            <span>Pilih menu <strong>Transfer → Virtual Account</strong>, lalu tempel nomor VA <code>{{ $vaNumber }}</code>.</span>
                                        </li>
                                        <li class="flex gap-2.5">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E3F5F2] text-[11px] font-bold text-[#0E8A80]">3</span>
                                            <span>Pastikan nominal <strong>Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong> sudah sesuai, lalu konfirmasi dengan PIN Anda.</span>
                                        </li>
                                    </ol>
                                @endif
                            </div>
                        </div>
                        </div>
                    </section>
                </div>

                {{-- RIGHT COLUMN: Total Pembayaran + Cardless Ringkasan & Bantuan --}}
                <aside class="flex h-full flex-col gap-6 lg:col-span-5 lg:pl-10">
                    {{-- 1. Dark Total Pembayaran Banner --}}
                    <div class="shrink-0 rounded-2xl bg-[#0B1E22] p-6 text-white">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-[10px] font-bold tracking-[0.14em] text-[#8DA6AA] uppercase">Total Pembayaran</span>
                            <span
                                class="inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-semibold"
                                :class="statusPillClass"
                            >
                                <span x-text="statusLabel">Menunggu Pembayaran</span>
                            </span>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                            <p class="text-3xl font-extrabold tracking-tight tabular-nums text-white">
                                Rp {{ number_format($totalAmount, 0, ',', '.') }}
                            </p>

                            <button
                                type="button"
                                @click="copyText(@js((string) $totalAmount), 'Nominal pembayaran berhasil disalin.')"
                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white transition-colors hover:bg-white/20"
                            >
                                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                                </svg>
                                <span>Salin Nominal</span>
                            </button>
                        </div>
                    </div>

                    {{-- 2. Ringkasan Pesanan Section (Minimalist Large Items + Easy Wheel Scroll) --}}
                    <div class="flex-1 border-t border-[#ECEAE6] pt-6">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-base font-extrabold text-[#0E1F22]">Ringkasan Pesanan</h2>
                            <span class="font-mono text-xs font-semibold text-[#6B7E82]">{{ $orderCode }}</span>
                        </div>

                        {{-- Item List (Larger & Wheel-Scrollable) --}}
                        <div
                            data-lenis-prevent
                            @wheel.stop
                            @touchmove.stop
                            class="mt-4 max-h-[340px] divide-y divide-[#F0EFEA] overflow-y-auto overscroll-contain pr-2"
                        >
                            @forelse ($items as $item)
                                <div class="flex items-center justify-between gap-4 py-4 first:pt-1 last:pb-1">
                                    <div class="flex min-w-0 items-center gap-4">
                                        <span class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-[#ECEAE6] bg-[#FAF9F7] text-[#0E8A80]">
                                            @if (! empty($item['image']))
                                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] ?? 'Produk' }}" class="h-full w-full object-cover" loading="lazy">
                                            @else
                                                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M9 18h6" />
                                                    <path d="M10 22h4" />
                                                    <path d="M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2Z" />
                                                </svg>
                                            @endif
                                        </span>
                                        <div class="min-w-0">
                                            <p class="line-clamp-2 text-sm font-bold leading-snug text-[#0E1F22]">{{ $item['name'] ?? 'Produk Yudindo' }}</p>
                                            <p class="mt-1 text-xs text-[#6B7E82]">
                                                Qty: {{ (int) ($item['qty'] ?? 1) }}
                                                @if (! empty($item['sku']))
                                                    &bull; {{ $item['sku'] }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <p class="shrink-0 text-sm font-extrabold tabular-nums text-[#0E1F22]">
                                        Rp {{ number_format(((int) ($item['price'] ?? 0)) * ((int) ($item['qty'] ?? 1)), 0, ',', '.') }}
                                    </p>
                                </div>
                            @empty
                                <p class="py-2 text-sm font-semibold text-[#0E1F22]">{{ $order['product'] ?? 'Pesanan Yudindo Elektrik' }}</p>
                            @endforelse
                        </div>

                        {{-- Customer Info Rows --}}
                        <div class="mt-5 space-y-2.5 border-t border-[#EDF2F1] pt-4 text-xs">
                            <div class="flex justify-between gap-4">
                                <span class="text-[#6B7E82]">Pemesan</span>
                                <span class="text-right font-bold text-[#0E1F22]">{{ $order['customer'] ?? '-' }}</span>
                            </div>
                            @if (! empty($order['customer_email']))
                                <div class="flex justify-between gap-4">
                                    <span class="text-[#6B7E82]">Email</span>
                                    <span class="text-right font-medium text-[#0E1F22]">{{ $order['customer_email'] }}</span>
                                </div>
                            @endif
                            @if (! empty($order['shipping_address']))
                                <div class="flex justify-between gap-4">
                                    <span class="shrink-0 text-[#6B7E82]">Alamat</span>
                                    <span class="text-right font-medium text-[#0E1F22]">{{ $order['shipping_address'] }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- Order History + Cancel Actions --}}
                        <div class="mt-5 space-y-2.5">
                            @if ($customerLoggedIn)
                                <a
                                    href="{{ route('customer.orders.index') }}"
                                    class="flex w-full items-center justify-center rounded-xl border border-[#E3ECEA] bg-[#F7FAFA] px-4 py-2.5 text-xs font-bold text-[#0E1F22] transition-colors hover:border-[#0E1F22] hover:bg-white"
                                >
                                    Lihat Riwayat Pesanan Saya
                                </a>
                            @endif

                            @if ($customerLoggedIn && ! $isTerminal)
                                <button
                                    type="button"
                                    @click="cancelOrder()"
                                    :disabled="cancelling"
                                    class="flex w-full cursor-pointer items-center justify-center rounded-xl py-2 text-xs font-bold text-rose-600 transition-colors hover:bg-rose-50 disabled:opacity-50"
                                >
                                    <span x-text="cancelling ? 'Membatalkan Pesanan...' : 'Batalkan Pesanan'">Batalkan Pesanan</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- 3. Butuh Bantuan Pembayaran Section (Cardless) --}}
                    <div class="border-t border-[#ECEAE6] pt-5">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#E3F5F2] text-[#0E8A80]">
                                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 18v-6a9 9 0 0 1 18 0v6" />
                                    <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z" />
                                    <path d="M3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3Z" />
                                </svg>
                            </span>
                            <p class="text-xs font-extrabold text-[#0E1F22]">Butuh Bantuan Pembayaran?</p>
                        </div>
                        <p class="mt-2 text-[11px] leading-relaxed text-[#6B7E82]">
                            Jika saldo sudah terpotong namun status belum berubah, hubungi tim kami via WhatsApp dengan menyertakan Order ID.
                        </p>
                        <a
                            href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Halo Yudindo Elektrik, saya butuh bantuan pembayaran QRIS untuk Order ID: '.$midtransOrderId) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-[#0E8A80] hover:underline"
                        >
                            <span>Hubungi WhatsApp ({{ $whatsappDisplay }})</span>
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
    const registerQrisPaymentPage = () => {
        Alpine.data('qrisPaymentPage', (config) => ({
            config,
            paymentStatus: config.paymentStatus || 'pending',
            guideOpen: false,
            countdownText: '15:00',
            isExpired: false,
            checkingStatus: false,
            cancelling: false,
            feedbackMessage: '',
            feedbackType: 'info',
            embedError: '',
            countdownTimer: null,
            pollTimer: null,

            init() {
                this.updateCountdown();

                if (this.paymentStatus === 'pending') {
                    this.countdownTimer = window.setInterval(() => this.updateCountdown(), 1000);
                    this.pollTimer = window.setInterval(() => this.checkStatus(false), 5000);
                }
            },

            get statusLabel() {
                const map = {
                    pending: 'Menunggu Pembayaran',
                    paid: 'Lunas',
                    expired: 'Kedaluwarsa',
                    cancelled: 'Dibatalkan',
                    failed: 'Gagal',
                    refunded: 'Dikembalikan',
                };
                return map[this.paymentStatus] || 'Menunggu Pembayaran';
            },

            get statusPillClass() {
                if (this.paymentStatus === 'paid') {
                    return 'border-emerald-400/30 bg-emerald-500/15 text-emerald-300';
                }
                if (['expired', 'cancelled', 'failed', 'refunded'].includes(this.paymentStatus)) {
                    return 'border-rose-400/30 bg-rose-500/15 text-rose-300';
                }
                return 'border-amber-400/30 bg-amber-400/10 text-amber-300';
            },

            get statusDotClass() {
                if (this.paymentStatus === 'paid') {
                    return 'bg-emerald-400';
                }
                if (['expired', 'cancelled', 'failed', 'refunded'].includes(this.paymentStatus)) {
                    return 'bg-rose-400';
                }
                return 'bg-amber-400';
            },

            updateCountdown() {
                const target = Date.parse(this.config.expiryIso);
                if (Number.isNaN(target)) {
                    this.countdownText = '15:00';
                    return;
                }

                const diffSeconds = Math.floor((target - Date.now()) / 1000);
                if (diffSeconds <= 0) {
                    this.countdownText = '00:00';
                    this.isExpired = true;
                    if (this.countdownTimer) {
                        window.clearInterval(this.countdownTimer);
                    }
                    return;
                }

                const hours = Math.floor(diffSeconds / 3600);
                const mins = Math.floor((diffSeconds % 3600) / 60);
                const secs = diffSeconds % 60;
                const pad = (n) => String(n).padStart(2, '0');

                this.countdownText = hours > 0
                    ? `${pad(hours)}:${pad(mins)}:${pad(secs)}`
                    : `${pad(mins)}:${pad(secs)}`;
            },

            async copyText(value, message) {
                try {
                    await navigator.clipboard.writeText(String(value));
                    this.feedbackType = 'success';
                    this.feedbackMessage = message;
                } catch {
                    this.feedbackType = 'info';
                    this.feedbackMessage = String(value);
                }
            },

            async checkStatus(showFeedback = false) {
                if (this.checkingStatus) {
                    return;
                }

                this.checkingStatus = true;

                try {
                    const response = await fetch(this.config.statusApiUrl, {
                        headers: { 'Accept': 'application/json' },
                    });

                    const data = await response.json().catch(() => ({}));
                    const nextStatus = data?.order?.payment_status;

                    if (nextStatus) {
                        this.paymentStatus = nextStatus;
                    }

                    if (nextStatus === 'paid') {
                        if (this.pollTimer) {
                            window.clearInterval(this.pollTimer);
                        }
                        if (this.countdownTimer) {
                            window.clearInterval(this.countdownTimer);
                        }
                        window.location.href = this.config.receiptUrl;
                        return;
                    }

                    if (['expired', 'cancelled', 'failed'].includes(nextStatus)) {
                        if (this.pollTimer) {
                            window.clearInterval(this.pollTimer);
                        }
                        this.isExpired = true;
                        if (showFeedback) {
                            this.feedbackType = 'error';
                            this.feedbackMessage = 'Transaksi sudah kedaluwarsa atau dibatalkan.';
                        }
                        return;
                    }

                    if (showFeedback) {
                        this.feedbackType = 'info';
                        this.feedbackMessage = 'Pembayaran belum terkonfirmasi. Silakan scan QRIS lalu cek kembali beberapa detik lagi.';
                    }
                } catch {
                    if (showFeedback) {
                        this.feedbackType = 'error';
                        this.feedbackMessage = 'Gagal memeriksa status pembayaran. Coba lagi sebentar lagi.';
                    }
                } finally {
                    this.checkingStatus = false;
                }
            },

            async cancelOrder() {
                if (this.cancelling) {
                    return;
                }

                if (! window.confirm('Batalkan pesanan QRIS ini?')) {
                    return;
                }

                this.cancelling = true;

                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
                    const response = await fetch(this.config.cancelUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                    });

                    const data = await response.json().catch(() => ({}));
                    if (! response.ok) {
                        this.feedbackType = 'error';
                        this.feedbackMessage = data.message || 'Gagal membatalkan pesanan.';
                        return;
                    }

                    this.paymentStatus = 'cancelled';
                    this.isExpired = true;
                    if (this.pollTimer) {
                        window.clearInterval(this.pollTimer);
                    }
                    window.location.href = this.config.receiptUrl;
                } catch {
                    this.feedbackType = 'error';
                    this.feedbackMessage = 'Koneksi bermasalah saat membatalkan pesanan.';
                } finally {
                    this.cancelling = false;
                }
            },
        }));
    };

    if (window.Alpine && typeof window.Alpine.data === 'function') {
        registerQrisPaymentPage();
    } else {
        document.addEventListener('alpine:init', registerQrisPaymentPage);
    }
</script>
@endpush
