<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\KegiatanListRequest;
use App\Http\Requests\Api\V1\Admin\KegiatanRequest;
use App\Http\Resources\Api\V1\KegiatanResource;
use App\Models\Kegiatan;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Kegiatan\KegiatanService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class KegiatanController extends ApiController
{
    public function __construct(private readonly KegiatanService $service) {}

    #[OA\Get(path: '/api/v1/admin/kegiatan', summary: 'Daftar kegiatan', description: 'Permission: kegiatan.view', security: [['bearerAuth' => []]], tags: ['Admin - Kegiatan'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/JenisKegiatan')]
    #[OA\Parameter(ref: '#/components/parameters/StatusKegiatan')]
    #[SuccessResponse(schema: 'Kegiatan', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(KegiatanListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list($request->filters(), $request->perPage(), false), KegiatanResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/kegiatan', summary: 'Buat kegiatan', description: 'Permission: kegiatan.create', security: [['bearerAuth' => []]], tags: ['Admin - Kegiatan'])]
    #[RequestForm('KegiatanInput', 'KegiatanMultipartInput')]
    #[SuccessResponse(status: 201, schema: 'Kegiatan', message: 'Kegiatan berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(KegiatanRequest $request): JsonResponse
    {
        $kegiatan = $this->service->create($request->safe()->except('gambar'), $request->file('gambar'), $request->user());

        return $this->createdResponse(new KegiatanResource($kegiatan), 'Kegiatan berhasil dibuat');
    }

    #[OA\Get(path: '/api/v1/admin/kegiatan/{id}', summary: 'Detail kegiatan', description: 'Permission: kegiatan.view', security: [['bearerAuth' => []]], tags: ['Admin - Kegiatan'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Kegiatan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Kegiatan $kegiatan): JsonResponse
    {
        return $this->successResponse(new KegiatanResource($kegiatan));
    }

    #[OA\Put(path: '/api/v1/admin/kegiatan/{id}', summary: 'Ubah kegiatan', description: 'Permission: kegiatan.update. Upload gambar: POST + _method=PUT.', security: [['bearerAuth' => []]], tags: ['Admin - Kegiatan'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('KegiatanInput', 'KegiatanMultipartInput')]
    #[SuccessResponse(schema: 'Kegiatan', message: 'Kegiatan berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(KegiatanRequest $request, Kegiatan $kegiatan): JsonResponse
    {
        $kegiatan = $this->service->update($kegiatan, $request->safe()->except('gambar'), $request->file('gambar'));

        return $this->successResponse(new KegiatanResource($kegiatan), 'Kegiatan berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/kegiatan/{id}', summary: 'Hapus kegiatan (soft delete)', description: 'Permission: kegiatan.delete', security: [['bearerAuth' => []]], tags: ['Admin - Kegiatan'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Kegiatan berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Kegiatan $kegiatan): JsonResponse
    {
        $this->service->delete($kegiatan);

        return $this->successResponse(null, 'Kegiatan berhasil dihapus');
    }
}
