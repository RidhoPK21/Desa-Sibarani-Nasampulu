<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\InfografisListRequest;
use App\Http\Requests\Api\V1\Admin\MutasiPendudukRequest;
use App\Http\Resources\Api\V1\MutasiPendudukResource;
use App\Models\MutasiPenduduk;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Infografis\InfografisService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class MutasiPendudukController extends ApiController
{
    public function __construct(private readonly InfografisService $service) {}

    #[OA\Get(path: '/api/v1/admin/mutasi-penduduk', summary: 'Daftar data mutasi penduduk', description: 'Permission: mutasi-penduduk.view', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Tahun')]
    #[OA\Parameter(ref: '#/components/parameters/DusunId')]
    #[SuccessResponse(schema: 'MutasiPenduduk', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(InfografisListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list(MutasiPenduduk::class, $request->filters(), $request->perPage()), MutasiPendudukResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/mutasi-penduduk', summary: 'Tambah data mutasi penduduk', description: 'Permission: mutasi-penduduk.create', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[RequestForm('MutasiPendudukInput')]
    #[SuccessResponse(status: 201, schema: 'MutasiPenduduk', message: 'Data mutasi penduduk berhasil disimpan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(MutasiPendudukRequest $request): JsonResponse
    {
        return $this->createdResponse(new MutasiPendudukResource($this->service->simpan(new MutasiPenduduk, $request->validated())), 'Data mutasi penduduk berhasil disimpan');
    }

    #[OA\Get(path: '/api/v1/admin/mutasi-penduduk/{id}', summary: 'Detail data mutasi penduduk', description: 'Permission: mutasi-penduduk.view', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'MutasiPenduduk')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(MutasiPenduduk $mutasiPenduduk): JsonResponse
    {
        return $this->successResponse(new MutasiPendudukResource($mutasiPenduduk));
    }

    #[OA\Put(path: '/api/v1/admin/mutasi-penduduk/{id}', summary: 'Ubah data mutasi penduduk', description: 'Permission: mutasi-penduduk.update', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('MutasiPendudukInput')]
    #[SuccessResponse(schema: 'MutasiPenduduk', message: 'Data mutasi penduduk berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(MutasiPendudukRequest $request, MutasiPenduduk $mutasiPenduduk): JsonResponse
    {
        return $this->successResponse(new MutasiPendudukResource($this->service->simpan($mutasiPenduduk, $request->validated())), 'Data mutasi penduduk berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/mutasi-penduduk/{id}', summary: 'Hapus data mutasi penduduk', description: 'Permission: mutasi-penduduk.delete', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Data mutasi penduduk berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(MutasiPenduduk $mutasiPenduduk): JsonResponse
    {
        $this->service->hapus($mutasiPenduduk);

        return $this->successResponse(null, 'Data mutasi penduduk berhasil dihapus');
    }
}
