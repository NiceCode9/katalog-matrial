<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_update_and_remove_cart_item(): void
    {
        $product = Product::factory()->create([
            'name' => 'Besi D13', 'slug' => 'besi-d13', 'base_price' => 1000,
        ]);

        $this->post('/keranjang', ['product_id' => $product->id, 'qty' => 2])
            ->assertRedirect('/keranjang');
        $this->get('/keranjang')->assertOk()->assertSee('Besi D13')->assertSee('Rp 2.000');

        $this->patch('/keranjang/'.$product->id, ['qty' => 5])->assertRedirect('/keranjang');
        $this->get('/keranjang')->assertSee('Rp 5.000');

        $this->delete('/keranjang/'.$product->id)->assertRedirect('/keranjang');
        $this->get('/keranjang')->assertDontSee('Besi D13');
    }

    public function test_header_shows_cart_count(): void
    {
        $product = Product::factory()->create();
        $this->withSession(['cart' => [$product->id => 3]]);

        $this->get('/katalog')->assertSee('data-cart-count="3"', false);
    }

    public function test_catalog_floating_cart_uses_session_totals(): void
    {
        $this->get('/katalog')->assertSee('Keranjang Proyek: 0 Item');

        $product = Product::factory()->create(['base_price' => 1000]);
        $this->withSession(['cart' => [$product->id => 3]]);

        $this->get('/katalog')
            ->assertSee('data-floating-cart-count="3"', false)
            ->assertSee('Keranjang Proyek: 3 Item')
            ->assertSee('Rp 3.000');
    }
}
