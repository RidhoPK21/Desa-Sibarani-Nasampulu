<?php

return [
    'nama' => env('DESA_NAMA', 'Desa Sibarani Nasampulu'),

    // ttl cache response endpoint publik (detik); 0 = nonaktif
    'public_cache_ttl' => (int) env('PUBLIC_CACHE_TTL', 600),

    'pagination' => [
        'default' => 15,
        'max_admin' => 100,
        'max_public' => 50,
    ],

    // swagger ui & json dimatikan di production kecuali diaktifkan eksplisit
    'swagger_enabled' => (bool) env('SWAGGER_ENABLED', env('APP_ENV') !== 'production'),

    // batas token aktif per user; token tertua dicabut saat login melebihi batas
    'max_tokens_per_user' => (int) env('MAX_TOKENS_PER_USER', 5),

    // titik tengah default peta desa (pemilih koordinat cms & peta publik)
    'peta' => [
        'lat' => (float) env('DESA_PETA_LAT', 2.3628),
        'lng' => (float) env('DESA_PETA_LNG', 99.1655),
        'zoom' => (int) env('DESA_PETA_ZOOM', 15),
    ],

    'upload' => [
        'image_max_kb' => 4096,
        'image_max_dimension' => 4000,
        'document_max_kb' => 10240,
        'document_mimes' => ['pdf', 'doc', 'docx', 'xls', 'xlsx'],
    ],
];
