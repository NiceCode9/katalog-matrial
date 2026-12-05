<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $lowStock = Product::query()
            ->active()
            ->withSum('stocks as stock_total', 'qty')
            ->get()
            ->filter(fn (Product $product): bool => (float) ($product->stock_total ?? 0) <= (float) $product->min_stock)
            ->count();

        return [
            Stat::make('RFQ Baru', (string) Inquiry::query()->where('status', 'baru')->count())
                ->description('Menunggu tindak lanjut')
                ->color('warning'),
            Stat::make('Produk Aktif', (string) Product::query()->active()->count())
                ->description('Tampil di katalog')
                ->color('success'),
            Stat::make('Stok Kritis', (string) $lowStock)
                ->description('Total stok <= stok minimum')
                ->color($lowStock > 0 ? 'danger' : 'success'),
        ];
    }
}
