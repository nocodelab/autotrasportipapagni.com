<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Accesso')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nome')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('E-mail')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            // password nuova: il browser non ci mette quella salvata (sporcherebbe il form e,
                            // salvando, la darebbe all'utente che si sta modificando)
                            ->autocomplete('new-password')
                            // parte da '' e non da null: il browser la manda come stringa vuota e altrimenti
                            // l'avviso «modifiche non salvate» scatta anche senza aver toccato niente
                            ->afterStateHydrated(fn (TextInput $component) => $component->state(''))
                            ->minLength(8)
                            ->required(fn (string $operation) => $operation === 'create')
                            ->dehydrated(fn (?string $state) => filled($state))
                            ->helperText(fn (string $operation) => $operation === 'edit' ? 'Lasciare vuoto per non modificarla.' : null),
                    ]),
                Section::make('Comunicazioni')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('receives_communications')
                            ->label('Ricevi comunicazioni')
                            ->helperText('Avvisi del backend via e-mail (es. nuovo Fuel Surcharge).'),
                    ]),
            ]);
    }
}
