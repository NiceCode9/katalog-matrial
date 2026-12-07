<?php

namespace Database\Seeders;

use App\Models\CalcMethod;
use App\Models\Fleet;
use App\Models\Product;
use App\Models\WorkType;
use Illuminate\Database\Seeder;

class CalculatorSeeder extends Seeder
{
    public function run(): void
    {
        $wall = WorkType::query()->updateOrCreate(['slug' => 'dinding-plesteran'], [
            'name' => 'Pasangan Dinding & Plesteran',
            'description' => 'Hitung kebutuhan bata ringan atau bata merah beserta perekat dan angkur.',
            'icon' => 'wall',
            'geometry_kind' => 'wall',
            'basis_unit_code' => 'm2',
            'default_wastage' => 10,
            'show_in_mini' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $floor = WorkType::query()->updateOrCreate(['slug' => 'lantai-keramik'], [
            'name' => 'Lantai Keramik & Granit',
            'description' => 'Hitung kebutuhan granit, perekat, dan nat untuk luasan lantai.',
            'icon' => 'grid_view',
            'geometry_kind' => 'floor',
            'basis_unit_code' => 'm2',
            'default_wastage' => 10,
            'show_in_mini' => true,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $paint = WorkType::query()->updateOrCreate(['slug' => 'pengecatan'], [
            'name' => 'Pengecatan Interior & Eksterior',
            'description' => 'Hitung kebutuhan cat utama dan alkali berdasarkan luas dinding dan jumlah lapis.',
            'icon' => 'format_paint',
            'geometry_kind' => 'paint',
            'basis_unit_code' => 'm2',
            'default_wastage' => 5,
            'show_in_mini' => true,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $concrete = WorkType::query()->updateOrCreate(['slug' => 'pengecoran-beton'], [
            'name' => 'Pengecoran Beton & Struktur',
            'description' => 'Hitung kebutuhan semen, pasir, dan split untuk volume pengecoran.',
            'icon' => 'foundation',
            'geometry_kind' => 'concrete',
            'basis_unit_code' => 'm3',
            'default_wastage' => 5,
            'show_in_mini' => false,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $paving = WorkType::query()->updateOrCreate(['slug' => 'paving-block'], [
            'name' => 'Paving Block & Hardscape',
            'description' => 'Hitung kebutuhan paving block dan pasir bedding berdasarkan luas area.',
            'icon' => 'grid_on',
            'geometry_kind' => 'floor',
            'basis_unit_code' => 'm2',
            'default_wastage' => 5,
            'show_in_mini' => false,
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $this->seedInput($wall, 'panjang', 'Panjang Dinding', 'length', 1, 100, 0.1, 10);
        $this->seedInput($wall, 'tinggi', 'Tinggi Dinding', 'height', 1, 10, 0.1, 3);
        $this->seedInput($wall, 'sisi', 'Jumlah Sisi', 'sides', 1, 4, 1, 2);

        $this->seedInput($floor, 'panjang', 'Panjang Ruangan', 'length', 0.5, 100, 0.1, 5);
        $this->seedInput($floor, 'lebar', 'Lebar Ruangan', 'width', 0.5, 100, 0.1, 4);

        $this->seedInput($paint, 'panjang', 'Panjang Dinding', 'length', 1, 100, 0.1, 10);
        $this->seedInput($paint, 'tinggi', 'Tinggi Dinding', 'height', 1, 10, 0.1, 3);
        $this->seedInput($paint, 'sisi', 'Jumlah Sisi', 'sides', 1, 4, 1, 2);
        $this->seedInput($paint, 'lapis', 'Jumlah Lapis Cat', 'coats', 1, 5, 1, 2);

        $this->seedInput($concrete, 'panjang', 'Panjang Cor', 'length', 1, 100, 0.1, 5);
        $this->seedInput($concrete, 'lebar', 'Lebar Cor', 'width', 1, 100, 0.1, 4);
        $this->seedInput($concrete, 'tebal', 'Ketebalan Cor', 'thickness', 0.05, 1, 0.01, 0.12);

        $this->seedInput($paving, 'luas', 'Luas Area Paving', 'area', 1, 5000, 0.1, 50);

        foreach ([$wall, $floor, $paint, $concrete, $paving] as $type) {
            $type->inputs()->orderBy('id')->get()->each(fn ($input, $index) => $input->update(['sort_order' => $index + 1]));
        }

        foreach ([
            ['Pintu', 1.8, 1, 'door_front'],
            ['Jendela', 1.2, 2, 'window'],
        ] as $index => [$label, $area, $count, $icon]) {
            $wall->openings()->updateOrCreate(['label' => $label], [
                'area_m2' => $area,
                'default_count' => $count,
                'icon' => $icon,
                'sort_order' => $index + 1,
            ]);
        }

        $this->seedMethod($wall, [
            'code' => 'hebel-thinbed',
            'name' => 'Hebel + Perekat Thinbed',
            'note' => 'Pasangan bata ringan dengan perekat thinbed, tanpa plester tebal.',
            'badge' => 'Hemat Perekat',
            'is_default' => true,
            'sort_order' => 1,
        ], [
            ['CTC-AAC-100MM', 8.33, null, 'auto'],
            ['HBL-THINBED', 0.2222, null, 'auto'],
            ['ANGKUR-HEBEL', 1, 'angkur', 'ceil'],
        ]);

        $this->seedMethod($wall, [
            'code' => 'hebel-konvensional',
            'name' => 'Hebel + Plester Konvensional',
            'note' => 'Bata ringan dengan plester semen dan pasir konvensional.',
            'is_default' => false,
            'sort_order' => 2,
        ], [
            ['CTC-AAC-100MM', 8.33, null, 'auto'],
            ['SIG-PPC-40KG', 0.3, null, 'auto'],
            ['PAS-COR', 0.04, null, 'auto'],
            ['ANGKUR-HEBEL', 1, 'angkur', 'ceil'],
        ]);

        $this->seedMethod($wall, [
            'code' => 'bata-konvensional',
            'name' => 'Bata Merah + Plester Konvensional',
            'note' => 'Pasangan bata merah dengan plester semen dan pasir.',
            'is_default' => false,
            'sort_order' => 3,
        ], [
            ['BATA-MERAH', 70, null, 'auto'],
            ['SIG-PPC-40KG', 0.3333, null, 'auto'],
            ['PAS-COR', 0.04, null, 'auto'],
        ]);

        $this->seedMethod($floor, [
            'code' => 'granit-6060',
            'name' => 'Granit 60x60',
            'note' => 'Granit tile 60x60 cm dengan perekat dan nat.',
            'badge' => 'Populer',
            'is_default' => true,
            'sort_order' => 1,
        ], [
            ['RMN-CALA-6060-GP', 1, null, 'auto'],
            ['ADHESIVE-TILE', 0.18, null, 'auto'],
            ['NAT-GRANIT', 0.075, null, 'auto'],
        ]);

        $this->seedMethod($paint, [
            'code' => 'alkali-2cat',
            'name' => '1 Lapis Alkali + 2 Lapis Cat',
            'note' => 'Satu lapis cat alkali sebagai dasar, dua lapis cat utama.',
            'badge' => '1 Alkali + 2 Cat',
            'is_default' => true,
            'sort_order' => 1,
        ], [
            ['CAT-PAIL', 0.02, 'paint_main', 'auto'],
            ['ALKALI-PAIL', 0.008333, 'paint_alkali', 'auto'],
        ]);

        $this->seedMethod($concrete, [
            'code' => 'k225',
            'name' => 'Beton K-225',
            'note' => 'Rasio AHSP umum untuk beton struktur K-225.',
            'is_default' => true,
            'sort_order' => 1,
        ], [
            ['SIG-PPC-40KG', 7.4, null, 'auto'],
            ['PAS-COR', 0.5, null, 'auto'],
            ['SPLIT-1-2', 0.75, null, 'auto'],
        ]);

        $this->seedMethod($concrete, [
            'code' => 'k300',
            'name' => 'Beton K-300',
            'note' => 'Rasio AHSP umum untuk beton struktur K-300.',
            'is_default' => false,
            'sort_order' => 2,
        ], [
            ['SIG-PPC-40KG', 8.4, null, 'auto'],
            ['PAS-COR', 0.5, null, 'auto'],
            ['SPLIT-1-2', 0.7, null, 'auto'],
        ]);

        $this->seedMethod($paving, [
            'code' => 'paving-6cm',
            'name' => 'Paving Block 6 cm',
            'note' => 'Paving block K-300 tebal 6 cm dengan pasir bedding 5 cm.',
            'badge' => 'Area m²',
            'is_default' => true,
            'sort_order' => 1,
        ], [
            ['PAVING-6CM', 1, null, 'auto'],
            ['PAS-COR', 0.05, null, 'auto'],
        ]);

        foreach ([
            ['Pickup L300', '2,5 Ton', 2.5, 'Material ringan & pengiriman cepat area Jabodetabek.', 'local_shipping'],
            ['Truk Engkel', '4 Ton', 4, 'Semen, keramik, dan material palet.', 'local_shipping'],
            ['Truk CDD', '8 Ton', 8, 'Besi beton, bata ringan, dan material curah.', 'local_shipping'],
            ['Tronton Crane', '20 Ton', 20, 'Material berat & un-loading langsung di titik proyek.', 'fire_truck'],
        ] as $index => [$name, $label, $capacity, $application, $icon]) {
            Fleet::query()->updateOrCreate(['name' => $name], [
                'capacity_label' => $label,
                'capacity_ton' => $capacity,
                'description' => $application,
                'application' => $application,
                'icon' => $icon,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }

    private function seedInput(WorkType $workType, string $code, string $label, string $role, float $min, float $max, float $step, float $default): void
    {
        $workType->inputs()->updateOrCreate(['code' => $code], [
            'label' => $label,
            'role' => $role,
            'min_value' => $min,
            'max_value' => $max,
            'step' => $step,
            'default_value' => $default,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array{0: string, 1: float, 2: ?string, 3: string}>  $components
     */
    private function seedMethod(WorkType $workType, array $data, array $components): void
    {
        $method = CalcMethod::query()->updateOrCreate([
            'work_type_id' => $workType->id,
            'code' => $data['code'],
        ], [
            ...$data,
            'is_active' => true,
        ]);

        $method->components()->delete();

        $products = Product::query()->pluck('id', 'sku');

        foreach ($components as $sortOrder => [$sku, $ratio, $formula, $rounding]) {
            $method->components()->create([
                'product_id' => $products[$sku],
                'ratio' => $ratio,
                'formula' => $formula,
                'rounding' => $rounding,
                'sort_order' => $sortOrder + 1,
            ]);
        }
    }
}
