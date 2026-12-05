<?php

namespace App\Http\Controllers;

use App\Models\Product;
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
}
