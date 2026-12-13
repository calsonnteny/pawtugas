@extends('layouts.app')
@section('title', 'Dashboard Penjual')

@section('content')
<h1 class="text-2xl font-bold">Dashboard toko</h1>
<p class="text-sm text-slate-500">{{ $shop->name }} &middot; {{ $shop->city }}</p>

<div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Produk</p>
        <p class="mt-1 text-2xl font-bold">{{ $productCount }}</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Omzet (lunas)</p>
        <p class="mt-1 text-2xl font-bold">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Stok rendah (&le; 5)</p>
        <p class="mt-1 text-2xl font-bold">{{ $lowStockCount }}</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Total pesanan</p>
        <p class="mt-1 text-2xl font-bold">{{ $ordersByStatus->sum() }}</p>
    </div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold">Pesanan per status</h2>
        @php($totalOrders = $ordersByStatus->sum() ?: 1)
        <div class="mt-4 space-y-3">
            @foreach (\App\Models\Order::STATUSES as $status => $label)
                @php($count = $ordersByStatus[$status] ?? 0)
                <div>
                    <div class="flex items-center justify-between text-sm">
                        <span>{{ $label }}</span>
                        <span class="font-semibold">{{ $count }}</span>
                    </div>
                    <div class="mt-1 h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-brand-600" style="width: {{ round($count / $totalOrders * 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold">Produk terlaris</h2>
        @if ($topProducts->isEmpty())
            <p class="mt-3 text-sm text-slate-500">Belum ada transaksi lunas.</p>
        @else
            <table class="mt-3 w-full text-left text-sm">
                <thead class="text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="py-2">Produk</th><th class="py-2">Qty</th><th class="py-2">Revenue</th></tr>
                </thead>
                <tbody>
                    @foreach ($topProducts as $item)
                        <tr class="border-t border-slate-100">
                            <td class="py-2">{{ $item->product_name }}</td>
                            <td class="py-2">{{ $item->qty }}</td>
                            <td class="py-2">Rp {{ number_format($item->revenue, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
            <h2 class="font-bold">Pesanan terakhir</h2>
            <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-brand-700">Lihat pesanan</a>
        </div>
        @if ($recentOrders->isEmpty())
            <p class="mt-3 text-sm text-slate-500">Belum ada pesanan.</p>
        @else
            <ul class="mt-3 divide-y divide-slate-100 text-sm">
                @foreach ($recentOrders as $order)
                    <li class="flex items-center justify-between gap-3 py-2">
                        <div>
                            <a href="{{ route('orders.show', $order) }}" class="font-semibold hover:text-brand-700">{{ $order->code }}</a>
                            <p class="text-xs text-slate-500">{{ $order->user->name }} &middot; {{ $order->created_at->format('d/m/Y') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            <x-badge status="{{ $order->status }}" />
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold">Peringatan stok</h2>
        @if ($lowStock->isEmpty())
            <p class="mt-3 text-sm text-slate-500">Semua stok aman (&gt; 5).</p>
        @else
            <ul class="mt-3 divide-y divide-slate-100 text-sm">
                @foreach ($lowStock as $product)
                    <li class="flex items-center justify-between py-2">
                        <a href="{{ route('seller.products.edit', $product) }}" class="hover:text-brand-700">{{ $product->name }}</a>
                        <span class="font-semibold {{ $product->stock === 0 ? 'text-red-600' : 'text-amber-600' }}">Stok {{ $product->stock }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
