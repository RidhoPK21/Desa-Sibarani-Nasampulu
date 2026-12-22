<?php

use App\Enums\RoleName;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class)
    ->beforeEach(fn () => $this->seed(RolePermissionSeeder::class))
    ->in('Feature');

function actingAsRole(RoleName|string $role): User
{
    $user = User::factory()->create();
    $user->assignRole($role instanceof RoleName ? $role->value : $role);
    Sanctum::actingAs($user);

    return $user;
}

// user cms (guard web); fresh() agar atribut lengkap di strict mode
function cmsUser(RoleName $role, array $attrs = []): User
{
    $user = User::factory()->create($attrs);
    $user->assignRole($role->value);

    return $user->fresh();
}
