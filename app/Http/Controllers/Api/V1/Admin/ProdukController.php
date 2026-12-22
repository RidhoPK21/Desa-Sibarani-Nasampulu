<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Requests\Api\V1\Admin\ProdukRequest;
use App\Http\Resources\Api\V1\ProdukResource;
use App\Models\Produk;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Katalog\ProdukService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class ProdukController extends ApiController
{
    public function __construct(private readonly ProdukService $service) {}

    #[OA\Get(path: '/api/v1/admin/produk', summary: 'Daftar produk UMKM', description: 'Permission: produk.view', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/KategoriProduk')]
    #[OA\Parameter(ref: '#/components/parameters/Tersedia')]
    #[SuccessResponse(schema: 'Produk', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function index(KatalogListRequest $request): JsonResponse
    {
        return $this->paginatedResponse($this->service->list($request->filters(), $request->perPage(), false), ProdukResource::class);
    }

    #[OA\Post(path: '/api/v1/admin/produk', summary: 'Tambah produk UMKM', description: 'Permission: produk.create', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[RequestForm('ProdukInput', 'ProdukMultipartInput')]
    #[SuccessResponse(status: 201, schema: 'Produk', message: 'Produk UMKM berhasil dibuat')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function store(ProdukRequest $request): JsonResponse
    {
        return $this->createdResponse(new ProdukResource($this->service->create($request->safe()->except('gambar'), $request->file('gambar'))), 'Produk UMKM berhasil dibuat');
    }

    #[OA\Get(path: '/api/v1/admin/produk/{id}', summary: 'Detail produk UMKM', description: 'Permission: produk.view', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'Produk')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function show(Produk $produk): JsonResponse
    {
        return $this->successResponse(new ProdukResource($produk));
    }

    #[OA\Put(path: '/api/v1/admin/produk/{id}', summary: 'Ubah produk UMKM', description: 'Permission: produk.update. Upload file: POST + _method=PUT.', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[RequestForm('ProdukInput', 'ProdukMultipartInput')]
    #[SuccessResponse(schema: 'Produk', message: 'Produk UMKM berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    public function update(ProdukRequest $request, Produk $produk): JsonResponse
    {
        return $this->successResponse(new ProdukResource($this->service->update($produk, $request->safe()->except('gambar'), $request->file('gambar'))), 'Produk UMKM berhasil diperbarui');
    }

    #[OA\Delete(path: '/api/v1/admin/produk/{id}', summary: 'Hapus produk UMKM (soft delete)', description: 'Permission: produk.delete', security: [['bearerAuth' => []]], tags: ['Admin - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(message: 'Produk UMKM berhasil dihapus')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function destroy(Produk $produk): JsonResponse
    {
        $this->service->delete($produk);

        return $this->successResponse(null, 'Produk UMKM berhasil dihapus');
    }
}
