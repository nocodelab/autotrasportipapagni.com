<?php

namespace App\Filament\Resources\FuelSurcharges\Schemas;

use App\Models\FuelSurcharge;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class FuelSurchargeForm
{
    public static function configure(Schema $schema): Schema
    {
        $percent = fn (?float $v) => $v === null ? '—' : FuelSurcharge::formatPercent($v).' %';

        return $schema
            ->columns(3)
            ->components([
                Section::make('Valore del mese')
                    ->description('Valore applicato in fattura e pubblicato sul sito. Sovrascrivere solo se l’azienda adotta un valore diverso dalla formula.')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        Toggle::make('overridden')
                            ->label('Sovrascrivi il valore della formula')
                            ->live()
                            ->dehydrated(false)
                            ->afterStateHydrated(fn (Toggle $component, ?FuelSurcharge $record) => $component->state($record?->isOverridden() ?? false))
                            ->columnSpanFull(),
                        TextInput::make('override_value')
                            ->label('Valore')
                            ->numeric()
                            ->inputMode('decimal')
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix('%')
                            ->visible(fn (Get $get) => $get('overridden'))
                            ->required(fn (Get $get) => $get('overridden')),
                        Textarea::make('override_note')
                            ->label('Motivo')
                            ->placeholder('Es. valore concordato con l’ufficio commerciale')
                            ->rows(3)
                            ->columnSpanFull()
                            ->visible(fn (Get $get) => $get('overridden'))
                            ->required(fn (Get $get) => $get('overridden')),
                        TextEntry::make('in_force')
                            ->label('In vigore')
                            ->state(fn (FuelSurcharge $record) => $percent($record->formula_value).' (formula)')
                            ->weight('semibold')
                            ->hidden(fn (Get $get) => $get('overridden')),
                    ]),

                Section::make('Formula')
                    ->description('Calcolato sul prezzo medio MASE del gasolio di due mesi prima.')
                    ->columnSpan(1)
                    ->schema([
                        TextEntry::make('diesel_price')
                            ->label(fn (FuelSurcharge $record) => 'Gasolio di '.$record->priceMonth()->translatedFormat('F Y'))
                            ->state(fn (FuelSurcharge $record) => $record->diesel_price === null
                                ? 'Non ancora pubblicato'
                                : number_format($record->diesel_price, 5, ',', '.').' €/l'),
                        TextEntry::make('formula_value')
                            ->label('Valore della formula')
                            ->state(fn (FuelSurcharge $record) => $percent($record->formula_value))
                            ->weight('semibold')
                            ->helperText(fn (FuelSurcharge $record) => $record->isLocked()
                                ? 'Bloccato: mese iniziato, revisioni MASE non applicate.'
                                : 'Aggiornato ogni giorno fino all’inizio del mese.'),
                    ]),
            ]);
    }
}
