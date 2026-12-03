<?php

namespace App\Filament\Resources\FuelSurcharges\Widgets;

use App\Console\Commands\SyncFuelSurcharge;
use App\Models\FuelSurcharge;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class FuelSurchargeOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = null;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $now = now()->startOfMonth();
        $current = FuelSurcharge::whereDate('month', $now)->first();
        $next = FuelSurcharge::whereDate('month', $now->copy()->addMonthNoOverflow())->first();
        $sync = SyncFuelSurcharge::lastSync();

        $stat = fn (?FuelSurcharge $fs, Carbon $month, string $label) => Stat::make($label, $fs ? FuelSurcharge::formatPercent($fs->value).' %' : '—')
            ->description($fs
                ? ucfirst($month->translatedFormat('F Y')).($fs->isOverridden() ? ' · modificato' : ' · formula')
                : ucfirst($month->translatedFormat('F Y')).' · in attesa dei prezzi MASE di '.$month->copy()->subMonthsNoOverflow(2)->translatedFormat('F'))
            ->color($fs ? 'primary' : 'gray');

        return [
            $stat($current, $now, 'Mese in corso'),
            $stat($next, $now->copy()->addMonthNoOverflow(), 'Mese prossimo'),
            Stat::make('Ultima sincronizzazione', $sync ? Carbon::parse($sync['at'])->diffForHumans() : 'Mai')
                ->description($sync ? ($sync['ok'] ? 'Riuscita' : 'Non riuscita: '.str($sync['message'])->limit(60)) : null)
                ->descriptionIcon($sync && ! $sync['ok'] ? 'heroicon-m-exclamation-triangle' : null)
                ->color($sync && ! $sync['ok'] ? 'danger' : 'gray'),
        ];
    }
}
