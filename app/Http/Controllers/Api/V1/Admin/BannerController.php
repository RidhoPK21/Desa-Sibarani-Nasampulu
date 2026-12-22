<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\BannerRequest;
use App\Http\Requests\Api\V1\Admin\ReorderRequest;
use App\Http\Resources\Api\V1\BannerResource;
use App\Models\Banner;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Banner\BannerService;
use App\Services\Shared\ReorderService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class BannerController extends ApiController
{
    public function __construct(private readonly BannerService $service) {}

    #[OA\Get(path: '/api/v1/admin/banner', summary: 'Daftar banner (aktif & nonaktif)', description: 'Permission: banner.view', security: [['bearerAuth' => []]], tags: ['Admin - Banner'])]
    #[SuccessResponse(schema: 'Banner', list: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function index(): JsonResponse
    {
        return $this->successResponse(BannerResource::collection($this->service->list(false)));
    }

    #[OA\Post(path: '/api/v1/admin/banner', summary: 'Buat banner', description: 'Permission: banner.create. Gambar wajib (multipart).', security: [['bearerAuth' => []]], tags: ['Admin - Banner'])]
    #[RequestForm('BannerInput', 'BannerMultipartInput')]
    #[SuccessResponse(status: 201, schema: 'Banner', message: 'Banner berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(BannerRequest $request): JsonResponse
    {
        $banner = $this->service->create($request->safe()->except('gambar'), $request->file('gambar'));

        return $this->createdResponse(new BannerResource($banner), 'Banner berhasil dibuat');
    }

    #[OA\Get(path: '/api/v1/admin/banner/{id}', summary: 'Detail banner', description: 'Permission: banner.view', security: [['bearerAuth' => []]], tags: ['Admin - Banner'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Banner')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Banner $banner): JsonResponse
    {
        return $this->successResponse(new BannerResource($banner));
    }

    #[OA\Put(path: '/api/v1/admin/banner/{id}', summary: 'Ubah banner', description: 'Permission: banner.update. Ganti gambar: POST + _method=PUT.', security: [['bearerAuth' => []]], tags: ['Admin - Banner'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('BannerInput', 'BannerMultipartInput')]
    #[SuccessResponse(schema: 'Banner', message: 'Banner berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(BannerRequest $request, Banner $banner): JsonResponse
    {
        $banner = $this->service->update($banner, $request->safe()->except('gambar'), $request->file('gambar'));

        return $this->successResponse(new BannerResource($banner), 'Banner berhasil diperbarui');
    }

    #[OA\Put(path: '/api/v1/admin/banner/urutan', summary: 'Atur ulang urutan banner', description: 'Permission: banner.update', security: [['bearerAuth' => []]], tags: ['Admin - Banner'])]
    #[RequestForm('ReorderInput')]
    #[SuccessResponse(schema: 'Banner', list: true, message: 'Urutan banner diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function reorder(ReorderRequest $request, ReorderService $reorder): JsonResponse
    {
        $reorder->reorder(Banner::class, $request->validated('ids'));

        return $this->successResponse(BannerResource::collection($this->service->list(false)), 'Urutan banner diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/banner/{id}', summary: 'Hapus banner beserta gambarnya', description: 'Permission: banner.delete', security: [['bearerAuth' => []]], tags: ['Admin - Banner'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Banner berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Banner $banner): JsonResponse
    {
        $this->service->delete($banner);

        return $this->successResponse(null, 'Banner berhasil dihapus');
    }
}
