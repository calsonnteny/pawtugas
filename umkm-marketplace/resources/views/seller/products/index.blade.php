@extends('layouts.app')
@section('title', 'Produk Saya')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold">Produk saya</h1>
        <p class="text-sm text-slate-500">{{ $shop->name }}</p>
    </div>
    <a href="{{ route('seller.products.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white">Tambah produk</a>
</div>

@if ($products->isEmpty())
    <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
        <p class="font-semibold">Belum ada produk</p>
        <p class="mt-1 text-sm text-slate-500">Tambahkan produk pertama Anda.</p>
        <a href="{{ route('seller.products.create') }}" class="mt-4 inline-block rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white">Tambah produk</a>
    </div>
@else
    <div class="mt-4 overflow-x-auto rounded-2xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-12 w-12 rounded-lg object-cover">
                                <div>
                                    <a href="{{ route('products.show', $product->slug) }}" class="font-semibold hover:text-brand-700">{{ $product->name }}</a>
                                    <p class="text-xs text-slate-500">{{ $product->description ? \Illuminate\Support\Str::limit($product->description, 60) : 'Tanpa deskripsi' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $product->category?->name ?? '-' }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="font-semibold {{ $product->stock <= 5 ? 'text-red-600' : '' }}">{{ $product->stock }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600' }} px-2 py-1 text-xs">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('seller.products.edit', $product) }}" class="rounded-lg bg-slate-100 px-3 py-1 text-xs font-semibold">Edit</a>
                                <form method="POST" action="{{ route('seller.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
