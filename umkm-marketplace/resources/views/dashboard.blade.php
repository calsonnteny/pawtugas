@extends('layouts.app')
@section('title', 'Dashboard Pembeli')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold">Halo, {{ auth()->user()->name }}</h1>
        <p class="text-sm text-slate-500">Ringkasan pesanan dan aktivitas belanja Anda.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('catalog.index') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white">Belanja</a>
        <a href="{{ route('cart.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold">Keranjang</a>
    </div>
</div>

@php
    $orders = auth()->user()->orders()->with('shop')->get();
    $pending = $orders->where('status', 'pending')->count();
    $paid = $orders->whereIn('status', ['processing', 'shipped', 'completed'])->count();
@endphp

<div class="mt-5 grid gap-4 sm:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Total pesanan</p>
        <p class="mt-1 text-2xl font-bold">{{ $orders->count() }}</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Menunggu pembayaran</p>
        <p class="mt-1 text-2xl font-bold">{{ $pending }}</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Pembayaran lunas</p>
        <p class="mt-1 text-2xl font-bold">{{ $paid }}</p>
    </div>
</div>

<section class="mt-8">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold">Pesanan terakhir</h2>
        <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-brand-700">Semua pesanan</a>
    </div>

    @if ($orders->isEmpty())
        <div class="mt-3 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
            Belum ada pesanan. <a href="{{ route('catalog.index') }}" class="font-semibold text-brand-700">Mulai berbelanja</a>.
        </div>
    @else
        <div class="mt-3 divide-y divide-slate-100 overflow-hidden rounded-2xl border border-slate-200 bg-white">
            @foreach ($orders->take(5) as $order)
                <a href="{{ route('orders.show', $order) }}" class="block px-5 py-4 transition hover:bg-slate-50">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="font-semibold">{{ $order->code }}</p>
                            <p class="text-xs text-slate-500">{{ $order->shop->name }} &middot; {{ $order->created_at->format('d/m/Y') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            <x-badge status="{{ $order->status }}" />
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>
@endsection
