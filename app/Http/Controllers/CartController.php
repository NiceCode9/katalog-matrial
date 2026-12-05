<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculateRequest;
use App\Models\Product;
use App\Models\WorkType;
use App\Services\CalculatorService;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(public CartService $cart) {}

    public function index(): View
    {
        return view('cart.index', [
            'items' => $this->cart->items(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'qty' => ['required', 'numeric', 'min:0.01'],
        ]);

        $this->cart->add(Product::findOrFail($data['product_id']), (float) $data['qty']);

        return redirect('/keranjang')->with('status', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'qty' => ['required', 'numeric', 'min:0.01'],
        ]);

        $this->cart->update($product, (float) $data['qty']);

        return redirect('/keranjang')->with('status', 'Jumlah produk diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->cart->remove($product->id);

        return redirect('/keranjang')->with('status', 'Produk dihapus dari keranjang.');
    }

    public function addCalculation(CalculateRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $workType = WorkType::query()->where('slug', $data['work'])->where('is_active', true)->firstOrFail();
        $method = $workType->methods()
            ->where('code', $data['method'])
            ->where('is_active', true)
            ->firstOrFail();

        $inputs = $data['inputs'];
        $inputs['openings'] = $data['openings'] ?? [];

        $result = app(CalculatorService::class)->calculate($workType, $method, $inputs, $data['wastage'] ?? null);

        foreach ($result['components'] as $component) {
            if ($component['qty_sell'] <= 0) {
                continue;
            }

            $this->cart->add(Product::findOrFail($component['product_id']), (float) $component['qty_sell']);
        }

        return redirect('/keranjang')->with('status', 'BOM ditambahkan ke keranjang.');
    }
}
