@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php $u = auth()->user(); $colors = ['total'=>'bg-indigo-600','diajukan'=>'bg-amber-500','diproses'=>'bg-sky-500','disetujui'=>'bg-green-600','ditolak'=>'bg-red-500']; @endphp
<h1 class="text-2xl font-bold mb-1">Halo, {{ $u->name }}</h1>
<p class="text-slate-500 mb-4">
    @if($u->isAdmin()) Ringkasan seluruh layanan kampus.
    @elseif($u->isDosen()) Pengajuan yang menunggu tinjauan Anda.
    @else Progres pengajuan surat Anda. @endif
</p>

<div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
    @foreach($stats as $k => $v)
        <div class="{{ $colors[$k] }} text-white rounded-xl p-4">
            <div class="text-3xl font-bold">{{ $v }}</div>
            <div class="text-sm capitalize">{{ $k === 'total' ? 'Total' : $k }}</div>
        </div>
    @endforeach
</div>

<div class="grid md:grid-cols-2 gap-4">
    <div class="bg-white rounded-xl shadow p-4">
        <h2 class="font-semibold mb-3">Per jenis layanan</h2>
        @php $max = max(1, $perType->max() ?? 1); @endphp
        @forelse($perType as $type => $c)
            <div class="mb-2 text-sm">
                <div class="flex justify-between"><span>{{ \App\Models\LetterRequest::TYPES[$type] ?? $type }}</span><span>{{ $c }}</span></div>
                <div class="h-2 bg-slate-200 rounded"><div class="h-2 bg-indigo-500 rounded" style="width: {{ $c / $max * 100 }}%"></div></div>
            </div>
        @empty <p class="text-sm text-slate-500">Belum ada data.</p> @endforelse
        @if($u->isAdmin())
            <hr class="my-3">
            <p class="text-sm">Pengguna: @foreach($extra['users'] as $role => $c)<span class="mr-3">{{ $role }}: <b>{{ $c }}</b></span>@endforeach</p>
            <p class="text-sm">Pendapatan layanan (sandbox): <b>Rp {{ number_format($extra['revenue'], 0, ',', '.') }}</b></p>
        @endif
    </div>
    <div class="bg-white rounded-xl shadow p-4">
        <div class="flex justify-between items-center mb-3">
            <h2 class="font-semibold">Pengajuan terbaru</h2>
            @if($u->isMahasiswa())<a href="{{ route('letters.create') }}" class="text-sm bg-indigo-600 text-white px-3 py-1 rounded">+ Ajukan</a>@endif
        </div>
        @forelse($latest as $l)
            <a href="{{ route('letters.show', $l) }}" class="block border-b py-2 hover:bg-slate-50 text-sm">
                <b>{{ $l->typeLabel() }}</b> — {{ $l->user->name }}
                <span class="float-right text-xs px-2 py-0.5 rounded bg-slate-200">{{ $l->statusLabel() }}</span>
            </a>
        @empty <p class="text-sm text-slate-500">Belum ada pengajuan.</p> @endforelse
    </div>
</div>
@endsection
