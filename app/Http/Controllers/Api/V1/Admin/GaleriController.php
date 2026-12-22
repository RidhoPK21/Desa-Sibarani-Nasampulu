<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\GaleriRequest;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Resources\Api\V1\GaleriResource;
use App\Models\Galeri;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Katalog\GaleriService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class GaleriController extends ApiController
{
    public function __construct(private readonly GaleriService $service) {}

    #[OA\Get(path: '/api/v1/admin/galeri', summary: 'Daftar album galeri', description: 'Permission: galeri.view', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[SuccessResponse(schema: 'Galeri', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(KatalogListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list($request->filters(), $request->perPage(), false), GaleriResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/galeri', summary: 'Tambah album galeri', description: 'Permission: galeri.create', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[RequestForm('GaleriInput', 'GaleriMultipartInput')]
    #[SuccessResponse(status: 201, schema: 'Galeri', message: 'Album galeri berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(GaleriRequest $request): JsonResponse
    {
        return $this->createdResponse(new GaleriResource($this->service->create($request->validated())), 'Album galeri berhasil dibuat');
    }

    #[OA\Get(path: '/api/v1/admin/galeri/{id}', summary: 'Detail album galeri', description: 'Permission: galeri.view', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Galeri')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Galeri $galeri): JsonResponse
    {
        return $this->successResponse(new GaleriResource($galeri->load('foto')));
    }

    #[OA\Put(path: '/api/v1/admin/galeri/{id}', summary: 'Ubah album galeri', description: 'Permission: galeri.update. Upload file: POST + _method=PUT.', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('GaleriInput', 'GaleriMultipartInput')]
    #[SuccessResponse(schema: 'Galeri', message: 'Album galeri berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(GaleriRequest $request, Galeri $galeri): JsonResponse
    {
        return $this->successResponse(new GaleriResource($this->service->update($galeri, $request->validated())), 'Album galeri berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/galeri/{id}', summary: 'Hapus album galeri (soft delete)', description: 'Permission: galeri.delete', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Album galeri berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Galeri $galeri): JsonResponse
    {
        $this->service->delete($galeri);

        return $this->successResponse(null, 'Album galeri berhasil dihapus');
    }
}
