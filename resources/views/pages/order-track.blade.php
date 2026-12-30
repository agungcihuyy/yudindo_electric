@extends('layouts.app')

@section('title', 'Lacak Pesanan — Yudindo Elektrik')
@section('meta_description', 'Lacak status pesanan dan pembayaran Yudindo Elektrik tanpa perlu login cukup menggunakan Order ID dan email atau nomor HP.')

@php
    $paymentStatus = (string) ($order['payment_status'] ?? 'pending');
    $orderStatus = (string) ($order['status'] ?? 'Diproses');
    $midtransOrderId = (string) ($order['midtrans_order_id'] ?? '');
    $orderCode = (string) ($order['id'] ?? $midtransOrderId);
    $invoiceKey = $midtransOrderId !== '' ? $midtransOrderId : ltrim($orderCode, '#');
    $isPaid = (bool) ($invoiceEligible ?? ($paymentStatus === 'paid'));
    $isCancelled = in_array($paymentStatus, ['cancelled', 'expired', 'failed', 'refunded'], true) || in_array($orderStatus, ['Dibatalkan', 'Ditolak'], true);
    $isShipped = in_array($orderStatus, ['Dikirim', 'Selesai'], true);
    $isDone = $orderStatus === 'Selesai';
    $items = is_array($order['items'] ?? null) ? $order['items'] : [];
    $totalAmount = (int) ($order['total'] ?? 0);
    $shippingCost = (int) ($order['shipping_cost'] ?? 0);
    $discountAmount = (int) ($order['discount_amount'] ?? 0);
    $subtotal = max(0, $totalAmount + $discountAmount - $shippingCost);
@endphp

@section('content')
    <div class="yudindo-dot-canvas min-h-screen bg-[#F8F8F6] pb-24 pt-28 text-[#112428] transition-colors duration-300 dark:bg-[#0B1215] dark:text-[#F4F4F1] sm:pt-32">
        <div class="mx-auto max-w-4xl px-5 sm:px-8">
            {{-- Header --}}
            <header class="border-b border-[#112428]/12 pb-7 dark:border-white/12">
                <p class="font-mono text-[11px] font-bold uppercase tracking-[0.2em] text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('Lacak Pesanan Publik', 'Public Order Tracker')">
                    Lacak Pesanan Publik
                </p>
                <h1 class="mt-2 font-heading text-3xl font-extrabold tracking-[-0.025em] text-[#112428] dark:text-[#F4F4F1] sm:text-4xl">
                    <span x-text="$store.prefs.pick('Cek status pesanan ', 'Check your order status ')">Cek status pesanan </span>
                    <span class="font-serif font-normal italic text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('tanpa login.', 'without signing in.')">tanpa login.</span>
                </h1>
                <p class="mt-2.5 max-w-2xl text-sm leading-relaxed text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.pick('Masukkan Order ID dan email atau minimal 4 digit terakhir nomor HP yang Anda gunakan saat checkout untuk melihat progres pengiriman dan mencetak invoice.', 'Enter your Order ID and email or at least the last 4 digits of the phone number used at checkout to inspect order progress and print your invoice.')">
                    Masukkan Order ID dan email atau minimal 4 digit terakhir nomor HP yang Anda gunakan saat checkout untuk melihat progres pengiriman dan mencetak invoice.
                </p>
            </header>

            {{-- Lookup Form --}}
            <form
                method="POST"
                action="{{ route('orders.track.search') }}"
                class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-end"
            >
                @csrf

                <div class="sm:col-span-5">
                    <label for="track-order-id" class="block text-xs font-bold text-[#112428] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Order ID / Kode Pesanan', 'Order ID / Order Code')">
                        Order ID / Kode Pesanan
                    </label>
                    <input
                        id="track-order-id"
                        name="order_id"
                        type="text"
                        required
                        value="{{ old('order_id', $orderIdInput) }}"
                        placeholder="YUD-2026... / #WA-..."
                        class="mt-1.5 w-full rounded-xl border border-[#112428]/18 bg-white px-4 py-3 font-mono text-xs font-semibold text-[#112428] placeholder:font-sans placeholder:font-normal placeholder:text-[#8A9A9E] focus:border-[#0E8A80] focus:outline-none focus:ring-2 focus:ring-[#0E8A80]/20 dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-slate-500 dark:focus:border-[#2DD4BF]"
                    >
                    @error('order_id')
                        <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-5">
                    <label for="track-contact" class="block text-xs font-bold text-[#112428] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Email atau Nomor HP (min. 4 digit terakhir)', 'Email or Phone Number (min. last 4 digits)')">
                        Email atau Nomor HP (min. 4 digit terakhir)
                    </label>
                    <input
                        id="track-contact"
                        name="contact"
                        type="text"
                        required
                        value="{{ old('contact', $contactInput) }}"
                        placeholder="nama@email.com / 0812..."
                        class="mt-1.5 w-full rounded-xl border border-[#112428]/18 bg-white px-4 py-3 text-xs font-medium text-[#112428] placeholder:text-[#8A9A9E] focus:border-[#0E8A80] focus:outline-none focus:ring-2 focus:ring-[#0E8A80]/20 dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:placeholder:text-slate-500 dark:focus:border-[#2DD4BF]"
                    >
                    @error('contact')
                        <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <button
                        type="submit"
                        class="flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-[#112428] px-5 py-3 text-xs font-bold text-white transition-colors hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6]"
                    >
                        <span x-text="$store.prefs.pick('Lacak', 'Track')">Lacak</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>
            </form>

            {{-- Not Found / Mismatch Alert --}}
            @if (! empty($errorMessage))
                <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50/90 px-4 py-3.5 text-xs font-medium text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-300" role="alert">
                    {{ $errorMessage }}
                </div>
            @endif

            {{-- Matched Order Result --}}
            @if (is_array($order))
                <section class="mt-10 border-t border-[#112428]/12 pt-8 dark:border-white/12">
                    {{-- Top Total Pembayaran Banner (Harga paling atas, lalu status & progres) --}}
                    <div class="mb-6 rounded-2xl bg-[#0B1E22] p-6 text-white dark:border dark:border-white/10 dark:bg-[#131E24]">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8DA6AA]" x-text="$store.prefs.pick('Total Pembayaran', 'Total Payment')">Total Pembayaran</span>
                            <span class="inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-semibold {{ $isCancelled ? 'border-rose-400/35 bg-rose-500/15 text-rose-200' : ($isPaid ? 'border-emerald-400/35 bg-emerald-500/15 text-emerald-200' : 'border-amber-400/35 bg-amber-500/15 text-amber-200') }}">
                                {{ $orderStatus }}
                            </span>
                        </div>
                        <p class="mt-3 text-3xl font-extrabold tracking-tight tabular-nums text-white">
                            Rp {{ number_format($totalAmount, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('Pesanan Ditemukan', 'Order Found')">Pesanan Ditemukan</p>
                            <h2 class="mt-1 font-mono text-lg font-extrabold tracking-tight text-[#112428] dark:text-[#F4F4F1] sm:text-2xl">
                                {{ $midtransOrderId !== '' ? $midtransOrderId : $orderCode }}
                            </h2>
                            <p class="mt-1 text-xs text-[#5C6F73] dark:text-slate-400">
                                {{ $order['date'] ?? '-' }}@if (! empty($order['time'])) &bull; {{ $order['time'] }}@endif &bull; {{ $order['customer'] ?? 'Pelanggan Yudindo' }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full border px-3.5 py-1.5 text-xs font-bold {{ $isCancelled ? 'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/15 dark:text-rose-300' : ($isPaid ? 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/30 dark:bg-emerald-500/15 dark:text-emerald-300' : 'border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-500/30 dark:bg-amber-500/15 dark:text-amber-300') }}">
                                {{ $orderStatus }}
                            </span>
                        </div>
                    </div>

                    {{-- 4-Step Progress Timeline --}}
                    @php
                        $timeline = [
                            ['label_id' => 'Pesanan Dibuat', 'label_en' => 'Order Placed', 'active' => true],
                            ['label_id' => 'Pembayaran Terverifikasi', 'label_en' => 'Payment Verified', 'active' => ! $isCancelled && $isPaid],
                            ['label_id' => 'Dalam Pengiriman', 'label_en' => 'In Delivery', 'active' => ! $isCancelled && $isShipped],
                            ['label_id' => 'Pesanan Selesai', 'label_en' => 'Completed', 'active' => ! $isCancelled && $isDone],
                        ];
                    @endphp
                    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($timeline as $idx => $step)
                            <div>
                                <div class="h-1.5 w-full rounded-full {{ $isCancelled && $idx > 0 ? 'bg-rose-200 dark:bg-rose-500/20' : ($step['active'] ? 'bg-[#0E8A80] dark:bg-[#2DD4BF]' : 'bg-[#112428]/10 dark:bg-white/10') }}"></div>
                                <p class="mt-2 text-[11px] font-semibold {{ $step['active'] ? 'text-[#112428] dark:text-[#F4F4F1]' : 'text-[#8A9A9E] dark:text-slate-500' }}" x-text="$store.prefs.pick(@js($step['label_id']), @js($step['label_en']))">
                                    {{ $step['label_id'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    {{-- Shipping & Courier Info --}}
                    @if (! empty($order['shipping_courier']) || ! empty($order['tracking_number']) || ! empty($order['shipping_address']))
                        <div class="mt-6 grid grid-cols-1 gap-4 border-y border-dashed border-[#112428]/15 py-5 dark:border-white/12 sm:grid-cols-2">
                            <div>
                                <p class="font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.pick('Tujuan Pengiriman', 'Shipping Destination')">Tujuan Pengiriman</p>
                                <p class="mt-1 text-xs font-semibold leading-relaxed text-[#112428] dark:text-[#F4F4F1]">
                                    {{ $order['shipping_address'] ?: 'Ambil di Gerai Yudindo Elektrik, Pedungan, Denpasar Selatan' }}
                                </p>
                            </div>
                            <div>
                                <p class="font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.pick('Kurir & Nomor Resi', 'Courier & Tracking Number')">Kurir &amp; Nomor Resi</p>
                                <p class="mt-1 text-xs font-semibold text-[#112428] dark:text-[#F4F4F1]">
                                    {{ $order['shipping_courier'] ?: 'Pengiriman Yudindo Elektrik' }}
                                    @if (! empty($order['tracking_number']))
                                        &bull; <span class="font-mono text-[#0E8A80] dark:text-[#2DD4BF]">{{ $order['tracking_number'] }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endif

                    {{-- Order Items --}}
                    <div class="mt-6">
                        <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.pick('Daftar Produk', 'Order Items')">Daftar Produk</h3>
                        <div class="mt-3 divide-y divide-[#112428]/10 dark:divide-white/10">
                            @forelse ($items as $item)
                                <div class="flex items-center justify-between gap-4 py-3.5">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-[#112428] dark:text-[#F4F4F1]">{{ $item['name'] ?? 'Produk Yudindo' }}</p>
                                        <p class="mt-0.5 text-xs text-[#5C6F73] dark:text-slate-400">
                                            {{ (int) ($item['qty'] ?? 1) }} &times; Rp {{ number_format((int) ($item['price'] ?? 0), 0, ',', '.') }}
                                            @if (! empty($item['withInstallation']))
                                                &bull; + Instalasi Rapi
                                            @endif
                                        </p>
                                    </div>
                                    <span class="shrink-0 text-sm font-extrabold tabular-nums text-[#112428] dark:text-[#F4F4F1]">
                                        Rp {{ number_format(((int) ($item['price'] ?? 0)) * ((int) ($item['qty'] ?? 1)), 0, ',', '.') }}
                                    </span>
                                </div>
                            @empty
                                <div class="flex items-center justify-between gap-4 py-3.5">
                                    <p class="text-sm font-bold text-[#112428] dark:text-[#F4F4F1]">{{ $order['product'] ?? 'Pesanan Yudindo Elektrik' }}</p>
                                    <span class="text-sm font-extrabold tabular-nums">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                                </div>
                            @endforelse
                        </div>

                        <div class="mt-4 space-y-1.5 border-t border-[#112428]/12 pt-4 text-xs dark:border-white/12">
                            <div class="flex justify-between text-[#5C6F73] dark:text-slate-400">
                                <span x-text="$store.prefs.pick('Subtotal', 'Subtotal')">Subtotal</span>
                                <span class="font-semibold tabular-nums text-[#112428] dark:text-[#F4F4F1]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-[#5C6F73] dark:text-slate-400">
                                <span x-text="$store.prefs.pick('Ongkos Kirim', 'Shipping')">Ongkos Kirim</span>
                                <span class="font-semibold tabular-nums text-[#112428] dark:text-[#F4F4F1]">{{ $shippingCost > 0 ? 'Rp '.number_format($shippingCost, 0, ',', '.') : 'Gratis' }}</span>
                            </div>
                            @if ($discountAmount > 0)
                                <div class="flex justify-between text-[#0E8A80] dark:text-[#2DD4BF]">
                                    <span>Voucher ({{ $order['voucher_code'] ?? 'PROMO' }})</span>
                                    <span class="font-semibold tabular-nums">-Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between pt-2 text-base font-extrabold text-[#112428] dark:text-[#F4F4F1]">
                                <span>Total</span>
                                <span class="tabular-nums">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="mt-8 grid grid-cols-1 gap-2.5 sm:flex sm:flex-wrap sm:items-center sm:gap-3">
                        @if ($isPaid && ! $isCancelled)
                            <a
                                href="{{ route('orders.invoice', ['orderId' => $invoiceKey]) }}"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#112428] px-6 py-3 text-xs font-bold text-white transition-colors hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] sm:w-auto"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 6 2 18 2 18 9" />
                                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                    <rect width="12" height="8" x="6" y="14" />
                                </svg>
                                <span x-text="$store.prefs.pick('Cetak Invoice / Struk', 'Print Invoice / Receipt')">Cetak Invoice / Struk</span>
                            </a>
                        @endif

                        @if ($paymentStatus === 'pending' && $midtransOrderId !== '')
                            <a
                                href="{{ route('payment.show', ['orderId' => $midtransOrderId]) }}"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-[#0E8A80] px-5 py-3 text-xs font-bold text-[#0E8A80] transition-colors hover:bg-[#0E8A80] hover:text-white dark:border-[#2DD4BF] dark:text-[#2DD4BF] dark:hover:bg-[#0E8A80] dark:hover:text-white sm:w-auto"
                            >
                                <span x-text="$store.prefs.pick('Status & Lanjut Bayar', 'Status & Resume Payment')">Status &amp; Lanjut Bayar</span>
                            </a>
                        @endif

                        <a
                            href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Halo Yudindo Elektrik, saya ingin menanyakan progres pesanan '.($midtransOrderId !== '' ? $midtransOrderId : $orderCode).'.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex w-full items-center justify-center gap-1.5 rounded-full border border-[#112428]/18 px-5 py-3 text-xs font-semibold text-[#112428] transition-colors hover:border-[#0E8A80] hover:text-[#0E8A80] dark:border-white/15 dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF] sm:w-auto"
                        >
                            <span x-text="$store.prefs.pick('Bantuan WhatsApp', 'WhatsApp Support')">Bantuan WhatsApp</span>
                            <span aria-hidden="true">&nearr;</span>
                        </a>
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection
