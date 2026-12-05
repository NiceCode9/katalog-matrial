<?php

namespace Tests\Feature;

use Database\Seeders\CalculatorSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateMarkupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, CalculatorSeeder::class]);
    }

    public function test_home_has_hero_and_mini_calculator(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Hitung Kebutuhan Bahan Konstruksi Dalam 10 Detik')
            ->assertSee('Produk Terlaris &amp; Harga Grosir Kontraktor', false);
    }

    public function test_catalog_has_filters_and_products(): void
    {
        $this->get('/katalog')->assertOk()
            ->assertSee('Filter Spesifikasi')
            ->assertSee('Besi Beton Ulir D13');
    }

    public function test_calculator_has_bill_of_materials(): void
    {
        $this->get('/kalkulator')->assertOk()
            ->assertSee('Kalkulator Simulasi Kebutuhan Material Bangunan')
            ->assertSee('Bill of Materials (BOM)');
    }

    public function test_services_has_rfq_form(): void
    {
        $this->get('/layanan')->assertOk()
            ->assertSee('Pusat Penawaran Resmi (RFQ)')
            ->assertSee('id="rfq-form"', false);
    }
}
