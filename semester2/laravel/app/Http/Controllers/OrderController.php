<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $rows = CartController::rows($request);
        if ($rows->isEmpty()) {
            return redirect()->route('cart');
        }

        $key = $request->session()->get('checkout_key', (string) Str::uuid());
        $request->session()->put('checkout_key', $key);

        return view('checkout', compact('rows', 'key'));
    }

    public function store(CheckoutRequest $request)
    {
        $data = $request->validated();
        abort_unless(
            hash_equals((string) $request->session()->get('checkout_key', ''), $data['checkout_key']),
            419
        );

        $cart = $request->session()->get('cart', []);
        if (!$cart) {
            throw ValidationException::withMessages(['cart' => 'Корзина пуста']);
        }

        $token = Str::random(64);

        $order = DB::transaction(function () use ($cart, $data, $token) {
            $products = Product::active()
                ->whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get();

            if ($products->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'cart' => 'Одна из услуг недоступна. Вернитесь в корзину.',
                ]);
            }

            $sumCents = 0;
            $lines = [];

            foreach ($products as $product) {
                $qty = $cart[$product->id];
                if (!is_int($qty) || $qty < 1 || $qty > 9 || $product->quantity < $qty) {
                    throw ValidationException::withMessages([
                        'cart' => 'Недостаточно доступных сессий',
                    ]);
                }

                $cents = (int) round((float) $product->price * 100);
                $sumCents += $cents * $qty;
                $lines[$product->id] = [
                    'quantity' => $qty,
                    'price' => $product->price,
                    'product_name' => $product->name,
                ];
            }

            if (Order::where('checkout_key', $data['checkout_key'])->exists()) {
                throw ValidationException::withMessages([
                    'cart' => 'Этот заказ уже оформлен',
                ]);
            }

            $order = Order::create([
                'order_number' => (string) Str::uuid(),
                'access_token_hash' => hash('sha256', $token),
                'checkout_key' => $data['checkout_key'],
                'customer_name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'notes' => $data['notes'] ?? null,
                'total_amount' => number_format($sumCents / 100, 2, '.', ''),
                'status' => 'new',
            ]);

            $order->products()->attach($lines);

            foreach ($products as $product) {
                $product->decrement('quantity', $cart[$product->id]);
            }

            return $order;
        });

        $request->session()->forget(['cart', 'checkout_key']);

        return redirect()->route('orders.show', [
            'number' => $order->order_number,
            'token' => $token,
        ]);
    }

    public function show(Request $request, string $number)
    {
        $order = Order::where('order_number', $number)->firstOrFail();

        abort_unless(
            hash_equals($order->access_token_hash, hash('sha256', (string) $request->query('token'))),
            404
        );

        return response()
            ->view('order', ['order' => $order->load('products')])
            ->header('Cache-Control', 'no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function admin()
    {
        return view('admin', [
            'orders' => Order::with('products')->latest()->paginate(20),
        ]);
    }
}
