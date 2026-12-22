<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Resources\Api\V1\GaleriResource;
use App\Http\Resources\Api\V1\LokasiResource;
use App\Http\Resources\Api\V1\PotensiResource;
use App\Http\Resources\Api\V1\ProdukResource;
use App\Http\Resources\Api\V1\WisataResource;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Katalog\GaleriService;
use App\Services\Katalog\LokasiService;
use App\Services\Katalog\PotensiService;
use App\Services\Katalog\ProdukService;
use App\Services\Katalog\WisataService;
use App\Support\PublicCache;
use Closure;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

// katalog desa untuk warga & pengunjung: peta, potensi, wisata, belanja umkm, galeri (read-only, ter-cache)
class KatalogController extends ApiController
{
    #[OA\Get(path: '/api/v1/public/peta', summary: 'Semua titik peta desa (lokasi + wisata) untuk peta interaktif', tags: ['Public - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/KategoriLokasi')]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: [
        'success' => true, 'message' => 'Berhasil',
        'data' => [
            'titik' => [['id' => '9d7b...', 'tipe' => 'lokasi', 'kategori' => ['value' => 'pendidikan', 'label' => 'Pendidikan'], 'nama' => 'SD Negeri 173', 'slug' => 'sd-negeri-173', 'alamat' => 'Dusun II', 'latitude' => 2.33, 'longitude' => 99.06, 'telepon' => null, 'jam_operasional' => null, 'gambar_url' => null]],
            'kategori' => [['value' => 'pendidikan', 'label' => 'Pendidikan', 'jumlah' => 3]],
        ],
    ]))]
    #[ErrorResponse(422)]
    public function peta(KatalogListRequest $request, LokasiService $service): JsonResponse
    {
        $kategori = $request->validated('kategori');

        return $this->cached('peta', 'k:'.($kategori ?? 'semua'), fn () => self::successPayload($service->peta($kategori)));
    }

    #[OA\Get(path: '/api/v1/public/lokasi', summary: 'Daftar titik lokasi', tags: ['Public - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/KategoriLokasi')]
    #[OA\Parameter(ref: '#/components/parameters/DusunId')]
    #[SuccessResponse(schema: 'Lokasi', paginated: true)]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function lokasiIndex(KatalogListRequest $request, LokasiService $service): JsonResponse
    {
        return $this->cachedList($request, 'lokasi', fn () => self::paginatedPayload($service->list($request->filters(), $request->perPage(), true), LokasiResource::class));
    }

    #[OA\Get(path: '/api/v1/public/lokasi/{slug}', summary: 'Detail titik lokasi berdasarkan slug', tags: ['Public - Katalog Desa'])]
    #[OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))]
    #[SuccessResponse(schema: 'Lokasi')]
    #[ErrorResponse(404)]
    public function lokasiShow(string $slug, LokasiService $service): JsonResponse
    {
        return $this->cached('lokasi', 'slug:'.md5($slug), fn () => self::successPayload(new LokasiResource($service->findPublished($slug))));
    }

    #[OA\Get(path: '/api/v1/public/potensi', summary: 'Daftar potensi desa', tags: ['Public - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/KategoriPotensi')]
    #[SuccessResponse(schema: 'Potensi', paginated: true)]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function potensiIndex(KatalogListRequest $request, PotensiService $service): JsonResponse
    {
        return $this->cachedList($request, 'potensi', fn () => self::paginatedPayload($service->list($request->filters(), $request->perPage(), true), PotensiResource::class));
    }

    #[OA\Get(path: '/api/v1/public/potensi/{slug}', summary: 'Detail potensi desa berdasarkan slug', tags: ['Public - Katalog Desa'])]
    #[OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))]
    #[SuccessResponse(schema: 'Potensi')]
    #[ErrorResponse(404)]
    public function potensiShow(string $slug, PotensiService $service): JsonResponse
    {
        return $this->cached('potensi', 'slug:'.md5($slug), fn () => self::successPayload(new PotensiResource($service->findPublished($slug))));
    }

    #[OA\Get(path: '/api/v1/public/wisata', summary: 'Daftar destinasi wisata', tags: ['Public - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/Unggulan')]
    #[SuccessResponse(schema: 'Wisata', paginated: true)]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function wisataIndex(KatalogListRequest $request, WisataService $service): JsonResponse
    {
        return $this->cachedList($request, 'wisata', fn () => self::paginatedPayload($service->list($request->filters(), $request->perPage(), true), WisataResource::class));
    }

    #[OA\Get(path: '/api/v1/public/wisata/{slug}', summary: 'Detail destinasi wisata berdasarkan slug', tags: ['Public - Katalog Desa'])]
    #[OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))]
    #[SuccessResponse(schema: 'Wisata')]
    #[ErrorResponse(404)]
    public function wisataShow(string $slug, WisataService $service): JsonResponse
    {
        return $this->cached('wisata', 'slug:'.md5($slug), fn () => self::successPayload(new WisataResource($service->findPublished($slug))));
    }

    #[OA\Get(path: '/api/v1/public/produk', summary: 'Daftar produk UMKM (belanja)', tags: ['Public - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/KategoriProduk')]
    #[OA\Parameter(ref: '#/components/parameters/Tersedia')]
    #[SuccessResponse(schema: 'Produk', paginated: true)]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function produkIndex(KatalogListRequest $request, ProdukService $service): JsonResponse
    {
        return $this->cachedList($request, 'produk', fn () => self::paginatedPayload($service->list($request->filters(), $request->perPage(), true), ProdukResource::class));
    }

    #[OA\Get(path: '/api/v1/public/produk/{slug}', summary: 'Detail produk UMKM (belanja) berdasarkan slug', tags: ['Public - Katalog Desa'])]
    #[OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))]
    #[SuccessResponse(schema: 'Produk')]
    #[ErrorResponse(404)]
    public function produkShow(string $slug, ProdukService $service): JsonResponse
    {
        return $this->cached('produk', 'slug:'.md5($slug), fn () => self::successPayload(new ProdukResource($service->findPublished($slug))));
    }

    #[OA\Get(path: '/api/v1/public/galeri', summary: 'Daftar album galeri', tags: ['Public - Katalog Desa'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[SuccessResponse(schema: 'Galeri', paginated: true)]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function galeriIndex(KatalogListRequest $request, GaleriService $service): JsonResponse
    {
        return $this->cachedList($request, 'galeri', fn () => self::paginatedPayload($service->list($request->filters(), $request->perPage(), true), GaleriResource::class));
    }

    #[OA\Get(path: '/api/v1/public/galeri/{slug}', summary: 'Detail album galeri berdasarkan slug', tags: ['Public - Katalog Desa'])]
    #[OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))]
    #[SuccessResponse(schema: 'Galeri')]
    #[ErrorResponse(404)]
    public function galeriShow(string $slug, GaleriService $service): JsonResponse
    {
        return $this->cached('galeri', 'slug:'.md5($slug), fn () => self::successPayload(new GaleriResource($service->findPublished($slug))));
    }

    private function cached(string $group, string $key, Closure $build): JsonResponse
    {
        return response()->json(PublicCache::remember($group, $key, $build));
    }

    // hasil pencarian bebas tidak di-cache supaya kata kunci acak tidak membanjiri cache
    private function cachedList(KatalogListRequest $request, string $group, Closure $build): JsonResponse
    {
        return $request->search() ? response()->json($build()) : $this->cached($group, 'list:'.$request->cacheKey(), $build);
    }
}
