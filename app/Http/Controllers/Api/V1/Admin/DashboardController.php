<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\BidangBelanja;
use App\Enums\JenisAnggaran;
use App\Enums\JenisDokumenPpid;
use App\Enums\JenisKegiatan;
use App\Enums\KategoriStatistik;
use App\Enums\StatusIdm;
use App\Enums\StatusKegiatan;
use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Resources\Api\V1\IdmResource;
use App\Http\Resources\Api\V1\KegiatanResource;
use App\Models\Apbdes;
use App\Models\Berita;
use App\Models\DokumenPpid;
use App\Models\Idm;
use App\Models\Kegiatan;
use App\Models\User;
use App\OpenApi\Attributes\ErrorResponse;
use App\Services\Apbdes\ApbdesSummary;
use App\Services\Dusun\DusunService;
use App\Services\Kegiatan\KegiatanService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class DashboardController extends ApiController
{
    #[OA\Get(path: '/api/v1/admin/dashboard', summary: 'Ringkasan untuk dashboard CMS', description: 'Permission: dashboard.view', security: [['bearerAuth' => []]], tags: ['Admin - Dashboard'])]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: [
        'success' => true, 'message' => 'Berhasil',
        'data' => [
            'konten' => ['berita_tayang' => 24, 'berita_draft' => 3, 'kegiatan' => 18, 'dokumen_ppid' => 40, 'pengguna_aktif' => 4],
            'penduduk' => ['jumlah_dusun' => 4, 'jumlah_kk' => 320, 'total_penduduk' => 1250, 'penduduk_laki' => 610, 'penduduk_perempuan' => 640],
            'apbdes_terkini' => ['tahun' => 2026, 'versi' => 2, 'anggaran' => ['pendapatan' => 1270000000, 'belanja' => 1250000000], 'persentase_realisasi' => ['pendapatan' => 55.1, 'belanja' => 48.2]],
            'idm_terkini' => ['tahun' => 2026, 'skor_idm' => 0.6741, 'status' => ['value' => 'berkembang', 'label' => 'Berkembang']],
            'kegiatan_mendatang' => [],
        ],
        'meta' => null, 'error_id' => null, 'errors' => null,
    ]))]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function index(DusunService $dusun, KegiatanService $kegiatan): JsonResponse
    {
        $berita = Berita::query()->selectRaw('SUM(CASE WHEN is_published = 1 THEN 1 ELSE 0 END) as tayang, SUM(CASE WHEN is_published = 0 THEN 1 ELSE 0 END) as draft')->first();
        $penduduk = $dusun->aggregate();
        unset($penduduk['statistik']);

        $apbdes = Apbdes::query()->aktif()->with('items')->orderByDesc('tahun')->first();
        $idm = Idm::query()->orderByDesc('tahun')->first();

        return $this->successResponse([
            'konten' => [
                'berita_tayang' => (int) $berita->tayang,
                'berita_draft' => (int) $berita->draft,
                'kegiatan' => Kegiatan::query()->count(),
                'dokumen_ppid' => DokumenPpid::query()->count(),
                'pengguna_aktif' => User::query()->active()->count(),
            ],
            'penduduk' => $penduduk,
            'apbdes_terkini' => $apbdes ? ['tahun' => $apbdes->tahun, 'versi' => $apbdes->versi] + ApbdesSummary::fromItems($apbdes) : null,
            'idm_terkini' => $idm ? (new IdmResource($idm))->resolve() : null,
            'kegiatan_mendatang' => KegiatanResource::collection($kegiatan->upcoming(5))->resolve(),
        ]);
    }

    #[OA\Get(path: '/api/v1/admin/referensi', summary: 'Semua opsi enum untuk dropdown form CMS', description: 'Cukup login (tanpa permission khusus).', security: [['bearerAuth' => []]], tags: ['Admin - Referensi'])]
    #[OA\Response(response: 200, description: 'Berhasil', content: new OA\JsonContent(example: [
        'success' => true, 'message' => 'Berhasil',
        'data' => [
            'jenis_kegiatan' => [['value' => 'program_kerja', 'label' => 'Program Kerja']],
            'status_kegiatan' => [['value' => 'akan_datang', 'label' => 'Akan Datang']],
            'jenis_dokumen_ppid' => [['value' => 'berkala', 'label' => 'Informasi Berkala']],
            'jenis_anggaran' => [['value' => 'belanja', 'label' => 'Belanja']],
            'bidang_belanja' => [['value' => 'pelaksanaan_pembangunan', 'label' => 'Pelaksanaan Pembangunan Desa']],
            'status_idm' => [['value' => 'maju', 'label' => 'Maju']],
            'kategori_statistik' => [['value' => 'agama', 'label' => 'Agama']],
        ],
        'meta' => null, 'error_id' => null, 'errors' => null,
    ]))]
    #[ErrorResponse(401)]
    public function referensi(): JsonResponse
    {
        return $this->successResponse([
            'jenis_kegiatan' => JenisKegiatan::options(),
            'status_kegiatan' => StatusKegiatan::options(),
            'jenis_dokumen_ppid' => JenisDokumenPpid::options(),
            'jenis_anggaran' => JenisAnggaran::options(),
            'bidang_belanja' => BidangBelanja::options(),
            'status_idm' => StatusIdm::options(),
            'kategori_statistik' => KategoriStatistik::options(),
        ]);
    }
}
