<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_four_public_pages_render_with_shared_header_and_footer(): void
    {
        foreach (['/' => 'KaryaMaterial', '/katalog' => 'Katalog', '/kalkulator' => 'Kalkulator', '/layanan' => 'Layanan'] as $url => $text) {
            $this->get($url)
                ->assertOk()
                ->assertSee('Hotline Proyek: 0812-8899-KARYA')
                ->assertSee($text);
        }
    }

    public function test_header_search_posts_to_catalog(): void
    {
        $this->get('/')->assertSee('action="'.url('/katalog').'"', false);
    }
}
