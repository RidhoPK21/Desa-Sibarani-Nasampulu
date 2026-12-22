<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\DokumenPpidListRequest;
use App\Http\Requests\Api\V1\Admin\KegiatanListRequest;
use App\Http\Requests\Api\V1\ListRequest;
use App\Http\Resources\Api\V1\ApbdesResource;
use App\Http\Resources\Api\V1\BannerResource;
use App\Http\Resources\Api\V1\BeritaResource;
use App\Http\Resources\Api\V1\DokumenPpidResource;
use App\Http\Resources\Api\V1\DusunResource;
use App\Http\Resources\Api\V1\IdmResource;
use App\Http\Resources\Api\V1\KegiatanResource;
use App\Http\Resources\Api\V1\PerangkatDesaResource;
use App\Http\Resources\Api\V1\ProfilDesaResource;
use App\Models\Berita;
use App\Models\Idm;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Apbdes\ApbdesService;
use App\Services\Banner\BannerService;
use App\Services\Berita\BeritaService;
use App\Services\DokumenPpid\DokumenPpidService;
use App\Services\Dusun\DusunService;
use App\Services\Kegiatan\KegiatanService;
use App\Services\PerangkatDesa\PerangkatDesaService;
use App\Services\ProfilDesa\ProfilDesaService;
use App\Support\PublicCache;
use Closure;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

// semua endpoint warga: read-only, hanya data terpublikasi, response di-cache per modul dan otomatis dibuang saat data berubah
class PublicController extends ApiController
{
    #[OA\Get(path: '/api/v1/public/beranda', summary: 'Data ringkas halaman beranda (1 request)', tags: ['Public'])]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: [
        'success' => true, 'message' => 'Berhasil',
        'data' => [
            'profil' => ['nama_desa' => 'Desa Sibarani Nasampulu', 'kata_sambutan' => '<p>Horas!</p>', 'nama_kepala_desa' => 'Bapak Sibarani'],
            'banner' => [], 'berita_terbaru' => [], 'kegiatan_mendatang' => [],
            'penduduk' => ['jumlah_dusun' => 4, 'jumlah_kk' => 320, 'total_penduduk' => 1250, 'penduduk_laki' => 610, 'penduduk_perempuan' => 640],
            'idm_terkini' => null,
        ],
        'meta' => null, 'error_id' => null, 'errors' => null,
    ]))]
    #[ErrorResponse(429)]
    public function beranda(ProfilDesaService $profil, BannerService $banner, BeritaService $berita, KegiatanService $kegiatan, DusunService $dusun): JsonResponse
    {
        return $this->cached('beranda', 'index', function () use ($profil, $banner, $kegiatan, $dusun) {
            $penduduk = $dusun->aggregate();
            unset($penduduk['statistik']);
            $idm = Idm::query()->orderByDesc('tahun')->first();

            return self::successPayload([
                'profil' => (new ProfilDesaResource($profil->get()))->resolve(),
                'banner' => BannerResource::collection($banner->list(true))->resolve(),
                'berita_terbaru' => BeritaResource::collection(
                    Berita::query()->published()->with('author:id,name')->orderByDesc('published_at')->limit(6)->get()
                )->resolve(),
                'kegiatan_mendatang' => KegiatanResource::collection($kegiatan->upcoming(6))->resolve(),
                'penduduk' => $penduduk,
                'idm_terkini' => $idm ? (new IdmResource($idm))->resolve() : null,
            ]);
        });
    }

    #[OA\Get(path: '/api/v1/public/profil', summary: 'Profil desa (identitas, sejarah, visi-misi, sambutan)', tags: ['Public'])]
    #[SuccessResponse(schema: 'ProfilDesa')]
    #[ErrorResponse(429)]
    public function profil(ProfilDesaService $service): JsonResponse
    {
        return $this->cached('profil', 'show', fn () => self::successPayload(new ProfilDesaResource($service->get())));
    }

    #[OA\Get(path: '/api/v1/public/perangkat-desa', summary: 'Perangkat desa aktif (struktur organisasi)', tags: ['Public'])]
    #[SuccessResponse(schema: 'PerangkatDesa', list: true)]
    #[ErrorResponse(429)]
    public function perangkatDesa(PerangkatDesaService $service): JsonResponse
    {
        return $this->cached('perangkat-desa', 'index', fn () => self::successPayload(PerangkatDesaResource::collection($service->list(true))));
    }

    #[OA\Get(path: '/api/v1/public/banner', summary: 'Banner/slider aktif', tags: ['Public'])]
    #[SuccessResponse(schema: 'Banner', list: true)]
    #[ErrorResponse(429)]
    public function banner(BannerService $service): JsonResponse
    {
        return $this->cached('banner', 'index', fn () => self::successPayload(BannerResource::collection($service->list(true))));
    }

    #[OA\Get(path: '/api/v1/public/berita', summary: 'Daftar berita yang sudah tayang', tags: ['Public'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[SuccessResponse(schema: 'Berita', paginated: true)]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function beritaIndex(ListRequest $request, BeritaService $service): JsonResponse
    {
        return $this->cachedList($request, 'berita', fn () => self::paginatedPayload($service->publicList($request->search(), $request->perPage()), BeritaResource::class));
    }

    #[OA\Get(path: '/api/v1/public/berita/{slug}', summary: 'Detail berita berdasarkan slug', tags: ['Public'])]
    #[OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'), example: 'gotong-royong-membersihkan-pantai-sibarani')]
    #[SuccessResponse(schema: 'Berita')]
    #[ErrorResponse(404)]
    #[ErrorResponse(429)]
    public function beritaShow(string $slug, BeritaService $service): JsonResponse
    {
        return $this->cached('berita', 'slug:'.md5($slug), fn () => self::successPayload(new BeritaResource($service->findPublished($slug))));
    }

    #[OA\Get(path: '/api/v1/public/kegiatan', summary: 'Daftar kegiatan desa', tags: ['Public'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/JenisKegiatan')]
    #[OA\Parameter(ref: '#/components/parameters/StatusKegiatan')]
    #[SuccessResponse(schema: 'Kegiatan', paginated: true)]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function kegiatanIndex(KegiatanListRequest $request, KegiatanService $service): JsonResponse
    {
        return $this->cachedList($request, 'kegiatan', fn () => self::paginatedPayload($service->list($request->filters(), $request->perPage(), true), KegiatanResource::class));
    }

    #[OA\Get(path: '/api/v1/public/kegiatan/{slug}', summary: 'Detail kegiatan berdasarkan slug', tags: ['Public'])]
    #[OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'), example: 'penyaluran-blt-dana-desa-tahap-i')]
    #[SuccessResponse(schema: 'Kegiatan')]
    #[ErrorResponse(404)]
    #[ErrorResponse(429)]
    public function kegiatanShow(string $slug, KegiatanService $service): JsonResponse
    {
        return $this->cached('kegiatan', 'slug:'.md5($slug), fn () => self::successPayload(new KegiatanResource($service->findPublished($slug))));
    }

    #[OA\Get(path: '/api/v1/public/dokumen-ppid', summary: 'Daftar dokumen informasi publik (PPID)', tags: ['Public'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/JenisPpid')]
    #[OA\Parameter(ref: '#/components/parameters/Tahun')]
    #[SuccessResponse(schema: 'DokumenPpid', paginated: true)]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function dokumenIndex(DokumenPpidListRequest $request, DokumenPpidService $service): JsonResponse
    {
        return $this->cachedList($request, 'dokumen-ppid', fn () => self::paginatedPayload($service->list($request->filters(), $request->perPage(), true), DokumenPpidResource::class));
    }

    #[OA\Get(path: '/api/v1/public/dokumen-ppid/{id}', summary: 'Detail dokumen PPID', tags: ['Public'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'DokumenPpid')]
    #[ErrorResponse(404)]
    #[ErrorResponse(429)]
    public function dokumenShow(string $id, DokumenPpidService $service): JsonResponse
    {
        return $this->cached('dokumen-ppid', 'id:'.$id, fn () => self::successPayload(new DokumenPpidResource($service->findPublished($id))));
    }

    #[OA\Get(path: '/api/v1/public/apbdes', summary: 'Daftar tahun APBDes (versi aktif) beserta ringkasan', tags: ['Public'])]
    #[SuccessResponse(schema: 'Apbdes', list: true)]
    #[ErrorResponse(429)]
    public function apbdesIndex(ApbdesService $service): JsonResponse
    {
        return $this->cached('apbdes', 'index', fn () => self::successPayload(ApbdesResource::collection($service->activeYears())));
    }

    #[OA\Get(path: '/api/v1/public/apbdes/{tahun}', summary: 'Detail APBDes aktif satu tahun (rincian + ringkasan per bidang)', tags: ['Public'])]
    #[OA\Parameter(name: 'tahun', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 2026)]
    #[SuccessResponse(schema: 'Apbdes')]
    #[ErrorResponse(404)]
    #[ErrorResponse(429)]
    public function apbdesShow(int $tahun, ApbdesService $service): JsonResponse
    {
        return $this->cached('apbdes', 'tahun:'.$tahun, fn () => self::successPayload(new ApbdesResource($service->activeByYear($tahun))));
    }

    #[OA\Get(path: '/api/v1/public/apbdes/{tahun}/riwayat', summary: 'Riwayat versi APBDes (murni & perubahan) satu tahun', tags: ['Public'])]
    #[OA\Parameter(name: 'tahun', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 2026)]
    #[SuccessResponse(schema: 'Apbdes', list: true)]
    #[ErrorResponse(429)]
    public function apbdesRiwayat(int $tahun, ApbdesService $service): JsonResponse
    {
        return $this->cached('apbdes', 'riwayat:'.$tahun, fn () => self::successPayload(ApbdesResource::collection($service->history($tahun))));
    }

    #[OA\Get(path: '/api/v1/public/idm', summary: 'Riwayat Indeks Desa Membangun', tags: ['Public'])]
    #[SuccessResponse(schema: 'Idm', list: true)]
    #[ErrorResponse(429)]
    public function idm(): JsonResponse
    {
        return $this->cached('idm', 'index', fn () => self::successPayload(IdmResource::collection(Idm::query()->orderByDesc('tahun')->get())));
    }

    #[OA\Get(path: '/api/v1/public/dusun', summary: 'Data penduduk per dusun beserta statistik', tags: ['Public'])]
    #[SuccessResponse(schema: 'Dusun', list: true)]
    #[ErrorResponse(429)]
    public function dusun(DusunService $service): JsonResponse
    {
        return $this->cached('dusun', 'index', fn () => self::successPayload(DusunResource::collection($service->list())));
    }

    #[OA\Get(path: '/api/v1/public/statistik-penduduk', summary: 'Agregat statistik penduduk seluruh desa (infografis)', tags: ['Public'])]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: [
        'success' => true, 'message' => 'Berhasil',
        'data' => [
            'jumlah_dusun' => 4, 'jumlah_kk' => 320, 'penduduk_laki' => 610, 'penduduk_perempuan' => 640, 'total_penduduk' => 1250,
            'statistik' => ['agama' => ['label' => 'Agama', 'data' => [['label' => 'Kristen Protestan', 'jumlah' => 1100]]]],
        ],
        'meta' => null, 'error_id' => null, 'errors' => null,
    ]))]
    #[ErrorResponse(429)]
    public function statistikPenduduk(DusunService $service): JsonResponse
    {
        return $this->cached('dusun', 'agregat', fn () => self::successPayload($service->aggregate()));
    }

    private function cached(string $group, string $key, Closure $build): JsonResponse
    {
        return response()->json(PublicCache::remember($group, $key, $build));
    }

    // hasil pencarian bebas tidak di-cache supaya kata kunci acak tidak membanjiri cache
    private function cachedList(ListRequest $request, string $group, Closure $build): JsonResponse
    {
        if ($request->search()) {
            return response()->json($build());
        }

        return $this->cached($group, 'list:'.$request->cacheKey(), $build);
    }
}
