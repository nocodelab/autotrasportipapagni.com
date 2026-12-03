<?php

namespace App\Models;

use App\Services\FuelSurcharge\BillingMonth;
use App\Services\FuelSurcharge\FuelSurchargeCalculator;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Fuel Surcharge di un mese di fatturazione.
 *
 * La verità è la formula (formula_value, calcolata dai prezzi MASE del mese M−2). L'admin può
 * sovrascriverla (override_value, con il motivo in override_note): sul sito e in fattura va il valore
 * sovrascritto se c'è, altrimenti la formula. È l'attributo calcolato «value».
 *
 * La formula di un mese si blocca quando il mese comincia: da lì la sincronizzazione non la cambia più,
 * anche se il Ministero rivede i prezzi (vedi isLocked()).
 *
 * @property-read float|null $value
 */
class FuelSurcharge extends Model
{
    protected $fillable = ['month', 'formula_value', 'override_value', 'override_note', 'diesel_price'];

    protected function casts(): array
    {
        return [
            'month' => 'date',
            'formula_value' => 'float',
            'override_value' => 'float',
            'diesel_price' => 'float',
        ];
    }

    /** Il valore in vigore: quello dell'admin se c'è, altrimenti la formula. */
    protected function value(): Attribute
    {
        return Attribute::get(fn () => $this->override_value ?? $this->formula_value);
    }

    public function isOverridden(): bool
    {
        return $this->override_value !== null;
    }

    /** Mese già cominciato: la formula è bloccata. */
    public function isLocked(): bool
    {
        return $this->month->lte(now()->startOfMonth());
    }

    public function billingMonth(): BillingMonth
    {
        return BillingMonth::fromDate($this->month);
    }

    /** Mese dei prezzi del gasolio usato dalla formula (M−2). */
    public function priceMonth(): Carbon
    {
        return $this->month->copy()->subMonthsNoOverflow(FuelSurchargeCalculator::PRICE_LAG_MONTHS);
    }

    /** "Dicembre 2026" */
    public function label(): string
    {
        return $this->billingMonth()->label();
    }

    public static function formatPercent(?float $value): string
    {
        return $value === null ? '—' : number_format($value, 2, ',', '.');
    }
}
