@extends('layouts.app')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<div class="mx-auto max-w-2xl">
    <h1 class="text-2xl font-bold">{{ $product->exists ? 'Edit produk' : 'Tambah produk' }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ $shop->name }}</p>

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="mt-5 space-y-4 rounded-2xl border border-slate-200 bg-white p-5">
        @csrf
        @if ($method === 'PUT')
            @method('PUT')
        @endif

        <div>
            <label for="name" class="block text-sm font-medium">Nama produk</label>
            <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>

        <div>
            <label for="category_id" class="block text-sm font-medium">Kategori</label>
            <select id="category_id" name="category_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                <option value="">-- Pilih kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium">Deskripsi</label>
            <textarea id="description" name="description" rows="4"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
            <div>
                <label for="price" class="block text-sm font-medium">Harga (Rp)</label>
                <input id="price" type="number" name="price" min="0" required value="{{ old('price', $product->price) }}"
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label for="stock" class="block text-sm font-medium">Stok</label>
                <input id="stock" type="number" name="stock" min="0" required value="{{ old('stock', $product->stock) }}"
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
        </div>

        <div>
            <label for="image" class="block text-sm font-medium">Foto produk</label>
            <input id="image" type="file" name="image" accept="image/*"
                class="mt-1 w-full text-sm">
            <p class="mt-1 text-xs text-slate-500">JPG, PNG, WEBP. Maksimal 2MB.</p>
            @if ($product->image_path)
                <div class="mt-3 flex items-center gap-3">
                    <img src="{{ $product->image_url }}" alt="Foto saat ini" class="h-20 w-20 rounded-lg object-cover">
                    <a href="{{ $product->image_url }}" target="_blank" class="text-sm font-semibold text-brand-700 hover:underline">Lihat foto sekarang</a>
                </div>
            @endif
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="rounded border-slate-300">
            Produk aktif (tampil di katalog)
        </label>

        <div class="flex flex-wrap gap-2">
            <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 font-semibold text-white">{{ $product->exists ? 'Simpan perubahan' : 'Tambah produk' }}</button>
            <a href="{{ route('seller.products.index') }}" class="rounded-lg px-4 py-2 text-sm text-slate-600 hover:bg-slate-100">Batal</a>
        </div>
    </form>
</div>
@endsection
