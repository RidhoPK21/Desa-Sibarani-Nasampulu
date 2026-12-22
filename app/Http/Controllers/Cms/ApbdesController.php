<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\ApbdesRequest;
use App\Http\Requests\Api\V1\Admin\TahunListRequest;
use App\Models\Apbdes;
use App\Services\Apbdes\ApbdesService;
use App\Services\Apbdes\ApbdesSummary;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApbdesController extends Controller
{
    public function __construct(private readonly ApbdesService $service) {}

    public function index(TahunListRequest $request): View
    {
        $items = $this->service->adminList($request->tahun(), $request->perPage())->withQueryString();

        return view('cms.apbdes.index', compact('items'));
    }

    public function show(Apbdes $apbdes): View
    {
        $apbdes = $this->service->detail($apbdes);

        return view('cms.apbdes.show', [
            'item' => $apbdes,
            'ringkasan' => ApbdesSummary::fromItems($apbdes),
            'riwayat' => $this->service->history($apbdes->tahun),
        ]);
    }

    public function create(): View
    {
        return view('cms.apbdes.form', ['item' => new Apbdes, 'mode' => 'store', 'items' => []]);
    }

    public function store(ApbdesRequest $request): RedirectResponse
    {
        $apbdes = $this->service->create($request->validated(), $request->user());

        return redirect()->route('cms.apbdes.show', $apbdes)->with('success', 'APBDes berhasil dibuat.');
    }

    public function edit(Apbdes $apbdes): View
    {
        $apbdes = $this->service->detail($apbdes);

        return view('cms.apbdes.form', ['item' => $apbdes, 'mode' => 'update', 'items' => $apbdes->items->toArray()]);
    }

    public function update(ApbdesRequest $request, Apbdes $apbdes): RedirectResponse
    {
        $this->service->update($apbdes, $request->validated());

        return redirect()->route('cms.apbdes.show', $apbdes)->with('success', 'APBDes berhasil diperbarui.');
    }

    public function createRevision(Apbdes $apbdes): View
    {
        $apbdes = $this->service->detail($apbdes);

        return view('cms.apbdes.form', ['item' => $apbdes, 'mode' => 'revise', 'items' => $apbdes->items->toArray()]);
    }

    public function revise(ApbdesRequest $request, Apbdes $apbdes): RedirectResponse
    {
        $baru = $this->service->revise($apbdes, $request->validated(), $request->user());

        return redirect()->route('cms.apbdes.show', $baru)->with('success', 'APBDes Perubahan berhasil diterbitkan.');
    }

    public function activate(Apbdes $apbdes): RedirectResponse
    {
        $this->service->activate($apbdes);

        return back()->with('success', 'Versi APBDes diaktifkan.');
    }

    public function destroy(Apbdes $apbdes): RedirectResponse
    {
        $this->service->delete($apbdes);

        return redirect()->route('cms.apbdes.index')->with('success', 'APBDes berhasil dihapus.');
    }
}
