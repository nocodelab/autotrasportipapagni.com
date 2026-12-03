<?php

declare(strict_types=1);

namespace App\Services\FuelSurcharge;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Scarica i prezzi medi mensili del gasolio auto dagli open data del Ministero dell'Ambiente e della
 * Sicurezza Energetica (MASE). Endpoint pubblico, senza autenticazione.
 */
class MaseClient
{
    public const MONTHLY_DIESEL_CSV =
        'https://sisen.mase.gov.it/dgsaie/api/v1/monthly-prices/2/export?format=CSV&lang=it';

    public function fetchMonthlyDieselPrices(): DieselPriceSeries
    {
        return DieselPriceSeries::fromMaseCsv($this->fetchMonthlyDieselCsv());
    }

    public function fetchMonthlyDieselCsv(): string
    {
        $response = Http::timeout(30)
            ->retry(3, 2000, throw: false)
            ->withUserAgent('autotrasportipapagni.com fuel-surcharge')
            ->get(self::MONTHLY_DIESEL_CSV);

        if (! $response->successful()) {
            throw new RuntimeException("MASE non raggiungibile (HTTP {$response->status()}): ".self::MONTHLY_DIESEL_CSV);
        }

        // il CSV è in ISO-8859-1; le colonne che usiamo sono ASCII, ma lo riportiamo comunque in UTF-8
        return mb_convert_encoding($response->body(), 'UTF-8', 'ISO-8859-1');
    }
}
