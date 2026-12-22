<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use App\Services\Situs\PengaturanSitusService;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PengaturanSitusInput',
    properties: [
        new OA\Property(property: 'jam_layanan', description: 'Hari tanpa jam = tutup', type: 'array', items: new OA\Items(properties: [
            new OA\Property(property: 'hari', type: 'string', enum: ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu']),
            new OA\Property(property: 'buka', type: 'string', example: '08:00', nullable: true),
            new OA\Property(property: 'tutup', type: 'string', example: '15:00', nullable: true),
        ])),
        new OA\Property(property: 'kontak_penting', type: 'array', items: new OA\Items(properties: [
            new OA\Property(property: 'nama', type: 'string', example: 'Puskesmas Laguboti'),
            new OA\Property(property: 'nomor', type: 'string', example: '0632-331234'),
            new OA\Property(property: 'keterangan', type: 'string', nullable: true, example: '24 jam'),
        ])),
        new OA\Property(property: 'tautan_terkait', type: 'array', items: new OA\Items(properties: [
            new OA\Property(property: 'label', type: 'string', example: 'Kabupaten Toba'), new OA\Property(property: 'url', type: 'string', example: 'https://tobakab.go.id'),
        ])),
        new OA\Property(property: 'teks_berjalan', type: 'string', maxLength: 500, nullable: true, example: 'Pembayaran PBB dibuka hingga 31 Agustus.'),
        new OA\Property(property: 'tampilkan_statistik_kunjungan', type: 'boolean', example: true),
    ]
)]
class PengaturanSitusRequest extends ApiRequest
{
    protected array $booleanFields = ['tampilkan_statistik_kunjungan'];

    // baris kosong dari repeater cms dibuang
    protected function prepareForValidation(): void
    {
        foreach (['kontak_penting' => 'nama', 'tautan_terkait' => 'label'] as $field => $kunci) {
            if (is_array($this->input($field))) {
                $this->merge([$field => array_values(array_filter($this->input($field), fn ($r) => is_array($r) && trim((string) ($r[$kunci] ?? '')) !== ''))]);
            }
        }
        parent::prepareForValidation();
    }

    public function rules(): array
    {
        return [
            'jam_layanan' => ['sometimes', 'array', 'max:7'],
            'jam_layanan.*.hari' => ['required', 'distinct', Rule::in(PengaturanSitusService::HARI)],
            'jam_layanan.*.buka' => ['nullable', 'date_format:H:i', 'required_with:jam_layanan.*.tutup'],
            'jam_layanan.*.tutup' => ['nullable', 'date_format:H:i', 'required_with:jam_layanan.*.buka', 'after:jam_layanan.*.buka'],
            'kontak_penting' => ['sometimes', 'nullable', 'array', 'max:30'],
            'kontak_penting.*.nama' => ['required', 'string', 'max:100'],
            'kontak_penting.*.nomor' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'kontak_penting.*.keterangan' => ['nullable', 'string', 'max:100'],
            'tautan_terkait' => ['sometimes', 'nullable', 'array', 'max:20'],
            'tautan_terkait.*.label' => ['required', 'string', 'max:100'],
            'tautan_terkait.*.url' => ['required', 'url:https,http', 'max:255'],
            'teks_berjalan' => ['nullable', 'string', 'max:500'],
            'tampilkan_statistik_kunjungan' => ['sometimes', 'boolean'],
        ];
    }
}
