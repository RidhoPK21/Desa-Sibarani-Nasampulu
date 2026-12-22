<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\KatalogListRequest;
use App\Http\Requests\Api\V1\Admin\ProdukRequest;
use App\Models\Produk;
use App\Services\Katalog\ProdukService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function __construct(private readonly ProdukService $service) {}

    public function index(KatalogListRequest $request): View
    {
        return view('cms.produk.index', ['items' => $this->service->list($request->filters(), $request->perPage(), false)->withQueryString()]);
    }

    public function create(): View
    {
        return view('cms.produk.form', ['item' => new Produk]);
    }

    public function store(ProdukRequest $request): RedirectResponse
    {
        $this->service->create($request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.produk.index')->with('success', 'Produk UMKM berhasil dibuat.');
    }

    public function edit(Produk $produk): View
    {
        return view('cms.produk.form', ['item' => $produk]);
    }

    public function update(ProdukRequest $request, Produk $produk): RedirectResponse
    {
        $this->service->update($produk, $request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.produk.index')->with('success', 'Produk UMKM berhasil diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        $this->service->delete($produk);

        return redirect()->route('cms.produk.index')->with('success', 'Produk UMKM berhasil dihapus.');
    }
}
