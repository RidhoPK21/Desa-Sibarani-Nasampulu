<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\BannerRequest;
use App\Http\Requests\Api\V1\Admin\ReorderRequest;
use App\Models\Banner;
use App\Services\Banner\BannerService;
use App\Services\Shared\ReorderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function __construct(private readonly BannerService $service) {}

    public function index(): View
    {
        return view('cms.banner.index', ['items' => $this->service->list(false)]);
    }

    public function create(): View
    {
        return view('cms.banner.form', ['item' => new Banner(['is_active' => true])]);
    }

    public function store(BannerRequest $request): RedirectResponse
    {
        $this->service->create($request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.banner.index')->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit(Banner $banner): View
    {
        return view('cms.banner.form', ['item' => $banner]);
    }

    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $this->service->update($banner, $request->safe()->except('gambar'), $request->file('gambar'));

        return redirect()->route('cms.banner.index')->with('success', 'Banner berhasil diperbarui.');
    }

    public function reorder(ReorderRequest $request, ReorderService $reorder): RedirectResponse
    {
        $reorder->reorder(Banner::class, $request->validated('ids'));

        return back()->with('success', 'Urutan banner disimpan.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $this->service->delete($banner);

        return redirect()->route('cms.banner.index')->with('success', 'Banner berhasil dihapus.');
    }
}
