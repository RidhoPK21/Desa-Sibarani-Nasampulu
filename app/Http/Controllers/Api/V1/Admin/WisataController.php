<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Requests\Api\V1\Admin\WisataRequest;
use App\Http\Resources\Api\V1\WisataResource;
use App\Models\Wisata;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Katalog\WisataService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class WisataController extends ApiController
{
    public function __construct(private readonly WisataService $service) {}

    #[OA\Get(path: '/api/v1/admin/wisata', summary: 'Daftar destinasi wisata', description: 'Permission: wisata.view', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/Unggulan')]
    #[SuccessResponse(schema: 'Wisata', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(KatalogListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list($request->filters(), $request->perPage(), false), WisataResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/wisata', summary: 'Tambah destinasi wisata', description: 'Permission: wisata.create', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[RequestForm('WisataInput', 'WisataMultipartInput')]
    #[SuccessResponse(status: 201, schema: 'Wisata', message: 'Destinasi wisata berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(WisataRequest $request): JsonResponse
    {
        return $this->createdResponse(new WisataResource($this->service->create($request->safe()->except('gambar'), $request->file('gambar'))), 'Destinasi wisata berhasil dibuat');
    }

    #[OA\Get(path: '/api/v1/admin/wisata/{id}', summary: 'Detail destinasi wisata', description: 'Permission: wisata.view', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Wisata')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Wisata $wisata): JsonResponse
    {
        return $this->successResponse(new WisataResource($wisata));
    }

    #[OA\Put(path: '/api/v1/admin/wisata/{id}', summary: 'Ubah destinasi wisata', description: 'Permission: wisata.update. Upload file: POST + _method=PUT.', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('WisataInput', 'WisataMultipartInput')]
    #[SuccessResponse(schema: 'Wisata', message: 'Destinasi wisata berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(WisataRequest $request, Wisata $wisata): JsonResponse
    {
        return $this->successResponse(new WisataResource($this->service->update($wisata, $request->safe()->except('gambar'), $request->file('gambar'))), 'Destinasi wisata berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/wisata/{id}', summary: 'Hapus destinasi wisata (soft delete)', description: 'Permission: wisata.delete', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Destinasi wisata berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Wisata $wisata): JsonResponse
    {
        $this->service->delete($wisata);

        return $this->successResponse(null, 'Destinasi wisata berhasil dihapus');
    }
}
