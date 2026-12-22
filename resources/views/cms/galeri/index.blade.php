@extends('cms.layouts.app')
@section('title', 'Galeri')
@section('page-title', 'Galeri Foto')
@section('page-subtitle', 'Album dokumentasi kegiatan dan suasana desa.')
@section('page-actions')
    @can('galeri.create')<a href="{{ route('cms.galeri.create') }}" class="btn btn-success btn-sm"><span class="fas fa-plus me-1"></span>Tambah Album</a>@endcan
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari album..."></div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><span class="fas fa-search me-1"></span>Cari</button></div>
            @if (request()->filled('search'))<div class="col-auto"><a href="{{ route('cms.galeri.index') }}" class="btn btn-falcon-default btn-sm">Reset</a></div>@endif
        </form>
    </div>
</div>
<div class="row g-3">
    @forelse ($items as $item)
        <div class="col-sm-6 col-lg-4 col-xxl-3">
            <div class="card h-100 overflow-hidden">
                @if ($sampul = $item->foto->first())
                    <img src="{{ \App\Support\Uploads\FileStorage::url($sampul->path) }}" class="card-img-top" style="aspect-ratio: 4 / 3; object-fit: cover" alt="">
                @else
                    <div class="bg-200 d-flex align-items-center justify-content-center text-500" style="aspect-ratio: 4 / 3"><span class="fas fa-images fs-4"></span></div>
                @endif
                <div class="card-body py-2">
                    <h6 class="mb-1">{{ $item->judul }}</h6>
                    <div class="fs-11 text-500">{{ $item->tanggal->translatedFormat('d M Y') }} · {{ $item->foto_count }} foto
                        @unless ($item->is_published)<span class="badge badge-subtle-secondary ms-1">Draft</span>@endunless
                    </div>
                </div>
                <div class="card-footer bg-body-tertiary py-2 d-flex justify-content-end">
                    <x-cms.actions :edit="auth()->user()->can('galeri.update') ? route('cms.galeri.edit', $item) : null"
                                   :delete="auth()->user()->can('galeri.delete') ? route('cms.galeri.destroy', $item) : null" />
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><div class="cms-empty"><span class="fas fa-images"></span>Belum ada album.</div></div></div>
    @endforelse
</div>
<div class="card mt-3"><x-cms.pagination :items="$items" /></div>
@endsection
