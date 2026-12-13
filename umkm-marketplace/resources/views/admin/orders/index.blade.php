@extends('layouts.app')
@section('title', 'Semua Pesanan')

@section('content')
<h1 class="text-2xl font-bold">Semua pesanan</h1>

<div class="mt-4 flex flex-wrap gap-2 text-sm">
    <a href="{{ route('admin.orders.index') }}" class="rounded-lg px-3 py-1.5 {{ !$status ? 'bg-brand-600 text-white' : 'bg-white text-slate-700 border border-slate-200' }}">Semua</a>
    @foreach (\App\Models\Order::STATUSES as $key => $label)
        <a href="{{ route('admin.orders.index', ['status' => $key]) }}" class="rounded-lg px-3 py-1.5 {{ $status === $key ? 'bg-brand-600 text-white' : 'bg-white text-slate-700 border border-slate-200' }}">{{ $label }}</a>
    @endforeach
</div>

@if ($orders->isEmpty())
    <div class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
        Tidak ada pesanan dengan filter ini.
    </div>
@else
    <div class="mt-4 overflow-x-auto rounded-2xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Pesanan</th>
                    <th class="px-4 py-3">Pembeli / Toko</th>
                    <th class="px-4 py-3">Item</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Perbarui</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3">
                            <a href="{{ route('orders.show', $order) }}" class="font-semibold hover:text-brand-700">{{ $order->code }}</a>
                            <p class="text-xs text-slate-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p>{{ $order->user->name }}</p>
                            <p class="text-xs text-slate-500">{{ $order->shop->name }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $order->items->sum('quantity') }}</td>
                        <td class="px-4 py-3 font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-4 py-3"><x-badge status="{{ $order->status }}" /></td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="flex items-center gap-1">
                                @csrf
                                @method('PUT')
                                <select name="status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    @foreach (\App\Models\Order::STATUSES as $key => $label)
                                        <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-semibold">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $orders->links() }}</div>
@endif
@endsection
