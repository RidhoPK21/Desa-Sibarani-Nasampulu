@extends('cms.layouts.app')
@php
    $editing = $item->exists;
    $checked = old('permissions', $selected);
    $actionLabel = ['view' => 'Lihat', 'create' => 'Tambah', 'update' => 'Ubah', 'delete' => 'Hapus', 'publish' => 'Publikasi'];
@endphp
@section('title', $editing ? 'Atur Akses Role' : 'Tambah Role')
@section('page-title', $editing ? 'Atur Akses: '.$item->name : 'Tambah Role')
@section('page-actions')
    <a href="{{ route('cms.roles.index') }}" class="btn btn-falcon-default btn-sm"><span class="fas fa-arrow-left me-1"></span>Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('cms.roles.update', $item) : route('cms.roles.store') }}" class="cms-form">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="card mb-3">
        <div class="card-body row">
            @if ($isSystem)
                <div class="col-md-4 mb-3"><label class="form-label">Nama Role</label><input class="form-control" value="{{ $item->name }}" disabled><div class="form-text">Nama role bawaan tidak dapat diganti.</div></div>
            @else
                <x-cms.input name="name" label="Nama Role" col="col-md-4" :value="$item->name" required maxlength="50" pattern="[a-z0-9\-]+" help="Huruf kecil, angka, dan strip. cth: redaktur" />
            @endif
            <x-cms.input name="description" label="Deskripsi" col="col-md-8" :value="$item->description" maxlength="255" />
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Hak Akses</h6>
            <div class="form-check mb-0"><input class="form-check-input" type="checkbox" id="check-all"><label class="form-check-label mb-0 fs-10" for="check-all">Pilih semua</label></div>
        </div>
        <div class="card-body p-0">
            <table class="table table-sm cms-table mb-0">
                <thead><tr><th>Modul</th>@foreach ($actionLabel as $a => $l)<th class="text-center">{{ $l }}</th>@endforeach</tr></thead>
                <tbody>
                @foreach ($groups as $group)
                    @php($names = array_column($group['permissions'], 'name'))
                    <tr>
                        <td class="fw-semi-bold">
                            <div class="form-check mb-0"><input class="form-check-input js-row" type="checkbox" id="row_{{ $group['group'] }}"><label class="form-check-label mb-0" for="row_{{ $group['group'] }}">{{ $group['label'] }}</label></div>
                        </td>
                        @foreach (array_keys($actionLabel) as $a)
                            @php($perm = $group['group'].'.'.$a)
                            <td class="text-center">
                                @if (in_array($perm, $names, true))
                                    <input class="form-check-input js-perm" type="checkbox" name="permissions[]" value="{{ $perm }}" title="{{ $perm }}" @checked(in_array($perm, $checked, true))>
                                @else
                                    <span class="text-300">–</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
            @error('permissions')<div class="text-danger fs-10 px-3 pb-2">{{ $message }}</div>@enderror
            @error('permissions.*')<div class="text-danger fs-10 px-3 pb-2">{{ $message }}</div>@enderror
        </div>
        <x-cms.form-footer :back="route('cms.roles.index')" />
    </div>
    <p class="fs-11 text-500 mt-2">Anda hanya dapat memberikan hak akses yang Anda miliki sendiri.</p>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var all = document.getElementById('check-all');
        function sync() {
            document.querySelectorAll('tbody tr').forEach(function (tr) {
                var boxes = tr.querySelectorAll('.js-perm');
                var row = tr.querySelector('.js-row');
                row.checked = boxes.length && [].every.call(boxes, function (b) { return b.checked; });
            });
            var perms = document.querySelectorAll('.js-perm');
            all.checked = [].every.call(perms, function (b) { return b.checked; });
        }
        document.addEventListener('change', function (e) {
            if (e.target === all) { document.querySelectorAll('.js-perm').forEach(function (b) { b.checked = all.checked; }); }
            if (e.target.classList.contains('js-row')) { e.target.closest('tr').querySelectorAll('.js-perm').forEach(function (b) { b.checked = e.target.checked; }); }
            sync();
        });
        sync();
    })();
</script>
@endpush
