<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Certification;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = Product::query()
            ->active()
            ->with(['brand', 'category', 'productSpecs', 'priceTiers', 'certifications', 'stocks.warehouse']);

        if (filled($search = $request->input('q'))) {
            $escaped = addcslashes($search, '\\%_');

            $query->where(fn (Builder $q) => $q
                ->where('name', 'like', "%{$escaped}%")
                ->orWhere('sku', 'like', "%{$escaped}%")
                ->orWhereHas('brand', fn (Builder $brand) => $brand->where('name', 'like', "%{$escaped}%")));
        }

        if (filled($category = $request->input('category'))) {
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $category));
        }

        if (filled($brand = $request->input('brand'))) {
            $query->whereHas('brand', fn (Builder $q) => $q->where('slug', $brand));
        }

        if (filled($certification = $request->input('certification'))) {
            $query->whereHas('certifications', fn (Builder $q) => $q->where('type', $certification));
        }

        if (filled($warehouse = $request->input('warehouse'))) {
            $query->whereHas('stocks', fn (Builder $q) => $q->where('warehouse_id', $warehouse)->where('qty', '>', 0));
        }

        if ($request->boolean('same_day')) {
            $query->whereHas('stocks', fn (Builder $q) => $q
                ->where('qty', '>', 0)
                ->whereHas('warehouse', fn (Builder $w) => $w->where('supports_same_day', true)));
        }

        if (filled($priceMin = $request->input('price_min'))) {
            $query->where('base_price', '>=', (int) $priceMin);
        }

        if (filled($priceMax = $request->input('price_max'))) {
            $query->where('base_price', '<=', (int) $priceMax);
        }

        match ($request->input('sort', 'popular')) {
            'price_asc' => $query->orderBy('base_price'),
            'price_desc' => $query->orderByDesc('base_price'),
            'promo' => $query->whereHas('priceTiers')->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('id'),
            'stock_desc' => $query->withSum('stocks as stock_total', 'qty')->orderByDesc('stock_total'),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('id'),
        };

        $categories = Category::query()
            ->withCount(['products' => fn (Builder $q) => $q->active()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $brands = Brand::query()
            ->withCount(['products' => fn (Builder $q) => $q->active()])
            ->whereHas('products', fn (Builder $q) => $q->active())
            ->orderBy('name')
            ->get();

        $certifications = Certification::query()
            ->withCount(['products' => fn (Builder $q) => $q->active()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->filter(fn (Certification $certification) => $certification->products_count > 0);

        $warehouses = Warehouse::query()
            ->withCount(['stocks' => fn (Builder $q) => $q
                ->where('qty', '>', 0)
                ->whereHas('product', fn (Builder $p) => $p->active())])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->filter(fn (Warehouse $warehouse) => $warehouse->stocks_count > 0);

        $filters = collect([
            'q' => $request->input('q'),
            'category' => $request->input('category'),
            'brand' => $request->input('brand'),
            'certification' => $request->input('certification'),
            'warehouse' => $request->input('warehouse'),
            'same_day' => $request->boolean('same_day') ? '1' : null,
            'price_min' => $request->input('price_min'),
            'price_max' => $request->input('price_max'),
        ])->filter(fn ($value) => filled($value))->all();

        return view('catalog.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => $categories,
            'brands' => $brands,
            'certifications' => $certifications,
            'warehouses' => $warehouses,
            'filters' => $filters,
            'mode' => $request->input('mode', 'retail'),
            'view' => $request->input('view', 'grid'),
            'productCount' => Product::query()->active()->count(),
        ]);
    }
}
