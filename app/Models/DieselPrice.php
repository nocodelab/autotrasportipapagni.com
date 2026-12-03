<?php

namespace App\Models;

use App\Services\FuelSurcharge\BillingMonth;
use Illuminate\Database\Eloquent\Model;

/** Prezzo medio mensile del gasolio auto alla pompa, tasse incluse (fonte MASE). */
class DieselPrice extends Model
{
    protected $fillable = ['month', 'price'];

    protected function casts(): array
    {
        return [
            'month' => 'date',
            'price' => 'decimal:5',
        ];
    }

    public function billingMonth(): BillingMonth
    {
        return BillingMonth::fromDate($this->month);
    }
}
