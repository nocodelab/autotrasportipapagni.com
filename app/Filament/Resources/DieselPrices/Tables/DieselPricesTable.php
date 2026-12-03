<?php

namespace App\Filament\Resources\DieselPrices\Tables;

use App\Models\DieselPrice;
use App\Services\FuelSurcharge\FuelSurchargeCalculator;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DieselPricesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('month', 'desc')
            ->paginated([12, 24, 60, 'all'])
            ->defaultPaginationPageOption(24)
            ->columns([
                TextColumn::make('month')
                    ->label('Mese')
                    ->formatStateUsing(fn (DieselPrice $record) => $record->billingMonth()->label())
                    ->weight(FontWeight::Medium)
                    ->sortable(),
                TextColumn::make('price')
                    ->label('Prezzo medio')
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 5, ',', '.').' €/l')
                    ->extraAttributes(['class' => 'papagni-num'])
                    ->alignEnd()
                    ->sortable(),
                TextColumn::make('billing')
                    ->label('Mese di applicazione')
                    ->state(fn (DieselPrice $record) => $record->billingMonth()->addMonths(FuelSurchargeCalculator::PRICE_LAG_MONTHS)->label()),
                // il Fuel Surcharge che la formula dà con questo prezzo
                TextColumn::make('surcharge')
                    ->label('Fuel Surcharge')
                    ->state(fn (DieselPrice $record) => (new FuelSurchargeCalculator)->fromPrice((float) $record->price))
                    ->formatStateUsing(fn (float $state) => number_format($state, 2, ',', '.').' %')
                    ->weight(FontWeight::Bold)
                    ->color('primary')
                    ->extraAttributes(['class' => 'papagni-num'])
                    ->alignEnd(),
                TextColumn::make('updated_at')
                    ->label('Aggiornato')
                    ->dateTime('d/m/Y H:i')
                    ->color('gray')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('year')
                    ->label('Anno')
                    ->options(fn () => DieselPrice::query()->orderByDesc('month')->pluck('month')
                        ->map(fn ($m) => $m->year)->unique()->mapWithKeys(fn ($y) => [$y => $y])->all())
                    ->query(fn (Builder $query, array $data) => $query->when($data['value'], fn ($q, $y) => $q->whereYear('month', $y))),
            ]);
    }
}
