<?php

namespace App\Mail;

use App\Models\These;
use App\Models\Personnel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvitationJuryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public These $these,
        public Personnel $membre
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invitation jury — ' . $this->these->sjt_ths,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invitation-jury',
        );
    }
}