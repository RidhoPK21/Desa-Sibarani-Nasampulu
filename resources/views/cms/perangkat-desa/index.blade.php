@extends('cms.layouts.app')
@section('title', 'Perangkat Desa')
@section('page-title', 'Perangkat Desa')
@section('page-subtitle', 'Susunan aparatur pemerintah desa. Seret baris untuk mengubah urutan tampil.')
@section('page-actions')
    @can('perangkat-desa.update')
        <form method="POST" action="{{ route('cms.perangkat-desa.reorder') }}" id="form-urutan" class="d-none" data-sortable-form>
            @csrf @method('PUT')
            <button class="btn btn-warning btn-sm"><span class="fas fa-sort me-1"></span>Simpan Urutan</button>
        </form>
    @endcan
    @can('perangkat-desa.create')<a href="{{ route('cms.perangkat-desa.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Perangkat</a>@endcan
@endsection

@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th style="width:30px"></th><th>Nama</th><th>Jabatan</th><th>NIP</th><th>Status</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody @can('perangkat-desa.update') data-sortable="#form-urutan" @endcan>
                @forelse ($items as $item)
                    <tr data-id="{{ $item->id }}">
                        <td><span class="fas fa-grip-vertical cms-drag-handle"></span></td>
                        <td>
                            <div class="d-flex align-items-center">
                                @if ($item->foto)
                                    <img src="{{ \App\Support\Uploads\FileStorage::url($item->foto) }}" class="cms-thumb-round me-2" alt="">
                                @else
                                    <div class="avatar avatar-l me-2"><div class="avatar-name rounded-circle"><span>{{ mb_strtoupper(mb_substr($item->nama, 0, 1)) }}</span></div></div>
                                @endif
                                <span class="fw-semi-bold">{{ $item->nama }}</span>
                            </div>
                        </td>
                        <td>{{ $item->jabatan }}<div class="fs-11 text-500">{{ $item->kelompok->label() }}{{ $item->atasan ? ' · atasan: '.$item->atasan->jabatan : '' }}</div></td>
                        <td class="text-700">{{ $item->nip ?? '-' }}</td>
                        <td><span class="badge {{ $item->is_active ? 'badge-subtle-success' : 'badge-subtle-secondary' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('perangkat-desa.update') ? route('cms.perangkat-desa.edit', $item) : null"
                                           :delete="auth()->user()->can('perangkat-desa.delete') ? route('cms.perangkat-desa.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="cms-empty"><span class="fas fa-user-tie"></span>Belum ada data perangkat desa.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
