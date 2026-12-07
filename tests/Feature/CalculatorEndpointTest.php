<?php

namespace Tests\Feature;

use App\Models\WorkType;
use Database\Seeders\CalculatorSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorEndpointTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, CalculatorSeeder::class]);
    }

    public function test_calculates_wall_payload(): void
    {
        $wall = WorkType::where('slug', 'dinding-plesteran')->firstOrFail();
        $pintu = $wall->openings()->where('label', 'Pintu')->firstOrFail();

        $this->postJson('/kalkulator/hitung', [
            'work' => 'dinding-plesteran',
            'method' => 'hebel-thinbed',
            'wastage' => 10,
            'inputs' => ['panjang' => 10, 'tinggi' => 3, 'sisi' => 2],
            'openings' => [$pintu->id => 1],
        ])->assertOk()
            ->assertJsonPath('basis', 58.2)
            ->assertJsonStructure(['components', 'subtotal', 'grand_total', 'truck']);
    }

    public function test_rejects_missing_input_and_foreign_method(): void
    {
        $floor = WorkType::where('slug', 'lantai-keramik')->firstOrFail();
        $wallMethod = $floor->methods()->first();

        $this->postJson('/kalkulator/hitung', [
            'work' => 'dinding-plesteran',
            'method' => $wallMethod->code,
            'inputs' => [],
        ])->assertStatus(422)->assertJsonValidationErrors(['method', 'inputs.panjang']);
    }

    public function test_calculator_page_renders_dynamic_config(): void
    {
        $this->get('/kalkulator?work=dinding-plesteran')
            ->assertOk()
            ->assertSee('id="calculator-config"', false)
            ->assertSee('hebel-thinbed');
    }

    public function test_calculates_area_based_work_type(): void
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
        $paving->methods()->create([
            'code' => 'standar', 'name' => 'Paving Standar', 'is_default' => true, 'is_active' => true,
        ]);

        $this->postJson('/kalkulator/hitung', [
            'work' => 'paving-uji',
            'method' => 'standar',
            'inputs' => ['luas' => 24],
        ])->assertOk()->assertJsonPath('basis', 24);
    }
}
