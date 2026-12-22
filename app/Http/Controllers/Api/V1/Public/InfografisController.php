<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\InfografisListRequest;
use App\OpenApi\Attributes\ErrorResponse;
use App\Services\Infografis\InfografisService;
use App\Support\PublicCache;
use Closure;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

// halaman infografis desa: tiap endpoint mengembalikan satu payload siap pakai untuk grafik (tahun default = data terbaru)
class InfografisController extends ApiController
{
    #[OA\Get(path: '/api/v1/public/infografis/penduduk', summary: 'Infografis penduduk: total, wajib pilih, penduduk sementara, statistik kategori, mutasi bulanan', tags: ['Public - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Tahun')]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: ['success' => true, 'message' => 'Berhasil', 'data' => [
        'total_penduduk' => 1250, 'jumlah_kk' => 340, 'penduduk_laki' => 610, 'penduduk_perempuan' => 640,
        'wajib_pilih' => ['laki' => 420, 'perempuan' => 455, 'total' => 875], 'penduduk_sementara' => 18,
        'statistik' => ['agama' => ['label' => 'Agama', 'data' => [['label' => 'Kristen Protestan', 'jumlah' => 990]]]],
        'mutasi' => ['tahun' => 2026, 'tahun_tersedia' => [2026, 2025], 'total' => ['lahir' => ['laki' => 9, 'perempuan' => 11, 'total' => 20]],
            'pertumbuhan_alami' => 12, 'migrasi_neto' => -3, 'per_bulan' => [['bulan' => 1, 'lahir' => 2, 'meninggal' => 1, 'datang' => 0, 'pindah' => 1]]],
    ]]))]
    #[ErrorResponse(422)]
    public function penduduk(InfografisListRequest $request, InfografisService $service): JsonResponse
    {
        return $this->cached('penduduk', $request, fn (?int $t) => $service->publikPenduduk($t));
    }

    #[OA\Get(path: '/api/v1/public/infografis/bansos', summary: 'Infografis bantuan sosial per tahun', tags: ['Public - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Tahun')]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: ['success' => true, 'message' => 'Berhasil', 'data' => [
        'tahun' => 2026, 'tahun_tersedia' => [2026, 2025],
        'ringkasan' => ['jumlah_program' => 5, 'jumlah_penerima' => 310, 'total_anggaran' => 1250000000],
        'per_sumber_dana' => [['value' => 'apbn', 'label' => 'APBN', 'jumlah_penerima' => 220, 'total_anggaran' => 900000000]],
        'program' => [['jenis' => ['value' => 'pkh', 'label' => 'Program Keluarga Harapan (PKH)'], 'nama_program' => 'PKH 2026', 'sumber_dana' => ['value' => 'apbn', 'label' => 'APBN'], 'jumlah_penerima' => 80, 'nilai_per_penerima' => 3000000, 'total_anggaran' => 240000000]],
        'tren' => [['tahun' => 2025, 'jumlah_penerima' => 295, 'total_anggaran' => 1100000000]],
    ]]))]
    #[ErrorResponse(422)]
    public function bansos(InfografisListRequest $request, InfografisService $service): JsonResponse
    {
        return $this->cached('bansos', $request, fn (?int $t) => $service->publikBansos($t));
    }

    #[OA\Get(path: '/api/v1/public/infografis/stunting', summary: 'Infografis stunting: rekap desa, per dusun, dan tren prevalensi', tags: ['Public - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Tahun')]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: ['success' => true, 'message' => 'Berhasil', 'data' => [
        'tahun' => 2026, 'tahun_tersedia' => [2026, 2025],
        'desa' => ['jumlah_balita' => 120, 'balita_stunting' => 14, 'prevalensi_stunting' => 11.67, 'prevalensi_wasting' => 4.17],
        'per_dusun' => [['dusun' => 'Dusun I', 'jumlah_balita' => 30, 'balita_stunting' => 4, 'prevalensi_stunting' => 13.33]],
        'tren' => [['tahun' => 2025, 'balita_stunting' => 18, 'jumlah_balita' => 118, 'prevalensi_stunting' => 15.25]],
    ]]))]
    #[ErrorResponse(422)]
    public function stunting(InfografisListRequest $request, InfografisService $service): JsonResponse
    {
        return $this->cached('stunting', $request, fn (?int $t) => $service->publikStunting($t));
    }

    #[OA\Get(path: '/api/v1/public/infografis/sdgs', summary: 'Infografis SDGs Desa: skor 18 tujuan dan tren rata-rata', tags: ['Public - Infografis'])]
    #[OA\Parameter(ref: '#/components/parameters/Tahun')]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: ['success' => true, 'message' => 'Berhasil', 'data' => [
        'tahun' => 2026, 'rata_rata' => 58.42, 'tahun_tersedia' => [2026, 2025],
        'tujuan' => [['tujuan' => 1, 'nama' => 'Desa Tanpa Kemiskinan', 'skor' => 62.5, 'kategori' => 'cukup']],
        'tren' => [['tahun' => 2025, 'rata_rata' => 54.1], ['tahun' => 2026, 'rata_rata' => 58.42]],
    ]]))]
    #[ErrorResponse(422)]
    public function sdgs(InfografisListRequest $request, InfografisService $service): JsonResponse
    {
        return $this->cached('sdgs', $request, fn (?int $t) => $service->publikSdgs($t));
    }

    private function cached(string $jenis, InfografisListRequest $request, Closure $build): JsonResponse
    {
        $tahun = $request->filters()['tahun'];

        return response()->json(PublicCache::remember('infografis', "{$jenis}:".($tahun ?? 'terbaru'), fn () => self::successPayload($build($tahun))));
    }
}
