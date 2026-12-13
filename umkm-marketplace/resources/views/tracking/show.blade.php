@extends('layouts.app')
@section('title', 'Lacak '.$order->code)

@section('content')
<div class="mx-auto max-w-3xl">
    <a href="{{ route('tracking.show') }}" class="text-sm text-brand-700 hover:underline">&larr; Lacak pesanan lain</a>
    <h1 class="mt-1 text-2xl font-bold">Status pengiriman</h1>
    <p class="text-sm text-slate-500">{{ $order->code }} &middot; {{ $order->shop->name }}</p>

    <div class="mt-5 rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="font-semibold">{{ $order->carrier }} {{ $order->service }}</p>
            <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-800">{{ $order->tracking_number }}</span>
        </div>

        @if ($deliveryEstimate)
            <p class="mt-2 text-sm text-slate-600">Estimasi tiba: <strong>{{ $deliveryEstimate }}</strong></p>
        @endif

        <ol class="mt-5 space-y-3">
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

    <div class="mt-4 grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="font-bold">Alamat</h2>
            <p class="mt-2 text-sm text-slate-600">{{ $order->recipient_name }}<br>{{ $order->address }}<br>{{ $order->city }} {{ $order->postal_code }}<br>{{ $order->phone }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="font-bold">Barang</h2>
            <ul class="mt-2 space-y-1 text-sm">
                @foreach ($order->items as $item)
                    <li class="flex justify-between gap-3">
                        <span>{{ $item->product_name }} &times; {{ $item->quantity }}</span>
                        <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
            <p class="mt-3 border-t border-slate-200 pt-2 font-bold">Total: Rp {{ number_format($order->total, 0, ',', '.') }}</p>
        </div>
    </div>
</div>
@endsection
