<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\InfografisListRequest;
use App\Http\Requests\Api\V1\Admin\StuntingRequest;
use App\Models\Dusun;
use App\Models\Stunting;
use App\Services\Infografis\InfografisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StuntingController extends Controller
{
    public function __construct(private readonly InfografisService $service) {}

    public function index(InfografisListRequest $request): View
    {
        return view('cms.stunting.index', [
            'items' => $this->service->list(Stunting::class, $request->filters(), $request->perPage())->withQueryString(),
            'tahunList' => Stunting::query()->distinct()->orderByDesc('tahun')->pluck('tahun'),
        ]);
    }

    public function create(): View
    {
        return view('cms.stunting.form', ['item' => new Stunting(['tahun' => (int) now()->year]), 'dusun' => Dusun::query()->orderBy('urutan')->pluck('nama', 'id')->all()]);
    }

    public function store(StuntingRequest $request): RedirectResponse
    {
        $this->service->simpan(new Stunting, $request->validated());

        return redirect()->route('cms.stunting.index')->with('success', 'Data stunting berhasil disimpan.');
    }

    public function edit(Stunting $stunting): View
    {
        return view('cms.stunting.form', ['item' => $stunting, 'dusun' => Dusun::query()->orderBy('urutan')->pluck('nama', 'id')->all()]);
    }

    public function update(StuntingRequest $request, Stunting $stunting): RedirectResponse
    {
        $this->service->simpan($stunting, $request->validated());

        return redirect()->route('cms.stunting.index')->with('success', 'Data stunting berhasil diperbarui.');
    }

    public function destroy(Stunting $stunting): RedirectResponse
    {
        $this->service->hapus($stunting);

        return redirect()->route('cms.stunting.index')->with('success', 'Data stunting berhasil dihapus.');
    }
}
