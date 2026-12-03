<x-mail::message>
# Nuovo valore del Fuel Surcharge

<x-mail::figure :label="$surcharge->label()" :value="$percent" />

<x-mail::table>
| | |
|:--|:--|
@if ($surcharge->diesel_price !== null)
| Prezzo medio del gasolio, {{ $surcharge->priceMonth()->translatedFormat('F Y') }} | {{ number_format($surcharge->diesel_price, 5, ',', '.') }} €/l |
@endif
| Fonte | MASE |
</x-mail::table>

<x-mail::button :url="$editUrl" align="left">
Modifica nel backend
</x-mail::button>

<x-mail::subcopy>
Calcolato sul prezzo medio MASE del gasolio di due mesi prima. Invio agli utenti con «Ricevi comunicazioni» attivo.
</x-mail::subcopy>
</x-mail::message>
