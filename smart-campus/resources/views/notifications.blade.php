@extends('layouts.app')
@section('title', 'Notifikasi')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-3">
        <h1 class="text-xl font-bold">Notifikasi</h1>
        <form method="POST" action="{{ route('notifications.readAll') }}">@csrf<button class="text-sm text-indigo-600">Tandai semua dibaca</button></form>
    </div>
    @forelse($items as $n)
        <a href="{{ route('notifications.read', $n) }}" class="block bg-white rounded-xl shadow p-3 mb-2 {{ $n->read_at ? 'opacity-60' : 'border-l-4 border-indigo-500' }}">
            <b>{{ $n->title }}</b><div class="text-sm">{{ $n->message }}</div>
            <div class="text-xs text-slate-500">{{ $n->created_at->diffForHumans() }}</div>
        </a>
    @empty <p class="text-slate-500">Belum ada notifikasi.</p> @endforelse
    {{ $items->links() }}
</div>
@endsection
