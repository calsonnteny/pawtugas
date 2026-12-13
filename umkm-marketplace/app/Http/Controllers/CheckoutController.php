<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Services\OngkirService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::with('items.product')->where('user_id', $request->user()->id)->has('items')->first();

        if (! $cart) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        return view('checkout.index', ['cart' => $cart]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $cart = Cart::with('items.product')->where('user_id', $request->user()->id)->has('items')->first();

        if (! $cart) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        try {
            $orders = DB::transaction(function () use ($cart, $data, $request) {
                $created = [];

                foreach ($cart->items->groupBy('product.shop_id') as $shopId => $items) {
                    /** @var Shop $shop */
                    $shop = Shop::findOrFail($shopId);

                    foreach ($items as $item) {
                        /** @var Product $product */
                        $product = Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();

                        if (! $product->is_active || $product->stock < $item->quantity) {
                            throw new \RuntimeException('Stok tidak cukup untuk '.$product->name);
                        }
                    }

                    $subtotal = $items->sum(fn ($item) => $item->quantity * $item->product->price);
                    $weight = $items->sum(fn ($item) => $item->quantity * 500);
                    $ongkir = app(OngkirService::class)->estimate(
                        $shop->city ?: 'Jakarta',
                        $data['city'],
                        $weight,
                    );

                    $order = Order::create([
                        'user_id' => $request->user()->id,
                        'shop_id' => $shop->id,
                        'code' => Order::generateCode(),
                        'status' => 'pending',
                        'payment_status' => 'unpaid',
                        'subtotal' => $subtotal,
                        'shipping_cost' => $ongkir['cost'],
                        'total' => $subtotal + $ongkir['cost'],
                        'recipient_name' => $data['recipient_name'],
                        'phone' => $data['phone'],
                        'address' => $data['address'],
                        'city' => $data['city'],
                        'postal_code' => $data['postal_code'] ?? null,
                        'notes' => $data['notes'] ?? null,
                        'carrier' => $ongkir['carrier'],
                        'service' => $ongkir['service'],
                    ]);

                    foreach ($items as $item) {
                        $order->items()->create([
                            'product_id' => $item->product_id,
                            'product_name' => $item->product->name,
                            'price' => $item->product->price,
                            'quantity' => $item->quantity,
                            'subtotal' => $item->quantity * $item->product->price,
                        ]);

                        $product->decrement('stock', $item->quantity);
                    }

                    $order->histories()->create([
                        'from_status' => null,
                        'to_status' => 'pending',
                        'note' => 'Checkout',
                    ]);

                    $created[] = $order;
                }

                $cart->items()->delete();

                return $created;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['checkout' => $e->getMessage()]);
        }

        $codes = collect($orders)->pluck('code')->implode(', ');

        return redirect()->route('orders.index')->with('success', 'Pesanan dibuat: '.$codes.'. Selesaikan pembayaran untuk melanjutkan.');
    }
}
