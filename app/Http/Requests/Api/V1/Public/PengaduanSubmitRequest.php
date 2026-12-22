<?php

namespace App\Http\Requests\Api\V1\Public;

use App\Enums\KategoriPengaduan;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PengaduanInput',
    required: ['nama', 'telepon', 'kategori', 'judul', 'isi'],
    properties: [
        new OA\Property(property: 'nama', type: 'string', maxLength: 150, example: 'Rosmawati Sitorus'),
        new OA\Property(property: 'telepon', description: 'Nomor HP/WA aktif; dipakai untuk melacak status', type: 'string', example: '081234567890'),
        new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true, example: 'warga@example.com'),
        new OA\Property(property: 'kategori', type: 'string', enum: ['umum', 'sosial', 'keamanan', 'kesehatan', 'kebersihan', 'infrastruktur', 'pelayanan', 'permintaan'], example: 'infrastruktur'),
        new OA\Property(property: 'judul', type: 'string', maxLength: 200, example: 'Lampu jalan Dusun II padam'),
        new OA\Property(property: 'isi', type: 'string', maxLength: 5000, example: 'Sudah dua minggu lampu jalan di depan gereja padam sehingga rawan kecelakaan.'),
        new OA\Property(property: 'lokasi', type: 'string', nullable: true, example: 'Jl. Lumban Tonga, depan gereja'),
        new OA\Property(property: 'website', description: 'Honeypot anti-bot: harus dikosongkan', type: 'string', nullable: true),
    ]
)]
#[OA\Schema(
    schema: 'PengaduanMultipartInput',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/PengaduanInput'),
        new OA\Schema(properties: [new OA\Property(property: 'lampiran', description: 'Foto (jpg/png/webp) atau PDF, maks 5MB', type: 'string', format: 'binary')]),
    ]
)]
class PengaduanSubmitRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'min:3', 'max:150'],
            'telepon' => ['required', 'string', 'regex:/^(\+?62|0)[\s\-]?8[0-9\s\-]{7,14}$/'],
            'email' => ['nullable', 'email:rfc', 'max:255'],
            'kategori' => ['required', Rule::enum(KategoriPengaduan::class)],
            'judul' => ['required', 'string', 'min:5', 'max:200'],
            'isi' => ['required', 'string', 'min:20', 'max:5000'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'lampiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            // honeypot: field tersembunyi di form; bot pengisi otomatis akan mengisinya
            'website' => ['nullable', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'telepon.regex' => 'Nomor HP/WA tidak valid (contoh: 081234567890).',
            'website.max' => 'Permintaan ditolak.',
        ];
    }
}
