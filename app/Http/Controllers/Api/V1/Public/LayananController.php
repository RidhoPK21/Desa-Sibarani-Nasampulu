<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Enums\CaraMemperolehInformasi;
use App\Enums\CaraMendapatkanSalinan;
use App\Enums\KategoriPengaduan;
use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Public\LacakRequest;
use App\Http\Requests\Api\V1\Public\PengaduanSubmitRequest;
use App\Http\Requests\Api\V1\Public\PermohonanInformasiSubmitRequest;
use App\Http\Resources\Api\V1\PengaduanResource;
use App\Http\Resources\Api\V1\PermohonanInformasiResource;
use App\Models\PermohonanInformasi;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Pengaduan\PengaduanService;
use App\Services\PermohonanInformasi\PermohonanInformasiService;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

// layanan interaktif warga: pengaduan & permohonan informasi publik (tanpa login, dibatasi rate limit + honeypot)
class LayananController extends ApiController
{
    #[OA\Get(path: '/api/v1/public/layanan/referensi', summary: 'Pilihan isian form layanan warga', tags: ['Public - Layanan Warga'])]
    #[SuccessResponse(description: 'kategori_pengaduan, cara_memperoleh, cara_mendapatkan')]
    public function referensi(): JsonResponse
    {
        return $this->successResponse([
            'kategori_pengaduan' => KategoriPengaduan::options(),
            'cara_memperoleh' => CaraMemperolehInformasi::options(),
            'cara_mendapatkan' => CaraMendapatkanSalinan::options(),
        ]);
    }

    #[OA\Post(path: '/api/v1/public/pengaduan', summary: 'Kirim pengaduan warga', description: 'Dibatasi 5 kiriman/jam per IP. Simpan nomor tiket untuk melacak status.', tags: ['Public - Layanan Warga'])]
    #[RequestForm('PengaduanInput', 'PengaduanMultipartInput', 'Kirim multipart/form-data bila menyertakan lampiran.')]
    #[SuccessResponse(status: 201, schema: 'PengaduanStatus', message: 'Pengaduan berhasil dikirim')]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function kirimPengaduan(PengaduanSubmitRequest $request, PengaduanService $service): JsonResponse
    {
        $pengaduan = $service->submit($request->safe()->except(['lampiran', 'website']), $request->file('lampiran'), $request->ip(), $request->userAgent());

        return $this->createdResponse(new PengaduanResource($pengaduan), "Pengaduan berhasil dikirim. Simpan nomor tiket {$pengaduan->nomor_tiket} untuk melacak status.");
    }

    #[OA\Get(path: '/api/v1/public/pengaduan/lacak', summary: 'Lacak status pengaduan', description: 'Wajib nomor tiket + nomor HP yang sama dengan saat mengirim.', tags: ['Public - Layanan Warga'])]
    #[OA\Parameter(name: 'nomor', in: 'query', required: true, schema: new OA\Schema(type: 'string'), example: 'ADU-20261222-K7Q2MX')]
    #[OA\Parameter(name: 'telepon', in: 'query', required: true, schema: new OA\Schema(type: 'string'), example: '081234567890')]
    #[SuccessResponse(schema: 'PengaduanStatus')]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function lacakPengaduan(LacakRequest $request, PengaduanService $service): JsonResponse
    {
        $pengaduan = $service->lacak($request->validated('nomor'), $request->validated('telepon'))
            ?? throw new NotFoundHttpException('Pengaduan tidak ditemukan. Periksa nomor tiket dan nomor HP.');

        return $this->successResponse(new PengaduanResource($pengaduan));
    }

    #[OA\Post(path: '/api/v1/public/permohonan-informasi', summary: 'Ajukan permohonan informasi publik (PPID)', description: 'Batas jawaban 10 hari kerja. Dibatasi 5 kiriman/jam per IP.', tags: ['Public - Layanan Warga'])]
    #[RequestForm('PermohonanInformasiInput')]
    #[SuccessResponse(status: 201, schema: 'PermohonanInformasiStatus', message: 'Permohonan informasi diterima')]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function ajukanPermohonan(PermohonanInformasiSubmitRequest $request, PermohonanInformasiService $service): JsonResponse
    {
        $permohonan = $service->submit($request->safe()->except(['website', 'persetujuan']), $request->ip(), $request->userAgent());

        return $this->createdResponse(new PermohonanInformasiResource($permohonan),
            "Permohonan diterima dengan nomor registrasi {$permohonan->nomor_registrasi}. Jawaban paling lambat {$permohonan->batas_waktu->translatedFormat('d F Y')}.");
    }

    #[OA\Get(path: '/api/v1/public/permohonan-informasi/lacak', summary: 'Lacak status permohonan informasi', tags: ['Public - Layanan Warga'])]
    #[OA\Parameter(name: 'nomor', in: 'query', required: true, schema: new OA\Schema(type: 'string'), example: 'PPID-20261222-H3JK9P')]
    #[OA\Parameter(name: 'telepon', in: 'query', required: true, schema: new OA\Schema(type: 'string'), example: '081298765432')]
    #[SuccessResponse(schema: 'PermohonanInformasiStatus')]
    #[ErrorResponse(404)]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function lacakPermohonan(LacakRequest $request, PermohonanInformasiService $service): JsonResponse
    {
        $permohonan = $service->lacak($request->validated('nomor'), $request->validated('telepon'))
            ?? throw new NotFoundHttpException('Permohonan tidak ditemukan. Periksa nomor registrasi dan nomor HP.');

        return $this->successResponse(new PermohonanInformasiResource($permohonan));
    }

    // hanya bisa diakses lewat url bertanda tangan dari hasil pelacakan (middleware signed)
    public function unduhJawaban(PermohonanInformasi $permohonan): StreamedResponse
    {
        abort_unless($permohonan->lampiran_path && in_array($permohonan->status->value, ['dikabulkan', 'dikabulkan_sebagian'], true), 404);

        return Storage::disk(FileStorage::PRIVATE_DISK)->download($permohonan->lampiran_path, $permohonan->lampiran_name);
    }
}
