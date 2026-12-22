<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\BeritaListRequest;
use App\Http\Requests\Api\V1\Admin\BeritaRequest;
use App\Http\Requests\Api\V1\Admin\PublishRequest;
use App\Http\Resources\Api\V1\BeritaResource;
use App\Models\Berita;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Berita\BeritaService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class BeritaController extends ApiController
{
    public function __construct(private readonly BeritaService $service) {}

    #[OA\Get(path: '/api/v1/admin/berita', summary: 'Daftar berita (termasuk draft)', description: 'Permission: berita.view', security: [['bearerAuth' => []]], tags: ['Admin - Berita'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['published', 'draft']), examples: [
        new OA\Examples(example: 'published', summary: 'Hanya yang tayang', value: 'published'),
        new OA\Examples(example: 'draft', summary: 'Hanya draft', value: 'draft'),
    ])]
    #[SuccessResponse(schema: 'Berita', paginated: true, message: 'Data berhasil diambil')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(BeritaListRequest $request): JsonResponse
    {
        $filters = ['search' => $request->search(), 'status' => $request->validated('status')];

        return $this->paginatedResponse($this->service->adminList($filters, $request->perPage()), BeritaResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/berita', summary: 'Buat berita', description: 'Permission: berita.create. Tanpa berita.publish, berita disimpan sebagai draft.', security: [['bearerAuth' => []]], tags: ['Admin - Berita'])]
    #[RequestForm('BeritaInput', 'BeritaMultipartInput')]
    #[SuccessResponse(status: 201, schema: 'Berita', message: 'Berita berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(BeritaRequest $request): JsonResponse
    {
        $berita = $this->service->create($request->safe()->except('gambar'), $request->file('gambar'), $request->user());

        return $this->createdResponse(new BeritaResource($berita), 'Berita berhasil dibuat');
    }

    #[OA\Get(path: '/api/v1/admin/berita/{id}', summary: 'Detail berita', description: 'Permission: berita.view', security: [['bearerAuth' => []]], tags: ['Admin - Berita'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Berita')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Berita $berita): JsonResponse
    {
        return $this->successResponse(new BeritaResource($berita->load('author:id,name')));
    }

    #[OA\Put(path: '/api/v1/admin/berita/{id}', summary: 'Ubah berita', description: 'Permission: berita.update. Upload gambar: POST + _method=PUT (multipart).', security: [['bearerAuth' => []]], tags: ['Admin - Berita'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('BeritaInput', 'BeritaMultipartInput')]
    #[SuccessResponse(schema: 'Berita', message: 'Berita berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(BeritaRequest $request, Berita $berita): JsonResponse
    {
        $berita = $this->service->update($berita, $request->safe()->except('gambar'), $request->file('gambar'), $request->user());

        return $this->successResponse(new BeritaResource($berita), 'Berita berhasil diperbarui');
    }

    #[OA\Patch(path: '/api/v1/admin/berita/{id}/publish', summary: 'Tayangkan / tarik berita', description: 'Permission: berita.publish', security: [['bearerAuth' => []]], tags: ['Admin - Berita'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('PublishInput')]
    #[SuccessResponse(schema: 'Berita', message: 'Status tayang berita diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function publish(PublishRequest $request, Berita $berita): JsonResponse
    {
        return $this->successResponse(new BeritaResource($this->service->setPublished($berita, $request->validated())), 'Status tayang berita diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/berita/{id}', summary: 'Hapus berita (soft delete)', description: 'Permission: berita.delete', security: [['bearerAuth' => []]], tags: ['Admin - Berita'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Berita berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Berita $berita): JsonResponse
    {
        $this->service->delete($berita);

        return $this->successResponse(null, 'Berita berhasil dihapus');
    }
}
