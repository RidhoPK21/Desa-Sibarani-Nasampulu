@extends('cms.layouts.app')
@section('title', 'Produk UMKM')
@section('page-title', 'Produk UMKM')
@section('page-subtitle', 'Etalase belanja produk warga; pembeli dihubungkan langsung ke WhatsApp penjual.')
@section('page-actions')
    @can('produk.create')<a href="{{ route('cms.produk.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Produk</a>@endcan
@endsection

@php($kategori = array_column(\App\Enums\KategoriProduk::options(), 'label', 'value'))
@section('content')
<div class="card">
    <div class="card-header border-bottom border-200">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari produk atau nama usaha..."></div>
            <div class="col-md-3">
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua kategori</option>
                    @foreach ($kategori as $v => $l)<option value="{{ $v }}" @selected(request('kategori') === $v)>{{ $l }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="tersedia" class="form-select form-select-sm">
                    <option value="">Semua stok</option>
                    <option value="1" @selected(request('tersedia') === '1')>Tersedia</option>
                    <option value="0" @selected(request('tersedia') === '0')>Habis</option>
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search me-1"></span>Cari</button></div>
            @if (request()->hasAny(['search', 'kategori', 'tersedia']))<div class="col-auto"><a href="{{ route('cms.produk.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-hover cms-table mb-0">
                <thead class="bg-body-tertiary"><tr><th style="width:80px"></th><th>Produk</th><th>Kategori</th><th class="text-end">Harga</th><th>Penjual</th><th>Status</th><th class="cms-col-aksi">Aksi</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>@if ($item->gambar)<img src="{{ \App\Support\Uploads\FileStorage::url($item->gambar) }}" class="cms-thumb" alt="">@else<div class="cms-thumb cms-thumb-empty"><span class="fas fa-store"></span></div>@endif</td>
                        <td class="fw-semi-bold">{{ $item->nama }}<div class="fs-11 text-500">{{ $item->satuan }}</div></td>
                        <td><span class="badge badge-subtle-info">{{ $item->kategori->label() }}</span></td>
                        <td class="text-end">
                            @if ($item->harga_coret)<del class="fs-11 text-500 me-1">Rp{{ number_format($item->harga_coret, 0, ',', '.') }}</del>@endif
                            <span class="fw-bold">Rp{{ number_format($item->harga, 0, ',', '.') }}</span>
                        </td>
                        <td class="fs-10">{{ $item->nama_usaha }}<div class="fs-11"><a href="{{ $item->whatsappUrl() }}" target="_blank" rel="noopener"><span class="fab fa-whatsapp me-1"></span>{{ $item->whatsapp }}</a></div></td>
                        <td>
                            {!! $item->is_tersedia ? '<span class="badge badge-subtle-success">Tersedia</span>' : '<span class="badge badge-subtle-warning">Habis</span>' !!}
                            @unless ($item->is_published)<span class="badge badge-subtle-secondary">Draft</span>@endunless
                        </td>
                        <td class="cms-col-aksi">
                            <x-cms.actions :edit="auth()->user()->can('produk.update') ? route('cms.produk.edit', $item) : null"
                                           :delete="auth()->user()->can('produk.delete') ? route('cms.produk.destroy', $item) : null" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="cms-empty"><span class="fas fa-store"></span>Belum ada produk.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-cms.pagination :items="$items" />
</div>
@endsection
