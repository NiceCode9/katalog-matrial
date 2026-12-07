<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Certification;
use App\Models\PriceTier;
use App\Models\Product;
use App\Models\ProductSpec;
use App\Models\Stock;
use App\Models\Unit;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUnits();
        $this->seedBrands();
        $this->seedCategories();
        $this->seedCertifications();
        $this->seedWarehouses();
        $this->seedProducts();
    }

    private function seedUnits(): void
    {
        $units = [
            ['pcs', 'Pcs', true, 0],
            ['sak', 'Sak', true, 0],
            ['btg', 'Btg', true, 0],
            ['m2', 'm²', false, 2],
            ['m3', 'm³', false, 3],
            ['dus', 'Dus', true, 0],
            ['pail', 'Pail', true, 0],
            ['set', 'Set', true, 0],
            ['kg', 'Kg', false, 2],
            ['ton', 'Ton', false, 2],
            ['lembar', 'Lembar', true, 0],
            ['roll', 'Roll', true, 0],
        ];

        foreach ($units as [$code, $symbol, $isDiscrete, $decimals]) {
            Unit::updateOrCreate(
                ['code' => $code],
                [
                    'symbol' => $symbol,
                    'name' => $symbol,
                    'is_discrete' => $isDiscrete,
                    'decimals' => $decimals,
                ],
            );
        }
    }

    private function seedBrands(): void
    {
        $brands = [
            'krakatau-steel' => 'Krakatau Steel',
            'semen-gresik' => 'Semen Gresik',
            'roman' => 'Roman',
            'citicon' => 'Citicon',
            'bmt' => 'BMT',
            'aquaproof' => 'Aquaproof',
            'mortar-utama' => 'Mortar Utama',
            'indogress' => 'Indogress',
        ];

        foreach ($brands as $slug => $name) {
            Brand::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }

    private function seedCategories(): void
    {
        $categories = [
            [
                'slug' => 'besi-baja',
                'name' => 'Besi & Baja Konstruksi',
                'icon' => 'iron',
                'description' => 'Besi beton polos & ulir SNI sertifikat uji tarik, kawat bronjong, dan baja ringan.',
                'highlights' => [
                    ['label' => 'Besi Ulir D10 - D25 SNI', 'note' => 'Tersedia'],
                    ['label' => 'Wiremesh M6, M8, M10 Lembar/Roll', 'note' => 'Tersedia'],
                    ['label' => 'Baja Ringan Canal C & Reng Zinc', 'note' => 'Tersedia'],
                ],
            ],
            [
                'slug' => 'semen-mortar',
                'name' => 'Semen & Adukan Instan',
                'icon' => 'inventory_2',
                'description' => 'Semen portland tipe 1, mortar thinbed hebel, acian halus, dan plester cepat kering.',
                'highlights' => [
                    ['label' => 'Semen Gresik, Holcim, Tiga Roda 40-50kg', 'note' => 'Ready Stock'],
                    ['label' => 'Mortar Utama (MU) Pasangan Bata Ringan', 'note' => 'Ready Stock'],
                    ['label' => 'Semen Putih & Tile Adhesive', 'note' => 'Ready Stock'],
                ],
            ],
            [
                'slug' => 'pasir-bata',
                'name' => 'Pasir, Split & Bata Ringan',
                'icon' => 'layers',
                'description' => 'Material curah bersih lumpur rendah, siap kirim armada dump truck Colt Diesel s/d Tronton.',
                'highlights' => [
                    ['label' => 'Pasir Bangka Asli (Super Halus)', 'note' => 'Dump Truck'],
                    ['label' => 'Batu Split 1-2 Cor & Abu Batu', 'note' => 'Dump Truck'],
                    ['label' => 'Batu Kali Pondasi & Makadam', 'note' => 'Dump Truck'],
                ],
            ],
            [
                'slug' => 'keramik-granit',
                'name' => 'Keramik & Granit Lantai',
                'icon' => 'grid_on',
                'description' => 'Pilihan motif marmer, polished porcelain tile 60x60, matte anti-slip kamar mandi.',
                'highlights' => [
                    ['label' => 'Granite Tile 60x60 Glazed Polished', 'note' => 'Seri Premium'],
                    ['label' => 'Keramik Lantai 40x40 & 50x50 Roman', 'note' => 'Kualitas KW1'],
                    ['label' => 'Stepnosing & Plint Tangga Granit', 'note' => 'Presisi Tinggi'],
                ],
            ],
            [
                'slug' => 'baja-ringan',
                'name' => 'Baja Ringan & Spandek',
                'icon' => 'roofing',
                'description' => 'Spandek pasir peredam panas, genteng metal color, gypsum board Jayaboard, & hollow galvalum.',
                'highlights' => [
                    ['label' => 'Spandek Pasir 0.30mm - 0.40mm', 'note' => 'Potong Custom'],
                    ['label' => 'Gypsum Board 9mm Elephant/Jaya', 'note' => 'SNI Tahan Lembab'],
                    ['label' => 'Rangka Hollow 2x4 & 4x4 Tebal 0.3mm', 'note' => 'Anti Karat'],
                ],
            ],
            [
                'slug' => 'pipa-sanitari',
                'name' => 'Pipa & Sanitari',
                'icon' => 'plumbing',
                'description' => 'Pipa PVC, fitting, dan sanitair untuk instalasi air bersih, air kotor, serta drainase proyek.',
                'highlights' => [
                    ['label' => 'Pipa PVC AW/D 3-6 inch', 'note' => 'SNI'],
                    ['label' => 'Fitting & Knee Elbow', 'note' => 'Lengkap'],
                    ['label' => 'Sanitair Kloset & Wastafel', 'note' => 'Ready Stock'],
                ],
            ],
            [
                'slug' => 'cat-waterproofing',
                'name' => 'Cat & Waterproofing',
                'icon' => 'format_paint',
                'description' => 'Pelapis membran anti rembes dak beton, cat eksterior cuaca tropis, dan cat primer anti alkali.',
                'highlights' => [
                    ['label' => 'Aquaproof, No Drop, Sika Coat 20kg', 'note' => 'Waterproof Kuat'],
                    ['label' => 'Dulux Weathershield / Jotun Jotashield', 'note' => 'Garansi 8 Tahun'],
                    ['label' => 'Sikadur Epoxy Grouting & Sealant', 'note' => 'Kelas Industri'],
                ],
            ],
        ];

        foreach ($categories as $index => $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                [...$category, 'sort_order' => $index],
            );
        }
    }

    private function seedCertifications(): void
    {
        $certifications = [
            'sni' => 'SNI',
            'mill_certificate' => 'Mill Certificate',
            'tkdn' => 'TKDN',
            'green_label' => 'Green Label',
            'iso' => 'ISO 9001',
        ];

        foreach ($certifications as $type => $name) {
            Certification::updateOrCreate(['name' => $name], ['type' => $type]);
        }
    }

    private function seedWarehouses(): void
    {
        $warehouses = [
            ['Cikarang Barat', 'Bekasi', 'Jawa Barat', true],
            ['Pulogadung', 'Jakarta Timur', 'DKI Jakarta', true],
            ['Bekasi', 'Bekasi', 'Jawa Barat', true],
            ['Tangerang Bitung', 'Tangerang', 'Banten', false],
            ['Cilegon', 'Cilegon', 'Banten', false],
            ['Surabaya Margomulyo', 'Surabaya', 'Jawa Timur', false],
        ];

        foreach ($warehouses as $index => [$name, $city, $region, $sameDay]) {
            Warehouse::updateOrCreate(
                ['name' => $name],
                [
                    'city' => $city,
                    'region' => $region,
                    'supports_same_day' => $sameDay,
                    'sort_order' => $index,
                ],
            );
        }
    }

    private function seedProducts(): void
    {
        foreach ($this->products() as $data) {
            $product = Product::updateOrCreate(
                ['sku' => $data['sku']],
                [
                    'slug' => Str::slug($data['name']),
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'category_id' => Category::where('slug', $data['category'])->value('id'),
                    'brand_id' => isset($data['brand']) ? Brand::where('slug', $data['brand'])->value('id') : null,
                    'base_unit_id' => Unit::where('code', $data['base_unit'])->value('id'),
                    'sell_unit_id' => Unit::where('code', $data['sell_unit'])->value('id'),
                    'sell_unit_qty' => $data['sell_unit_qty'],
                    'sell_rounding' => $data['sell_rounding'] ?? 1,
                    'base_price' => $data['base_price'],
                    'moq' => $data['moq'] ?? 1,
                    'weight_kg' => $data['weight_kg'],
                    'min_stock' => $data['min_stock'],
                    'image' => $data['image'] ?? null,
                    'badge_note' => $data['badge_note'] ?? null,
                    'badge_tone' => $data['badge_tone'] ?? null,
                    'standard_code' => $data['standard_code'] ?? null,
                    'is_featured' => $data['is_featured'] ?? false,
                ],
            );

            $product->specs()->delete();
            foreach ($data['specs'] as $index => [$label, $value]) {
                ProductSpec::create([
                    'product_id' => $product->id,
                    'label' => $label,
                    'value' => $value,
                    'sort_order' => $index,
                ]);
            }

            $product->priceTiers()->delete();
            foreach ($data['tiers'] ?? [] as $index => [$minQty, $price]) {
                PriceTier::create([
                    'product_id' => $product->id,
                    'label' => 'Grosir',
                    'min_qty' => $minQty,
                    'price' => $price,
                    'sort_order' => $index,
                ]);
            }

            $product->stocks()->delete();
            foreach ($data['stocks'] as $warehouseName => $qty) {
                Stock::create([
                    'product_id' => $product->id,
                    'warehouse_id' => Warehouse::where('name', $warehouseName)->value('id'),
                    'qty' => $qty,
                ]);
            }

            $product->certifications()->sync(
                Certification::whereIn('type', $data['certifications'] ?? [])->pluck('id')->all(),
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function products(): array
    {
        return [
            [
                'sku' => 'KS-DEF-13-12M',
                'name' => 'Besi Beton Ulir D13 SNI TS420 Krakatau Steel',
                'description' => 'Besi beton ulir D13 bersertifikat SNI dengan toleransi diameter presisi untuk struktur beton bertulang.',
                'category' => 'besi-baja',
                'brand' => 'krakatau-steel',
                'base_unit' => 'btg',
                'sell_unit' => 'btg',
                'sell_unit_qty' => 1,
                'base_price' => 142000,
                'weight_kg' => 12.48,
                'min_stock' => 100,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBc0YnpUl61VdQ9HoF1Bwiah1w_Lj6HR5ksVJQR8m5-JZRunAV_d2SrPDdPmAVHMTzyW2qRXHkXSuEvnIxWCohjlJfl8qYmdKvaHThiOMhooK2tn9y_bPVSGEgqRJZa_nSb0X7mB0tscNHzD9W380aQNgjQIzCnsPcWG6-5sLcKso9AGgn7_ijkSPbcIxzIDLPaNxtEI5ufb_RRU8HPfxM3bO7H_PP7yJH8a_lBCMCLNHtGnA-6EqAg',
                'badge_note' => 'SNI',
                'badge_tone' => 'success',
                'standard_code' => 'SNI 2052:2017',
                'is_featured' => true,
                'specs' => [
                    ['Panjang Resmi', '12.0 Meter Full'],
                    ['Berat Standar', '12.50 kg / batang'],
                    ['Toleransi Diameter', '± 0.20 mm (Full Banci Nol)'],
                    ['Sertifikasi', 'TKDN 62.4% & Uji Tarik'],
                ],
                'tiers' => [[100, 134500]],
                'stocks' => ['Cikarang Barat' => 850],
                'certifications' => ['sni', 'mill_certificate', 'tkdn'],
            ],
            [
                'sku' => 'SIG-PPC-40KG',
                'name' => 'Semen Gresik PPC 40 Kg Kantong Kraft Kokoh',
                'description' => 'Semen portland pozzolan 40 kg untuk struktur beton, pasangan bata, dan plesteran proyek.',
                'category' => 'semen-mortar',
                'brand' => 'semen-gresik',
                'base_unit' => 'sak',
                'sell_unit' => 'sak',
                'sell_unit_qty' => 1,
                'base_price' => 53000,
                'weight_kg' => 40,
                'min_stock' => 200,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA25IxMUzdSJ_3uRxQvJNMwC9oDVTq0pcs--iE0h6ujdFU2nag6qQiTKRly_9Ku6giddlPKG4UYJQzxHUEXfX3ZRFWwEsdJsVcij31_KqEZpDAlMiVUEOaRRgfinmvXqeSFkIcZTTuyhC0hwhmcSmaUlPdqwfEz1u8FHUhb1_Js3Nc7JU0Rm327_Dad_EXMGr7TXyBI4z2pgr2KwBNqdPL6fYi1UFr1bgeujBAyR6YrVH7i6F03sm9O',
                'badge_note' => 'SNI',
                'badge_tone' => 'success',
                'standard_code' => 'SNI 7064:2014',
                'is_featured' => true,
                'specs' => [
                    ['Tipe Aplikasi', 'Struktur Beton & Pasangan Bata'],
                    ['Berat Bersih', '40.0 kg / Zak'],
                    ['Kekuatan Tekan 28 Hari', '≥ 350 kg/cm²'],
                    ['Pengiriman', 'Truk Crane / Kuli Bongkar Site'],
                ],
                'tiers' => [[200, 49500]],
                'stocks' => ['Cikarang Barat' => 2400, 'Bekasi' => 1800],
                'certifications' => ['sni'],
            ],
            [
                'sku' => 'RMN-CALA-6060-GP',
                'name' => 'Granit Tile 60x60 Glazed Polished Roman Calacatta',
                'description' => 'Granit tile 60x60 glazed polished dengan permukaan rectified untuk lantai komersial dan hunian.',
                'category' => 'keramik-granit',
                'brand' => 'roman',
                'base_unit' => 'm2',
                'sell_unit' => 'dus',
                'sell_unit_qty' => 1.44,
                'base_price' => 185000,
                'weight_kg' => 20,
                'min_stock' => 50,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDw60leRFEzFiCkRqJy3UPRNiPMpf2YvgEE5XRcw4M-3OZUP1AUx0dhzKMC7SRb2lqBwulEQQ8-fbfefgK6t0Y1_UjTLD8fMBH9mu-HhP8Ulu41fTUaI1a5jl04rwR38LjknxVDJOuCQG1NPqOScRcQw93BXv76HDnupKQzaNNanuM31P6mA0CvOhu4D23Vq_21L_3fRo0RFZa9GN6hsgRxoZQvGXI8zJjKkZ0u0fy3_kufo_yHoAve',
                'badge_note' => 'GRADE 1 AAA',
                'badge_tone' => 'info',
                'standard_code' => 'SNI ISO 13006',
                'is_featured' => true,
                'specs' => [
                    ['Ukuran Keping', '60 cm x 60 cm (Rectified)'],
                    ['Isi per Dus', '4 Keping (1.44 m²)'],
                    ['Finishing Permukaan', 'Glazed Mirror Polished Nano'],
                    ['Ketahanan Beban', 'Commercial Heavy Traffic'],
                ],
                'tiers' => [[60, 178000]],
                'stocks' => ['Cikarang Barat' => 450, 'Tangerang Bitung' => 120],
                'certifications' => ['sni'],
            ],
            [
                'sku' => 'CTC-AAC-100MM',
                'name' => 'Bata Ringan Hebel Citicon AAC Tebal 10 cm (SNI)',
                'description' => 'Bata ringan AAC tebal 10 cm, presisi tinggi, ringan, dan tahan api untuk dinding proyek.',
                'category' => 'pasir-bata',
                'brand' => 'citicon',
                'base_unit' => 'pcs',
                'sell_unit' => 'm3',
                'sell_unit_qty' => 83.33,
                'base_price' => 630000,
                'weight_kg' => 650,
                'min_stock' => 1000,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCE9ElGhOpckxbIMs35vP79OEfZCjMoRXRYfnFbRT1tAfsvuKQYHWuLibIwBl7P-6FfdLaHxqneifHfzNdQGRwfBb87pA0gauosqCUUjxtWnkOFXpVbVQasQ8Iht9dtr1rHnkIJPBg4YdXSXI7lUpMpR1kfQdSb-aDRR62wIJeVKtMpKDtIVns1fwqTDqDelLWwZAl0OzcwmLNHENdFVFdARWx0KucNQYHk9bJQLN9px34DGYnjIhU4',
                'badge_note' => 'SNI',
                'badge_tone' => 'success',
                'standard_code' => 'SNI 8640:2018',
                'is_featured' => true,
                'specs' => [
                    ['Dimensi Balok', '60 x 20 x 10 cm'],
                    ['Isi Per 1 Kubik', '83.33 Keping / m³'],
                    ['Kuat Tekan Rata-rata', '≥ 4.0 N/mm²'],
                    ['Ketahanan Api', 'Class A1 (4 Jam)'],
                ],
                'tiers' => [[10, 595000]],
                'stocks' => ['Cikarang Barat' => 10000],
                'certifications' => ['sni'],
            ],
            [
                'sku' => 'BJ-C75-075-6M',
                'name' => 'Baja Ringan Kanal C75 Tebal 0.75mm BMT',
                'description' => 'Baja ringan kanal C75 tebal 0.75 mm lapisan zincalume untuk rangka atap genteng metal dan spandek.',
                'category' => 'baja-ringan',
                'brand' => 'bmt',
                'base_unit' => 'btg',
                'sell_unit' => 'btg',
                'sell_unit_qty' => 1,
                'base_price' => 88000,
                'weight_kg' => 5,
                'min_stock' => 100,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDE_xk61OHFxMAulDE0-dwtf1uZMR1gwjgdKkYdQzFCh4ETYD62SFV0YomrJ2holUUeOqJPZ35o7bNivyExuSykibr7Zvspre4svUCPm4XJWlHmQtNWs1A8VsgtNkTheN9zAVbxtuFiYBp85OIwE29Wi88zxhOm0UmVAfXo26uxzl-itW6ZHRMqDHYbvuvPqB3UF_-gBLTF0jmCHHCiHrYsF7wNkr3Arvht7vyQUiKZlb3tME0mg7IG',
                'badge_note' => 'G550',
                'badge_tone' => 'primary',
                'standard_code' => 'SNI 8399:2017',
                'specs' => [
                    ['Panjang Batang', '6.0 Meter'],
                    ['Lapisan Proteksi', 'AZ 100 g/m² (Tahan Karat)'],
                    ['Tegangan Tarik', '550 MPa (Baja Mutu Tinggi)'],
                    ['Kesesuaian Rangka', 'Atap Genteng Metal & Spandek'],
                ],
                'tiers' => [[200, 82500]],
                'stocks' => ['Cikarang Barat' => 1250],
                'certifications' => ['sni'],
            ],
            [
                'sku' => 'AQP-GREY-20KG',
                'name' => 'Cat Pelapis Anti Bocor Aquaproof 20 Kg',
                'description' => 'Cat pelapis anti bocor elastis untuk dak beton, dinding, dan area rawan rembes.',
                'category' => 'cat-waterproofing',
                'brand' => 'aquaproof',
                'base_unit' => 'pail',
                'sell_unit' => 'pail',
                'sell_unit_qty' => 1,
                'base_price' => 890000,
                'weight_kg' => 20,
                'min_stock' => 20,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAKkKSiq3AiWsgS9heCEXrzBTF5QHRcWKm2PHyQiF0cPZMng_o4tLN0B1O8aApTai6n-N7AV8U8RLl9DS8QE12lSLglUq7F5R8G1FRcSQ_UoPWc43RqGRRsW3pMisdpZ5ueZcEwzzDZxLVAUR8tIOJC2A7FA3qV5l6PG02NIEi5hZC14Ux0gWhcwyfInA2Y3fri39cXyEgKO1ZV7cLS-o4oWZ98IUOtfWWup0wO9277ByQNnPETvF6i',
                'badge_note' => 'SNI',
                'badge_tone' => 'success',
                'standard_code' => 'SNI 0038:2011',
                'specs' => [
                    ['Kemasan Produk', 'Pail Segel 20 Kilogram'],
                    ['Daya Sebar Rata-rata', '20 m² (2 lapis pelapisan)'],
                    ['Ketahanan Cuaca', 'UV Resistant & Anti Jamur'],
                    ['Varian Warna', 'Abu-Abu / Transparan / Hitam'],
                ],
                'tiers' => [[10, 845000]],
                'stocks' => ['Cikarang Barat' => 85],
                'certifications' => ['sni', 'iso'],
            ],
            [
                'sku' => 'PAS-COR',
                'name' => 'Pasir Beton Cor',
                'description' => 'Pasir beton cor bersih dengan kadar lumpur rendah untuk campuran struktur.',
                'category' => 'pasir-bata',
                'brand' => null,
                'base_unit' => 'm3',
                'sell_unit' => 'm3',
                'sell_unit_qty' => 1,
                'base_price' => 280000,
                'weight_kg' => 1400,
                'min_stock' => 20,
                'specs' => [
                    ['Jenis Material', 'Pasir Beton Cor'],
                    ['Pengiriman', 'Dump Truck / Tronton'],
                ],
                'stocks' => ['Cikarang Barat' => 200],
            ],
            [
                'sku' => 'SPLIT-1-2',
                'name' => 'Split Batu Pecah 1-2',
                'description' => 'Batu pecah ukuran 1-2 cm untuk campuran beton struktur.',
                'category' => 'pasir-bata',
                'brand' => null,
                'base_unit' => 'm3',
                'sell_unit' => 'm3',
                'sell_unit_qty' => 1,
                'base_price' => 320000,
                'weight_kg' => 1350,
                'min_stock' => 20,
                'specs' => [
                    ['Ukuran Butir', '10 - 20 mm'],
                    ['Pengiriman', 'Dump Truck / Tronton'],
                ],
                'stocks' => ['Cikarang Barat' => 150],
            ],
            [
                'sku' => 'HBL-THINBED',
                'name' => 'Perekat Hebel Thinbed 40 Kg',
                'description' => 'Perekat bata ringan 40 kg dengan daya sebar tinggi dan pengerasan cepat.',
                'category' => 'semen-mortar',
                'brand' => 'mortar-utama',
                'base_unit' => 'sak',
                'sell_unit' => 'sak',
                'sell_unit_qty' => 1,
                'base_price' => 85000,
                'weight_kg' => 40,
                'min_stock' => 50,
                'specs' => [
                    ['Kemasan', '40 kg / sak'],
                    ['Daya Sebar', '± 1 m² / sak (tebal 3 mm)'],
                ],
                'stocks' => ['Cikarang Barat' => 500],
            ],
            [
                'sku' => 'ADHESIVE-TILE',
                'name' => 'Perekat Keramik Tile Adhesive 20 Kg',
                'description' => 'Perekat keramik 20 kg untuk pemasangan granit dan keramik lantai/dinding.',
                'category' => 'keramik-granit',
                'brand' => null,
                'base_unit' => 'sak',
                'sell_unit' => 'sak',
                'sell_unit_qty' => 1,
                'base_price' => 89000,
                'weight_kg' => 20,
                'min_stock' => 50,
                'specs' => [
                    ['Kemasan', '20 kg / sak'],
                    ['Daya Sebar', '± 4 - 5 m² / sak'],
                ],
                'stocks' => ['Cikarang Barat' => 400],
            ],
            [
                'sku' => 'ANGKUR-HEBEL',
                'name' => 'Angkur Hebel Set',
                'description' => 'Set angkur untuk pengikat bata ringan ke struktur beton.',
                'category' => 'besi-baja',
                'brand' => null,
                'base_unit' => 'set',
                'sell_unit' => 'set',
                'sell_unit_qty' => 1,
                'base_price' => 25000,
                'weight_kg' => 0.5,
                'min_stock' => 50,
                'specs' => [
                    ['Isi', '1 set (10 pcs)'],
                    ['Aplikasi', 'Pengikat bata ringan'],
                ],
                'stocks' => ['Cikarang Barat' => 300],
            ],
            [
                'sku' => 'NAT-GRANIT',
                'name' => 'Nat Keramik Abu-abu 1 Kg',
                'description' => 'Nat keramik abu-abu 1 kg untuk pengisi celah granit dan keramik.',
                'category' => 'keramik-granit',
                'brand' => null,
                'base_unit' => 'kg',
                'sell_unit' => 'kg',
                'sell_unit_qty' => 1,
                'base_price' => 45000,
                'weight_kg' => 1,
                'min_stock' => 50,
                'specs' => [
                    ['Kemasan', '1 kg'],
                    ['Warna', 'Abu-abu'],
                ],
                'stocks' => ['Cikarang Barat' => 120],
            ],
            [
                'sku' => 'CAT-PAIL',
                'name' => 'Cat Tembok Interior Putih 20 Kg',
                'description' => 'Cat tembok interior putih 20 kg, daya sebar luas, dan hasil akhir halus.',
                'category' => 'cat-waterproofing',
                'brand' => null,
                'base_unit' => 'pail',
                'sell_unit' => 'pail',
                'sell_unit_qty' => 1,
                'base_price' => 850000,
                'weight_kg' => 20,
                'min_stock' => 10,
                'specs' => [
                    ['Kemasan', '20 kg / pail'],
                    ['Daya Sebar', '± 40 m² / lapis'],
                ],
                'stocks' => ['Cikarang Barat' => 60],
            ],
            [
                'sku' => 'ALKALI-PAIL',
                'name' => 'Cat Dasar Anti-Alkali 20 Kg',
                'description' => 'Cat dasar anti alkali 20 kg untuk melindungi dinding dari rembes dan jamur.',
                'category' => 'cat-waterproofing',
                'brand' => null,
                'base_unit' => 'pail',
                'sell_unit' => 'pail',
                'sell_unit_qty' => 1,
                'base_price' => 420000,
                'weight_kg' => 20,
                'min_stock' => 10,
                'specs' => [
                    ['Kemasan', '20 kg / pail'],
                    ['Daya Sebar', '± 60 m² / lapis'],
                ],
                'stocks' => ['Cikarang Barat' => 40],
            ],
            [
                'sku' => 'BATA-MERAH',
                'name' => 'Bata Merah Press',
                'description' => 'Bata merah press untuk pasangan dinding dengan dimensi seragam.',
                'category' => 'pasir-bata',
                'brand' => null,
                'base_unit' => 'pcs',
                'sell_unit' => 'pcs',
                'sell_unit_qty' => 1,
                'base_price' => 850,
                'weight_kg' => 1.8,
                'min_stock' => 2000,
                'specs' => [
                    ['Ukuran', '23 x 11 x 5 cm'],
                    ['Kebutuhan', '± 70 pcs / m²'],
                ],
                'stocks' => ['Cikarang Barat' => 20000],
            ],
            [
                'sku' => 'PAVING-6CM',
                'name' => 'Paving Block K-300 Tebal 6 cm',
                'description' => 'Paving block beton K-300 tebal 6 cm untuk area parkir, jalan lingkungan, dan halaman proyek.',
                'category' => 'pasir-bata',
                'base_unit' => 'm2',
                'sell_unit' => 'm2',
                'sell_unit_qty' => 1,
                'sell_rounding' => 0.01,
                'base_price' => 110000,
                'weight_kg' => 130,
                'min_stock' => 100,
                'badge_note' => 'K-300',
                'badge_tone' => 'primary',
                'standard_code' => 'SNI 03-0691-1996',
                'specs' => [
                    ['Tebal', '6 cm'],
                    ['Kuat Tekan', 'K-300'],
                    ['Pemasangan', 'Per m2'],
                    ['Warna', 'Abu-abu natural'],
                ],
                'tiers' => [[100, 100000]],
                'stocks' => ['Cikarang Barat' => 500, 'Pulogadung' => 250],
                'certifications' => ['sni'],
            ],
        ];
    }
}
