<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSettings extends Page
{
    protected string $view = 'filament.pages.manage-settings';

    protected static ?string $slug = 'settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $title = 'Pengaturan Situs';

    protected static ?int $navigationSort = 1;

    /**
     * @var array<string, mixed>
     */
    public array $data = [];

    public function mount(): void
    {
        $defaults = [
            'site_name' => 'KaryaMaterial',
            'site_tagline' => 'Distributor Konstruksi',
            'hotline' => '0812-8899-KARYA',
            'whatsapp' => '6281288990000',
            'email' => 'procurement@karyamaterial.test',
            'address' => '',
            'hero_badge' => '',
            'hero_title' => '',
            'hero_title_accent' => '',
            'hero_subtitle' => '',
            'hero_cta_label' => '',
            'catalog_banner_title' => '',
            'rfq_email' => 'rfq@karyamaterial.test',
            'ppn_percent' => 11,
            'bundle_discount_percent' => 5,
        ];

        $this->data = collect($defaults)
            ->mapWithKeys(fn ($default, $key) => [$key => Setting::get($key, $default)])
            ->all();
    }

    public function save(): void
    {
        $this->validate([
            'data.ppn_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'data.bundle_discount_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'data.rfq_email' => ['required', 'email'],
        ]);

        foreach ($this->data as $key => $value) {
            Setting::set($key, $value);
        }

        Notification::make()
            ->title('Pengaturan disimpan')
            ->success()
            ->send();
    }
}
