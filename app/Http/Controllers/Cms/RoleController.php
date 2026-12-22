<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\RoleRequest;
use App\Models\Role;
use App\Services\Role\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(private readonly RoleService $service) {}

    public function index(): View
    {
        return view('cms.roles.index', ['items' => $this->service->list(), 'service' => $this->service]);
    }

    public function create(): View
    {
        return view('cms.roles.form', ['item' => new Role, 'groups' => $this->service->permissionGroups(), 'selected' => [], 'isSystem' => false]);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        $this->service->create($request->validated(), $request->user());

        return redirect()->route('cms.roles.index')->with('success', 'Role berhasil dibuat.');
    }

    public function edit(Role $role): View
    {
        return view('cms.roles.form', [
            'item' => $role->load('permissions:id,name'),
            'groups' => $this->service->permissionGroups(),
            'selected' => $this->service->permissionNames($role),
            'isSystem' => $this->service->isSystem($role),
        ]);
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        $data = $request->validated();
        // checkbox kosong tidak terkirim: role tanpa permission dicentang = semua dicabut
        $data['permissions'] ??= [];
        $this->service->update($role, $data, $request->user());

        return redirect()->route('cms.roles.index')->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        $this->service->delete($role);

        return redirect()->route('cms.roles.index')->with('success', 'Role berhasil dihapus.');
    }
}
