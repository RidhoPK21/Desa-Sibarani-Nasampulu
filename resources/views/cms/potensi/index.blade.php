@extends('cms.layouts.app')
@section('title', 'Potensi Desa')
@section('page-title', 'Potensi Desa')
@section('page-subtitle', 'Potensi pertanian, perikanan, pariwisata, dan sumber daya lain yang ditampilkan ke publik.')
@section('page-actions')
    @can('potensi.create')<a href="{{ route('cms.potensi.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Potensi</a>@endcan
@endsection

@php($kategori = array_column(\App\Enums\KategoriPotensi::options(), 'label', 'value'))
@section('content')
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari potensi..."></div>
            <div class="col-md-3">
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua kategori</option>
                    @foreach ($kategori as $v => $l)<option value="{{ $v }}" @selected(request('kategori') === $v)>{{ $l }}</option>@endforeach
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search me-1"></span>Cari</button></div>
            @if (request()->hasAny(['search', 'kategori']))<div class="col-auto"><a href="{{ route('cms.potensi.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th style="width:80px"></th><th>Judul</th><th>Kategori</th><th class="text-center">Urutan</th><th>Status</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>@if ($item->gambar)<img src="{{ \App\Support\Uploads\FileStorage::url($item->gambar) }}" class="cms-thumb" alt="">@else<div class="cms-thumb cms-thumb-empty"><span class="fas fa-seedling"></span></div>@endif</td>
                        <td class="fw-semi-bold">{{ $item->judul }}<div class="fs-11 text-500">{{ \Illuminate\Support\Str::limit($item->ringkasan, 80) }}</div></td>
                        <td><span class="badge badge-subtle-info">{{ $item->kategori->label() }}</span></td>
                        <td class="text-center">{{ $item->urutan }}</td>
                        <td>{!! $item->is_published ? '<span class="badge badge-subtle-success">Tayang</span>' : '<span class="badge badge-subtle-secondary">Draft</span>' !!}</td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('potensi.update') ? route('cms.potensi.edit', $item) : null"
                                           :delete="auth()->user()->can('potensi.delete') ? route('cms.potensi.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="cms-empty"><span class="fas fa-seedling"></span>Belum ada data potensi.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
