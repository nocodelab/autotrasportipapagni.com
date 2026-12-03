<?php

declare(strict_types=1);

namespace App\Services\FuelSurcharge;

/**
 * La regola del Fuel Surcharge Papagni.
 *
 *   FS(mese M) = 30% dell'aumento percentuale del gasolio rispetto al riferimento
 *              = 0,30 × (P(M−2) / P_rif − 1) × 100   [%, 2 decimali, mai sotto zero]
 *
 * - P(M−2): prezzo medio mensile nazionale del gasolio auto alla pompa (tasse incluse), rilevato dal
 *   Ministero (MASE), del mese che viene due mesi prima del mese di fatturazione.
 * - P_rif: la media mensile dello stesso dato a dicembre 2010 (il «31/12/2010» della regola).
 *
 * Ricostruita il 01/12/2026 confrontando la regola del vecchio sito con i valori pubblicati dal 2011:
 * 131 mesi su 159 identici al centesimo. Il riferimento è scritto qui come costante e non riletto dal CSV,
 * così un'eventuale revisione dei dati storici del Ministero non sposta tutti i valori.
 */
final class FuelSurchargeCalculator
{
    /** €/l — media mensile MASE del gasolio auto, dicembre 2010 (1.286,38 €/1000 l). Da confermare con l'azienda. */
    public const REFERENCE_PRICE = 1.28638;

    /** Quota dell'aumento percentuale che diventa supplemento. */
    public const SHARE = 0.30;

    /** Il valore del mese M usa i prezzi del mese M−2. */
    public const PRICE_LAG_MONTHS = 2;

    public function priceMonthFor(BillingMonth $billingMonth): BillingMonth
    {
        return $billingMonth->addMonths(-self::PRICE_LAG_MONTHS);
    }

    public function billingMonthFor(BillingMonth $priceMonth): BillingMonth
    {
        return $priceMonth->addMonths(self::PRICE_LAG_MONTHS);
    }

    /** Supplemento in percentuale (es. 22.4 = 22,40%) dato il prezzo medio del gasolio in €/l. */
    public function fromPrice(float $pricePerLitre): float
    {
        $increasePercent = ($pricePerLitre / self::REFERENCE_PRICE - 1) * 100;

        return round(max(0.0, self::SHARE * $increasePercent), 2);
    }

    /** Supplemento del mese di fatturazione, o null se il prezzo del mese M−2 non è ancora pubblicato. */
    public function forMonth(BillingMonth $billingMonth, DieselPriceSeries $prices): ?float
    {
        $price = $prices->get($this->priceMonthFor($billingMonth));

        return $price === null ? null : $this->fromPrice($price);
    }
}
