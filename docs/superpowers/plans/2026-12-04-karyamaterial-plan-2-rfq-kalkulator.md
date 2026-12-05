# KaryaMaterial Plan 2 — Keranjang, RFQ, Kalkulator, Konten

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Menambahkan keranjang proyek, pengajuan RFQ dengan upload BoQ, kalkulator material empat modul, dan pengelolaan konten melalui Filament.

**Architecture:** Keranjang disimpan di session, harga dihitung ulang server. RFQ menyimpan snapshot item dan file BoQ di disk privat. `CalculatorService` adalah satu-satunya sumber formula dan harga. Konten halaman dibaca dari tabel konten + `settings`.

**Tech Stack:** Sama dengan Plan 1 — Laravel 13, Blade, Tailwind 4.3 (CSS-first `@theme`), Alpine.js, Filament 5, DomPDF, PHPUnit 12.

**Spec:** `docs/superpowers/specs/2026-12-04-karyamaterial-design.md` — §8.4–8.7, §9.3–9.6, §11.

**Prasyarat:** Plan 1 selesai dan test-nya hijau.

## Global Constraints

- Harga selalu dihitung server dari `products.base_price` + `price_tiers`; client tidak mengirim harga.
- Qty keranjang dinormalisasi ke `moq` dan `sell_rounding`.
- File BoQ hanya di disk `local` (private), maks 25 MB, nama acak.
- Tidak ada reservasi/pengurangan stok saat cart atau RFQ.
- Markup publik mengikuti template; komponen baru memakai class yang sudah ada.
- Copy publik berbahasa Indonesia.
- `stocks.qty` dalam satuan dasar; `CalculatorService` memakai satuan jual untuk harga.

## Review Focus

1. Qty tepat di batas tier saat checkout keranjang — test di Task 11.
2. Bukaan lebih besar dari luas dinding menghasilkan BOM nol, bukan angka negatif — test di Task 15.
3. Submit RFQ dua kali (double click/refresh) tidak membuat dua inquiry — test di Task 12.
4. File BoQ salah tipe atau lebih dari 25 MB ditolak, dan file valid tidak dapat diakses publik — test di Task 12.
5. Produk dinonaktifkan saat masih di keranjang: RFQ tetap berhasil tanpa item itu — test di Task 12.
6. Item BOM yang ditambahkan ke keranjang menghormati MOQ/pembulatan — test di Task 17.

---

### Task 11: CartService, halaman keranjang, dan badge header

**Files:**
- Create: `app/Services/CartService.php`
- Create: `app/Http/Controllers/CartController.php`
- Create: `resources/views/cart/index.blade.php`
- Modify: `routes/web.php`
- Modify: `resources/views/partials/header.blade.php`
- Test: `tests/Unit/CartServiceTest.php`
- Test: `tests/Feature/CartTest.php`

**Interfaces:**
- Produces: `CartService::add(Product $product, float $qty): void`
- Produces: `CartService::update(Product $product, float $qty): void`
- Produces: `CartService::remove(int $productId): void`
- Produces: `CartService::clear(): void`
- Produces: `CartService::items(): array` — keyed by product id; setiap item `['product' => Product, 'qty' => float, 'unit_price' => int, 'tier_label' => ?string, 'subtotal' => int]`.
- Produces: `CartService::count(): int` — total qty (dibulatkan); `CartService::subtotal(): int`; `CartService::normalizeQty(Product $product, float $qty): float`.
- Produces: route names `cart.index`, `cart.store`, `cart.update`, `cart.destroy`; session key `cart` = `[product_id => qty]`.

- [ ] **Step 1: Tulis test unit yang gagal**

```php
<?php

namespace Tests\Unit;

use App\Models\PriceTier;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CartServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_normalizes_quantity_to_moq_and_rounding(): void
    {
        $cart = app(CartService::class);
        $a = Product::factory()->create(['moq' => 5, 'sell_rounding' => 1, 'base_price' => 1000]);
        $b = Product::factory()->create(['moq' => 1, 'sell_rounding' => 0.5, 'base_price' => 1000]);

        $cart->add($a, 2.2);
        $cart->add($b, 2.2);

        $this->assertSame(5.0, $cart->items()[$a->id]['qty']);
        $this->assertSame(2.5, $cart->items()[$b->id]['qty']);
    }

    public function test_uses_tier_price_exactly_at_boundary(): void
    {
        $cart = app(CartService::class);
        $product = Product::factory()->create(['base_price' => 1000]);
        PriceTier::factory()->for($product)->create(['min_qty' => 10, 'price' => 900]);

        $cart->add($product, 9);
        $this->assertSame(9000, $cart->subtotal());

        $cart->update($product, 10);
        $this->assertSame(9000, $cart->subtotal());
    }

    public function test_rejects_inactive_product(): void
    {
        $cart = app(CartService::class);
        $product = Product::factory()->create(['is_active' => false]);

        $this->expectException(ValidationException::class);
        $cart->add($product, 1);
    }

    public function test_drops_product_deactivated_after_being_added(): void
    {
        $cart = app(CartService::class);
        $product = Product::factory()->create(['is_active' => true]);

        $cart->add($product, 2);
        $product->update(['is_active' => false]);

        $this->assertCount(0, $cart->items());
    }
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=CartServiceTest`
Expected: FAIL — `CartService` tidak ada.

- [ ] **Step 3: Implementasikan `CartService`**

`normalizeQty`: jika `sell_rounding > 1` atau bukan 1, `ceil($qty / $rounding) * $rounding`; lalu `max($qty, $moq)`; bulatkan 4 desimal.

`add`: muat ulang produk dari DB; jika tidak aktif, lempar `ValidationException::withMessages(['qty' => 'Produk tidak tersedia.'])`; simpan qty ternormalisasi.

`items`: ambil id dari session, query produk aktif beserta tier; buang id yang produknya hilang/nonaktif dari session; hitung `unit_price` via `PricingService::priceForQty`; `subtotal = lineTotal`. `count` = jumlah qty semua item (dibulatkan ke integer).

`update` memakai normalisasi yang sama; `remove` unset; `clear` forget.

- [ ] **Step 4: Tulis test feature yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_update_and_remove_cart_item(): void
    {
        $product = Product::factory()->create([
            'name' => 'Besi D13', 'slug' => 'besi-d13', 'base_price' => 1000,
        ]);

        $this->post('/keranjang', ['product_id' => $product->id, 'qty' => 2])
            ->assertRedirect('/keranjang');
        $this->get('/keranjang')->assertOk()->assertSee('Besi D13')->assertSee('Rp 2.000');

        $this->patch('/keranjang/'.$product->id, ['qty' => 5])->assertRedirect('/keranjang');
        $this->get('/keranjang')->assertSee('Rp 5.000');

        $this->delete('/keranjang/'.$product->id)->assertRedirect('/keranjang');
        $this->get('/keranjang')->assertDontSee('Besi D13');
    }

    public function test_header_shows_cart_count(): void
    {
        $product = Product::factory()->create();
        $this->withSession(['cart' => [$product->id => 3]]);

        $this->get('/katalog')->assertSee('data-cart-count="3"', false);
    }
}
```

- [ ] **Step 5: Implementasikan cart**

`CartController@index`: `$items = app(CartService::class)->items()`, kembalikan view.

`store`: validasi `product_id` exists + `qty` numeric min 0.01; panggil `add`; redirect `/keranjang` dengan flash `status`.

`update`: route model binding `{product}`, validasi qty, panggil `update`, redirect.

`destroy`: `remove($product->id)`, redirect.

View keranjang: breadcrumb, judul "Keranjang Proyek", daftar item (foto, nama, SKU, satuan, qty stepper form PATCH, harga satuan, subtotal, hapus), ringkasan kanan (subtotal, jumlah item, catatan estimasi), tombol "Lanjut Isi Data RFQ" ke `/rfq` dan "Lanjut Belanja" ke `/katalog`, empty state. Gunakan class template.

Header: ganti badge `0` dengan `{{ app(\App\Services\CartService::class)->count() }}` dan bungkus dengan `data-cart-count`.

Di `partials/product-card.blade.php`, pastikan form qty mengirim `product_id` dan `qty` (sudah disiapkan Plan 1) serta menampilkan pesan sukses dari session.

- [ ] **Step 6: Jalankan test**

Run: `php artisan test --filter=CartServiceTest`
Run: `php artisan test --filter=CartTest`
Expected: PASS (4 + 2 tests).

- [ ] **Step 7: Commit**

```bash
git add app/Services/CartService.php app/Http/Controllers/CartController.php resources/views/cart resources/views/partials/header.blade.php routes/web.php tests
git commit -m "feat: add session cart with tier pricing"
```

---

### Task 12: Form RFQ, upload BoQ, email, dan halaman sukses

**Files:**
- Create: `app/Http/Requests/StoreInquiryRequest.php`
- Create: `app/Http/Controllers/RfqController.php`
- Create: `app/Services/InquiryService.php`
- Create: `app/Mail/NewInquiryMail.php`
- Create: `resources/views/mail/new-inquiry.blade.php`
- Create: `resources/views/rfq/create.blade.php`
- Create: `resources/views/rfq/success.blade.php`
- Create: `resources/views/partials/rfq-form.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/RfqTest.php`

**Interfaces:**
- Consumes: `CartService::items()` (Task 11).
- Produces: `InquiryService::create(array $data, array $cartItems, ?UploadedFile $boq): Inquiry`.
- Produces: route names `rfq.create`, `rfq.store` (throttle 5/menit), `rfq.success`.
- Produces: kode `RFQ-YYYYMMDD-XXXX`; `submission_token` unik mencegah duplikat.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Mail\NewInquiryMail;
use App\Models\Inquiry;
use App\Models\Product;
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
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=RfqTest`
Expected: FAIL — route `/rfq` belum ada.

- [ ] **Step 3: Buat `StoreInquiryRequest`**

Aturan:

```php
'type' => ['required', Rule::in(['rfq', 'credit_application', 'document_request', 'sample_request', 'contact'])],
'source' => ['nullable', Rule::in(['katalog', 'kalkulator', 'layanan', 'product', 'home', 'rfq'])],
'submission_token' => ['required', 'uuid'],
'company_name' => ['nullable', 'string', 'max:190'],
'pic_name' => ['required', 'string', 'max:120'],
'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
'email' => ['required', 'email', 'max:190'],
'project_name' => ['nullable', 'string', 'max:190'],
'project_value_range' => ['nullable', 'string', 'max:60'],
'payment_pref' => ['nullable', Rule::in(['cash', 'top14', 'top30', 'top60'])],
'message' => ['nullable', 'string', 'max:5000'],
'boq' => ['nullable', 'file', 'mimes:pdf,xlsx,xls,doc,docx,dwg', 'max:25600'],
'consent' => ['accepted'],
'website' => ['prohibited'], // honeypot
'payload' => ['nullable', 'array'],
```

`authorize()` mengembalikan `true`. Pesan error Indonesia untuk `consent.accepted` dan `boq.max`.

- [ ] **Step 4: Buat `InquiryService`**

`create` di dalam `DB::transaction`:

1. Jika `Inquiry::where('submission_token', $data['submission_token'])->first()` ada, kembalikan itu (idempotensi).
2. Generate kode: `RFQ-'.now()->format('Ymd').'-'.str_pad(Inquiry::where('code', 'like', $prefix.'%')->count() + 1, 4, '0', STR_PAD_LEFT)`. `shortcut: sequence berbasis count bisa bentrok saat submit bersamaan; unique index + retry 3x, upgrade ke sequence table jika volume naik.`
3. `$path = $boq?->store('boq', 'local')`.
4. Create inquiry dengan `consented_at = now()`, `source = $data['source'] ?? 'rfq'`, `file_name = $boq?->getClientOriginalName()`, `payload` dari input + mode.
5. Untuk setiap item cart: create `inquiry_items` snapshot (`product_name`, `sku`, `unit` = sell unit symbol, `qty`, `unit_price`, `tier_label`).

Setelah transaksi commit, kirim email di `try/catch`:

```php
try {
    Mail::to(Setting::get('rfq_email', config('mail.from.address')))
        ->send(new NewInquiryMail($inquiry));
} catch (\Throwable $e) {
    report($e);
}
```

- [ ] **Step 5: Buat controller dan route**

`create`: `$items = app(CartService::class)->items()`; view `rfq.create` dengan `$items`.

`store`: jika token sudah ada, redirect ke success. Jika tidak, `InquiryService::create`, `app(CartService::class)->clear()`, redirect `route('rfq.success', $inquiry->code)`.

`success(Inquiry $inquiry)`: tampilkan kode, ringkasan item, tombol WhatsApp dan katalog.

Route:

```php
Route::get('/rfq', [RfqController::class, 'create'])->name('rfq.create');
Route::post('/rfq', [RfqController::class, 'store'])->middleware('throttle:5,1')->name('rfq.store');
Route::get('/rfq/sukses/{inquiry:code}', [RfqController::class, 'success'])->name('rfq.success');
```

- [ ] **Step 6: Buat form partial dan view**

`partials/rfq-form.blade.php`: salin form dari `docs/layanan_kontraktor_b2b_tentang_kami.html` baris 538–622.

- Action `{{ route('rfq.store') }}`, method POST, `@csrf`.
- Hidden: `type` (`request('type', 'rfq')`), `source`, `submission_token` (`Str::uuid()`), `mode` (dari query), serta `website` sebagai honeypot dengan class `hidden` dan `tabindex="-1"`.
- Semua input diberi `name`: `company_name`, `pic_name`, `phone`, `email`, `project_name`, `project_value_range`, `payment_pref`, `message`, `boq`.
- Checkbox consent `name="consent" value="1"`.
- Hapus tanda `*` dari perusahaan dan proyek; pertahankan `*` pada PIC, WhatsApp, email, consent.
- Tampilkan `@error` di bawah field terkait dengan class `text-error font-body-sm`.
- File input: `name="boq"`, `accept=".pdf,.xlsx,.xls,.doc,.docx,.dwg"`.
- Hapus `onsubmit` dan script; biarkan form POST biasa. Untuk nama file terpilih, tambahkan Alpine `x-data` kecil atau biarkan label statis.

`rfq/create.blade.php`: layout dua kolom — kiri form partial, kanan ringkasan item (nama, qty, subtotal) atau empty state "RFQ umum". Jika `session('status')`, tampilkan box sukses.

`rfq/success.blade.php`: box sukses template dengan kode RFQ, instruksi "Tim sales menghubungi < 4 jam kerja", tombol WhatsApp (`https://wa.me/6281288990000?text=...` dari setting) dan kembali ke katalog.

- [ ] **Step 7: Jalankan test**

Run: `php artisan test --filter=RfqTest`
Expected: PASS (4 tests).

- [ ] **Step 8: Commit**

```bash
git add app/Http/Requests app/Http/Controllers/RfqController.php app/Services/InquiryService.php app/Mail resources/views/rfq resources/views/partials/rfq-form.blade.php resources/views/mail routes/web.php tests/Feature/RfqTest.php
git commit -m "feat: add RFQ submission with private BoQ upload"
```

---

### Task 13: Admin RFQ

**Files:**
- Create: `app/Filament/Resources/InquiryResource.php` + pages
- Create: `app/Filament/Resources/InquiryResource/RelationManagers/InquiryItemsRelationManager.php`
- Create: `database/factories/InquiryFactory.php`
- Modify: `routes/web.php` (route unduh file)
- Modify: `bootstrap/app.php` (redirect tamu ke login Filament)
- Test: `tests/Feature/AdminInquiryTest.php`

**Interfaces:**
- Consumes: model `Inquiry`, `InquiryItem` (Plan 1).
- Produces: route `admin.inquiries.boq` (`/admin/inquiries/{inquiry}/boq`) dengan middleware `auth`.

- [ ] **Step 1: Tulis test yang gagal**

```php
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
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=AdminInquiryTest`
Expected: FAIL — resource/route belum ada.

- [ ] **Step 3: Buat resource**

```bash
php artisan make:filament-resource Inquiry
php artisan make:filament-relation-manager InquiryResource items product_name
```

- Table: code, type, company_name, pic_name, phone, created_at, status (badge), filter status/type/tanggal, search code/company/pic/email.
- Form: tidak ada create; edit hanya `status`, `internal_note`, `handled_at` (otomatis saat status berubah) — set `canCreate(false)`.
- View page: tampilkan semua field, items relation manager read-only, action "Unduh BoQ" yang mengarah ke route `admin.inquiries.boq`.
- `status` options: baru, diproses, penawaran, selesai, batal.

Route unduh di `routes/web.php`:

```php
Route::get('/admin/inquiries/{inquiry}/boq', function (Inquiry $inquiry) {
    abort_unless($inquiry->file_path && Storage::disk('local')->exists($inquiry->file_path), 404);
    return Storage::disk('local')->download($inquiry->file_path, $inquiry->file_name);
})->middleware('auth')->name('admin.inquiries.boq');
```

Di `bootstrap/app.php`, arahkan tamu ke login Filament agar route di atas tidak mencari route `login` yang tidak ada:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->redirectGuestsTo(fn () => route('filament.admin.auth.login'));
})
```

`InquiryFactory` mengisi kolom wajib: `code` unik (`RFQ-TEST-0001` + sequence), `submission_token` uuid, `type = 'rfq'`, `pic_name`, `phone`, `email`, `status = 'baru'`.

- [ ] **Step 4: Jalankan test**

Run: `php artisan test --filter=AdminInquiryTest`
Expected: PASS (2 tests).

- [ ] **Step 5: Commit**

```bash
git add app/Filament/Resources/InquiryResource.php app/Filament/Resources/InquiryResource routes/web.php tests/Feature/AdminInquiryTest.php database/factories/InquiryFactory.php
git commit -m "feat: add RFQ admin with private file download"
```

---

### Task 14: Seed kalkulator dan armada

**Files:**
- Create: `database/seeders/CalculatorSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Test: `tests/Feature/CalculatorSeederTest.php`

**Interfaces:**
- Consumes: produk dari `CatalogSeeder` (Plan 1), termasuk `ADHESIVE-TILE`.
- Produces: 4 work type, input, bukaan, metode, komponen sesuai spec §11.2; 4 armada.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\Fleet;
use App\Models\Opening;
use App\Models\Product;
use App\Models\WorkType;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\CalculatorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, CalculatorSeeder::class]);
    }

    public function test_wall_has_three_methods_and_default(): void
    {
        $wall = WorkType::where('slug', 'dinding-plesteran')->firstOrFail();

        $this->assertSame(3, $wall->methods()->count());
        $this->assertSame('hebel-thinbed', $wall->methods()->where('is_default', true)->value('code'));
        $this->assertSame(2, Opening::where('work_type_id', $wall->id)->count());
        $this->assertGreaterThanOrEqual(3, $wall->methods()->first()->components()->count());
    }

    public function test_all_calculator_components_point_to_seeded_products(): void
    {
        $skus = \App\Models\CalcComponent::with('product')->get()->pluck('product.sku')->unique();

        foreach ($skus as $sku) {
            $this->assertNotNull(Product::where('sku', $sku)->first(), "Produk {$sku} hilang");
        }
    }

    public function test_four_fleets_are_seeded(): void
    {
        $this->assertSame(4, Fleet::count());
        $this->assertSame(20.0, (float) Fleet::orderByDesc('capacity_ton')->value('capacity_ton'));
    }
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=CalculatorSeederTest`
Expected: FAIL — seeder tidak ada.

- [ ] **Step 3: Buat `CalculatorSeeder`**

Work types:

| slug | nama | geometry | basis | wastage | mini |
|---|---|---|---|---|---|
| dinding-plesteran | Pasangan Dinding & Plesteran | wall | m2 | 10 | ya |
| lantai-keramik | Lantai Keramik & Granit | floor | m2 | 10 | ya |
| pengecatan | Pengecatan Interior & Eksterior | paint | m2 | 5 | ya |
| pengecoran-beton | Pengecoran Beton & Struktur | concrete | m3 | 5 | tidak |

Input (role, default, min, max, step):

- wall: `panjang` length 10 (1–100, 0.1), `tinggi` height 3 (1–10, 0.1), `sisi` sides 2 (1–4, 1).
- floor: `panjang` length 5 (0.5–100, 0.1), `lebar` width 4 (0.5–100, 0.1).
- paint: `panjang` length 10, `tinggi` height 3, `sisi` sides 2, `lapis` coats 2 (1–5, 1).
- concrete: `panjang` length 5, `lebar` width 4, `tebal` thickness 0.12 (0.05–1, 0.01), unit m.

Bukaan wall: Pintu area 1.8 m² default 1, icon `door_front`; Jendela area 1.2 m² default 2, icon `window`.

Metode:

- wall: `hebel-thinbed` (default, badge "Hemat Perekat"), `hebel-konvensional`, `bata-konvensional`.
- floor: `granit-6060` (default).
- paint: `alkali-2cat` (default, badge "1 Alkali + 2 Cat").
- concrete: `k225` (default), `k300`.

Komponen (`ratio` per m²/m³ basis):

| Metode | Produk | Ratio | Formula | Rounding |
|---|---|---|---|---|
| hebel-thinbed | CTC-AAC-100MM | 8.33 | — | auto |
| hebel-thinbed | HBL-THINBED | 0.2222 | — | auto |
| hebel-thinbed | ANGKUR-HEBEL | 1 | angkur | ceil |
| hebel-konvensional | CTC-AAC-100MM | 8.33 | — | auto |
| hebel-konvensional | SIG-PPC-40KG | 0.3 | — | auto |
| hebel-konvensional | PAS-COR | 0.04 | — | auto |
| hebel-konvensional | ANGKUR-HEBEL | 1 | angkur | ceil |
| bata-konvensional | BATA-MERAH | 70 | — | auto |
| bata-konvensional | SIG-PPC-40KG | 0.3333 | — | auto |
| bata-konvensional | PAS-COR | 0.04 | — | auto |
| granit-6060 | RMN-CALA-6060-GP | 1 | — | auto |
| granit-6060 | ADHESIVE-TILE | 0.18 | — | auto |
| granit-6060 | NAT-GRANIT | 0.075 | — | auto |
| alkali-2cat | CAT-PAIL | 0.02 | paint_main | auto |
| alkali-2cat | ALKALI-PAIL | 0.008333 | paint_alkali | auto |
| k225 | SIG-PPC-40KG | 7.4 | — | auto |
| k225 | PAS-COR | 0.5 | — | auto |
| k225 | SPLIT-1-2 | 0.75 | — | auto |
| k300 | SIG-PPC-40KG | 8.4 | — | auto |
| k300 | PAS-COR | 0.5 | — | auto |
| k300 | SPLIT-1-2 | 0.7 | — | auto |

Armada: Pickup L300 2.5 ton, Truk Engkel 4 ton, Truk CDD 8 ton, Tronton Crane 20 ton. Isi `capacity_label`, `application`, `icon` dari section armada template.

`DatabaseSeeder` memanggil `CalculatorSeeder` setelah `CatalogSeeder`.

- [ ] **Step 4: Jalankan test**

Run: `php artisan test --filter=CalculatorSeederTest`
Expected: PASS (3 tests).

- [ ] **Step 5: Commit**

```bash
git add database/seeders tests/Feature/CalculatorSeederTest.php
git commit -m "feat: seed calculator work types and fleets"
```

---

### Task 15: CalculatorService

**Files:**
- Create: `app/Services/CalculatorService.php`
- Test: `tests/Unit/CalculatorServiceTest.php`

**Interfaces:**
- Consumes: `PricingService::priceForQty` (Plan 1), `WorkType`, `CalcMethod`, `Opening`, `Product`, `Fleet`.
- Produces: `CalculatorService::calculate(WorkType $workType, CalcMethod $method, array $inputs, ?float $wastage = null): array` dengan bentuk:

```php
[
    'basis' => float,
    'basis_unit' => 'm2'|'m3',
    'basis_with_wastage' => float,
    'components' => [[
        'product_id' => int, 'name' => string, 'sku' => string,
        'qty_base' => float, 'base_unit' => string,
        'qty_sell' => float, 'sell_unit' => string,
        'unit_price' => int, 'tier_label' => ?string,
        'subtotal' => int, 'weight_kg' => float,
    ]],
    'subtotal' => int, 'discount_percent' => float, 'discount' => int,
    'tax_percent' => float, 'tax' => int, 'grand_total' => int,
    'weight_kg' => float,
    'truck' => ['name' => string, 'capacity_ton' => float, 'count' => int]|null,
]
```

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Unit;

use App\Models\CalcMethod;
use App\Models\Opening;
use App\Models\Setting;
use App\Models\WorkType;
use App\Services\CalculatorService;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\CalculatorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, CalculatorSeeder::class]);
        Setting::set('ppn_percent', 11);
        Setting::set('bundle_discount_percent', 5);
    }

    private function calculate(string $work, string $method, array $inputs, float $wastage = 10): array
    {
        $workType = WorkType::where('slug', $work)->firstOrFail();
        $calcMethod = CalcMethod::where('work_type_id', $workType->id)->where('code', $method)->firstOrFail();

        return app(CalculatorService::class)->calculate($workType, $calcMethod, $inputs, $wastage);
    }

    public function test_wall_hebel_default_bom(): void
    {
        $wall = WorkType::where('slug', 'dinding-plesteran')->firstOrFail();
        $pintu = Opening::where('work_type_id', $wall->id)->where('label', 'Pintu')->firstOrFail();

        $result = $this->calculate('dinding-plesteran', 'hebel-thinbed', [
            'panjang' => 10, 'tinggi' => 3, 'sisi' => 2,
            'openings' => [$pintu->id => 1],
        ]);

        $this->assertEqualsWithDelta(58.2, $result['basis'], 0.001);
        $this->assertEqualsWithDelta(64.02, $result['basis_with_wastage'], 0.001);

        $hebel = collect($result['components'])->firstWhere('sku', 'CTC-AAC-100MM');
        $this->assertSame(534.0, $hebel['qty_base']);
        $this->assertEqualsWithDelta(6.408, $hebel['qty_sell'], 0.001);
        $this->assertSame('Truk CDD', $result['truck']['name']);
    }

    public function test_openings_larger_than_wall_produce_zero(): void
    {
        $wall = WorkType::where('slug', 'dinding-plesteran')->firstOrFail();
        $pintu = Opening::where('work_type_id', $wall->id)->where('label', 'Pintu')->firstOrFail();

        $result = $this->calculate('dinding-plesteran', 'hebel-thinbed', [
            'panjang' => 2, 'tinggi' => 2, 'sisi' => 1,
            'openings' => [$pintu->id => 3],
        ]);

        $this->assertSame(0.0, $result['basis']);
        $this->assertSame(0, $result['subtotal']);
        $this->assertSame(0, $result['grand_total']);
        $this->assertNull($result['truck']);
    }

    public function test_paint_coats_scale_main_paint_only(): void
    {
        $two = $this->calculate('pengecatan', 'alkali-2cat', [
            'panjang' => 10, 'tinggi' => 5, 'sisi' => 2, 'lapis' => 2,
        ], 0);
        $three = $this->calculate('pengecatan', 'alkali-2cat', [
            'panjang' => 10, 'tinggi' => 5, 'sisi' => 2, 'lapis' => 3,
        ], 0);

        $mainTwo = collect($two['components'])->firstWhere('sku', 'CAT-PAIL');
        $mainThree = collect($three['components'])->firstWhere('sku', 'CAT-PAIL');
        $alkali = collect($three['components'])->firstWhere('sku', 'ALKALI-PAIL');

        $this->assertEqualsWithDelta(2.0, $mainTwo['qty_sell'], 0.001);
        $this->assertEqualsWithDelta(3.0, $mainThree['qty_sell'], 0.001);
        $this->assertEqualsWithDelta(1.0, $alkali['qty_sell'], 0.001);
    }

    public function test_concrete_uses_tier_price_above_boundary(): void
    {
        $result = $this->calculate('pengecoran-beton', 'k225', [
            'panjang' => 5, 'lebar' => 4, 'tebal' => 1.5,
        ], 5);

        $cement = collect($result['components'])->firstWhere('sku', 'SIG-PPC-40KG');
        $this->assertSame(49500, $cement['unit_price']);
    }

    public function test_floor_sell_unit_rounds_up_to_full_box(): void
    {
        $result = $this->calculate('lantai-keramik', 'granit-6060', [
            'panjang' => 5, 'lebar' => 4,
        ], 10);

        $granit = collect($result['components'])->firstWhere('sku', 'RMN-CALA-6060-GP');
        $this->assertSame(16.0, $granit['qty_sell']);
        $this->assertSame(185000, $granit['unit_price']);
    }
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=CalculatorServiceTest`
Expected: FAIL — `CalculatorService` tidak ada.

- [ ] **Step 3: Implementasikan service**

Basis:

- `wall`: `panjang * tinggi * sisi - sum(openings[opening_id] * area_m2)`; `max(0, ...)`.
- `floor`: `panjang * lebar`.
- `paint`: `panjang * tinggi * sisi`.
- `concrete`: `panjang * lebar * tebal`.

`basis_with_wastage = basis * (1 + wastage/100)`; `wastage = $wastage ?? $workType->default_wastage`; clamp 0–50.

Per komponen:

1. `qty_base = basis_with_wastage * ratio`.
2. Formula:
   - `angkur`: `max(4, ceil(tinggi / 0.6) * ceil(panjang / 3) * 2)`, abaikan ratio.
   - `paint_main`: `qty_base *= (lapis ?? 2) / 2`.
   - `paint_alkali`: tidak berubah.
3. Pembulatan:
   - `auto`: jika `baseUnit->is_discrete` → `ceil(qty_base)`; lalu `qty_sell = qty_base / sell_unit_qty`; jika `sellUnit->is_discrete` → `ceil(qty_sell)`; selain itu `round(qty_sell, sellUnit->decimals)`.
   - `ceil`: `qty_sell = ceil(qty_base / sell_unit_qty)`.
   - `round`: `round(qty_base / sell_unit_qty)`.
   - `none`: tanpa pembulatan.
4. `qty_sell = max(qty_sell, component->min_qty)`.
5. Harga: `PricingService::priceForQty($product, $qty_sell)`; subtotal `lineTotal`.
6. Berat: `qty_sell * product->weight_kg`.

Total: `subtotal`, `discount_percent = (float) Setting::get('bundle_discount_percent', 5)`, `discount = round(subtotal * discount_percent / 100)`, `tax_percent = (float) Setting::get('ppn_percent', 11)`, `tax = round((subtotal - discount) * tax_percent / 100)`, `grand_total = subtotal - discount + tax`.

Truck: `Fleet::where('is_active', true)->orderBy('capacity_ton')`; pilih yang `capacity_ton * 1000 >= weight_kg` terkecil; jika berat 0 → null; jika tidak ada yang cukup, pakai terbesar dan `count = ceil(weight_kg / (capacity_ton * 1000))`.

- [ ] **Step 4: Jalankan test**

Run: `php artisan test --filter=CalculatorServiceTest`
Expected: PASS (5 tests). Jika angka pembulatan berbeda, periksa `units.decimals` dan `is_discrete` di seeder; jangan mengubah ekspektasi test tanpa menghitung ulang.

- [ ] **Step 5: Commit**

```bash
git add app/Services/CalculatorService.php tests/Unit/CalculatorServiceTest.php
git commit -m "feat: add calculator BOM engine"
```

---

### Task 16: Endpoint kalkulator dan halaman kalkulator

**Files:**
- Create: `app/Http/Requests/CalculateRequest.php`
- Modify: `app/Http/Controllers/CalculatorController.php`
- Modify: `resources/views/calculator/index.blade.php`
- Create: `resources/js/calculator.js`
- Modify: `resources/js/app.js`
- Modify: `routes/web.php`
- Test: `tests/Feature/CalculatorEndpointTest.php`

**Interfaces:**
- Consumes: `CalculatorService::calculate` (Task 15).
- Produces: `POST /kalkulator/hitung` → JSON hasil kalkulator; `GET /kalkulator?work=slug&method=code`.
- Produces: `#calculator-config` (JSON) dan `data-calculator` untuk JS.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\WorkType;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\CalculatorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorEndpointTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, CalculatorSeeder::class]);
    }

    public function test_calculates_wall_payload(): void
    {
        $wall = WorkType::where('slug', 'dinding-plesteran')->firstOrFail();
        $pintu = $wall->openings()->where('label', 'Pintu')->firstOrFail();

        $this->postJson('/kalkulator/hitung', [
            'work' => 'dinding-plesteran',
            'method' => 'hebel-thinbed',
            'wastage' => 10,
            'inputs' => ['panjang' => 10, 'tinggi' => 3, 'sisi' => 2],
            'openings' => [$pintu->id => 1],
        ])->assertOk()
            ->assertJsonPath('basis', 58.2)
            ->assertJsonStructure(['components', 'subtotal', 'grand_total', 'truck']);
    }

    public function test_rejects_missing_input_and_foreign_method(): void
    {
        $floor = WorkType::where('slug', 'lantai-keramik')->firstOrFail();
        $wallMethod = $floor->methods()->first();

        $this->postJson('/kalkulator/hitung', [
            'work' => 'dinding-plesteran',
            'method' => $wallMethod->code,
            'inputs' => [],
        ])->assertStatus(422)->assertJsonValidationErrors(['method', 'inputs.panjang']);
    }

    public function test_calculator_page_renders_dynamic_config(): void
    {
        $this->get('/kalkulator?work=dinding-plesteran')
            ->assertOk()
            ->assertSee('id="calculator-config"', false)
            ->assertSee('hebel-thinbed');
    }
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=CalculatorEndpointTest`
Expected: FAIL — route belum ada.

- [ ] **Step 3: Buat `CalculateRequest`**

Validasi dinamis di `rules()`:

1. `work`: required, `WorkType::where('slug', ...)->where('is_active', true)->exists()`.
2. Muat work type; `method`: required, exists untuk `work_type_id` tersebut dan aktif.
3. Untuk setiap `work_type_inputs`: `inputs.{code}` required numeric, `min:min_value`, `max:max_value`.
4. `inputs.lapis` (paint) required integer 1–5; `inputs.sisi` integer 1–4.
5. `openings`: array; setiap key harus id opening milik work type; nilai integer 0–50.
6. `wastage`: nullable numeric 0–50.

Pesan error Indonesia. `authorize(): true`.

- [ ] **Step 4: Controller**

`index(Request $request)`: muat work types aktif dengan inputs, openings, methods (aktif); pilih work dari query `work` atau yang pertama; pilih method dari query `method` atau default; kirim ke view.

`calculate(CalculateRequest $request)`: resolve work/method; panggil service; simpan payload ke session `last_bom`; return `response()->json($result)`.

Route: `Route::post('/kalkulator/hitung', [CalculatorController::class, 'calculate'])->middleware('throttle:60,1')->name('calculator.calculate');`

- [ ] **Step 5: Ubah view kalkulator**

View hanya merender struktur; JS mengisi nilai. Blok konfigurasi:

```blade
<script type="application/json" id="calculator-config">@json($config)</script>
```

`$config` berisi `work`, `method`, `inputs` (default), `openings`, `methods`, `routes.calculate`, `routes.cart`, `routes.pdf`, `tax`, `discount`.

- Tabs/preset untuk 4 work type di bagian atas (class sama dengan "Simulasi Pekerjaan Lainnya"); link `/kalkulator?work=slug`.
- Ganti tombol "Simpan Template" dan "Riwayat Hitung" pada markup template menjadi "Unduh PDF" dan "Kirim ke WhatsApp"; tidak ada riwayat tersimpan.
- Step 1: loop input `role` length/width/height/sides/coats/thickness; label dan satuan dari DB; input `data-input="code"`.
- Step 2: loop openings; input jumlah `data-opening="id"`.
- Step 3: loop methods sebagai radio `name="method" value="code"`; method terpilih dari config.
- Step 4: slider wastage 3–15, default work type.
- Panel BOM: wadah `data-bom-components`, `data-bom-subtotal`, `data-bom-discount`, `data-bom-tax`, `data-bom-total`, `data-bom-weight`, `data-bom-truck`.
- Tombol "Masukkan Semua ke Keranjang" (`data-add-to-cart`), "Unduh PDF" (`data-download-pdf`), "Review via WhatsApp" (`data-whatsapp`).

- [ ] **Step 6: Buat `calculator.js`**

- Baca config JSON.
- `collectPayload()` mengumpulkan input, openings, method, wastage.
- `calculate()` debounce 250 ms, `fetch('/kalkulator/hitung', {method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':...}, body: JSON.stringify(payload)})`.
- Render komponen: nama, `qty_sell` + satuan jual, harga satuan, subtotal; total, diskon, PPN, grand total, berat, truk.
- Tombol keranjang: JS mengisi form tersembunyi dengan field `work`, `method`, `wastage`, `inputs[code]`, `openings[id]`, lalu submit ke `/kalkulator/keranjang`.
- Tombol PDF: arahkan ke `/kalkulator/pdf` (payload sudah di session dari hit terakhir).
- Import `./calculator` di `app.js`; panggil `initCalculator()` jika `[data-calculator]` ada.

- [ ] **Step 7: Jalankan test**

Run: `php artisan test --filter=CalculatorEndpointTest`
Expected: PASS (3 tests).

Run: `npm run build`
Expected: sukses.

- [ ] **Step 8: Commit**

```bash
git add app/Http/Requests/CalculateRequest.php app/Http/Controllers/CalculatorController.php resources/views/calculator resources/js routes/web.php tests/Feature/CalculatorEndpointTest.php
git commit -m "feat: add calculator endpoint and dynamic page"
```

---

### Task 17: Tambah BOM ke keranjang dan PDF BOM

**Files:**
- Modify: `app/Http/Controllers/CartController.php`
- Modify: `app/Http/Controllers/CalculatorController.php`
- Create: `resources/views/pdf/bom.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/CalculatorCartTest.php`

**Interfaces:**
- Consumes: `CalculatorService` (Task 15), `CartService` (Task 11), `CalculateRequest` (Task 16).
- Produces: `POST /kalkulator/keranjang`, `GET /kalkulator/pdf`.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\WorkType;
use App\Services\CartService;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\CalculatorSeeder;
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
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=CalculatorCartTest`
Expected: FAIL — route belum ada.

- [ ] **Step 3: Implementasikan**

`CartController@addCalculation(CalculateRequest $request)`: resolve work/method, hitung via service, untuk setiap komponen `CartService::add(Product::find($component['product_id']), $component['qty_sell'])`, redirect `/keranjang` dengan flash "BOM ditambahkan".

`CalculatorController@pdf`: ambil `session('last_bom')`; jika kosong redirect `/kalkulator`; hitung ulang via service (bukan memakai angka tersimpan); render `pdf.bom` dengan input + komponen + total; download `bom-karyamaterial-YYYYMMDD.pdf`.

View PDF: judul, tanggal, ringkasan input, tabel komponen (nama, qty, satuan, harga, subtotal), subtotal/diskon/PPN/total, berat, truk, catatan "harga estimasi, penawaran final dari sales".

Route:

```php
Route::post('/kalkulator/keranjang', [CartController::class, 'addCalculation'])->name('calculator.cart');
Route::get('/kalkulator/pdf', [CalculatorController::class, 'pdf'])->name('calculator.pdf');
```

- [ ] **Step 4: Jalankan test**

Run: `php artisan test --filter=CalculatorCartTest`
Expected: PASS (3 tests).

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers resources/views/pdf routes/web.php tests/Feature/CalculatorCartTest.php
git commit -m "feat: add BOM to cart and PDF export"
```

---

### Task 18: ContentSeeder dan beranda dinamis

**Files:**
- Create: `database/seeders/ContentSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Modify: `app/Http/Controllers/HomeController.php`
- Modify: `resources/views/home.blade.php`
- Modify: `resources/js/calculator.js` (mini calculator)
- Test: `tests/Feature/HomePageTest.php`

**Interfaces:**
- Consumes: `Setting::get`, `SiteStat`, `Feature`, `Testimonial`, `Category`, `Product`, `WorkType` (show_in_mini).
- Produces: beranda dari database; mini calculator memakai endpoint Task 16.
- Produces: settings keys: `site_name`, `site_tagline`, `hotline`, `whatsapp`, `email`, `address`, `hero_badge`, `hero_title`, `hero_subtitle`, `hero_image`, `hero_cta_label`, `hero_cta_url`, `catalog_banner_title`, `catalog_banner_subtitle`, `catalog_banner_image`, `calculator_disclaimer`, `rfq_email`, `ppn_percent`, `bundle_discount_percent`.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\Feature;
use App\Models\Product;
use App\Models\SiteStat;
use App\Models\Testimonial;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\CalculatorSeeder;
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
        $category = \App\Models\Category::orderBy('sort_order')->firstOrFail();

        $this->get('/')->assertSee($testimonial->name)->assertSee($category->name);
    }
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=HomePageTest`
Expected: FAIL — seeder tidak ada; home masih statis.

- [ ] **Step 3: Buat `ContentSeeder`**

- Settings: isi copy dari template (hero badge/title/subtitle, hotline `0812-8899-KARYA`, WhatsApp `6281288990000`, email, alamat, banner katalog, disclaimer kalkulator, `rfq_email = rfq@karyamaterial.test` — gunakan alamat nyata nanti). `ppn_percent = 11`, `bundle_discount_percent = 5`.
- Site stats hero: `12+ Tahun`, `500+ Proyek`, `6 Gudang`, `148 SKU` (sesuaikan copy template).
- Features `home_value`: 3–4 pilar dari section value beranda.
- Features `b2b_benefit`: 4 kartu dari halaman layanan.
- Company certifications: SNI, ISO 9001:2015, KAN, PKP/DJP.
- Testimonials: 3 dari template.
- Projects: 3 portofolio dari template dengan `specs` JSON.
- FAQs: 5 dari template.
- Salin gambar dummy dari template; tidak perlu unduh.

`DatabaseSeeder` memanggil `ContentSeeder` setelah `CalculatorSeeder`.

- [ ] **Step 4: Ubah `HomeController`**

Muat: settings hero, `SiteStat::where('section','hero')`, `Category::where('is_active', true)->withCount('products')->orderBy('sort_order')->limit(6)`, `Product::active()->where('is_featured', true)->with(...)->limit(4)`, `Feature::where('section','home_value')`, `Testimonial::where('is_active', true)->limit(3)`, `WorkType::where('show_in_mini', true)`.

- [ ] **Step 5: Ubah view beranda**

Ganti teks hero, statistik, kartu kategori, produk terlaris, value pillar, testimoni, dan CTA dengan data. Pertahankan class dan struktur.

Mini calculator: `<div data-mini-calculator data-config="{{ json_encode($miniConfig) }}">`; tiga tab (dinding, lantai, cat); dua slider; hasil 2 komponen + total. Di `calculator.js`, `initMiniCalculator()` memanggil endpoint yang sama dengan default work type dan method default.

Wire juga CTA statis: tombol unduh price list → `route('pricelist.download')`, "Upload BoQ" → `/rfq`, dan "Buka Rincian & Order" → `/kalkulator?work=slug&method=code` dengan input terisi.

- [ ] **Step 6: Jalankan test**

Run: `php artisan test --filter=HomePageTest`
Expected: PASS (2 tests).

- [ ] **Step 7: Commit**

```bash
git add database/seeders app/Http/Controllers/HomeController.php resources/views/home.blade.php resources/js/calculator.js tests/Feature/HomePageTest.php
git commit -m "feat: make homepage content data-driven"
```

---

### Task 19: Layanan dinamis dan form RFQ bersama

**Files:**
- Modify: `app/Http/Controllers/PageController.php`
- Modify: `resources/views/pages/services.blade.php`
- Modify: `resources/views/rfq/create.blade.php` (pakai partial yang sama)
- Test: `tests/Feature/ServicesPageTest.php`

**Interfaces:**
- Consumes: `ContentSeeder`, `partials.rfq-form` (Task 12).
- Produces: halaman layanan sepenuhnya dari DB.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\Faq;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\CalculatorSeeder;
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
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=ServicesPageTest`
Expected: FAIL — form masih statis.

- [ ] **Step 3: Implementasikan**

`PageController`: muat `Feature::where('section','b2b_benefit')`, `CompanyCertification::where('is_active', true)`, `Fleet::where('is_active', true)`, `Project::where('is_active', true)`, `Faq::where('is_active', true)`, settings hero/profil/CTA.

View: ganti copy benefit, sertifikasi perusahaan, armada, portofolio, FAQ dengan loop. Ganti form statis di section `#form-rfq` dengan `@include('partials.rfq-form', ['source' => 'layanan'])`. Pertahankan id section dan anchor.

- [ ] **Step 4: Jalankan test**

Run: `php artisan test --filter=ServicesPageTest`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/PageController.php resources/views/pages resources/views/rfq tests/Feature/ServicesPageTest.php
git commit -m "feat: make services page data-driven with shared RFQ form"
```

---

### Task 20: Admin konten dan pengaturan

**Files:**
- Create: `app/Filament/Pages/ManageSettings.php` + view
- Create: `app/Filament/Resources/SiteStatResource.php`, `FeatureResource.php`, `CompanyCertificationResource.php`, `TestimonialResource.php`, `ProjectResource.php`, `FaqResource.php`, `FleetResource.php`
- Create: `app/Filament/Resources/WorkTypeResource.php`, `CalcMethodResource.php`
- Create: relation manager WorkType inputs/openings/methods dan CalcMethod components
- Create: dashboard widget statistik
- Test: `tests/Feature/AdminContentTest.php`

**Interfaces:**
- Consumes: model konten dan `Setting::get/set` (Plan 1).
- Produces: admin dapat mengubah seluruh konten publik tanpa deploy.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\Faq;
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
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=AdminContentTest`
Expected: FAIL — halaman settings belum ada.

- [ ] **Step 3: Buat resource konten**

```bash
php artisan make:filament-resource SiteStat
php artisan make:filament-resource Feature
php artisan make:filament-resource CompanyCertification
php artisan make:filament-resource Testimonial
php artisan make:filament-resource Project
php artisan make:filament-resource Faq
php artisan make:filament-resource Fleet
php artisan make:filament-resource WorkType
php artisan make:filament-resource CalcMethod
php artisan make:filament-page ManageSettings
php artisan make:filament-relation-manager WorkTypeResource inputs code
php artisan make:filament-relation-manager WorkTypeResource openings label
php artisan make:filament-relation-manager WorkTypeResource methods name
php artisan make:filament-relation-manager CalcMethodResource components product.name
php artisan make:filament-widget StatsOverview --stats-overview
```

- Resource: form/table sesuai kolom spec §10.2; kolom `image` memakai TextInput URL (seeder memakai URL dummy template; upload file konten masuk backlog).
- `WorkTypeResource`: form (slug, name, description, icon, geometry_kind, basis_unit_code, default_wastage, show_in_mini, is_active, sort_order) + relation manager inputs, openings, methods.
- `CalcMethodResource`: form (work_type_id, code, name, note, badge, options, is_default, is_active, sort_order) + relation manager components (product_id, ratio, formula, rounding, min_qty, note, sort_order).
- `StatsOverview`: tiga stat — RFQ baru, produk aktif, produk stok kritis (`sum stocks.qty <= products.min_stock`).

- [ ] **Step 4: Jalankan test**

Run: `php artisan test --filter=AdminContentTest`
Expected: PASS (2 tests).

- [ ] **Step 5: Commit**

```bash
git add app/Filament tests/Feature/AdminContentTest.php
git commit -m "feat: add Filament content and settings admin"
```

---

### Task 21: Verifikasi akhir dan dokumentasi deploy

**Files:**
- Create: `tests/Feature/SmokeTest.php`
- Create: `README.md` (bagian operasional; jangan menimpa README Laravel tanpa menggabungkan)
- Test: seluruh suite

- [ ] **Step 1: Tulis smoke test**

```php
<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_render(): void
    {
        $this->seed(DatabaseSeeder::class);
        $product = Product::active()->firstOrFail();

        foreach (['/', '/katalog', '/katalog/'.$product->slug, '/kalkulator', '/layanan', '/keranjang', '/rfq'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_price_list_pdf_renders(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/katalog/pricelist')->assertOk()->assertHeader('content-type', 'application/pdf');
    }
}
```

- [ ] **Step 2: Jalankan seluruh suite**

Run: `php artisan test`
Expected: PASS semua test.

- [ ] **Step 3: Build produksi**

Run: `npm run build`
Expected: sukses tanpa error.

- [ ] **Step 4: Verifikasi database dari nol**

Run: `php artisan migrate:fresh --seed`
Expected: sukses; data demo dan admin terbuat.

- [ ] **Step 5: Verifikasi manual**

- Desktop 1440px dan mobile 375px: beranda, katalog, detail, kalkulator, layanan, keranjang, RFQ.
- Header fixed 164px, font, warna, ikon, radius sama dengan template.
- Keyboard: tab melewati search, filter, qty, form RFQ; FAQ dapat dibuka.
- RFQ: upload PDF valid, submit, cek email (log), cek file tidak bisa diakses via `/storage/boq/...`.
- Kalkulator: ubah input, BOM berubah; tambah ke keranjang; unduh PDF; link WhatsApp terisi.
- Admin: CRUD produk/harga/stok, lihat RFQ dan unduh BoQ, ubah status, edit konten, simpan settings.

- [ ] **Step 6: Tulis catatan deploy di `README.md`**

Isi: requirement PHP 8.3/MySQL, `composer install`, `npm ci && npm run build`, `.env`, `php artisan migrate --seed`, `php artisan storage:link`, buat admin (`ADMIN_EMAIL`/`ADMIN_PASSWORD`), permission `storage/`, cron jika memakai queue, backup DB + `storage/app/public` + `storage/app/private/boq`. Peringatan: ganti password admin default; atur `rfq_email` dan `whatsapp` di panel.

- [ ] **Step 7: Commit akhir**

```bash
git add tests/Feature/SmokeTest.php README.md
git commit -m "test: add smoke tests and deployment notes"
```

---

## Akhir Plan 2

Hasil: alur lengkap pengunjung → katalog → keranjang → RFQ (dengan BoQ) → admin sales, ditambah kalkulator BOM empat modul, PDF, dan admin konten. Tidak ada akun pelanggan, checkout, pembayaran, atau reservasi stok.
