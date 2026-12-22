<?php

use App\Http\Middleware\EnsureCmsUserIsActive;
use App\Http\Middleware\EnsureSwaggerEnabled;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\ForceJsonResponse;
use App\Http\Middleware\SecurityHeaders;
use App\Support\ErrorReporter;
use App\Traits\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Exceptions\UnauthorizedException as PermissionDenied;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // ip asli klien hanya dipercaya dari proxy yang terdaftar (nginx/load balancer), cegah spoof X-Forwarded-For
        $middleware->trustProxies(at: env('TRUSTED_PROXIES') ? explode(',', env('TRUSTED_PROXIES')) : null);

        $middleware->append(SecurityHeaders::class);
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('cms.dashboard'));
        $middleware->prependToGroup('api', ForceJsonResponse::class);

        $middleware->alias([
            'active' => EnsureUserIsActive::class,
            'cms.active' => EnsureCmsUserIsActive::class,
            'swagger.enabled' => EnsureSwaggerEnabled::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        // cek permission sebelum route model binding agar user tanpa akses tidak bisa menebak id yang ada (403 bukan 404)
        foreach ([EnsureUserIsActive::class, EnsureCmsUserIsActive::class, PermissionMiddleware::class] as $mw) {
            $middleware->prependToPriorityList(SubstituteBindings::class, $mw);
        }
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReport([PermissionDenied::class]);

        // cms: penolakan akses/konflik dari service ditampilkan sebagai notifikasi, bukan halaman error
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('cms', 'cms/*')) {
                return null;
            }
            $denied = $e instanceof AuthorizationException || $e instanceof PermissionDenied;
            if (! $denied && ! ($e instanceof HttpExceptionInterface && in_array($e->getStatusCode(), [403, 409], true))) {
                return null;
            }
            $message = $denied || $e->getMessage() === '' ? 'Anda tidak memiliki akses untuk tindakan ini.' : $e->getMessage();
            if ($request->isMethod('GET')) {
                return $request->is('cms') ? null : redirect()->route('cms.dashboard')->with('error', $message);
            }

            return back()->withInput()->with('error', $message);
        });

        // semua error di /api dibungkus format ApiResponse; pesan asli exception tidak pernah dikirim ke klien
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            $json = fn (string $message, int $status, mixed $errors = null, ?string $errorId = null, array $headers = []) => response()->json(ApiResponse::errorPayload($message, $errors, $errorId), $status, $headers);

            return match (true) {
                $e instanceof HttpResponseException => $e->getResponse(),
                $e instanceof ValidationException => $json('Data yang dikirim tidak valid.', Response::HTTP_UNPROCESSABLE_ENTITY, $e->errors()),
                $e instanceof AuthenticationException => $json('Sesi tidak valid atau sudah berakhir. Silakan login kembali.', Response::HTTP_UNAUTHORIZED),
                $e instanceof AuthorizationException, $e instanceof PermissionDenied => $json('Anda tidak memiliki akses untuk tindakan ini.', Response::HTTP_FORBIDDEN),
                $e instanceof ModelNotFoundException => $json('Data tidak ditemukan.', Response::HTTP_NOT_FOUND),
                $e instanceof ThrottleRequestsException => $json('Terlalu banyak permintaan. Silakan coba lagi nanti.', Response::HTTP_TOO_MANY_REQUESTS, null, null, $e->getHeaders()),
                $e instanceof HttpExceptionInterface && $e->getStatusCode() < 500 => $json(
                    match ($e->getStatusCode()) {
                        404 => 'Endpoint atau data tidak ditemukan.',
                        405 => 'Metode HTTP tidak diizinkan untuk endpoint ini.',
                        403 => 'Anda tidak memiliki akses untuk tindakan ini.',
                        default => $e->getMessage() ?: 'Permintaan tidak dapat diproses.',
                    },
                    $e->getStatusCode(), null, null, $e->getHeaders()
                ),
                default => $json(
                    config('app.debug') ? $e->getMessage() : 'Terjadi kesalahan pada server, silakan coba lagi.',
                    Response::HTTP_INTERNAL_SERVER_ERROR,
                    null,
                    ErrorReporter::record($e, $request)
                ),
            };
        });
    })->create();
