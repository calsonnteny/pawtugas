@extends('layouts.app')
@section('title', 'Ajukan Surat')
@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">
    <h1 class="text-xl font-bold mb-4">Ajukan Surat</h1>
    <form method="POST" action="{{ route('letters.store') }}" class="space-y-3">@csrf
        <select name="type" id="type" class="w-full border rounded p-2" required>
            @foreach(\App\Models\LetterRequest::TYPES as $k => $v)
                <option value="{{ $k }}" @selected(old('type') === $k)>{{ $v }} — {{ config("campus.fees.$k") ? 'Rp '.number_format(config("campus.fees.$k"), 0, ',', '.') : 'Gratis' }}</option>
            @endforeach
        </select>
        <select name="dosen_id" id="dosen" class="w-full border rounded p-2">
            <option value="">-- Dosen (khusus surat rekomendasi) --</option>
            @foreach($dosens as $d)<option value="{{ $d->id }}" @selected(old('dosen_id') == $d->id)>{{ $d->name }}</option>@endforeach
        </select>
        <textarea name="purpose" rows="4" placeholder="Keperluan / keterangan" class="w-full border rounded p-2" required>{{ old('purpose') }}</textarea>
        <button class="w-full bg-indigo-600 text-white rounded p-2">Kirim Pengajuan</button>
    </form>
</div>
<script>
    const t = document.getElementById('type'), d = document.getElementById('dosen');
    const sync = () => d.style.display = t.value === 'surat_rekomendasi' ? '' : 'none';
    t.addEventListener('change', sync); sync();
</script>
@endsection
