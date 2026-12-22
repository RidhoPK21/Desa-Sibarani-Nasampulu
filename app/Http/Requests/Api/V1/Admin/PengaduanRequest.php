<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\KategoriPengaduan;
use App\Enums\StatusPengaduan;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PengaduanTanggapanInput',
    required: ['status'],
    properties: [
        new OA\Property(property: 'status', type: 'string', enum: ['baru', 'diproses', 'selesai', 'ditolak'], example: 'diproses'),
        new OA\Property(property: 'kategori', description: 'Koreksi kategori bila pelapor salah memilih', type: 'string', nullable: true, example: 'infrastruktur'),
        new OA\Property(property: 'tanggapan', description: 'Ditampilkan ke pelapor; wajib saat selesai/ditolak', type: 'string', nullable: true, example: 'Laporan diteruskan ke PLN, perbaikan dijadwalkan Kamis.'),
        new OA\Property(property: 'catatan_internal', description: 'Hanya terlihat petugas', type: 'string', nullable: true, example: 'Koordinasi dengan Kadus II.'),
    ]
)]
class PengaduanRequest extends ApiRequest
{
    public function rules(): array
    {
        $final = in_array($this->input('status'), [StatusPengaduan::Selesai->value, StatusPengaduan::Ditolak->value], true);

        return [
            'status' => ['required', Rule::enum(StatusPengaduan::class)],
            'kategori' => ['sometimes', Rule::enum(KategoriPengaduan::class)],
            'tanggapan' => [$final ? 'required' : 'nullable', 'string', 'max:5000'],
            'catatan_internal' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return ['tanggapan.required' => 'Tanggapan untuk pelapor wajib diisi saat pengaduan diselesaikan atau ditolak.'];
    }
}
