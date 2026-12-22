<?php

use App\Enums\RoleName;

$fakeId = '0193f1b2-8c1d-7a3e-9f00-1b2c3d4e5f60';

it('endpoint admin menolak tanpa token', function (string $method, string $uri) {
    $this->json($method, $uri)->assertUnauthorized()->assertJsonPath('success', false);
})->with([
    ['GET', '/api/v1/admin/dashboard'],
    ['POST', '/api/v1/admin/berita'],
    ['PUT', '/api/v1/admin/profil-desa'],
    ['POST', '/api/v1/admin/apbdes'],
    ['POST', '/api/v1/admin/idm'],
    ['POST', '/api/v1/admin/dusun'],
    ['GET', '/api/v1/admin/users'],
]);

it('operator dibatasi', function (string $method, string $uri) {
    actingAsRole(RoleName::Operator);

    $this->json($method, $uri)->assertForbidden();
})->with([
    ['POST', '/api/v1/admin/apbdes'],
    ['POST', '/api/v1/admin/idm'],
    ['GET', '/api/v1/admin/users'],
    ['GET', '/api/v1/admin/roles'],
    ['GET', '/api/v1/admin/error-logs'],
    ['DELETE', "/api/v1/admin/berita/{$fakeId}"],
]);

it('admin desa tidak bisa kelola user dan role', function () {
    actingAsRole(RoleName::Admin);

    $this->getJson('/api/v1/admin/users')->assertForbidden();
    $this->getJson('/api/v1/admin/roles')->assertForbidden();
    $this->getJson('/api/v1/admin/dashboard')->assertOk();
});

it('super admin akses semua', function () {
    actingAsRole(RoleName::SuperAdmin);

    $this->getJson('/api/v1/admin/users')->assertOk();
    $this->getJson('/api/v1/admin/roles')->assertOk();
    $this->getJson('/api/v1/admin/error-logs')->assertOk();
});

it('404 json untuk route dan id tidak valid', function () use ($fakeId) {
    actingAsRole(RoleName::SuperAdmin);

    $this->getJson('/api/v1/tidak-ada')->assertNotFound()->assertJsonPath('success', false);
    $this->getJson('/api/v1/admin/berita/bukan-uuid')->assertNotFound();
    $this->getJson("/api/v1/admin/berita/{$fakeId}")->assertNotFound();
});

it('security header terpasang', function () {
    $this->getJson('/api/v1/public/profil')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY');
});
