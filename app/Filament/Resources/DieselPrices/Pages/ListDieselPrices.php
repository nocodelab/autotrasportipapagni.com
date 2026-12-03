<?php

namespace App\Filament\Resources\DieselPrices\Pages;

use App\Filament\Resources\DieselPrices\DieselPriceResource;
use App\Services\FuelSurcharge\MaseClient;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListDieselPrices extends ListRecords
{
    protected static ?string $title = 'Prezzi del gasolio (MASE)';

    protected static string $resource = DieselPriceResource::class;

    protected ?string $subheading = 'Prezzo medio mensile nazionale del gasolio auto, tasse incluse. Fonte: Ministero dell’Ambiente e della Sicurezza Energetica (MASE). Aggiornamento automatico giornaliero.';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('source')
                ->label('Fonte MASE')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(MaseClient::MONTHLY_DIESEL_CSV, shouldOpenInNewTab: true),
        ];
    }
}
