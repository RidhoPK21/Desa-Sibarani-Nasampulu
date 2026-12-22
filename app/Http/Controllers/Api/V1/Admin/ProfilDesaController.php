<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\ProfilDesaRequest;
use App\Http\Resources\Api\V1\ProfilDesaResource;
use App\Models\ProfilDesa;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\ProfilDesa\ProfilDesaService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class ProfilDesaController extends ApiController
{
    public function __construct(private readonly ProfilDesaService $service) {}

    #[OA\Get(path: '/api/v1/admin/profil-desa', summary: 'Ambil profil desa', description: 'Permission: profil-desa.view', security: [['bearerAuth' => []]], tags: ['Admin - Profil Desa'])]
    #[SuccessResponse(schema: 'ProfilDesa')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function show(): JsonResponse
    {
        return $this->successResponse(new ProfilDesaResource($this->service->get()));
    }

    #[OA\Put(path: '/api/v1/admin/profil-desa', summary: 'Ubah profil desa (identitas, visi-misi, sambutan, gambar)', description: 'Permission: profil-desa.update. Upload gambar: POST + _method=PUT (multipart).', security: [['bearerAuth' => []]], tags: ['Admin - Profil Desa'])]
    #[RequestForm('ProfilDesaInput', 'ProfilDesaMultipartInput')]
    #[SuccessResponse(schema: 'ProfilDesa', message: 'Profil desa berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function update(ProfilDesaRequest $request): JsonResponse
    {
        $images = [];
        foreach (ProfilDesa::IMAGE_FIELDS as $field) {
            $images[$field] = $request->file($field);
        }

        $profil = $this->service->update($request->safe()->except(ProfilDesa::IMAGE_FIELDS), $images, $request->user());

        return $this->successResponse(new ProfilDesaResource($profil), 'Profil desa berhasil diperbarui');
    }
}
