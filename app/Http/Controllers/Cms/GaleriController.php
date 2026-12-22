<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\GaleriRequest;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Models\Galeri;
use App\Services\Katalog\GaleriService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function __construct(private readonly GaleriService $service) {}

    public function index(KatalogListRequest $request): View
    {
        return view('cms.galeri.index', ['items' => $this->service->list($request->filters(), $request->perPage(), false)->withQueryString()]);
    }

    public function create(): View
    {
        return view('cms.galeri.form', ['item' => new Galeri]);
    }

    public function store(GaleriRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('cms.galeri.index')->with('success', 'Album galeri berhasil dibuat.');
    }

    public function edit(Galeri $galeri): View
    {
        return view('cms.galeri.form', ['item' => $galeri->load('foto')]);
    }

    public function update(GaleriRequest $request, Galeri $galeri): RedirectResponse
    {
        $this->service->update($galeri, $request->validated());

        return redirect()->route('cms.galeri.index')->with('success', 'Album galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri): RedirectResponse
    {
        $this->service->delete($galeri);

        return redirect()->route('cms.galeri.index')->with('success', 'Album galeri berhasil dihapus.');
    }
}
