<?php

namespace App\Filament\Resources\WorkTypes;

use App\Filament\Resources\WorkTypes\Pages\CreateWorkType;
use App\Filament\Resources\WorkTypes\Pages\EditWorkType;
use App\Filament\Resources\WorkTypes\Pages\ListWorkTypes;
use App\Filament\Resources\WorkTypes\RelationManagers\InputsRelationManager;
use App\Filament\Resources\WorkTypes\RelationManagers\MethodsRelationManager;
use App\Filament\Resources\WorkTypes\RelationManagers\OpeningsRelationManager;
use App\Filament\Resources\WorkTypes\Schemas\WorkTypeForm;
use App\Filament\Resources\WorkTypes\Tables\WorkTypesTable;
use App\Models\WorkType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class WorkTypeResource extends Resource
{
    protected static ?string $model = WorkType::class;

    protected static string|UnitEnum|null $navigationGroup = 'Kalkulator';

    protected static ?string $modelLabel = 'Jenis Pekerjaan';

    protected static ?string $pluralModelLabel = 'Jenis Pekerjaan';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalculator;

    public static function form(Schema $schema): Schema
    {
        return WorkTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkTypesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            InputsRelationManager::class,
            OpeningsRelationManager::class,
            MethodsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWorkTypes::route('/'),
            'create' => CreateWorkType::route('/create'),
            'edit' => EditWorkType::route('/{record}/edit'),
        ];
    }
}
