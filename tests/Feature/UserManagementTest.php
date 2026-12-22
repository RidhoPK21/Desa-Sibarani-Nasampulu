<?php

use App\Enums\RoleName;
use App\Models\Role;
use App\Models\User;

function userPayload(array $o = []): array
{
    return $o + [
        'name' => 'TEST - Operator', 'username' => 'operator.baru', 'email' => 'op@test.id',
        'password' => 'Operator#Desa2026', 'password_confirmation' => 'Operator#Desa2026', 'roles' => ['operator'],
    ];
}

it('super admin membuat user, field liar diabaikan', function () {
    actingAsRole(RoleName::SuperAdmin);

    $this->postJson('/api/v1/admin/users', userPayload(['last_login_ip' => '1.1.1.1']))->assertCreated();

    $user = User::where('username', 'operator.baru')->first();
    expect($user->last_login_ip)->toBeNull()->and($user->hasRole('operator'))->toBeTrue();
});

it('username tidak bisa diubah', function () {
    actingAsRole(RoleName::SuperAdmin);
    $target = User::factory()->create();

    $this->putJson("/api/v1/admin/users/{$target->id}", ['username' => 'ganti'])->assertUnprocessable();
});

it('pengelola akun non super admin tidak bisa eskalasi', function () {
    Role::create(['name' => 'pengelola-akun', 'guard_name' => 'web'])
        ->syncPermissions(['users.view', 'users.create', 'users.update', 'users.delete']);
    actingAsRole('pengelola-akun');
    $super = User::factory()->create();
    $super->assignRole(RoleName::SuperAdmin->value);

    $this->postJson('/api/v1/admin/users', userPayload(['roles' => ['super-admin']]))->assertStatus(403);
    $this->postJson('/api/v1/admin/users', userPayload(['roles' => ['admin']]))->assertStatus(403);
    $this->putJson("/api/v1/admin/users/{$super->id}", ['name' => 'Diretas'])->assertForbidden();
    $this->deleteJson("/api/v1/admin/users/{$super->id}")->assertForbidden();
});

it('tidak bisa menonaktifkan atau menghapus diri sendiri', function () {
    $me = actingAsRole(RoleName::SuperAdmin);

    $this->putJson("/api/v1/admin/users/{$me->id}", ['is_active' => false])->assertForbidden();
    $this->deleteJson("/api/v1/admin/users/{$me->id}")->assertForbidden();
});

it('menonaktifkan user mencabut tokennya', function () {
    actingAsRole(RoleName::SuperAdmin);
    $target = User::factory()->create();
    $target->assignRole('operator');
    $target->createToken('x');

    $this->putJson("/api/v1/admin/users/{$target->id}", ['is_active' => false])->assertOk();
    expect($target->tokens()->count())->toBe(0);
});

it('role super-admin terkunci dan role bawaan tidak bisa dihapus', function () {
    actingAsRole(RoleName::SuperAdmin);

    $this->putJson('/api/v1/admin/roles/'.Role::findByName('super-admin', 'web')->id, ['permissions' => []])->assertForbidden();
    expect($this->deleteJson('/api/v1/admin/roles/'.Role::findByName('admin', 'web')->id)->status())->toBeIn([403, 409]);
});

it('role kustom hanya menerima permission valid', function () {
    actingAsRole(RoleName::SuperAdmin);

    $this->postJson('/api/v1/admin/roles', ['name' => 'redaktur', 'permissions' => ['berita.view', 'hack.all']])->assertUnprocessable();
    $this->postJson('/api/v1/admin/roles', ['name' => 'redaktur', 'permissions' => ['berita.view', 'berita.publish']])->assertCreated();
});
