<?php

namespace App\Http\Middleware;

use App\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// token milik akun yang sudah dinonaktifkan langsung dicabut & ditolak
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            $user->currentAccessToken()?->delete();

            return response()->json(ApiResponse::errorPayload('Akun Anda dinonaktifkan. Hubungi administrator.'), Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
