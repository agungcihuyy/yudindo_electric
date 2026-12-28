<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Update Status Pesanan Yudindo Elektrik</title>
</head>
<body style="margin:0;padding:24px;background:#F4F7F6;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#09191F;">
    <div style="max-width:600px;margin:0 auto;background:#FFFFFF;border-radius:16px;border:1px solid #D4DFDD;overflow:hidden;">
        <div style="background:#0B1E22;padding:24px 28px;color:#FFFFFF;">
            <p style="margin:0;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;color:#5EEAD4;">YUDINDO ELEKTRIK</p>
            <h1 style="margin:6px 0 0;font-size:20px;font-weight:700;">Status Pesanan Diperbarui</h1>
        </div>
        <div style="padding:24px 28px;font-size:14px;line-height:1.6;">
            <p style="margin:0 0 12px;">Halo <strong>{{ $order['customer'] ?? 'Pelanggan' }}</strong>,</p>
            <p style="margin:0 0 16px;">Status pesanan Anda <strong>{{ $order['midtrans_order_id'] ?? $order['id'] ?? '-' }}</strong> telah diperbarui menjadi:</p>

            <div style="margin:0 0 18px;padding:14px 18px;border-radius:12px;background:#E6F5F3;border:1px solid #0B6E66;color:#0B5F58;font-weight:700;font-size:15px;">
                {{ $order['status'] ?? 'Diproses' }}
            </div>

            @if (! empty($order['tracking_number']))
                <div style="margin:0 0 18px;padding:14px 18px;border-radius:12px;background:#F8FAFA;border:1px solid #D4DFDD;">
                    <p style="margin:0;font-size:12px;color:#475D61;">Informasi Pengiriman & Nomor Resi</p>
                    <p style="margin:4px 0 0;font-size:14px;font-weight:700;color:#09191F;">
                        {{ $order['shipping_courier'] ?: 'Kurir Pengiriman' }} — <span style="font-family:monospace;">{{ $order['tracking_number'] }}</span>
                    </p>
                </div>
            @endif

            <p style="margin:0;font-size:13px;color:#475D61;">
                Ringkasan produk: <strong>{{ $order['product'] ?? '-' }}</strong><br>
                Total: <strong>Rp {{ number_format((int) ($order['total'] ?? 0), 0, ',', '.') }}</strong>
            </p>

            <p style="margin:20px 0 0;font-size:12px;color:#5B7074;">
                Anda dapat memantau riwayat pesanan kapan saja di halaman Pesanan Saya pada situs Yudindo Elektrik.
            </p>
        </div>
    </div>
</body>
</html>
