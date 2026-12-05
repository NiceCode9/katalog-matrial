<?php

namespace App\Filament\Resources\Inquiries\RelationManagers;

use App\Support\Rupiah;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Item Permintaan';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product_name')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('product_name')
                    ->label('Produk')
                    ->searchable(),
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),
                TextColumn::make('qty')
                    ->label('Qty')
                    ->numeric(),
                TextColumn::make('unit')
                    ->label('Satuan'),
                TextColumn::make('unit_price')
                    ->label('Harga Satuan')
                    ->formatStateUsing(fn (int $state): string => Rupiah::format($state)),
                TextColumn::make('tier_label')
                    ->label('Tier')
                    ->placeholder('—'),
            ]);
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
