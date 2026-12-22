@extends('cms.layouts.app')
@section('title', 'Berita')
@section('page-title', 'Berita')
@section('page-subtitle', 'Kelola berita dan pengumuman desa')
@section('page-actions')
    @can('berita.create')<a href="{{ route('cms.berita.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Berita</a>@endcan
@endsection

@section('content')
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari judul berita..."></div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua status</option>
                    <option value="published" @selected(request('status') === 'published')>Tayang</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search me-1"></span>Cari</button></div>
            @if (request()->hasAny(['search', 'status']))<div class="col-auto"><a href="{{ route('cms.berita.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th style="width:80px"></th><th>Judul</th><th>Status</th><th>Penulis</th><th>Tanggal</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>@if ($item->gambar)<img src="{{ \App\Support\Uploads\FileStorage::url($item->gambar) }}" class="cms-thumb" alt="">@else<span class="cms-thumb d-inline-flex align-items-center justify-content-center text-400"><span class="fas fa-image"></span></span>@endif</td>
                        <td>
                            <div class="fw-semi-bold">{{ $item->judul }}</div>
                            <div class="fs-11 text-500">/{{ $item->slug }}</div>
                        </td>
                        <td>
                            @if ($item->is_published)
                                <span class="badge badge-subtle-success">Tayang</span>
                                @if ($item->published_at?->isFuture())<div class="fs-11 text-warning">Terjadwal {{ $item->published_at->format('d/m/Y H:i') }}</div>@endif
                            @else
                                <span class="badge badge-subtle-secondary">Draft</span>
                            @endif
                        </td>
                        <td class="text-700">{{ $item->author?->name ?? '-' }}</td>
                        <td class="text-700 text-nowrap">{{ ($item->published_at ?? $item->created_at)->format('d/m/Y') }}</td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('berita.update') ? route('cms.berita.edit', $item) : null"
                                           :delete="auth()->user()->can('berita.delete') ? route('cms.berita.destroy', $item) : null">
                                @can('berita.publish')
                                    <form method="POST" action="{{ route('cms.berita.publish', $item) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="is_published" value="{{ $item->is_published ? 0 : 1 }}">
                                        <button class="btn btn-falcon-{{ $item->is_published ? 'warning' : 'success' }} btn-sm" title="{{ $item->is_published ? 'Jadikan draft' : 'Tayangkan' }}" data-bs-toggle="tooltip">
                                            <span class="fas {{ $item->is_published ? 'fa-eye-slash' : 'fa-paper-plane' }}"></span>
                                        </button>
                                    </form>
                                @endcan
                            </x-cms.actions>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="cms-empty"><span class="fas fa-newspaper"></span>Belum ada berita.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
