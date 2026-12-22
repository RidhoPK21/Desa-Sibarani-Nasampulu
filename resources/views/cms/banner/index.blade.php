@extends('cms.layouts.app')
@section('title', 'Banner')
@section('page-title', 'Banner Beranda')
@section('page-subtitle', 'Slide gambar di halaman utama website. Seret baris untuk mengubah urutan.')
@section('page-actions')
    @can('banner.update')
        <form method="POST" action="{{ route('cms.banner.reorder') }}" id="form-urutan" class="d-none" data-sortable-form>
            @csrf @method('PUT')
            <button class="btn btn-warning btn-sm"><span class="fas fa-sort me-1"></span>Simpan Urutan</button>
        </form>
    @endcan
    @can('banner.create')<a href="{{ route('cms.banner.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Banner</a>@endcan
@endsection

@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th style="width:30px"></th><th style="width:100px">Gambar</th><th>Judul</th><th>Tautan</th><th>Status</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody @can('banner.update') data-sortable="#form-urutan" @endcan>
                @forelse ($items as $item)
                    <tr data-id="{{ $item->id }}">
                        <td><span class="fas fa-grip-vertical cms-drag-handle"></span></td>
                        <td><img src="{{ \App\Support\Uploads\FileStorage::url($item->gambar) }}" class="cms-thumb" style="width:88px" alt=""></td>
                        <td><div class="fw-semi-bold">{{ $item->judul }}</div><div class="fs-11 text-500">{{ \Illuminate\Support\Str::limit($item->deskripsi, 70) }}</div></td>
                        <td class="fs-10">{{ $item->tautan ?? '-' }}</td>
                        <td><span class="badge {{ $item->is_active ? 'badge-subtle-success' : 'badge-subtle-secondary' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('banner.update') ? route('cms.banner.edit', $item) : null"
                                           :delete="auth()->user()->can('banner.delete') ? route('cms.banner.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="cms-empty"><span class="fas fa-images"></span>Belum ada banner.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
