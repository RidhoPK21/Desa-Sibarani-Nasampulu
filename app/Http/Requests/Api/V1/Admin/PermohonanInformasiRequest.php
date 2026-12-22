<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\StatusPermohonanInformasi;
use App\Http\Requests\Api\V1\ApiRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PermohonanInformasiProsesInput',
    required: ['status'],
    properties: [
        new OA\Property(property: 'status', type: 'string', enum: ['diterima', 'diproses', 'dikabulkan', 'dikabulkan_sebagian', 'ditolak'], example: 'dikabulkan'),
        new OA\Property(property: 'jawaban', description: 'Wajib saat dikabulkan/dikabulkan sebagian', type: 'string', nullable: true, example: 'Salinan laporan terlampir dan dikirim ke email pemohon.'),
        new OA\Property(property: 'alasan_penolakan', description: 'Wajib saat ditolak (sebutkan pasal pengecualian)', type: 'string', nullable: true, example: 'Informasi dikecualikan berdasarkan Pasal 17 huruf h UU 14/2008.'),
        new OA\Property(property: 'perpanjang', description: 'Perpanjang batas waktu 7 hari kerja (sekali)', type: 'boolean', example: false),
        new OA\Property(property: 'catatan_internal', type: 'string', nullable: true),
    ]
)]
#[OA\Schema(
    schema: 'PermohonanInformasiProsesMultipartInput',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/PermohonanInformasiProsesInput'),
        new OA\Schema(properties: [new OA\Property(property: 'lampiran', description: 'File jawaban (pdf/doc/xls/gambar), maks 10MB', type: 'string', format: 'binary')]),
    ]
)]
class PermohonanInformasiRequest extends ApiRequest
{
    protected array $booleanFields = ['perpanjang'];

    public function rules(): array
    {
        $status = $this->input('status');

        return [
            'status' => ['required', Rule::enum(StatusPermohonanInformasi::class)],
            'jawaban' => [in_array($status, ['dikabulkan', 'dikabulkan_sebagian'], true) ? 'required' : 'nullable', 'string', 'max:10000'],
            'alasan_penolakan' => [$status === 'ditolak' ? 'required' : 'nullable', 'string', 'max:5000'],
            'perpanjang' => ['sometimes', 'boolean'],
            'catatan_internal' => ['nullable', 'string', 'max:5000'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp', 'max:'.config('desa.upload.document_max_kb')],
        ];
    }
}
