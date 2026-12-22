<?php

namespace App\Http\Resources\Api\V1;

use App\Models\PermohonanInformasi;
use App\Support\Layanan;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\URL;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PermohonanInformasiStatus',
    description: 'Tampilan publik (pelacakan)',
    properties: [
        new OA\Property(property: 'nomor_registrasi', type: 'string', example: 'PPID-20261222-H3JK9P'),
        new OA\Property(property: 'nama', type: 'string', example: 'H***** S******'),
        new OA\Property(property: 'rincian_informasi', type: 'string'),
        new OA\Property(property: 'status', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'batas_waktu', type: 'string', format: 'date', example: '2027-01-05'),
        new OA\Property(property: 'diperpanjang', type: 'boolean'),
        new OA\Property(property: 'jawaban', type: 'string', nullable: true),
        new OA\Property(property: 'alasan_penolakan', type: 'string', nullable: true),
        new OA\Property(property: 'selesai_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
    ]
)]
#[OA\Schema(
    schema: 'PermohonanInformasi',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/PermohonanInformasiStatus'),
        new OA\Schema(properties: [
            new OA\Property(property: 'id', type: 'string', format: 'uuid'),
            new OA\Property(property: 'nomor_identitas', description: 'Disamarkan', type: 'string', example: '1212********0001'),
            new OA\Property(property: 'alamat', type: 'string'),
            new OA\Property(property: 'pekerjaan', type: 'string', nullable: true),
            new OA\Property(property: 'telepon', type: 'string'),
            new OA\Property(property: 'email', type: 'string', nullable: true),
            new OA\Property(property: 'tujuan_penggunaan', type: 'string'),
            new OA\Property(property: 'cara_memperoleh', ref: '#/components/schemas/Option'),
            new OA\Property(property: 'cara_mendapatkan', ref: '#/components/schemas/Option'),
            new OA\Property(property: 'terlambat', type: 'boolean'),
            new OA\Property(property: 'lampiran', type: 'object', nullable: true),
            new OA\Property(property: 'catatan_internal', type: 'string', nullable: true),
            new OA\Property(property: 'petugas', type: 'string', nullable: true),
        ]),
    ]
)]
/** @mixin PermohonanInformasi */
class PermohonanInformasiResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $petugas = $request->routeIs('admin.*', 'cms.*');
        $opt = fn ($e) => ['value' => $e->value, 'label' => $e->label()];

        return [
            'id' => $this->when($petugas, $this->id),
            'nomor_registrasi' => $this->nomor_registrasi,
            'nama' => $petugas ? $this->nama : Layanan::samarkanNama($this->nama),
            'nomor_identitas' => $this->when($petugas, fn () => $this->nomorIdentitasSamaran()),
            'alamat' => $this->when($petugas, $this->alamat),
            'pekerjaan' => $this->when($petugas, $this->pekerjaan),
            'telepon' => $this->when($petugas, $this->telepon),
            'email' => $this->when($petugas, $this->email),
            'rincian_informasi' => $this->rincian_informasi,
            'tujuan_penggunaan' => $this->when($petugas, $this->tujuan_penggunaan),
            'cara_memperoleh' => $this->when($petugas, fn () => $opt($this->cara_memperoleh)),
            'cara_mendapatkan' => $this->when($petugas, fn () => $opt($this->cara_mendapatkan)),
            'status' => $opt($this->status),
            'batas_waktu' => $this->batas_waktu?->toDateString(),
            'diperpanjang' => $this->diperpanjang,
            'terlambat' => $this->when($petugas, fn () => $this->isTerlambat()),
            'jawaban' => $this->jawaban,
            'alasan_penolakan' => $this->alasan_penolakan,
            'lampiran' => $this->when($petugas && $this->lampiran_path, fn () => [
                'nama' => $this->lampiran_name,
                'mime' => $this->lampiran_mime,
                'ukuran' => $this->lampiran_size,
                'url' => route('admin.permohonan-informasi.lampiran', $this->resource),
            ]),
            // pemohon yang lolos verifikasi pelacakan mendapat tautan unduh bertanda tangan, berlaku 30 menit
            'lampiran_url' => $this->when(! $petugas && $this->lampiran_path && in_array($this->status->value, ['dikabulkan', 'dikabulkan_sebagian'], true),
                fn () => URL::temporarySignedRoute('public.permohonan-informasi.lampiran', now()->addMinutes(30), ['permohonan' => $this->id])),
            'catatan_internal' => $this->when($petugas, $this->catatan_internal),
            'petugas' => $this->when($petugas, fn () => $this->petugas?->name),
            'selesai_at' => $this->selesai_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
