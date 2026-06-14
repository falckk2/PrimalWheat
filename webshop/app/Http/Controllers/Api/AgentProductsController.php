<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Read-only catalog feed consumed by the agent service so the
 * assistant can recommend real, in-stock products.
 * Requires a valid X-API-Key header matching the configured agent API key.
 */
class AgentProductsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $apiKey = config('agent.api_key');
        if ($apiKey && $request->header('X-API-Key') !== $apiKey) {
            abort(401, 'Invalid API key.');
        }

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
