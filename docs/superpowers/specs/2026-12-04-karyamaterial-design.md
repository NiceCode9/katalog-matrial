# KaryaMaterial — Desain Katalog Material & RFQ

**Status:** draft untuk persetujuan pemilik
**Tanggal:** 2026-12-04
**Repo:** `D:\Web Personal\katalog-matrial`
**Sumber tampilan:** `docs/beranda_karyamaterial_solusi_bahan_bangunan.html`, `docs/katalog_belanja_material_bangunan.html`, `docs/kalkulator_simulasi_kebutuhan_material.html`, `docs/layanan_kontraktor_b2b_tentang_kami.html`
**Skema lama:** folder `docs/schema/` — diadaptasi, bukan diganti
**Tech stack:** Laravel + Blade + Alpine.js + Tailwind CSS 4 + Filament + MySQL

---

## 1. Ringkasan

KaryaMaterial adalah situs katalog dan pengadaan material bangunan B2B. Pengunjung dapat mencari material, melihat spesifikasi dan stok per gudang, menghitung kebutuhan material, menyusun keranjang proyek, lalu mengirim permintaan penawaran (RFQ) beserta dokumen BoQ. Tidak ada checkout atau pembayaran online: tim sales memproses RFQ, menerbitkan invoice, dan mengatur pembayaran di luar sistem.

Pemilik toko mengelola katalog, harga, stok, RFQ, dan konten marketing melalui panel admin. Pelanggan tidak memiliki akun.

Tampilan publik harus tetap sama dengan empat template HTML yang sudah ada. Layar baru (detail produk, keranjang, RFQ, hasil pencarian, PDF) memakai bahasa visual yang sama, bukan desain baru.

---

## 2. Tujuan

- Menampilkan katalog material dari database, bukan HTML statis.
- Harga eceran dan harga grosir per jumlah, stok per gudang, sertifikasi, dan spesifikasi teknis.
- Keranjang proyek tanpa login, lalu dikonversi menjadi RFQ.
- Kalkulator kebutuhan material yang memakai harga dan produk dari database.
- Panel admin untuk produk, harga, stok, RFQ, dan konten marketing.
- Tampilan publik identik dengan template: warna, font, radius, spacing, ikon, dan struktur kelas Tailwind tidak diubah.
- Cepat dan nyaman di ponsel, karena banyak pengunjung berada di lokasi proyek.

## 3. Non-tujuan dan anti-tujuan

Tidak dikerjakan di v1:

- Akun pelanggan, login pelanggan, portal B2B, price list per perusahaan, credit limit.
- Checkout online, payment gateway, order, invoice, dan reservasi stok.
- Marketplace multi-supplier atau multi-vendor.
- Multi-bahasa. Seluruh copy publik berbahasa Indonesia.
- Blog, wishlist, compare, ulasan pelanggan, dan rating publik.
- Import massal produk (kecuali pemilik sudah punya data — lihat pertanyaan terbuka).
- Kalkulator atap baja ringan dan 8 alat simulasi lain yang hanya disebut sebagai marketing copy.
- Redesign, ganti font, ganti palet, atau migrasi ke React/Vue.

Anti-tujuan:

- Jangan mengubah class Tailwind template menjadi komponen baru yang mengubah tampilan.
- Jangan memakai palet `DESIGN.md` (`#EA580C` / `#0F172A`) karena HTML memakai token Material 3 (`#a33900` / `#0b1c30`). HTML adalah sumber kebenaran.
- Jangan menampilkan harga final seolah-olah itu harga deal. Harga web adalah estimasi; harga final keluar di penawaran sales.

---

## 4. Pengguna dan peran

| Peran | Akses |
|---|---|
| Pengunjung (guest) | Beranda, katalog, detail produk, kalkulator, keranjang, RFQ, layanan/B2B. Tanpa login. |
| Admin/pemilik | Panel `/admin`: katalog, harga, stok, kalkulator, RFQ, konten. Satu akun. |
| Sales | Tidak dibuat sebagai peran terpisah di v1. Pemilik menangani RFQ. Bisa ditambah nanti. |

---

## 5. Ruang lingkup v1

### 5.1 Publik

- 4 halaman yang sudah ada: Beranda, Katalog, Kalkulator, Layanan/B2B/Tentang Kami.
- Halaman baru: detail produk, keranjang, form RFQ, hasil pencarian (memakai ulang katalog), price list PDF.
- Header dan footer dari Beranda dipakai di semua halaman.
- Keranjang disimpan di session browser.
- RFQ menyimpan data kontak, item, preferensi pembayaran, dan file BoQ.
- Kalkulator 4 modul utama:
  1. Pasangan dinding & plesteran.
  2. Lantai keramik & granit.
  3. Pengecatan interior & eksterior.
  4. Pengecoran beton & kolom balok.
- Kalkulator mini di Beranda: dinding, lantai, cat.
- PDF: rekap BOM kalkulator dan price list katalog.
- WhatsApp: review BOM dan konsultasi, memakai link `wa.me` biasa.

### 5.2 Admin

- Produk: CRUD, foto, spesifikasi, sertifikasi, harga eceran, tier harga grosir, stok per gudang, badge, featured.
- Katalog: kategori, merek, unit, sertifikasi, gudang.
- Kalkulator: work type, input, bukaan, metode, komponen BOM, rasio, formula, pembulatan.
- RFQ: daftar masuk, detail item, unduh lampiran, status, catatan internal.
- Konten: setting situs, statistik, value pillar, benefit B2B, sertifikasi perusahaan, armada, testimoni, portofolio, FAQ.
- Dashboard ringkas: RFQ baru, produk aktif, stok kritis.

### 5.3 Tidak termasuk v1

Lihat bagian 3.

---

## 6. Tech stack

| Lapisan | Pilihan | Alasan |
|---|---|---|
| Backend | Laravel versi stabil terbaru (pemasangan oleh pemilik) | Sudah dikuasai pemilik; ekosistem admin dan validasi lengkap. |
| PHP | 8.3+ | Kebutuhan Laravel/Filament terbaru. |
| Database | MySQL 8 / MariaDB 10.6+ (produksi), SQLite (test lokal) | Sederhana, cocok untuk shared hosting/VPS. |
| Tampilan publik | Blade + Tailwind CSS 4 + Alpine.js 3 | Markup template dipakai apa adanya; tidak perlu menulis ulang ke React/Vue. |
| Build | Vite | Standar Laravel; CSS/JS di-bundle, bukan CDN. |
| Admin | Filament (versi stabil terbaru) | CRUD cepat, auth siap, tabel/filter/relasi manager. |
| PDF | `barryvdh/laravel-dompdf` | Dua kebutuhan PDF: BOM dan price list. |
| Test | PHPUnit/Pest bawaan Laravel | Unit test kalkulator + feature test alur utama. |
| Mail | Laravel Mail, dikirim sinkron | Notifikasi RFQ baru; tanpa queue di v1. |
| Storage | `public` disk untuk foto produk, `local/private` untuk BoQ | BoQ tidak boleh bisa diakses publik. |
| Search | SQL `LIKE` | 148 SKU; tidak perlu search engine. |

Keputusan penting:

- **Tailwind 4, CSS-first.** Laravel 13 sudah membawa Tailwind 4 + `@tailwindcss/vite`; jangan turunkan ke v3. Token ditulis di `resources/css/app.css` memakai `@theme`; tidak ada `tailwind.config.js`/`.cjs`, tidak ada PostCSS config.
- **Token template dipetakan ke `@theme`.** Colors (47), spacing (9), fontFamily (14), fontSize (14) disalin persis. Radius: `--radius` 0.125rem, `--radius-sm` 0.125rem, `--radius-lg` 0.25rem, `--radius-xl` 0.5rem. `--shadow-sm` dioverride ke `0 1px 2px 0 rgb(0 0 0 / 0.05)`.
- **`rounded-full` butuh override.** Nilai bawaan v4 `calc(infinity * 1px)`, template memakai 0.75rem. `@utility rounded-full` tidak menang atas utility bawaan; pakai `@layer utilities { .rounded-full { border-radius: 0.75rem } }` (sudah diverifikasi lewat build).
- **Tidak perlu shim warna border.** v4 memakai `currentColor`, tetapi satu-satunya `border` tanpa warna di template sudah berpasangan dengan `border-outline/20`.
- **Jangan memakai CDN Tailwind di produksi.** Markup tetap, CSS dikompilasi.
- **Tidak ada React/Vue.** Alpine hanya untuk interaksi ringan; kalkulator memakai JavaScript biasa + endpoint JSON.
- **Panel admin memakai tampilan Filament.** Ini internal, tidak terlihat pelanggan, dan tidak perlu mengikuti template publik.

---

## 7. Peta halaman dan route

| Method | Route | Controller | Keterangan |
|---|---|---|---|
| GET | `/` | `HomeController@index` | Beranda. |
| GET | `/katalog` | `CatalogController@index` | Filter, sort, search, pagination. |
| GET | `/katalog/{product:slug}` | `ProductController@show` | Detail produk (layar baru). |
| GET | `/katalog/pricelist` | `PriceListController@download` | PDF price list; query `category` opsional. |
| GET | `/kalkulator` | `CalculatorController@index` | Kalkulator 4 modul. |
| POST | `/kalkulator/hitung` | `CalculatorController@calculate` | JSON BOM; dipakai kalkulator penuh dan mini. |
| POST | `/kalkulator/keranjang` | `CartController@addCalculation` | Tambah semua item BOM ke keranjang. |
| GET | `/kalkulator/pdf` | `CalculatorController@pdf` | PDF rekap BOM dari input terakhir. |
| GET | `/keranjang` | `CartController@index` | Halaman keranjang (layar baru). |
| POST | `/keranjang` | `CartController@store` | Tambah item. |
| PATCH | `/keranjang/{product}` | `CartController@update` | Ubah qty. |
| DELETE | `/keranjang/{product}` | `CartController@destroy` | Hapus item. |
| GET | `/rfq` | `RfqController@create` | Form RFQ + ringkasan keranjang (layar baru). |
| POST | `/rfq` | `RfqController@store` | Simpan inquiry + item + file. Dipakai juga oleh form di halaman layanan. |
| GET | `/rfq/sukses/{inquiry:code}` | `RfqController@success` | Halaman sukses setelah RFQ terkirim. |
| GET | `/layanan` | `PageController@services` | Layanan/B2B/Tentang Kami. |
| GET | `/admin` | Filament | Panel admin. |

Catatan:

- Pencarian header submit ke `/katalog?q=...`, bukan halaman terpisah.
- Anchor `#form-rfq` di halaman layanan tetap dipertahankan.
- Tombol "Ajukan Akun B2B" dan "Daftar Rekening Tempo" mengarah ke form RFQ dengan `?type=credit_application`.
- Tombol "Upload BoQ" mengarah ke `/rfq`; form RFQ adalah satu-satunya tempat upload file.

---

## 8. Spesifikasi halaman

### 8.1 Beranda

Sumber data:

- Hero: `settings` (badge, judul, subjudul, gambar, label/URL CTA).
- Statistik hero: `site_stats` section `hero`.
- Kalkulator mini: `work_types` + `calc_methods` + `calc_components` + produk/harga; 3 tab (dinding, lantai, cat).
- Kategori unggulan: 6 `categories` aktif, dengan `description`, `highlights`, jumlah produk, dan harga mulai.
- Produk terlaris: `products.is_featured`, maksimal 4, dengan harga eceran + tier pertama + stok.
- Value pillar: `features` section `home_value`.
- Testimoni/portofolio: `testimonials`, maksimal 3.
- CTA BoQ/RAB: `settings` + link ke `/rfq`.

Perilaku:

- Tab kalkulator mini memanggil endpoint kalkulator dan menampilkan 2 komponen pertama + total estimasi.
- "Buka Rincian & Order" membuka `/kalkulator?work={slug}&method={code}` dengan input terisi.
- Tombol "Unduh Katalog Harga {tahun} (PDF)" mengunduh price list.
- Tombol "Tambah ke Keranjang Proyek" menambah item dan menampilkan toast.
- Upload BoQ di CTA mengarah ke `/rfq`, bukan upload terpisah tanpa kontak.

### 8.2 Katalog

Sumber data:

- Produk aktif + kategori, merek, sertifikasi, harga, stok, spesifikasi, tier.
- Filter:
  - Kategori (flat, hitungan produk).
  - Sertifikasi per tipe (`sni`, `mill_certificate`, `tkdn`, `green_label`).
  - Rentang harga (`base_price`).
  - Merek.
  - Gudang (produk yang punya stok > 0 di gudang tersebut).
  - "Siap Kirim Hari Ini" (gudang `supports_same_day` dan stok > 0).
  - Tipe pembelian: `retail` / `tender` (query mode; tidak mengubah data).
- Sort:
  - Paling populer: `is_featured` desc, `sort_order` asc.
  - Harga termurah/termahal: `base_price`.
  - Promo partai besar: produk yang punya `price_tiers`.
  - Stok terbanyak: total stok desc.
- Search: nama, SKU, merek.
- Pagination: 12 per halaman.
- Grid/list: query `view`; list memakai kartu satu kolom dengan markup yang sama.
- Angka "148 SKU" = jumlah produk aktif; angka kategori/brand/sertifikasi dihitung dari query.

Kartu produk:

- Badge merek + badge status (dari `badge_note` + `badge_tone`).
- Nama, SKU, `standard_code`.
- 4 spesifikasi teratas (`product_specs`).
- Foto + label stok gudang dengan stok terbanyak.
- Harga eceran + tier pertama (jika ada); harga per satuan jual.
- Qty stepper + tombol tambah keranjang.
- Tombol sekunder:
  - "Request Surat Uji Tarik Pabrik" → inquiry `document_request`.
  - "Hitung Kubikasi Adukan" → kalkulator beton.
  - "Kirim Sampel Gratis" → inquiry `sample_request`.
  - "Simulasi Luas Dinding Proyek" → kalkulator dinding.
  - "Download Metode Kerja" → inquiry `document_request`.
  - "Garansi Anti Karat" → halaman layanan atau WhatsApp.
- Klik nama/foto → detail produk.

### 8.3 Detail produk (layar baru, gaya sama)

- Breadcrumb.
- Merek, nama, SKU, `standard_code`, badge.
- Foto utama.
- Harga eceran + tabel semua tier harga.
- Stok per gudang.
- Spesifikasi lengkap.
- Sertifikasi.
- Deskripsi.
- Qty stepper + tambah keranjang.
- Tombol RFQ untuk item ini.
- Produk terkait dari kategori yang sama.

Tidak ada galeri multi-foto di v1; satu foto utama. Galeri bisa ditambah nanti.

### 8.4 Kalkulator

Empat modul, masing-masing memakai pola template: Step 1 dimensi, Step 2 bukaan (khusus dinding), Step 3 material/metode, Step 4 wastage, panel BOM sticky di kanan.

Modul:

1. **Dinding & plesteran**
   - Input: panjang, tinggi, jumlah sisi, pintu, jendela.
   - Metode: hebel + thinbed, hebel + konvensional, bata merah + konvensional.
   - Komponen: bata, perekat/semen, angkur/pasir.
2. **Lantai keramik & granit**
   - Input: panjang, lebar.
   - Metode: granit 60x60.
   - Komponen: granit (dus), tile adhesive, nat.
3. **Pengecatan**
   - Input: panjang, tinggi, jumlah lapis.
   - Metode: 1 alkali + 2 cat.
   - Komponen: cat utama, alkali, (opsional thinner).
4. **Pengecoran beton**
   - Input: panjang, lebar, tinggi/tebal.
   - Metode: K-225 (default), K-300.
   - Komponen: semen, pasir, split, (opsional air).
   - Rasio seed adalah nilai AHSP umum dan dapat diedit admin; bukan pengganti perhitungan struktural.

Panel kanan:

- Luas/volume efektif.
- Rincian komponen: qty, satuan, harga satuan, subtotal.
- Estimasi berat dan truk.
- Subtotal, diskon bundling (setting), PPN (setting), grand total.
- Tombol: masukkan semua ke keranjang, unduh PDF, review WhatsApp.
- Banner jaminan kuantitas.

Perilaku:

- Setiap perubahan input memanggil `POST /kalkulator/hitung` (debounce ~250 ms).
- Server menghitung ulang dari database; client tidak pernah mengirim harga.
- "Masukkan semua ke keranjang" mengirim konfigurasi kalkulator; server menghitung ulang lalu menambah item.
- Tombol "Simpan Template" dan "Riwayat Hitung" di template diganti menjadi "Unduh PDF" dan "Kirim ke WhatsApp". Tidak ada tabel riwayat.

Kalkulator mini Beranda:

- 3 tab (dinding bata merah, granit, cat).
- 2 slider (panjang, lebar/tinggi).
- Menampilkan 2 komponen pertama + total.
- Memakai endpoint dan service yang sama.

### 8.5 Keranjang (layar baru, gaya sama)

- Breadcrumb + judul "Keranjang Proyek".
- Daftar item: foto, nama, SKU, satuan, qty stepper, harga satuan (tier sesuai qty), subtotal, hapus.
- Ringkasan: subtotal estimasi, jumlah item, catatan "belum termasuk PPN/ongkir; penawaran resmi dari sales".
- Tombol "Lanjut Isi Data RFQ" → `/rfq`.
- Tombol "Lanjut Belanja" → `/katalog`.
- Jika kosong: empty state + CTA katalog.
- Floating cart di katalog/beranda tetap ada; total dihitung dari session.

### 8.6 RFQ (layar baru, gaya sama)

- Ringkasan item di kanan (dari keranjang) atau kosong jika RFQ umum.
- Form di kiri:
  - Nama perusahaan/PT/CV.
  - Nama PIC.
  - WhatsApp.
  - Email.
  - Nama & lokasi proyek.
  - Estimasi nilai pengadaan (range).
  - Preferensi pembayaran: cash/CBD, TOP 14, TOP 30, TOP 60.
  - Upload BoQ/RAB: PDF, XLSX, XLS, DOC, DOCX, DWG; maks 25 MB.
  - Catatan.
  - Consent checkbox.
- Submit:
  - Validasi server.
  - Simpan `inquiries` + `inquiry_items` + file private.
  - Generate kode RFQ.
  - Kirim email notifikasi ke admin (jika dikonfigurasi).
  - Kosongkan keranjang.
  - Tampilkan success box yang sudah ada di template.
- Halaman layanan memakai form yang sama (partial Blade), dengan anchor `#form-rfq`.

### 8.7 Layanan / B2B / Tentang Kami

- Hero: settings.
- Benefit B2B: `features` section `b2b_benefit`.
- Profil perusahaan: settings.
- Sertifikasi perusahaan: `company_certifications`.
- Armada: `fleets`.
- Portofolio: `projects`.
- RFQ: partial form.
- FAQ: `faqs`.
- CTA akhir: settings.

### 8.8 PDF

- **Price list**: semua produk aktif (opsional filter kategori), kolom SKU, nama, merek, satuan, harga eceran, tier pertama, stok total. Header KaryaMaterial + tanggal.
- **BOM kalkulator**: input, komponen, qty, harga, subtotal, diskon, PPN, total, berat/truk.
- Gaya PDF sederhana dengan palet yang sama; tidak perlu meniru layout web penuh.

### 8.9 Admin

Filament panel `/admin`, satu akun admin. Lihat bagian 12.

---

## 9. Alur data

### 9.1 Harga

- `products.base_price` = harga per **satuan jual** (`sell_unit`), di luar PPN.
- `price_tiers` = harga grosir per satuan jual untuk qty minimal tertentu.
- `priceForQty(product, qty)`:
  - Ambil tier dengan `min_qty <= qty` dan `min_qty` terbesar.
  - Jika tidak ada, pakai `base_price`.
- Harga tier dipakai di katalog (tampil), keranjang, kalkulator, dan PDF.
- Harga tidak pernah dikirim dari client; server selalu menghitung ulang.

### 9.2 Stok

- `stocks.qty` disimpan dalam **satuan dasar** (`products.base_unit`), bukan satuan jual.
- Stok total = sum qty gudang aktif, dalam satuan dasar.
- Tampilan stok dikonversi ke satuan jual: `qty_dasar / sell_unit_qty`, dibulatkan sesuai `units.decimals`.
- Kartu produk menampilkan gudang dengan stok terbanyak (setelah konversi).
- Tidak ada reservasi/pengurangan stok saat cart atau RFQ.
- Stok kritis untuk dashboard: stok total (satuan dasar) <= `products.min_stock`.

### 9.3 Keranjang

- Disimpan di session: `cart[product_id] = qty`.
- Tidak menyimpan harga.
- Validasi qty: >= `moq`, kelipatan `sell_rounding` (jika > 1), maksimal tidak dibatasi (sales bisa sourcing).
- Total dihitung saat render.
- Keranjang bisa diisi dari katalog, detail produk, atau kalkulator.
- RFQ mengambil snapshot item dari keranjang saat submit.

### 9.4 RFQ

- Satu `inquiry` bisa punya banyak `inquiry_items`.
- Item menyimpan snapshot nama, SKU, satuan, qty, harga satuan, label tier.
- File BoQ disimpan di private disk; admin mengunduh lewat route ber-auth.
- Kode RFQ: `RFQ-YYYYMMDD-XXXX` (sequence harian).
- Status: `baru` → `diproses` → `penawaran` → `selesai` / `batal`.
- Email notifikasi dikirim setelah transaksi database berhasil.

### 9.5 Kalkulator

- Input dikirim ke server; server memvalidasi dan menghitung.
- Service `CalculatorService` menjadi satu-satunya sumber formula.
- Output JSON berisi:
  - `basis` (luas/volume efektif).
  - `components[]` (product_id, nama, qty base, satuan base, qty sell, satuan sell, harga satuan, subtotal, berat).
  - `subtotal`, `discount`, `tax`, `grand_total`.
  - `weight_kg`, `truck` (nama + jumlah).
- UI hanya merender output; tidak menghitung harga sendiri.
- PDF dan "masukkan ke keranjang" memakai service yang sama.

### 9.6 Konten

- Teks tunggal (hero, kontak, CTA) di `settings`.
- Item berulang di tabel masing-masing (`site_stats`, `features`, `testimonials`, `projects`, `faqs`, `fleets`, `company_certifications`).
- Kategori punya `description` dan `highlights` JSON untuk 3 baris di kartu kategori.
- Semua konten di-cache singkat (opsional) atau dibaca langsung; volume kecil.

---

## 10. Model data

### 10.1 Tabel lama yang dipertahankan dan disesuaikan

#### `units`

- `id`
- `code` string(16) unique — kode logika, mis. `sak`, `btg`, `m3`, `m2`, `dus`, `pail`, `set`, `kg`, `ton`.
- `symbol` string(8) — tampilan, mis. `m³`, `m²`, `Sak`, `Btg`.
- `name` string
- `is_discrete` boolean default true — true untuk pcs/sak/btg/dus/pail/set/lembar/roll; false untuk m²/m³/kg/ton/liter.
- `decimals` unsignedTinyInteger default 0 — jumlah desimal tampilan.
- `timestamps`

#### `brands`

- `id`, `name`, `slug` unique
- `is_active` boolean default true
- `sort_order` unsignedSmallInteger default 0
- `timestamps`

#### `categories`

- `id`
- `parent_id` nullable FK self, nullOnDelete
- `name`, `slug` unique
- `icon` string(60) nullable — nama Material Symbols
- `description` text nullable
- `highlights` json nullable — `[{label, note}]`
- `is_active` boolean default true
- `sort_order` unsignedSmallInteger default 0
- `timestamps`

#### `certifications`

- `id`, `name` unique
- `type` string(30) — `sni`, `mill_certificate`, `tkdn`, `green_label`, `iso`, `other`
- `description` text nullable
- `is_active` boolean default true
- `sort_order` unsignedSmallInteger default 0
- `timestamps`

#### `warehouses`

- `id`, `name`, `city`
- `region` string(60) nullable
- `address` text nullable
- `supports_same_day` boolean default false
- `is_active` boolean default true
- `sort_order` unsignedSmallInteger default 0
- `timestamps`

#### `products`

- `id`
- `sku` string(40) unique
- `slug` string unique
- `name` string
- `description` text nullable
- `category_id` FK
- `brand_id` nullable FK
- `base_unit_id` FK `units`
- `sell_unit_id` FK `units`
- `sell_unit_qty` decimal(12,4) default 1 — jumlah satuan dasar per satuan jual
- `sell_rounding` decimal(6,4) default 1 — kelipatan qty jual
- `base_price` unsignedBigInteger — Rupiah per satuan jual
- `moq` decimal(12,4) default 1
- `weight_kg` decimal(10,3) nullable — berat per satuan jual
- `min_stock` decimal(12,4) default 0 — batas stok kritis dalam satuan dasar
- `image` string nullable — path storage atau URL dummy
- `image_path` string nullable — hasil upload ke disk `public`; jika ada, menggantikan `image`
- `badge_note` string(60) nullable
- `badge_tone` string(20) nullable — `success`, `info`, `warning`, `primary`, `neutral`
- `standard_code` string(60) nullable — mis. `SNI 2052:2017`
- `is_featured` boolean default false
- `is_active` boolean default true
- `sort_order` unsignedSmallInteger default 0
- `timestamps`
- Index: `category_id + is_active`, `base_price`

#### `product_specs`

- `id`
- `product_id` FK cascade
- `label` string
- `value` string
- `tone` string(20) nullable — `default`, `success`, `primary`
- `sort_order` unsignedSmallInteger default 0
- `timestamps`

#### `product_certifications`

- `product_id`, `certification_id` — composite primary key, cascade delete.

#### `price_tiers`

- `id`
- `product_id` FK cascade
- `label` string(60)
- `min_qty` decimal(12,4)
- `price` unsignedBigInteger — Rupiah per satuan jual
- `sort_order` unsignedSmallInteger default 0
- `timestamps`
- Unique: `product_id + min_qty`

#### `stocks`

- `id`
- `product_id` FK cascade
- `warehouse_id` FK cascade
- `qty` decimal(12,4) default 0
- `timestamps`
- Unique: `product_id + warehouse_id`

#### `work_types`

- `id`
- `slug` string unique
- `name` string
- `description` text nullable
- `icon` string(60) nullable
- `geometry_kind` string(20) — `wall`, `floor`, `paint`, `concrete`
- `basis_unit_code` string(16) — `m2` atau `m3`
- `default_wastage` decimal(5,2) default 10
- `show_in_mini` boolean default false
- `is_active` boolean default true
- `sort_order` unsignedSmallInteger default 0
- `timestamps`

#### `work_type_inputs`

- `id`
- `work_type_id` FK cascade
- `code` string(40)
- `label` string
- `role` string(20) — `length`, `width`, `height`, `area`, `sides`, `coats`, `thickness`, `volume`
- `unit_id` nullable FK `units`
- `min_value`, `max_value`, `step`, `default_value` decimal(10,4) nullable
- `help` string(200) nullable
- `sort_order` unsignedSmallInteger default 0
- `timestamps`
- Unique: `work_type_id + code`

#### `openings`

- `id`
- `work_type_id` FK cascade
- `label` string
- `area_m2` decimal(8,4)
- `default_count` unsignedSmallInteger default 0
- `icon` string(60) nullable
- `sort_order` unsignedSmallInteger default 0
- `timestamps`

#### `calc_methods`

- `id`
- `work_type_id` FK cascade
- `code` string(40)
- `name` string
- `note` string(200) nullable
- `badge` string(60) nullable
- `options` json nullable — mis. `{"brick":"hebel","mortar":"thinbed"}`
- `is_default` boolean default false
- `is_active` boolean default true
- `sort_order` unsignedSmallInteger default 0
- `timestamps`
- Unique: `work_type_id + code`

#### `calc_components`

- `id`
- `calc_method_id` FK cascade
- `product_id` FK restrictOnDelete
- `ratio` decimal(12,4) — jumlah satuan dasar produk per 1 satuan basis (m²/m³)
- `formula` string(40) nullable — kunci formula bernama, bukan ekspresi bebas
- `rounding` string(20) default `auto` — `auto`, `ceil`, `round`, `none`
- `min_qty` decimal(12,4) default 0 — batas minimum qty jual
- `note` string(200) nullable
- `sort_order` unsignedSmallInteger default 0
- `timestamps`

#### `inquiries`

- `id`
- `code` string(20) unique — `RFQ-YYYYMMDD-XXXX`
- `submission_token` string(36) unique — mencegah submit ganda
- `type` string(20) — `rfq`, `credit_application`, `document_request`, `sample_request`, `contact`
- `source` string(30) — `katalog`, `kalkulator`, `layanan`, `product`, `home`
- `company_name` string nullable
- `pic_name` string
- `phone` string(30)
- `email` string
- `project_name` string nullable
- `project_value_range` string(60) nullable
- `payment_pref` string(20) nullable
- `message` text nullable
- `file_path` string nullable
- `file_name` string nullable
- `payload` json nullable — input kalkulator / konteks produk
- `status` string(20) default `baru` — `baru`, `diproses`, `penawaran`, `selesai`, `batal`
- `internal_note` text nullable
- `consented_at` timestamp nullable
- `handled_by` nullable FK `users`, nullOnDelete
- `handled_at` timestamp nullable
- `timestamps`
- Index: `type + status + created_at`

### 10.2 Tabel baru

#### `inquiry_items`

- `id`
- `inquiry_id` FK cascade
- `product_id` nullable FK `products`, nullOnDelete
- `product_name` string — snapshot
- `sku` string(40) — snapshot
- `unit` string(16) — snapshot
- `qty` decimal(12,4)
- `unit_price` unsignedBigInteger — snapshot
- `tier_label` string(60) nullable
- `note` string(200) nullable
- `sort_order` unsignedSmallInteger default 0
- `timestamps`

#### `fleets`

- `id`
- `name` string
- `capacity_label` string(60) — mis. `3 - 4 Ton`
- `capacity_ton` decimal(8,2)
- `capacity_m3` decimal(8,2) nullable
- `description` text nullable
- `application` string(200) nullable
- `icon` string(60) nullable
- `image` string nullable
- `is_active` boolean default true
- `sort_order` unsignedSmallInteger default 0
- `timestamps`

#### `settings`

- `id`
- `key` string(60) unique
- `value` longText nullable
- `type` string(20) default `string` — `string`, `text`, `image`, `boolean`, `number`, `json`
- `group` string(30) default `umum` — `umum`, `beranda`, `katalog`, `kalkulator`, `layanan`, `rfq`, `pajak`
- `label` string(120) nullable
- `sort_order` unsignedSmallInteger default 0
- `timestamps`

#### `site_stats`

- `id`
- `section` string(30) — `hero`, `company`
- `value` string(40)
- `label` string(80)
- `tone` string(20) nullable
- `sort_order` unsignedSmallInteger default 0
- `is_active` boolean default true
- `timestamps`

#### `features`

- `id`
- `section` string(30) — `home_value`, `b2b_benefit`
- `icon` string(60) nullable
- `title` string
- `description` text
- `badge` string(60) nullable
- `footnote` string(200) nullable
- `tone` string(20) nullable
- `sort_order` unsignedSmallInteger default 0
- `is_active` boolean default true
- `timestamps`

#### `company_certifications`

- `id`
- `code` string(20) — `SNI`, `ISO`, `KAN`, `DJP`
- `title` string(120)
- `subtitle` string(120) nullable
- `description` text nullable
- `tone` string(20) nullable
- `sort_order` unsignedSmallInteger default 0
- `is_active` boolean default true
- `timestamps`

#### `testimonials`

- `id`
- `name` string
- `role` string(120) nullable
- `company` string(120) nullable
- `quote` text
- `rating` unsignedTinyInteger default 5
- `image` string nullable
- `project_label` string(120) nullable
- `project_meta` string(80) nullable
- `sort_order` unsignedSmallInteger default 0
- `is_active` boolean default true
- `timestamps`

#### `projects`

- `id`
- `title` string
- `category` string(80) nullable
- `description` text nullable
- `image` string nullable
- `status_label` string(60) nullable
- `specs` json nullable — `[{label, value}]`
- `footer_note` text nullable
- `sort_order` unsignedSmallInteger default 0
- `is_active` boolean default true
- `timestamps`

#### `faqs`

- `id`
- `question` string
- `answer` text
- `sort_order` unsignedSmallInteger default 0
- `is_active` boolean default true
- `timestamps`

### 10.3 Relasi utama

- `Category` hasMany `Product`; `Category` belongsTo `Category` (parent).
- `Brand` hasMany `Product`.
- `Unit` hasMany `Product` (base/sell).
- `Product` belongsTo `Category`, `Brand`, `Unit` (base/sell).
- `Product` hasMany `ProductSpec`, `PriceTier`, `Stock`, `InquiryItem`.
- `Product` belongsToMany `Certification`.
- `Warehouse` hasMany `Stock`.
- `WorkType` hasMany `WorkTypeInput`, `Opening`, `CalcMethod`.
- `CalcMethod` hasMany `CalcComponent`.
- `CalcComponent` belongsTo `Product`.
- `Inquiry` hasMany `InquiryItem`; `Inquiry` belongsTo `User` (handled_by).
- `Fleet` independent; dipakai kalkulator.

### 10.4 Data seed (agar tampilan langsung mirip template)

- Units: pcs, sak, btg, m2, m3, dus, pail, set, kg, ton, lembar, roll.
- Brands: Krakatau Steel, Master Steel, Semen Gresik/SIG, Semen Tiga Roda, Roman, Citicon, Zincalume/BMT, Aquaproof, Mortar Utama Weber, Indogress.
- Categories 7: Besi & Baja Konstruksi, Semen & Adukan Instan, Pasir/Split/Bata Ringan, Keramik & Granit, Baja Ringan & Spandek, Pipa & Sanitari, Cat & Waterproofing.
- Certifications: SNI, Mill Certificate, TKDN, Green Label, ISO 9001.
- Warehouses: Cikarang Barat, Pulogadung, Bekasi, Tangerang Bitung, Cilegon, Surabaya Margomulyo.
- Products: 6 produk katalog + 4 produk beranda (boleh overlap), lengkap dengan spesifikasi, tier, stok, badge, standard_code, dan URL gambar dummy dari HTML.
- Work types 4; inputs sesuai template; openings pintu/jendela; methods dan components sesuai formula di HTML.
- Fleets 4: Pickup L300, Truk Engkel, Truk CDD, Tronton Crane.
- Settings: kontak, alamat, hero, banner katalog, CTA, PPN 11%, diskon bundling 5%, tahun price list.
- Site stats, features, company certifications, testimonials, projects, FAQs: salin copy dan gambar dummy dari template.
- Admin user: satu akun dari seeder/env.

### 10.5 Tabel lama yang tidak dipakai

- `passkeys` — tidak dipakai v1.
- Kolom 2FA di `users` — opsional; tidak dipakai v1.
- `password_reset_tokens` — tetap dipakai untuk reset password admin.
- `cache`, `jobs`, `sessions` — tetap.

---

## 11. Aturan perhitungan kalkulator

### 11.1 Dasar

- Basis dinding: `(panjang × tinggi × sisi) − luas bukaan`; minimum 0.
- Basis lantai: `panjang × lebar` (atau luas input).
- Basis cat: luas dinding `panjang × tinggi × sisi` (tanpa bukaan di v1).
- Basis beton: `panjang × lebar × tebal`.
- Wastage: `basis × (1 + wastage/100)`.
- Komponen: `qty_base = basis_berwastage × ratio`.
- Cat: `ratio` seed adalah untuk 2 lapis; qty cat utama dikali `jumlah_lapis / 2`, alkali tetap 1 lapis. Default jumlah lapis = 2.
- Formula bernama dapat mengubah `qty_base` (mis. angkur memakai panjang/tinggi).
- Pembulatan:
  - `auto`: jika satuan dasar diskret → ceil qty dasar; lalu konversi ke satuan jual. Jika satuan jual diskret dan satuan dasar kontinu → ceil qty jual. Jika keduanya kontinu → bulatkan sesuai `decimals` satuan jual.
  - `ceil`: ceil qty jual.
  - `round`: round qty jual.
  - `none`: tanpa pembulatan.
- `min_qty` diterapkan setelah pembulatan.
- Harga: `priceForQty(product, qty_jual) × qty_jual`.
- Berat: `qty_jual × weight_kg`.

### 11.2 Seed formula dari template

**Dinding — hebel + thinbed**

- Hebel: ratio 8.33 pcs/m²; base unit pcs; sell unit m³; `sell_unit_qty` 83.3; base price 620.000/m³; weight 650 kg/m³.
- Thinbed: ratio 1/4.5 = 0.2222 sak/m²; base/sell sak; price 85.000/sak; weight 40 kg/sak.
- Angkur: formula `angkur` = `max(4, ceil(tinggi/0.6) × ceil(panjang/3) × 2)` set; price 25.000/set; weight 0.5 kg/set.
- Wastage default 10%.

**Dinding — bata merah + konvensional**

- Bata: 70 pcs/m²; price 850/pcs; weight 1.8 kg/pcs.
- Semen: 1/3 sak/m²; price 65.000/sak; weight 50 kg/sak.
- Pasir: 0.04 m³/m²; price 280.000/m³; weight 1.400 kg/m³.
- Wastage default 10%.

**Lantai — granit 60x60**

- Granit: ratio 1 m²/m²; base unit m²; sell unit dus; `sell_unit_qty` 1.44; price 185.000/dus; weight 20 kg/dus.
- Tile adhesive: 0.18 sak/m²; price 89.000/sak; weight 40 kg/sak.
- Nat: 0.075 kg/m² (seed awal); price per kg; weight 1 kg/kg. Jika produk nat tidak tersedia, komponen ini bisa dinonaktifkan admin.
- Wastage default 10%.

**Cat — 1 alkali + 2 lapis**

- Cat utama: 1/50 pail/m² (asumsi 1 pail 20 kg untuk 100 m² 2 lapis); price 850.000/pail; weight 20 kg/pail.
- Alkali: 1/120 pail/m²; price 420.000/pail; weight 20 kg/pail.
- Wastage default 5%.

**Beton — K-225 (seed AHSP umum, dapat diedit)**

- Semen: 7.4 sak/m³; price 65.000/sak; weight 50 kg/sak.
- Pasir: 0.50 m³/m³; price 280.000/m³; weight 1.400 kg/m³.
- Split: 0.75 m³/m³; price 320.000/m³; weight 1.350 kg/m³.
- Wastage default 5%.

**Beton — K-300**

- Semen 8.4 sak/m³; pasir 0.50 m³/m³; split 0.70 m³/m³.

Catatan: angka beton adalah nilai awal yang wajar, bukan standar struktural final. Admin dapat mengubah rasio dan harga. Jika pemilik punya rasio AHSP sendiri, masukkan saat implementasi.

### 11.3 Diskon, pajak, logistik

- Diskon bundling kalkulator: `settings.bundle_discount_percent` default 5.
- PPN: `settings.ppn_percent` default 11.
- Subtotal = jumlah komponen.
- Diskon = subtotal × diskon%.
- Pajak = (subtotal − diskon) × PPN%.
- Grand total = (subtotal − diskon) + pajak.
- Berat total = jumlah berat komponen.
- Truk: pilih `fleets` aktif dengan `capacity_ton` terkecil yang >= berat total; jika tidak ada, pakai armada terbesar dan hitung jumlah truk = ceil(berat / kapasitas).
- Harga di keranjang/RFQ adalah estimasi di luar PPN dan ongkir; penawaran final dari sales.

---

## 12. Admin (Filament)

Resource:

- `ProductResource` — form produk + relation manager:
  - Specs (label, value, tone, sort).
  - Price tiers (label, min_qty, price, sort).
  - Stocks (warehouse, qty).
  - Certifications (multi-select).
- `CategoryResource`, `BrandResource`, `UnitResource`, `CertificationResource`, `WarehouseResource`.
- `WorkTypeResource` — relation manager Inputs, Openings, Methods; Method punya Components (product, ratio, formula, rounding, min_qty).
- `InquiryResource` — list/filter status/type/tanggal; view detail; download file; ubah status; catatan internal; tampilkan items; tidak bisa create dari admin (kecuali manual note).
- `FleetResource`.
- `TestimonialResource`, `ProjectResource`, `FaqResource`.
- `FeatureResource`, `CompanyCertificationResource`, `SiteStatResource`.
- `SettingsPage` — form terkategorisasi (umum, beranda, katalog, kalkulator, layanan, RFQ, pajak).
- Dashboard widget: RFQ baru, produk aktif, stok kritis.

Aturan admin:

- Satu akun admin; tidak ada registrasi publik.
- Foto produk di public disk; BoQ di private disk.
- Harga dan stok hanya bisa diubah admin.
- Menghapus produk yang dipakai `calc_components` ditolak (restrict) atau minta nonaktifkan.
- Menghapus produk yang sudah ada di `inquiry_items` tidak menghapus snapshot.

---

## 13. Keamanan dan validasi

- Semua form publik: CSRF, validasi server, rate limit (mis. 5 RFQ/menit/IP), honeypot.
- File BoQ: validasi ekstensi dan MIME, maks 25 MB, nama acak, private disk, tidak dieksekusi.
- Harga selalu dihitung server; client tidak mengirim harga.
- Qty divalidasi terhadap `moq` dan `sell_rounding`.
- Blade escaping untuk semua teks; konten admin diperlakukan sebagai teks, bukan HTML mentah (kecuali disengaja).
- Admin: HTTPS, password kuat, session aman. 2FA opsional.
- Tidak ada data pelanggan selain data RFQ; retensi dan backup menjadi tanggung jawab pemilik.
- Log error email notifikasi tanpa membatalkan RFQ.

---

## 14. Testing

Unit:

- `CalculatorService`:
  - Dinding hebel default template.
  - Dinding bata merah.
  - Lantai granit.
  - Cat.
  - Beton K-225.
  - Pembulatan diskret/kontinu.
  - Tier harga.
  - Berat dan pemilihan truk.
- `PricingService`:
  - Tier tertinggi yang memenuhi qty.
  - Fallback base price.

Feature:

- Katalog: filter kategori, merek, sertifikasi, gudang, harga, search, sort.
- Detail produk: spesifikasi, tier, stok.
- Keranjang: tambah, ubah qty, hapus, total tier.
- Kalkulator endpoint: JSON valid + input invalid.
- RFQ: simpan inquiry + items + file, validasi, clear cart, email fake.
- Admin: guest ditolak, admin diizinkan.
- PDF: response 200 dan content type.

Manual:

- Bandingkan Beranda, Katalog, Kalkulator, Layanan dengan HTML asli di desktop dan mobile.
- Cek font, warna, radius, spacing, ikon, dan header fixed.
- Cek keyboard/focus pada tab, accordion, dan form.

---

## 15. Deployment dan operasi

Pemilik memasang Laravel baru. Setelah itu:

- `composer require filament/filament barryvdh/laravel-dompdf`
- `php artisan filament:install --panels`
- Tailwind 4 sudah bawaan Laravel 13; pasang Alpine. Salin token HTML ke `@theme` di `resources/css/app.css`.
- `.env`: DB MySQL, `APP_URL`, mail, `FILESYSTEM_DISK=public`.
- `php artisan storage:link`
- `php artisan migrate --seed`
- `npm install && npm run build`
- Buat admin user (seeder/env).
- Konfigurasi cron Laravel jika nanti memakai queue; v1 tidak wajib.
- Backup database dan file upload menjadi tanggung jawab pemilik.

---

## 16. Tahapan implementasi

1. **Fondasi** — Laravel, package, token Tailwind (`@theme`), layout header/footer, halaman statis.
2. **Katalog** — migrasi/model/seed, katalog, detail produk, admin katalog.
3. **Keranjang & RFQ** — session cart, halaman keranjang, form RFQ, admin RFQ, email.
4. **Kalkulator** — service, endpoint, 4 modul + mini, PDF/WA, add to cart.
5. **Konten admin** — settings, stats, features, certifications, fleets, testimonials, projects, FAQs.
6. **Poles & uji** — testing, responsive, aksesibilitas, PDF, deployment.

---

## 17. Keputusan yang saya ambil

- HTML adalah sumber kebenaran style; `DESIGN.md` diabaikan untuk warna/radius.
- Tailwind 4 CSS-first (`@theme`), mengikuti bawaan Laravel 13; token template dipetakan manual plus override radius/shadow.
- Blade + Alpine, bukan React/Vue.
- Filament untuk admin; tampilan admin tidak mengikuti template publik.
- Tambah layar detail produk, keranjang, RFQ, price list PDF.
- Header/footer Beranda dipakai di semua halaman.
- Blok akun "PT Adhi Karya Mandiri — B2B Tier Gold" diganti tombol "Ajukan Akun B2B"/"Konsultasi" karena tidak ada login pelanggan.
- Harga web di luar PPN; kalkulator menampilkan PPN; keranjang/RFQ hanya estimasi.
- Tier harga otomatis berdasarkan qty.
- Tidak ada reservasi stok.
- Tidak ada import massal di v1; seed demo + input manual.
- Satu foto per produk di v1.
- PDF memakai DomPDF.
- Email notifikasi RFQ dikirim sinkron; kegagalan email tidak membatalkan RFQ.
- Kalkulator atap baja ringan tidak dibuat di v1; kartu preset mengarah ke konsultasi/RFQ.

## 19. Resolusi review builder

Keputusan tambahan agar rencana implementasi tidak ambigu:

- **Kalkulator table-driven dalam 4 jenis geometri.** Halaman publik merender satu layar per `geometry_kind` (`wall`, `floor`, `paint`, `concrete`). Admin boleh menambah work type/metode dalam jenis yang sudah ada; tidak ada jenis geometri baru di v1. Tidak perlu form builder generik.
- **Instalasi bersih.** Folder `docs/schema/` adalah rancangan dari aplikasi lama, bukan database produksi. Migrasi diadaptasi di tempat. Jika ternyata ada database berisi data, rencana migrasi berubah menjadi aditif + backfill sebelum eksekusi.
- **Satu form RFQ untuk semua tipe.** `rfq`, `credit_application`, `document_request`, `sample_request`, dan `contact` memakai form yang sama dengan konteks terisi. Hanya nama PIC, WhatsApp, email, dan consent yang wajib; perusahaan, proyek, dan BoQ opsional. `inquiry_items` hanya terisi jika ada keranjang atau konteks produk.
- **Semua material BOM adalah produk biasa.** Tidak ada tabel material khusus kalkulator. Produk yang tidak ingin tampil di katalog dinonaktifkan (`is_active=false`), tetapi komponen kalkulator yang memakainya tetap berfungsi. Nat selalu di-seed. Komponen tidak punya flag aktif; untuk menonaktifkan, hapus baris `calc_components`.
- **Stok dalam satuan dasar.** Lihat 9.2.
- **Basis cat adalah luas dinding.** Lihat 11.1.
- **Mode Tender hanya presentasi.** Toggle `mode=tender` menampilkan banner "Mode Tender — harga indikatif" dan mengirim konteks mode ke RFQ (`payload.mode`). Harga tetap tampil karena sejak awal berupa estimasi; tidak ada price list terpisah.
- **Detail produk memakai halaman**, bukan modal.
- **Tahun price list dinamis** mengikuti tahun berjalan.
- **2FA tidak dipakai di v1.** Kolom 2FA dibiarkan.
- **Tanpa import massal di v1.** Seed demo; import ditambahkan hanya jika pemilik menyediakan data lama sebelum implementasi.

## 18. Pertanyaan terbuka untuk pemilik

1. **Data produk lama:** apakah ada Excel/SQL dump produk, harga, dan stok dari aplikasi lama? Jika ada, v1 perlu perintah import; jika tidak, mulai dari seed demo.
2. **Rasio kalkulator beton:** apakah angka K-225/K-300 di atas sesuai standar yang biasa Anda pakai? Jika tidak, kirim angka yang benar.
3. **Konten admin:** apakah semua bagian di bagian 12 harus bisa diedit, atau cukup produk/harga/stok/RFQ + hero/testimoni/portofolio/FAQ dulu?
4. **Notifikasi RFQ:** kirim email ke alamat mana? Apakah perlu notifikasi WhatsApp (manual link atau API)?
5. **File BoQ:** format PDF, XLSX, XLS, DOC, DOCX, DWG maks 25 MB — sudah sesuai?
6. **2FA admin:** perlu di v1 atau nanti?
7. **Tahun price list:** label template "2025"; apakah dibuat dinamis mengikuti tahun berjalan?
8. **Detail produk:** halaman sendiri (rekomendasi) atau modal? Dokumen ini memilih halaman sendiri.

---

## Lampiran A — Pemetaan komponen template ke data

| Komponen template | Sumber data |
|---|---|
| Header search | `products.name`, `sku`, brand |
| Badge SKU count | count produk aktif |
| Filter kategori | `categories` + count produk |
| Filter sertifikasi | `certifications.type` + pivot |
| Filter harga | `products.base_price` |
| Filter merek | `brands` + count produk |
| Filter gudang | `warehouses` + `stocks.qty > 0` |
| Kartu produk | `products`, `product_specs`, `price_tiers`, `stocks`, `certifications` |
| Harga eceran | `products.base_price` |
| Harga grosir | `price_tiers` |
| Stok gudang | `stocks` + `warehouses` |
| Kalkulator | `work_types`, `work_type_inputs`, `openings`, `calc_methods`, `calc_components` |
| BOM | `products`, `price_tiers`, `units` |
| Berat/truk | `products.weight_kg`, `fleets` |
| Diskon/PPN | `settings` |
| RFQ | `inquiries`, `inquiry_items` |
| Testimoni | `testimonials` |
| Portofolio | `projects` |
| FAQ | `faqs` |
| Armada | `fleets` |
| Sertifikasi perusahaan | `company_certifications` |
| Statistik | `site_stats` |
| Value pillar/benefit | `features` |
| Hero/banner/CTA | `settings` |
