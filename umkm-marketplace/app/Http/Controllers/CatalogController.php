<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $categorySlug = $request->query('category');
        $min = (int) $request->query('min', 0);
        $max = (int) $request->query('max', 0);
        $sort = $request->query('sort', 'terbaru');

        $query = Product::active()->with(['shop', 'category'])->search($term);

        if ($categorySlug) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($min > 0) {
            $query->where('price', '>=', $min);
        }

        if ($max > 0) {
            $query->where('price', '<=', $max);
        }

        $sorts = [
            'terbaru' => ['created_at', 'desc'],
            'harga_terendah' => ['price', 'asc'],
            'harga_tertinggi' => ['price', 'desc'],
            'namaA-z' => ['name', 'asc'],
        ];

        [$sortColumn, $sortDirection] = $sorts[$sort] ?? $sorts['terbaru'];

        $products = $query->orderBy($sortColumn, $sortDirection)->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('catalog.index', compact('products', 'categories', 'term', 'categorySlug', 'min', 'max', 'sort'));
    }

    public function show(string $slug)
    {
        $product = Product::active()->with(['shop', 'category'])->where('slug', $slug)->firstOrFail();
        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->with(['shop', 'category'])
            ->take(4)
            ->get();

        return view('catalog.show', compact('product', 'related'));
    }
}
