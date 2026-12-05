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
}
