<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\BeritaListRequest;
use App\Http\Requests\Api\V1\Admin\BeritaRequest;
use App\Http\Requests\Api\V1\Admin\PublishRequest;
use App\Models\Berita;
use App\Services\Berita\BeritaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function __construct(private readonly BeritaService $service) {}

    public function index(BeritaListRequest $request): View
    {
        $items = $this->service->adminList(['search' => $request->search(), 'status' => $request->validated('status')], $request->perPage())->withQueryString();

        return view('cms.berita.index', compact('items'));
    }

    public function create(): View
    {
        return view('cms.berita.form', ['item' => new Berita]);
    }

    public function store(BeritaRequest $request): RedirectResponse
    {
        $this->service->create($request->safe()->except('gambar'), $request->file('gambar'), $request->user());

        return redirect()->route('cms.berita.index')->with('success', 'Berita berhasil dibuat.');
    }

    public function edit(Berita $berita): View
    {
        return view('cms.berita.form', ['item' => $berita]);
    }

    public function update(BeritaRequest $request, Berita $berita): RedirectResponse
    {
        $this->service->update($berita, $request->safe()->except('gambar'), $request->file('gambar'), $request->user());

        return redirect()->route('cms.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function publish(PublishRequest $request, Berita $berita): RedirectResponse
    {
        $this->service->setPublished($berita, $request->validated());

        return back()->with('success', $berita->is_published ? 'Berita ditayangkan.' : 'Berita dijadikan draft.');
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        $this->service->delete($berita);

        return redirect()->route('cms.berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}
