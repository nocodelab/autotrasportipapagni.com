<x-mail::message>
# {{ $contact->isQuote() ? 'Nuova richiesta di preventivo' : 'Nuova richiesta di contatto' }}

Ricevuta dal sito il {{ $contact->created_at->timezone('Europe/Rome')->format('d/m/Y, H:i') }}. «Rispondi» scrive direttamente a {{ $contact->nome }}.
@if ($contact->locale === 'en')

**Inviata dalla versione inglese del sito: rispondete in inglese.**
@endif

<x-mail::table>
| | |
|:--|:--|
| **Nome e cognome** | {{ $contact->nome }} |
@if ($contact->azienda)
| **Azienda** | {{ $contact->azienda }} |
@endif
| **E-mail** | {{ $contact->email }} |
@if ($contact->telefono)
| **Telefono** | {{ $contact->telefono }} |
@endif
@if ($contact->servizio)
| **Servizio** | {{ $contact->servizio }} |
@endif
@if ($contact->isQuote())
| **Ritiro** | {{ $contact->ritiro }} |
| **Consegna** | {{ $contact->consegna }} |
@if ($contact->merce)
| **Tipo di merce** | {{ $contact->merce }} |
@endif
@if ($contact->quantita)
| **Pallet o colli** | {{ $contact->quantita }} |
@endif
@if ($contact->peso)
| **Peso in kg** | {{ $contact->peso }} |
@endif
@if ($contact->data_ritiro)
| **Data di ritiro** | {{ $contact->data_ritiro->format('d/m/Y') }} |
@endif
| **Frequenza** | {{ $contact->frequenza === 'ricorrente' ? 'Ricorrente' : 'Spedizione singola' }} |
| **Merce pericolosa (ADR)** | {{ $contact->adr ? 'Sì' : 'No' }} |
| **Merce alimentare (HACCP)** | {{ $contact->haccp ? 'Sì' : 'No' }} |
@endif
</x-mail::table>

@if ($contact->messaggio)
**{{ $contact->isQuote() ? 'Note' : 'Messaggio' }}**

{!! nl2br(e($contact->messaggio)) !!}
@endif

<x-mail::subcopy>
Richiesta n. {{ $contact->id }}@if ($contact->page_url) · inviata da {{ $contact->page_url }}@endif @if ($contact->privacy_accepted_at) · consenso privacy dato il {{ $contact->privacy_accepted_at->timezone('Europe/Rome')->format('d/m/Y H:i') }}@endif
</x-mail::subcopy>
</x-mail::message>
