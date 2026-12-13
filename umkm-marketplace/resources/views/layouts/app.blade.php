<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UMKM Digital Marketplace')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 50: '#eff6ff', 100: '#dbeafe', 600: '#2563eb', 700: '#1d4ed8' },
                        mint: { 500: '#10b981', 600: '#059669' },
                    },
                },
            },
        };
    </script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <header class="sticky top-0 z-20 border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('catalog.index') }}" class="text-xl font-bold text-brand-700">
                UMKM <span class="text-mint-600">Kita</span>
            </a>

            @php($cartCount = auth()->user()?->cart?->itemCount() ?? 0)

            <nav class="flex flex-wrap items-center gap-1 text-sm sm:gap-2">
                <a href="{{ route('catalog.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Beranda</a>

                @auth
                    <a href="{{ route('cart.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">
                        Keranjang
                        @if ($cartCount > 0)
                            <span class="ml-1 rounded-full bg-brand-600 px-2 text-xs text-white">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Dashboard</a>
                        <a href="{{ route('admin.orders.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Pesanan</a>
                    @elseif (auth()->user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Dashboard</a>
                        <a href="{{ route('seller.products.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Produk</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Dashboard</a>
                        <a href="{{ route('orders.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Pesanan</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg px-3 py-2 text-red-700 hover:bg-red-50">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-brand-600 px-3 py-2 text-white hover:bg-brand-700">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    @if (session('success'))
        <div class="mx-auto mt-4 max-w-6xl px-4">
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="mx-auto mt-4 max-w-6xl px-4">
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold">Terdapat masalah:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="mx-auto max-w-6xl px-4 py-6">
        @yield('content')
    </main>

    <footer class="mt-10 border-t border-slate-200 bg-white py-6 text-center text-sm text-slate-500">
        &copy; {{ date('Y') }} UMKM Digital Marketplace &middot; Laravel dengan API ongkir &amp; pembayaran simulasi.
    </footer>
</body>
</html>
