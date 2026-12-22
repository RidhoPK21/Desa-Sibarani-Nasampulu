<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\LayananListRequest;
use App\Http\Requests\Api\V1\Admin\PengaduanRequest;
use App\Models\Pengaduan;
use App\Services\Pengaduan\PengaduanService;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengaduanController extends Controller
{
    public function __construct(private readonly PengaduanService $service) {}

    public function index(LayananListRequest $request): View
    {
        return view('cms.pengaduan.index', [
            'items' => $this->service->list($request->filters(), $request->perPage())->withQueryString(),
            'ringkasan' => $this->service->ringkasan(),
        ]);
    }

    public function show(Pengaduan $pengaduan): View
    {
        return view('cms.pengaduan.show', ['item' => $pengaduan->load('petugas')]);
    }

    public function update(PengaduanRequest $request, Pengaduan $pengaduan): RedirectResponse
    {
        $this->service->tanggapi($pengaduan, $request->validated(), $request->user());

        return redirect()->route('cms.pengaduan.show', $pengaduan)->with('success', 'Tanggapan pengaduan disimpan.');
    }

    public function lampiran(Pengaduan $pengaduan): StreamedResponse
    {
        abort_unless($pengaduan->lampiran_path, 404);

        return Storage::disk(FileStorage::PRIVATE_DISK)->download($pengaduan->lampiran_path, $pengaduan->lampiran_name);
    }

    public function destroy(Pengaduan $pengaduan): RedirectResponse
    {
        $this->service->delete($pengaduan);

        return redirect()->route('cms.pengaduan.index')->with('success', 'Pengaduan dihapus.');
    }
}
