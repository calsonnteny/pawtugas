@extends('layouts.app')
@section('title', 'Katalog Produk')

@section('content')
<div class="rounded-2xl bg-gradient-to-r from-brand-600 to-mint-500 p-6 text-white sm:p-8">
    <h1 class="text-2xl font-bold sm:text-3xl">Temukan produk UMKM favorit</h1>
    <p class="mt-2 max-w-2xl text-sm text-white/90">Katalog produk dari berbagai UMKM lokal, dengan pencarian, filter kategori, dan filter harga.</p>
</div>

<form method="GET" action="{{ route('catalog.index') }}" class="mt-4 rounded-2xl border border-slate-200 bg-white p-4">
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        <div class="lg:col-span-2">
            <label for="q" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cari produk</label>
            <input id="q" type="search" name="q" value="{{ $term }}" placeholder="Nama atau deskripsi produk..."
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label for="category" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori</label>
            <select id="category" name="category" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                <option value="">Semua</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="min" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Harga min</label>
            <input id="min" type="number" min="0" name="min" value="{{ $min }}" placeholder="0"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label for="max" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Harga max</label>
            <input id="max" type="number" min="0" name="max" value="{{ $max }}" placeholder="∞"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
    </div>
    <div class="mt-3 flex flex-wrap items-center gap-3">
        <label for="sort" class="text-sm text-slate-600">Urutkan:</label>
        <select id="sort" name="sort" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
            <option value="harga_terendah" @selected($sort === 'harga_terendah')>Harga terendah</option>
            <option value="harga_tertinggi" @selected($sort === 'harga_tertinggi')>Harga tertinggi</option>
            <option value="namaA-z" @selected($sort === 'namaA-z')>Nama A-Z</option>
        </select>
        <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Terapkan filter</button>
        <a href="{{ route('catalog.index') }}" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-100">Reset</a>
    </div>
</form>

<div class="mt-6 flex items-center justify-between text-sm text-slate-600">
    <p>{{ $products->total() }} produk ditemukan</p>
    <p>Harga dalam Rupiah</p>
</div>

@if ($products->isEmpty())
    <div class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
        <p class="font-semibold">Belum ada produk cocok.</p>
        <p class="mt-1 text-sm text-slate-500">Coba kata kunci atau filter lain.</p>
        <a href="{{ route('catalog.index') }}" class="mt-3 inline-block rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white">Reset filter</a>
    </div>
@else
    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($products as $product)
            <a href="{{ route('products.show', $product->slug) }}" class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:shadow-lg">
                <div class="h-44 overflow-hidden bg-slate-100">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition group-hover:scale-105">
                </div>
                <div class="p-4">
                    <p class="text-xs font-medium text-brand-700">{{ $product->shop->name }}</p>
                    <h2 class="mt-1 line-clamp-2 font-semibold">{{ $product->name }}</h2>
                    <div class="mt-3 flex items-end justify-between gap-2">
                        <div>
                            <p class="font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <p class="text-xs {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $product->stock > 0 ? 'Stok '.$product->stock : 'Habis' }}
                            </p>
                        </div>
                        @if ($product->category)
                            <span class="rounded-full bg-slate-100 px-2 py-1 text-xs text-slate-600">{{ $product->category->name }}</span>
                        @endif
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
@endif
@endsection
