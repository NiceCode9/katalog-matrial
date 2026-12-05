<?php

namespace Tests\Feature;

use App\Models\Faq;
use Database\Seeders\CalculatorSeeder;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicesPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, CalculatorSeeder::class, ContentSeeder::class]);
    }

    public function test_services_page_shows_content_and_rfq_form(): void
    {
        $faq = Faq::firstOrFail();

        $this->get('/layanan')
            ->assertOk()
            ->assertSee($faq->question)
            ->assertSee('id="rfq-form"', false)
            ->assertSee('action="'.route('rfq.store').'"', false)
            ->assertSee('name="submission_token"', false);
    }
}
