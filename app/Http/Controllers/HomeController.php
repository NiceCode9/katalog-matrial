<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Feature;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\SiteStat;
use App\Models\Testimonial;
use App\Models\WorkType;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $settings = [
            'hotline' => Setting::get('hotline', '0812-8899-KARYA'),
            'hero_badge' => Setting::get('hero_badge', 'Supplier Resmi Tangan Pertama • Standar SNI & ISO'),
            'hero_title' => Setting::get('hero_title', 'Pengadaan Bahan Bangunan Terlengkap, Tepat Waktu,'),
            'hero_title_accent' => Setting::get('hero_title_accent', 'Langsung ke Lokasi Proyek.'),
            'hero_subtitle' => Setting::get('hero_subtitle', ''),
            'hero_image' => Setting::get('hero_image'),
            'hero_cta_label' => Setting::get('hero_cta_label', 'Mulai Simulasi Kebutuhan'),
            'hero_cta_url' => Setting::get('hero_cta_url', '#kalkulator-cepat'),
        ];

        $stats = SiteStat::query()
            ->where('section', 'hero')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $products = Product::query()
            ->active()
            ->where('is_featured', true)
            ->with(['brand', 'category', 'sellUnit', 'priceTiers', 'stocks'])
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        $features = Feature::query()
            ->where('section', 'home_value')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $testimonials = Testimonial::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        $projects = Project::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        $miniWorkTypes = WorkType::query()
            ->where('show_in_mini', true)
            ->where('is_active', true)
            ->with([
                'inputs' => fn ($query) => $query->orderBy('sort_order'),
                'openings' => fn ($query) => $query->orderBy('sort_order'),
                'methods' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order'),
            ])
            ->orderBy('sort_order')
            ->get();

        $miniConfig = [
            'calculate' => route('calculator.calculate'),
            'works' => $miniWorkTypes->map(function (WorkType $workType): ?array {
                $method = $workType->methods->firstWhere('is_default', true) ?? $workType->methods->first();

                if (! $method) {
                    return null;
                }

                return [
                    'slug' => $workType->slug,
                    'name' => $workType->name,
                    'method' => $method->code,
                    'inputs' => $workType->inputs->mapWithKeys(fn ($input) => [$input->code => (float) $input->default_value])->all(),
                    'openings' => $workType->openings->mapWithKeys(fn ($opening) => [$opening->id => (int) $opening->default_count])->all(),
                    'sliders' => $workType->inputs->take(2)->map(fn ($input) => [
                        'code' => $input->code,
                        'label' => $input->label,
                        'min' => (float) $input->min_value,
                        'max' => (float) $input->max_value,
                        'step' => (float) $input->step,
                        'value' => (float) $input->default_value,
                    ])->values()->all(),
                ];
            })->filter()->values()->all(),
        ];

        return view('home', compact(
            'settings',
            'stats',
            'categories',
            'products',
            'features',
            'testimonials',
            'projects',
            'miniWorkTypes',
            'miniConfig',
        ));
    }
}
