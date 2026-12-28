<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, mixed>  $order
     */
    public function __construct(public array $order) {}

    public function envelope(): Envelope
    {
        $orderId = (string) ($this->order['midtrans_order_id'] ?? $this->order['id'] ?? 'Pesanan');

        return new Envelope(
            subject: "Konfirmasi Pesanan {$orderId} — Yudindo Elektrik",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-confirmation',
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
