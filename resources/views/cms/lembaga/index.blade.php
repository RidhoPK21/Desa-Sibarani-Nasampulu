@extends('cms.layouts.app')
@section('title', 'Lembaga Desa')
@section('page-title', 'Lembaga Desa')
@section('page-subtitle', 'BPD, LPM, PKK, Karang Taruna, dan lembaga kemasyarakatan lain beserta pengurusnya.')
@section('page-actions')
    @can('lembaga.create')<a href="{{ route('cms.lembaga.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Lembaga</a>@endcan
@endsection

@php($jenis = array_column(\App\Enums\JenisLembaga::options(), 'label', 'value'))
@section('content')
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari lembaga..."></div>
            <div class="col-md-3">
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua jenis</option>
                    @foreach ($jenis as $v => $l)<option value="{{ $v }}" @selected(request('kategori') === $v)>{{ $l }}</option>@endforeach
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search me-1"></span>Cari</button></div>
            @if (request()->hasAny(['search', 'kategori']))<div class="col-auto"><a href="{{ route('cms.lembaga.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th style="width:80px"></th><th>Lembaga</th><th>Jenis</th><th class="text-center">Pengurus</th><th class="text-center">Urutan</th><th>Status</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>@if ($item->gambar)<img src="{{ \App\Support\Uploads\FileStorage::url($item->gambar) }}" class="cms-thumb" alt="">@else<div class="cms-thumb cms-thumb-empty"><span class="fas fa-sitemap"></span></div>@endif</td>
                        <td class="fw-semi-bold">{{ $item->nama }}@if ($item->singkatan) <span class="text-500">({{ $item->singkatan }})</span>@endif<div class="fs-11 text-500">{{ \Illuminate\Support\Str::limit($item->ringkasan, 80) }}</div></td>
                        <td><span class="badge badge-subtle-info">{{ $item->jenis->label() }}</span></td>
                        <td class="text-center">{{ $item->pengurus_count }}</td>
                        <td class="text-center">{{ $item->urutan }}</td>
                        <td>{!! $item->is_published ? '<span class="badge badge-subtle-success">Tayang</span>' : '<span class="badge badge-subtle-secondary">Draft</span>' !!}</td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('lembaga.update') ? route('cms.lembaga.edit', $item) : null"
                                           :delete="auth()->user()->can('lembaga.delete') ? route('cms.lembaga.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="cms-empty"><span class="fas fa-sitemap"></span>Belum ada lembaga.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
