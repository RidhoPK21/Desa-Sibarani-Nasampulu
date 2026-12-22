<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\ApbdesRequest;
use App\Http\Requests\Api\V1\Admin\TahunListRequest;
use App\Http\Resources\Api\V1\ApbdesResource;
use App\Models\Apbdes;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Apbdes\ApbdesService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class ApbdesController extends ApiController
{
    public function __construct(private readonly ApbdesService $service) {}

    #[OA\Get(path: '/api/v1/admin/apbdes', summary: 'Daftar APBDes semua tahun & versi (dengan ringkasan total)', description: 'Permission: apbdes.view', security: [['bearerAuth' => []]], tags: ['Admin - APBDes'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Tahun')]
    #[SuccessResponse(schema: 'Apbdes', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(TahunListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->adminList($request->tahun(), $request->perPage()), ApbdesResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/apbdes', summary: 'Buat APBDes awal (versi 1) untuk satu tahun', description: 'Permission: apbdes.create', security: [['bearerAuth' => []]], tags: ['Admin - APBDes'])]
    #[RequestForm('ApbdesCreateInput')]
    #[SuccessResponse(status: 201, schema: 'Apbdes', message: 'APBDes berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(ApbdesRequest $request): JsonResponse
    {
        return $this->createdResponse(new ApbdesResource($this->service->create($request->validated(), $request->user())), 'APBDes berhasil dibuat');
    }

    #[OA\Get(path: '/api/v1/admin/apbdes/{id}', summary: 'Detail APBDes beserta rincian & ringkasan per bidang', description: 'Permission: apbdes.view', security: [['bearerAuth' => []]], tags: ['Admin - APBDes'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Apbdes')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Apbdes $apbdes): JsonResponse
    {
        return $this->successResponse(new ApbdesResource($this->service->detail($apbdes)));
    }

    #[OA\Put(path: '/api/v1/admin/apbdes/{id}', summary: 'Koreksi APBDes di versi yang sama (mis. update realisasi)', description: 'Permission: apbdes.update', security: [['bearerAuth' => []]], tags: ['Admin - APBDes'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('ApbdesUpdateInput')]
    #[SuccessResponse(schema: 'Apbdes', message: 'APBDes berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(ApbdesRequest $request, Apbdes $apbdes): JsonResponse
    {
        return $this->successResponse(new ApbdesResource($this->service->update($apbdes, $request->validated())), 'APBDes berhasil diperbarui');
    }

    #[OA\Post(path: '/api/v1/admin/apbdes/{id}/perubahan', summary: 'Terbitkan APBDes Perubahan (versi baru) dari versi aktif', description: 'Permission: apbdes.update. Versi lama tetap tersimpan sebagai riwayat.', security: [['bearerAuth' => []]], tags: ['Admin - APBDes'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('ApbdesRevisionInput')]
    #[SuccessResponse(status: 201, schema: 'Apbdes', message: 'APBDes Perubahan berhasil diterbitkan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(409)]
    #[ErrorResponse(422)]
    public function revise(ApbdesRequest $request, Apbdes $apbdes): JsonResponse
    {
        $baru = $this->service->revise($apbdes, $request->validated(), $request->user());

        return $this->createdResponse(new ApbdesResource($baru), 'APBDes Perubahan berhasil diterbitkan');
    }

    #[OA\Patch(path: '/api/v1/admin/apbdes/{id}/aktifkan', summary: 'Jadikan versi ini sebagai versi aktif tahun tersebut', description: 'Permission: apbdes.update', security: [['bearerAuth' => []]], tags: ['Admin - APBDes'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Apbdes', message: 'Versi APBDes diaktifkan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function activate(Apbdes $apbdes): JsonResponse
    {
        return $this->successResponse(new ApbdesResource($this->service->activate($apbdes)), 'Versi APBDes diaktifkan');
    }

    #[OA\Delete(path: '/api/v1/admin/apbdes/{id}', summary: 'Hapus satu versi APBDes', description: 'Permission: apbdes.delete. Jika versi aktif dihapus, versi tertinggi tersisa otomatis aktif.', security: [['bearerAuth' => []]], tags: ['Admin - APBDes'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'APBDes berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Apbdes $apbdes): JsonResponse
    {
        $this->service->delete($apbdes);

        return $this->successResponse(null, 'APBDes berhasil dihapus');
    }
}
