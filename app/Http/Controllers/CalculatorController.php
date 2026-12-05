<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculateRequest;
use App\Models\CalcMethod;
use App\Models\Setting;
use App\Models\WorkType;
use App\Services\CalculatorService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class CalculatorController extends Controller
{
    public function __construct(public CalculatorService $calculator) {}

    public function index(Request $request): View
    {
        $workTypes = WorkType::query()
            ->where('is_active', true)
            ->with([
                'inputs' => fn ($query) => $query->orderBy('sort_order'),
                'openings' => fn ($query) => $query->orderBy('sort_order'),
                'methods' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order'),
            ])
            ->orderBy('sort_order')
            ->get();

        abort_if($workTypes->isEmpty(), 404);

        $workType = $workTypes->firstWhere('slug', $request->query('work')) ?? $workTypes->first();
        $method = $workType->methods->firstWhere('code', $request->query('method'))
            ?? $workType->methods->firstWhere('is_default', true)
            ?? $workType->methods->first();

        abort_if(! $method, 404);

        $values = $workType->inputs->mapWithKeys(fn ($input) => [$input->code => (float) $input->default_value])->all();

        foreach ((array) $request->query('inputs', []) as $code => $value) {
            if (array_key_exists($code, $values) && is_numeric($value)) {
                $values[$code] = (float) $value;
            }
        }

        $config = [
            'work' => [
                'slug' => $workType->slug,
                'name' => $workType->name,
                'geometry_kind' => $workType->geometry_kind,
                'basis_unit' => $workType->basis_unit_code,
                'default_wastage' => (float) $workType->default_wastage,
            ],
            'method' => $method->code,
            'inputs' => $values,
            'openings' => $workType->openings->map(fn ($opening) => [
                'id' => $opening->id,
                'label' => $opening->label,
                'area_m2' => (float) $opening->area_m2,
                'default_count' => (int) $opening->default_count,
                'icon' => $opening->icon,
            ])->values()->all(),
            'methods' => $workType->methods->map(fn (CalcMethod $method) => [
                'code' => $method->code,
                'name' => $method->name,
                'note' => $method->note,
                'badge' => $method->badge,
                'is_default' => $method->is_default,
            ])->values()->all(),
            'workTypes' => $workTypes->map(fn (WorkType $type) => [
                'slug' => $type->slug,
                'name' => $type->name,
                'icon' => $type->icon,
            ])->values()->all(),
            'routes' => [
                'calculate' => route('calculator.calculate'),
                'cart' => url('/kalkulator/keranjang'),
                'pdf' => url('/kalkulator/pdf'),
            ],
            'tax' => (float) Setting::get('ppn_percent', 11),
            'discount' => (float) Setting::get('bundle_discount_percent', 5),
        ];

        return view('calculator.index', [
            'workTypes' => $workTypes,
            'workType' => $workType,
            'methods' => $workType->methods,
            'inputs' => $workType->inputs,
            'values' => $values,
            'openings' => $workType->openings,
            'method' => $method,
            'config' => $config,
        ]);
    }

    public function calculate(CalculateRequest $request): JsonResponse
    {
        $data = $request->validated();

        $workType = WorkType::query()->where('slug', $data['work'])->where('is_active', true)->firstOrFail();
        $method = $workType->methods()
            ->where('code', $data['method'])
            ->where('is_active', true)
            ->firstOrFail();

        $inputs = $data['inputs'];
        $inputs['openings'] = $data['openings'] ?? [];

        $result = $this->calculator->calculate($workType, $method, $inputs, $data['wastage'] ?? null);

        session([
            'last_bom' => [
                'work' => $workType->slug,
                'method' => $method->code,
                'inputs' => $data['inputs'],
                'openings' => $data['openings'] ?? [],
                'wastage' => isset($data['wastage']) ? (float) $data['wastage'] : null,
                'result' => $result,
            ],
        ]);

        return response()->json($result);
    }

    public function pdf(): Response
    {
        $last = session('last_bom');

        if (! $last) {
            return redirect('/kalkulator');
        }

        $workType = WorkType::query()->where('slug', $last['work'])->firstOrFail();
        $method = $workType->methods()->where('code', $last['method'])->firstOrFail();

        $inputs = $last['inputs'];
        $inputs['openings'] = $last['openings'] ?? [];

        $result = $this->calculator->calculate($workType, $method, $inputs, $last['wastage'] ?? null);

        return Pdf::loadView('pdf.bom', [
            'workType' => $workType,
            'method' => $method,
            'inputs' => $inputs,
            'wastage' => $last['wastage'] ?? (float) $workType->default_wastage,
            'result' => $result,
        ])->setPaper('a4')->download('bom-karyamaterial-'.date('Ymd').'.pdf');
    }
}
