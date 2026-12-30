<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        @php
            $midtransOrderId = (string) ($order['midtrans_order_id'] ?? '');
            $orderCode = (string) ($order['id'] ?? $midtransOrderId);
            $invoiceNumber = $midtransOrderId !== '' ? $midtransOrderId : $orderCode;
            $paymentStatus = (string) ($order['payment_status'] ?? 'pending');
            $orderStatus = (string) ($order['status'] ?? 'Diproses');
            $isPaid = $paymentStatus === 'paid' || in_array($orderStatus, ['Diproses', 'Dikirim', 'Selesai'], true);
            $isCancelled = in_array($paymentStatus, ['cancelled', 'expired', 'failed'], true) || $orderStatus === 'Dibatalkan';
            $items = is_array($order['items'] ?? null) ? $order['items'] : [];
            $totalAmount = (int) ($order['total'] ?? 0);
            $shippingCost = (int) ($order['shipping_cost'] ?? 0);
            $discountAmount = (int) ($order['discount_amount'] ?? 0);
            $subtotal = max(0, $totalAmount + $discountAmount - $shippingCost);
            $stampLabel = $isCancelled ? 'DIBATALKAN' : ($isPaid ? 'LUNAS' : 'MENUNGGU PEMBAYARAN');
            $stampClass = $isCancelled
                ? 'border-rose-600/40 bg-rose-50 text-rose-700'
                : ($isPaid
                    ? 'border-emerald-600/40 bg-emerald-50 text-emerald-700'
                    : 'border-amber-600/40 bg-amber-50 text-amber-700');
            $paymentLabel = ($order['payment_method'] ?? '') === 'midtrans'
                ? 'Midtrans Online ('.strtoupper((string) ($order['midtrans_payment_type'] ?? 'QRIS / VA')).')'
                : 'Konfirmasi WhatsApp / Gerai';
        @endphp
        <title>Invoice {{ $invoiceNumber }} — Yudindo Elektrik</title>
        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css'])
        @endif

        <style>
            @page {
                size: A4;
                margin: 14mm;
            }
            @media print {
                body {
                    background: #ffffff !important;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
            }
        </style>
    </head>
    <body class="min-h-screen bg-[#F4F5F3] font-sans text-[#112428] antialiased print:bg-white">
        {{-- A4 Invoice Sheet --}}
        <main class="mx-auto my-6 max-w-3xl bg-white px-7 py-9 shadow-[0_12px_36px_-18px_rgba(17,36,40,0.16)] sm:my-10 sm:px-12 sm:py-12 print:my-0 print:max-w-none print:px-0 print:py-0 print:shadow-none">
            {{-- Letterhead --}}
            <header class="flex flex-wrap items-start justify-between gap-6 border-b-2 border-[#112428] pb-6">
                <div>
                    <img
                        src="{{ asset('images/yudindo-logo.png') }}"
                        alt="Yudindo Elektrik"
                        class="h-10 w-auto object-contain"
                    >
                    <p class="mt-2.5 text-xs font-bold text-[#112428]">Yudindo Elektrik</p>
                    <p class="mt-0.5 text-[11px] leading-relaxed text-[#5C6F73]">
                        Jl. Pulau Belitung, Pedungan, Denpasar Selatan, Bali<br>
                        WhatsApp: {{ $whatsappDisplay }} &bull; {{ $brand['email'] ?? 'hello@yudindoelektrik.co.id' }}
                    </p>
                </div>

                <div class="text-left sm:text-right">
                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.2em] text-[#0E8A80]">Bukti Transaksi Resmi</p>
                    <h1 class="mt-1 font-heading text-2xl font-extrabold tracking-tight text-[#112428]">INVOICE</h1>
                    <p class="mt-1 font-mono text-xs font-bold text-[#112428]">{{ $invoiceNumber }}</p>
                    <span class="mt-2.5 inline-flex items-center rounded-md border px-2.5 py-1 font-mono text-[10px] font-bold tracking-[0.14em] {{ $stampClass }}">
                        {{ $stampLabel }}
                    </span>
                </div>
            </header>

            {{-- Billing & Order Meta --}}
            <section class="mt-6 grid grid-cols-1 gap-6 border-b border-[#112428]/12 pb-6 sm:grid-cols-2">
                <div>
                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#5C6F73]">Ditagihkan Kepada</p>
                    <p class="mt-1.5 text-sm font-bold text-[#112428]">{{ $order['customer'] ?? 'Pelanggan Yudindo Elektrik' }}</p>
                    @if (! empty($order['customer_email']))
                        <p class="mt-0.5 text-xs text-[#5C6F73]">{{ $order['customer_email'] }}</p>
                    @endif
                    @if (! empty($order['customer_phone']))
                        <p class="mt-0.5 font-mono text-xs text-[#5C6F73]">{{ $order['customer_phone'] }}</p>
                    @endif
                    @if (! empty($order['shipping_address']))
                        <p class="mt-1.5 text-xs leading-relaxed text-[#5C6F73]">{{ $order['shipping_address'] }}</p>
                    @endif
                </div>

                <div class="space-y-1.5 text-xs sm:text-right">
                    <div>
                        <span class="text-[#5C6F73]">Tanggal Transaksi: </span>
                        <strong class="text-[#112428]">{{ $order['date'] ?? now()->format('d M Y') }} {{ $order['time'] ?? '' }}</strong>
                    </div>
                    <div>
                        <span class="text-[#5C6F73]">Kode Pesanan: </span>
                        <strong class="font-mono text-[#112428]">{{ $orderCode }}</strong>
                    </div>
                    <div>
                        <span class="text-[#5C6F73]">Metode Pembayaran: </span>
                        <strong class="text-[#112428]">{{ $paymentLabel }}</strong>
                    </div>
                    @if (! empty($order['shipping_courier']))
                        <div>
                            <span class="text-[#5C6F73]">Pengiriman: </span>
                            <strong class="text-[#112428]">
                                {{ $order['shipping_courier'] }}@if (! empty($order['tracking_number'])) ({{ $order['tracking_number'] }})@endif
                            </strong>
                        </div>
                    @endif
                </div>
            </section>

            {{-- Itemized Table --}}
            <section class="mt-6">
                <table class="w-full border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#112428]/20 font-mono text-[10px] uppercase tracking-[0.14em] text-[#5C6F73]">
                            <th class="py-2.5 pr-3">Produk</th>
                            <th class="px-3 py-2.5 text-center">Qty</th>
                            <th class="px-3 py-2.5 text-right">Harga Satuan</th>
                            <th class="py-2.5 pl-3 text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#112428]/10">
                        @forelse ($items as $item)
                            @php
                                $qty = max(1, (int) ($item['qty'] ?? 1));
                                $unitPrice = (int) ($item['price'] ?? 0);
                            @endphp
                            <tr>
                                <td class="py-3.5 pr-3">
                                    <p class="font-bold text-[#112428]">{{ $item['name'] ?? 'Produk Yudindo Elektrik' }}</p>
                                    @if (! empty($item['sku']))
                                        <p class="mt-0.5 font-mono text-[10px] text-[#5C6F73]">SKU: {{ $item['sku'] }}</p>
                                    @endif
                                    @if (! empty($item['withInstallation']))
                                        <p class="mt-0.5 text-[10px] font-semibold text-[#0E8A80]">+ Jasa Instalasi Rapi Teknisi Yudindo</p>
                                    @endif
                                </td>
                                <td class="px-3 py-3.5 text-center font-semibold tabular-nums">{{ $qty }}</td>
                                <td class="px-3 py-3.5 text-right tabular-nums">Rp {{ number_format($unitPrice, 0, ',', '.') }}</td>
                                <td class="py-3.5 pl-3 text-right font-bold tabular-nums">Rp {{ number_format($unitPrice * $qty, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-3.5 pr-3 font-bold text-[#112428]">{{ $order['product'] ?? 'Pesanan Yudindo Elektrik' }}</td>
                                <td class="px-3 py-3.5 text-center font-semibold tabular-nums">{{ (int) ($order['qty'] ?? 1) }}</td>
                                <td class="px-3 py-3.5 text-right tabular-nums">Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
                                <td class="py-3.5 pl-3 text-right font-bold tabular-nums">Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            {{-- Totals --}}
            <section class="mt-6 flex justify-end border-t border-[#112428]/15 pt-5">
                <div class="w-full max-w-xs space-y-2 text-xs">
                    <div class="flex justify-between text-[#5C6F73]">
                        <span>Subtotal Produk</span>
                        <span class="font-semibold tabular-nums text-[#112428]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-[#5C6F73]">
                        <span>Ongkos Kirim</span>
                        <span class="font-semibold tabular-nums text-[#112428]">{{ $shippingCost > 0 ? 'Rp '.number_format($shippingCost, 0, ',', '.') : 'Gratis' }}</span>
                    </div>
                    @if ($discountAmount > 0)
                        <div class="flex justify-between text-[#0E8A80]">
                            <span>Diskon Voucher ({{ $order['voucher_code'] ?? 'PROMO' }})</span>
                            <span class="font-semibold tabular-nums">-Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between border-t-2 border-[#112428] pt-2.5 text-sm font-extrabold text-[#112428]">
                        <span>Total Pembayaran</span>
                        <span class="tabular-nums">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </section>

            {{-- Official Warranty & Notes Footer --}}
            <footer class="mt-10 border-t border-dashed border-[#112428]/20 pt-5 text-[11px] leading-relaxed text-[#5C6F73]">
                <p class="font-bold text-[#112428]">Catatan Garansi &amp; Layanan Purna Jual</p>
                <p class="mt-1">
                    Simpan invoice ini sebagai bukti pembelian resmi dan syarat klaim garansi pabrikan maupun layanan purna jual Yudindo Elektrik.
                    Untuk bantuan teknis atau penjadwalan instalasi, hubungi WhatsApp <strong class="text-[#112428]">{{ $whatsappDisplay }}</strong> atau kunjungi gerai kami di Jl. Pulau Belitung, Pedungan, Denpasar Selatan (Senin–Rabu &amp; Jumat–Minggu, 16.00–23.00 WITA).
                </p>
            </footer>
        </main>

        {{-- Bottom Non-printable Action Bar (Cetak / Simpan PDF at Bottom) --}}
        <div class="mx-auto mb-12 mt-4 flex max-w-3xl flex-wrap items-center justify-between gap-3 px-2 print:hidden">
            <a
                href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}"
                class="inline-flex items-center gap-1.5 rounded-full border border-[#112428]/15 bg-white px-5 py-2.5 text-xs font-semibold text-[#112428] transition-colors hover:border-[#0E8A80] hover:text-[#0E8A80]"
            >
                <span aria-hidden="true">&larr;</span>
                <span>Kembali</span>
            </a>

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-[#112428] px-6 py-2.5 text-xs font-bold text-white shadow-xs transition-colors hover:bg-[#0E8A80]"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 6 2 18 2 18 9" />
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                    <rect width="12" height="8" x="6" y="14" />
                </svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </body>
</html>
