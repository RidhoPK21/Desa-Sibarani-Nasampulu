<?php

namespace App\Services\Role;

use App\Enums\RoleName;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\PermissionRegistry;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

// aturan role dipakai bersama oleh api dan cms supaya proteksi eskalasi tidak bisa dilewati dari salah satunya
class RoleService
{
    /** @return Collection<int, Role> */
    public function list(): Collection
    {
        return Role::query()->with('permissions:id,name')->withCount('users')->orderBy('id')->get();
    }

    /** @return list<array{group: string, label: string, permissions: list<array{name: string, description: ?string}>}> */
    public function permissionGroups(): array
    {
        $grouped = Permission::query()->orderBy('id')->get(['name', 'group', 'description'])->groupBy('group');

        return collect(PermissionRegistry::MODULES)->map(fn ($def, $group) => [
            'group' => $group,
            'label' => $def[0],
            'permissions' => ($grouped[$group] ?? collect())->map(fn ($p) => ['name' => $p->name, 'description' => $p->description])->values()->all(),
        ])->values()->all();
    }

    public function create(array $data, User $actor): Role
    {
        $this->guardGrantable($actor, $data['permissions'] ?? []);

        return DB::transaction(function () use ($data) {
            $role = Role::create(['name' => $data['name'], 'guard_name' => 'web', 'description' => cleanText($data['description'] ?? null)]);
            $role->syncPermissions($data['permissions'] ?? []);

            return $role;
        });
    }

    public function update(Role $role, array $data, User $actor): Role
    {
        if ($role->name === RoleName::SuperAdmin->value) {
            throw new AccessDeniedHttpException('Role Super Admin tidak dapat diubah.');
        }
        $this->guardGrantable($actor, $data['permissions'] ?? []);
        if ($this->isSystem($role) && isset($data['name']) && $data['name'] !== $role->name) {
            throw new ConflictHttpException('Nama role bawaan tidak dapat diganti.');
        }
        if (array_key_exists('description', $data)) {
            $data['description'] = cleanText($data['description']);
        }

        DB::transaction(function () use ($role, $data) {
            $role->fill(array_intersect_key($data, array_flip(['name', 'description'])));
            $role->save();
            if (isset($data['permissions'])) {
                $role->syncPermissions($data['permissions']);
            }
        });

        activity('roles')->performedOn($role)->causedBy($actor)->withProperties($data)->event('updated')->log('Role diperbarui');

        return $role;
    }

    public function delete(Role $role): void
    {
        if ($this->isSystem($role)) {
            throw new ConflictHttpException('Role bawaan tidak dapat dihapus.');
        }
        if ($role->users()->exists()) {
            throw new ConflictHttpException('Role masih dipakai oleh pengguna. Pindahkan pengguna ke role lain terlebih dahulu.');
        }

        $role->delete();
    }

    public function isSystem(Role $role): bool
    {
        return in_array($role->name, RoleName::values(), true);
    }

    /** @return list<string> */
    public function permissionNames(Role $role): array
    {
        return $role->name === RoleName::SuperAdmin->value ? PermissionRegistry::names() : $role->permissions->pluck('name')->values()->all();
    }

    // non-super-admin hanya boleh memberikan permission yang ia miliki sendiri (cegah eskalasi lewat role)
    /** @param list<string> $permissions */
    private function guardGrantable(User $actor, array $permissions): void
    {
        if ($actor->isSuperAdmin()) {
            return;
        }
        $missing = array_diff($permissions, $actor->getAllPermissions()->pluck('name')->all());
        if ($missing !== []) {
            throw new AccessDeniedHttpException('Anda tidak dapat memberikan permission yang tidak Anda miliki.');
        }
    }
}
