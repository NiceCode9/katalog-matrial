<?php

namespace App\Services;

use App\Models\PriceTier;
use App\Models\Product;

class PricingService
{
    /**
     * @return array{unit_price: int, tier_label: ?string}
     */
    public function priceForQty(Product $product, float $qty): array
    {
        $tier = PriceTier::query()
            ->where('product_id', $product->id)
            ->where('min_qty', '<=', $qty)
            ->orderByDesc('min_qty')
            ->first();

        return [
            'unit_price' => $tier?->price ?? $product->base_price,
            'tier_label' => $tier?->label,
        ];
    }

    public function lineTotal(Product $product, float $qty): int
    {
        return (int) round($this->priceForQty($product, $qty)['unit_price'] * $qty);
    }
}
