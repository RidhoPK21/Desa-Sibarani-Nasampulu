@extends('cms.layouts.app')
@section('title', 'Pengguna')
@section('page-title', 'Pengguna CMS')
@section('page-subtitle', 'Akun yang dapat masuk ke CMS beserta role-nya')
@section('page-actions')
    @can('users.create')<a href="{{ route('cms.users.create') }}" class="btn btn-success btn-sm"><span class="fas fa-user-plus me-1"></span>Tambah Pengguna</a>@endcan
@endsection

@section('content')
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama, username, email..."></div>
            <div class="col-md-3">
                <select name="role" class="form-select form-select-sm">
                    <option value="">Semua role</option>
                    @foreach ($roles as $r)<option value="{{ $r }}" @selected(request('role') === $r)>{{ $r }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="is_active" class="form-select form-select-sm">
                    <option value="">Semua status</option>
                    <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                    <option value="0" @selected(request('is_active') === '0')>Nonaktif</option>
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search me-1"></span>Cari</button></div>
            @if (request()->hasAny(['search', 'role', 'is_active']))<div class="col-auto"><a href="{{ route('cms.users.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th>Pengguna</th><th>Role</th><th>Status</th><th>Login Terakhir</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    @php($self = $item->is(auth()->user()))
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-l me-2"><div class="avatar-name rounded-circle"><span>{{ mb_strtoupper(mb_substr($item->name, 0, 1)) }}</span></div></div>
                                <div><div class="fw-semi-bold">{{ $item->name }} @if ($self)<span class="badge badge-subtle-info ms-1">Anda</span>@endif</div><div class="fs-11 text-500">{{ '@'.$item->username }} · {{ $item->email }}</div></div>
                            </div>
                        </td>
                        <td>@foreach ($item->roles as $r)<span class="badge badge-subtle-primary me-1">{{ $r->name }}</span>@endforeach</td>
                        <td><span class="badge {{ $item->is_active ? 'badge-subtle-success' : 'badge-subtle-danger' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="fs-10 text-700">{{ $item->last_login_at?->diffForHumans() ?? 'Belum pernah' }}@if ($item->last_login_ip)<div class="fs-11 text-500">{{ $item->last_login_ip }}</div>@endif</td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('users.update') ? route('cms.users.edit', $item) : null"
                                           :delete="! $self && auth()->user()->can('users.delete') ? route('cms.users.destroy', $item) : null"
                                           delete-text="Akun akan dihapus dan tidak bisa login lagi." />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="cms-empty"><span class="fas fa-users"></span>Tidak ada pengguna.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
