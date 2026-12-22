<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\KategoriPengaduan;
use App\Enums\StatusPengaduan;
use App\Enums\StatusPermohonanInformasi;
use App\Http\Requests\Api\V1\ListRequest;
use Illuminate\Validation\Rule;

// filter daftar pengaduan / permohonan informasi (status divalidasi sesuai modul dari nama route)
class LayananListRequest extends ListRequest
{
    protected array $booleanFields = ['terlambat'];

    protected function filterRules(): array
    {
        $ppid = str_contains((string) $this->route()?->getName(), 'permohonan-informasi');

        return [
            'status' => ['sometimes', Rule::enum($ppid ? StatusPermohonanInformasi::class : StatusPengaduan::class)],
            'kategori' => ['sometimes', Rule::enum(KategoriPengaduan::class)],
            'terlambat' => ['sometimes', 'boolean'],
            'dari' => ['sometimes', 'date_format:Y-m-d'],
            'sampai' => ['sometimes', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ];
    }

    /** @return array{search: ?string, status: ?string, kategori: ?string, terlambat: ?bool, dari: ?string, sampai: ?string} */
    public function filters(): array
    {
        return [
            'search' => $this->search(),
            'status' => $this->validated('status'),
            'kategori' => $this->validated('kategori'),
            'terlambat' => $this->validated('terlambat'),
            'dari' => $this->validated('dari'),
            'sampai' => $this->validated('sampai'),
        ];
    }
}
