<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\BansosRequest;
use App\Http\Requests\Api\V1\Admin\InfografisListRequest;
use App\Models\Bansos;
use App\Services\Infografis\InfografisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BansosController extends Controller
{
    public function __construct(private readonly InfografisService $service) {}

    public function index(InfografisListRequest $request): View
    {
        return view('cms.bansos.index', [
            'items' => $this->service->list(Bansos::class, $request->filters(), $request->perPage())->withQueryString(),
            'tahunList' => Bansos::query()->distinct()->orderByDesc('tahun')->pluck('tahun'),
        ]);
    }

    public function create(): View
    {
        return view('cms.bansos.form', ['item' => new Bansos(['tahun' => (int) now()->year])]);
    }

    public function store(BansosRequest $request): RedirectResponse
    {
        $this->service->simpan(new Bansos, $request->validated());

        return redirect()->route('cms.bansos.index')->with('success', 'Program bansos berhasil disimpan.');
    }

    public function edit(Bansos $bansos): View
    {
        return view('cms.bansos.form', ['item' => $bansos]);
    }

    public function update(BansosRequest $request, Bansos $bansos): RedirectResponse
    {
        $this->service->simpan($bansos, $request->validated());

        return redirect()->route('cms.bansos.index')->with('success', 'Program bansos berhasil diperbarui.');
    }

    public function destroy(Bansos $bansos): RedirectResponse
    {
        $this->service->hapus($bansos);

        return redirect()->route('cms.bansos.index')->with('success', 'Program bansos berhasil dihapus.');
    }
}
