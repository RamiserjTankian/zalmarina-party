<?php

namespace App\Filament\Resources\CustomerEventBalances\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PosChargesRelationManager extends RelationManager
{
    protected static string $relationship = 'posCharges';

    protected static ?string $title = 'Historial de consumos';

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('item_name')
                    ->label('Producto')
                    ->searchable(),
                TextColumn::make('item_type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => $state === 'food' ? 'Alimento' : 'Bebida'),
                TextColumn::make('quantity')
                    ->label('Cantidad')
                    ->sortable(),
                TextColumn::make('unit_price')
                    ->label('Precio unitario')
                    ->money(fn ($record) => $record->currency ?? 'MXN')
                    ->sortable(),
                TextColumn::make('total')
                    ->label('Total')
                    ->money(fn ($record) => $record->currency ?? 'MXN')
                    ->sortable(),
                TextColumn::make('balance_after')
                    ->label('Saldo restante')
                    ->money(fn ($record) => $record->currency ?? 'MXN')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Cajero')
                    ->default('Sistema')
                    ->toggleable(),
            ]);
    }
}
