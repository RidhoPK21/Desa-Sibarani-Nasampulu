<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\UserListRequest;
use App\Http\Requests\Api\V1\Admin\UserRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\User\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly UserService $service) {}

    public function index(UserListRequest $request): View
    {
        return view('cms.users.index', [
            'items' => $this->service->list($request->filters(), $request->perPage())->withQueryString(),
            'roles' => Role::query()->orderBy('id')->pluck('name'),
        ]);
    }

    public function create(): View
    {
        return view('cms.users.form', ['item' => new User, 'roles' => Role::query()->orderBy('id')->get()]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->service->create($request->validated(), $request->user());

        return redirect()->route('cms.users.index')->with('success', 'Pengguna berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        return view('cms.users.form', ['item' => $user->load('roles:id,name'), 'roles' => Role::query()->orderBy('id')->get()]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        // form akun sendiri tidak menampilkan role/status; jangan sampai terkirim dan ditolak service
        if ($user->is($request->user())) {
            unset($data['roles'], $data['is_active']);
        }
        $this->service->update($user, $data, $request->user());

        return redirect()->route('cms.users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->service->delete($user, $request->user());

        return redirect()->route('cms.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
