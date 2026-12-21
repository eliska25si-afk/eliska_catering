<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Pesan dari form Kontak, dikirim ke email admin.
 * Reply-To diisi email pengirim, jadi admin cukup menekan "Balas".
 */
class KontakMail extends Mailable
{
    public function __construct(public array $data) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->data['email'], $this->data['nama'])],
            subject: '[Kontak] ' . $this->data['subjek'],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.kontak');
    }
}


