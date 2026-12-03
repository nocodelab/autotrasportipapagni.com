<?php

namespace App\Services\FuelSurcharge;

use App\Models\DieselPrice;
use App\Models\FuelSurcharge;
use Illuminate\Support\Facades\DB;

/**
 * Sincronizzazione giornaliera (comando fuel-surcharge:sync):
 *
 *  1. scarica dal MASE i prezzi medi mensili del gasolio e li salva in diesel_prices;
 *  2. aggiorna la formula dei mesi non ancora cominciati (il mese in corso e quelli già passati sono
 *     bloccati: una revisione del Ministero non cambia un valore già in fattura). Una formula mancante
 *     si riempie sempre;
 *  3. crea i mesi che mancano, fino a dove arrivano i prezzi (con i prezzi di ottobre si calcola dicembre).
 *
 * Non tocca mai le sovrascritture dell'admin.
 */
class FuelSurchargeSync
{
    public function __construct(
        private readonly MaseClient $mase,
        private readonly FuelSurchargeCalculator $calculator = new FuelSurchargeCalculator,
    ) {}

    public function run(): SyncResult
    {
        $prices = $this->mase->fetchMonthlyDieselPrices();

        return DB::transaction(fn () => $this->apply($prices));
    }

    public function apply(DieselPriceSeries $prices): SyncResult
    {
        // 1. prezzi del gasolio
        $pricesChanged = 0;
        $stored = DieselPrice::all()->keyBy(fn (DieselPrice $p) => $p->month->format('Y-m'));
        foreach ($prices->all() as $key => $price) {
            $row = $stored->get($key) ?? new DieselPrice(['month' => self::date(BillingMonth::fromKey($key))]);
            $row->price = round($price, 5);
            if (! $row->exists || $row->isDirty('price')) {
                $row->save();
                $pricesChanged++;
            }
        }

        // 2. formula dei mesi non ancora bloccati (o senza formula)
        $formulaUpdated = 0;
        foreach (FuelSurcharge::all() as $surcharge) {
            if ($surcharge->isLocked() && $surcharge->formula_value !== null) {
                continue;
            }
            $price = $prices->get($this->calculator->priceMonthFor($surcharge->billingMonth()));
            if ($price === null) {
                continue;
            }
            $surcharge->formula_value = $this->calculator->fromPrice($price);
            $surcharge->diesel_price = round($price, 5);
            if ($surcharge->isDirty()) {
                $surcharge->save();
                $formulaUpdated++;
            }
        }

        // 3. mesi mancanti fino all'ultimo calcolabile
        $created = [];
        $last = $this->calculator->billingMonthFor($prices->latestMonth());
        $first = FuelSurcharge::min('month');
        $from = $first === null ? $last : BillingMonth::fromKey(substr((string) $first, 0, 7));
        $existing = FuelSurcharge::pluck('month')->map(fn ($m) => $m->format('Y-m'))->flip();

        for ($month = $from; ! $last->isBefore($month); $month = $month->addMonths(1)) {
            if ($existing->has($month->key())) {
                continue;
            }
            $price = $prices->get($this->calculator->priceMonthFor($month));
            if ($price === null) {
                continue;
            }
            $created[] = FuelSurcharge::create([
                'month' => self::date($month),
                'formula_value' => $this->calculator->fromPrice($price),
                'diesel_price' => round($price, 5),
            ]);
        }

        return new SyncResult($prices->latestMonth(), $pricesChanged, $formulaUpdated, $created);
    }

    public static function date(BillingMonth $month): string
    {
        return $month->key().'-01';
    }
}
