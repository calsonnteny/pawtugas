<?php
return [
    'weather_key'  => env('OPENWEATHER_API_KEY'),
    'weather_city' => env('CAMPUS_CITY', 'Surabaya'),
    'fees' => [
        'surat_aktif_kuliah' => 0,
        'surat_keterangan' => 5000,
        'surat_rekomendasi' => 10000,
        'legalisir' => 15000,
    ],
];
