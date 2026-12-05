# KaryaMaterial Plan 1 — Fondasi, Katalog, Admin Katalog

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Membangun situs katalog KaryaMaterial yang tampil identik dengan template, dengan data dari database dan panel admin katalog.

**Architecture:** Laravel + Blade menyajikan markup template apa adanya. Token Tailwind disalin dari `docs/beranda_karyamaterial_solusi_bahan_bangunan.html`. Logika harga terpusat di `PricingService`. Admin memakai Filament. Tiga halaman publik lain disalin statis dulu, lalu diisi data pada Plan 2.

**Tech Stack:** Laravel 13, PHP 8.3+, SQLite (lokal/test) atau MySQL 8 (produksi), Tailwind CSS 4.3 (CSS-first `@theme`), Alpine.js 3, Vite 8, Filament 5, DomPDF 3, PHPUnit 12.

**Spec:** `docs/superpowers/specs/2026-12-04-karyamaterial-design.md` — baca §10 (model data) dan §7 (route) sebelum task migrasi.

## Global Constraints

- Markup dan class Tailwind publik disalin dari template; jangan redesign, ganti font, atau ganti palet.
- Token warna/radius/spacing/font dari `tailwind.config` `docs/beranda_karyamaterial_solusi_bahan_bangunan.html` baris 42–219, dipetakan ke `@theme` di `resources/css/app.css`. Palet `docs/DESIGN.md` tidak dipakai.
- Tailwind 4 CSS-first: tanpa `tailwind.config.js`/`.cjs` dan tanpa PostCSS config. Tidak ada CDN di produksi.
- Harga Rupiah integer per satuan jual, di luar PPN. Client tidak pernah mengirim harga.
- `stocks.qty` dalam satuan dasar. Tampilan stok = `qty / sell_unit_qty`.
- Tidak ada akun pelanggan, checkout, atau reservasi stok.
- Copy publik berbahasa Indonesia.
- Foto produk di disk `public`; file BoQ nanti di disk `local` (private).
- Nama route dan method mengikuti tabel route spec §7. Jangan mengganti nama tanpa memperbarui spec.

## Review Focus

Kegagalan yang paling mungkin terjadi dan harus ditutup test:

1. Qty tepat di batas tier (`min_qty`) mengambil harga yang salah — test di Task 6.
2. Filter katalog yang tidak cocok mengembalikan error, bukan halaman kosong — test di Task 7.
3. Produk nonaktif tetap muncul di katalog/detail — test di Task 7 dan 8.
4. Pencarian berisi `%` atau `_` memakai wildcard LIKE dan mengembalikan hasil salah — test di Task 7.
5. Price list PDF dengan nol produk tetap menghasilkan respons valid — test di Task 9.

---

### Task 0: Prasyarat (sebagian sudah dikerjakan)

**Files:** tidak ada (setup lingkungan).

Status terpasang: Laravel 13.45, Filament 5.12, DomPDF 3.1, PHP 8.3, SQLite; migrasi default sudah `Ran`. Template HTML, `DESIGN.md`, dan `schema/` sudah dipindah ke `docs/`. Tailwind 4.3 + `@tailwindcss/vite` + Vite 8.4 dipakai apa adanya. Alpine dan git belum ada.

- [ ] **Step 1: Pasang Alpine (Tailwind tidak diubah)**

```bash
npm install alpinejs
```

Tailwind 4 dipertahankan. Jangan install `tailwindcss@3.4`, `postcss`, atau `autoprefixer`.

- [ ] **Step 2: Pasang Laravel Boost (wajib dari `AGENTS.md`)**

```bash
composer require laravel/boost --dev
php artisan boost:install
```

Jika `boost:install` bertanya, terima default. Setelah selesai, baca ulang `AGENTS.md`.

- [ ] **Step 3: Environment**

`.env`: `FILESYSTEM_DISK=public`, `APP_URL` sesuai server lokal. Untuk produksi gunakan MySQL 8; SQLite cukup untuk lokal/test.

```bash
php artisan storage:link
```

- [ ] **Step 4: Verifikasi**

```bash
php artisan --version   # 13.x
php artisan migrate:status
npm ls tailwindcss      # 4.3.x
```

- [ ] **Step 5: Inisialisasi git**

```bash
git init
git add .
git commit -m "chore: fresh Laravel 13 with Filament 5"
```

---

### Task 1: Token desain, layout, header/footer, route publik

**Files:**
- Modify: `vite.config.js`
- Modify: `resources/css/app.css`
- Modify: `resources/js/app.js`
- Modify: `tests/TestCase.php` (matikan Vite saat test)
- Create: `resources/views/layouts/app.blade.php`
- Create: `resources/views/partials/header.blade.php`
- Create: `resources/views/partials/footer.blade.php`
- Create: `resources/views/home.blade.php`
- Create: `resources/views/catalog/index.blade.php`
- Create: `resources/views/calculator/index.blade.php`
- Create: `resources/views/pages/services.blade.php`
- Create: `app/Http/Controllers/HomeController.php`
- Create: `app/Http/Controllers/CatalogController.php`
- Create: `app/Http/Controllers/CalculatorController.php`
- Create: `app/Http/Controllers/PageController.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/PublicPagesTest.php`

**Interfaces:**
- Produces: layout `layouts.app` dengan `@yield('title')` dan `@yield('content')`.
- Produces: route names `home`, `catalog.index`, `calculator.index`, `services`.
- Produces: partial `partials.header`, `partials.footer` yang dipakai semua view.

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/PublicPagesTest.php`:

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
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
```

- [ ] **Step 2: Jalankan test, pastikan gagal**

Run: `php artisan test --filter=PublicPagesTest`
Expected: FAIL — route `/katalog` belum ada.

- [ ] **Step 3: Tulis token Tailwind di `resources/css/app.css`**

Tailwind 4 dikonfigurasi lewat CSS, bukan `tailwind.config`. `vite.config.js` tetap memakai plugin `@tailwindcss/vite`; hapus hanya konfigurasi `fonts`/`bunny` (font dimuat dari Google Fonts di layout). Tidak ada `tailwind.config.*` maupun `postcss.config.*`. Isi `resources/css/app.css` persis:

```css
@import 'tailwindcss';

@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';
@source '../views/**/*.blade.php';

@theme {
    /* Colors */
    --color-surface-variant: #d3e4fe;
    --color-on-surface: #0b1c30;
    --color-on-primary-fixed-variant: #7f2b00;
    --color-tertiary-fixed: #6ffbbe;
    --color-on-tertiary-container: #f5fff6;
    --color-on-secondary-fixed: #131b2e;
    --color-background: #f8f9ff;
    --color-inverse-on-surface: #eaf1ff;
    --color-surface-dim: #cbdbf5;
    --color-on-tertiary: #ffffff;
    --color-surface-container-lowest: #ffffff;
    --color-surface-container-high: #dce9ff;
    --color-tertiary-fixed-dim: #4edea3;
    --color-tertiary-container: #00855b;
    --color-secondary: #565e74;
    --color-on-background: #0b1c30;
    --color-on-tertiary-fixed-variant: #005236;
    --color-inverse-surface: #213145;
    --color-primary-container: #cc4900;
    --color-primary: #a33900;
    --color-on-surface-variant: #5a4138;
    --color-outline-variant: #e2bfb2;
    --color-primary-fixed: #ffdbce;
    --color-on-secondary: #ffffff;
    --color-surface-container-low: #eff4ff;
    --color-on-primary-container: #fffbff;
    --color-on-error-container: #93000a;
    --color-on-secondary-fixed-variant: #3f465c;
    --color-on-error: #ffffff;
    --color-surface-tint: #a73a00;
    --color-primary-fixed-dim: #ffb599;
    --color-on-primary-fixed: #370e00;
    --color-surface: #f8f9ff;
    --color-secondary-container: #dae2fd;
    --color-on-secondary-container: #5c647a;
    --color-tertiary: #006947;
    --color-error-container: #ffdad6;
    --color-outline: #8e7166;
    --color-secondary-fixed: #dae2fd;
    --color-on-tertiary-fixed: #002113;
    --color-secondary-fixed-dim: #bec6e0;
    --color-on-primary: #ffffff;
    --color-surface-container-highest: #d3e4fe;
    --color-error: #ba1a1a;
    --color-inverse-primary: #ffb599;
    --color-surface-container: #e5eeff;
    --color-surface-bright: #f8f9ff;

    /* Radius — nilai template, bukan bawaan v4 */
    --radius: 0.125rem;
    --radius-sm: 0.125rem;
    --radius-lg: 0.25rem;
    --radius-xl: 0.5rem;

    /* Shadow — template memakai nilai v3 */
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);

    /* Spacing */
    --spacing-space-xs: 0.25rem;
    --spacing-gutter-mobile: 0.75rem;
    --spacing-space-sm: 0.5rem;
    --spacing-gutter: 1.5rem;
    --spacing-margin-mobile: 1rem;
    --spacing-space-xl: 2.5rem;
    --spacing-space-md: 1rem;
    --spacing-space-lg: 1.5rem;
    --spacing-margin: 2rem;

    /* Font family — semua token template memakai Plus Jakarta Sans */
    --font-body-sm: 'Plus Jakarta Sans';
    --font-display-lg: 'Plus Jakarta Sans';
    --font-label-md: 'Plus Jakarta Sans';
    --font-body-md: 'Plus Jakarta Sans';
    --font-display-lg-mobile: 'Plus Jakarta Sans';
    --font-spec-numerical: 'Plus Jakarta Sans';
    --font-label-lg: 'Plus Jakarta Sans';
    --font-headline-xl: 'Plus Jakarta Sans';
    --font-headline-md: 'Plus Jakarta Sans';
    --font-headline-sm: 'Plus Jakarta Sans';
    --font-body-lg: 'Plus Jakarta Sans';
    --font-headline-xl-mobile: 'Plus Jakarta Sans';
    --font-label-sm: 'Plus Jakarta Sans';
    --font-headline-lg: 'Plus Jakarta Sans';

    /* Font size */
    --text-body-sm: 12px;
    --text-body-sm--line-height: 16px;
    --text-body-sm--font-weight: 400;
    --text-display-lg: 48px;
    --text-display-lg--line-height: 56px;
    --text-display-lg--letter-spacing: -0.02em;
    --text-display-lg--font-weight: 800;
    --text-label-md: 12px;
    --text-label-md--line-height: 16px;
    --text-label-md--letter-spacing: 0.02em;
    --text-label-md--font-weight: 600;
    --text-body-md: 14px;
    --text-body-md--line-height: 20px;
    --text-body-md--font-weight: 400;
    --text-display-lg-mobile: 32px;
    --text-display-lg-mobile--line-height: 40px;
    --text-display-lg-mobile--letter-spacing: -0.01em;
    --text-display-lg-mobile--font-weight: 800;
    --text-spec-numerical: 20px;
    --text-spec-numerical--line-height: 24px;
    --text-spec-numerical--letter-spacing: -0.01em;
    --text-spec-numerical--font-weight: 800;
    --text-label-lg: 14px;
    --text-label-lg--line-height: 20px;
    --text-label-lg--letter-spacing: 0.01em;
    --text-label-lg--font-weight: 600;
    --text-headline-xl: 36px;
    --text-headline-xl--line-height: 44px;
    --text-headline-xl--letter-spacing: -0.02em;
    --text-headline-xl--font-weight: 700;
    --text-headline-md: 22px;
    --text-headline-md--line-height: 28px;
    --text-headline-md--letter-spacing: -0.005em;
    --text-headline-md--font-weight: 700;
    --text-headline-sm: 18px;
    --text-headline-sm--line-height: 24px;
    --text-headline-sm--font-weight: 600;
    --text-body-lg: 16px;
    --text-body-lg--line-height: 24px;
    --text-body-lg--font-weight: 400;
    --text-headline-xl-mobile: 26px;
    --text-headline-xl-mobile--line-height: 34px;
    --text-headline-xl-mobile--letter-spacing: -0.01em;
    --text-headline-xl-mobile--font-weight: 700;
    --text-label-sm: 10px;
    --text-label-sm--line-height: 14px;
    --text-label-sm--letter-spacing: 0.04em;
    --text-label-sm--font-weight: 700;
    --text-headline-lg: 28px;
    --text-headline-lg--line-height: 36px;
    --text-headline-lg--letter-spacing: -0.01em;
    --text-headline-lg--font-weight: 700;
}

/* Template memakai 0.75rem. Utility bawaan v4 (calc(infinity * 1px)) tidak bisa
   dioverride lewat @theme, dan @utility kalah prioritas — @layer utilities menang. */
@layer utilities {
    .rounded-full {
        border-radius: 0.75rem;
    }
}

@layer base {
    html, body { margin: 0; padding: 0; }
    body { overscroll-behavior: none; }
    main > :first-child { margin-top: 0 !important; }
    main > :last-child { margin-bottom: 0 !important; }
}

::-webkit-scrollbar { display: none; }
```

Catatan verifikasi: `rounded`, `rounded-sm/lg/xl`, `shadow-sm`, `font-*`, `text-*`, dan `p-space-*` sudah diuji lewat `vite build` dan menghasilkan nilai template. Tidak perlu shim warna border: satu-satunya `border` tanpa warna sudah memakai `border-outline/20`.

`resources/js/app.js`:

```js
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();
```

Di `tests/TestCase.php`, tambahkan agar test tidak membutuhkan manifest Vite:

```php
protected function setUp(): void
{
    parent::setUp();
    $this->withoutVite();
}
```

- [ ] **Step 4: Buat layout dan partial**

`resources/views/layouts/app.blade.php`:

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KaryaMaterial')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-surface font-body-md antialiased">
    @include('partials.header')
    @yield('content')
    @include('partials.footer')
    @stack('scripts')
</body>
</html>
```

Buat `partials/header.blade.php` dari `beranda...html` baris 223–401 apa adanya, dengan perubahan fungsional berikut:

- Logo tetap memakai URL gambar template.
- Form pencarian: `<form action="{{ url('/katalog') }}" method="GET">`, input `name="q"`, tombol submit.
- Link "Daftar Harga Terbaru PDF" → `{{ url('/katalog/pricelist') }}`.
- Nav: Beranda → `/`, Kalkulator Simulasi → `/kalkulator`, Belanja Material → `/katalog`, Layanan Kontraktor & B2B → `/layanan`, Tentang Kami & Sertifikasi SNI → `/layanan#tentang-kami`.
- Tandai item aktif dengan class `bg-primary-container text-on-primary-container font-bold` berdasarkan `request()->routeIs(...)`.
- Tombol keranjang → `/keranjang`; badge angka nanti diisi `{{ app(\App\Services\CartService::class)->count() }}` di Plan 2, sementara tampilkan `0`.
- Blok profil "PT Adhi Karya Mandiri / B2B Tier Gold" diganti tombol dengan class yang sama: `<a href="{{ url('/layanan?type=credit_application#form-rfq') }}" class="...">Ajukan Akun B2B</a>`.
- Hapus semua `<script>` inline.

Buat `partials/footer.blade.php` dari baris 2139–2279 apa adanya; ubah link kategori menjadi `/katalog` dan tahun copyright mengikuti `date('Y')`.

- [ ] **Step 5: Buat controller, route, view placeholder**

`routes/web.php`:

```php
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;

Route::get('/', HomeController::class)->name('home');
Route::get('/katalog', CatalogController::class)->name('catalog.index');
Route::get('/kalkulator', CalculatorController::class)->name('calculator.index');
Route::get('/layanan', PageController::class)->name('services');
```

Setiap controller cukup `return view('...')`. View placeholder berisi `<main class="w-full pt-[164px] bg-background min-h-[calc(100vh-164px)]">` dengan satu `<section>` dan teks judul.

- [ ] **Step 6: Jalankan test dan build**

Run: `php artisan test --filter=PublicPagesTest`
Expected: PASS (2 tests).

Run: `npm run build`
Expected: sukses. Cek `public/build/assets/*.css` memuat `#a33900`.

- [ ] **Step 7: Commit**

```bash
git add vite.config.js resources routes app/Http/Controllers tests/Feature/PublicPagesTest.php
git commit -m "feat: add template design tokens and shared layout"
```

---

### Task 2: Salin markup statis empat halaman

**Files:**
- Modify: `resources/views/home.blade.php`
- Modify: `resources/views/catalog/index.blade.php`
- Modify: `resources/views/calculator/index.blade.php`
- Modify: `resources/views/pages/services.blade.php`
- Test: `tests/Feature/TemplateMarkupTest.php`

**Interfaces:**
- Consumes: `layouts.app`, `partials.header`, `partials.footer`.
- Produces: markup acuan untuk Task 7, 8, dan Plan 2.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;

class TemplateMarkupTest extends TestCase
{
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
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=TemplateMarkupTest`
Expected: FAIL — view placeholder belum punya section.

- [ ] **Step 3: Salin markup**

- `home.blade.php`: `@extends('layouts.app')`, isi `@section('content')` dari `<main>` `docs/beranda_karyamaterial_solusi_bahan_bangunan.html` baris 402–2138. Hapus blok `<script>` inline dan handler `onclick`; pertahankan semua class dan struktur.
- `catalog/index.blade.php`: ambil konten `<main>` dari `docs/katalog_belanja_material_bangunan.html` (file dimulai dengan head di baris 1–2; ambil dari elemen `<main>` sampai sebelum footer), bungkus layout. Hapus script inline.
- `calculator/index.blade.php`: ambil `<main>` dari `docs/kalkulator_simulasi_kebutuhan_material.html` sampai sebelum footer. Hapus script inline; pertahankan id elemen (`input-panjang`, `input-lebar`, `res-total-cost`, dll.) karena dipakai Plan 2.
- `pages/services.blade.php`: ambil `<main>` dari `docs/layanan_kontraktor_b2b_tentang_kami.html` sampai sebelum footer; tambahkan `id="tentang-kami"` pada section profil perusahaan dan `id="layanan-b2b"` pada section benefit B2B. Hapus script inline dan `onsubmit`.
- Hapus `https://cdn.tailwindcss.com` dan blok `tailwind.config` dari semua view; style sudah dari Vite.
- Semua tag `<img>` memakai URL dummy template; tidak perlu diunduh.

- [ ] **Step 4: Jalankan test**

Run: `php artisan test --filter=TemplateMarkupTest`
Expected: PASS (4 tests).

- [ ] **Step 5: Verifikasi visual awal**

Run: `npm run build && php artisan serve`
Buka keempat halaman di browser. Header fixed 164px, font Plus Jakarta Sans, ikon Material Symbols, warna oranye `#a33900`. Belum ada data dinamis; ini normal.

- [ ] **Step 6: Commit**

```bash
git add resources/views tests/Feature/TemplateMarkupTest.php
git commit -m "feat: copy public template markup into Blade views"
```

---

### Task 3: Migrasi database

**Files:**
- Create: `database/migrations/2026_10_16_000001_create_units_table.php` … `000016_create_inquiries_table.php` (salin dari `docs/schema/`)
- Create: `database/migrations/2026_10_16_000017_create_inquiry_items_table.php`
- Create: `database/migrations/2026_10_16_000018_create_fleets_table.php`
- Create: `database/migrations/2026_10_16_000019_create_settings_table.php`
- Create: `database/migrations/2026_10_16_000020_create_site_stats_table.php`
- Create: `database/migrations/2026_10_16_000021_create_features_table.php`
- Create: `database/migrations/2026_10_16_000022_create_company_certifications_table.php`
- Create: `database/migrations/2026_10_16_000023_create_testimonials_table.php`
- Create: `database/migrations/2026_10_16_000024_create_projects_table.php`
- Create: `database/migrations/2026_10_16_000025_create_faqs_table.php`
- Test: `tests/Feature/SchemaTest.php`

**Interfaces:**
- Produces: tabel sesuai spec §10.1 dan §10.2. Nama kolom wajib sama persis dengan spec.

- [ ] **Step 1: Tulis test yang gagal**

```php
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
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=SchemaTest`
Expected: FAIL — tabel belum ada.

- [ ] **Step 3: Salin dan sesuaikan migrasi lama**

Salin 16 file `docs/schema/2026_10_16_*.php` ke `database/migrations/`. Jangan salin `passkeys` dan `add_two_factor_columns`; keduanya tidak dipakai v1.

Sesuaikan dengan spec §10.1. Yang belum ada di file lama:

- `units`: tambah `symbol` string(8), `is_discrete` boolean default true, `decimals` unsignedTinyInteger default 0.
- `brands`: tambah `is_active` boolean default true, `sort_order`.
- `categories`: tambah `description` text nullable, `highlights` json nullable, `is_active` boolean default true.
- `certifications`: tambah `type` string(30), `description` text nullable, `is_active` boolean default true, `sort_order`.
- `warehouses`: tambah `region` string(60) nullable, `address` text nullable, `supports_same_day` boolean default false, `sort_order`.
- `products`: tambah `base_price` unsignedBigInteger (index), `min_stock` decimal(12,4) default 0, `badge_tone` string(20) nullable, `standard_code` string(60) nullable, `is_featured` boolean default false, `image_path` string nullable. `image`, `badge_note`, `is_active`, `sort_order` sudah ada.
- `product_specs`: tambah `tone` string(20) nullable.
- `price_tiers`: tambah unique `['product_id', 'min_qty']`.
- `work_types`: tambah `description` text nullable, `show_in_mini` boolean default false.
- `openings`: tambah `icon` string(60) nullable.
- `calc_methods`: tambah `code` string(40), `badge` string(60) nullable, `options` json nullable, `is_active` boolean default true; unique `['work_type_id', 'code']`.
- `calc_components`: tambah `rounding` string(20) default `auto`, `min_qty` decimal(12,4) default 0.
- `inquiries`: tambah `code` string(20) unique, `submission_token` string(36) unique, `source` string(30), `file_name` string nullable, `internal_note` text nullable, `consented_at` timestamp nullable, `handled_by` foreignId nullable `users` nullOnDelete, `handled_at` timestamp nullable.

Buat 9 migrasi baru sesuai spec §10.2. `inquiry_items.product_id` nullable `nullOnDelete`; `inquiries.submission_token` unique.

- [ ] **Step 4: Jalankan migrasi dan test**

Run: `php artisan migrate:fresh`
Expected: semua migrasi sukses.

Run: `php artisan test --filter=SchemaTest`
Expected: PASS (2 tests).

- [ ] **Step 5: Commit**

```bash
git add database/migrations tests/Feature/SchemaTest.php
git commit -m "feat: adapt catalog and inquiry schema"
```

---

### Task 4: Model, relasi, cast, factory

**Files:**
- Create: `app/Models/Unit.php`, `Brand.php`, `Category.php`, `Certification.php`, `Warehouse.php`, `Product.php`, `ProductSpec.php`, `PriceTier.php`, `Stock.php`, `WorkType.php`, `WorkTypeInput.php`, `Opening.php`, `CalcMethod.php`, `CalcComponent.php`, `Inquiry.php`, `InquiryItem.php`, `Fleet.php`, `Setting.php`, `SiteStat.php`, `Feature.php`, `CompanyCertification.php`, `Testimonial.php`, `Project.php`, `Faq.php`
- Create: `database/factories/UnitFactory.php`, `BrandFactory.php`, `CategoryFactory.php`, `CertificationFactory.php`, `WarehouseFactory.php`, `ProductFactory.php`, `ProductSpecFactory.php`, `PriceTierFactory.php`, `StockFactory.php`
- Test: `tests/Feature/ModelRelationsTest.php`

**Interfaces:**
- Produces: relasi dan cast yang dipakai semua task berikutnya. Nama method: `product->priceTiers()`, `product->specs()`, `product->stocks()`, `product->certifications()`, `category->products()`, `workType->methods()`, `calcMethod->components()`, `inquiry->items()`, `stock->warehouse()`.
- Produces: `Product::scopeActive($query)`.
- Produces: `Product::imageUrl(): ?string` — `image_path` (via `Storage::url`) jika ada, selain itu `image`.
- Produces: factory default valid untuk `Product` (butuh `category_id`, `base_unit_id`, `sell_unit_id`; factory membuatnya otomatis).

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\CalcMethod;
use App\Models\Category;
use App\Models\Product;
use App\Models\WorkType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_relations(): void
    {
        $product = Product::factory()->create();

        $this->assertInstanceOf(Category::class, $product->category);
        $this->assertNotNull($product->baseUnit);
        $this->assertNotNull($product->sellUnit);
        $this->assertCount(0, $product->specs);
    }

    public function test_work_type_relations(): void
    {
        $workType = WorkType::factory()->create();
        $method = CalcMethod::factory()->for($workType)->create();

        $this->assertTrue($workType->methods->contains($method));
        $this->assertSame('wall', $workType->geometry_kind);
    }

    public function test_active_scope_excludes_inactive_products(): void
    {
        Product::factory()->create(['is_active' => false]);
        Product::factory()->create(['is_active' => true]);

        $this->assertSame(1, Product::active()->count());
    }
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=ModelRelationsTest`
Expected: FAIL — class `App\Models\Product` tidak ada.

- [ ] **Step 3: Buat model**

Semua model memakai `$fillable` atau `$guarded = []`. Cast yang wajib:

- `Product`: `base_price` integer, `sell_unit_qty` float, `sell_rounding` float, `moq` float, `weight_kg` float, `min_stock` float, `is_featured` bool, `is_active` bool.
- `PriceTier`: `min_qty` float, `price` integer.
- `Stock`: `qty` float.
- `WorkType`: `default_wastage` float, `show_in_mini` bool, `is_active` bool.
- `WorkTypeInput`: semua nilai float.
- `CalcComponent`: `ratio` float, `min_qty` float.
- `Inquiry`: `payload` array, `consented_at` datetime, `handled_at` datetime.
- `Category`: `highlights` array.
- `CalcMethod`: `options` array.
- `Project`: `specs` array.

Relasi: ikuti spec §10.3. `Product` punya `hasMany` `productSpecs` (alias `specs`), `priceTiers`, `stocks`, dan `belongsToMany` `certifications` dengan pivot table `product_certifications` (tanpa timestamps). `Setting` punya static `get(string $key, mixed $default = null): mixed` dan `set(string $key, mixed $value): void`; `get` membaca kolom `value` dan mengembalikan `$default` jika key tidak ada.

- [ ] **Step 4: Buat factory**

`ProductFactory` membuat `Category::factory()`, `Unit::factory()` untuk base/sell, `sku` unik `fake()->unique()->bothify('SKU-####-????')`, `slug` dari nama, `base_price` 10000–1000000, `is_active` true. Factory lain mengisi kolom wajib saja. `PriceTierFactory` memberi `label = 'Grosir'`, `min_qty = 10`, `price = 10000`.

- [ ] **Step 5: Jalankan test**

Run: `php artisan test --filter=ModelRelationsTest`
Expected: PASS (3 tests). Jika factory `WorkType` belum ada, buat juga `WorkTypeFactory` dan `CalcMethodFactory` dengan `geometry_kind=wall`, `basis_unit_code=m2`.

- [ ] **Step 6: Commit**

```bash
git add app/Models database/factories tests/Feature/ModelRelationsTest.php
git commit -m "feat: add models, relations, casts, and factories"
```

---

### Task 5: Seeder katalog

**Files:**
- Create: `database/seeders/CatalogSeeder.php`
- Create: `database/seeders/AdminUserSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Test: `tests/Feature/CatalogSeederTest.php`

**Interfaces:**
- Consumes: model Task 4.
- Produces: data demo yang dipakai test katalog dan Plan 2.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Unit;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
    }

    public function test_seeds_catalog_products_with_prices_and_tiers(): void
    {
        $besi = Product::where('sku', 'KS-DEF-13-12M')->firstOrFail();

        $this->assertSame(142000, $besi->base_price);
        $this->assertSame(134500, $besi->priceTiers()->where('min_qty', 100)->value('price'));
        $this->assertSame(850.0, (float) $besi->stocks()->sum('qty'));
    }

    public function test_seeds_units_with_display_metadata(): void
    {
        $sak = Unit::where('code', 'sak')->firstOrFail();

        $this->assertSame('Sak', $sak->symbol);
        $this->assertTrue($sak->is_discrete);
        $this->assertSame(0, $sak->decimals);
    }

    public function test_hebel_uses_pcs_base_and_m3_sell_unit(): void
    {
        $hebel = Product::where('sku', 'CTC-AAC-100MM')->firstOrFail();

        $this->assertSame('pcs', $hebel->baseUnit->code);
        $this->assertSame('m3', $hebel->sellUnit->code);
        $this->assertSame(83.33, (float) $hebel->sell_unit_qty);
    }
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=CatalogSeederTest`
Expected: FAIL — seeder tidak ada.

- [ ] **Step 3: Buat `CatalogSeeder`**

Urutan: units → brands → categories → certifications → warehouses → products → specs → tiers → stocks → certifications pivot.

Units: `pcs` (Pcs, discrete), `sak` (Sak, discrete), `btg` (Btg, discrete), `m2` (m², kontinu, 2 desimal), `m3` (m³, kontinu, 3 desimal), `dus` (Dus, discrete), `pail` (Pail, discrete), `set` (Set, discrete), `kg` (Kg, kontinu, 2), `ton` (Ton, kontinu, 2), `lembar` (Lembar, discrete), `roll` (Roll, discrete).

Brands (slug): `krakatau-steel`, `semen-gresik`, `roman`, `citicon`, `bmt`, `aquaproof`, `mortar-utama`, `indogress`.

Categories (slug, icon): `besi-baja` (iron), `semen-mortar` (inventory_2), `pasir-bata` (layers), `keramik-granit` (grid_on), `baja-ringan` (roofing), `pipa-sanitari` (plumbing), `cat-waterproofing` (format_paint). Isi `description` dan `highlights` 3 baris dari kartu kategori beranda.

Certifications: SNI (`sni`), Mill Certificate (`mill_certificate`), TKDN (`tkdn`), Green Label (`green_label`), ISO 9001 (`iso`).

Warehouses: `Cikarang Barat` (same day), `Pulogadung` (same day), `Bekasi` (same day), `Tangerang Bitung`, `Cilegon`, `Surabaya Margomulyo`.

Products wajib (15):

| SKU | Nama | Kategori | Merek | base/sell/qty | Harga | Tier | Stok |
|---|---|---|---|---|---|---|---|
| KS-DEF-13-12M | Besi Beton Ulir D13 SNI TS420 Krakatau Steel | besi-baja | krakatau-steel | btg/btg/1 | 142000 | 100→134500 | Cikarang 850 |
| SIG-PPC-40KG | Semen Gresik PPC 40 Kg Kantong Kraft | semen-mortar | semen-gresik | sak/sak/1 | 53000 | 200→49500 | Cikarang 2400 |
| RMN-CALA-6060-GP | Granit Tile 60x60 Glazed Polished Roman Calacatta | keramik-granit | roman | m2/dus/1.44 | 185000 | 60→178000 | Cikarang 450 |
| CTC-AAC-100MM | Bata Ringan Hebel Citicon AAC Tebal 10 cm | pasir-bata | citicon | pcs/m3/83.33 | 630000 | 10→595000 | Cikarang 10000 (≈120 m³) |
| BJ-C75-075-6M | Baja Ringan Kanal C75 Tebal 0.75mm BMT | baja-ringan | bmt | btg/btg/1 | 88000 | 200→82500 | Cikarang 1250 |
| AQP-GREY-20KG | Cat Pelapis Anti Bocor Aquaproof 20 Kg | cat-waterproofing | aquaproof | pail/pail/1 | 890000 | 10→845000 | Cikarang 85 |
| PAS-COR | Pasir Beton Cor | pasir-bata | — | m3/m3/1 | 280000 | — | Cikarang 200 |
| SPLIT-1-2 | Split Batu Pecah 1-2 | pasir-bata | — | m3/m3/1 | 320000 | — | Cikarang 150 |
| HBL-THINBED | Perekat Hebel Thinbed 40 Kg | semen-mortar | mortar-utama | sak/sak/1 | 85000 | — | Cikarang 500 |
| ADHESIVE-TILE | Perekat Keramik Tile Adhesive 20 Kg | keramik-granit | — | sak/sak/1 | 89000 | — | Cikarang 400 |
| ANGKUR-HEBEL | Angkur Hebel Set | besi-baja | — | set/set/1 | 25000 | — | Cikarang 300 |
| NAT-GRANIT | Nat Keramik Abu-abu 1 Kg | keramik-granit | — | kg/kg/1 | 45000 | — | Cikarang 120 |
| CAT-PAIL | Cat Tembok Interior Putih 20 Kg | cat-waterproofing | — | pail/pail/1 | 850000 | — | Cikarang 60 |
| ALKALI-PAIL | Cat Dasar Anti-Alkali 20 Kg | cat-waterproofing | — | pail/pail/1 | 420000 | — | Cikarang 40 |
| BATA-MERAH | Bata Merah Press | pasir-bata | — | pcs/pcs/1 | 850 | — | Cikarang 20000 |

Tambahan:
- `weight_kg` sesuai spec §11.2: besi 12.48, semen 40, granit 20/dus, hebel 650/m³ (per satuan jual = 650 kg karena 1 m³), baja 5, aquaproof 20, pasir 1400/m³, split 1350/m³, thinbed 40, adhesive 20, angkur 0.5, nat 1, cat 20, alkali 20, bata 1.8.
- Badge: besi `SNI` tone success, semen `SNI` success, granit `GRADE 1 AAA` info, hebel `SNI` success, baja `G550` primary, aquaproof `SNI` success.
- `standard_code`: besi `SNI 2052:2017`, semen `SNI 7064:2014`, granit `SNI ISO 13006`, hebel `SNI 8640:2018`, baja `SNI 8399:2017`, aquaproof `SNI 0038:2011`.
- Spesifikasi: salin 4 baris yang tampil di kartu katalog untuk 6 produk pertama. Produk BOM cukup 1–2 baris.
- `is_featured`: besi, semen, granit, hebel.
- Stok tambahan: semen di Bekasi 1800; besi di Pulogadung 400; granit di Tangerang 120.
- Foto: pakai URL `https://lh3.googleusercontent.com/...` dari kartu masing-masing di template. Untuk produk BOM tanpa foto, `image = null`.

- [ ] **Step 4: Buat `AdminUserSeeder`**

Satu user: `name = 'Admin KaryaMaterial'`, email dari `env('ADMIN_EMAIL', 'admin@karyamaterial.test')`, password `Hash::make(env('ADMIN_PASSWORD', 'password'))`. Jangan jalankan di produksi dengan password default; catat di README Plan 2.

`DatabaseSeeder` memanggil `CatalogSeeder` dan `AdminUserSeeder`.

- [ ] **Step 5: Jalankan test**

Run: `php artisan test --filter=CatalogSeederTest`
Expected: PASS (3 tests).

- [ ] **Step 6: Commit**

```bash
git add database/seeders database/factories tests/Feature/CatalogSeederTest.php
git commit -m "feat: seed catalog demo data"
```

---

### Task 6: PricingService dan format Rupiah

**Files:**
- Create: `app/Services/PricingService.php`
- Create: `app/Support/Rupiah.php`
- Test: `tests/Unit/PricingServiceTest.php`

**Interfaces:**
- Produces: `PricingService::priceForQty(Product $product, float $qty): array{unit_price:int, tier_label:?string}`.
- Produces: `PricingService::lineTotal(Product $product, float $qty): int`.
- Produces: `Rupiah::format(int $amount): string` → `"Rp 142.000"`.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\PriceTier;
use App\Services\PricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingServiceTest extends TestCase
{
    use RefreshDatabase;

    private function productWithTier(): Product
    {
        $product = Product::factory()->create(['base_price' => 142000]);
        PriceTier::factory()->for($product)->create(['min_qty' => 100, 'price' => 134500]);
        PriceTier::factory()->for($product)->create(['min_qty' => 500, 'price' => 130000]);

        return $product;
    }

    public function test_below_first_tier_uses_base_price(): void
    {
        $result = app(PricingService::class)->priceForQty($this->productWithTier(), 99.99);

        $this->assertSame(142000, $result['unit_price']);
        $this->assertNull($result['tier_label']);
    }

    public function test_exactly_at_tier_boundary_uses_tier_price(): void
    {
        $result = app(PricingService::class)->priceForQty($this->productWithTier(), 100);

        $this->assertSame(134500, $result['unit_price']);
        $this->assertSame('Grosir', $result['tier_label']);
    }

    public function test_uses_highest_matching_tier(): void
    {
        $result = app(PricingService::class)->priceForQty($this->productWithTier(), 600);

        $this->assertSame(130000, $result['unit_price']);
    }

    public function test_line_total_multiplies_integer_price(): void
    {
        $product = $this->productWithTier();

        $this->assertSame(13450000, app(PricingService::class)->lineTotal($product, 100));
    }

    public function test_rupiah_format(): void
    {
        $this->assertSame('Rp 142.000', \App\Support\Rupiah::format(142000));
        $this->assertSame('Rp 0', \App\Support\Rupiah::format(0));
    }
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=PricingServiceTest`
Expected: FAIL — class tidak ada.

- [ ] **Step 3: Implementasikan**

`priceForQty`: query tier `where('min_qty', '<=', $qty)->orderByDesc('min_qty')->first()`; fallback `base_price`, `tier_label = null`. Label tier di test adalah `'Grosir'`; factory `PriceTier` mengisi `label = 'Grosir'`.

`lineTotal`: `unit_price * $qty`, dibulatkan ke integer.

`Rupiah::format`: `'Rp ' . number_format($amount, 0, ',', '.')`.

- [ ] **Step 4: Jalankan test**

Run: `php artisan test --filter=PricingServiceTest`
Expected: PASS (5 tests).

- [ ] **Step 5: Commit**

```bash
git add app/Services/PricingService.php app/Support/Rupiah.php tests/Unit/PricingServiceTest.php
git commit -m "feat: add pricing service with tier resolution"
```

---

### Task 7: Katalog dinamis

**Files:**
- Modify: `app/Http/Controllers/CatalogController.php`
- Modify: `resources/views/catalog/index.blade.php`
- Create: `resources/views/partials/product-card.blade.php`
- Test: `tests/Feature/CatalogTest.php`

**Interfaces:**
- Consumes: `PricingService::priceForQty` (Task 6), model (Task 4), seed (Task 5).
- Produces: view `catalog.index` dengan variabel `$products`, `$categories`, `$brands`, `$certifications`, `$warehouses`, `$filters` (array query aktif), `$mode`, `$view`.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Certification;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_filters_by_category_and_search(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['sku' => 'AAA-001', 'name' => 'Alpha']);
        Product::factory()->create(['sku' => 'BBB-002', 'name' => 'Beta']);

        $this->get('/katalog?category='.$category->slug.'&q=Alpha')
            ->assertOk()
            ->assertSee('AAA-001')
            ->assertDontSee('BBB-002');
    }

    public function test_filters_by_brand_certification_and_warehouse(): void
    {
        $brand = Brand::factory()->create();
        $cert = Certification::factory()->create(['type' => 'sni']);
        $warehouse = Warehouse::factory()->create();
        $match = Product::factory()->for($brand)->create(['sku' => 'MATCH-1']);
        $match->certifications()->attach($cert);
        Stock::factory()->for($match)->for($warehouse)->create(['qty' => 5]);
        Product::factory()->create(['sku' => 'OTHER-1']);

        $this->get('/katalog?brand='.$brand->slug)->assertSee('MATCH-1')->assertDontSee('OTHER-1');
        $this->get('/katalog?certification=sni')->assertSee('MATCH-1')->assertDontSee('OTHER-1');
        $this->get('/katalog?warehouse='.$warehouse->id)->assertSee('MATCH-1')->assertDontSee('OTHER-1');
    }

    public function test_inactive_products_are_hidden(): void
    {
        Product::factory()->create(['sku' => 'AKTIF-1', 'is_active' => true]);
        Product::factory()->create(['sku' => 'MATI-1', 'is_active' => false]);

        $this->get('/katalog')->assertSee('AKTIF-1')->assertDontSee('MATI-1');
    }

    public function test_search_escapes_like_wildcards(): void
    {
        Product::factory()->create(['sku' => 'PLAIN-1', 'name' => 'Semen Biasa']);
        Product::factory()->create(['sku' => 'PCT-1', 'name' => 'Diskon 100% Semen']);

        $this->get('/katalog?q=%25')
            ->assertOk()
            ->assertDontSee('PCT-1');
    }

    public function test_sort_price_ascending_and_pagination(): void
    {
        Product::factory()->create(['sku' => 'MURAH-1', 'base_price' => 10000]);
        Product::factory()->create(['sku' => 'MAHAL-1', 'base_price' => 900000]);

        $this->get('/katalog?sort=price_asc')
            ->assertOk()
            ->assertSeeInOrder(['MURAH-1', 'MAHAL-1']);

        Product::factory()->count(13)->create();
        $response = $this->get('/katalog');
        $response->assertViewHas('products', fn ($products) => $products->count() === 12);
    }
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=CatalogTest`
Expected: FAIL — controller belum memfilter.

- [ ] **Step 3: Implementasikan controller**

Query dasar `Product::query()->active()->with(['brand', 'category', 'productSpecs', 'priceTiers', 'certifications', 'stocks.warehouse'])`.

- `q`: `where(fn ($q) => $q->where('name', 'like', "%{$escaped}%")->orWhere('sku', 'like', "%{$escaped}%")->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$escaped}%")))`. Escape `\`, `%`, `_` sebelum dipakai.
- `category`: `whereHas('category', fn ($q) => $q->where('slug', $request->category))`.
- `brand`: `whereHas('brand', fn ($q) => $q->where('slug', $request->brand))`.
- `certification`: `whereHas('certifications', fn ($q) => $q->where('type', $request->certification))`.
- `warehouse`: `whereHas('stocks', fn ($q) => $q->where('warehouse_id', $request->warehouse)->where('qty', '>', 0))`.
- `same_day`: `whereHas('stocks', fn ($q) => $q->where('qty', '>', 0)->whereHas('warehouse', fn ($w) => $w->where('supports_same_day', true)))`.
- `price_min`/`price_max`: `whereBetween('base_price', [...])` atau `>=`/`<=`.
- Sort: `popular` default (`is_featured desc`, `sort_order asc`, `id desc`), `price_asc`, `price_desc`, `promo` (`whereHas('priceTiers')` lalu popular), `stock_desc` (`withSum('stocks as stock_total', 'qty')` lalu `orderByDesc('stock_total')`).
- `paginate(12)->withQueryString()`.
- Sidebar counts: `Category::withCount(['products' => fn ($q) => $q->active()])`, `Brand::withCount(...)`, certification counts, warehouse counts. Hanya tampilkan yang count > 0 untuk merek/gudang. Kirim juga `$productCount = Product::active()->count()` untuk badge "SKU Terverifikasi".
- `$mode = $request->input('mode', 'retail')`; `$view = $request->input('view', 'grid')`.

- [ ] **Step 4: Ubah view katalog**

Ganti grid kartu hardcoded dengan `@foreach ($products as $product) @include('partials.product-card', ['product' => $product]) @endforeach`. Filter sidebar jadi loop dari variabel controller; setiap link mempertahankan query lain dengan `request()->except(...)` dan `http_build_query`. Ganti teks "148 SKU Terverifikasi" dengan `{{ $productCount }} SKU Terverifikasi` dan ringkasan "Menampilkan 1 - 6 dari 148" dengan angka pagination.

`product-card.blade.php`: salin struktur kartu katalog (badge, nama, SKU, 4 spec, foto, stok, harga, qty stepper, tombol). Isi dinamis:

- Merek: `$product->brand?->name` uppercase.
- Badge: `$product->badge_note` + class berdasarkan `$product->badge_tone`.
- Foto: `src="{{ $product->imageUrl() }}"`.
- Harga: `Rupiah::format($product->base_price)`; tier pertama `$product->priceTiers->sortBy('min_qty')->first()`.
- Stok: gudang dengan `stocks` terbesar; tampilan `qty / sell_unit_qty` + `sellUnit->symbol`.
- Nama/SKU: link ke `route('catalog.show', $product->slug)` (route dibuat Task 8). Sementara `url('/katalog/'.$product->slug)`.
- Form tambah keranjang: `action="{{ url('/keranjang') }}" method="POST"` dengan `@csrf`, `product_id`, `qty`. Tombol tetap sama; Plan 2 mengaktifkan route.
- Tombol sekunder tetap tampil; href ke `/rfq?type=document_request&product={slug}` atau `/kalkulator` sesuai spec §8.2.

- [ ] **Step 5: Jalankan test**

Run: `php artisan test --filter=CatalogTest`
Expected: PASS (5 tests). Jika `assertSeeInOrder` gagal karena SKU muncul di filter, batasi pencarian ke markup kartu dengan `assertSeeInOrder` hanya pada dua SKU yang tidak ada di sidebar.

- [ ] **Step 6: Commit**

```bash
git add app/Http/Controllers/CatalogController.php resources/views/catalog resources/views/partials tests/Feature/CatalogTest.php
git commit -m "feat: make catalog filterable and data-driven"
```

---

### Task 8: Halaman detail produk

**Files:**
- Create: `app/Http/Controllers/ProductController.php`
- Create: `resources/views/catalog/show.blade.php`
- Modify: `routes/web.php`
- Modify: `resources/views/partials/product-card.blade.php`
- Test: `tests/Feature/ProductDetailTest.php`

**Interfaces:**
- Produces: route `catalog.show` (`/katalog/{product:slug}`).
- Produces: variabel `$product`, `$related`.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_shows_product_detail(): void
    {
        $product = Product::factory()->create([
            'slug' => 'besi-d13', 'name' => 'Besi D13', 'sku' => 'KS-DEF-13-12M',
            'base_price' => 142000, 'is_active' => true,
        ]);

        $this->get('/katalog/besi-d13')
            ->assertOk()
            ->assertSee('Besi D13')
            ->assertSee('KS-DEF-13-12M')
            ->assertSee('Rp 142.000');
    }

    public function test_inactive_product_returns_404(): void
    {
        Product::factory()->create(['slug' => 'mati', 'is_active' => false]);

        $this->get('/katalog/mati')->assertNotFound();
    }

    public function test_shows_related_products_from_same_category(): void
    {
        $product = Product::factory()->create(['slug' => 'utama']);
        Product::factory()->create(['slug' => 'terkait', 'sku' => 'REL-1', 'category_id' => $product->category_id]);
        Product::factory()->create(['slug' => 'lain', 'sku' => 'OTHER-9']);

        $this->get('/katalog/utama')
            ->assertSee('REL-1')
            ->assertDontSee('OTHER-9');
    }
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=ProductDetailTest`
Expected: FAIL — route belum ada.

- [ ] **Step 3: Implementasikan**

Controller: `Product::where('slug', $slug)->active()->with(['brand', 'category', 'productSpecs', 'priceTiers', 'certifications', 'stocks.warehouse'])->firstOrFail()`.

Related: `Product::active()->where('category_id', $product->category_id)->whereKeyNot($product->id)->orderByDesc('is_featured')->limit(4)->get()`.

Route: `Route::get('/katalog/{product:slug}', ProductController::class)->name('catalog.show');` — letakkan setelah route `/katalog/pricelist` agar tidak tertangkap sebagai slug.

View: susun dengan bahasa visual template: breadcrumb, dua kolom, foto utama (`$product->imageUrl()`), merek/SKU/standard_code, harga + semua tier, stok per gudang, spesifikasi, sertifikasi, deskripsi, qty + tambah keranjang, tombol RFQ item ini, related products. Gunakan class dan komponen visual yang sudah ada di kartu katalog; jangan membuat gaya baru.

- [ ] **Step 4: Perbarui link kartu**

Ganti URL kartu menjadi `route('catalog.show', $product)`. Jalankan test katalog kembali untuk memastikan tidak ada regresi.

- [ ] **Step 5: Jalankan test**

Run: `php artisan test --filter=ProductDetailTest`
Expected: PASS (3 tests).

Run: `php artisan test --filter=CatalogTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Http/Controllers/ProductController.php resources/views/catalog/show.blade.php routes/web.php resources/views/partials/product-card.blade.php tests/Feature/ProductDetailTest.php
git commit -m "feat: add product detail page"
```

---

### Task 9: Price list PDF

**Files:**
- Create: `app/Http/Controllers/PriceListController.php`
- Create: `resources/views/pdf/pricelist.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/PriceListTest.php`

**Interfaces:**
- Produces: route `pricelist.download` (`/katalog/pricelist`, query `category` opsional).

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PriceListTest extends TestCase
{
    use RefreshDatabase;

    public function test_downloads_pdf_with_products(): void
    {
        Product::factory()->create(['name' => 'Besi D13', 'is_active' => true]);

        $response = $this->get('/katalog/pricelist');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_empty_catalog_still_returns_pdf(): void
    {
        $this->get('/katalog/pricelist')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_filters_by_category(): void
    {
        Product::factory()->create(['name' => 'Semen', 'is_active' => true]);
        Product::factory()->create(['name' => 'Besi', 'is_active' => true]);

        $this->get('/katalog/pricelist?category='.(Product::first()->category->slug))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=PriceListTest`
Expected: FAIL — route belum ada.

- [ ] **Step 3: Implementasikan**

Controller memuat `Product::active()->with(['brand', 'category', 'sellUnit', 'priceTiers', 'stocks'])->when($request->category, ...)->orderBy('name')->get()`, lalu `Pdf::loadView('pdf.pricelist', [...])->setPaper('a4', 'landscape')` dan `->download('price-list-karyamaterial-'.date('Y').'.pdf')`.

View PDF: header KaryaMaterial, tanggal, tabel kolom SKU, nama, merek, satuan jual, harga eceran, tier pertama, total stok. Gunakan font tanpa dependensi eksternal (DomPDF mendukung DejaVu Sans). Jika nol produk, tampilkan baris "Belum ada produk aktif".

- [ ] **Step 4: Jalankan test**

Run: `php artisan test --filter=PriceListTest`
Expected: PASS (3 tests).

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/PriceListController.php resources/views/pdf routes/web.php tests/Feature/PriceListTest.php
git commit -m "feat: add downloadable price list PDF"
```

---

### Task 10: Filament dan admin katalog

**Files:**
- Create: `app/Filament/Resources/ProductResource.php` + `app/Filament/Resources/ProductResource/Pages/*`
- Create: `app/Filament/Resources/ProductResource/RelationManagers/ProductSpecsRelationManager.php`
- Create: `.../PriceTiersRelationManager.php`
- Create: `.../StocksRelationManager.php`
- Create: `app/Filament/Resources/CategoryResource.php`, `BrandResource.php`, `UnitResource.php`, `CertificationResource.php`, `WarehouseResource.php`
- Test: `tests/Feature/AdminCatalogTest.php`

**Interfaces:**
- Consumes: semua model katalog.
- Produces: panel `/admin`; resource product dengan relasi specs/tiers/stocks dan multi-select certifications.

- [ ] **Step 1: Tulis test yang gagal**

```php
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
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --filter=AdminCatalogTest`
Expected: FAIL — `/admin` belum ada atau 404.

- [ ] **Step 3: Buat resource**

Gunakan generator versi Filament yang terpasang:

```bash
php artisan make:filament-resource Product
php artisan make:filament-relation-manager ProductResource productSpecs label
php artisan make:filament-relation-manager ProductResource priceTiers min_qty
php artisan make:filament-relation-manager ProductResource stocks warehouse_id
php artisan make:filament-resource Category
php artisan make:filament-resource Brand
php artisan make:filament-resource Unit
php artisan make:filament-resource Certification
php artisan make:filament-resource Warehouse
```

Isi `ProductResource`:

- Form groups: "Identitas" (sku, name, slug, category_id, brand_id, description, FileUpload `image_path` ke disk `public`, TextInput `image` untuk URL dummy/fallback), "Harga & Stok" (base_unit_id, sell_unit_id, sell_unit_qty, sell_rounding, moq, base_price, min_stock, weight_kg), "Tampilan" (badge_note, badge_tone select, standard_code, is_featured, is_active, sort_order), dan multi-select `certifications`.
- Table columns: foto (`imageUrl`), name, sku, category.name, base_price (format `Rp`), sum stok, is_featured, is_active; search name/sku; filter category/brand/is_active.
- Relation managers: specs (label, value, tone, sort_order), price tiers (label, min_qty, price, sort_order), stocks (warehouse_id, qty).

Resource lain cukup form/table kolom sesuai spec §10.1; tidak perlu relation manager.

- [ ] **Step 4: Seed admin dan jalankan test**

Run: `php artisan db:seed --class=AdminUserSeeder`
Run: `php artisan test --filter=AdminCatalogTest`
Expected: PASS (3 tests).

- [ ] **Step 5: Verifikasi manual**

Run: `php artisan serve`, buka `/admin`, login dengan kredensial seeder. Tambah satu produk, atur tier dan stok, pastikan muncul di `/katalog` setelah refresh.

- [ ] **Step 6: Commit**

```bash
git add app/Filament tests/Feature/AdminCatalogTest.php
git commit -m "feat: add Filament admin for catalog"
```

---

## Akhir Plan 1

Hasil yang berjalan: beranda/katalog/kalkulator/layanan tampil dengan layout template, katalog dan detail produk bersumber dari database, price list PDF dapat diunduh, dan admin dapat mengelola katalog, harga, serta stok.

Catatan: form tambah keranjang dan tombol RFQ di kartu produk sudah terpasang tetapi route-nya baru dibuat di Plan 2. Sampai Plan 2 dijalankan, tombol tersebut mengembalikan 404; alur katalog dan admin tetap berfungsi.

Plan 2 (`2026-12-04-karyamaterial-plan-2-rfq-kalkulator.md`) menambahkan keranjang, RFQ, kalkulator, konten dinamis, dan admin konten. Plan 2 bergantung pada interface dari Plan 1: `PricingService`, `Product`, seed katalog, layout, dan route publik.
