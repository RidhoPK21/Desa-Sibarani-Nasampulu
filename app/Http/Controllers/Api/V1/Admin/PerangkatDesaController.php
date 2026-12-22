<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\PerangkatDesaRequest;
use App\Http\Requests\Api\V1\Admin\ReorderRequest;
use App\Http\Resources\Api\V1\PerangkatDesaResource;
use App\Models\PerangkatDesa;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\PerangkatDesa\PerangkatDesaService;
use App\Services\Shared\ReorderService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class PerangkatDesaController extends ApiController
{
    public function __construct(private readonly PerangkatDesaService $service) {}

    #[OA\Get(path: '/api/v1/admin/perangkat-desa', summary: 'Daftar perangkat desa', description: 'Permission: perangkat-desa.view', security: [['bearerAuth' => []]], tags: ['Admin - Perangkat Desa'])]
    #[SuccessResponse(schema: 'PerangkatDesa', list: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function index(): JsonResponse
    {
        return $this->successResponse(PerangkatDesaResource::collection($this->service->list(false)));
    }

    #[OA\Post(path: '/api/v1/admin/perangkat-desa', summary: 'Tambah perangkat desa', description: 'Permission: perangkat-desa.create', security: [['bearerAuth' => []]], tags: ['Admin - Perangkat Desa'])]
    #[RequestForm('PerangkatDesaInput', 'PerangkatDesaMultipartInput')]
    #[SuccessResponse(status: 201, schema: 'PerangkatDesa', message: 'Perangkat desa berhasil ditambahkan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(PerangkatDesaRequest $request): JsonResponse
    {
        $perangkat = $this->service->create($request->safe()->except('foto'), $request->file('foto'));

        return $this->createdResponse(new PerangkatDesaResource($perangkat), 'Perangkat desa berhasil ditambahkan');
    }

    #[OA\Get(path: '/api/v1/admin/perangkat-desa/{id}', summary: 'Detail perangkat desa', description: 'Permission: perangkat-desa.view', security: [['bearerAuth' => []]], tags: ['Admin - Perangkat Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'PerangkatDesa')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(PerangkatDesa $perangkatDesa): JsonResponse
    {
        return $this->successResponse(new PerangkatDesaResource($perangkatDesa));
    }

    #[OA\Put(path: '/api/v1/admin/perangkat-desa/{id}', summary: 'Ubah perangkat desa', description: 'Permission: perangkat-desa.update. Ganti foto: POST + _method=PUT.', security: [['bearerAuth' => []]], tags: ['Admin - Perangkat Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('PerangkatDesaInput', 'PerangkatDesaMultipartInput')]
    #[SuccessResponse(schema: 'PerangkatDesa', message: 'Perangkat desa berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(PerangkatDesaRequest $request, PerangkatDesa $perangkatDesa): JsonResponse
    {
        $perangkat = $this->service->update($perangkatDesa, $request->safe()->except('foto'), $request->file('foto'));

        return $this->successResponse(new PerangkatDesaResource($perangkat), 'Perangkat desa berhasil diperbarui');
    }

    #[OA\Put(path: '/api/v1/admin/perangkat-desa/urutan', summary: 'Atur ulang urutan perangkat desa', description: 'Permission: perangkat-desa.update', security: [['bearerAuth' => []]], tags: ['Admin - Perangkat Desa'])]
    #[RequestForm('ReorderInput')]
    #[SuccessResponse(schema: 'PerangkatDesa', list: true, message: 'Urutan perangkat desa diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function reorder(ReorderRequest $request, ReorderService $reorder): JsonResponse
    {
        $reorder->reorder(PerangkatDesa::class, $request->validated('ids'));

        return $this->successResponse(PerangkatDesaResource::collection($this->service->list(false)), 'Urutan perangkat desa diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/perangkat-desa/{id}', summary: 'Hapus perangkat desa', description: 'Permission: perangkat-desa.delete', security: [['bearerAuth' => []]], tags: ['Admin - Perangkat Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Perangkat desa berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(PerangkatDesa $perangkatDesa): JsonResponse
    {
        $this->service->delete($perangkatDesa);

        return $this->successResponse(null, 'Perangkat desa berhasil dihapus');
    }
}
