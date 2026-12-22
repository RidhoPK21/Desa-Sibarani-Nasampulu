<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\RoleRequest;
use App\Models\Role;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Role\RoleService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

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
    public function __construct(private readonly RoleService $service) {}

    #[OA\Get(path: '/api/v1/admin/roles', summary: 'Daftar role beserta permission', description: 'Permission: roles.view', security: [['bearerAuth' => []]], tags: ['Admin - Role & Permission'])]
    #[SuccessResponse(schema: 'Role', list: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function index(): JsonResponse
    {
        return $this->successResponse($this->service->list()->map(fn (Role $r) => $this->format($r)));
    }

    #[OA\Get(path: '/api/v1/admin/permissions', summary: 'Daftar permission dikelompokkan per modul', description: 'Permission: roles.view', security: [['bearerAuth' => []]], tags: ['Admin - Role & Permission'])]
    #[SuccessResponse(schema: 'PermissionGroup', list: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function permissions(): JsonResponse
    {
        return $this->successResponse($this->service->permissionGroups());
    }

    #[OA\Post(path: '/api/v1/admin/roles', summary: 'Buat role kustom', description: 'Permission: roles.create', security: [['bearerAuth' => []]], tags: ['Admin - Role & Permission'])]
    #[RequestForm('RoleInput')]
    #[SuccessResponse(status: 201, schema: 'Role', message: 'Role berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(RoleRequest $request): JsonResponse
    {
        $role = $this->service->create($request->validated(), $request->user());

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
        $role = $this->service->update($role, $request->validated(), $request->user());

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
        $this->service->delete($role);

        return $this->successResponse(null, 'Role berhasil dihapus');
    }

    /** @return array<string, mixed> */
    private function format(Role $role): array
    {
        return [
            'id' => $role->id,
            'name' => $role->name,
            'description' => $role->description,
            'is_system' => $this->service->isSystem($role),
            'users_count' => $role->users_count ?? 0,
            'permissions' => $this->service->permissionNames($role),
        ];
    }
}
