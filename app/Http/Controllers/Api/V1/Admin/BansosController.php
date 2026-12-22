<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\BansosRequest;
use App\Http\Requests\Api\V1\Admin\InfografisListRequest;
use App\Http\Resources\Api\V1\BansosResource;
use App\Models\Bansos;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Infografis\InfografisService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class BansosController extends ApiController
{
    public function __construct(private readonly InfografisService $service) {}

    #[OA\Get(path: '/api/v1/admin/bansos', summary: 'Daftar program bansos', description: 'Permission: bansos.view', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Tahun')]
    #[SuccessResponse(schema: 'Bansos', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(InfografisListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list(Bansos::class, $request->filters(), $request->perPage()), BansosResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/bansos', summary: 'Tambah program bansos', description: 'Permission: bansos.create', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[RequestForm('BansosInput')]
    #[SuccessResponse(status: 201, schema: 'Bansos', message: 'Program bansos berhasil disimpan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(BansosRequest $request): JsonResponse
    {
        return $this->createdResponse(new BansosResource($this->service->simpan(new Bansos, $request->validated())), 'Program bansos berhasil disimpan');
    }

    #[OA\Get(path: '/api/v1/admin/bansos/{id}', summary: 'Detail program bansos', description: 'Permission: bansos.view', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Bansos')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Bansos $bansos): JsonResponse
    {
        return $this->successResponse(new BansosResource($bansos));
    }

    #[OA\Put(path: '/api/v1/admin/bansos/{id}', summary: 'Ubah program bansos', description: 'Permission: bansos.update', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('BansosInput')]
    #[SuccessResponse(schema: 'Bansos', message: 'Program bansos berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(BansosRequest $request, Bansos $bansos): JsonResponse
    {
        return $this->successResponse(new BansosResource($this->service->simpan($bansos, $request->validated())), 'Program bansos berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/bansos/{id}', summary: 'Hapus program bansos', description: 'Permission: bansos.delete', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Program bansos berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Bansos $bansos): JsonResponse
    {
        $this->service->hapus($bansos);

        return $this->successResponse(null, 'Program bansos berhasil dihapus');
    }
}
