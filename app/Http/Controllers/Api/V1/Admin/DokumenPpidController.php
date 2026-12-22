<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\DokumenPpidListRequest;
use App\Http\Requests\Api\V1\Admin\DokumenPpidRequest;
use App\Http\Resources\Api\V1\DokumenPpidResource;
use App\Models\DokumenPpid;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\DokumenPpid\DokumenPpidService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class DokumenPpidController extends ApiController
{
    public function __construct(private readonly DokumenPpidService $service) {}

    #[OA\Get(path: '/api/v1/admin/dokumen-ppid', summary: 'Daftar dokumen PPID', description: 'Permission: dokumen-ppid.view', security: [['bearerAuth' => []]], tags: ['Admin - Dokumen PPID'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/JenisPpid')]
    #[OA\Parameter(ref: '#/components/parameters/Tahun')]
    #[SuccessResponse(schema: 'DokumenPpid', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(DokumenPpidListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list($request->filters(), $request->perPage(), false), DokumenPpidResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/dokumen-ppid', summary: 'Unggah dokumen PPID', description: 'Permission: dokumen-ppid.create. File wajib, jadi kirim lewat multipart/form-data.', security: [['bearerAuth' => []]], tags: ['Admin - Dokumen PPID'])]
    #[RequestForm('DokumenPpidInput', 'DokumenPpidMultipartInput', 'File wajib dikirim lewat multipart/form-data; skema JSON berisi field teks yang sama.')]
    #[SuccessResponse(status: 201, schema: 'DokumenPpid', message: 'Dokumen berhasil diunggah')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(DokumenPpidRequest $request): JsonResponse
    {
        $dokumen = $this->service->create($request->safe()->except('file'), $request->file('file'), $request->user());

        return $this->createdResponse(new DokumenPpidResource($dokumen), 'Dokumen berhasil diunggah');
    }

    #[OA\Get(path: '/api/v1/admin/dokumen-ppid/{id}', summary: 'Detail dokumen PPID', description: 'Permission: dokumen-ppid.view', security: [['bearerAuth' => []]], tags: ['Admin - Dokumen PPID'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'DokumenPpid')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(DokumenPpid $dokumenPpid): JsonResponse
    {
        return $this->successResponse(new DokumenPpidResource($dokumenPpid));
    }

    #[OA\Put(path: '/api/v1/admin/dokumen-ppid/{id}', summary: 'Ubah dokumen PPID', description: 'Permission: dokumen-ppid.update. Ganti file: POST + _method=PUT.', security: [['bearerAuth' => []]], tags: ['Admin - Dokumen PPID'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('DokumenPpidInput', 'DokumenPpidMultipartInput')]
    #[SuccessResponse(schema: 'DokumenPpid', message: 'Dokumen berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(DokumenPpidRequest $request, DokumenPpid $dokumenPpid): JsonResponse
    {
        $dokumen = $this->service->update($dokumenPpid, $request->safe()->except('file'), $request->file('file'));

        return $this->successResponse(new DokumenPpidResource($dokumen), 'Dokumen berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/dokumen-ppid/{id}', summary: 'Hapus dokumen PPID (soft delete)', description: 'Permission: dokumen-ppid.delete', security: [['bearerAuth' => []]], tags: ['Admin - Dokumen PPID'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Dokumen berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(DokumenPpid $dokumenPpid): JsonResponse
    {
        $this->service->delete($dokumenPpid);

        return $this->successResponse(null, 'Dokumen berhasil dihapus');
    }
}
