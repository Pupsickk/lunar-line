<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public static function rows(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        return Product::active()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->map(fn ($product) => [
                'product' => $product,
                'quantity' => $cart[$product->id],
            ]);
    }

    public function index(Request $request)
    {
        return view('cart', ['rows' => self::rows($request)]);
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->status, 404);

        $cart = $request->session()->get('cart', []);
        $cart[$product->id] = min(9, ($cart[$product->id] ?? 0) + 1);
        $request->session()->put('cart', $cart);

        return redirect()
            ->route('cart')
            ->with('success', 'Расклад добавлен');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:0|max:9',
        ]);

        $cart = $request->session()->get('cart', []);
        if ($data['quantity'] == 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = $data['quantity'];
        }
        $request->session()->put('cart', $cart);

        return back();
    }
}
