<?php

namespace App\Filament\Resources\CalcMethods\Pages;

use App\Filament\Resources\CalcMethods\CalcMethodResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCalcMethods extends ListRecords
{
    protected static string $resource = CalcMethodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
