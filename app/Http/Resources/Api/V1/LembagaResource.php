<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Lembaga;
use App\Models\LembagaPengurus;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Lembaga',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'jenis', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'nama', type: 'string'),
        new OA\Property(property: 'singkatan', type: 'string', nullable: true),
        new OA\Property(property: 'slug', type: 'string'),
        new OA\Property(property: 'ringkasan', type: 'string', nullable: true),
        new OA\Property(property: 'konten', description: 'Hanya pada detail', type: 'string', nullable: true),
        new OA\Property(property: 'dasar_hukum', type: 'string', nullable: true),
        new OA\Property(property: 'alamat', type: 'string', nullable: true),
        new OA\Property(property: 'kontak', type: 'string', nullable: true),
        new OA\Property(property: 'gambar_url', type: 'string', nullable: true),
        new OA\Property(property: 'jumlah_pengurus', type: 'integer'),
        new OA\Property(property: 'pengurus', description: 'Hanya pada detail', type: 'array', items: new OA\Items(properties: [
            new OA\Property(property: 'nama', type: 'string'), new OA\Property(property: 'jabatan', type: 'string'),
        ])),
        new OA\Property(property: 'urutan', type: 'integer'),
        new OA\Property(property: 'is_published', type: 'boolean'),
    ]
)]
/** @mixin Lembaga */
class LembagaResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $detail = ! $request->routeIs('*.index', 'public.beranda', 'public.sotk');

        return [
            'id' => $this->id,
            'jenis' => ['value' => $this->jenis->value, 'label' => $this->jenis->label()],
            'nama' => $this->nama,
            'singkatan' => $this->singkatan,
            'slug' => $this->slug,
            'ringkasan' => $this->ringkasan,
            'konten' => $this->when($detail, fn () => $this->konten),
            'dasar_hukum' => $this->dasar_hukum,
            'alamat' => $this->alamat,
            'kontak' => $this->kontak,
            'gambar_url' => FileStorage::url($this->gambar),
            'jumlah_pengurus' => $this->pengurus_count ?? ($this->relationLoaded('pengurus') ? $this->pengurus->count() : 0),
            'pengurus' => $this->when($detail && $this->relationLoaded('pengurus'), fn () => $this->pengurus->map(fn (LembagaPengurus $p) => ['nama' => $p->nama, 'jabatan' => $p->jabatan])->all()),
            'urutan' => $this->urutan,
            'is_published' => $this->is_published,
        ];
    }
}
