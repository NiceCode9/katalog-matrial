<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_render(): void
    {
        $this->seed(DatabaseSeeder::class);
        $product = Product::active()->firstOrFail();

        foreach (['/', '/katalog', '/katalog/'.$product->slug, '/kalkulator', '/layanan', '/keranjang', '/rfq'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_price_list_pdf_renders(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/katalog/pricelist')->assertOk()->assertHeader('content-type', 'application/pdf');
    }
}
