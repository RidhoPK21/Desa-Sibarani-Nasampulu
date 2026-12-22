<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\LayananListRequest;
use App\Http\Requests\Api\V1\Admin\PengaduanRequest;
use App\Http\Resources\Api\V1\PengaduanResource;
use App\Models\Pengaduan;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Pengaduan\PengaduanService;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengaduanController extends ApiController
{
    public function __construct(private readonly PengaduanService $service) {}

    #[OA\Get(path: '/api/v1/admin/pengaduan', summary: 'Daftar pengaduan warga', description: 'Permission: pengaduan.view. meta.ringkasan berisi jumlah per status.', security: [['bearerAuth' => []]], tags: ['Admin - Layanan Warga'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['baru', 'diproses', 'selesai', 'ditolak']))]
    #[OA\Parameter(name: 'kategori', in: 'query', required: false, schema: new OA\Schema(type: 'string'))]
    #[OA\Parameter(name: 'dari', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date'))]
    #[OA\Parameter(name: 'sampai', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date'))]
    #[SuccessResponse(schema: 'Pengaduan', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(LayananListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list($request->filters(), $request->perPage()), PengaduanResource::class, extraMeta: ['ringkasan' => $this->service->ringkasan()]);
    }

    #[OA\Get(path: '/api/v1/admin/pengaduan/{id}', summary: 'Detail pengaduan', description: 'Permission: pengaduan.view', security: [['bearerAuth' => []]], tags: ['Admin - Layanan Warga'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Pengaduan')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Pengaduan $pengaduan): JsonResponse
    {
        return $this->successResponse(new PengaduanResource($pengaduan->load('petugas:id,name')));
    }

    #[OA\Put(path: '/api/v1/admin/pengaduan/{id}', summary: 'Tanggapi / ubah status pengaduan', description: 'Permission: pengaduan.update. Pengaduan selesai/ditolak tidak bisa dibuka kembali.', security: [['bearerAuth' => []]], tags: ['Admin - Layanan Warga'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('PengaduanTanggapanInput')]
    #[SuccessResponse(schema: 'Pengaduan', message: 'Pengaduan diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(409)]
    #[ErrorResponse(422)]
    public function update(PengaduanRequest $request, Pengaduan $pengaduan): JsonResponse
    {
        return $this->successResponse(new PengaduanResource($this->service->tanggapi($pengaduan, $request->validated(), $request->user())), 'Pengaduan diperbarui');
    }

    #[OA\Get(path: '/api/v1/admin/pengaduan/{id}/lampiran', summary: 'Unduh lampiran pengaduan', description: 'Permission: pengaduan.view. File disimpan privat.', security: [['bearerAuth' => []]], tags: ['Admin - Layanan Warga'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[OA\Response(response: 200, description: 'File lampiran', content: new OA\MediaType(mediaType: 'application/octet-stream'))]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function lampiran(Pengaduan $pengaduan): StreamedResponse
    {
        abort_unless($pengaduan->lampiran_path, 404);

        return Storage::disk(FileStorage::PRIVATE_DISK)->download($pengaduan->lampiran_path, $pengaduan->lampiran_name);
    }

    #[OA\Delete(path: '/api/v1/admin/pengaduan/{id}', summary: 'Hapus pengaduan (spam)', description: 'Permission: pengaduan.delete. Hapus permanen beserta lampiran.', security: [['bearerAuth' => []]], tags: ['Admin - Layanan Warga'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Pengaduan dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Pengaduan $pengaduan): JsonResponse
    {
        $this->service->delete($pengaduan);

        return $this->successResponse(null, 'Pengaduan dihapus');
    }
}
