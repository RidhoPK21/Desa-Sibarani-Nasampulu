<?php

use App\Enums\RoleName;
use App\Models\User;

function makeAdmin(): User
{
    $user = User::factory()->create(['username' => 'admin.test', 'email' => 'admin@test.id', 'password' => 'Rahasia#2026']);
    $user->assignRole(RoleName::Admin->value);

    return $user;
}

function loginAs(string $login, string $password)
{
    return test()->postJson('/api/v1/auth/login', ['login' => $login, 'password' => $password]);
}

it('login menghasilkan token yang bisa dipakai', function () {
    makeAdmin();

    $token = loginAs('admin.test', 'Rahasia#2026')->assertOk()->json('data.token');
    loginAs('admin@test.id', 'Rahasia#2026')->assertOk();

    expect($token)->toContain('desa_');
    $this->withToken($token)->getJson('/api/v1/auth/me')->assertOk()->assertJsonPath('data.username', 'admin.test');
});

it('pesan login gagal sama untuk user ada maupun tidak', function () {
    makeAdmin();

    $a = loginAs('admin.test', 'salah')->assertUnprocessable();
    $b = loginAs('tidakada', 'salah')->assertUnprocessable();
    expect($a->json('errors'))->toBe($b->json('errors'));
});

it('login dibatasi rate limit', function () {
    makeAdmin();
    foreach (range(1, 5) as $_) {
        loginAs('admin.test', 'salah');
    }

    loginAs('admin.test', 'Rahasia#2026')->assertStatus(429)->assertJsonPath('success', false);
});

it('akun nonaktif ditolak', function () {
    $user = makeAdmin();
    $token = $user->createToken('t')->plainTextToken;
    $user->forceFill(['is_active' => false])->save();

    loginAs('admin.test', 'Rahasia#2026')->assertForbidden();
    $this->withToken($token)->getJson('/api/v1/auth/me')->assertForbidden();
});

it('token kedaluwarsa ditolak', function () {
    $token = makeAdmin()->createToken('t', ['*'], now()->subMinute())->plainTextToken;

    $this->withToken($token)->getJson('/api/v1/auth/me')->assertUnauthorized();
});

it('logout mencabut token', function () {
    $user = makeAdmin();
    $token = $user->createToken('t')->plainTextToken;

    $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();
    expect($user->tokens()->count())->toBe(0);
});

it('ganti password wajib password lama, kuat, dan mencabut token lain', function () {
    $user = makeAdmin();
    $user->createToken('lain');
    $token = $user->createToken('ini')->plainTextToken;
    $baru = 'BaruLebih#Aman2027';

    $this->withToken($token)->putJson('/api/v1/auth/password', ['current_password' => 'keliru', 'password' => $baru, 'password_confirmation' => $baru])
        ->assertJsonValidationErrors('current_password');
    $this->withToken($token)->putJson('/api/v1/auth/password', ['current_password' => 'Rahasia#2026', 'password' => 'lemah', 'password_confirmation' => 'lemah'])
        ->assertJsonValidationErrors('password');
    $this->withToken($token)->putJson('/api/v1/auth/password', ['current_password' => 'Rahasia#2026', 'password' => $baru, 'password_confirmation' => $baru])
        ->assertOk();

    expect($user->tokens()->count())->toBe(1);
});

it('jumlah token per user dibatasi', function () {
    config(['desa.max_tokens_per_user' => 2]);
    $user = makeAdmin();
    foreach (range(1, 4) as $_) {
        $user->tokens()->update(['created_at' => now()->subMinute()]);
        loginAs('admin.test', 'Rahasia#2026')->assertOk();
    }

    expect($user->tokens()->count())->toBe(2);
});
