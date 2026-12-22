<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Permission;
use App\Models\Role;
use App\Support\PermissionRegistry;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

// idempoten: aman dijalankan ulang setiap deploy untuk menyinkronkan permission baru
class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (PermissionRegistry::all() as $perm) {
            Permission::query()->updateOrCreate(
                ['name' => $perm['name'], 'guard_name' => 'web'],
                ['group' => $perm['group'], 'description' => $perm['description']]
            );
        }

        foreach (RoleName::cases() as $roleName) {
            $role = Role::query()->firstOrCreate(['name' => $roleName->value, 'guard_name' => 'web'], ['description' => $roleName->label()]);
            // super-admin lolos lewat Gate::before, tidak perlu dipetakan
            if ($roleName !== RoleName::SuperAdmin) {
                $role->syncPermissions(PermissionRegistry::forRole($roleName));
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
