<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminInquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_download_boq(): void
    {
        $inquiry = Inquiry::factory()->create(['file_path' => 'boq/x.pdf']);
        $this->get('/admin/inquiries/'.$inquiry->id.'/boq')->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_and_download_boq(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('boq/x.pdf', 'pdf');
        $admin = User::factory()->create();
        $inquiry = Inquiry::factory()->create(['file_path' => 'boq/x.pdf', 'file_name' => 'boq.pdf']);

        $this->actingAs($admin)->get('/admin/inquiries')->assertOk()->assertSee($inquiry->code);
        $this->actingAs($admin)->get('/admin/inquiries/'.$inquiry->id.'/boq')->assertOk();
    }
}
