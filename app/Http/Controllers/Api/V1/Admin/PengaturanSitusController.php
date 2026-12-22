<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\PengaturanSitusRequest;
use App\Http\Resources\Api\V1\PengaturanSitusResource;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Situs\PengaturanSitusService;
use App\Services\Situs\StatistikKunjunganService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class PengaturanSitusController extends ApiController
{
    public function __construct(private readonly PengaturanSitusService $service) {}

    #[OA\Get(path: '/api/v1/admin/pengaturan', summary: 'Pengaturan situs', description: 'Permission: pengaturan.view', security: [['bearerAuth' => []]], tags: ['Admin - Situs'])]
    #[SuccessResponse(schema: 'PengaturanSitus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function show(): JsonResponse
    {
        return $this->successResponse(new PengaturanSitusResource($this->service->get()));
    }

    #[OA\Put(path: '/api/v1/admin/pengaturan', summary: 'Ubah pengaturan situs', description: 'Permission: pengaturan.update. Field yang tidak dikirim tidak berubah.', security: [['bearerAuth' => []]], tags: ['Admin - Situs'])]
    #[RequestForm('PengaturanSitusInput')]
    #[SuccessResponse(schema: 'PengaturanSitus', message: 'Pengaturan situs disimpan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function update(PengaturanSitusRequest $request): JsonResponse
    {
        return $this->successResponse(new PengaturanSitusResource($this->service->update($request->validated(), $request->user())), 'Pengaturan situs disimpan');
    }

    #[OA\Get(path: '/api/v1/admin/statistik-kunjungan', summary: 'Statistik kunjungan website (selalu tersedia untuk admin)', description: 'Permission: dashboard.view', security: [['bearerAuth' => []]], tags: ['Admin - Situs'])]
    #[OA\Response(response: 200, description: 'Sama seperti /public/statistik-kunjungan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function statistikKunjungan(StatistikKunjunganService $service): JsonResponse
    {
        return $this->successResponse($service->ringkasan());
    }
}
