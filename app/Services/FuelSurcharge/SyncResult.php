<?php

namespace App\Services\FuelSurcharge;

use App\Models\FuelSurcharge;

/** Esito di una sincronizzazione con il MASE. */
final class SyncResult
{
    /**
     * @param  list<FuelSurcharge>  $created  mesi nuovi calcolati e pubblicati
     */
    public function __construct(
        public readonly BillingMonth $latestPriceMonth,
        public readonly int $pricesChanged,
        public readonly int $formulaUpdated,
        public readonly array $created,
    ) {}

    public function summary(): string
    {
        $parts = ['prezzi MASE fino a '.mb_strtolower($this->latestPriceMonth->label())];
        $parts[] = $this->pricesChanged === 0 ? 'nessun prezzo nuovo' : "prezzi nuovi o rivisti: {$this->pricesChanged}";
        $parts[] = $this->created === []
            ? 'nessun mese nuovo'
            : 'mesi nuovi: '.implode(', ', array_map(fn (FuelSurcharge $f) => $f->label().' '.FuelSurcharge::formatPercent($f->value).'%', $this->created));

        return ucfirst(implode(' · ', $parts)).'.';
    }
}
