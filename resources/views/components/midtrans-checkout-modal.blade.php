@props([
    'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
])

@php
    $midtrans = app(\App\Services\MidtransService::class);
    $midtransConfig = [
        'configured' => $midtrans->isConfigured(),
        'isProduction' => $midtrans->isProduction(),
        'clientKey' => $midtrans->clientKey(),
        'snapUrl' => $midtrans->snapScriptUrl(),
        'checkoutUrl' => route('checkout.midtrans.store'),
        'whatsapp' => $whatsapp,
    ];
@endphp

<div
    x-data="midtransCheckoutModal(@js($midtransConfig))"
    @midtrans:open-checkout.window="openModal($event.detail)"
    @keydown.escape.window="closeModal()"
>
    <template x-teleport="body">
        <div
            x-cloak
            x-show="open"
            x-transition.opacity.duration.200ms
            class="fixed inset-0 z-[1050] flex items-center justify-center p-4 sm:p-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="midtrans-checkout-title"
        >
            <div
                class="fixed inset-0 bg-[#0B191E]/65 backdrop-blur-xs"
                @click="closeModal()"
                aria-hidden="true"
            ></div>

            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-250"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                data-lenis-prevent
                @wheel.stop
                @touchmove.stop
                class="relative z-10 max-h-[92vh] w-full max-w-xl overflow-y-auto overscroll-contain rounded-[28px] border border-[#112428]/10 bg-white p-6 text-[#112428] shadow-2xl sm:p-8"
            >
                <button
                    type="button"
                    @click="closeModal()"
                    aria-label="Tutup modal pembayaran Midtrans"
                    class="absolute right-5 top-5 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#112428]/12 bg-white text-[#112428] transition-colors hover:bg-[#F4F4F1]"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>

                <div class="pr-10">
                    <div class="inline-flex items-center gap-2 rounded-full bg-[#E6F4F2] px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#0E8A80]"></span>
                        <span x-text="config.isProduction ? 'Midtrans Payment Gateway' : 'Midtrans Sandbox Gateway'">Midtrans Sandbox Gateway</span>
                    </div>

                    <h2 id="midtrans-checkout-title" class="mt-3 text-xl font-extrabold tracking-[-0.025em] text-[#112428] sm:text-2xl">
                        <span x-text="$store.prefs.lang === 'en' ? 'Online Payment Checkout' : 'Pembayaran Online Midtrans'">Pembayaran Online Midtrans</span>
                    </h2>
                    <p class="mt-1 text-xs leading-relaxed text-[#5C6F73]">
                        <span x-text="$store.prefs.lang === 'en'
                            ? 'Pay securely via QRIS, GoPay, Virtual Account (BCA/BRI/BNI/Mandiri), or Credit/Debit Card.'
                            : 'Bayar aman via QRIS, GoPay, Virtual Account (BCA/BRI/BNI/Mandiri), atau Kartu Kredit/Debit.'">
                            Bayar aman via QRIS, GoPay, Virtual Account (BCA/BRI/BNI/Mandiri), atau Kartu Kredit/Debit.
                        </span>
                    </p>
                </div>

                {{-- Metode Pembayaran Badges --}}
                <div class="mt-4 flex flex-wrap gap-1.5">
                    @foreach (['QRIS', 'GoPay', 'VA BCA', 'VA BRI', 'VA BNI', 'Mandiri', 'Kartu Kredit'] as $method)
                        <span class="rounded-full border border-[#112428]/10 bg-[#F8F8F6] px-2.5 py-0.5 font-mono text-[10px] font-semibold text-[#5C6F73]">
                            {{ $method }}
                        </span>
                    @endforeach
                </div>

                {{-- Ringkasan Item --}}
                <div class="mt-5 rounded-2xl border border-[#112428]/10 bg-[#F8F8F6] p-4">
                    <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-[0.12em] text-[#5C6F73]">
                        <span x-text="$store.prefs.lang === 'en' ? 'Order Summary' : 'Ringkasan Pesanan'">Ringkasan Pesanan</span>
                        <span class="font-mono text-[#0E8A80]" x-text="totalQty + ' item'"></span>
                    </div>

                    <div class="mt-3 max-h-40 space-y-2 overflow-y-auto pr-1">
                        <template x-for="(item, idx) in items" :key="'mt-item-' + idx">
                            <div class="flex items-start justify-between gap-3 border-b border-[#112428]/[0.06] pb-2 last:border-b-0 last:pb-0">
                                <div class="min-w-0">
                                    <p class="line-clamp-1 text-xs font-semibold text-[#112428]" x-text="item.name"></p>
                                    <p class="text-[11px] text-[#5C6F73]" x-text="item.qty + ' × ' + formatRupiah(item.price) + (item.withInstallation ? ' • + Instalasi' : '')"></p>
                                </div>
                                <span class="shrink-0 text-xs font-bold tabular-nums text-[#112428]" x-text="formatRupiah(item.price * item.qty)"></span>
                            </div>
                        </template>
                    </div>

                    <div class="mt-3 flex items-center justify-between border-t border-[#112428]/10 pt-3">
                        <span class="text-xs font-semibold text-[#5C6F73]" x-text="$store.prefs.lang === 'en' ? 'Total Payment' : 'Total Pembayaran'">Total Pembayaran</span>
                        <span class="text-lg font-extrabold tabular-nums text-[#0E8A80]" x-text="formatRupiah(totalAmount)"></span>
                    </div>
                </div>

                {{-- Notice if Midtrans credentials not configured yet --}}
                <div
                    x-cloak
                    x-show="!config.configured"
                    class="mt-4 rounded-2xl border border-amber-300/70 bg-amber-50 px-4 py-3 text-xs text-amber-900"
                >
                    <p class="font-bold">Konfigurasi Midtrans Belum Diisi</p>
                    <p class="mt-1 leading-relaxed text-amber-800">
                        Isi <code class="rounded bg-amber-100 px-1 py-0.5 font-mono text-[11px]">MIDTRANS_SERVER_KEY</code> dan <code class="rounded bg-amber-100 px-1 py-0.5 font-mono text-[11px]">MIDTRANS_CLIENT_KEY</code> di file <code class="rounded bg-amber-100 px-1 py-0.5 font-mono text-[11px]">.env</code> untuk mengaktifkan popup Snap Midtrans.
                    </p>
                </div>

                {{-- Form Data Pelanggan --}}
                <form @submit.prevent="submitPayment()" class="mt-5 space-y-3.5">
                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        <div>
                            <label for="mt-customer-name" class="block text-[11px] font-bold text-[#112428]">
                                <span x-text="$store.prefs.lang === 'en' ? 'Full Name *' : 'Nama Lengkap *'">Nama Lengkap *</span>
                            </label>
                            <input
                                id="mt-customer-name"
                                type="text"
                                x-model="form.customer_name"
                                required
                                maxlength="120"
                                placeholder="Contoh: Made Wirawan"
                                class="mt-1 w-full rounded-xl border border-[#112428]/18 bg-[#F8F8F6] px-3.5 py-2.5 text-xs text-[#112428] placeholder:text-[#5C6F73] focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="mt-customer-phone" class="block text-[11px] font-bold text-[#112428]">
                                <span x-text="$store.prefs.lang === 'en' ? 'WhatsApp / Phone *' : 'No. WhatsApp / HP *'">No. WhatsApp / HP *</span>
                            </label>
                            <input
                                id="mt-customer-phone"
                                type="tel"
                                x-model="form.customer_phone"
                                required
                                maxlength="32"
                                placeholder="081234567890"
                                class="mt-1 w-full rounded-xl border border-[#112428]/18 bg-[#F8F8F6] px-3.5 py-2.5 text-xs text-[#112428] placeholder:text-[#5C6F73] focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="mt-customer-email" class="block text-[11px] font-bold text-[#112428]">
                            <span x-text="$store.prefs.lang === 'en' ? 'Email Address *' : 'Alamat Email *'">Alamat Email *</span>
                        </label>
                        <input
                            id="mt-customer-email"
                            type="email"
                            x-model="form.customer_email"
                            required
                            maxlength="150"
                            placeholder="nama@email.com"
                            class="mt-1 w-full rounded-xl border border-[#112428]/18 bg-[#F8F8F6] px-3.5 py-2.5 text-xs text-[#112428] placeholder:text-[#5C6F73] focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="mt-shipping-address" class="block text-[11px] font-bold text-[#112428]">
                            <span x-text="$store.prefs.lang === 'en' ? 'Delivery Address / Pickup Note (Optional)' : 'Alamat Pengiriman / Catatan Ambil di Gerai (Opsional)'">Alamat Pengiriman / Catatan Ambil di Gerai (Opsional)</span>
                        </label>
                        <textarea
                            id="mt-shipping-address"
                            rows="2"
                            x-model="form.shipping_address"
                            maxlength="500"
                            placeholder="Contoh: Jl. Tukad Batanghari No. 12, Denpasar Selatan (atau tulis: Ambil di gerai Pedungan)"
                            class="mt-1 w-full rounded-xl border border-[#112428]/18 bg-[#F8F8F6] px-3.5 py-2.5 text-xs text-[#112428] placeholder:text-[#5C6F73] focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                        ></textarea>
                    </div>

                    <div
                        x-cloak
                        x-show="errorMessage !== ''"
                        class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-700"
                        x-text="errorMessage"
                    ></div>

                    <div class="flex flex-col gap-2.5 pt-2 sm:flex-row">
                        <button
                            type="submit"
                            :disabled="submitting || items.length === 0"
                            class="inline-flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-full bg-[#0E8A80] px-6 py-3.5 text-xs font-bold text-white shadow-[0_8px_20px_rgba(14,138,128,0.28)] transition-colors hover:bg-[#112428] disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            <svg x-show="!submitting" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                <line x1="2" y1="10" x2="22" y2="10" />
                            </svg>
                            <span x-show="!submitting" x-text="$store.prefs.lang === 'en' ? 'Pay Now with Midtrans' : 'Lanjut Bayar via Midtrans'">Lanjut Bayar via Midtrans</span>
                            <span x-cloak x-show="submitting" x-text="$store.prefs.lang === 'en' ? 'Connecting to Midtrans...' : 'Menghubungkan ke Midtrans...'">Menghubungkan ke Midtrans...</span>
                        </button>

                        <a
                            :href="fallbackWhatsappUrl()"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-1.5 rounded-full border border-[#112428]/18 bg-white px-5 py-3.5 text-xs font-semibold text-[#112428] transition-colors hover:border-[#112428] hover:bg-[#F8F8F6]"
                        >
                            <span x-text="$store.prefs.lang === 'en' ? 'Order via WA' : 'Via WhatsApp'">Via WhatsApp</span>
                            <span aria-hidden="true">&#8599;</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>

@pushOnce('scripts')
<script>
    const registerMidtransCheckoutModal = () => {
        if (window.__yudindoMidtransRegistered) {
            return;
        }
        window.__yudindoMidtransRegistered = true;

        Alpine.data('midtransCheckoutModal', (config) => ({
            config,
            open: false,
            submitting: false,
            errorMessage: '',
            items: [],
            source: 'midtrans_checkout',
            clearCartOnSuccess: false,
            form: {
                customer_name: '',
                customer_email: '',
                customer_phone: '',
                shipping_address: '',
            },

            openModal(detail = {}) {
                const incomingItems = Array.isArray(detail.items) ? detail.items : [];
                if (incomingItems.length === 0) {
                    return;
                }

                this.items = incomingItems.map((item) => ({
                    name: String(item.name || 'Produk Yudindo'),
                    sku: item.sku ? String(item.sku) : null,
                    price: Math.max(1, Math.round(Number(item.price) || 0)),
                    qty: Math.max(1, Math.round(Number(item.qty) || 1)),
                    withInstallation: Boolean(item.withInstallation),
                }));
                this.source = detail.source || 'midtrans_checkout';
                this.clearCartOnSuccess = Boolean(detail.clearCartOnSuccess);
                this.errorMessage = '';
                this.open = true;
                document.documentElement.classList.add('overflow-hidden');
                window.lenis?.stop();
            },

            closeModal() {
                if (! this.open) {
                    return;
                }
                this.open = false;
                this.errorMessage = '';
                document.documentElement.classList.remove('overflow-hidden');
                window.lenis?.start();
            },

            get totalQty() {
                return this.items.reduce((sum, item) => sum + item.qty, 0);
            },

            get totalAmount() {
                return this.items.reduce((sum, item) => sum + (item.price * item.qty), 0);
            },

            formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value) || 0);
            },

            fallbackWhatsappUrl() {
                const lines = this.items.map((item, idx) => {
                    const install = item.withInstallation ? ' [+ Jasa Instalasi Rapi]' : '';
                    return `${idx + 1}. ${item.name} x${item.qty} (${this.formatRupiah(item.price * item.qty)})${install}`;
                });
                const text = `Halo Yudindo Elektrik, saya ingin memesan:\n${lines.join('\n')}\nTotal: ${this.formatRupiah(this.totalAmount)}`;
                return `https://wa.me/${this.config.whatsapp}?text=${encodeURIComponent(text)}`;
            },

            ensureSnapLoaded(snapUrl, clientKey) {
                return new Promise((resolve, reject) => {
                    if (window.snap && typeof window.snap.pay === 'function') {
                        resolve(window.snap);
                        return;
                    }

                    const existing = document.querySelector('script[data-yudindo-midtrans-snap]');
                    if (existing) {
                        existing.addEventListener('load', () => resolve(window.snap), { once: true });
                        existing.addEventListener('error', () => reject(new Error('Snap script failed')), { once: true });
                        return;
                    }

                    const script = document.createElement('script');
                    script.src = snapUrl;
                    script.setAttribute('data-client-key', clientKey);
                    script.setAttribute('data-yudindo-midtrans-snap', '1');
                    script.async = true;
                    script.onload = () => resolve(window.snap);
                    script.onerror = () => reject(new Error('Gagal memuat Midtrans Snap.js'));
                    document.head.appendChild(script);
                });
            },

            clearStorefrontCart() {
                if (! this.clearCartOnSuccess) {
                    return;
                }
                try {
                    if (window.yudindoCart) {
                        window.yudindoCart.save([], true);
                    } else {
                        window.localStorage.setItem('yudindo_cart', '[]');
                    }
                } catch {
                    // Ignore storage restrictions.
                }
                window.dispatchEvent(new CustomEvent('shop:cart-updated', { detail: { count: 0 } }));
                window.dispatchEvent(new CustomEvent('shop:cart-cleared'));
            },

            async submitPayment() {
                if (this.submitting || this.items.length === 0) {
                    return;
                }

                this.submitting = true;
                this.errorMessage = '';

                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
                    const response = await fetch(this.config.checkoutUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({
                            customer_name: this.form.customer_name.trim(),
                            customer_email: this.form.customer_email.trim(),
                            customer_phone: this.form.customer_phone.trim(),
                            shipping_address: this.form.shipping_address.trim() || null,
                            items: this.items,
                            source: this.source,
                        }),
                    });

                    const data = await response.json().catch(() => ({}));

                    if (! response.ok) {
                        const firstValidation = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                        this.errorMessage = firstValidation || data.message || 'Gagal memulai pembayaran Midtrans. Silakan coba lagi.';
                        return;
                    }

                    const snapToken = data.snap_token;
                    const redirectUrl = data.redirect_url;
                    const statusUrl = data.status_url;
                    const snapUrl = data.snap_url || this.config.snapUrl;
                    const clientKey = data.client_key || this.config.clientKey;

                    try {
                        const snap = await this.ensureSnapLoaded(snapUrl, clientKey);

                        if (snap && typeof snap.pay === 'function') {
                            this.closeModal();
                            snap.pay(snapToken, {
                                onSuccess: () => {
                                    this.clearStorefrontCart();
                                    if (statusUrl) {
                                        window.location.href = statusUrl;
                                    }
                                },
                                onPending: () => {
                                    this.clearStorefrontCart();
                                    if (statusUrl) {
                                        window.location.href = statusUrl;
                                    }
                                },
                                onError: () => {
                                    if (statusUrl) {
                                        window.location.href = statusUrl;
                                    }
                                },
                                onClose: () => {
                                    if (statusUrl) {
                                        window.location.href = statusUrl;
                                    }
                                },
                            });
                            return;
                        }
                    } catch {
                        // Fall through to Midtrans hosted redirect_url when popup script cannot load.
                    }

                    if (redirectUrl) {
                        this.clearStorefrontCart();
                        window.location.href = redirectUrl;
                        return;
                    }

                    if (statusUrl) {
                        window.location.href = statusUrl;
                    }
                } catch {
                    this.errorMessage = 'Koneksi bermasalah saat menghubungi Midtrans. Silakan coba beberapa saat lagi.';
                } finally {
                    this.submitting = false;
                }
            },
        }));
    };

    if (window.Alpine && typeof window.Alpine.data === 'function') {
        registerMidtransCheckoutModal();
    } else {
        document.addEventListener('alpine:init', registerMidtransCheckoutModal);
    }
</script>
@endPushOnce
