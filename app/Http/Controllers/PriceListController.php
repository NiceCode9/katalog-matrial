<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PriceListController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $products = Product::query()
            ->active()
            ->with(['brand', 'category', 'sellUnit', 'priceTiers', 'stocks'])
            ->when($request->input('category'), fn (Builder $query, string $category) => $query
                ->whereHas('category', fn (Builder $q) => $q->where('slug', $category)))
            ->orderBy('name')
            ->get();

        return Pdf::loadView('pdf.pricelist', compact('products'))
            ->setPaper('a4', 'landscape')
            ->download('price-list-karyamaterial-'.date('Y').'.pdf');
    }
}
