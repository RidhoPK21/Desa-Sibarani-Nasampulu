<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Produk;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Produk',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'kategori', ref: '#/components/schemas/Option'),
        new OA\Property(property: 'nama', type: 'string', example: 'Kacang Sihobuk'),
        new OA\Property(property: 'slug', type: 'string'),
        new OA\Property(property: 'deskripsi', description: 'Hanya pada detail', type: 'string', nullable: true),
        new OA\Property(property: 'harga', type: 'integer', example: 35000),
        new OA\Property(property: 'harga_coret', type: 'integer', nullable: true, example: 40000),
        new OA\Property(property: 'harga_label', type: 'string', example: 'Rp35.000'),
        new OA\Property(property: 'diskon_persen', type: 'integer', nullable: true, example: 13),
        new OA\Property(property: 'satuan', type: 'string', nullable: true),
        new OA\Property(property: 'nama_usaha', type: 'string'),
        new OA\Property(property: 'pemilik', type: 'string', nullable: true),
        new OA\Property(property: 'whatsapp_url', description: 'wa.me dengan pesan awal', type: 'string'),
        new OA\Property(property: 'alamat', type: 'string', nullable: true),
        new OA\Property(property: 'gambar_url', type: 'string', nullable: true),
        new OA\Property(property: 'is_tersedia', type: 'boolean'),
        new OA\Property(property: 'is_published', type: 'boolean'),
    ]
)]
/** @mixin Produk */
class ProdukResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kategori' => ['value' => $this->kategori->value, 'label' => $this->kategori->label()],
            'nama' => $this->nama,
            'slug' => $this->slug,
            'deskripsi' => $this->when(! $request->routeIs('*.index', 'public.beranda'), fn () => $this->deskripsi),
            'harga' => $this->harga,
            'harga_coret' => $this->harga_coret,
            'harga_label' => 'Rp'.number_format($this->harga, 0, ',', '.'),
            'diskon_persen' => $this->harga_coret ? (int) round((1 - $this->harga / $this->harga_coret) * 100) : null,
            'satuan' => $this->satuan,
            'nama_usaha' => $this->nama_usaha,
            'pemilik' => $this->pemilik,
            'whatsapp' => $this->when($request->routeIs('admin.*'), fn () => $this->whatsapp),
            'whatsapp_url' => $this->whatsappUrl(),
            'alamat' => $this->alamat,
            'gambar_url' => FileStorage::url($this->gambar),
            'is_tersedia' => $this->is_tersedia,
            'is_published' => $this->is_published,
        ];
    }
}
