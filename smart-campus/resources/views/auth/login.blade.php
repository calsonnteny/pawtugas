@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-xl shadow">
    <h1 class="text-xl font-bold mb-4">Masuk Smart Campus</h1>
    <form method="POST" action="{{ route('login') }}" class="space-y-3">@csrf
        <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="w-full border rounded p-2" required>
        <input name="password" type="password" placeholder="Password" class="w-full border rounded p-2" required>
        <label class="text-sm"><input type="checkbox" name="remember"> Ingat saya</label>
        <button class="w-full bg-indigo-600 text-white rounded p-2">Masuk</button>
    </form>
    <p class="text-sm mt-3">Belum punya akun? <a class="text-indigo-600" href="{{ route('register') }}">Daftar mahasiswa</a></p>
    <p class="text-xs text-slate-500 mt-4">Demo: admin@campus.test / dosen@campus.test / mhs@campus.test — password: <code>password</code></p>
</div>
@endsection
