@extends('cms.layouts.app')
@section('title', 'Role & Hak Akses')
@section('page-title', 'Role & Hak Akses')
@section('page-subtitle', 'Atur apa saja yang boleh dilakukan setiap role')
@section('page-actions')
    @can('roles.create')<a href="{{ route('cms.roles.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Role</a>@endcan
@endsection

@section('content')
<div class="row g-3">
    @foreach ($items as $item)
        @php($system = $service->isSystem($item))
        @php($perms = $service->permissionNames($item))
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h5 class="mb-0">{{ $item->name }}</h5>
                            <div class="fs-10 text-600">{{ $item->description ?? '-' }}</div>
                        </div>
                        @if ($system)<span class="badge badge-subtle-secondary">Bawaan</span>@endif
                    </div>
                    <div class="d-flex gap-3 fs-10 text-700 mb-3">
                        <span><span class="fas fa-users me-1 text-500"></span>{{ $item->users_count }} pengguna</span>
                        <span><span class="fas fa-key me-1 text-500"></span>{{ $item->name === 'super-admin' ? 'Semua' : count($perms) }} hak akses</span>
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach (array_slice($perms, 0, 8) as $p)<span class="badge badge-subtle-primary fw-normal">{{ $p }}</span>@endforeach
                        @if (count($perms) > 8)<span class="badge badge-subtle-dark fw-normal">+{{ count($perms) - 8 }}</span>@endif
                    </div>
                </div>
                <div class="card-footer bg-body-tertiary d-flex justify-content-end gap-1 py-2">
                    @if ($item->name !== 'super-admin')
                        @can('roles.update')<a href="{{ route('cms.roles.edit', $item) }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-pen me-1"></span>Atur Akses</a>@endcan
                    @else
                        <span class="fs-11 text-500 me-auto">Super admin selalu memiliki seluruh akses.</span>
                    @endif
                    @if (! $system)
                        @can('roles.delete')<button type="button" class="btn btn-falcon-danger btn-sm" data-delete="{{ route('cms.roles.destroy', $item) }}" data-text="Role yang masih dipakai pengguna tidak dapat dihapus."><span class="fas fa-trash-alt"></span></button>@endcan
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
