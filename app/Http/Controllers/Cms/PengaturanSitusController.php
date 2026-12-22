<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\PengaturanSitusRequest;
use App\Services\Situs\PengaturanSitusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PengaturanSitusController extends Controller
{
    public function __construct(private readonly PengaturanSitusService $service) {}

    public function edit(): View
    {
        return view('cms.pengaturan.form', ['item' => $this->service->get(), 'hari' => PengaturanSitusService::HARI]);
    }

    public function update(PengaturanSitusRequest $request): RedirectResponse
    {
        $data = $request->validated() + ['kontak_penting' => [], 'tautan_terkait' => []];
        $this->service->update($data, $request->user());

        return redirect()->route('cms.pengaturan.edit')->with('success', 'Pengaturan situs disimpan.');
    }
}
