<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Konfirmasi Pesanan Yudindo Elektrik</title>
</head>
<body style="margin:0;padding:24px;background:#F4F7F6;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#09191F;">
    <div style="max-width:600px;margin:0 auto;background:#FFFFFF;border-radius:16px;border:1px solid #D4DFDD;overflow:hidden;">
        <div style="background:#0B1E22;padding:24px 28px;color:#FFFFFF;">
            <p style="margin:0;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;color:#5EEAD4;">YUDINDO ELEKTRIK</p>
            <h1 style="margin:6px 0 0;font-size:20px;font-weight:700;">Konfirmasi Pesanan Anda</h1>
        </div>
        <div style="padding:24px 28px;font-size:14px;line-height:1.6;">
            <p style="margin:0 0 12px;">Halo <strong>{{ $order['customer'] ?? 'Pelanggan' }}</strong>,</p>
            <p style="margin:0 0 16px;">Terima kasih telah berbelanja di Yudindo Elektrik. Berikut ringkasan pesanan Anda:</p>

            <table style="width:100%;border-collapse:collapse;margin-bottom:18px;font-size:13px;">
                <tr>
                    <td style="padding:8px 0;color:#475D61;border-bottom:1px solid #E6ECEB;">Kode Pesanan</td>
                    <td style="padding:8px 0;text-align:right;font-weight:700;border-bottom:1px solid #E6ECEB;">{{ $order['midtrans_order_id'] ?? $order['id'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0;color:#475D61;border-bottom:1px solid #E6ECEB;">Status</td>
                    <td style="padding:8px 0;text-align:right;font-weight:700;color:#0B6E66;border-bottom:1px solid #E6ECEB;">{{ $order['status'] ?? 'Diproses' }}</td>
                </tr>
                @if (! empty($order['shipping_courier']))
                    <tr>
                        <td style="padding:8px 0;color:#475D61;border-bottom:1px solid #E6ECEB;">Pengiriman</td>
                        <td style="padding:8px 0;text-align:right;border-bottom:1px solid #E6ECEB;">{{ $order['shipping_courier'] }} ({{ $order['shipping_service'] ?? 'Standar' }})</td>
                    </tr>
                @endif
                @if (! empty($order['voucher_code']) && (int) ($order['discount_amount'] ?? 0) > 0)
                    <tr>
                        <td style="padding:8px 0;color:#475D61;border-bottom:1px solid #E6ECEB;">Voucher ({{ $order['voucher_code'] }})</td>
                        <td style="padding:8px 0;text-align:right;font-weight:700;color:#0B6E66;border-bottom:1px solid #E6ECEB;">-Rp {{ number_format((int) $order['discount_amount'], 0, ',', '.') }}</td>
                    </tr>
                @endif
                <tr>
                    <td style="padding:10px 0;font-weight:700;">Total Pembayaran</td>
                    <td style="padding:10px 0;text-align:right;font-size:16px;font-weight:800;">Rp {{ number_format((int) ($order['total'] ?? 0), 0, ',', '.') }}</td>
                </tr>
            </table>

            @if (! empty($order['shipping_address']))
                <p style="margin:0 0 16px;font-size:12px;color:#475D61;">
                    <strong>Alamat Pengiriman:</strong><br>
                    {{ $order['shipping_address'] }}
                </p>
            @endif

            <p style="margin:20px 0 0;font-size:12px;color:#5B7074;">
                Yudindo Elektrik — Jl. Pulau Belitung, Pedungan, Denpasar Selatan, Bali.
            </p>
        </div>
    </div>
</body>
</html>
