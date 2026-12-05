<?php

namespace Tests\Feature;

use App\Mail\NewInquiryMail;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class RfqTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'type' => 'rfq',
            'submission_token' => (string) Str::uuid(),
            'pic_name' => 'Budi',
            'phone' => '08123456789',
            'email' => 'budi@example.com',
            'company_name' => 'PT Bangun',
            'project_name' => 'Gudang Serpong',
            'payment_pref' => 'top30',
            'consent' => '1',
        ], $overrides);
    }

    public function test_valid_rfq_saves_inquiry_items_and_private_file(): void
    {
        Mail::fake();
        Storage::fake('local');
        $product = Product::factory()->create(['sku' => 'TEST-1', 'name' => 'Besi']);
        $this->withSession(['cart' => [$product->id => 2]]);

        $response = $this->post('/rfq', $this->payload([
            'boq' => UploadedFile::fake()->create('boq.pdf', 100, 'application/pdf'),
        ]));

        $inquiry = Inquiry::firstOrFail();
        $response->assertRedirect(route('rfq.success', $inquiry->code));
        $this->assertDatabaseHas('inquiries', ['pic_name' => 'Budi', 'status' => 'baru']);
        $this->assertDatabaseHas('inquiry_items', [
            'inquiry_id' => $inquiry->id, 'sku' => 'TEST-1', 'qty' => 2, 'unit_price' => $product->base_price,
        ]);
        Storage::disk('local')->assertExists($inquiry->file_path);
        $this->assertNull(session('cart'));
        Mail::assertSent(NewInquiryMail::class);
    }

    public function test_success_page_requires_matching_session(): void
    {
        $inquiry = Inquiry::factory()->create();

        $this->get('/rfq/sukses/'.$inquiry->code)->assertNotFound();

        $this->withSession(['inquiry_code' => $inquiry->code])
            ->get('/rfq/sukses/'.$inquiry->code)
            ->assertOk()
            ->assertSee($inquiry->code);
    }

    public function test_success_page_uses_whatsapp_setting(): void
    {
        Mail::fake();
        Setting::set('whatsapp', '628111222333');
        $this->withSession(['cart' => []]);

        $this->post('/rfq', $this->payload())->assertRedirectContains('/rfq/sukses/');

        $inquiry = Inquiry::firstOrFail();

        $this->get('/rfq/sukses/'.$inquiry->code)
            ->assertOk()
            ->assertSee('wa.me/628111222333', false);
    }

    public function test_rejects_invalid_and_oversized_files(): void
    {
        $this->withSession(['cart' => []]);

        $this->post('/rfq', $this->payload([
            'boq' => UploadedFile::fake()->create('virus.exe', 10),
        ]))->assertSessionHasErrors('boq');

        $this->post('/rfq', $this->payload([
            'boq' => UploadedFile::fake()->create('besar.pdf', 26000, 'application/pdf'),
        ]))->assertSessionHasErrors('boq');

        $this->assertSame(0, Inquiry::count());
    }

    public function test_double_submit_with_same_token_creates_one_inquiry(): void
    {
        Mail::fake();
        $token = (string) Str::uuid();
        $this->withSession(['cart' => []]);

        $this->post('/rfq', $this->payload(['submission_token' => $token]))
            ->assertRedirectContains('/rfq/sukses/');
        $this->post('/rfq', $this->payload(['submission_token' => $token]))
            ->assertRedirectContains('/rfq/sukses/');

        $this->assertSame(1, Inquiry::count());
    }

    public function test_inactive_product_in_cart_is_skipped(): void
    {
        Mail::fake();
        $product = Product::factory()->create(['is_active' => true]);
        $this->withSession(['cart' => [$product->id => 1]]);
        $product->update(['is_active' => false]);

        $this->post('/rfq', $this->payload())->assertRedirectContains('/rfq/sukses/');
        $this->assertDatabaseCount('inquiry_items', 0);
    }
}
