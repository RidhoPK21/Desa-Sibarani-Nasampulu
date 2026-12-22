<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\IdmRequest;
use App\Http\Resources\Api\V1\IdmResource;
use App\Models\Idm;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

// logic IDM cukup di model (perhitungan skor & status otomatis saat saving), jadi controller tidak butuh service
class IdmController extends ApiController
{
    #[OA\Get(path: '/api/v1/admin/idm', summary: 'Daftar IDM semua tahun', description: 'Permission: idm.view', security: [['bearerAuth' => []]], tags: ['Admin - IDM'])]
    #[SuccessResponse(schema: 'Idm', list: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function index(): JsonResponse
    {
        return $this->successResponse(IdmResource::collection(Idm::query()->orderByDesc('tahun')->get()));
    }

    #[OA\Post(path: '/api/v1/admin/idm', summary: 'Tambah data IDM tahunan', description: 'Permission: idm.create', security: [['bearerAuth' => []]], tags: ['Admin - IDM'])]
    #[RequestForm('IdmInput')]
    #[SuccessResponse(status: 201, schema: 'Idm', message: 'Data IDM berhasil disimpan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(IdmRequest $request): JsonResponse
    {
        $idm = Idm::create(array_merge($request->validated(), ['keterangan' => cleanText($request->validated('keterangan'))]));

        return $this->createdResponse(new IdmResource($idm), 'Data IDM berhasil disimpan');
    }

    #[OA\Get(path: '/api/v1/admin/idm/{id}', summary: 'Detail IDM', description: 'Permission: idm.view', security: [['bearerAuth' => []]], tags: ['Admin - IDM'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Idm')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Idm $idm): JsonResponse
    {
        return $this->successResponse(new IdmResource($idm));
    }

    #[OA\Put(path: '/api/v1/admin/idm/{id}', summary: 'Ubah data IDM', description: 'Permission: idm.update', security: [['bearerAuth' => []]], tags: ['Admin - IDM'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('IdmInput')]
    #[SuccessResponse(schema: 'Idm', message: 'Data IDM berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(IdmRequest $request, Idm $idm): JsonResponse
    {
        $data = $request->validated();
        if (array_key_exists('keterangan', $data)) {
            $data['keterangan'] = cleanText($data['keterangan']);
        }
        $idm->update($data);

        return $this->successResponse(new IdmResource($idm), 'Data IDM berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/idm/{id}', summary: 'Hapus data IDM', description: 'Permission: idm.delete', security: [['bearerAuth' => []]], tags: ['Admin - IDM'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Data IDM berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Idm $idm): JsonResponse
    {
        $idm->delete();

        return $this->successResponse(null, 'Data IDM berhasil dihapus');
    }
}
