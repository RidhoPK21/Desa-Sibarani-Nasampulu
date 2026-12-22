<?php

namespace App\Http\Requests\Api\V1\Public;

use App\Enums\CaraMemperolehInformasi;
use App\Enums\CaraMendapatkanSalinan;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PermohonanInformasiInput',
    required: ['nama', 'nomor_identitas', 'alamat', 'telepon', 'rincian_informasi', 'tujuan_penggunaan', 'cara_memperoleh', 'cara_mendapatkan', 'persetujuan'],
    properties: [
        new OA\Property(property: 'nama', type: 'string', maxLength: 150, example: 'Hotman Siahaan'),
        new OA\Property(property: 'nomor_identitas', description: 'NIK 16 digit; disimpan terenkripsi', type: 'string', example: '1212041505800001'),
        new OA\Property(property: 'alamat', type: 'string', maxLength: 500, example: 'Dusun I Lumban Sibarani'),
        new OA\Property(property: 'pekerjaan', type: 'string', nullable: true, example: 'Petani'),
        new OA\Property(property: 'telepon', type: 'string', example: '081298765432'),
        new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true, example: 'hotman@example.com'),
        new OA\Property(property: 'rincian_informasi', type: 'string', maxLength: 5000, example: 'Salinan laporan realisasi Dana Desa tahun 2025.'),
        new OA\Property(property: 'tujuan_penggunaan', type: 'string', maxLength: 2000, example: 'Bahan musyawarah kelompok tani.'),
        new OA\Property(property: 'cara_memperoleh', type: 'string', enum: ['melihat', 'salinan_softcopy', 'salinan_hardcopy'], example: 'salinan_softcopy'),
        new OA\Property(property: 'cara_mendapatkan', type: 'string', enum: ['langsung', 'email', 'pos', 'whatsapp'], example: 'email'),
        new OA\Property(property: 'persetujuan', description: 'Pemohon menyatakan data benar dan informasi tidak disalahgunakan', type: 'boolean', example: true),
        new OA\Property(property: 'website', description: 'Honeypot anti-bot: harus dikosongkan', type: 'string', nullable: true),
    ]
)]
class PermohonanInformasiSubmitRequest extends ApiRequest
{
    protected array $booleanFields = ['persetujuan'];

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'min:3', 'max:150'],
            'nomor_identitas' => ['required', 'string', 'regex:/^[0-9]{16}$/'],
            'alamat' => ['required', 'string', 'max:500'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'regex:/^(\+?62|0)[\s\-]?8[0-9\s\-]{7,14}$/'],
            'email' => [Rule::requiredIf($this->input('cara_mendapatkan') === CaraMendapatkanSalinan::Email->value), 'nullable', 'email:rfc', 'max:255'],
            'rincian_informasi' => ['required', 'string', 'min:10', 'max:5000'],
            'tujuan_penggunaan' => ['required', 'string', 'min:5', 'max:2000'],
            'cara_memperoleh' => ['required', Rule::enum(CaraMemperolehInformasi::class)],
            'cara_mendapatkan' => ['required', Rule::enum(CaraMendapatkanSalinan::class)],
            'persetujuan' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_identitas.regex' => 'NIK harus 16 digit angka.',
            'telepon.regex' => 'Nomor HP/WA tidak valid (contoh: 081234567890).',
            'persetujuan.accepted' => 'Anda harus menyetujui pernyataan pemohon.',
            'website.max' => 'Permintaan ditolak.',
        ];
    }
}
