<?php

namespace App\Filament\Resources\CalcMethods\Pages;

use App\Filament\Resources\CalcMethods\CalcMethodResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCalcMethod extends EditRecord
{
    protected static string $resource = CalcMethodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
