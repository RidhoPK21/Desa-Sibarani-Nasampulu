<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\SdgsRequest;
use App\Services\Infografis\InfografisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SdgsController extends Controller
{
    public function __construct(private readonly InfografisService $service) {}

    public function index(): View
    {
        $tahunList = $this->service->sdgsTahun();

        return view('cms.sdgs.index', [
            'tahunList' => $tahunList,
            'detail' => $tahunList ? $this->service->sdgsDetail($tahunList[0]['tahun']) : null,
        ]);
    }

    public function create(Request $request): RedirectResponse
    {
        $tahun = (int) $request->validate(['tahun' => ['required', 'integer', 'between:2000,2100']])['tahun'];

        return redirect()->route('cms.sdgs.edit', $tahun);
    }

    public function edit(int $tahun): View
    {
        return view('cms.sdgs.form', ['detail' => $this->service->sdgsDetail($tahun)]);
    }

    public function update(SdgsRequest $request, int $tahun): RedirectResponse
    {
        $this->service->simpanSdgs($tahun, $request->validated('skor'));

        return redirect()->route('cms.sdgs.index')->with('success', "Skor SDGs Desa {$tahun} disimpan.");
    }

    public function destroy(int $tahun): RedirectResponse
    {
        $this->service->hapusSdgs($tahun);

        return redirect()->route('cms.sdgs.index')->with('success', "Skor SDGs Desa {$tahun} dihapus.");
    }
}
