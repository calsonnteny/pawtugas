<?php
namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/** Integrasi API eksternal: OpenWeather (cache 30 menit, fallback null jika gagal). */
class WeatherService
{
    public function current(): ?array
    {
        $key = config('campus.weather_key');
        if (!$key) return null;
        $city = config('campus.weather_city');

        return Cache::remember("weather:$city", 1800, function () use ($key, $city) {
            try {
                $r = Http::timeout(5)->get('https://api.openweathermap.org/data/2.5/weather', [
                    'q' => $city, 'appid' => $key, 'units' => 'metric', 'lang' => 'id',
                ]);
                if (!$r->successful()) return null;
                $d = $r->json();
                return [
                    'city' => $d['name'] ?? $city,
                    'temp' => round($d['main']['temp'] ?? 0),
                    'humidity' => $d['main']['humidity'] ?? null,
                    'desc' => ucfirst($d['weather'][0]['description'] ?? '-'),
                    'icon' => $d['weather'][0]['icon'] ?? null,
                ];
            } catch (\Throwable $e) {
                return null;
            }
        });
    }
}
