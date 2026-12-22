<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\InfografisListRequest;
use App\Http\Requests\Api\V1\Admin\StuntingRequest;
use App\Http\Resources\Api\V1\StuntingResource;
use App\Models\Stunting;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Infografis\InfografisService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class StuntingController extends ApiController
{
    public function __construct(private readonly InfografisService $service) {}

    #[OA\Get(path: '/api/v1/admin/stunting', summary: 'Daftar data stunting', description: 'Permission: stunting.view', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Tahun')]
    #[OA\Parameter(ref: '#/components/parameters/DusunId')]
    #[SuccessResponse(schema: 'Stunting', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(InfografisListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list(Stunting::class, $request->filters(), $request->perPage()), StuntingResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/stunting', summary: 'Tambah data stunting', description: 'Permission: stunting.create', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[RequestForm('StuntingInput')]
    #[SuccessResponse(status: 201, schema: 'Stunting', message: 'Data stunting berhasil disimpan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(StuntingRequest $request): JsonResponse
    {
        return $this->createdResponse(new StuntingResource($this->service->simpan(new Stunting, $request->validated())), 'Data stunting berhasil disimpan');
    }

    #[OA\Get(path: '/api/v1/admin/stunting/{id}', summary: 'Detail data stunting', description: 'Permission: stunting.view', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Stunting')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Stunting $stunting): JsonResponse
    {
        return $this->successResponse(new StuntingResource($stunting));
    }

    #[OA\Put(path: '/api/v1/admin/stunting/{id}', summary: 'Ubah data stunting', description: 'Permission: stunting.update', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('StuntingInput')]
    #[SuccessResponse(schema: 'Stunting', message: 'Data stunting berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(StuntingRequest $request, Stunting $stunting): JsonResponse
    {
        return $this->successResponse(new StuntingResource($this->service->simpan($stunting, $request->validated())), 'Data stunting berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/stunting/{id}', summary: 'Hapus data stunting', description: 'Permission: stunting.delete', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Data stunting berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Stunting $stunting): JsonResponse
    {
        $this->service->hapus($stunting);

        return $this->successResponse(null, 'Data stunting berhasil dihapus');
    }
}
