<?php

use Illuminate\Support\Facades\Route;

// tampilan website (blade) menyusul; sementara root hanya memberi info api
Route::get('/', fn () => response()->json([
    'name' => config('desa.nama'),
    'api' => url('/api/v1'),
    'docs' => config('desa.swagger_enabled') ? url('/api/documentation') : null,
]));
