<?php

namespace App\Http\Resources\Api\V1;

use App\Models\ProfilDesa;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ProfilDesa',
    properties: [
        new OA\Property(property: 'nama_desa', type: 'string', example: 'Desa Sibarani Nasampulu'),
        new OA\Property(property: 'kode_desa', type: 'string', nullable: true, example: '1212052001'),
        new OA\Property(property: 'kecamatan', type: 'string', nullable: true, example: 'Laguboti'),
        new OA\Property(property: 'kabupaten', type: 'string', nullable: true, example: 'Toba'),
        new OA\Property(property: 'provinsi', type: 'string', nullable: true, example: 'Sumatera Utara'),
        new OA\Property(property: 'kode_pos', type: 'string', nullable: true, example: '22381'),
        new OA\Property(property: 'alamat_kantor', type: 'string', nullable: true, example: 'Jl. Sisingamangaraja No. 1'),
        new OA\Property(property: 'telepon', type: 'string', nullable: true, example: '0632-123456'),
        new OA\Property(property: 'email', type: 'string', nullable: true, example: 'pemdes@sibaraninasampulu.desa.id'),
        new OA\Property(property: 'luas_wilayah', type: 'number', nullable: true, example: 512.75),
        new OA\Property(property: 'batas_wilayah', type: 'object', example: ['utara' => 'Danau Toba', 'selatan' => 'Desa Pardinggaran', 'timur' => null, 'barat' => null]),
        new OA\Property(property: 'koordinat', type: 'object', example: ['latitude' => 2.3601234, 'longitude' => 99.1534567]),
        new OA\Property(property: 'sejarah', type: 'string', nullable: true, example: '<p>Desa Sibarani Nasampulu berdiri sejak...</p>'),
        new OA\Property(property: 'visi', type: 'string', nullable: true, example: 'Terwujudnya desa yang maju, mandiri, dan berbudaya.'),
        new OA\Property(property: 'misi', type: 'string', nullable: true, example: '<ol><li>Meningkatkan pelayanan publik</li></ol>'),
        new OA\Property(property: 'nama_kepala_desa', type: 'string', nullable: true, example: 'Bapak Sibarani'),
        new OA\Property(property: 'kata_sambutan', type: 'string', nullable: true, example: '<p>Horas! Selamat datang...</p>'),
        new OA\Property(property: 'foto_kepala_desa_url', type: 'string', nullable: true, example: 'https://desa.test/storage/profil/kades.webp'),
        new OA\Property(property: 'logo_url', type: 'string', nullable: true, example: 'https://desa.test/storage/profil/logo.webp'),
        new OA\Property(property: 'gambar_struktur_organisasi_url', type: 'string', nullable: true, example: 'https://desa.test/storage/profil/struktur.webp'),
        new OA\Property(property: 'gambar_peta_url', type: 'string', nullable: true, example: 'https://desa.test/storage/profil/peta.webp'),
        new OA\Property(property: 'media_sosial', type: 'object', example: ['facebook' => 'https://facebook.com/desasibarani', 'instagram' => null]),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2026-12-22T08:00:00+07:00'),
    ]
)]
/** @mixin ProfilDesa */
class ProfilDesaResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'nama_desa' => $this->nama_desa,
            'kode_desa' => $this->kode_desa,
            'kecamatan' => $this->kecamatan,
            'kabupaten' => $this->kabupaten,
            'provinsi' => $this->provinsi,
            'kode_pos' => $this->kode_pos,
            'alamat_kantor' => $this->alamat_kantor,
            'telepon' => $this->telepon,
            'email' => $this->email,
            'luas_wilayah' => $this->luas_wilayah !== null ? (float) $this->luas_wilayah : null,
            'batas_wilayah' => ['utara' => $this->batas_utara, 'selatan' => $this->batas_selatan, 'timur' => $this->batas_timur, 'barat' => $this->batas_barat],
            'koordinat' => ['latitude' => $this->latitude !== null ? (float) $this->latitude : null, 'longitude' => $this->longitude !== null ? (float) $this->longitude : null],
            'sejarah' => $this->sejarah,
            'visi' => $this->visi,
            'misi' => $this->misi,
            'nama_kepala_desa' => $this->nama_kepala_desa,
            'kata_sambutan' => $this->kata_sambutan,
            'foto_kepala_desa_url' => FileStorage::url($this->foto_kepala_desa),
            'logo_url' => FileStorage::url($this->logo),
            'gambar_struktur_organisasi_url' => FileStorage::url($this->gambar_struktur_organisasi),
            'gambar_peta_url' => FileStorage::url($this->gambar_peta),
            'media_sosial' => (object) ($this->media_sosial ?? []),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
