<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\BidangBelanja;
use App\Enums\JenisAnggaran;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ApbdesItemInput',
    required: ['jenis', 'uraian', 'anggaran'],
    properties: [
        new OA\Property(property: 'jenis', type: 'string', enum: ['pendapatan', 'belanja', 'pembiayaan_penerimaan', 'pembiayaan_pengeluaran'], example: 'belanja'),
        new OA\Property(property: 'bidang', description: 'Wajib jika jenis=belanja, diabaikan untuk jenis lain', type: 'string', nullable: true, enum: ['penyelenggaraan_pemerintahan', 'pelaksanaan_pembangunan', 'pembinaan_kemasyarakatan', 'pemberdayaan_masyarakat', 'penanggulangan_bencana'], example: 'pelaksanaan_pembangunan'),
        new OA\Property(property: 'uraian', type: 'string', maxLength: 255, example: 'Pembangunan jalan usaha tani'),
        new OA\Property(property: 'anggaran', type: 'number', minimum: 0, example: 150000000),
        new OA\Property(property: 'realisasi', type: 'number', minimum: 0, nullable: true, example: 75000000),
    ]
)]
#[OA\Schema(
    schema: 'ApbdesCreateInput',
    required: ['tahun', 'items'],
    properties: [
        new OA\Property(property: 'tahun', description: 'Satu tahun hanya boleh punya satu APBDes awal; perubahan lewat endpoint /perubahan', type: 'integer', example: 2027),
        new OA\Property(property: 'keterangan', type: 'string', nullable: true, example: 'APBDes murni TA 2027'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/ApbdesItemInput'), example: [
            ['jenis' => 'pendapatan', 'bidang' => null, 'uraian' => 'Dana Desa', 'anggaran' => 850000000, 'realisasi' => 0],
            ['jenis' => 'pendapatan', 'bidang' => null, 'uraian' => 'Alokasi Dana Desa', 'anggaran' => 420000000, 'realisasi' => 0],
            ['jenis' => 'belanja', 'bidang' => 'penyelenggaraan_pemerintahan', 'uraian' => 'Penghasilan tetap kepala desa & perangkat', 'anggaran' => 380000000, 'realisasi' => 0],
            ['jenis' => 'belanja', 'bidang' => 'pelaksanaan_pembangunan', 'uraian' => 'Pembangunan jalan usaha tani', 'anggaran' => 450000000, 'realisasi' => 0],
            ['jenis' => 'pembiayaan_penerimaan', 'bidang' => null, 'uraian' => 'SiLPA tahun sebelumnya', 'anggaran' => 25000000, 'realisasi' => 0],
        ]),
    ]
)]
#[OA\Schema(
    schema: 'ApbdesUpdateInput',
    description: 'Koreksi di versi yang sama (mis. update realisasi). Jika items dikirim, seluruh rincian diganti.',
    properties: [
        new OA\Property(property: 'keterangan', type: 'string', nullable: true, example: 'Update realisasi semester I'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/ApbdesItemInput')),
    ]
)]
#[OA\Schema(
    schema: 'ApbdesRevisionInput',
    required: ['keterangan', 'items'],
    properties: [
        new OA\Property(property: 'keterangan', description: 'Alasan APBDes Perubahan (wajib)', type: 'string', example: 'Penyesuaian pagu Dana Desa sesuai Perbup No. 12/2027'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/ApbdesItemInput')),
    ]
)]
class ApbdesRequest extends ApiRequest
{
    private const MAX_AMOUNT = 999999999999999;

    public function rules(): array
    {
        $mode = $this->route()->getActionMethod();
        $itemsRequired = in_array($mode, ['store', 'revise'], true) ? 'required' : 'sometimes';

        $rules = [
            'keterangan' => [$mode === 'revise' ? 'required' : 'nullable', 'string', 'max:2000'],
            'items' => [$itemsRequired, 'array', 'min:1', 'max:500'],
            'items.*.jenis' => ['required', Rule::enum(JenisAnggaran::class)],
            'items.*.bidang' => ['nullable', 'required_if:items.*.jenis,'.JenisAnggaran::Belanja->value, Rule::enum(BidangBelanja::class)],
            'items.*.uraian' => ['required', 'string', 'max:255'],
            'items.*.anggaran' => ['required', 'numeric', 'min:0', 'max:'.self::MAX_AMOUNT, 'decimal:0,2'],
            'items.*.realisasi' => ['nullable', 'numeric', 'min:0', 'max:'.self::MAX_AMOUNT, 'decimal:0,2'],
        ];

        if ($mode === 'store') {
            $rules['tahun'] = ['required', 'integer', 'min:2000', 'max:'.(now()->year + 2), Rule::unique('apbdes', 'tahun')];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'tahun.unique' => 'APBDes untuk tahun ini sudah ada. Gunakan fitur APBDes Perubahan untuk membuat versi baru.',
            'items.*.bidang.required_if' => 'Bidang wajib diisi untuk rincian belanja.',
        ];
    }
}
