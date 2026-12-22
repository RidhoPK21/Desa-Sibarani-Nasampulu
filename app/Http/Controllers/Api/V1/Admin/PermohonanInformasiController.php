<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\LayananListRequest;
use App\Http\Requests\Api\V1\Admin\PermohonanInformasiRequest;
use App\Http\Resources\Api\V1\PermohonanInformasiResource;
use App\Models\PermohonanInformasi;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\PermohonanInformasi\PermohonanInformasiService;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PermohonanInformasiController extends ApiController
{
    public function __construct(private readonly PermohonanInformasiService $service) {}

    #[OA\Get(path: '/api/v1/admin/permohonan-informasi', summary: 'Daftar permohonan informasi publik', description: 'Permission: permohonan-informasi.view. meta.ringkasan berisi jumlah per status + terlambat.', security: [['bearerAuth' => []]], tags: ['Admin - Layanan Warga'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['diterima', 'diproses', 'dikabulkan', 'dikabulkan_sebagian', 'ditolak']))]
    #[OA\Parameter(name: 'terlambat', description: 'Hanya yang melewati batas waktu', in: 'query', required: false, schema: new OA\Schema(type: 'boolean'))]
    #[SuccessResponse(schema: 'PermohonanInformasi', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(LayananListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list($request->filters(), $request->perPage()), PermohonanInformasiResource::class, extraMeta: ['ringkasan' => $this->service->ringkasan()]);
    }

    #[OA\Get(path: '/api/v1/admin/permohonan-informasi/{id}', summary: 'Detail permohonan informasi', description: 'Permission: permohonan-informasi.view', security: [['bearerAuth' => []]], tags: ['Admin - Layanan Warga'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'PermohonanInformasi')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(PermohonanInformasi $permohonan): JsonResponse
    {
        return $this->successResponse(new PermohonanInformasiResource($permohonan->load('petugas:id,name')));
    }

    #[OA\Put(path: '/api/v1/admin/permohonan-informasi/{id}', summary: 'Proses permohonan informasi', description: 'Permission: permohonan-informasi.update. Lampiran jawaban: POST + _method=PUT (multipart). Keputusan final tidak bisa diubah.', security: [['bearerAuth' => []]], tags: ['Admin - Layanan Warga'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('PermohonanInformasiProsesInput', 'PermohonanInformasiProsesMultipartInput')]
    #[SuccessResponse(schema: 'PermohonanInformasi', message: 'Permohonan diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(409)]
    #[ErrorResponse(422)]
    public function update(PermohonanInformasiRequest $request, PermohonanInformasi $permohonan): JsonResponse
    {
        $permohonan = $this->service->proses($permohonan, $request->safe()->except('lampiran'), $request->file('lampiran'), $request->user());

        return $this->successResponse(new PermohonanInformasiResource($permohonan), 'Permohonan diperbarui');
    }

    #[OA\Get(path: '/api/v1/admin/permohonan-informasi/{id}/lampiran', summary: 'Unduh lampiran jawaban', description: 'Permission: permohonan-informasi.view', security: [['bearerAuth' => []]], tags: ['Admin - Layanan Warga'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[OA\Response(response: 200, description: 'File lampiran', content: new OA\MediaType(mediaType: 'application/octet-stream'))]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function lampiran(PermohonanInformasi $permohonan): StreamedResponse
    {
        abort_unless($permohonan->lampiran_path, 404);

        return Storage::disk(FileStorage::PRIVATE_DISK)->download($permohonan->lampiran_path, $permohonan->lampiran_name);
    }

    #[OA\Delete(path: '/api/v1/admin/permohonan-informasi/{id}', summary: 'Hapus permohonan (spam)', description: 'Permission: permohonan-informasi.delete', security: [['bearerAuth' => []]], tags: ['Admin - Layanan Warga'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Permohonan dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(PermohonanInformasi $permohonan): JsonResponse
    {
        $this->service->delete($permohonan);

        return $this->successResponse(null, 'Permohonan dihapus');
    }
}
