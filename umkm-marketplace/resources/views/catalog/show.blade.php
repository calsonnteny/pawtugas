@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="grid gap-6 lg:grid-cols-2">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="max-h-[520px] w-full object-cover">
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <p class="text-sm font-medium text-brand-700">{{ $product->shop->name }}</p>
        <h1 class="mt-1 text-2xl font-bold">{{ $product->name }}</h1>
        <div class="mt-2 flex flex-wrap items-center gap-2 text-sm">
            @if ($product->category)
                <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-600">{{ $product->category->name }}</span>
            @endif
            <span class="rounded-full {{ $product->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} px-3 py-1">
                {{ $product->stock > 0 ? 'Stok tersedia '.$product->stock : 'Stok habis' }}
            </span>
        </div>

        <p class="mt-4 text-2xl font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

        <div class="mt-4 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $product->description }}</div>

        <div class="mt-6 rounded-xl bg-slate-50 p-4 text-sm">
            <p class="font-semibold">Alamat toko</p>
            <p class="mt-1 text-slate-600">{{ $product->shop->address }}, {{ $product->shop->city }} {{ $product->shop->postal_code }}</p>
            <p class="text-slate-600">Telepon: {{ $product->shop->phone }}</p>
        </div>

        @auth
            @if (auth()->user()->isSeller() && $product->shop->user_id === auth()->id())
                <a href="{{ route('seller.products.edit', $product) }}" class="mt-4 inline-block rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Kelola produk</a>
            @else
                <form method="POST" action="{{ route('cart.store', $product->slug) }}" class="mt-6 flex flex-wrap items-end gap-3">
                    @csrf
                    <div>
                        <label for="quantity" class="block text-sm font-medium">Jumlah</label>
                        <input id="quantity" type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}"
                            class="mt-1 w-24 rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2.5 font-semibold text-white hover:bg-brand-700 disabled:opacity-50" @disabled($product->stock === 0)>
                        Masukkan keranjang
                    </button>
                </form>
                @if ($product->stock === 0)
                    <p class="mt-2 text-sm text-red-600">Produk sedang kosong.</p>
                @endif
            @endif
        @else
            <a href="{{ route('login') }}" class="mt-6 inline-block rounded-lg bg-brand-600 px-4 py-2.5 font-semibold text-white">Masuk untuk membeli</a>
        @endauth
    </div>
</div>

@if ($related->isNotEmpty())
    <section class="mt-10">
        <h2 class="text-xl font-bold">Produk terkait</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($related as $item)
                <a href="{{ route('products.show', $item->slug) }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:shadow-lg">
                    <div class="h-32 overflow-hidden bg-slate-100">
                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="h-full w-full object-cover">
                    </div>
                    <div class="p-3">
                        <p class="text-xs text-brand-700">{{ $item->shop->name }}</p>
                        <p class="line-clamp-2 text-sm font-semibold">{{ $item->name }}</p>
                        <p class="mt-1 text-sm font-bold">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif
@endsection
