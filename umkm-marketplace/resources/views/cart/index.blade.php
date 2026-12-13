@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
<h1 class="text-2xl font-bold">Keranjang belanja</h1>

@if ($items->isEmpty())
    <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
        <p class="font-semibold">Keranjang masih kosong</p>
        <p class="mt-1 text-sm text-slate-500">Temukan produk favorit di katalog.</p>
        <a href="{{ route('catalog.index') }}" class="mt-4 inline-block rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white">Lihat katalog</a>
    </div>
@else
    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white lg:col-span-2">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3">Subtotal</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        @if ($item->product)
                            <tr class="border-t border-slate-100">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="h-14 w-14 rounded-lg object-cover">
                                        <div>
                                            <a href="{{ route('products.show', $item->product->slug) }}" class="font-semibold hover:text-brand-700">{{ $item->product->name }}</a>
                                            <p class="text-xs text-slate-500">{{ $item->product->shop->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="0" max="{{ max(0, $item->product->stock) }}" class="w-16 rounded-lg border border-slate-300 px-2 py-1">
                                        <button type="submit" class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-semibold">Ub</button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 font-semibold">Rp {{ number_format($item->subtotal(), 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-red-600 hover:underline" onclick="return confirm('Hapus item ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="h-fit rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="font-bold">Ringkasan</h2>
            <div class="mt-3 flex justify-between text-sm">
                <span>Subtotal</span>
                <span class="font-semibold">Rp {{ number_format($cart->subtotal(), 0, ',', '.') }}</span>
            </div>
            <div class="mt-2 flex justify-between text-sm text-slate-500">
                <span>Ongkir</span>
                <span>Dihitung per toko saat checkout</span>
            </div>
            <div class="mt-3 border-t border-slate-200 pt-3 flex justify-between font-bold">
                <span>Total sebelum ongkir</span>
                <span>Rp {{ number_format($cart->subtotal(), 0, ',', '.') }}</span>
            </div>
            <a href="{{ route('checkout.index') }}" class="mt-4 block rounded-lg bg-brand-600 px-4 py-2.5 text-center font-semibold text-white hover:bg-brand-700">Lanjut ke checkout</a>
            <a href="{{ route('catalog.index') }}" class="mt-2 block rounded-lg px-4 py-2 text-center text-sm text-slate-600 hover:bg-slate-100">Lanjut belanja</a>
        </div>
    </div>
@endif
@endsection
