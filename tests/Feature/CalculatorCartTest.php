<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\WorkType;
use App\Services\CartService;
use Database\Seeders\CalculatorSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorCartTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, CalculatorSeeder::class]);
    }

    private function wallPayload(): array
    {
        $wall = WorkType::where('slug', 'dinding-plesteran')->firstOrFail();
        $pintu = $wall->openings()->where('label', 'Pintu')->firstOrFail();

        return [
            'work' => 'dinding-plesteran', 'method' => 'hebel-thinbed', 'wastage' => 10,
            'inputs' => ['panjang' => 10, 'tinggi' => 3, 'sisi' => 2],
            'openings' => [$pintu->id => 1],
        ];
    }

    public function test_adds_all_bom_components_to_cart(): void
    {
        $this->post('/kalkulator/keranjang', $this->wallPayload())
            ->assertRedirect('/keranjang');

        $items = app(CartService::class)->items();
        $this->assertCount(3, $items);
        $hebel = $items[Product::where('sku', 'CTC-AAC-100MM')->value('id')];
        $this->assertGreaterThanOrEqual(6.408, $hebel['qty']);
    }

    public function test_downloads_bom_pdf_after_calculation(): void
    {
        $this->postJson('/kalkulator/hitung', $this->wallPayload())->assertOk();

        $this->get('/kalkulator/pdf')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_pdf_without_calculation_redirects_back(): void
    {
        $this->get('/kalkulator/pdf')->assertRedirect('/kalkulator');
    }
}
