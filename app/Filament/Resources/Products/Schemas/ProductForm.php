<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas')
                    ->columns(2)
                    ->schema([
                        TextInput::make('sku')
                            ->label('SKU')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('name')
                            ->label('Nama Produk')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? '')))
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('brand_id')
                            ->label('Merek')
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('certifications')
                            ->label('Sertifikasi')
                            ->relationship('certifications', 'name')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Foto Produk')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->visibility('public')
                            ->maxSize(5120),
                        TextInput::make('image')
                            ->label('URL Foto (fallback)')
                            ->url()
                            ->maxLength(2048),
                    ]),
                Section::make('Harga & Stok')
                    ->columns(2)
                    ->schema([
                        Select::make('base_unit_id')
                            ->label('Satuan Dasar')
                            ->relationship('baseUnit', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('sell_unit_id')
                            ->label('Satuan Jual')
                            ->relationship('sellUnit', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('sell_unit_qty')
                            ->label('Isi per Satuan Jual')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        TextInput::make('sell_rounding')
                            ->label('Pembulatan Jual')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        TextInput::make('moq')
                            ->label('Minimum Order')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        TextInput::make('base_price')
                            ->label('Harga Eceran')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),
                        TextInput::make('min_stock')
                            ->label('Stok Kritis')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        TextInput::make('weight_kg')
                            ->label('Berat')
                            ->numeric()
                            ->suffix('kg'),
                    ]),
                Section::make('Tampilan')
                    ->columns(2)
                    ->schema([
                        TextInput::make('badge_note')
                            ->label('Teks Badge')
                            ->maxLength(255),
                        Select::make('badge_tone')
                            ->label('Warna Badge')
                            ->options([
                                'success' => 'Success (hijau)',
                                'info' => 'Info (biru)',
                                'primary' => 'Primary',
                                'promo' => 'Promo',
                            ]),
                        TextInput::make('standard_code')
                            ->label('Standar Acuan')
                            ->maxLength(255),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0),
                        Select::make('is_featured')
                            ->label('Produk Unggulan')
                            ->options([1 => 'Ya', 0 => 'Tidak'])
                            ->default(0)
                            ->required(),
                        Select::make('is_active')
                            ->label('Status Aktif')
                            ->options([1 => 'Aktif', 0 => 'Nonaktif'])
                            ->default(1)
                            ->required(),
                    ]),
            ]);
    }
}
