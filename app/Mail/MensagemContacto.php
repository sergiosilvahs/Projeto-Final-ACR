<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MensagemContacto extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $nome,
        public readonly string $email,
        public readonly string $mensagem,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Mensagem de contacto — Grão & Folha',
            replyTo: [new Address($this->email, $this->nome)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contacto');
    }

    public function attachments(): array
    {
        return [];
    }
}
