<?php

namespace Tests\Feature;

use App\Models\CalcMethod;
use App\Models\Category;
use App\Models\Product;
use App\Models\WorkType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_relations(): void
    {
        $product = Product::factory()->create();

        $this->assertInstanceOf(Category::class, $product->category);
        $this->assertNotNull($product->baseUnit);
        $this->assertNotNull($product->sellUnit);
        $this->assertCount(0, $product->specs);
    }

    public function test_work_type_relations(): void
    {
        $workType = WorkType::factory()->create();
        $method = CalcMethod::factory()->for($workType)->create();

        $this->assertTrue($workType->methods->contains($method));
        $this->assertSame('wall', $workType->geometry_kind);
    }

    public function test_active_scope_excludes_inactive_products(): void
    {
        Product::factory()->create(['is_active' => false]);
        Product::factory()->create(['is_active' => true]);

        $this->assertSame(1, Product::active()->count());
    }
}
