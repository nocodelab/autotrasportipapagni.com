<?php

namespace App\Filament\Resources\ContactRequests\Pages;

use App\Filament\Resources\ContactRequests\ContactRequestResource;
use App\Models\ContactRequest;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListContactRequests extends ListRecords
{
    protected static ?string $title = 'Richieste di contatto';

    protected static string $resource = ContactRequestResource::class;

    public function getTabs(): array
    {
        return [
            'open' => Tab::make('Da gestire')
                ->badge(ContactRequest::whereNull('handled_at')->count() ?: null)
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNull('handled_at')),
            'handled' => Tab::make('Evase')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('handled_at')),
            'all' => Tab::make('Tutte'),
        ];
    }

    public function getDefaultActiveTab(): string|int|null
    {
        return 'open';
    }
}
