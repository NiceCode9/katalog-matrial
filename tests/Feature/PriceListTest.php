<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PriceListTest extends TestCase
{
    use RefreshDatabase;

    public function test_downloads_pdf_with_products(): void
    {
        Product::factory()->create(['name' => 'Besi D13', 'is_active' => true]);

        $response = $this->get('/katalog/pricelist');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_empty_catalog_still_returns_pdf(): void
    {
        $this->get('/katalog/pricelist')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_filters_by_category(): void
    {
        Product::factory()->create(['name' => 'Semen', 'is_active' => true]);
        Product::factory()->create(['name' => 'Besi', 'is_active' => true]);

        $this->get('/katalog/pricelist?category='.(Product::first()->category->slug))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
