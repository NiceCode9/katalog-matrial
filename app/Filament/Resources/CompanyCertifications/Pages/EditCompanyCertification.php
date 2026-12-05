<?php

namespace App\Filament\Resources\CompanyCertifications\Pages;

use App\Filament\Resources\CompanyCertifications\CompanyCertificationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCompanyCertification extends EditRecord
{
    protected static string $resource = CompanyCertificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
