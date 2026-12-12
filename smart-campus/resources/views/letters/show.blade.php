@extends('layouts.app')
@section('title', 'Detail Pengajuan')
@section('content')
@php $u = auth()->user(); @endphp
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow">
    <a href="{{ route('letters.index') }}" class="text-sm text-indigo-600">← Kembali</a>
    <h1 class="text-xl font-bold my-2">{{ $letter->typeLabel() }}</h1>
    <dl class="grid grid-cols-3 gap-y-2 text-sm">
        <dt class="text-slate-500">Pemohon</dt><dd class="col-span-2">{{ $letter->user->name }} ({{ $letter->user->nim_nip }})</dd>
        <dt class="text-slate-500">Status</dt><dd class="col-span-2"><b>{{ $letter->statusLabel() }}</b></dd>
        <dt class="text-slate-500">Dosen</dt><dd class="col-span-2">{{ $letter->dosen?->name ?? '-' }}</dd>
        <dt class="text-slate-500">Keperluan</dt><dd class="col-span-2">{{ $letter->purpose }}</dd>
        <dt class="text-slate-500">No. Surat</dt><dd class="col-span-2">{{ $letter->reference_no ?? '-' }}</dd>
        <dt class="text-slate-500">Catatan</dt><dd class="col-span-2">{{ $letter->admin_note ?? '-' }}</dd>
        <dt class="text-slate-500">Biaya</dt>
        <dd class="col-span-2">
            {{ $letter->fee ? 'Rp '.number_format($letter->fee, 0, ',', '.') : 'Gratis' }}
            @if($letter->paid_at) — lunas ({{ $letter->payment_ref }}) @endif
        </dd>
    </dl>

    @if($u->isMahasiswa() && $letter->needsPayment())
        <form method="POST" action="{{ route('letters.pay', $letter) }}" class="mt-4">@csrf
            <button class="bg-green-600 text-white px-4 py-2 rounded">Bayar (Sandbox)</button>
        </form>
    @endif

    @if(!$u->isMahasiswa())
        <form method="POST" action="{{ route('letters.status', $letter) }}" class="mt-6 border-t pt-4 space-y-2">@csrf @method('PATCH')
            <select name="status" class="w-full border rounded p-2">
                <option value="diproses">Diproses</option>
                @if($u->isAdmin() || $letter->type === 'surat_rekomendasi')<option value="disetujui">Disetujui</option>@endif
                <option value="ditolak">Ditolak</option>
            </select>
            <textarea name="admin_note" rows="2" placeholder="Catatan untuk pemohon" class="w-full border rounded p-2">{{ $letter->admin_note }}</textarea>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Perbarui Status</button>
        </form>
    @endif
</div>
@endsection
