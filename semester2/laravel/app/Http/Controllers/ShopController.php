<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $categories = Category::withCount('products')
            ->orderBy('sort_order')
            ->get();

        $hits = Product::active()
            ->hits()
            ->with('category')
            ->take(6)
            ->get();

        $newProducts = Product::active()
            ->where('is_new', true)
            ->with('category')
            ->take(3)
            ->get();

        return view('home', compact('categories', 'hits', 'newProducts'));
    }

    public function catalog(Request $request)
    {
        $filters = $request->validate([
            'category' => 'nullable|string|max:100',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'sort' => 'nullable|in:popular,price_asc,price_desc,new',
        ]);

        $query = Product::active()->with('category');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($categoryQuery) use ($filters) {
                $categoryQuery->where('slug', $filters['category']);
            });
        }

        foreach (['min_price' => '>=', 'max_price' => '<='] as $field => $operator) {
            if ($request->filled($field)) {
                $query->where('price', $operator, $filters[$field]);
            }
        }

        match ($filters['sort'] ?? 'popular') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'new' => $query->latest(),
            default => $query->orderByDesc('is_hit'),
        };

        return view('catalog', [
            'products' => $query->orderBy('id')->paginate(12)->withQueryString(),
            'categories' => Category::all(),
        ]);
    }

    public function product(string $slug)
    {
        $product = Product::active()
            ->with([
                'category',
                'reviews' => fn ($query) => $query->where('status', true)->with('user'),
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $similar = Product::active()
            ->with('category')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->take(4)
            ->get();

        return view('product', compact('product', 'similar'));
    }
}
