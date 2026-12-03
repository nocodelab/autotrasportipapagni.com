<?php

namespace App\Filament\Resources\DieselPrices;

use App\Filament\Resources\DieselPrices\Pages\ListDieselPrices;
use App\Filament\Resources\DieselPrices\Tables\DieselPricesTable;
use App\Models\DieselPrice;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

/** Prezzi medi mensili del gasolio dal MASE: sola lettura, li scrive la sincronizzazione giornaliera. */
class DieselPriceResource extends Resource
{
    protected static ?string $model = DieselPrice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowTrendingUp;

    protected static string|UnitEnum|null $navigationGroup = 'Fuel Surcharge';

    protected static ?string $navigationLabel = 'Prezzi del gasolio';

    protected static ?string $modelLabel = 'prezzo del gasolio';

    protected static ?string $pluralModelLabel = 'Prezzi del gasolio (MASE)';

    protected static ?string $breadcrumb = 'Prezzi del gasolio (MASE)';

    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return DieselPricesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDieselPrices::route('/'),
        ];
    }
}
