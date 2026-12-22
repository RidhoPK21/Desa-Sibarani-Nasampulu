<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// dokumentasi api disembunyikan (404) di production kecuali SWAGGER_ENABLED=true
class EnsureSwaggerEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(config('desa.swagger_enabled'), Response::HTTP_NOT_FOUND);

        return $next($request);
    }
}
