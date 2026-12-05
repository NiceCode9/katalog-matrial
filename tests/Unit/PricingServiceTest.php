<?php

namespace Tests\Unit;

use App\Models\PriceTier;
use App\Models\Product;
use App\Services\PricingService;
use App\Support\Rupiah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingServiceTest extends TestCase
{
    use RefreshDatabase;

    private function productWithTier(): Product
    {
        $product = Product::factory()->create(['base_price' => 142000]);
        PriceTier::factory()->for($product)->create(['min_qty' => 100, 'price' => 134500]);
        PriceTier::factory()->for($product)->create(['min_qty' => 500, 'price' => 130000]);

        return $product;
    }

    public function test_below_first_tier_uses_base_price(): void
    {
        $result = app(PricingService::class)->priceForQty($this->productWithTier(), 99.99);

        $this->assertSame(142000, $result['unit_price']);
        $this->assertNull($result['tier_label']);
    }

    public function test_exactly_at_tier_boundary_uses_tier_price(): void
    {
        $result = app(PricingService::class)->priceForQty($this->productWithTier(), 100);

        $this->assertSame(134500, $result['unit_price']);
        $this->assertSame('Grosir', $result['tier_label']);
    }

    public function test_uses_highest_matching_tier(): void
    {
        $result = app(PricingService::class)->priceForQty($this->productWithTier(), 600);

        $this->assertSame(130000, $result['unit_price']);
    }

    public function test_line_total_multiplies_integer_price(): void
    {
        $product = $this->productWithTier();

        $this->assertSame(13450000, app(PricingService::class)->lineTotal($product, 100));
    }

    public function test_rupiah_format(): void
    {
        $this->assertSame('Rp 142.000', Rupiah::format(142000));
        $this->assertSame('Rp 0', Rupiah::format(0));
    }
}
