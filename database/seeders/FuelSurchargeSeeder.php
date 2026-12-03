<?php

namespace Database\Seeders;

use App\Models\DieselPrice;
use App\Models\FuelSurcharge;
use App\Services\FuelSurcharge\FuelSurchargeCalculator;
use App\Services\FuelSurcharge\FuelSurchargeSync;
use Illuminate\Database\Seeder;

/**
 * Storico del Fuel Surcharge dal 2011 (database/data/fuel-surcharge-storico.json, lo stesso dello
 * strumento restyling/fuel-surcharge dei prototipi).
 *
 * Prima scarica i prezzi MASE (serve la rete), poi per ogni mese dello storico salva la formula e,
 * solo dove il valore pubblicato si scosta dalla formula di almeno 0,05 punti, lo registra come
 * sovrascrittura dell'admin. Aggiunge solo i mesi che non ci sono: rilanciarlo non tocca nulla.
 */
class FuelSurchargeSeeder extends Seeder
{
    private const THRESHOLD = 0.05;

    public const IMPORT_NOTE = 'Valore pubblicato sul vecchio sito, diverso dalla formula.';

    public function run(FuelSurchargeSync $sync, FuelSurchargeCalculator $calculator): void
    {
        $sync->run(); // prezzi del gasolio (e i mesi più recenti)

        $data = json_decode(file_get_contents(database_path('data/fuel-surcharge-storico.json')), true, flags: JSON_THROW_ON_ERROR);
        $prices = DieselPrice::all()->keyBy(fn (DieselPrice $p) => $p->month->format('Y-m'));
        $existing = FuelSurcharge::pluck('month')->map(fn ($m) => $m->format('Y-m'))->flip();
        $added = $overridden = 0;

        foreach ($data['valori'] as $key => $entry) {
            if ($existing->has($key)) {
                continue;
            }
            $surcharge = new FuelSurcharge(['month' => "{$key}-01"]);
            $price = $prices->get($surcharge->priceMonth()->format('Y-m'))?->price;
            $formula = $price === null ? null : $calculator->fromPrice((float) $price);
            $published = (float) $entry['value'];

            $surcharge->fill(['formula_value' => $formula, 'diesel_price' => $price === null ? null : (float) $price]);
            if ($formula === null || abs($published - $formula) >= self::THRESHOLD) {
                $surcharge->fill(['override_value' => $published, 'override_note' => self::IMPORT_NOTE]);
                $overridden++;
            }
            $surcharge->save();
            $added++;
        }

        $this->command?->info("Fuel Surcharge: {$added} mesi aggiunti dallo storico, {$overridden} con il valore pubblicato diverso dalla formula.");
    }
}
