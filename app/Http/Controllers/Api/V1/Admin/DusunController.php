<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\DusunRequest;
use App\Http\Resources\Api\V1\DusunResource;
use App\Models\Dusun;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Dusun\DusunService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class DusunController extends ApiController
{
    public function __construct(private readonly DusunService $service) {}

    #[OA\Get(path: '/api/v1/admin/dusun', summary: 'Daftar dusun beserta statistik penduduk', description: 'Permission: dusun.view', security: [['bearerAuth' => []]], tags: ['Admin - Dusun'])]
    #[SuccessResponse(schema: 'Dusun', list: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function index(): JsonResponse
    {
        return $this->successResponse(DusunResource::collection($this->service->list()));
    }

    #[OA\Post(path: '/api/v1/admin/dusun', summary: 'Tambah dusun (boleh sekaligus statistik)', description: 'Permission: dusun.create', security: [['bearerAuth' => []]], tags: ['Admin - Dusun'])]
    #[RequestForm('DusunInput')]
    #[SuccessResponse(status: 201, schema: 'Dusun', message: 'Dusun berhasil ditambahkan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(DusunRequest $request): JsonResponse
    {
        return $this->createdResponse(new DusunResource($this->service->create($request->validated())), 'Dusun berhasil ditambahkan');
    }

    #[OA\Get(path: '/api/v1/admin/dusun/{id}', summary: 'Detail dusun', description: 'Permission: dusun.view', security: [['bearerAuth' => []]], tags: ['Admin - Dusun'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Dusun')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Dusun $dusun): JsonResponse
    {
        return $this->successResponse(new DusunResource($dusun->load('statistik')));
    }

    #[OA\Put(path: '/api/v1/admin/dusun/{id}', summary: 'Ubah dusun & statistiknya', description: 'Permission: dusun.update', security: [['bearerAuth' => []]], tags: ['Admin - Dusun'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('DusunInput')]
    #[SuccessResponse(schema: 'Dusun', message: 'Dusun berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(DusunRequest $request, Dusun $dusun): JsonResponse
    {
        return $this->successResponse(new DusunResource($this->service->update($dusun, $request->validated())), 'Dusun berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/dusun/{id}', summary: 'Hapus dusun beserta statistiknya', description: 'Permission: dusun.delete', security: [['bearerAuth' => []]], tags: ['Admin - Dusun'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Dusun berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Dusun $dusun): JsonResponse
    {
        $this->service->delete($dusun);

        return $this->successResponse(null, 'Dusun berhasil dihapus');
    }
}
