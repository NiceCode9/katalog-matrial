<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Tindak Lanjut')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'baru' => 'Baru',
                                'diproses' => 'Diproses',
                                'penawaran' => 'Penawaran',
                                'selesai' => 'Selesai',
                                'batal' => 'Batal',
                            ])
                            ->required(),
                        Textarea::make('internal_note')
                            ->label('Catatan Internal')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
