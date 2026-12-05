<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Unit;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
    }

    public function test_seeds_catalog_products_with_prices_and_tiers(): void
    {
        $besi = Product::where('sku', 'KS-DEF-13-12M')->firstOrFail();

        $this->assertSame(142000, $besi->base_price);
        $this->assertSame(134500, $besi->priceTiers()->where('min_qty', 100)->value('price'));
        $this->assertSame(850.0, (float) $besi->stocks()->sum('qty'));
    }

    public function test_seeds_units_with_display_metadata(): void
    {
        $sak = Unit::where('code', 'sak')->firstOrFail();

        $this->assertSame('Sak', $sak->symbol);
        $this->assertTrue($sak->is_discrete);
        $this->assertSame(0, $sak->decimals);
    }

    public function test_hebel_uses_pcs_base_and_m3_sell_unit(): void
    {
        $hebel = Product::where('sku', 'CTC-AAC-100MM')->firstOrFail();

        $this->assertSame('pcs', $hebel->baseUnit->code);
        $this->assertSame('m3', $hebel->sellUnit->code);
        $this->assertSame(83.33, (float) $hebel->sell_unit_qty);
    }
}
