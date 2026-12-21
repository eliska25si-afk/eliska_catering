<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Email konfirmasi pesanan + struk, dikirim ke pelanggan setelah checkout.
 */
class OrderMail extends Mailable
{
    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Struk Pesanan {$this->order->kode} - Eliska Catering");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order');
    }
}
