@extends('cms.layouts.app')
@section('title', 'Wisata')
@section('page-title', 'Destinasi Wisata')
@section('page-subtitle', 'Destinasi bertitik koordinat otomatis ikut tampil di peta desa.')
@section('page-actions')
    @can('wisata.create')<a href="{{ route('cms.wisata.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Wisata</a>@endcan
@endsection

@section('content')
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari destinasi..."></div>
            <div class="col-md-3">
                <select name="unggulan" class="form-select form-select-sm">
                    <option value="">Semua destinasi</option>
                    <option value="1" @selected(request('unggulan') === '1')>Unggulan saja</option>
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search me-1"></span>Cari</button></div>
            @if (request()->hasAny(['search', 'unggulan']))<div class="col-auto"><a href="{{ route('cms.wisata.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th style="width:80px"></th><th>Nama</th><th>Tiket</th><th>Jam Buka</th><th>Peta</th><th>Status</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>@if ($item->gambar)<img src="{{ \App\Support\Uploads\FileStorage::url($item->gambar) }}" class="cms-thumb" alt="">@else<div class="cms-thumb cms-thumb-empty"><span class="fas fa-umbrella-beach"></span></div>@endif</td>
                        <td class="fw-semi-bold">{{ $item->nama }} @if ($item->is_unggulan)<span class="fas fa-star text-warning ms-1" title="Unggulan"></span>@endif<div class="fs-11 text-500">{{ $item->alamat }}</div></td>
                        <td class="fs-10">{{ $item->harga_tiket === null ? '-' : ($item->harga_tiket === 0 ? 'Gratis' : 'Rp'.number_format($item->harga_tiket, 0, ',', '.')) }}</td>
                        <td class="fs-10">{{ $item->jam_buka ?: '-' }}</td>
                        <td>{!! $item->latitude !== null ? '<span class="fas fa-map-marker-alt text-success"></span>' : '<span class="text-400">-</span>' !!}</td>
                        <td>{!! $item->is_published ? '<span class="badge badge-subtle-success">Tayang</span>' : '<span class="badge badge-subtle-secondary">Draft</span>' !!}</td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('wisata.update') ? route('cms.wisata.edit', $item) : null"
                                           :delete="auth()->user()->can('wisata.delete') ? route('cms.wisata.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="cms-empty"><span class="fas fa-umbrella-beach"></span>Belum ada destinasi wisata.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
