<?php

namespace App\Filament\Resources\CalcMethods;

use App\Filament\Resources\CalcMethods\Pages\CreateCalcMethod;
use App\Filament\Resources\CalcMethods\Pages\EditCalcMethod;
use App\Filament\Resources\CalcMethods\Pages\ListCalcMethods;
use App\Filament\Resources\CalcMethods\RelationManagers\ComponentsRelationManager;
use App\Filament\Resources\CalcMethods\Schemas\CalcMethodForm;
use App\Filament\Resources\CalcMethods\Tables\CalcMethodsTable;
use App\Models\CalcMethod;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CalcMethodResource extends Resource
{
    protected static ?string $model = CalcMethod::class;

    protected static string|UnitEnum|null $navigationGroup = 'Kalkulator';

    protected static ?string $modelLabel = 'Metode Kalkulasi';

    protected static ?string $pluralModelLabel = 'Metode Kalkulasi';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBeaker;

    public static function form(Schema $schema): Schema
    {
        return CalcMethodForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CalcMethodsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ComponentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCalcMethods::route('/'),
            'create' => CreateCalcMethod::route('/create'),
            'edit' => EditCalcMethod::route('/{record}/edit'),
        ];
    }
}
