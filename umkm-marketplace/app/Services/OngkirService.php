<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

/**
 * Kode pos ongkir: RajaOngkir (starter) dengan cache 30 menit dan fallback tarif simulasi.
 * Konfigurasi di config/ongkir.php. Tanpa API key atau jika API gagal, otomatis pakai simulasi.
 */
class OngkirService
{
    public function estimate(string $origin, string $destination, int $weight, string $courier = 'reguler'): array
    {
        $courier = $courier === 'express' ? 'express' : 'reguler';
        $cacheKey = "ongkir:{$origin}:{$destination}:{$weight}:{$courier}:".config('ongkir.provider');

        if (! config('ongkir.simulate') && config('ongkir.api_key')) {
            try {
                $rate = Cache::remember($cacheKey, config('ongkir.cache_minutes') * 60, fn () => $this->queryRajaOngkir($origin, $destination, $weight, $courier));

                if ($rate) {
                    return $rate;
                }
            } catch (\Throwable $e) {
                Log::warning('RajaOngkir request gagal, memakai simulasi: '.$e->getMessage());
            }
        }

        return $this->simulate($origin, $destination, $weight, $courier);
    }

    private function queryRajaOngkir(string $origin, string $destination, int $weight, string $courier): ?array
    {
        $response = Http::timeout(10)->retry(2, 200)->get('https://api.rajaongkir.com/starter/cost', [
            'key' => config('ongkir.api_key'),
            'query' => [
                'destination' => $destination,
                'origin' => $origin,
                'weight' => $weight,
                'price' => 0,
            ],
        ]);

        if (! $response->successful()) {
            return null;
        }

        $body = $response->json();

        if (($body['status'] ?? false) != 1) {
            return null;
        }

        $results = $body['rajaongkir']['results'] ?? [];

        if ($results === []) {
            return null;
        }

        $options = collect($results[0]['codes'] ?? [])->map(fn ($code) => [
            'carrier' => $results[0]['name'] ?? 'RajaOngkir',
            'service' => $code['code'] ?? 'Reguler',
            'cost' => (int) ($code['cost'][0]['value'] ?? 0),
            'etas' => $code['cost'][0]['etas'] ?? '-',
        ])->filter(fn ($o) => $o['cost'] > 0)->values();

        if ($options->isEmpty()) {
            return null;
        }

        $chosen = $courier === 'express'
            ? $options->first()
            : $options->sortBy('cost')->first();

        return [
            'carrier' => $chosen['carrier'],
            'service' => $chosen['service'],
            'cost' => $chosen['cost'],
            'etas' => $chosen['etas'],
            'source' => 'rajaongkir',
        ];
    }

    private function simulate(string $origin, string $destination, int $weight, string $courier): array
    {
        $base = 12000 + ($weight * 1200);
        $zone = abs(crc32($origin.'|'.$destination)) % 5;
        $cost = $base + ($zone * 4000);
        $cost = (int) (ceil($cost / 1000) * 1000);

        return [
            'carrier' => 'Simulasi',
            'service' => $courier === 'express' ? 'Express' : 'Reguler',
            'cost' => $cost,
            'etas' => $courier === 'express' ? '1-2 hari' : '2-4 hari',
            'source' => 'simulasi',
        ];
    }
}
