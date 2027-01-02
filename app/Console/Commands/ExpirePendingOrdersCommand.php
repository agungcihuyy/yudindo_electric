<?php

namespace App\Console\Commands;

use App\Models\WhatsappOrder;
use App\Services\WhatsappOrderStore;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class ExpirePendingOrdersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:expire-pending {--hours=24 : Batas jam sebelum pesanan belum dibayar dibatalkan otomatis}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Batalkan otomatis pesanan Menunggu Pembayaran yang kedaluwarsa dan kembalikan stok produk';

    /**
     * Execute the console command.
     */
    public function handle(WhatsappOrderStore $orderStore): int
    {
        if (! Schema::hasTable('whatsapp_orders')) {
            $this->warn('Tabel whatsapp_orders belum tersedia.');

            return self::SUCCESS;
        }

        $hours = max(1, (int) $this->option('hours'));
        $cutoff = now()->subHours($hours);

        $expiredOrders = WhatsappOrder::query()
            ->with('items')
            ->where('created_at', '<=', $cutoff)
            ->where(function ($query): void {
                $query->where('status', 'Menunggu Pembayaran')
                    ->orWhere(function ($inner): void {
                        $inner->where('payment_status', 'pending')
                            ->whereNotIn('status', [
                                'Lunas (Midtrans)',
                                'Diterima',
                                'Proses Instalasi',
                                'Terkirim',
                                'Selesai',
                                'Dibatalkan',
                                'Ditolak',
                            ]);
                    });
            })
            ->get();

        $cancelledCount = 0;
        $restoredCount = 0;

        foreach ($expiredOrders as $order) {
            $order->forceFill([
                'status' => 'Dibatalkan',
                'payment_status' => 'expire',
            ])->save();

            $cancelledCount++;

            if ($orderStore->restoreStockForOrderModel($order)) {
                $restoredCount++;
            }
        }

        $this->info("Selesai: {$cancelledCount} pesanan kedaluwarsa dibatalkan, {$restoredCount} pesanan dikembalikan stoknya.");

        return self::SUCCESS;
    }
}
