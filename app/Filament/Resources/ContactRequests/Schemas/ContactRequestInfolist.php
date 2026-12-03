<?php

namespace App\Filament\Resources\ContactRequests\Schemas;

use App\Models\ContactRequest;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $quote = fn (ContactRequest $record) => $record->isQuote();

        return $schema
            ->columns(3)
            ->components([
                Section::make('Richiedente')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('nome')->label('Nome e cognome')->weight('semibold'),
                        TextEntry::make('azienda')->label('Azienda')->placeholder('—'),
                        TextEntry::make('email')->label('E-mail')->copyable()->url(fn (ContactRequest $record) => "mailto:{$record->email}"),
                        TextEntry::make('telefono')->label('Telefono')->placeholder('—')->copyable()
                            ->url(fn (ContactRequest $record) => $record->telefono ? 'tel:'.preg_replace('/[^\d+]/', '', $record->telefono) : null),
                    ]),

                Section::make('Stato')
                    ->columnSpan(1)
                    ->schema([
                        TextEntry::make('type')->label('Tipo')->badge()
                            ->formatStateUsing(fn (ContactRequest $record) => $record->typeLabel())
                            ->color(fn (string $state) => $state === ContactRequest::TYPE_QUOTE ? 'primary' : 'info'),
                        TextEntry::make('created_at')->label('Ricevuta')->dateTime('d/m/Y H:i'),
                        TextEntry::make('locale')->label('Lingua del sito')
                            ->formatStateUsing(fn (ContactRequest $record) => $record->localeLabel())
                            ->helperText(fn (ContactRequest $record) => $record->locale === 'it' ? null : 'Rispondere in questa lingua'),
                        TextEntry::make('handled_at')->label('Evasa')->dateTime('d/m/Y H:i')->placeholder('Da gestire'),
                    ]),

                Section::make('Spedizione')
                    ->columnSpan(2)
                    ->columns(3)
                    ->visible($quote)
                    ->schema([
                        TextEntry::make('servizio')->label('Servizio')->placeholder('—')->columnSpanFull(),
                        TextEntry::make('ritiro')->label('Ritiro'),
                        TextEntry::make('consegna')->label('Consegna'),
                        TextEntry::make('data_ritiro')->label('Data di ritiro')->date('d/m/Y')->placeholder('—'),
                        TextEntry::make('merce')->label('Tipo di merce')->placeholder('—'),
                        TextEntry::make('quantita')->label('Pallet o colli')->placeholder('—'),
                        TextEntry::make('peso')->label('Peso in kg')->placeholder('—'),
                        TextEntry::make('frequenza')->label('Frequenza')
                            ->formatStateUsing(fn (?string $state) => $state === 'ricorrente' ? 'Ricorrente' : 'Spedizione singola'),
                        IconEntry::make('adr')->label('Merce pericolosa (ADR)')->boolean(),
                        IconEntry::make('haccp')->label('Merce alimentare (HACCP)')->boolean(),
                    ]),

                Section::make(fn (ContactRequest $record) => $record->isQuote() ? 'Note' : 'Messaggio')
                    ->columnSpan(2)
                    ->schema([
                        TextEntry::make('servizio')->label('Servizio')->placeholder('—')->hidden($quote),
                        TextEntry::make('messaggio')->hiddenLabel()->placeholder('Nessun messaggio')
                            ->formatStateUsing(fn (?string $state) => $state ? nl2br(e($state)) : null)->html(),
                    ]),

                Section::make('Tracciabilità')
                    ->columnSpan(1)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('privacy_accepted_at')->label('Consenso privacy')->dateTime('d/m/Y H:i')->placeholder('Non previsto (modulo rapido)'),
                        TextEntry::make('notified_at')->label('E-mail all’azienda')->dateTime('d/m/Y H:i')->placeholder('Non inviata'),
                        TextEntry::make('recaptcha_score')->label('Punteggio reCAPTCHA')->placeholder('Verifica non attiva'),
                        TextEntry::make('page_url')->label('Pagina')->placeholder('—'),
                        TextEntry::make('ip_address')->label('Indirizzo IP')->placeholder('—'),
                        TextEntry::make('user_agent')->label('Browser')->placeholder('—')->size('xs')->color('gray'),
                    ]),
            ]);
    }
}
