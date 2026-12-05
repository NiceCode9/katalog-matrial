<?php

namespace Tests\Unit;

use App\Models\PriceTier;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CartServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_normalizes_quantity_to_moq_and_rounding(): void
    {
        $cart = app(CartService::class);
        $a = Product::factory()->create(['moq' => 5, 'sell_rounding' => 1, 'base_price' => 1000]);
        $b = Product::factory()->create(['moq' => 1, 'sell_rounding' => 0.5, 'base_price' => 1000]);

        $cart->add($a, 2.2);
        $cart->add($b, 2.2);

        $this->assertSame(5.0, $cart->items()[$a->id]['qty']);
        $this->assertSame(2.5, $cart->items()[$b->id]['qty']);
    }

    public function test_uses_tier_price_exactly_at_boundary(): void
    {
        $cart = app(CartService::class);
        $product = Product::factory()->create(['base_price' => 1000]);
        PriceTier::factory()->for($product)->create(['min_qty' => 10, 'price' => 900]);

        $cart->add($product, 9);
        $this->assertSame(9000, $cart->subtotal());

        $cart->update($product, 10);
        $this->assertSame(9000, $cart->subtotal());
    }

    public function test_rejects_inactive_product(): void
    {
        $cart = app(CartService::class);
        $product = Product::factory()->create(['is_active' => false]);

        $this->expectException(ValidationException::class);
        $cart->add($product, 1);
    }

    public function test_drops_product_deactivated_after_being_added(): void
    {
        $cart = app(CartService::class);
        $product = Product::factory()->create(['is_active' => true]);

        $cart->add($product, 2);
        $product->update(['is_active' => false]);

        $this->assertCount(0, $cart->items());
    }
}
