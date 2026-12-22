<?php

namespace App\Http\Requests\Api\V1;

// query listing standar (page, per_page, search); batas per_page lebih kecil untuk endpoint publik
class ListRequest extends ApiRequest
{
    // filter kosong (?jenis=) dari form pencarian dianggap tidak dikirim
    protected function prepareForValidation(): void
    {
        $this->replace(array_filter($this->query->all(), fn ($v) => $v !== null && $v !== ''));
        parent::prepareForValidation();
    }

    public function rules(): array
    {
        return array_merge([
            'page' => ['sometimes', 'integer', 'min:1', 'max:100000'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:'.$this->maxPerPage()],
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
        ], $this->filterRules());
    }

    /** @return array<string, mixed> aturan filter tambahan per modul */
    protected function filterRules(): array
    {
        return [];
    }

    public function perPage(): int
    {
        return (int) $this->validated('per_page', config('desa.pagination.default'));
    }

    public function search(): ?string
    {
        $search = trim((string) $this->validated('search'));

        return $search === '' ? null : $search;
    }

    // kunci cache publik hanya dari parameter tervalidasi, supaya parameter liar tidak membanjiri cache
    public function cacheKey(): string
    {
        $data = $this->validated();
        ksort($data);

        return md5(json_encode($data) ?: '');
    }

    private function maxPerPage(): int
    {
        return $this->routeIs('public.*') ? config('desa.pagination.max_public') : config('desa.pagination.max_admin');
    }
}
