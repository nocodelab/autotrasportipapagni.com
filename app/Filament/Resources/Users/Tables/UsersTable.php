<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Nome')->weight('semibold')->searchable()->sortable(),
                TextColumn::make('email')->label('E-mail')->copyable()->copyMessage('E-mail copiata')->searchable(),
                IconColumn::make('receives_communications')->label('Ricevi comunicazioni')->boolean()->alignCenter(),
            ])
            ->recordActions([
                EditAction::make()->label('Modifica'),
            ]);
    }
}
