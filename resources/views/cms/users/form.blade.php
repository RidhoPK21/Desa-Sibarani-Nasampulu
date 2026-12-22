@extends('cms.layouts.app')
@php
    $editing = $item->exists;
    $self = $editing && $item->is(auth()->user());
    $currentRoles = old('roles', $editing ? $item->roles->pluck('name')->all() : []);
@endphp
@section('title', $editing ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('page-title', $editing ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('page-actions')
    <a href="{{ route('cms.users.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.users.update', $item) : route('cms.users.store') }}" class="cms-form" autocomplete="off">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Data Akun</h6></div>
                <div class="card-body row">
                    <x-cms.input name="name" label="Nama Lengkap" :value="$item->name" required maxlength="150" />
                    @if ($editing)
                        <div class="col-md-6 mb-3"><label class="form-label">Username</label><input class="form-control" value="{{ $item->username }}" disabled><div class="form-text">Username tidak dapat diubah.</div></div>
                    @else
                        <x-cms.input name="username" label="Username" col="col-md-6" required minlength="3" maxlength="50" pattern="[a-z0-9._\-]+" help="Huruf kecil, angka, titik, garis bawah, strip." />
                    @endif
                    <x-cms.input name="email" label="Email" type="email" col="col-md-6" :value="$item->email" required maxlength="255" />
                    <x-cms.input name="password" :label="$editing ? 'Password Baru' : 'Password'" type="password" col="col-md-6" :required="! $editing" autocomplete="new-password"
                        :help="$editing ? 'Kosongkan bila tidak diganti. Mengganti password mengakhiri semua sesi pengguna ini.' : 'Min. 10 karakter, huruf besar & kecil, angka, dan simbol.'" />
                    <x-cms.input name="password_confirmation" label="Ulangi Password" type="password" col="col-md-6" :required="! $editing" autocomplete="new-password" />
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header bg-body-tertiary"><h6 class="mb-0">Role & Status</h6></div>
                <div class="card-body">
                    @if ($self)
                        <div class="alert alert-info fs-10">Anda tidak dapat mengubah role atau menonaktifkan akun sendiri.</div>
                    @endif
                    <label class="form-label cms-required">Role</label>
                    @foreach ($roles as $role)
                        <div class="form-check border rounded-2 px-3 py-2 mb-2 ps-5">
                            <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->name }}" id="role_{{ $role->id }}" @checked(in_array($role->name, $currentRoles, true)) @disabled($self)>
                            <label class="form-check-label mb-0" for="role_{{ $role->id }}"><span class="fw-semi-bold">{{ $role->name }}</span><div class="fs-11 text-500">{{ $role->description }}</div></label>
                        </div>
                    @endforeach
                    @error('roles')<div class="text-danger fs-10">{{ $message }}</div>@enderror
                    @error('roles.*')<div class="text-danger fs-10">{{ $message }}</div>@enderror
                    <hr>
                    <x-cms.switch name="is_active" label="Akun aktif" :checked="$item->is_active ?? true" :disabled="$self" col="" help="Akun nonaktif langsung keluar dari semua sesi." />
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-3"><x-cms.form-footer :back="route('cms.users.index')" /></div>
</form>
@endsection
