<?php

namespace App\Filament\Resources\ContactRequests\Tables;

use App\Filament\Resources\ContactRequests\ContactRequestResource;
use App\Models\ContactRequest;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ContactRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordUrl(fn (ContactRequest $record) => ContactRequestResource::getUrl('view', ['record' => $record]))
            ->columns([
                TextColumn::make('created_at')
                    ->label('Ricevuta')
                    ->dateTime('d/m/Y H:i')
                    ->description(fn (ContactRequest $record) => $record->created_at->diffForHumans())
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (ContactRequest $record) => $record->typeLabel())
                    ->color(fn (string $state) => $state === ContactRequest::TYPE_QUOTE ? 'primary' : 'info'),
                TextColumn::make('locale')
                    ->label('Lingua')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (string $state) => strtoupper($state))
                    ->tooltip(fn (ContactRequest $record) => $record->localeLabel()),
                TextColumn::make('nome')
                    ->label('Richiedente')
                    ->weight(fn (ContactRequest $record) => $record->isHandled() ? FontWeight::Normal : FontWeight::SemiBold)
                    ->description(fn (ContactRequest $record) => $record->azienda)
                    ->searchable(['nome', 'azienda']),
                TextColumn::make('email')
                    ->label('Contatti')
                    ->description(fn (ContactRequest $record) => $record->telefono)
                    ->copyable()
                    ->copyMessage('E-mail copiata')
                    ->searchable(['email', 'telefono']),
                TextColumn::make('servizio')
                    ->label('Servizio')
                    ->placeholder('—')
                    ->description(fn (ContactRequest $record) => $record->route())
                    ->wrap(),
                TextColumn::make('handled_at')
                    ->label('Stato')
                    ->badge()
                    ->state(fn (ContactRequest $record) => $record->isHandled() ? 'Evasa' : 'Da gestire')
                    ->color(fn (string $state) => $state === 'Evasa' ? 'success' : 'warning')
                    ->tooltip(fn (ContactRequest $record) => $record->handled_at?->format('d/m/Y H:i')),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipo')
                    ->options([ContactRequest::TYPE_QUOTE => 'Preventivo', ContactRequest::TYPE_CONTACT => 'Contatto']),
                SelectFilter::make('locale')
                    ->label('Lingua')
                    ->options(array_map(fn (array $l) => $l['name'], config('site.supported_locales'))),
                SelectFilter::make('servizio')
                    ->label('Servizio')
                    ->options(array_combine(ContactRequest::SERVICES, ContactRequest::SERVICES)),
                Filter::make('created_at')
                    ->label('Periodo')
                    ->schema([
                        DatePicker::make('from')->label('Dal'),
                        DatePicker::make('until')->label('Al'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'], fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                        ->when($data['until'], fn ($q, $d) => $q->whereDate('created_at', '<=', $d))),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->label('Apri'),
                    ContactRequestResource::replyAction(),
                    ContactRequestResource::toggleHandledAction(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markHandled')
                        ->label('Segna come evase')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->action(fn (Collection $records) => $records->each->update(['handled_at' => now()]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make()
                        ->modalDescription('Eliminazione definitiva delle richieste selezionate e dei dati personali.'),
                ]),
            ]);
    }
}
