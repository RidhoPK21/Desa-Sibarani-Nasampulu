<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Requests\Api\V1\Admin\LokasiRequest;
use App\Http\Resources\Api\V1\LokasiResource;
use App\Models\Lokasi;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Katalog\LokasiService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class LokasiController extends ApiController
{
    public function __construct(private readonly LokasiService $service) {}

    #[OA\Get(path: '/api/v1/admin/lokasi', summary: 'Daftar titik lokasi', description: 'Permission: lokasi.view', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/KategoriLokasi')]
    #[OA\Parameter(ref: '#/components/parameters/DusunId')]
    #[SuccessResponse(schema: 'Lokasi', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(KatalogListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list($request->filters(), $request->perPage(), false), LokasiResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/lokasi', summary: 'Tambah titik lokasi', description: 'Permission: lokasi.create', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[RequestForm('LokasiInput', 'LokasiMultipartInput')]
    #[SuccessResponse(status: 201, schema: 'Lokasi', message: 'Titik lokasi berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(LokasiRequest $request): JsonResponse
    {
        return $this->createdResponse(new LokasiResource($this->service->create($request->safe()->except('gambar'), $request->file('gambar'))), 'Titik lokasi berhasil dibuat');
    }

    #[OA\Get(path: '/api/v1/admin/lokasi/{id}', summary: 'Detail titik lokasi', description: 'Permission: lokasi.view', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Lokasi')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Lokasi $lokasi): JsonResponse
    {
        return $this->successResponse(new LokasiResource($lokasi->load('dusun')));
    }

    #[OA\Put(path: '/api/v1/admin/lokasi/{id}', summary: 'Ubah titik lokasi', description: 'Permission: lokasi.update. Upload file: POST + _method=PUT.', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('LokasiInput', 'LokasiMultipartInput')]
    #[SuccessResponse(schema: 'Lokasi', message: 'Titik lokasi berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(LokasiRequest $request, Lokasi $lokasi): JsonResponse
    {
        return $this->successResponse(new LokasiResource($this->service->update($lokasi, $request->safe()->except('gambar'), $request->file('gambar'))), 'Titik lokasi berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/lokasi/{id}', summary: 'Hapus titik lokasi (soft delete)', description: 'Permission: lokasi.delete', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Titik lokasi berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Lokasi $lokasi): JsonResponse
    {
        $this->service->delete($lokasi);

        return $this->successResponse(null, 'Titik lokasi berhasil dihapus');
    }
}
