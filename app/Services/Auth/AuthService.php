<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthService
{
    // hash dummy agar waktu respon login sama saat user tidak ditemukan (cegah enumerasi akun via timing)
    private const DUMMY_HASH = '$2y$12$ufx78FujVJ2dq8q2OoFHj.0ZRF1Q/JDVWt5EPjyqfEXYgIQ21q00e';

    /** @return array{user: User, token: string, expires_at: ?Carbon} */
    public function login(string $login, string $password, ?string $deviceName, string $ip): array
    {
        $user = $this->attempt($login, $password, $ip);
        $expiresAt = config('sanctum.expiration') ? now()->addMinutes((int) config('sanctum.expiration')) : null;

        $token = DB::transaction(function () use ($user, $deviceName, $expiresAt) {
            $this->pruneTokens($user);

            return $user->createToken($deviceName ?: 'api', ['*'], $expiresAt)->plainTextToken;
        });

        return ['user' => $user, 'token' => $token, 'expires_at' => $expiresAt];
    }

    // verifikasi kredensial dipakai bersama login token (api) dan login sesi (cms)
    public function attempt(string $login, string $password, string $ip, string $channel = 'api'): User
    {
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::query()->where($field, mb_strtolower(trim($login)))->first();

        $valid = Hash::check($password, $user?->password ?? self::DUMMY_HASH);

        if (! $user || ! $valid) {
            Log::warning('Login gagal', ['login' => $login, 'ip' => $ip]);
            activity('auth')->withProperties(['login' => $login, 'ip' => $ip])->event('login_failed')->log('Percobaan login gagal');

            throw ValidationException::withMessages(['login' => ['Username/email atau password salah.']]);
        }

        if (! $user->is_active) {
            throw new HttpException(403, 'Akun Anda dinonaktifkan. Hubungi administrator.');
        }

        if (Hash::needsRehash($user->password)) {
            $user->forceFill(['password' => $password]);
        }

        $user->forceFill(['last_login_at' => now(), 'last_login_ip' => $ip])->saveQuietly();
        activity('auth')->causedBy($user)->performedOn($user)->withProperties(['ip' => $ip, 'channel' => $channel])->event('login')->log('Login berhasil');

        return $user;
    }

    public function logout(User $user, bool $allDevices = false): void
    {
        $allDevices ? $user->tokens()->delete() : $user->currentAccessToken()?->delete();
        activity('auth')->causedBy($user)->performedOn($user)->event('logout')->log($allDevices ? 'Logout semua perangkat' : 'Logout');
    }

    // ganti password mencabut semua token lain supaya sesi yang mungkin bocor ikut mati
    public function changePassword(User $user, string $password): void
    {
        DB::transaction(function () use ($user, $password) {
            $user->forceFill(['password' => $password])->save();
            $currentId = $user->currentAccessToken()?->getKey();
            $user->tokens()->when($currentId, fn ($q) => $q->whereKeyNot($currentId))->delete();
        });
    }

    // hapus token kedaluwarsa dan sisakan (max-1) token terbaru sebelum membuat token baru
    private function pruneTokens(User $user): void
    {
        $user->tokens()->where('expires_at', '<', now())->delete();

        $keep = max(0, (int) config('desa.max_tokens_per_user', 5) - 1);
        $staleIds = $user->tokens()->latest('id')->skip($keep)->take(PHP_INT_MAX)->pluck('id');
        if ($staleIds->isNotEmpty()) {
            $user->tokens()->whereIn('id', $staleIds)->delete();
        }
    }
}
