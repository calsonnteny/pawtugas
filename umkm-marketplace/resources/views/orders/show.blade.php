@extends('layouts.app')
@section('title', 'Detail Pesanan '.$order->code)

@section('content')
<div class="flex flex-wrap items-start justify-between gap-3">
    <div>
        <a href="{{ route('orders.index') }}" class="text-sm text-brand-700 hover:underline">&larr; Semua pesanan</a>
        <h1 class="mt-1 text-2xl font-bold">{{ $order->code }}</h1>
        <p class="text-sm text-slate-500">Dibuat {{ $order->created_at->format('d/m/Y H:i') }} &middot; Toko {{ $order->shop->name }}</p>
    </div>
    <div class="flex gap-2">
        <x-badge status="{{ $order->status }}" />
        <x-badge status="{{ $order->payment_status }}" type="payment" />
    </div>
</div>

<div class="mt-5 grid gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold">Detail barang</h2>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Produk</th>
                        <th class="px-5 py-3">Harga</th>
                        <th class="px-5 py-3">Qty</th>
                        <th class="px-5 py-3">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr class="border-t border-slate-100">
                            <td class="px-5 py-3">{{ $item->product_name }}</td>
                            <td class="px-5 py-3">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">{{ $item->quantity }}</td>
                            <td class="px-5 py-3 font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="font-bold">Ringkasan pembayaran</h2>
            <div class="mt-3 space-y-1 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Ongkir ({{ $order->carrier }} {{ $order->service }})</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                <div class="flex justify-between border-t border-slate-200 pt-2 font-bold"><span>Total</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
            </div>
        </div>

        @if ($isOwner && $order->status === 'pending')
            <div class="mt-4 rounded-2xl border border-brand-200 bg-brand-50 p-5">
                <h2 class="font-bold text-brand-900">Selesaikan pembayaran</h2>
                <p class="mt-1 text-sm text-brand-800">Pembayaran menggunakan sandbox simulasi. Total: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>.</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('orders.pay', $order) }}">
                        @csrf
                        <button type="submit" name="gagal" value="0" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white">Bayar dengan sandbox</button>
                    </form>
                    <form method="POST" action="{{ route('orders.pay', $order) }}">
                        @csrf
                        <button type="submit" name="gagal" value="1" class="rounded-lg border border-red-300 bg-white px-4 py-2 text-sm font-semibold text-red-700">Simulasikan gagal</button>
                    </form>
                </div>
            </div>
        @endif

        @if ($isOwner && $order->status === 'pending')
            <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-3">
                @csrf
                <button type="submit" class="text-sm text-red-700 hover:underline" onclick="return confirm('Batalkan pesanan ini?')">Batalkan pesanan</button>
            </form>
        @endif

        @if ($isSeller && $order->status === 'processing')
            <form method="POST" action="{{ route('seller.orders.ship', $order) }}" class="mt-4 space-y-3 rounded-2xl border border-purple-200 bg-purple-50 p-5">
                @csrf
                <h2 class="font-bold text-purple-900">Tandai pesanan terkirim</h2>
                <div class="grid gap-3 sm:grid-cols-3">
                    <div>
                        <label class="block text-sm font-medium">Kurir</label>
                        <input type="text" name="carrier" required placeholder="J&T / Simulasi" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Layanan</label>
                        <input type="text" name="service" required placeholder="Reguler / Express" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Resi (opsional)</label>
                        <input type="text" name="tracking_number" placeholder="Kosongkan untuk membuat resi" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                </div>
                <button type="submit" class="rounded-lg bg-purple-700 px-4 py-2 text-sm font-semibold text-white">Kirim pesanan</button>
            </form>
        @endif

        @if ($isOwner && $order->status === 'shipped')
            <form method="POST" action="{{ route('orders.complete', $order) }}" class="mt-3">
                @csrf
                <button type="submit" class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white">Tandai pesanan selesai</button>
            </form>
        @endif
    </div>

    <div class="space-y-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="font-bold">Alamat pengiriman</h2>
            <p class="mt-2 text-sm text-slate-600">{{ $order->recipient_name }}<br>{{ $order->address }}<br>{{ $order->city }} {{ $order->postal_code }}<br>{{ $order->phone }}</p>
            @if ($order->notes)
                <p class="mt-2 text-sm text-slate-500">Catatan: {{ $order->notes }}</p>
            @endif
        </div>

        @if ($order->tracking_number)
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="font-bold">Tracking</h2>
                <p class="mt-1 text-sm text-slate-600">Resi: <strong>{{ $order->tracking_number }}</strong></p>
                <p class="text-sm text-slate-600">{{ $order->carrier }} {{ $order->service }}</p>
                @if ($deliveryEstimate)
                    <p class="text-sm text-slate-600">Estimasi tiba: {{ $deliveryEstimate }}</p>
                @endif
                <a href="{{ route('tracking.show', ['resi' => $order->tracking_number]) }}" class="mt-2 inline-block text-sm font-semibold text-brand-700 hover:underline">Lacak dari halaman publik</a>
            </div>
        @endif

        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="font-bold">Riwayat status</h2>
            <ol class="mt-3 space-y-3">
                @foreach ($events as $event)
                    <li class="flex gap-3">
                        <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-brand-600"></span>
                        <div>
                            <p class="text-sm font-semibold">{{ $event['status'] }}</p>
                            <p class="text-xs text-slate-500">{{ $event['description'] }}</p>
                            <p class="text-xs text-slate-400">{{ $event['at']->format('d/m/Y H:i') }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</div>
@endsection
