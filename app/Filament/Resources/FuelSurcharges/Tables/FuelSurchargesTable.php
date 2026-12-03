<?php

namespace App\Filament\Resources\FuelSurcharges\Tables;

use App\Models\FuelSurcharge;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FuelSurchargesTable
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
                    ->formatStateUsing(fn (FuelSurcharge $record) => $record->label())
                    ->weight(FontWeight::Medium)
                    ->sortable(),
                // il valore in vigore (quello del sito); se sovrascritto, sotto c'è la formula
                TextColumn::make('value')
                    ->label('Fuel Surcharge')
                    ->state(fn (FuelSurcharge $record) => $record->value)
                    ->formatStateUsing(fn (?float $state) => FuelSurcharge::formatPercent($state).' %')
                    ->description(fn (FuelSurcharge $record) => $record->isOverridden()
                        ? 'formula '.FuelSurcharge::formatPercent($record->formula_value).' %'
                        : null)
                    ->weight(FontWeight::Bold)
                    ->color('primary')
                    ->extraAttributes(['class' => 'papagni-num']),
                TextColumn::make('override_value')
                    ->label('')
                    ->state(fn (FuelSurcharge $record) => $record->isOverridden() ? 'Modificato' : null)
                    ->badge()
                    ->color('warning')
                    ->tooltip(fn (FuelSurcharge $record) => $record->override_note),
            ])
            ->filters([
                SelectFilter::make('year')
                    ->label('Anno')
                    ->options(fn () => FuelSurcharge::query()->orderByDesc('month')->pluck('month')
                        ->map(fn ($m) => $m->year)->unique()->mapWithKeys(fn ($y) => [$y => $y])->all())
                    ->query(fn (Builder $query, array $data) => $query->when($data['value'], fn ($q, $y) => $q->whereYear('month', $y))),
                Filter::make('overridden')
                    ->label('Solo modificati')
                    ->toggle()
                    ->query(fn (Builder $query) => $query->whereNotNull('override_value')),
            ])
            ->recordActions([
                EditAction::make()->label('Modifica'),
            ]);
    }
}
