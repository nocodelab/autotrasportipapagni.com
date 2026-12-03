<?php

namespace App\Filament\Resources\FuelSurcharges\Pages;

use App\Console\Commands\SyncFuelSurcharge;
use App\Filament\Resources\FuelSurcharges\FuelSurchargeResource;
use App\Filament\Resources\FuelSurcharges\Widgets\FuelSurchargeOverview;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Artisan;

class ListFuelSurcharges extends ListRecords
{
    protected static string $resource = FuelSurchargeResource::class;

    protected ?string $subheading = 'Valori calcolati con la formula sui prezzi MASE, aggiornati ogni giorno. Sovrascrivibili dalla scheda del mese.';

    protected function getHeaderWidgets(): array
    {
        return [FuelSurchargeOverview::class];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sync')
                ->label('Sincronizza ora')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('gray')
                ->action(function () {
                    Artisan::call('fuel-surcharge:sync');
                    $last = SyncFuelSurcharge::lastSync();

                    Notification::make()
                        ->status($last['ok'] ?? false ? 'success' : 'danger')
                        ->title($last['ok'] ?? false ? 'Sincronizzazione completata' : 'Sincronizzazione non riuscita')
                        ->body($last['message'] ?? null)
                        ->send();
                }),
        ];
    }
}
