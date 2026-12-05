<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InquiryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data RFQ')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('code')->label('Kode RFQ'),
                        TextEntry::make('type')->label('Tipe')->badge(),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'baru' => 'warning',
                                'diproses' => 'info',
                                'penawaran' => 'primary',
                                'selesai' => 'success',
                                'batal' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('source')->label('Sumber'),
                        TextEntry::make('company_name')->label('Perusahaan')->placeholder('—'),
                        TextEntry::make('pic_name')->label('PIC'),
                        TextEntry::make('phone')->label('WhatsApp'),
                        TextEntry::make('email')->label('Email'),
                        TextEntry::make('project_name')->label('Proyek')->placeholder('—'),
                        TextEntry::make('project_value_range')->label('Estimasi Nilai')->placeholder('—'),
                        TextEntry::make('payment_pref')->label('Preferensi Pembayaran')->placeholder('—'),
                        TextEntry::make('created_at')->label('Masuk')->dateTime('d M Y H:i'),
                        TextEntry::make('file_name')->label('Lampiran BoQ')->placeholder('Tidak ada'),
                        TextEntry::make('consented_at')->label('Persetujuan')->dateTime('d M Y H:i'),
                        TextEntry::make('handled_at')->label('Ditangani')->dateTime('d M Y H:i')->placeholder('Belum'),
                        TextEntry::make('internal_note')->label('Catatan Internal')->columnSpanFull()->placeholder('—'),
                    ]),
                Section::make('Pesan')
                    ->schema([
                        TextEntry::make('message')->label('Catatan')->placeholder('Tidak ada catatan tambahan.'),
                    ]),
            ]);
    }
}
