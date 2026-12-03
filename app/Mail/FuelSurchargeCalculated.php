<?php

namespace App\Mail;

use App\Models\FuelSurcharge;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Avviso agli utenti con «Ricevi comunicazioni»: la sincronizzazione MASE ha calcolato il Fuel Surcharge di un mese nuovo. */
class FuelSurchargeCalculated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public FuelSurcharge $surcharge) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Fuel Surcharge di {$this->surcharge->label()}: {$this->percent()} da applicare",
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.fuel-surcharge-calculated', with: [
            'percent' => $this->percent(),
            'editUrl' => route('filament.admin.resources.fuel-surcharges.edit', $this->surcharge),
        ]);
    }

    private function percent(): string
    {
        return FuelSurcharge::formatPercent($this->surcharge->value).'%';
    }
}
