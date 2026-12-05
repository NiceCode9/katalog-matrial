<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_content_pages(): void
    {
        $admin = User::factory()->create();

        foreach (['/admin/settings', '/admin/faqs', '/admin/testimonials', '/admin/projects', '/admin/work-types', '/admin/calc-methods'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_setting_get_and_set(): void
    {
        Setting::set('hero_title', 'Judul Baru');

        $this->assertSame('Judul Baru', Setting::get('hero_title'));
        $this->assertSame('default', Setting::get('tidak-ada', 'default'));
    }
}
