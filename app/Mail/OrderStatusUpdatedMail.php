<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, mixed>  $order
     */
    public function __construct(public array $order) {}

    public function envelope(): Envelope
    {
        $orderId = (string) ($this->order['midtrans_order_id'] ?? $this->order['id'] ?? 'Pesanan');
        $status = (string) ($this->order['status'] ?? 'Diperbarui');

        return new Envelope(
            subject: "Update Pesanan {$orderId}: {$status} — Yudindo Elektrik",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status-updated',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
