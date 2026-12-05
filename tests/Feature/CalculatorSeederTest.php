<?php

namespace Tests\Feature;

use App\Models\CalcComponent;
use App\Models\Fleet;
use App\Models\Opening;
use App\Models\Product;
use App\Models\WorkType;
use Database\Seeders\CalculatorSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, CalculatorSeeder::class]);
    }

    public function test_wall_has_three_methods_and_default(): void
    {
        $wall = WorkType::where('slug', 'dinding-plesteran')->firstOrFail();

        $this->assertSame(3, $wall->methods()->count());
        $this->assertSame('hebel-thinbed', $wall->methods()->where('is_default', true)->value('code'));
        $this->assertSame(2, Opening::where('work_type_id', $wall->id)->count());
        $this->assertGreaterThanOrEqual(3, $wall->methods()->first()->components()->count());
    }

    public function test_all_calculator_components_point_to_seeded_products(): void
    {
        $skus = CalcComponent::with('product')->get()->pluck('product.sku')->unique();

        foreach ($skus as $sku) {
            $this->assertNotNull(Product::where('sku', $sku)->first(), "Produk {$sku} hilang");
        }
    }

    public function test_four_fleets_are_seeded(): void
    {
        $this->assertSame(4, Fleet::count());
        $this->assertSame(20.0, (float) Fleet::orderByDesc('capacity_ton')->value('capacity_ton'));
    }
}
