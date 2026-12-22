<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Requests\Api\V1\Admin\LokasiRequest;
use App\Models\Dusun;
use App\Models\Lokasi;
use App\Services\Katalog\LokasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LokasiController extends Controller
{
    public function __construct(private readonly LokasiService $service) {}

    public function index(KatalogListRequest $request): View
    {
        return view('cms.lokasi.index', ['items' => $this->service->list($request->filters(), $request->perPage(), false)->withQueryString()]);
    }

    public function create(): View
    {
        return view('cms.lokasi.form', ['item' => new Lokasi, 'dusun' => Dusun::query()->orderBy('urutan')->pluck('nama', 'id')->all()]);
    }

    public function store(LokasiRequest $request): RedirectResponse
    {
        $this->service->create($request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.lokasi.index')->with('success', 'Titik lokasi berhasil dibuat.');
    }

    public function edit(Lokasi $lokasi): View
    {
        return view('cms.lokasi.form', ['item' => $lokasi, 'dusun' => Dusun::query()->orderBy('urutan')->pluck('nama', 'id')->all()]);
    }

    public function update(LokasiRequest $request, Lokasi $lokasi): RedirectResponse
    {
        $this->service->update($lokasi, $request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.lokasi.index')->with('success', 'Titik lokasi berhasil diperbarui.');
    }

    public function destroy(Lokasi $lokasi): RedirectResponse
    {
        $this->service->delete($lokasi);

        return redirect()->route('cms.lokasi.index')->with('success', 'Titik lokasi berhasil dihapus.');
    }
}
