<?php

namespace App\Services\User;

use App\Enums\RoleName;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

// aturan anti-eskalasi: hanya super-admin yang boleh menyentuh akun/role super-admin,
// user tidak bisa mengubah role/status/menghapus dirinya sendiri, dan super-admin aktif terakhir tidak bisa hilang
class UserService
{
    /** @param array{search: ?string, role: ?string, is_active: ?bool} $filters */
    public function list(array $filters, int $perPage): LengthAwarePaginator
    {
        return User::query()
            ->with('roles:id,name')
            ->when($filters['search'], fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")
                ->orWhere('username', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")))
            ->when($filters['role'], fn ($q, $r) => $q->role($r))
            ->when($filters['is_active'] !== null, fn ($q) => $q->where('is_active', $filters['is_active']))
            ->orderBy('name')
            ->paginate($perPage);
    }

    /** @param array<string, mixed> $data */
    public function create(array $data, User $actor): User
    {
        $this->guardRoleAssignment($actor, $data['roles']);

        return DB::transaction(function () use ($data) {
            $user = new User([
                'name' => cleanText($data['name']),
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);
            $user->is_active = $data['is_active'] ?? true;
            $user->save();
            $user->syncRoles($data['roles']);

            return $user->load('roles:id,name');
        });
    }

    /** @param array<string, mixed> $data */
    public function update(User $user, array $data, User $actor): User
    {
        $this->guardTarget($user, $actor);
        $isSelf = $user->is($actor);

        if ($isSelf && (isset($data['roles']) || (array_key_exists('is_active', $data) && ! $data['is_active']))) {
            throw new AccessDeniedHttpException('Anda tidak dapat mengubah role atau menonaktifkan akun sendiri.');
        }
        if (isset($data['roles'])) {
            $this->guardRoleAssignment($actor, $data['roles']);
        }

        return DB::transaction(function () use ($user, $data) {
            $user->fill(array_filter([
                'name' => isset($data['name']) ? cleanText($data['name']) : null,
                'email' => $data['email'] ?? null,
                'password' => $data['password'] ?? null,
            ], fn ($v) => $v !== null));

            if (array_key_exists('is_active', $data)) {
                $user->is_active = (bool) $data['is_active'];
            }

            $this->guardLastSuperAdmin($user, $data);
            $user->save();

            if (isset($data['roles'])) {
                $user->syncRoles($data['roles']);
            }

            // reset password atau nonaktif => semua sesi user tersebut dicabut
            if (isset($data['password']) || ! $user->is_active) {
                $user->tokens()->delete();
            }

            return $user->load('roles:id,name');
        });
    }

    public function delete(User $user, User $actor): void
    {
        $this->guardTarget($user, $actor);
        if ($user->is($actor)) {
            throw new AccessDeniedHttpException('Anda tidak dapat menghapus akun sendiri.');
        }

        DB::transaction(function () use ($user) {
            $this->guardLastSuperAdmin($user, ['is_active' => false]);
            $user->tokens()->delete();
            $user->delete();
        });
    }

    // akun super-admin hanya boleh diubah/dihapus oleh super-admin
    private function guardTarget(User $target, User $actor): void
    {
        if ($target->isSuperAdmin() && ! $actor->isSuperAdmin()) {
            throw new AccessDeniedHttpException('Anda tidak dapat mengelola akun Super Admin.');
        }
    }

    /** @param list<string> $roles */
    private function guardRoleAssignment(User $actor, array $roles): void
    {
        if ($actor->isSuperAdmin()) {
            return;
        }
        if (in_array(RoleName::SuperAdmin->value, $roles, true)) {
            throw new AccessDeniedHttpException('Hanya Super Admin yang dapat memberikan role Super Admin.');
        }
        // role yang diberikan tidak boleh memuat permission di luar milik aktor
        $granted = Permission::query()->whereHas('roles', fn ($q) => $q->whereIn('name', $roles))->pluck('name')->all();
        if (array_diff($granted, $actor->getAllPermissions()->pluck('name')->all()) !== []) {
            throw new AccessDeniedHttpException('Anda tidak dapat memberikan role dengan hak akses melebihi milik Anda.');
        }
    }

    // cegah sistem kehilangan semua super-admin aktif (terkunci dari pengelolaan akun & role)
    /** @param array<string, mixed> $data */
    private function guardLastSuperAdmin(User $user, array $data): void
    {
        if (! $user->isSuperAdmin()) {
            return;
        }
        $losingRole = isset($data['roles']) && ! in_array(RoleName::SuperAdmin->value, $data['roles'], true);
        $deactivating = array_key_exists('is_active', $data) && ! $data['is_active'];
        if (! $losingRole && ! $deactivating) {
            return;
        }

        $others = User::query()->role(RoleName::SuperAdmin->value)->active()->whereKeyNot($user->getKey())->lockForUpdate()->count();
        if ($others === 0) {
            throw new ConflictHttpException('Minimal harus ada satu Super Admin aktif.');
        }
    }
}
