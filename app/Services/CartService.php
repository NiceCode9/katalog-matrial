<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function __construct(public PricingService $pricing) {}

    public function add(Product $product, float $qty): void
    {
        $product = $this->activeProduct($product);

        $cart = session()->get('cart', []);
        $cart[$product->id] = $this->normalizeQty($product, $qty);
        session()->put('cart', $cart);
    }

    public function update(Product $product, float $qty): void
    {
        $product = $this->activeProduct($product);

        $cart = session()->get('cart', []);
        $cart[$product->id] = $this->normalizeQty($product, $qty);
        session()->put('cart', $cart);
    }

    public function remove(int $productId): void
    {
        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);
    }

    public function clear(): void
    {
        session()->forget('cart');
    }

    /**
     * @return array<int, array{product: Product, qty: float, unit_price: int, tier_label: ?string, subtotal: int}>
     */
    public function items(): array
    {
        $cart = session()->get('cart', []);

        if ($cart === []) {
            return [];
        }

        $products = Product::query()
            ->active()
            ->with('priceTiers')
            ->whereKey(array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];

        foreach ($cart as $productId => $qty) {
            $product = $products->get($productId);

            if (! $product) {
                unset($cart[$productId]);

                continue;
            }

            $qty = $this->normalizeQty($product, (float) $qty);
            $price = $this->pricing->priceForQty($product, $qty);

            $items[$product->id] = [
                'product' => $product,
                'qty' => $qty,
                'unit_price' => $price['unit_price'],
                'tier_label' => $price['tier_label'],
                'subtotal' => (int) round($price['unit_price'] * $qty),
            ];
        }

        session()->put('cart', $cart);

        return $items;
    }

    public function count(): int
    {
        return (int) round(Collection::make($this->items())->sum('qty'));
    }

    public function subtotal(): int
    {
        return (int) Collection::make($this->items())->sum('subtotal');
    }

    public function normalizeQty(Product $product, float $qty): float
    {
        $rounding = (float) $product->sell_rounding;

        if ($rounding > 0 && $rounding !== 1.0) {
            $qty = ceil($qty / $rounding) * $rounding;
        }

        $qty = max($qty, (float) $product->moq);

        return round($qty, 4);
    }

    private function activeProduct(Product $product): Product
    {
        $product = Product::query()->find($product->id);

        if (! $product || ! $product->is_active) {
            throw ValidationException::withMessages(['qty' => 'Produk tidak tersedia.']);
        }

        return $product;
    }
}
