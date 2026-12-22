<?php

namespace App\Providers;

use App\Enums\RoleName;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // di luar production: tangkap lazy loading (N+1), atribut tak dikenal, dan mass assignment diam-diam
        Model::shouldBeStrict(! $this->app->isProduction());

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // super-admin lolos semua permission tanpa perlu dipetakan satu per satu
        Gate::before(fn (User $user) => $user->hasRole(RoleName::SuperAdmin->value) ? true : null);

        Password::defaults(function () {
            $rule = Password::min(10)->letters()->mixedCase()->numbers()->symbols();

            return $this->app->isProduction() ? $rule->uncompromised() : $rule;
        });

        $this->configureRateLimiting();
    }

    private function configureRateLimiting(): void
    {
        $tooMany = fn (Request $request, array $headers) => $request->is('api/*') || $request->expectsJson()
            ? response()->json(ApiResponse::errorPayload('Terlalu banyak permintaan. Silakan coba lagi nanti.'), Response::HTTP_TOO_MANY_REQUESTS, $headers)
            : back()->withInput($request->only('login'))->withErrors(['login' => 'Terlalu banyak percobaan. Coba lagi dalam '.($headers['Retry-After'] ?? 60).' detik.']);

        // brute force login dibatasi per kombinasi akun+ip dan per ip
        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(5)->by('login:'.mb_strtolower((string) $request->input('login')).'|'.$request->ip())->response($tooMany),
            Limit::perMinute(20)->by('login-ip:'.$request->ip())->response($tooMany),
        ]);

        // form warga tanpa login: cegah spam/banjir kiriman
        RateLimiter::for('submission', fn (Request $request) => [
            Limit::perHour(5)->by('submit-h:'.$request->ip())->response($tooMany),
            Limit::perDay(20)->by('submit-d:'.$request->ip())->response($tooMany),
        ]);
        // pelacakan status: cegah tebak-tebakan nomor tiket
        RateLimiter::for('lacak', fn (Request $request) => Limit::perMinute(10)->by('lacak:'.$request->ip())->response($tooMany));

        RateLimiter::for('kunjungan', fn (Request $request) => Limit::perMinute(60)->by('kunjungan:'.$request->ip())->response($tooMany));
        RateLimiter::for('cari', fn (Request $request) => Limit::perMinute(30)->by('cari:'.$request->ip())->response($tooMany));

        RateLimiter::for('public', fn (Request $request) => Limit::perMinute(120)->by('public:'.$request->ip())->response($tooMany));

        RateLimiter::for('admin', fn (Request $request) => Limit::perMinute(180)
            ->by('admin:'.($request->user()?->getKey() ?? $request->ip()))->response($tooMany));
    }
}
