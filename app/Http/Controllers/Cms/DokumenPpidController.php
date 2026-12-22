<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\DokumenPpidListRequest;
use App\Http\Requests\Api\V1\Admin\DokumenPpidRequest;
use App\Models\DokumenPpid;
use App\Services\DokumenPpid\DokumenPpidService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DokumenPpidController extends Controller
{
    public function __construct(private readonly DokumenPpidService $service) {}

    public function index(DokumenPpidListRequest $request): View
    {
        $items = $this->service->list($request->filters(), $request->perPage(), false)->withQueryString();

        return view('cms.dokumen-ppid.index', compact('items'));
    }

    public function create(): View
    {
        return view('cms.dokumen-ppid.form', ['item' => new DokumenPpid]);
    }

    public function store(DokumenPpidRequest $request): RedirectResponse
    {
        $this->service->create($request->safe()->except('file'), $request->file('file'), $request->user());

        return redirect()->route('cms.dokumen-ppid.index')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function edit(DokumenPpid $dokumenPpid): View
    {
        return view('cms.dokumen-ppid.form', ['item' => $dokumenPpid]);
    }

    public function update(DokumenPpidRequest $request, DokumenPpid $dokumenPpid): RedirectResponse
    {
        $this->service->update($dokumenPpid, $request->safe()->except('file'), $request->file('file'));

        return redirect()->route('cms.dokumen-ppid.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(DokumenPpid $dokumenPpid): RedirectResponse
    {
        $this->service->delete($dokumenPpid);

        return redirect()->route('cms.dokumen-ppid.index')->with('success', 'Dokumen berhasil dihapus.');
    }
}
