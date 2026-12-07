<?php

namespace App\Filament\Resources\WorkTypes\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InputsRelationManager extends RelationManager
{
    protected static string $relationship = 'inputs';

    protected static ?string $title = 'Input Dimensi';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required(),
                TextInput::make('label')
                    ->required(),
                Select::make('role')
                    ->label('Peran Input')
                    ->options([
                        'length' => 'Panjang',
                        'width' => 'Lebar',
                        'height' => 'Tinggi',
                        'thickness' => 'Ketebalan',
                        'sides' => 'Jumlah Sisi',
                        'coats' => 'Jumlah Lapis',
                        'area' => 'Luas Area (m²)',
                    ])
                    ->helperText('Gunakan "Luas Area" untuk paving atau pekerjaan yang dihitung langsung per m².')
                    ->required(),
                Select::make('unit_id')
                    ->relationship('unit', 'name'),
                TextInput::make('min_value')
                    ->numeric(),
                TextInput::make('max_value')
                    ->numeric(),
                TextInput::make('step')
                    ->numeric(),
                TextInput::make('default_value')
                    ->numeric(),
                TextInput::make('help'),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('code')
            ->columns([
                TextColumn::make('code')
                    ->searchable(),
                TextColumn::make('label')
                    ->searchable(),
                TextColumn::make('role')
                    ->searchable(),
                TextColumn::make('unit.name')
                    ->searchable(),
                TextColumn::make('min_value')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('max_value')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('step')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('default_value')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('help')
                    ->searchable(),
                TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
