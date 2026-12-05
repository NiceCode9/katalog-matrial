<?php

namespace App\Filament\Resources\CompanyCertifications\Pages;

use App\Filament\Resources\CompanyCertifications\CompanyCertificationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompanyCertifications extends ListRecords
{
    protected static string $resource = CompanyCertificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
