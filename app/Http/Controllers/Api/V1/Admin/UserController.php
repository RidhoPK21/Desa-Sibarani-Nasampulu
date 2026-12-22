<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\UserListRequest;
use App\Http\Requests\Api\V1\Admin\UserRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\User\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class UserController extends ApiController
{
    public function __construct(private readonly UserService $service) {}

    #[OA\Get(path: '/api/v1/admin/users', summary: 'Daftar pengguna CMS', description: 'Permission: users.view', security: [['bearerAuth' => []]], tags: ['Admin - Pengguna'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(name: 'role', in: 'query', required: false, schema: new OA\Schema(type: 'string'), examples: [
        new OA\Examples(example: 'super-admin', summary: 'Super Admin', value: 'super-admin'),
        new OA\Examples(example: 'admin', summary: 'Admin Desa', value: 'admin'),
        new OA\Examples(example: 'operator', summary: 'Operator', value: 'operator'),
    ])]
    #[OA\Parameter(name: 'is_active', in: 'query', required: false, schema: new OA\Schema(type: 'boolean'), example: true)]
    #[SuccessResponse(schema: 'User', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(UserListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list($request->filters(), $request->perPage()), UserResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/users', summary: 'Buat pengguna', description: 'Permission: users.create. Role super-admin hanya bisa diberikan oleh super-admin.', security: [['bearerAuth' => []]], tags: ['Admin - Pengguna'])]
    #[RequestForm('UserInput')]
    #[SuccessResponse(status: 201, schema: 'User', message: 'Pengguna berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(UserRequest $request): JsonResponse
    {
        return $this->createdResponse(new UserResource($this->service->create($request->validated(), $request->user())), 'Pengguna berhasil dibuat');
    }

    #[OA\Get(path: '/api/v1/admin/users/{id}', summary: 'Detail pengguna (beserta permission efektif)', description: 'Permission: users.view', security: [['bearerAuth' => []]], tags: ['Admin - Pengguna'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'User')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(User $user): JsonResponse
    {
        return $this->successResponse((new UserResource($user->load('roles:id,name')))->withPermissions());
    }

    #[OA\Put(path: '/api/v1/admin/users/{id}', summary: 'Ubah pengguna / reset password / aktif-nonaktif', description: 'Permission: users.update. Reset password atau menonaktifkan akan mencabut semua token user tersebut.', security: [['bearerAuth' => []]], tags: ['Admin - Pengguna'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('UserInput')]
    #[SuccessResponse(schema: 'User', message: 'Pengguna berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(409)]
    #[ErrorResponse(422)]
    public function update(UserRequest $request, User $user): JsonResponse
    {
        return $this->successResponse(new UserResource($this->service->update($user, $request->validated(), $request->user())), 'Pengguna berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/users/{id}', summary: 'Hapus pengguna (soft delete)', description: 'Permission: users.delete', security: [['bearerAuth' => []]], tags: ['Admin - Pengguna'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Pengguna berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(409)]
    public function destroy(Request $request, User $user): JsonResponse
    {
        $this->service->delete($user, $request->user());

        return $this->successResponse(null, 'Pengguna berhasil dihapus');
    }
}
