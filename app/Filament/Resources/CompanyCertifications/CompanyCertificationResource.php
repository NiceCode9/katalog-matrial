<?php

namespace App\Filament\Resources\CompanyCertifications;

use App\Filament\Resources\CompanyCertifications\Pages\CreateCompanyCertification;
use App\Filament\Resources\CompanyCertifications\Pages\EditCompanyCertification;
use App\Filament\Resources\CompanyCertifications\Pages\ListCompanyCertifications;
use App\Filament\Resources\CompanyCertifications\Schemas\CompanyCertificationForm;
use App\Filament\Resources\CompanyCertifications\Tables\CompanyCertificationsTable;
use App\Models\CompanyCertification;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CompanyCertificationResource extends Resource
{
    protected static ?string $model = CompanyCertification::class;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?string $modelLabel = 'Sertifikasi Perusahaan';

    protected static ?string $pluralModelLabel = 'Sertifikasi Perusahaan';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    public static function form(Schema $schema): Schema
    {
        return CompanyCertificationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CompanyCertificationsTable::configure($table);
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
            'index' => ListCompanyCertifications::route('/'),
            'create' => CreateCompanyCertification::route('/create'),
            'edit' => EditCompanyCertification::route('/{record}/edit'),
        ];
    }
}
