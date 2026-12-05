<?php

namespace App\Filament\Resources\Fleets;

use App\Filament\Resources\Fleets\Pages\CreateFleet;
use App\Filament\Resources\Fleets\Pages\EditFleet;
use App\Filament\Resources\Fleets\Pages\ListFleets;
use App\Filament\Resources\Fleets\Schemas\FleetForm;
use App\Filament\Resources\Fleets\Tables\FleetsTable;
use App\Models\Fleet;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FleetResource extends Resource
{
    protected static ?string $model = Fleet::class;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?string $modelLabel = 'Armada';

    protected static ?string $pluralModelLabel = 'Armada';

    protected static ?int $navigationSort = 7;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    public static function form(Schema $schema): Schema
    {
        return FleetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FleetsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFleets::route('/'),
            'create' => CreateFleet::route('/create'),
            'edit' => EditFleet::route('/{record}/edit'),
        ];
    }
}
