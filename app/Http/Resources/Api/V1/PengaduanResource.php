<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Pengaduan;
use App\Support\Layanan;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PengaduanStatus',
    description: 'Tampilan publik (pelacakan): tanpa data kontak, nama disamarkan',
    properties: [
        new OA\Property(property: 'nomor_tiket', type: 'string', example: 'ADU-20261222-K7Q2MX'),
        new OA\Property(property: 'nama', type: 'string', example: 'R******** S******'),
        new OA\Property(property: 'kategori', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'judul', type: 'string', example: 'Lampu jalan Dusun II padam'),
        new OA\Property(property: 'status', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'tanggapan', type: 'string', nullable: true, example: 'Perbaikan dijadwalkan Kamis.'),
        new OA\Property(property: 'ditanggapi_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'selesai_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-12-22T08:00:00+07:00'),
    ]
)]
#[OA\Schema(
    schema: 'Pengaduan',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/PengaduanStatus'),
        new OA\Schema(properties: [
            new OA\Property(property: 'id', type: 'string', format: 'uuid'),
            new OA\Property(property: 'telepon', type: 'string', example: '081234567890'),
            new OA\Property(property: 'email', type: 'string', nullable: true),
            new OA\Property(property: 'isi', type: 'string'),
            new OA\Property(property: 'lokasi', type: 'string', nullable: true),
            new OA\Property(property: 'lampiran', type: 'object', nullable: true, properties: [
                new OA\Property(property: 'nama', type: 'string', example: 'foto-lampu.webp'),
                new OA\Property(property: 'mime', type: 'string', example: 'image/webp'),
                new OA\Property(property: 'ukuran', type: 'integer', example: 120334),
                new OA\Property(property: 'url', description: 'Unduh dengan bearer token', type: 'string'),
            ]),
            new OA\Property(property: 'catatan_internal', type: 'string', nullable: true),
            new OA\Property(property: 'petugas', type: 'string', nullable: true, example: 'Administrator Desa'),
        ]),
    ]
)]
/** @mixin Pengaduan */
class PengaduanResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $petugas = $request->routeIs('admin.*', 'cms.*');

        return [
            'id' => $this->when($petugas, $this->id),
            'nomor_tiket' => $this->nomor_tiket,
            'nama' => $petugas ? $this->nama : Layanan::samarkanNama($this->nama),
            'telepon' => $this->when($petugas, $this->telepon),
            'email' => $this->when($petugas, $this->email),
            'kategori' => ['value' => $this->kategori->value, 'label' => $this->kategori->label()],
            'judul' => $this->judul,
            'isi' => $this->when($petugas, $this->isi),
            'lokasi' => $this->when($petugas, $this->lokasi),
            'lampiran' => $this->when($petugas && $this->lampiran_path, fn () => [
                'nama' => $this->lampiran_name,
                'mime' => $this->lampiran_mime,
                'ukuran' => $this->lampiran_size,
                'url' => route('admin.pengaduan.lampiran', $this->resource),
            ]),
            'status' => ['value' => $this->status->value, 'label' => $this->status->label()],
            'tanggapan' => $this->tanggapan,
            'catatan_internal' => $this->when($petugas, $this->catatan_internal),
            'petugas' => $this->when($petugas, fn () => $this->petugas?->name),
            'ditanggapi_at' => $this->ditanggapi_at?->toIso8601String(),
            'selesai_at' => $this->selesai_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
