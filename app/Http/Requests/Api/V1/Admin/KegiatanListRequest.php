<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\JenisKegiatan;
use App\Enums\StatusKegiatan;
use App\Http\Requests\Api\V1\ListRequest;
use Illuminate\Validation\Rule;

// dipakai listing admin & publik
class KegiatanListRequest extends ListRequest
{
    protected function filterRules(): array
    {
        return [
            'jenis' => ['sometimes', Rule::enum(JenisKegiatan::class)],
            'status' => ['sometimes', Rule::enum(StatusKegiatan::class)],
        ];
    }

    /** @return array{search: ?string, jenis: ?string, status: ?string} */
    public function filters(): array
    {
        return ['search' => $this->search(), 'jenis' => $this->validated('jenis'), 'status' => $this->validated('status')];
    }
}
