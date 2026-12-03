<?php

namespace App\Filament\Resources\ContactRequests;

use App\Filament\Resources\ContactRequests\Pages\ListContactRequests;
use App\Filament\Resources\ContactRequests\Pages\ViewContactRequest;
use App\Filament\Resources\ContactRequests\Schemas\ContactRequestInfolist;
use App\Filament\Resources\ContactRequests\Tables\ContactRequestsTable;
use App\Models\ContactRequest;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/** Richieste arrivate dai moduli del sito (contatto rapido in home, preventivo in Contatti). */
class ContactRequestResource extends Resource
{
    protected static ?string $model = ContactRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Sito';

    protected static ?string $navigationLabel = 'Richieste di contatto';

    protected static ?string $modelLabel = 'richiesta';

    protected static ?string $pluralModelLabel = 'Richieste di contatto';

    protected static ?string $breadcrumb = 'Richieste di contatto';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'nome';

    public static function getRecordTitle(?Model $record): string
    {
        return $record instanceof ContactRequest ? "{$record->typeLabel()} di {$record->nome}" : 'Richiesta';
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['nome', 'azienda', 'email', 'telefono'];
    }

    public static function getNavigationBadge(): ?string
    {
        $open = ContactRequest::whereNull('handled_at')->count();

        return $open > 0 ? (string) $open : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Da gestire';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return ContactRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContactRequestsTable::configure($table);
    }

    /** Segna come evasa / riapri: stessa azione in tabella e nella scheda. */
    public static function toggleHandledAction(): Action
    {
        return Action::make('toggleHandled')
            ->label(fn (ContactRequest $record) => $record->isHandled() ? 'Riapri' : 'Segna come evasa')
            ->icon(fn (ContactRequest $record) => $record->isHandled() ? Heroicon::OutlinedArrowUturnLeft : Heroicon::OutlinedCheckCircle)
            ->color(fn (ContactRequest $record) => $record->isHandled() ? 'gray' : 'success')
            ->action(fn (ContactRequest $record) => $record->update(['handled_at' => $record->isHandled() ? null : now()]));
    }

    /** Rispondi: apre il programma di posta con il destinatario e l'oggetto già scritti. */
    public static function replyAction(): Action
    {
        return Action::make('reply')
            ->label('Rispondi')
            ->icon(Heroicon::OutlinedEnvelope)
            ->color('primary')
            ->url(fn (ContactRequest $record) => 'mailto:'.$record->email.'?subject='.rawurlencode(
                ($record->isQuote() ? 'Il vostro preventivo' : 'La vostra richiesta').' — Autotrasporti Papagni'
            ));
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContactRequests::route('/'),
            'view' => ViewContactRequest::route('/{record}'),
        ];
    }
}
