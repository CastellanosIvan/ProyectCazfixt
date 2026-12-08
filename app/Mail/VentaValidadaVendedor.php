<?php

namespace App\Mail;

use App\Models\Venta;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VentaValidadaVendedor extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Venta $venta) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Venta validada: '.$this->venta->folio.' | CazFixt');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.venta-validada-vendedor');
    }

    public function attachments(): array
    {
        return [];
    }
}
