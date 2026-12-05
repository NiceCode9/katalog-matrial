<?php

namespace App\Filament\Resources\Units\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Satuan')
                    ->columns(2)
                    ->schema([
                        TextInput::make('code')
                            ->label('Kode')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(16),
                        TextInput::make('symbol')
                            ->label('Simbol')
                            ->required()
                            ->maxLength(8),
                        TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('decimals')
                            ->label('Jumlah Desimal')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_discrete')
                            ->label('Satuan Diskret (pcs/sak/btg)')
                            ->default(true),
                    ]),
            ]);
    }
}
