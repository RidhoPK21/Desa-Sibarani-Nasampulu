<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Requests\Api\V1\Admin\LembagaRequest;
use App\Models\Lembaga;
use App\Services\Katalog\LembagaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LembagaController extends Controller
{
    public function __construct(private readonly LembagaService $service) {}

    public function index(KatalogListRequest $request): View
    {
        return view('cms.lembaga.index', ['items' => $this->service->list($request->filters(), $request->perPage(), false)->withQueryString()]);
    }

    public function create(): View
    {
        return view('cms.lembaga.form', ['item' => new Lembaga]);
    }

    public function store(LembagaRequest $request): RedirectResponse
    {
        $this->service->create($request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.lembaga.index')->with('success', 'Lembaga desa berhasil dibuat.');
    }

    public function edit(Lembaga $lembaga): View
    {
        return view('cms.lembaga.form', ['item' => $lembaga->load('pengurus')]);
    }

    public function update(LembagaRequest $request, Lembaga $lembaga): RedirectResponse
    {
        $this->service->update($lembaga, $request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.lembaga.index')->with('success', 'Lembaga desa berhasil diperbarui.');
    }

    public function destroy(Lembaga $lembaga): RedirectResponse
    {
        $this->service->delete($lembaga);

        return redirect()->route('cms.lembaga.index')->with('success', 'Lembaga desa berhasil dihapus.');
    }
}
