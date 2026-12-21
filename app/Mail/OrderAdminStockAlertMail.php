<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderAdminStockAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Order $order,
        public readonly array $stockReport = [],
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[New Order & Stock Update] {$this->order->order_number} — Crystal ऊर्जा",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-admin-stock',
        );
    }
}
