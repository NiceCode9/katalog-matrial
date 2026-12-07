<?php

namespace App\Services;

use App\Models\CalcComponent;
use App\Models\CalcMethod;
use App\Models\Fleet;
use App\Models\Opening;
use App\Models\Product;
use App\Models\Setting;
use App\Models\WorkType;

class CalculatorService
{
    public function __construct(public PricingService $pricing) {}

    /**
     * @param  array<string, mixed>  $inputs
     * @return array<string, mixed>
     */
    public function calculate(WorkType $workType, CalcMethod $method, array $inputs, ?float $wastage = null): array
    {
        $workType->loadMissing('inputs');
        $basis = max(0.0, $this->basis($workType, $inputs));

        $wastage = min(50, max(0, $wastage ?? (float) $workType->default_wastage));
        $basisWithWastage = $basis * (1 + $wastage / 100);

        $components = [];
        $subtotal = 0;
        $weight = 0.0;

        $method->loadMissing('components.product.baseUnit', 'components.product.sellUnit');

        foreach ($method->components->sortBy('sort_order') as $component) {
            $line = $this->componentLine($component, $inputs, $basisWithWastage);

            $components[] = $line;
            $subtotal += $line['subtotal'];
            $weight += $line['weight_kg'];
        }

        $discountPercent = (float) Setting::get('bundle_discount_percent', 5);
        $discount = (int) round($subtotal * $discountPercent / 100);
        $taxPercent = (float) Setting::get('ppn_percent', 11);
        $tax = (int) round(($subtotal - $discount) * $taxPercent / 100);

        return [
            'basis' => $basis,
            'basis_unit' => $workType->basis_unit_code,
            'basis_with_wastage' => $basisWithWastage,
            'components' => $components,
            'subtotal' => $subtotal,
            'discount_percent' => $discountPercent,
            'discount' => $discount,
            'tax_percent' => $taxPercent,
            'tax' => $tax,
            'grand_total' => $subtotal - $discount + $tax,
            'weight_kg' => $weight,
            'truck' => $this->truck($weight),
        ];
    }

    /**
     * @param  array<string, mixed>  $inputs
     */
    private function basis(WorkType $workType, array $inputs): float
    {
        $panjang = (float) ($inputs['panjang'] ?? 0);
        $tinggi = (float) ($inputs['tinggi'] ?? 0);
        $lebar = (float) ($inputs['lebar'] ?? 0);
        $sisi = (float) ($inputs['sisi'] ?? 0);
        $tebal = (float) ($inputs['tebal'] ?? 0);

        return match ($workType->geometry_kind) {
            'wall' => $panjang * $tinggi * $sisi - $this->openingsArea($workType, $inputs['openings'] ?? []),
            'floor' => $this->floorBasis($workType, $inputs, $panjang * $lebar),
            'paint' => $panjang * $tinggi * $sisi,
            'concrete' => $panjang * $lebar * $tebal,
            default => 0.0,
        };
    }

    /**
     * @param  array<string, mixed>  $inputs
     */
    private function floorBasis(WorkType $workType, array $inputs, float $default): float
    {
        $areaInput = $workType->inputs->firstWhere('role', 'area')
            ?? $workType->inputs->firstWhere('code', 'luas');

        if ($areaInput && isset($inputs[$areaInput->code]) && is_numeric($inputs[$areaInput->code])) {
            return (float) $inputs[$areaInput->code];
        }

        return $default;
    }

    /**
     * @param  array<int|string, mixed>  $counts
     */
    private function openingsArea(WorkType $workType, array $counts): float
    {
        $openings = Opening::query()
            ->where('work_type_id', $workType->id)
            ->get()
            ->keyBy('id');

        $area = 0.0;

        foreach ($counts as $openingId => $count) {
            if ($opening = $openings->get((int) $openingId)) {
                $area += (float) $count * $opening->area_m2;
            }
        }

        return $area;
    }

    /**
     * @param  array<string, mixed>  $inputs
     * @return array<string, mixed>
     */
    private function componentLine(CalcComponent $component, array $inputs, float $basisWithWastage): array
    {
        $product = $component->product;
        $qtyBase = $basisWithWastage > 0 ? $basisWithWastage * $component->ratio : 0.0;

        if ($qtyBase > 0) {
            $qtyBase = match ($component->formula) {
                'angkur' => max(4.0, ceil((float) ($inputs['tinggi'] ?? 0) / 0.6) * ceil((float) ($inputs['panjang'] ?? 0) / 3) * 2),
                'paint_main' => $qtyBase * ((float) ($inputs['lapis'] ?? 2)) / 2,
                default => $qtyBase,
            };

            if ($component->rounding === 'auto' && $product->baseUnit?->is_discrete) {
                $qtyBase = ceil($qtyBase);
            }
        }

        $qtySell = $this->roundQty($component, $product, $qtyBase);

        if ($qtyBase > 0) {
            $qtySell = max($qtySell, (float) $component->min_qty);
        }
        $price = $this->pricing->priceForQty($product, $qtySell);
        $lineSubtotal = (int) round($price['unit_price'] * $qtySell);

        return [
            'product_id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'qty_base' => $qtyBase,
            'base_unit' => $product->baseUnit?->code ?? '',
            'qty_sell' => $qtySell,
            'sell_unit' => $product->sellUnit?->code ?? '',
            'unit_price' => $price['unit_price'],
            'tier_label' => $price['tier_label'],
            'subtotal' => $lineSubtotal,
            'weight_kg' => (float) ($product->weight_kg ?? 0) * $qtySell,
        ];
    }

    private function roundQty(CalcComponent $component, Product $product, float $qtyBase): float
    {
        $sellUnitQty = max((float) $product->sell_unit_qty, 0.0001);

        return match ($component->rounding) {
            'ceil' => ceil($qtyBase / $sellUnitQty),
            'round' => round($qtyBase / $sellUnitQty),
            'none' => $qtyBase / $sellUnitQty,
            default => $this->autoRound($product, $qtyBase, $sellUnitQty),
        };
    }

    private function autoRound(Product $product, float $qtyBase, float $sellUnitQty): float
    {
        if ($product->baseUnit?->is_discrete) {
            $qtyBase = ceil($qtyBase);
        }

        $qtySell = $qtyBase / $sellUnitQty;

        if ($product->sellUnit?->is_discrete) {
            return ceil($qtySell);
        }

        return round($qtySell, (int) ($product->sellUnit?->decimals ?? 2));
    }

    /**
     * @return array{name: string, capacity_ton: float, count: int}|null
     */
    private function truck(float $weightKg): ?array
    {
        if ($weightKg <= 0) {
            return null;
        }

        $fleets = Fleet::query()->where('is_active', true)->orderBy('capacity_ton')->get();

        if ($fleets->isEmpty()) {
            return null;
        }

        $fleet = $fleets->first(fn (Fleet $fleet): bool => $fleet->capacity_ton * 1000 >= $weightKg);

        if ($fleet) {
            return [
                'name' => $fleet->name,
                'capacity_ton' => (float) $fleet->capacity_ton,
                'count' => 1,
            ];
        }

        $fleet = $fleets->last();

        return [
            'name' => $fleet->name,
            'capacity_ton' => (float) $fleet->capacity_ton,
            'count' => (int) ceil($weightKg / ($fleet->capacity_ton * 1000)),
        ];
    }
}
