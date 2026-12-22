<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\InfografisListRequest;
use App\Http\Requests\Api\V1\Admin\MutasiPendudukRequest;
use App\Models\Dusun;
use App\Models\MutasiPenduduk;
use App\Services\Infografis\InfografisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MutasiPendudukController extends Controller
{
    public function __construct(private readonly InfografisService $service) {}

    public function index(InfografisListRequest $request): View
    {
        return view('cms.mutasi-penduduk.index', [
            'items' => $this->service->list(MutasiPenduduk::class, $request->filters(), $request->perPage())->withQueryString(),
            'tahunList' => MutasiPenduduk::query()->distinct()->orderByDesc('tahun')->pluck('tahun'),
        ]);
    }

    public function create(): View
    {
        return view('cms.mutasi-penduduk.form', ['item' => new MutasiPenduduk(['tahun' => (int) now()->year]), 'dusun' => Dusun::query()->orderBy('urutan')->pluck('nama', 'id')->all()]);
    }

    public function store(MutasiPendudukRequest $request): RedirectResponse
    {
        $this->service->simpan(new MutasiPenduduk, $request->validated());

        return redirect()->route('cms.mutasi-penduduk.index')->with('success', 'Data mutasi penduduk berhasil disimpan.');
    }

    public function edit(MutasiPenduduk $mutasiPenduduk): View
    {
        return view('cms.mutasi-penduduk.form', ['item' => $mutasiPenduduk, 'dusun' => Dusun::query()->orderBy('urutan')->pluck('nama', 'id')->all()]);
    }

    public function update(MutasiPendudukRequest $request, MutasiPenduduk $mutasiPenduduk): RedirectResponse
    {
        $this->service->simpan($mutasiPenduduk, $request->validated());

        return redirect()->route('cms.mutasi-penduduk.index')->with('success', 'Data mutasi penduduk berhasil diperbarui.');
    }

    public function destroy(MutasiPenduduk $mutasiPenduduk): RedirectResponse
    {
        $this->service->hapus($mutasiPenduduk);

        return redirect()->route('cms.mutasi-penduduk.index')->with('success', 'Data mutasi penduduk berhasil dihapus.');
    }
}
