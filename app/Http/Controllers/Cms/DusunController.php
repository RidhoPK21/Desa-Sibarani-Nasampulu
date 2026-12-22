<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\DusunRequest;
use App\Models\Dusun;
use App\Services\Dusun\DusunService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DusunController extends Controller
{
    public function __construct(private readonly DusunService $service) {}

    public function index(): View
    {
        return view('cms.dusun.index', ['items' => $this->service->list(false), 'total' => $this->service->aggregate()]);
    }

    public function create(): View
    {
        return view('cms.dusun.form', ['item' => new Dusun, 'statistik' => []]);
    }

    public function store(DusunRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('cms.dusun.index')->with('success', 'Dusun berhasil ditambahkan.');
    }

    public function edit(Dusun $dusun): View
    {
        $dusun->load('statistik');

        return view('cms.dusun.form', [
            'item' => $dusun,
            'statistik' => $dusun->statistik->map(fn ($s) => ['kategori' => $s->kategori->value, 'label' => $s->label, 'jumlah' => $s->jumlah])->all(),
        ]);
    }

    public function update(DusunRequest $request, Dusun $dusun): RedirectResponse
    {
        $data = $request->validated();
        // form cms selalu mengirim seluruh statistik: kategori yang dikosongkan ikut dihapus
        $data['statistik'] ??= [];
        $this->service->update($dusun, $data, replaceAll: true);

        return redirect()->route('cms.dusun.index')->with('success', 'Dusun berhasil diperbarui.');
    }

    public function destroy(Dusun $dusun): RedirectResponse
    {
        $this->service->delete($dusun);

        return redirect()->route('cms.dusun.index')->with('success', 'Dusun berhasil dihapus.');
    }
}
