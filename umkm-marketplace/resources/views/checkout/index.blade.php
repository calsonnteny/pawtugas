@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<h1 class="text-2xl font-bold">Checkout</h1>
<p class="mt-1 text-sm text-slate-500">Isi alamat penerima. Pesanan akan dipisahkan per toko dan ongkir dihitung tiap toko.</p>

<form method="POST" action="{{ route('checkout.store') }}" class="mt-5 grid gap-6 lg:grid-cols-3">
    @csrf
    <div class="space-y-4 lg:col-span-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="font-bold">Data penerima</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="recipient_name" class="block text-sm font-medium">Nama penerima</label>
                    <input id="recipient_name" type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium">Telepon</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div class="sm:col-span-2">
                    <label for="address" class="block text-sm font-medium">Alamat</label>
                    <textarea id="address" name="address" rows="3" required
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('address') }}</textarea>
                </div>
                <div>
                    <label for="city" class="block text-sm font-medium">Kota</label>
                    <input id="city" type="text" name="city" value="{{ old('city') }}" required
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label for="postal_code" class="block text-sm font-medium">Kode pos (opsional)</label>
                    <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code') }}"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div class="sm:col-span-2">
                    <label for="notes" class="block text-sm font-medium">Catatan untuk penjual (opsional)</label>
                    <textarea id="notes" name="notes" rows="2"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            Pembayaran dilakukan setelah pesanan dibuat lewat halaman pesanan (sandbox simulasi). Anda dapat membatalkan pesanan berstatus “Menunggu pembayaran”.
        </div>
    </div>

    <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold">Ringkasan pesanan</h2>
        <ul class="mt-3 space-y-3 text-sm">
            @foreach ($cart->items as $item)
                @if ($item->product)
                    <li class="flex gap-3">
                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="h-12 w-12 rounded-lg object-cover">
                        <div class="flex-1">
                            <p class="font-medium">{{ $item->product->name }}</p>
                            <p class="text-xs text-slate-500">{{ $item->product->shop->name }}</p>
                            <p class="text-xs text-slate-500">{{ $item->quantity }} &times; Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                        </div>
                        <span class="font-semibold">Rp {{ number_format($item->subtotal(), 0, ',', '.') }}</span>
                    </li>
                @endif
            @endforeach
        </ul>
        <div class="mt-4 space-y-1 border-t border-slate-200 pt-3 text-sm">
            <div class="flex justify-between"><span>Subtotal</span><span>Rp {{ number_format($cart->subtotal(), 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-slate-500"><span>Ongkir</span><span>Per toko</span></div>
            <div class="flex justify-between font-bold"><span>Total perkiraan</span><span>Rp {{ number_format($cart->subtotal(), 0, ',', '.') }} + ongkir</span></div>
        </div>
        <button type="submit" class="mt-4 w-full rounded-lg bg-brand-600 px-4 py-2.5 font-semibold text-white hover:bg-brand-700">Buat pesanan</button>
    </aside>
</form>
@endsection
