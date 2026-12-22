<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\ProfilDesaRequest;
use App\Models\ProfilDesa;
use App\Services\ProfilDesa\ProfilDesaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfilDesaController extends Controller
{
    public function __construct(private readonly ProfilDesaService $service) {}

    public function edit(): View
    {
        return view('cms.profil-desa.form', ['item' => $this->service->get()]);
    }

    public function update(ProfilDesaRequest $request): RedirectResponse
    {
        $images = [];
        foreach (ProfilDesa::IMAGE_FIELDS as $field) {
            $images[$field] = $request->file($field);
        }
        $this->service->update($request->safe()->except(ProfilDesa::IMAGE_FIELDS), $images, $request->user());

        return back()->with('success', 'Profil desa berhasil disimpan.');
    }
}
