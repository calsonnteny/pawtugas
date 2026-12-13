@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<h1 class="text-2xl font-bold">Pesanan saya</h1>

@if ($orders->isEmpty())
    <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
        <p class="font-semibold">Belum ada pesanan</p>
        <p class="mt-1 text-sm text-slate-500">Buat pesanan pertama dari katalog.</p>
        <a href="{{ route('catalog.index') }}" class="mt-4 inline-block rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white">Lihat katalog</a>
    </div>
@else
    <div class="mt-4 space-y-3">
        @foreach ($orders as $order)
            <a href="{{ route('orders.show', $order) }}" class="block rounded-2xl border border-slate-200 bg-white px-5 py-4 transition hover:shadow-md">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="font-semibold">{{ $order->code }}</p>
                        <p class="text-xs text-slate-500">{{ $order->shop->name }} &middot; {{ $order->created_at->format('d/m/Y H:i') }} &middot; {{ $order->items->sum('quantity') }} item</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        <x-badge status="{{ $order->status }}" />
                        <x-badge status="{{ $order->payment_status }}" type="payment" />
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endif
@endsection
