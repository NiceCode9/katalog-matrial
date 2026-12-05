<?php

namespace App\Filament\Resources\Fleets\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FleetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('capacity_label')
                    ->required(),
                TextInput::make('capacity_ton')
                    ->required()
                    ->numeric(),
                TextInput::make('capacity_m3')
                    ->numeric(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('application'),
                TextInput::make('icon'),
                TextInput::make('image')
                    ->label('URL Gambar')
                    ->url(),
                Toggle::make('is_active')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
