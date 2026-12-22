<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Requests\Api\V1\Admin\PotensiRequest;
use App\Http\Resources\Api\V1\PotensiResource;
use App\Models\Potensi;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Katalog\PotensiService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class PotensiController extends ApiController
{
    public function __construct(private readonly PotensiService $service) {}

    #[OA\Get(path: '/api/v1/admin/potensi', summary: 'Daftar potensi desa', description: 'Permission: potensi.view', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/KategoriPotensi')]
    #[SuccessResponse(schema: 'Potensi', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(KatalogListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list($request->filters(), $request->perPage(), false), PotensiResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/potensi', summary: 'Tambah potensi desa', description: 'Permission: potensi.create', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[RequestForm('PotensiInput', 'PotensiMultipartInput')]
    #[SuccessResponse(status: 201, schema: 'Potensi', message: 'Potensi desa berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(PotensiRequest $request): JsonResponse
    {
        return $this->createdResponse(new PotensiResource($this->service->create($request->safe()->except('gambar'), $request->file('gambar'))), 'Potensi desa berhasil dibuat');
    }

    #[OA\Get(path: '/api/v1/admin/potensi/{id}', summary: 'Detail potensi desa', description: 'Permission: potensi.view', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Potensi')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Potensi $potensi): JsonResponse
    {
        return $this->successResponse(new PotensiResource($potensi));
    }

    #[OA\Put(path: '/api/v1/admin/potensi/{id}', summary: 'Ubah potensi desa', description: 'Permission: potensi.update. Upload file: POST + _method=PUT.', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('PotensiInput', 'PotensiMultipartInput')]
    #[SuccessResponse(schema: 'Potensi', message: 'Potensi desa berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(PotensiRequest $request, Potensi $potensi): JsonResponse
    {
        return $this->successResponse(new PotensiResource($this->service->update($potensi, $request->safe()->except('gambar'), $request->file('gambar'))), 'Potensi desa berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/potensi/{id}', summary: 'Hapus potensi desa (soft delete)', description: 'Permission: potensi.delete', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Potensi desa berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Potensi $potensi): JsonResponse
    {
        $this->service->delete($potensi);

        return $this->successResponse(null, 'Potensi desa berhasil dihapus');
    }
}
