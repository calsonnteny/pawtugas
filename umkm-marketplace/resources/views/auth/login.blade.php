@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="mx-auto max-w-md">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold">Masuk</h1>
        <p class="mt-1 text-sm text-slate-500">Akses UMKM Digital Marketplace dengan akun Anda.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-brand-600 focus:outline-none focus:ring-1 focus:ring-brand-600">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium">Password</label>
                <input id="password" type="password" name="password" required
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-brand-600 focus:outline-none focus:ring-1 focus:ring-brand-600">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                Ingat saya
            </label>
            <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2.5 font-semibold text-white hover:bg-brand-700">Masuk</button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-500">
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-brand-700">Daftar</a>
        </p>
    </div>

    <div class="mt-4 rounded-xl bg-slate-100 p-4 text-xs text-slate-600">
        <p class="font-semibold text-slate-700">Akun demo (password: <code>password</code>)</p>
        <ul class="mt-1 space-y-0.5">
            <li>admin@umkm.test &mdash; admin</li>
            <li>budi@umkm.test &mdash; penjual (Kopi Nusantara)</li>
            <li>selena@umkm.test &mdash; penjual (Batik Karya)</li>
            <li>dani@umkm.test &mdash; pembeli</li>
        </ul>
    </div>
</div>
@endsection
