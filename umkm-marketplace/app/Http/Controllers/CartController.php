<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $items = $cart->items()->with('product')->get();

        return view('cart.index', compact('cart', 'items'));
    }

    public function store(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
        $newQuantity = ($item->quantity ?? 0) + $data['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->withErrors(['quantity' => 'Stok hanya '.$product->stock.'.']);
        }

        $item->cart_id = $cart->id;
        $item->product_id = $product->id;
        $item->quantity = $newQuantity;
        $item->save();

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, $cartItem)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:99']]);
        $item = $request->user()->cart?->items()->findOrFail($cartItem);

        if ($data['quantity'] === 0) {
            $item->delete();

            return back()->with('success', 'Item dihapus dari keranjang.');
        }

        if ($item->product && $data['quantity'] > $item->product->stock) {
            return back()->withErrors(['quantity' => 'Stok hanya '.$item->product->stock.'.']);
        }

        $item->update(['quantity' => $data['quantity']]);

        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function destroy(Request $request, $cartItem)
    {
        $item = $request->user()->cart?->items()->findOrFail($cartItem);
        $item->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
