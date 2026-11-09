<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AlertaMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $tituloAlerta,
        public string $mensajeAlerta,
        public ?string $regla = null,
        public ?string $periodo = null,
        public ?string $url = null
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[DAS] ' . $this->tituloAlerta,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.alerta',
        );
    }
}
