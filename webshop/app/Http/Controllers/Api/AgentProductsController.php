<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Http\JsonResponse;

/**
 * Public, read-only catalog feed consumed by the agent service so the
 * assistant can recommend real, in-stock products.
 */
class AgentProductsController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::query()
            ->active()
            ->with('category')
            ->get()
            ->map(fn (Product $product) => [
                'name' => $product->name_en,
                'name_sv' => $product->name_sv,
                'category' => $product->category->name_en,
                'section' => $product->category->section,
                'price' => round($product->price_ore / 100, 2),
                'unit' => $product->unit,
                'in_stock' => $product->inStock(),
                'grain_info' => $product->grain_info,
                'url' => route('shop.show', $product),
            ]);

        return response()->json(['data' => $products]);
    }
}
