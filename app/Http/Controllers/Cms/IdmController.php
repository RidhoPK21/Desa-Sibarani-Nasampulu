<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\IdmRequest;
use App\Models\Idm;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IdmController extends Controller
{
    public function index(): View
    {
        return view('cms.idm.index', ['items' => Idm::query()->orderByDesc('tahun')->get()]);
    }

    public function create(): View
    {
        return view('cms.idm.form', ['item' => new Idm]);
    }

    public function store(IdmRequest $request): RedirectResponse
    {
        Idm::create(array_merge($request->validated(), ['keterangan' => cleanText($request->validated('keterangan'))]));

        return redirect()->route('cms.idm.index')->with('success', 'Data IDM berhasil disimpan.');
    }

    public function edit(Idm $idm): View
    {
        return view('cms.idm.form', ['item' => $idm]);
    }

    public function update(IdmRequest $request, Idm $idm): RedirectResponse
    {
        $data = $request->validated();
        if (array_key_exists('keterangan', $data)) {
            $data['keterangan'] = cleanText($data['keterangan']);
        }
        $idm->update($data);

        return redirect()->route('cms.idm.index')->with('success', 'Data IDM berhasil diperbarui.');
    }

    public function destroy(Idm $idm): RedirectResponse
    {
        $idm->delete();

        return redirect()->route('cms.idm.index')->with('success', 'Data IDM berhasil dihapus.');
    }
}
