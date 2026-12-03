<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactAcknowledgement extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(
        public array $data,
    ) {}

    public function envelope(): Envelope
    {
        $isCandidature = ($this->data['motif'] ?? '') === 'candidature';

        return new Envelope(
            from: new Address(
                (string) config('mail.from.address'),
                (string) config('mail.from.name'),
            ),
            to: [(string) $this->data['email']],
            subject: $isCandidature
                ? 'Nous avons bien reçu votre candidature – BSM-Services'
                : 'Nous avons bien reçu votre demande – BSM-Services',
            replyTo: [(string) config('mail.contact.address')],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-acknowledgement',
            with: [
                'data' => $this->data,
            ],
        );
    }
}
