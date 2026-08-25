<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ShippingUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(protected Order $order, protected string $status) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Order {$this->order->order_number} — {$this->status}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.shipping-update',
            with: [
                'order'  => $this->order,
                'status' => $this->status,
            ],
        );
    }
}