<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SellerProductController extends Controller
{
    public function index(Request $request)
    {
        $shop = $request->user()->shop;

        if (! $shop) {
            return redirect()->route('dashboard')->withErrors(['shop' => 'Toko belum dibuat.']);
        }

        $products = $shop->products()->with('category')->latest()->get();

        return view('seller.products.index', compact('shop', 'products'));
    }

    public function create(Request $request)
    {
        $shop = $request->user()->shop;

        if (! $shop) {
            return redirect()->route('dashboard')->withErrors(['shop' => 'Toko belum dibuat.']);
        }

        return view('seller.products.form', [
            'product' => new Product(['is_active' => true]),
            'categories' => Category::orderBy('name')->get(),
            'shop' => $shop,
            'action' => route('seller.products.store'),
            'method' => 'POST',
        ]);
    }

    public function store(Request $request)
    {
        $shop = $request->user()->shop;

        if (! $shop) {
            abort(403, 'Toko belum dibuat.');
        }

        $data = $this->validated($request);

        $data['shop_id'] = $shop->id;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Request $request, Product $product)
    {
        $this->authorizeShop($request, $product);

        return view('seller.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'shop' => $request->user()->shop,
            'action' => route('seller.products.update', $product),
            'method' => 'PUT',
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeShop($request, $product);

        $data = $this->validated($request);
        $data['slug'] = $product->slug;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product)
    {
        $this->authorizeShop($request, $product);

        if ($product->orderItems()->exists()) {
            $product->update(['is_active' => false]);

            return redirect()->route('seller.products.index')->with('success', 'Produk ditandai nonaktif karena sudah punya riwayat pesanan.');
        }

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'Produk dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['slug'] = \Illuminate\Support\Str::slug($data['name']).'-'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(4));

        return $data;
    }

    private function authorizeShop(Request $request, Product $product): void
    {
        abort_unless($product->shop->user_id === $request->user()->id, 403, 'Anda bukan pemilik toko ini.');
    }
}
