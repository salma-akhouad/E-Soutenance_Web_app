<?php

namespace App\Mail;

use App\Models\These;
use App\Models\Personnel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DemandeRapporteurMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public These $these,
        public Personnel $rapporteur
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Demande de rapport — ' . $this->these->sjt_ths,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.demande-rapporteur',
        );
    }
}