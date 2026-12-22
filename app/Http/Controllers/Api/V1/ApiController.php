<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;

// semua controller api v1 extend ke sini; error tak terduga ditangani terpusat di bootstrap/app.php
abstract class ApiController extends Controller
{
    use ApiResponse;
}
