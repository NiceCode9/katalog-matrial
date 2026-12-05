<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('category'),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('image')
                    ->label('URL Gambar')
                    ->url(),
                TextInput::make('status_label'),
                Repeater::make('specs')
                    ->label('Spesifikasi')
                    ->schema([
                        TextInput::make('label')->label('Label')->required(),
                        TextInput::make('value')->label('Nilai')->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Textarea::make('footer_note')
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
