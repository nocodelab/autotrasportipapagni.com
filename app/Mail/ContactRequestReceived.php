<?php

namespace App\Mail;

use App\Models\ContactRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Avviso all'azienda: nuova richiesta dal sito (risposta diretta al mittente). */
class ContactRequestReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactRequest $contact) {}

    public function envelope(): Envelope
    {
        $what = $this->contact->isQuote() ? 'Richiesta di preventivo' : 'Richiesta di contatto';

        return new Envelope(
            replyTo: [new Address($this->contact->email, $this->contact->nome)],
            subject: "$what dal sito — {$this->contact->nome}",
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.contact-request');
    }
}
