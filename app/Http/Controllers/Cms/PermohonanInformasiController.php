<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\LayananListRequest;
use App\Http\Requests\Api\V1\Admin\PermohonanInformasiRequest;
use App\Models\PermohonanInformasi;
use App\Services\PermohonanInformasi\PermohonanInformasiService;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PermohonanInformasiController extends Controller
{
    public function __construct(private readonly PermohonanInformasiService $service) {}

    public function index(LayananListRequest $request): View
    {
        return view('cms.permohonan-informasi.index', [
            'items' => $this->service->list($request->filters(), $request->perPage())->withQueryString(),
            'ringkasan' => $this->service->ringkasan(),
        ]);
    }

    public function show(PermohonanInformasi $permohonan): View
    {
        return view('cms.permohonan-informasi.show', ['item' => $permohonan->load('petugas')]);
    }

    public function update(PermohonanInformasiRequest $request, PermohonanInformasi $permohonan): RedirectResponse
    {
        $this->service->proses($permohonan, $request->safe()->except('lampiran'), $request->file('lampiran'), $request->user());

        return redirect()->route('cms.permohonan-informasi.show', $permohonan)->with('success', 'Permohonan informasi diperbarui.');
    }

    public function lampiran(PermohonanInformasi $permohonan): StreamedResponse
    {
        abort_unless($permohonan->lampiran_path, 404);

        return Storage::disk(FileStorage::PRIVATE_DISK)->download($permohonan->lampiran_path, $permohonan->lampiran_name);
    }

    public function destroy(PermohonanInformasi $permohonan): RedirectResponse
    {
        $this->service->delete($permohonan);

        return redirect()->route('cms.permohonan-informasi.index')->with('success', 'Permohonan informasi dihapus.');
    }
}
