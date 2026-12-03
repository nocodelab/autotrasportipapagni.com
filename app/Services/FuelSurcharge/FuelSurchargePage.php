<?php

namespace App\Services\FuelSurcharge;

use App\Models\FuelSurcharge;
use Illuminate\Support\Collection;

/**
 * I dati della pagina Fuel Surcharge del sito, letti dal database: la tabella per anni, i due valori
 * in apertura e i mesi mancanti. È la logica di PageWriter dei prototipi, senza riscrivere l'HTML.
 */
class FuelSurchargePage
{
    /** anni in vista; gli altri si aprono con «Mostra tutti gli anni» */
    public const VISIBLE_YEARS = 4;

    /** @var array<string, float> "YYYY-MM" => % */
    private array $values;

    public function __construct(?Collection $surcharges = null)
    {
        $this->values = ($surcharges ?? FuelSurcharge::orderBy('month')->get(['month', 'formula_value', 'override_value']))
            ->filter(fn (FuelSurcharge $f) => $f->value !== null)
            ->mapWithKeys(fn (FuelSurcharge $f) => [$f->month->format('Y-m') => (float) $f->value])
            ->sortKeys()
            ->all();
    }

    public function isEmpty(): bool
    {
        return $this->values === [];
    }

    public function get(BillingMonth $month): ?float
    {
        return $this->values[$month->key()] ?? null;
    }

    public function firstYear(): int
    {
        return $this->isEmpty() ? (int) date('Y') : BillingMonth::fromKey(array_key_first($this->values))->year;
    }

    /**
     * Righe della tabella, dall'anno più recente.
     *
     * @return list<array{year: int, cells: list<array{short: string, name: string, value: ?float}>}>
     */
    public function rows(): array
    {
        if ($this->isEmpty()) {
            return [];
        }
        $last = BillingMonth::fromKey(array_key_last($this->values))->year;

        return array_map(fn (int $year) => [
            'year' => $year,
            'cells' => array_map(fn (int $m) => [
                'short' => BillingMonth::SHORT_NAMES[$m],
                'name' => ucfirst(BillingMonth::NAMES[$m]),
                'value' => $this->get(new BillingMonth($year, $m)),
            ], range(1, 12)),
        ], range($last, $this->firstYear()));
    }

    /**
     * I due valori in apertura: mese in corso e mese prossimo; se il prossimo non c'è ancora, il mese
     * scorso; se manca anche il mese in corso, gli ultimi due pubblicati. Lo script della pagina rifà lo
     * stesso conto con la data del browser.
     *
     * @return list<array{month: BillingMonth, label: string, value: float}>
     */
    public function hero(BillingMonth $today): array
    {
        if ($this->isEmpty()) {
            return [];
        }
        $months = array_map(BillingMonth::fromKey(...), array_keys($this->values));

        if ($this->get($today) !== null) {
            $next = $today->addMonths(1);
            $before = array_values(array_filter($months, fn (BillingMonth $m) => $m->isBefore($today)));
            $pairs = [
                [$today, 'Mese in corso'],
                $this->get($next) !== null ? [$next, 'Mese prossimo'] : [end($before) ?: null, 'Mese scorso'],
            ];
        } else {
            $pairs = [
                [$months[count($months) - 1], 'Ultimo valore pubblicato'],
                [$months[count($months) - 2] ?? null, 'Mese precedente'],
            ];
        }

        return array_values(array_filter(array_map(
            fn (array $p) => $p[0] === null ? null : ['month' => $p[0], 'label' => $p[1], 'value' => $this->get($p[0])],
            $pairs,
        )));
    }

    /**
     * I buchi tra il primo e l'ultimo valore, dal più recente, a parole:
     * «il 2024», «ottobre–dicembre 2023», «luglio 2020–febbraio 2021», «dicembre 2012».
     *
     * @return list<string>
     */
    public function missingRanges(): array
    {
        if ($this->isEmpty()) {
            return [];
        }
        $ranges = [];
        $start = null;
        $last = BillingMonth::fromKey(array_key_last($this->values));
        for ($m = BillingMonth::fromKey(array_key_first($this->values)); ! $last->isBefore($m); $m = $m->addMonths(1)) {
            if ($this->get($m) === null) {
                $start ??= $m;
            } elseif ($start !== null) {
                $ranges[] = [$start, $m->addMonths(-1)];
                $start = null;
            }
        }

        $parts = [];
        foreach (array_reverse($ranges) as [$from, $to]) {
            // gli anni interi si nominano da soli; il resto resta un intervallo unico
            $tail = [];
            while ($to->month === 12 && ! $to->addMonths(-11)->isBefore($from)) {
                $tail[] = "il {$to->year}";
                $to = $to->addMonths(-12);
            }
            $head = [];
            while ($from->month === 1 && ! $to->isBefore($from->addMonths(11))) {
                $head[] = "il {$from->year}";
                $from = $from->addMonths(12);
            }
            $middle = $to->isBefore($from) ? [] : [self::range($from, $to)];
            array_push($parts, ...$tail, ...$middle, ...array_reverse($head));
        }

        return $parts;
    }

    public function missingSentence(): ?string
    {
        $items = $this->missingRanges();
        if ($items === []) {
            return null;
        }
        $last = array_pop($items);

        return 'Mancano '.($items === [] ? $last : implode(', ', $items).' e '.$last).': da ricevere dall’azienda.';
    }

    public static function format(?float $value): string
    {
        return $value === null ? '—' : number_format($value, 2, ',', '');
    }

    private static function range(BillingMonth $from, BillingMonth $to): string
    {
        $name = fn (BillingMonth $m) => BillingMonth::NAMES[$m->month];

        return match (true) {
            $from->equals($to) => $name($from).' '.$from->year,
            $from->year === $to->year => $name($from).'–'.$name($to).' '.$to->year,
            default => $name($from).' '.$from->year.'–'.$name($to).' '.$to->year,
        };
    }
}
