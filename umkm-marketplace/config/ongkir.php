<?php

return [
    // rajaongkir = API RajaOngkir Starter. Jika api_key kosong atau simpanan simulasi aktif,
    // otomatis memakai tarif simulasi.
    'provider' => env('ONGKIR_PROVIDER', 'rajaongkir'),
    'api_key' => env('RAJAONGKIR_API_KEY'),
    'simulate' => env('ONGKIR_SIMULATE', true),
    'cache_minutes' => env('ONGKIR_CACHE_MINUTES', 30),
];
