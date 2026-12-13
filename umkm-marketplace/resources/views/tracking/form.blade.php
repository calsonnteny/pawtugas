@extends('layouts.app')
@section('title', 'Lacak Pesanan')

@section('content')
<div class="mx-auto max-w-md">
    <h1 class="text-2xl font-bold">Lacak pesanan</h1>
    <p class="mt-1 text-sm text-slate-500">Masukkan nomor resi dari pesanan Anda.</p>

    <form method="GET" action="{{ route('tracking.show') }}" class="mt-5 space-y-3 rounded-2xl border border-slate-200 bg-white p-5">
        <div>
            <label for="resi" class="block text-sm font-medium">Nomor resi</label>
            <input id="resi" type="text" name="resi" placeholder="Contoh: RESI-SHIP-002" required
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2.5 font-semibold text-white">Lacak</button>
    </form>
</div>
@endsection
