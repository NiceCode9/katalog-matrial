<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_and_content_tables_exist(): void
    {
        $tables = [
            'units', 'brands', 'categories', 'certifications', 'warehouses',
            'products', 'product_specs', 'product_certifications', 'price_tiers', 'stocks',
            'work_types', 'work_type_inputs', 'openings', 'calc_methods', 'calc_components',
            'inquiries', 'inquiry_items', 'fleets', 'settings', 'site_stats',
            'features', 'company_certifications', 'testimonials', 'projects', 'faqs',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ada");
        }
    }

    public function test_products_have_pricing_and_stock_columns(): void
    {
        foreach (['base_price', 'min_stock', 'badge_tone', 'standard_code', 'is_featured'] as $column) {
            $this->assertTrue(Schema::hasColumn('products', $column), "Kolom {$column} tidak ada");
        }

        $this->assertTrue(Schema::hasColumn('inquiries', 'submission_token'));
        $this->assertTrue(Schema::hasColumn('calc_components', 'rounding'));
        $this->assertTrue(Schema::hasColumn('units', 'is_discrete'));
    }

    public function test_image_url_columns_can_hold_long_template_urls(): void
    {
        foreach (['products', 'projects', 'fleets', 'testimonials'] as $table) {
            $this->assertSame('text', Schema::getColumnType($table, 'image'), "Kolom {$table}.image harus text");
        }
    }
}
