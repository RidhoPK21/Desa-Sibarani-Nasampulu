<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Requests\Api\V1\Admin\PotensiRequest;
use App\Models\Potensi;
use App\Services\Katalog\PotensiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PotensiController extends Controller
{
    public function __construct(private readonly PotensiService $service) {}

    public function index(KatalogListRequest $request): View
    {
        return view('cms.potensi.index', ['items' => $this->service->list($request->filters(), $request->perPage(), false)->withQueryString()]);
    }

    public function create(): View
    {
        return view('cms.potensi.form', ['item' => new Potensi]);
    }

    public function store(PotensiRequest $request): RedirectResponse
    {
        $this->service->create($request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.potensi.index')->with('success', 'Potensi desa berhasil dibuat.');
    }

    public function edit(Potensi $potensi): View
    {
        return view('cms.potensi.form', ['item' => $potensi]);
    }

    public function update(PotensiRequest $request, Potensi $potensi): RedirectResponse
    {
        $this->service->update($potensi, $request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.potensi.index')->with('success', 'Potensi desa berhasil diperbarui.');
    }

    public function destroy(Potensi $potensi): RedirectResponse
    {
        $this->service->delete($potensi);

        return redirect()->route('cms.potensi.index')->with('success', 'Potensi desa berhasil dihapus.');
    }
}
