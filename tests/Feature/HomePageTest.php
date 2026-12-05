<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SiteStat;
use App\Models\Testimonial;
use Database\Seeders\CalculatorSeeder;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, CalculatorSeeder::class, ContentSeeder::class]);
    }

    public function test_home_shows_featured_products_and_stats(): void
    {
        $featured = Product::where('is_featured', true)->firstOrFail();
        $stat = SiteStat::where('section', 'hero')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee($featured->name)
            ->assertSee($stat->value)
            ->assertSee('data-mini-calculator', false);
    }

    public function test_home_shows_category_and_testimonial(): void
    {
        $testimonial = Testimonial::firstOrFail();
        $category = Category::orderBy('sort_order')->firstOrFail();

        $this->get('/')->assertSee($testimonial->name)->assertSee($category->name);
    }

    public function test_home_uses_site_settings(): void
    {
        Setting::set('hotline', '0812-UJI-SETTING');
        Setting::set('hero_title', 'Judul Uji Setting');
        Setting::set('hero_title_accent', 'Aksen Uji Setting');

        $this->get('/')
            ->assertSee('0812-UJI-SETTING')
            ->assertSee('Judul Uji Setting')
            ->assertSee('Aksen Uji Setting');
    }

    public function test_primary_cta_links_point_to_rfq(): void
    {
        $this->get('/')->assertSee('href="'.route('rfq.create').'"', false);
        $this->get('/katalog')->assertSee('href="'.route('rfq.create').'"', false);
    }
}
