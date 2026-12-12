@inject('weather', 'App\Services\WeatherService')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Smart Campus Services')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
@auth
<nav class="bg-indigo-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-x-6 gap-y-2">
        <a href="{{ route('dashboard') }}" class="font-bold text-lg">🎓 Smart Campus</a>
        <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
        <a href="{{ route('letters.index') }}" class="hover:underline">Pengajuan</a>
        <div class="ml-auto flex flex-wrap items-center gap-4 text-sm">
            @if($w = $weather->current())
                <span title="Kelembapan {{ $w['humidity'] }}%">
                    @if($w['icon'])<img class="inline w-7" src="https://openweathermap.org/img/wn/{{ $w['icon'] }}.png" alt="">@endif
                    {{ $w['city'] }} {{ $w['temp'] }}°C, {{ $w['desc'] }}
                </span>
            @endif
            <a href="{{ route('notifications.index') }}" class="relative">🔔
                @if(($n = auth()->user()->unreadCount()) > 0)
                    <span class="absolute -top-2 -right-3 bg-red-500 text-xs rounded-full px-1.5">{{ $n }}</span>
                @endif
            </a>
            <span>{{ auth()->user()->name }} <em class="opacity-75">({{ auth()->user()->role }})</em></span>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="bg-indigo-900 hover:bg-indigo-800 px-3 py-1 rounded">Keluar</button>
            </form>
        </div>
    </div>
</nav>
@endauth
<main class="max-w-6xl mx-auto p-4">
    @if(session('ok'))<div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ $errors->first() }}</div>@endif
    @yield('content')
</main>
</body>
</html>
