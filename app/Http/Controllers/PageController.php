<?php

namespace App\Http\Controllers;

use App\Models\CompanyCertification;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\Fleet;
use App\Models\Project;
use App\Models\Setting;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.services', [
            'benefits' => Feature::query()
                ->where('section', 'b2b_benefit')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'certifications' => CompanyCertification::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'fleets' => Fleet::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'projects' => Project::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'faqs' => Faq::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'settings' => [
                'hotline' => Setting::get('hotline', '0812-8899-KARYA'),
                'whatsapp' => Setting::get('whatsapp', '6281288990000'),
            ],
        ]);
    }
}
