<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $section = $request->query('section'); // grains | tools | null
        $categorySlug = $request->query('category');
        $search = trim((string) $request->query('q'));

        $products = Product::query()
            ->active()
            ->with('category')
            ->when($section, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('section', $section)))
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('name_sv', 'like', "%{$search}%")
                ->orWhere('name_en', 'like', "%{$search}%")
                ->orWhere('description_sv', 'like', "%{$search}%")
                ->orWhere('description_en', 'like', "%{$search}%")))
            ->orderBy('name_'.app()->getLocale())
            ->paginate(12)
            ->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'categories' => Category::query()->orderBy('sort')->get(),
            'section' => $section,
            'categorySlug' => $categorySlug,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->active, 404);

        return view('shop.show', ['product' => $product->load('category')]);
    }
}
