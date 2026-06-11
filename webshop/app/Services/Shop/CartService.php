<?php

namespace App\Services\Shop;

use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * Session-based cart: works for guests, which the webshop must support.
 * Stored as [product_id => quantity].
 */
class CartService
{
    private const KEY = 'cart';

    public function __construct(private Session $session) {}

    public function add(Product $product, float $quantity): void
    {
        $items = $this->session->get(self::KEY, []);
        $newQuantity = ($items[$product->id] ?? 0) + $quantity;

        if (! $product->inStock($newQuantity)) {
            throw ValidationException::withMessages([
                'quantity' => __('Only :quantity :unit in stock.', [
                    'quantity' => $product->stock_quantity,
                    'unit' => $product->unit,
                ]),
            ]);
        }

        $items[$product->id] = $newQuantity;
        $this->session->put(self::KEY, $items);
    }

    public function update(Product $product, float $quantity): void
    {
        if ($quantity <= 0) {
            $this->remove($product);

            return;
        }

        if (! $product->inStock($quantity)) {
            throw ValidationException::withMessages([
                'quantity' => __('Only :quantity :unit in stock.', [
                    'quantity' => $product->stock_quantity,
                    'unit' => $product->unit,
                ]),
            ]);
        }

        $items = $this->session->get(self::KEY, []);
        $items[$product->id] = $quantity;
        $this->session->put(self::KEY, $items);
    }

    public function remove(Product $product): void
    {
        $items = $this->session->get(self::KEY, []);
        unset($items[$product->id]);
        $this->session->put(self::KEY, $items);
    }

    public function clear(): void
    {
        $this->session->forget(self::KEY);
    }

    /** @return Collection<int, array{product: Product, quantity: float, line_total_ore: int}> */
    public function items(): Collection
    {
        $raw = $this->session->get(self::KEY, []);
        if ($raw === []) {
            return collect();
        }

        $products = Product::query()->whereIn('id', array_keys($raw))->get()->keyBy('id');

        return collect($raw)
            ->filter(fn ($quantity, $id) => $products->has($id))
            ->map(fn ($quantity, $id) => [
                'product' => $products[$id],
                'quantity' => (float) $quantity,
                'line_total_ore' => (int) round($products[$id]->price_ore * $quantity),
            ])
            ->values();
    }

    public function totalOre(): int
    {
        return $this->items()->sum('line_total_ore');
    }

    public function count(): int
    {
        return count($this->session->get(self::KEY, []));
    }
}
