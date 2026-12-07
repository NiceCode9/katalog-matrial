<?php

namespace App\Filament\Resources\WorkTypes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WorkTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('icon'),
                Select::make('geometry_kind')
                    ->label('Jenis Geometri')
                    ->options([
                        'wall' => 'Dinding (panjang x tinggi x sisi)',
                        'floor' => 'Lantai / Area (panjang x lebar atau luas)',
                        'paint' => 'Pengecatan (panjang x tinggi x sisi)',
                        'concrete' => 'Beton (panjang x lebar x tebal)',
                    ])
                    ->helperText('Untuk paving atau area, pilih Lantai / Area dan buat input dengan role "area".')
                    ->required(),
                Select::make('basis_unit_code')
                    ->label('Satuan Dasar')
                    ->options([
                        'm2' => 'm² (luas)',
                        'm3' => 'm³ (volume)',
                    ])
                    ->required(),
                TextInput::make('default_wastage')
                    ->label('Wastage Default (%)')
                    ->required()
                    ->numeric()
                    ->default(10),
                Toggle::make('show_in_mini')
                    ->label('Tampil di Kalkulator Beranda')
                    ->required(),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
