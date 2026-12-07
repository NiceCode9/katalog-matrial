<?php

namespace Tests\Unit;

use App\Models\CalcMethod;
use App\Models\Opening;
use App\Models\Product;
use App\Models\Setting;
use App\Models\WorkType;
use App\Services\CalculatorService;
use Database\Seeders\CalculatorSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, CalculatorSeeder::class]);
        Setting::set('ppn_percent', 11);
        Setting::set('bundle_discount_percent', 5);
    }

    private function calculate(string $work, string $method, array $inputs, float $wastage = 10): array
    {
        $workType = WorkType::where('slug', $work)->firstOrFail();
        $calcMethod = CalcMethod::where('work_type_id', $workType->id)->where('code', $method)->firstOrFail();

        return app(CalculatorService::class)->calculate($workType, $calcMethod, $inputs, $wastage);
    }

    public function test_wall_hebel_default_bom(): void
    {
        $wall = WorkType::where('slug', 'dinding-plesteran')->firstOrFail();
        $pintu = Opening::where('work_type_id', $wall->id)->where('label', 'Pintu')->firstOrFail();

        $result = $this->calculate('dinding-plesteran', 'hebel-thinbed', [
            'panjang' => 10, 'tinggi' => 3, 'sisi' => 2,
            'openings' => [$pintu->id => 1],
        ]);

        $this->assertEqualsWithDelta(58.2, $result['basis'], 0.001);
        $this->assertEqualsWithDelta(64.02, $result['basis_with_wastage'], 0.001);

        $hebel = collect($result['components'])->firstWhere('sku', 'CTC-AAC-100MM');
        $this->assertSame(534.0, $hebel['qty_base']);
        $this->assertEqualsWithDelta(6.408, $hebel['qty_sell'], 0.001);
        $this->assertSame('Truk CDD', $result['truck']['name']);
    }

    public function test_openings_larger_than_wall_produce_zero(): void
    {
        $wall = WorkType::where('slug', 'dinding-plesteran')->firstOrFail();
        $pintu = Opening::where('work_type_id', $wall->id)->where('label', 'Pintu')->firstOrFail();

        $result = $this->calculate('dinding-plesteran', 'hebel-thinbed', [
            'panjang' => 2, 'tinggi' => 2, 'sisi' => 1,
            'openings' => [$pintu->id => 3],
        ]);

        $this->assertSame(0.0, $result['basis']);
        $this->assertSame(0, $result['subtotal']);
        $this->assertSame(0, $result['grand_total']);
        $this->assertNull($result['truck']);
    }

    public function test_zero_basis_ignores_component_min_qty(): void
    {
        $wall = WorkType::where('slug', 'dinding-plesteran')->firstOrFail();
        $pintu = Opening::where('work_type_id', $wall->id)->where('label', 'Pintu')->firstOrFail();
        $method = CalcMethod::where('work_type_id', $wall->id)->where('code', 'hebel-thinbed')->firstOrFail();
        $product = Product::where('sku', 'CTC-AAC-100MM')->firstOrFail();

        $method->components()->where('product_id', $product->id)->update(['min_qty' => 5]);

        $result = $this->calculate('dinding-plesteran', 'hebel-thinbed', [
            'panjang' => 2, 'tinggi' => 2, 'sisi' => 1,
            'openings' => [$pintu->id => 3],
        ]);

        $this->assertSame(0.0, $result['basis']);
        $this->assertSame(0, $result['subtotal']);
        $this->assertNull($result['truck']);
    }

    public function test_paint_coats_scale_main_paint_only(): void
    {
        $two = $this->calculate('pengecatan', 'alkali-2cat', [
            'panjang' => 10, 'tinggi' => 5, 'sisi' => 2, 'lapis' => 2,
        ], 0);
        $three = $this->calculate('pengecatan', 'alkali-2cat', [
            'panjang' => 10, 'tinggi' => 5, 'sisi' => 2, 'lapis' => 3,
        ], 0);

        $mainTwo = collect($two['components'])->firstWhere('sku', 'CAT-PAIL');
        $mainThree = collect($three['components'])->firstWhere('sku', 'CAT-PAIL');
        $alkali = collect($three['components'])->firstWhere('sku', 'ALKALI-PAIL');

        $this->assertEqualsWithDelta(2.0, $mainTwo['qty_sell'], 0.001);
        $this->assertEqualsWithDelta(3.0, $mainThree['qty_sell'], 0.001);
        $this->assertEqualsWithDelta(1.0, $alkali['qty_sell'], 0.001);
    }

    public function test_concrete_uses_tier_price_above_boundary(): void
    {
        $result = $this->calculate('pengecoran-beton', 'k225', [
            'panjang' => 5, 'lebar' => 4, 'tebal' => 1.5,
        ], 5);

        $cement = collect($result['components'])->firstWhere('sku', 'SIG-PPC-40KG');
        $this->assertSame(49500, $cement['unit_price']);
    }

    public function test_floor_sell_unit_rounds_up_to_full_box(): void
    {
        $result = $this->calculate('lantai-keramik', 'granit-6060', [
            'panjang' => 5, 'lebar' => 4,
        ], 10);

        $granit = collect($result['components'])->firstWhere('sku', 'RMN-CALA-6060-GP');
        $this->assertSame(16.0, $granit['qty_sell']);
        $this->assertSame(185000, $granit['unit_price']);
    }

    public function test_floor_uses_area_input_when_present(): void
    {
        $paving = WorkType::create([
            'slug' => 'paving-uji',
            'name' => 'Paving Uji',
            'geometry_kind' => 'floor',
            'basis_unit_code' => 'm2',
            'default_wastage' => 5,
        ]);
        $paving->inputs()->create([
            'code' => 'luas', 'label' => 'Luas Paving', 'role' => 'area',
            'min_value' => 1, 'max_value' => 1000, 'step' => 0.1, 'default_value' => 10,
        ]);
        $method = $paving->methods()->create([
            'code' => 'standar', 'name' => 'Paving Standar', 'is_default' => true, 'is_active' => true,
        ]);

        $result = app(CalculatorService::class)->calculate($paving, $method, ['luas' => 25], 10);

        $this->assertEqualsWithDelta(25.0, $result['basis'], 0.001);
        $this->assertEqualsWithDelta(27.5, $result['basis_with_wastage'], 0.001);
    }
}
