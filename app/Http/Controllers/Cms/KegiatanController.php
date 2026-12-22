<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\KegiatanListRequest;
use App\Http\Requests\Api\V1\Admin\KegiatanRequest;
use App\Models\Kegiatan;
use App\Services\Kegiatan\KegiatanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function __construct(private readonly KegiatanService $service) {}

    public function index(KegiatanListRequest $request): View
    {
        $items = $this->service->list($request->filters(), $request->perPage(), false)->withQueryString();

        return view('cms.kegiatan.index', compact('items'));
    }

    public function create(): View
    {
        return view('cms.kegiatan.form', ['item' => new Kegiatan]);
    }

    public function store(KegiatanRequest $request): RedirectResponse
    {
        $this->service->create($request->safe()->except('gambar'), $request->file('gambar'), $request->user());

        return redirect()->route('cms.kegiatan.index')->with('success', 'Kegiatan berhasil dibuat.');
    }

    public function edit(Kegiatan $kegiatan): View
    {
        return view('cms.kegiatan.form', ['item' => $kegiatan]);
    }

    public function update(KegiatanRequest $request, Kegiatan $kegiatan): RedirectResponse
    {
        $this->service->update($kegiatan, $request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        $this->service->delete($kegiatan);

        return redirect()->route('cms.kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
