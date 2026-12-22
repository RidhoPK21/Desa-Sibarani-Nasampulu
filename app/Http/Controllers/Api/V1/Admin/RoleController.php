<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\RoleName;
use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\RoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Support\PermissionRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

#[OA\Schema(
    schema: 'Role',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 2),
        new OA\Property(property: 'name', type: 'string', example: 'admin'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Admin Desa'),
        new OA\Property(property: 'is_system', description: 'Role bawaan, tidak bisa dihapus', type: 'boolean', example: true),
        new OA\Property(property: 'users_count', type: 'integer', example: 3),
        new OA\Property(property: 'permissions', type: 'array', items: new OA\Items(type: 'string'), example: ['berita.view', 'berita.create']),
    ]
)]
#[OA\Schema(
    schema: 'PermissionGroup',
    properties: [
        new OA\Property(property: 'group', type: 'string', example: 'berita'),
        new OA\Property(property: 'label', type: 'string', example: 'Berita'),
        new OA\Property(property: 'permissions', type: 'array', items: new OA\Items(type: 'object'), example: [['name' => 'berita.view', 'description' => 'View Berita']]),
    ]
)]
class RoleController extends ApiController
{
    #[OA\Get(path: '/api/v1/admin/roles', summary: 'Daftar role beserta permission', description: 'Permission: roles.view', security: [['bearerAuth' => []]], tags: ['Admin - Role & Permission'])]
    #[SuccessResponse(schema: 'Role', list: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function index(): JsonResponse
    {
        $roles = Role::query()->with('permissions:id,name')->withCount('users')->orderBy('id')->get();

        return $this->successResponse($roles->map(fn (Role $r) => $this->format($r)));
    }

    #[OA\Get(path: '/api/v1/admin/permissions', summary: 'Daftar permission dikelompokkan per modul', description: 'Permission: roles.view', security: [['bearerAuth' => []]], tags: ['Admin - Role & Permission'])]
    #[SuccessResponse(schema: 'PermissionGroup', list: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function permissions(): JsonResponse
    {
        $grouped = Permission::query()->orderBy('id')->get(['name', 'group', 'description'])->groupBy('group');

        $data = collect(PermissionRegistry::MODULES)->map(fn ($def, $group) => [
            'group' => $group,
            'label' => $def[0],
            'permissions' => ($grouped[$group] ?? collect())->map(fn ($p) => ['name' => $p->name, 'description' => $p->description])->values(),
        ])->values();

        return $this->successResponse($data);
    }

    #[OA\Post(path: '/api/v1/admin/roles', summary: 'Buat role kustom', description: 'Permission: roles.create', security: [['bearerAuth' => []]], tags: ['Admin - Role & Permission'])]
    #[RequestForm('RoleInput')]
    #[SuccessResponse(status: 201, schema: 'Role', message: 'Role berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(RoleRequest $request): JsonResponse
    {
        $this->guardGrantable($request->user(), $request->validated('permissions'));
        $role = DB::transaction(function () use ($request) {
            $role = Role::create(['name' => $request->validated('name'), 'guard_name' => 'web', 'description' => cleanText($request->validated('description'))]);
            $role->syncPermissions($request->validated('permissions'));

            return $role;
        });

        return $this->createdResponse($this->format($role->load('permissions:id,name')->loadCount('users')), 'Role berhasil dibuat');
    }

    #[OA\Get(path: '/api/v1/admin/roles/{id}', summary: 'Detail role', description: 'Permission: roles.view', security: [['bearerAuth' => []]], tags: ['Admin - Role & Permission'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 2)]
    #[SuccessResponse(schema: 'Role')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Role $role): JsonResponse
    {
        return $this->successResponse($this->format($role->load('permissions:id,name')->loadCount('users')));
    }

    #[OA\Put(path: '/api/v1/admin/roles/{id}', summary: 'Ubah role & permission-nya', description: 'Permission: roles.update. Role super-admin tidak bisa diubah; nama role bawaan tidak bisa diganti.', security: [['bearerAuth' => []]], tags: ['Admin - Role & Permission'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 3)]
    #[RequestForm('RoleInput')]
    #[SuccessResponse(schema: 'Role', message: 'Role berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(RoleRequest $request, Role $role): JsonResponse
    {
        if ($role->name === RoleName::SuperAdmin->value) {
            throw new AccessDeniedHttpException('Role Super Admin tidak dapat diubah.');
        }
        $data = $request->validated();
        $this->guardGrantable($request->user(), $data['permissions'] ?? []);
        if ($this->isSystem($role) && isset($data['name']) && $data['name'] !== $role->name) {
            throw new ConflictHttpException('Nama role bawaan tidak dapat diganti.');
        }

        DB::transaction(function () use ($role, $data) {
            $role->fill(array_intersect_key($data, array_flip(['name', 'description'])));
            $role->save();
            if (isset($data['permissions'])) {
                $role->syncPermissions($data['permissions']);
            }
        });
        activity('roles')->performedOn($role)->causedBy($request->user())->withProperties($data)->event('updated')->log('Role diperbarui');

        return $this->successResponse($this->format($role->load('permissions:id,name')->loadCount('users')), 'Role berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/roles/{id}', summary: 'Hapus role kustom', description: 'Permission: roles.delete. Role bawaan & role yang masih dipakai user tidak bisa dihapus.', security: [['bearerAuth' => []]], tags: ['Admin - Role & Permission'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 4)]
    #[SuccessResponse(message: 'Role berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(409)]
    public function destroy(Role $role): JsonResponse
    {
        if ($this->isSystem($role)) {
            throw new ConflictHttpException('Role bawaan tidak dapat dihapus.');
        }
        if ($role->users()->exists()) {
            throw new ConflictHttpException('Role masih dipakai oleh pengguna. Pindahkan pengguna ke role lain terlebih dahulu.');
        }
        $role->delete();

        return $this->successResponse(null, 'Role berhasil dihapus');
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

    private function isSystem(Role $role): bool
    {
        return in_array($role->name, RoleName::values(), true);
    }

    /** @return array<string, mixed> */
    private function format(Role $role): array
    {
        return [
            'id' => $role->id,
            'name' => $role->name,
            'description' => $role->description,
            'is_system' => $this->isSystem($role),
            'users_count' => $role->users_count ?? 0,
            'permissions' => $role->name === RoleName::SuperAdmin->value ? PermissionRegistry::names() : $role->permissions->pluck('name')->values(),
        ];
    }
}
