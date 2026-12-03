<?php

namespace App\Filament\Resources\FuelSurcharges\Pages;

use App\Filament\Resources\FuelSurcharges\FuelSurchargeResource;
use App\Models\FuelSurcharge;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

/**
 * @property FuelSurcharge $record
 */
class EditFuelSurcharge extends EditRecord
{
    protected static string $resource = FuelSurchargeResource::class;

    public function getTitle(): string
    {
        return "Fuel Surcharge di {$this->record->label()}";
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('backToFormula')
                ->label('Ripristina formula')
                ->icon(Heroicon::OutlinedArrowUturnLeft)
                ->color('gray')
                ->visible(fn () => $this->record->isOverridden() && $this->record->formula_value !== null)
                ->requiresConfirmation()
                ->modalHeading('Ripristinare il valore della formula?')
                ->modalDescription(fn () => sprintf(
                    'Fuel Surcharge di %s: da %s %% a %s %%. Effetto immediato sul sito.',
                    $this->record->label(),
                    FuelSurcharge::formatPercent($this->record->override_value),
                    FuelSurcharge::formatPercent($this->record->formula_value),
                ))
                ->action(function () {
                    $this->record->update(['override_value' => null, 'override_note' => null]);
                    $this->fillForm();
                    Notification::make()->success()->title('Valore della formula ripristinato')->send();
                }),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // interruttore spento: nessuna sovrascrittura
        if (! ($this->data['overridden'] ?? false)) {
            $data['override_value'] = null;
            $data['override_note'] = null;
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
