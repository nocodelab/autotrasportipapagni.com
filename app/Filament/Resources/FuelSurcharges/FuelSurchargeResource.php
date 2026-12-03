<?php

namespace App\Filament\Resources\FuelSurcharges;

use App\Filament\Resources\FuelSurcharges\Pages\EditFuelSurcharge;
use App\Filament\Resources\FuelSurcharges\Pages\ListFuelSurcharges;
use App\Filament\Resources\FuelSurcharges\Schemas\FuelSurchargeForm;
use App\Filament\Resources\FuelSurcharges\Tables\FuelSurchargesTable;
use App\Filament\Resources\FuelSurcharges\Widgets\FuelSurchargeOverview;
use App\Models\FuelSurcharge;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class FuelSurchargeResource extends Resource
{
    protected static ?string $model = FuelSurcharge::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Fuel Surcharge';

    protected static ?string $navigationLabel = 'Valori mensili';

    protected static ?string $modelLabel = 'valore del Fuel Surcharge';

    protected static ?string $pluralModelLabel = 'Fuel Surcharge';

    protected static ?string $breadcrumb = 'Fuel Surcharge';

    protected static ?int $navigationSort = 1;

    public static function getRecordTitle(?Model $record): string
    {
        return $record instanceof FuelSurcharge ? "Fuel Surcharge di {$record->label()}" : 'Fuel Surcharge';
    }

    /** I mesi li crea solo la sincronizzazione con il MASE. */
    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return FuelSurchargeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FuelSurchargesTable::configure($table);
    }

    public static function getWidgets(): array
    {
        return [FuelSurchargeOverview::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFuelSurcharges::route('/'),
            'edit' => EditFuelSurcharge::route('/{record}/edit'),
        ];
    }
}
