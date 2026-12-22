<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\SdgsRequest;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Infografis\InfografisService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'SdgsTahun',
    properties: [
        new OA\Property(property: 'tahun', type: 'integer', example: 2026),
        new OA\Property(property: 'rata_rata', type: 'number', nullable: true, example: 58.42),
        new OA\Property(property: 'tujuan', type: 'array', items: new OA\Items(properties: [
            new OA\Property(property: 'tujuan', type: 'integer', example: 1),
            new OA\Property(property: 'nama', type: 'string', example: 'Desa Tanpa Kemiskinan'),
            new OA\Property(property: 'skor', type: 'number', nullable: true, example: 62.5),
            new OA\Property(property: 'kategori', type: 'string', enum: ['baik', 'cukup', 'kurang', 'sangat_kurang'], nullable: true),
        ])),
    ]
)]
class SdgsController extends ApiController
{
    public function __construct(private readonly InfografisService $service) {}

    #[OA\Get(path: '/api/v1/admin/sdgs', summary: 'Daftar tahun SDGs Desa beserta rata-rata skor', description: 'Permission: sdgs.view', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: ['success' => true, 'message' => 'Berhasil', 'data' => [['tahun' => 2026, 'rata_rata' => 58.42, 'jumlah_tujuan' => 18]]]))]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function index(): JsonResponse
    {
        return $this->successResponse($this->service->sdgsTahun());
    }

    #[OA\Get(path: '/api/v1/admin/sdgs/{tahun}', summary: 'Skor 18 tujuan SDGs Desa per tahun', description: 'Permission: sdgs.view. Tujuan tanpa skor bernilai null.', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(name: 'tahun', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 2026)]
    #[SuccessResponse(schema: 'SdgsTahun')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function show(int $tahun): JsonResponse
    {
        return $this->successResponse($this->service->sdgsDetail($tahun));
    }

    #[OA\Put(path: '/api/v1/admin/sdgs/{tahun}', summary: 'Simpan skor SDGs Desa (sebagian atau ke-18 tujuan)', description: 'Permission: sdgs.update. Upsert per tujuan; null menghapus skor tujuan tsb.', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(name: 'tahun', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 2026)]
    #[RequestForm('SdgsInput')]
    #[SuccessResponse(schema: 'SdgsTahun', message: 'Skor SDGs Desa disimpan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function update(SdgsRequest $request, int $tahun): JsonResponse
    {
        return $this->successResponse($this->service->simpanSdgs($tahun, $request->validated('skor')), 'Skor SDGs Desa disimpan');
    }

    #[OA\Delete(path: '/api/v1/admin/sdgs/{tahun}', summary: 'Hapus seluruh skor SDGs Desa satu tahun', description: 'Permission: sdgs.delete', security: [['bearerAuth' => []]], tags: ['Admin - Infografis'])]
    #[OA\Parameter(name: 'tahun', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 2026)]
    #[SuccessResponse(message: 'Skor SDGs Desa dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(int $tahun): JsonResponse
    {
        abort_if($this->service->hapusSdgs($tahun) === 0, 404, 'Data SDGs tahun tersebut tidak ditemukan.');

        return $this->successResponse(null, 'Skor SDGs Desa dihapus');
    }
}
