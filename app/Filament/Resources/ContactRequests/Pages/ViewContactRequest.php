<?php

namespace App\Filament\Resources\ContactRequests\Pages;

use App\Filament\Resources\ContactRequests\ContactRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;

class ViewContactRequest extends ViewRecord
{
    protected static string $resource = ContactRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ContactRequestResource::replyAction(),
            ContactRequestResource::toggleHandledAction(),
            DeleteAction::make()
                ->modalDescription('Eliminazione definitiva della richiesta e dei dati personali.'),
        ];
    }
}
