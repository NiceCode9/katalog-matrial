<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Certification;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_filters_by_category_and_search(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['sku' => 'AAA-001', 'name' => 'Alpha']);
        Product::factory()->create(['sku' => 'BBB-002', 'name' => 'Beta']);

        $this->get('/katalog?category='.$category->slug.'&q=Alpha')
            ->assertOk()
            ->assertSee('AAA-001')
            ->assertDontSee('BBB-002');
    }

    public function test_filters_by_brand_certification_and_warehouse(): void
    {
        $brand = Brand::factory()->create();
        $cert = Certification::factory()->create(['type' => 'sni']);
        $warehouse = Warehouse::factory()->create();
        $match = Product::factory()->for($brand)->create(['sku' => 'MATCH-1']);
        $match->certifications()->attach($cert);
        Stock::factory()->for($match)->for($warehouse)->create(['qty' => 5]);
        Product::factory()->create(['sku' => 'OTHER-1']);

        $this->get('/katalog?brand='.$brand->slug)->assertSee('MATCH-1')->assertDontSee('OTHER-1');
        $this->get('/katalog?certification=sni')->assertSee('MATCH-1')->assertDontSee('OTHER-1');
        $this->get('/katalog?warehouse='.$warehouse->id)->assertSee('MATCH-1')->assertDontSee('OTHER-1');
    }

    public function test_inactive_products_are_hidden(): void
    {
        Product::factory()->create(['sku' => 'AKTIF-1', 'is_active' => true]);
        Product::factory()->create(['sku' => 'MATI-1', 'is_active' => false]);

        $this->get('/katalog')->assertSee('AKTIF-1')->assertDontSee('MATI-1');
    }

    public function test_search_escapes_like_wildcards(): void
    {
        Product::factory()->create(['sku' => 'PLAIN-1', 'name' => 'Semen Biasa']);
        Product::factory()->create(['sku' => 'PCT-1', 'name' => 'Diskon 100% Semen']);

        $this->get('/katalog?q=%25')
            ->assertOk()
            ->assertDontSee('PCT-1');
    }

    public function test_sort_price_ascending_and_pagination(): void
    {
        Product::factory()->create(['sku' => 'MURAH-1', 'base_price' => 10000]);
        Product::factory()->create(['sku' => 'MAHAL-1', 'base_price' => 900000]);

        $this->get('/katalog?sort=price_asc')
            ->assertOk()
            ->assertSeeInOrder(['MURAH-1', 'MAHAL-1']);

        Product::factory()->count(13)->create();
        $response = $this->get('/katalog');
        $response->assertViewHas('products', fn ($products) => $products->count() === 12);
    }

    public function test_secondary_calculator_link_uses_real_work_slug(): void
    {
        $category = Category::factory()->create(['slug' => 'semen-mortar']);
        Product::factory()->for($category)->create(['sku' => 'SEMEN-1']);

        $this->get('/katalog')->assertSee('work=pengecoran-beton', false);
    }
}
