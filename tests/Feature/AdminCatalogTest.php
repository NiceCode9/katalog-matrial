<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_product_list(): void
    {
        $admin = User::factory()->create();
        Product::factory()->create(['name' => 'Besi D13']);

        $this->actingAs($admin)->get('/admin/products')
            ->assertOk()
            ->assertSee('Besi D13');
    }

    public function test_admin_can_open_product_create_form(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->get('/admin/products/create')->assertOk();
    }
}
