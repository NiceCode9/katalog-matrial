<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_shows_product_detail(): void
    {
        Product::factory()->create([
            'slug' => 'besi-d13', 'name' => 'Besi D13', 'sku' => 'KS-DEF-13-12M',
            'base_price' => 142000, 'is_active' => true,
        ]);

        $this->get('/katalog/besi-d13')
            ->assertOk()
            ->assertSee('Besi D13')
            ->assertSee('KS-DEF-13-12M')
            ->assertSee('Rp 142.000');
    }

    public function test_inactive_product_returns_404(): void
    {
        Product::factory()->create(['slug' => 'mati', 'is_active' => false]);

        $this->get('/katalog/mati')->assertNotFound();
    }

    public function test_shows_related_products_from_same_category(): void
    {
        $product = Product::factory()->create(['slug' => 'utama']);
        Product::factory()->create(['slug' => 'terkait', 'sku' => 'REL-1', 'category_id' => $product->category_id]);
        Product::factory()->create(['slug' => 'lain', 'sku' => 'OTHER-9']);

        $this->get('/katalog/utama')
            ->assertSee('REL-1')
            ->assertDontSee('OTHER-9');
    }
}
