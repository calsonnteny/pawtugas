@extends('layouts.app')
@section('title', 'Pengajuan')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">Pengajuan Surat</h1>
    @if(auth()->user()->isMahasiswa())<a href="{{ route('letters.create') }}" class="bg-indigo-600 text-white px-3 py-2 rounded">+ Ajukan Baru</a>@endif
</div>
<form method="GET" class="bg-white p-3 rounded-xl shadow mb-4 grid gap-2 md:grid-cols-4">
    <input name="q" value="{{ request('q') }}" placeholder="Cari nama/NIM/no. surat/keperluan" class="border rounded p-2">
    <select name="type" class="border rounded p-2">
        <option value="">Semua jenis</option>
        @foreach(\App\Models\LetterRequest::TYPES as $k => $v)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option>@endforeach
    </select>
    <select name="status" class="border rounded p-2">
        <option value="">Semua status</option>
        @foreach(\App\Models\LetterRequest::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach
    </select>
    <button class="bg-slate-700 text-white rounded p-2">Filter</button>
</form>
<div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left"><tr><th class="p-3">Pemohon</th><th>Jenis</th><th>Status</th><th>Biaya</th><th>Tanggal</th><th></th></tr></thead>
        <tbody>
        @forelse($letters as $l)
            <tr class="border-t">
                <td class="p-3">{{ $l->user->name }}<div class="text-xs text-slate-500">{{ $l->user->nim_nip }}</div></td>
                <td>{{ $l->typeLabel() }}</td>
                <td><span class="px-2 py-0.5 rounded bg-slate-200 text-xs">{{ $l->statusLabel() }}</span></td>
                <td>{{ $l->fee ? 'Rp '.number_format($l->fee, 0, ',', '.').($l->paid_at ? ' ✓' : '') : 'Gratis' }}</td>
                <td>{{ $l->created_at->format('d M Y') }}</td>
                <td><a class="text-indigo-600" href="{{ route('letters.show', $l) }}">Detail</a></td>
            </tr>
        @empty <tr><td colspan="6" class="p-4 text-center text-slate-500">Data tidak ditemukan.</td></tr> @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $letters->links() }}</div>
@endsection
