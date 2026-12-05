<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __invoke(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['brand', 'category', 'productSpecs', 'priceTiers', 'certifications', 'stocks.warehouse']);

        $related = Product::query()
            ->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->with(['brand', 'category', 'productSpecs', 'priceTiers', 'certifications', 'stocks.warehouse'])
            ->orderByDesc('is_featured')
            ->limit(4)
            ->get();

        return view('catalog.show', compact('product', 'related'));
    }
}
