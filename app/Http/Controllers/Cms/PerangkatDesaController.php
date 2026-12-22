<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\PerangkatDesaRequest;
use App\Http\Requests\Api\V1\Admin\ReorderRequest;
use App\Models\PerangkatDesa;
use App\Services\PerangkatDesa\PerangkatDesaService;
use App\Services\Shared\ReorderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PerangkatDesaController extends Controller
{
    public function __construct(private readonly PerangkatDesaService $service) {}

    public function index(): View
    {
        return view('cms.perangkat-desa.index', ['items' => $this->service->list(false)]);
    }

    public function create(): View
    {
        return view('cms.perangkat-desa.form', ['item' => new PerangkatDesa(['is_active' => true])]);
    }

    public function store(PerangkatDesaRequest $request): RedirectResponse
    {
        $this->service->create($request->safe()->except('foto'), $request->file('foto'));

        return redirect()->route('cms.perangkat-desa.index')->with('success', 'Perangkat desa berhasil ditambahkan.');
    }

    public function edit(PerangkatDesa $perangkatDesa): View
    {
        return view('cms.perangkat-desa.form', ['item' => $perangkatDesa]);
    }

    public function update(PerangkatDesaRequest $request, PerangkatDesa $perangkatDesa): RedirectResponse
    {
        $this->service->update($perangkatDesa, $request->safe()->except('foto'), $request->file('foto'));

        return redirect()->route('cms.perangkat-desa.index')->with('success', 'Perangkat desa berhasil diperbarui.');
    }

    public function reorder(ReorderRequest $request, ReorderService $reorder): RedirectResponse
    {
        $reorder->reorder(PerangkatDesa::class, $request->validated('ids'));

        return back()->with('success', 'Urutan perangkat desa disimpan.');
    }

    public function destroy(PerangkatDesa $perangkatDesa): RedirectResponse
    {
        $this->service->delete($perangkatDesa);

        return redirect()->route('cms.perangkat-desa.index')->with('success', 'Perangkat desa berhasil dihapus.');
    }
}
