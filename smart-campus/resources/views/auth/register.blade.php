@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-xl shadow">
    <h1 class="text-xl font-bold mb-4">Daftar Mahasiswa</h1>
    <form method="POST" action="{{ route('register') }}" class="space-y-3">@csrf
        <input name="name" value="{{ old('name') }}" placeholder="Nama lengkap" class="w-full border rounded p-2" required>
        <input name="nim_nip" value="{{ old('nim_nip') }}" placeholder="NIM" class="w-full border rounded p-2" required>
        <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="w-full border rounded p-2" required>
        <input name="password" type="password" placeholder="Password (min 6)" class="w-full border rounded p-2" required>
        <input name="password_confirmation" type="password" placeholder="Ulangi password" class="w-full border rounded p-2" required>
        <button class="w-full bg-indigo-600 text-white rounded p-2">Daftar</button>
    </form>
</div>
@endsection
