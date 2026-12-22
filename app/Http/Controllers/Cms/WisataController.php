<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Requests\Api\V1\Admin\WisataRequest;
use App\Models\Wisata;
use App\Services\Katalog\WisataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WisataController extends Controller
{
    public function __construct(private readonly WisataService $service) {}

    public function index(KatalogListRequest $request): View
    {
        return view('cms.wisata.index', ['items' => $this->service->list($request->filters(), $request->perPage(), false)->withQueryString()]);
    }

    public function create(): View
    {
        return view('cms.wisata.form', ['item' => new Wisata]);
    }

    public function store(WisataRequest $request): RedirectResponse
    {
        $this->service->create($request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.wisata.index')->with('success', 'Destinasi wisata berhasil dibuat.');
    }

    public function edit(Wisata $wisata): View
    {
        return view('cms.wisata.form', ['item' => $wisata]);
    }

    public function update(WisataRequest $request, Wisata $wisata): RedirectResponse
    {
        $this->service->update($wisata, $request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.wisata.index')->with('success', 'Destinasi wisata berhasil diperbarui.');
    }

    public function destroy(Wisata $wisata): RedirectResponse
    {
        $this->service->delete($wisata);

        return redirect()->route('cms.wisata.index')->with('success', 'Destinasi wisata berhasil dihapus.');
    }
}
