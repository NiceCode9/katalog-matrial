<?php

namespace App\Filament\Resources\Inquiries\Pages;

use App\Filament\Resources\Inquiries\InquiryResource;
use App\Models\Inquiry;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInquiry extends ViewRecord
{
    protected static string $resource = InquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadBoq')
                ->label('Unduh BoQ')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn (Inquiry $record): string => route('admin.inquiries.boq', $record))
                ->visible(fn (Inquiry $record): bool => filled($record->file_path))
                ->openUrlInNewTab(),
            EditAction::make(),
        ];
    }
}
