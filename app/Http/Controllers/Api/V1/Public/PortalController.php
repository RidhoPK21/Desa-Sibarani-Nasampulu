<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Enums\KelompokPerangkat;
use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Requests\Api\V1\Public\PencarianRequest;
use App\Http\Resources\Api\V1\LembagaResource;
use App\Http\Resources\Api\V1\PengaturanSitusResource;
use App\Models\PerangkatDesa;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Katalog\LembagaService;
use App\Services\Situs\PencarianService;
use App\Services\Situs\PengaturanSitusService;
use App\Services\Situs\StatistikKunjunganService;
use App\Support\PublicCache;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

// kelembagaan (sotk & lembaga), pengaturan situs, statistik kunjungan, pencarian global
class PortalController extends ApiController
{
    #[OA\Get(path: '/api/v1/public/sotk', summary: 'Bagan SOTK pemerintah desa (pohon atasan-bawahan) per kelompok', tags: ['Public - Kelembagaan'])]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: ['success' => true, 'message' => 'Berhasil', 'data' => [
        'bagan' => [['id' => '9d..', 'nama' => 'J. Sibarani', 'jabatan' => 'Kepala Desa', 'kelompok' => ['value' => 'pimpinan', 'label' => 'Pimpinan'], 'foto_url' => null,
            'bawahan' => [['id' => '9e..', 'nama' => 'R. Sitorus', 'jabatan' => 'Sekretaris Desa', 'kelompok' => ['value' => 'sekretariat', 'label' => 'Sekretariat'], 'foto_url' => null, 'bawahan' => []]]]],
        'per_kelompok' => [['value' => 'pimpinan', 'label' => 'Pimpinan', 'perangkat' => [['nama' => 'J. Sibarani', 'jabatan' => 'Kepala Desa']]]],
    ]]))]
    public function sotk(): JsonResponse
    {
        return response()->json(PublicCache::remember('sotk', 'bagan', function () {
            $semua = PerangkatDesa::query()->where('is_active', true)->ordered()->get(['id', 'nama', 'jabatan', 'kelompok', 'atasan_id', 'foto', 'urutan']);
            $ids = $semua->pluck('id')->flip();
            $anak = $semua->groupBy(fn ($p) => $p->atasan_id && isset($ids[$p->atasan_id]) ? $p->atasan_id : '_akar');
            $node = function (PerangkatDesa $p) use (&$node, $anak) {
                return [
                    'id' => $p->id, 'nama' => $p->nama, 'jabatan' => $p->jabatan,
                    'kelompok' => ['value' => $p->kelompok->value, 'label' => $p->kelompok->label()],
                    'foto_url' => FileStorage::url($p->foto),
                    'bawahan' => ($anak[$p->id] ?? collect())->map($node)->values()->all(),
                ];
            };

            return self::successPayload([
                'bagan' => ($anak['_akar'] ?? collect())->map($node)->values()->all(),
                'per_kelompok' => collect(KelompokPerangkat::cases())->map(fn ($k) => [
                    'value' => $k->value, 'label' => $k->label(),
                    'perangkat' => $semua->where('kelompok', $k)->map(fn ($p) => ['nama' => $p->nama, 'jabatan' => $p->jabatan, 'foto_url' => FileStorage::url($p->foto)])->values()->all(),
                ])->filter(fn ($k) => $k['perangkat'])->values()->all(),
            ]);
        }));
    }

    #[OA\Get(path: '/api/v1/public/lembaga', summary: 'Daftar lembaga desa (BPD, LPM, PKK, Karang Taruna, dll.)', tags: ['Public - Kelembagaan'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[OA\Parameter(ref: '#/components/parameters/JenisLembaga')]
    #[SuccessResponse(schema: 'Lembaga', paginated: true)]
    #[ErrorResponse(422)]
    public function lembagaIndex(KatalogListRequest $request, LembagaService $service): JsonResponse
    {
        $build = fn () => self::paginatedPayload($service->list($request->filters(), $request->perPage(), true), LembagaResource::class);

        return response()->json($request->search() ? $build() : PublicCache::remember('lembaga', 'list:'.$request->cacheKey(), $build));
    }

    #[OA\Get(path: '/api/v1/public/lembaga/{slug}', summary: 'Detail lembaga beserta susunan pengurus', tags: ['Public - Kelembagaan'])]
    #[OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))]
    #[SuccessResponse(schema: 'Lembaga')]
    #[ErrorResponse(404)]
    public function lembagaShow(string $slug, LembagaService $service): JsonResponse
    {
        return response()->json(PublicCache::remember('lembaga', 'slug:'.md5($slug), fn () => self::successPayload(new LembagaResource($service->findPublished($slug)))));
    }

    #[OA\Get(path: '/api/v1/public/pengaturan', summary: 'Pengaturan situs: jam layanan (+ status buka saat ini), kontak penting, tautan, teks berjalan', tags: ['Public - Situs'])]
    #[SuccessResponse(schema: 'PengaturanSitus')]
    public function pengaturan(PengaturanSitusService $service): JsonResponse
    {
        $payload = PublicCache::remember('pengaturan', 'index', fn () => self::successPayload(new PengaturanSitusResource($service->get())));
        // status buka/tutup selalu dihitung ulang, tidak ikut cache
        $payload['data']['status_layanan'] = $service->statusLayanan($service->get());

        return response()->json($payload);
    }

    #[OA\Post(path: '/api/v1/public/kunjungan', summary: 'Catat satu kunjungan halaman (dipanggil frontend sekali per page view)', description: 'Pengunjung unik dihitung per hari dari hash IP + user agent; IP tidak disimpan. Dibatasi 60/menit per IP.', tags: ['Public - Situs'])]
    #[OA\Response(response: 204, description: 'Tercatat')]
    #[ErrorResponse(429)]
    public function catatKunjungan(Request $request, StatistikKunjunganService $service): JsonResponse
    {
        // bot/crawler tidak dihitung
        if (! preg_match('/bot|crawl|spider|slurp|preview|monitor|curl|wget|python|headless/i', (string) $request->userAgent())) {
            $service->catat($request->ip(), $request->userAgent());
        }

        return response()->json(null, 204);
    }

    #[OA\Get(path: '/api/v1/public/statistik-kunjungan', summary: 'Statistik pengunjung: hari ini, kemarin, minggu ini, bulan ini, total, 30 hari terakhir', tags: ['Public - Situs'])]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: ['success' => true, 'message' => 'Berhasil', 'data' => [
        'hari_ini' => ['kunjungan' => 120, 'pengunjung' => 45], 'kemarin' => ['kunjungan' => 98, 'pengunjung' => 40],
        'minggu_ini' => ['kunjungan' => 560, 'pengunjung' => 210], 'bulan_ini' => ['kunjungan' => 2300, 'pengunjung' => 880],
        'total' => ['kunjungan' => 45210, 'pengunjung' => 15022], 'harian_30_hari' => [['tanggal' => '2026-12-22', 'kunjungan' => 120, 'pengunjung' => 45]],
    ]]))]
    #[ErrorResponse(404)]
    public function statistikKunjungan(StatistikKunjunganService $service, PengaturanSitusService $pengaturan): JsonResponse
    {
        abort_unless($pengaturan->get()->tampilkan_statistik_kunjungan, 404, 'Statistik kunjungan tidak ditampilkan.');

        return $this->successResponse($service->ringkasan());
    }

    #[OA\Get(path: '/api/v1/public/cari', summary: 'Pencarian global konten publik', description: 'Mencari di berita, kegiatan, potensi, wisata, produk, lokasi, lembaga, galeri, dan dokumen PPID. Hasil dikelompokkan per jenis.', tags: ['Public - Situs'])]
    #[OA\Parameter(name: 'q', in: 'query', required: true, schema: new OA\Schema(type: 'string', minLength: 3, maxLength: 100), example: 'danau')]
    #[OA\Parameter(name: 'jenis', in: 'query', required: false, description: 'Batasi jenis, pisahkan koma', schema: new OA\Schema(type: 'string'), example: 'berita,wisata')]
    #[OA\Parameter(name: 'limit', in: 'query', required: false, description: 'Hasil per jenis (1–20, default 5)', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: ['success' => true, 'message' => 'Berhasil', 'data' => [
        'q' => 'danau', 'total' => 3,
        'hasil' => ['wisata' => [['jenis' => 'wisata', 'judul' => 'Pantai Pasir Putih', 'ringkasan' => 'Pantai di tepi Danau Toba', 'slug' => 'pantai-pasir-putih']]],
    ]]))]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function cari(PencarianRequest $request, PencarianService $service): JsonResponse
    {
        return $this->successResponse($service->cari($request->validated('q'), (int) $request->validated('limit', 5), $request->validated('jenis') ?: null));
    }
}
