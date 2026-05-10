<?php

namespace App\Mail;

use App\Models\These;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationEtatMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public These $these,
        public string $ancienEtat,
        public string $nouvelEtat
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Mise à jour de votre dossier — ' . $this->these->sjt_ths,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notification-etat',
        );
    }
}