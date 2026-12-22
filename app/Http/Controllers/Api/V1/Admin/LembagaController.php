<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Requests\Api\V1\Admin\LembagaRequest;
use App\Http\Resources\Api\V1\LembagaResource;
use App\Models\Lembaga;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Katalog\LembagaService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class LembagaController extends ApiController
{
    public function __construct(private readonly LembagaService $service) {}

    #[OA\Get(path: '/api/v1/admin/lembaga', summary: 'Daftar lembaga desa', description: 'Permission: lembaga.view', security: [['bearerAuth' => []]], tags: ['Admin - Kelembagaan'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/JenisLembaga')]
    #[SuccessResponse(schema: 'Lembaga', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(KatalogListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list($request->filters(), $request->perPage(), false), LembagaResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/lembaga', summary: 'Tambah lembaga desa', description: 'Permission: lembaga.create', security: [['bearerAuth' => []]], tags: ['Admin - Kelembagaan'])]
    #[RequestForm('LembagaInput', 'LembagaMultipartInput')]
    #[SuccessResponse(status: 201, schema: 'Lembaga', message: 'Lembaga desa berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(LembagaRequest $request): JsonResponse
    {
        return $this->createdResponse(new LembagaResource($this->service->create($request->safe()->except('gambar'), $request->file('gambar'))), 'Lembaga desa berhasil dibuat');
    }

    #[OA\Get(path: '/api/v1/admin/lembaga/{id}', summary: 'Detail lembaga desa', description: 'Permission: lembaga.view', security: [['bearerAuth' => []]], tags: ['Admin - Kelembagaan'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Lembaga')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Lembaga $lembaga): JsonResponse
    {
        return $this->successResponse(new LembagaResource($lembaga->load('pengurus')));
    }

    #[OA\Put(path: '/api/v1/admin/lembaga/{id}', summary: 'Ubah lembaga desa', description: 'Permission: lembaga.update. Upload file: POST + _method=PUT.', security: [['bearerAuth' => []]], tags: ['Admin - Kelembagaan'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('LembagaInput', 'LembagaMultipartInput')]
    #[SuccessResponse(schema: 'Lembaga', message: 'Lembaga desa berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(LembagaRequest $request, Lembaga $lembaga): JsonResponse
    {
        return $this->successResponse(new LembagaResource($this->service->update($lembaga, $request->safe()->except('gambar'), $request->file('gambar'))), 'Lembaga desa berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/lembaga/{id}', summary: 'Hapus lembaga desa (soft delete)', description: 'Permission: lembaga.delete', security: [['bearerAuth' => []]], tags: ['Admin - Kelembagaan'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Lembaga desa berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Lembaga $lembaga): JsonResponse
    {
        $this->service->delete($lembaga);

        return $this->successResponse(null, 'Lembaga desa berhasil dihapus');
    }
}
