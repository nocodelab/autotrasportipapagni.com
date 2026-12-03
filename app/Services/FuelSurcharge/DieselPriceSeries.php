<?php

declare(strict_types=1);

namespace App\Services\FuelSurcharge;

use UnexpectedValueException;

/**
 * Prezzi medi mensili del gasolio auto in €/l, indicizzati per mese ("YYYY-MM").
 * Si costruisce dal CSV mensile del MASE (vedi MaseClient).
 */
final class DieselPriceSeries
{
    private const DIESEL_PRODUCT_CODE = 2;

    /** Fuori da questo intervallo (€/l) il dato è certamente sbagliato: meglio fermarsi che pubblicarlo. */
    private const MIN_PLAUSIBLE = 0.3;

    private const MAX_PLAUSIBLE = 5.0;

    /** @param array<string, float> $prices "YYYY-MM" => €/l */
    public function __construct(private array $prices)
    {
        ksort($this->prices);
    }

    /**
     * CSV del MASE: ANNO,CODICE_MESE,NOME_MESE,CODICE_PRODOTTO,NOME_PRODOTTO,PREZZO,IVA,ACCISA,NETTO
     * PREZZO è in €/1000 litri, in formato italiano ("1.286,38").
     */
    public static function fromMaseCsv(string $csv): self
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($csv));
        $header = str_getcsv(array_shift($lines), ',', '"', '');

        foreach (['ANNO', 'CODICE_MESE', 'CODICE_PRODOTTO', 'PREZZO'] as $column) {
            if (! in_array($column, $header, true)) {
                throw new UnexpectedValueException("CSV MASE: manca la colonna {$column}. Il formato è cambiato?");
            }
        }

        $prices = [];
        foreach ($lines as $n => $line) {
            if (trim($line) === '') {
                continue;
            }
            $row = array_combine($header, array_pad(str_getcsv($line, ',', '"', ''), count($header), ''));
            if ((int) $row['CODICE_PRODOTTO'] !== self::DIESEL_PRODUCT_CODE || trim($row['PREZZO']) === '') {
                continue;
            }

            $month = new BillingMonth((int) $row['ANNO'], (int) $row['CODICE_MESE']);
            $price = self::parseItalianNumber($row['PREZZO']) / 1000;

            if ($price < self::MIN_PLAUSIBLE || $price > self::MAX_PLAUSIBLE) {
                throw new UnexpectedValueException(sprintf(
                    'CSV MASE, riga %d: prezzo del gasolio di %s non plausibile (%.5f €/l).',
                    $n + 2, $month->label(), $price,
                ));
            }
            $prices[$month->key()] = $price;
        }

        if ($prices === []) {
            throw new UnexpectedValueException('CSV MASE: nessun prezzo del gasolio auto trovato.');
        }

        return new self($prices);
    }

    /** "1.286,38" → 1286.38 · "1.088" → 1088 (il punto è sempre il separatore delle migliaia). */
    public static function parseItalianNumber(string $value): float
    {
        $normalized = str_replace(['.', ','], ['', '.'], trim($value));
        if (! is_numeric($normalized)) {
            throw new UnexpectedValueException("Numero non valido: \"{$value}\"");
        }

        return (float) $normalized;
    }

    public function get(BillingMonth $month): ?float
    {
        return $this->prices[$month->key()] ?? null;
    }

    public function latestMonth(): BillingMonth
    {
        return BillingMonth::fromKey(array_key_last($this->prices));
    }

    /** @return array<string, float> */
    public function all(): array
    {
        return $this->prices;
    }
}
